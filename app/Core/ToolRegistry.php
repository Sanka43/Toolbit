<?php

namespace App\Core;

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

    /** Same category first, then featured, never the tool itself. */
    public function related(Tool $tool, int $limit = 4): Collection
    {
        $same = Tool::published()->with('category')->where('category_id', $tool->category_id)
            ->whereKeyNot($tool->getKey())->orderBy('sort_order')->orderBy('name')->limit($limit)->get();
        if ($same->count() >= $limit) {
            return $same;
        }

        return $same->concat(Tool::published()->with('category')->whereKeyNot([$tool->getKey(), ...$same->modelKeys()])
            ->orderByDesc('is_featured')->orderBy('name')->limit($limit - $same->count())->get());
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

    /** @return list<string> supporting page slugs (all *.md except index) */
    public function supportingPages(Tool $tool): array
    {
        $pages = [];
        foreach (glob($this->path()."/{$tool->slug}/*.md") ?: [] as $file) {
            $name = basename($file, '.md');
            if ($name !== 'index' && preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $name)) {
                $pages[] = $name;
            }
        }
        sort($pages);

        return $pages;
    }
}
