<?php

namespace App\Core;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Eloquent\Collection;

/**
 * Single read API for tools. The `tools` table is an index rebuilt from tools/<slug>/tool.json by tools:sync;
 * every public listing goes through here so only published tools ever show.
 */
class ToolRegistry
{
    public function __construct(private ContentManager $content) {}

    public function path(): string
    {
        return rtrim((string) config('toolbit.tools_path'), '/\\');
    }

    /** @return list<string> absolute tool folder paths, sorted */
    public function folders(): array
    {
        $dirs = glob($this->path().'/*', GLOB_ONLYDIR) ?: [];
        sort($dirs);

        return array_values($dirs);
    }

    public function find(string $slug): ?Tool
    {
        return Tool::published()->with('category')->where('slug', $slug)->first();
    }

    public function featured(int $limit = 6): Collection
    {
        return Tool::published()->with('category')->where('is_featured', true)->orderBy('sort_order')->orderBy('name')->limit($limit)->get();
    }

    public function recent(int $limit = 6): Collection
    {
        return Tool::published()->with('category')->latest()->limit($limit)->get();
    }

    public function all(): Collection
    {
        return Tool::published()->with('category')->orderBy('name')->get();
    }

    public function search(string $q): Collection
    {
        $like = '%'.addcslashes($q, '%_\\').'%';

        return Tool::published()->with('category')
            ->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('description', 'like', $like))
            ->orderBy('name')->get();
    }

    public function inCategory(Category $category): Collection
    {
        return $category->tools()->published()->with('category')->orderBy('sort_order')->orderBy('name')->get();
    }

    /** Other published tools in the same category, never the tool itself. */
    public function sameCategory(Tool $tool, int $limit = 3): Collection
    {
        return Tool::published()->with('category')->where('category_id', $tool->category_id)
            ->whereKeyNot($tool->getKey())->orderBy('sort_order')->orderBy('name')->limit($limit)->get();
    }

    /**
     * Published tools from other categories, most shared platforms first, then featured, then name.
     * Pass the same-category list as $exclude so a tool never shows twice on one page.
     */
    public function related(Tool $tool, int $limit = 3, ?Collection $exclude = null): Collection
    {
        $mine = $tool->platforms ?? [];
        $skip = [$tool->getKey(), ...($exclude?->modelKeys() ?? [])];

        return Tool::published()->with('category')->whereKeyNot($skip)
            ->where('category_id', '!=', $tool->category_id)->get()
            ->sortBy([
                fn ($a, $b) => count(array_intersect($b->platforms ?? [], $mine)) <=> count(array_intersect($a->platforms ?? [], $mine)),
                fn ($a, $b) => $b->is_featured <=> $a->is_featured,
                fn ($a, $b) => strcmp($a->name, $b->name),
            ])->take($limit)->values();
    }

    /**
     * "Next step" at the end of an install guide: the newest published blog guide for this tool,
     * otherwise the first other tool in its category. Null when neither exists.
     *
     * @return array{url: string, label: string}|null
     */
    public function nextStep(Tool $tool): ?array
    {
        $post = BlogPost::published()->where('tool_slug', $tool->slug)->orderByDesc('published_at')->first();
        if ($post !== null) {
            return ['url' => url('/blog/'.$post->slug), 'label' => $post->title];
        }
        $other = $this->sameCategory($tool, 1)->first();

        return $other ? ['url' => url('/'.$other->slug), 'label' => 'More '.$tool->category->name.': '.$other->name] : null;
    }

    /** Number of distinct platforms across published tools. */
    public function platformCount(): int
    {
        return Tool::published()->get(['platforms'])->pluck('platforms')->flatten()->filter()->unique()->count();
    }

    public function hasPublished(): bool
    {
        return Tool::published()->exists();
    }

    /**
     * Markdown page of a tool: "index" or a supporting page such as "how-to-install".
     *
     * @return array{title: string, description: string, html: string}|null
     */
    public function page(Tool $tool, string $page = 'index'): ?array
    {
        if (! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $page)) {
            return null;
        }

        return $this->content->fromFile($this->path()."/{$tool->slug}/{$page}.md");
    }

    /** @return list<string> supporting page slugs (all *.md except index; how-to-install only while install_page is on) */
    public function supportingPages(Tool $tool): array
    {
        $pages = [];
        foreach (glob($this->path()."/{$tool->slug}/*.md") ?: [] as $file) {
            $name = basename($file, '.md');
            if ($name === 'how-to-install' && $tool->install_page === false) {
                continue;
            }
            if ($name !== 'index' && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $name)) {
                $pages[] = $name;
            }
        }
        sort($pages);

        return $pages;
    }
}
