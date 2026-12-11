<?php

namespace App\Http\Controllers;

use App\Core\ContentManager;
use App\Core\ToolRegistry;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function __construct(private ToolRegistry $tools, private ContentManager $content) {}

    /** Root-level slug: a published tool wins, otherwise it is a category page (slugs never overlap, see tools:sync). */
    public function show(string $slug, SiteController $site): View
    {
        $tool = $this->tools->find($slug);
        if ($tool === null) {
            return $site->category($slug);
        }

        $view = view()->exists("tools.{$slug}") ? "tools.{$slug}" : 'tools.show';
        $install = $this->tools->page($tool, 'how-to-install');

        return view($view, [
            'tool' => $tool,
            'page' => $this->tools->page($tool),
            'pages' => $this->tools->supportingPages($tool),
            'related' => $this->tools->related($tool),
            'installSteps' => $install ? $this->installSections($install['html']) : [],
            'releaseNotes' => $tool->release_notes ? $this->content->untrusted($tool->release_notes) : null,
        ]);
    }

    public function page(string $slug, string $page): View
    {
        $tool = $this->tools->find($slug);
        abort_if($tool === null || $page === 'index', 404);
        $content = $this->tools->page($tool, $page);
        abort_if($content === null, 404);

        return view('tools.supporting', ['tool' => $tool, 'page' => $content, 'pageSlug' => $page]);
    }

    /**
     * Split the rendered how-to-install page into one tab per platform (its H2 sections).
     *
     * @return list<array{platform: string, label: string, html: string}>
     */
    private function installSections(string $html): array
    {
        $parts = preg_split('#<h2>(.*?)</h2>#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
        $sections = [];
        for ($i = 1; $i + 1 < count($parts); $i += 2) {
            $label = trim(html_entity_decode(strip_tags($parts[$i])));
            $platform = collect(['windows', 'android', 'linux', 'macos', 'ios', 'web'])
                ->first(fn ($p) => str_contains(strtolower($label), $p === 'web' ? 'browser' : $p))
                ?? (str_contains(strtolower($label), 'web') ? 'web' : null);
            if ($platform !== null) {
                $sections[] = ['platform' => $platform, 'label' => $label, 'html' => trim($parts[$i + 1])];
            }
        }

        return $sections;
    }
}
