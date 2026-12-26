<?php

namespace App\Http\Controllers;

use App\Core\ContentManager;
use App\Core\ToolRegistry;
use Illuminate\Http\RedirectResponse;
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
        $page = $this->tools->page($tool);
        $sameCategory = $this->tools->sameCategory($tool);

        return view($view, [
            'tool' => $tool,
            'page' => $page,
            'overview' => $this->overview($page['html'] ?? ''),
            'pages' => $this->tools->supportingPages($tool),
            'sameCategory' => $sameCategory,
            'related' => $this->tools->related($tool, 3, $sameCategory),
            'installSteps' => $install ? $this->installSections($install['html']) : [],
            // Merged guide (install_page false): the whole guide lives in the tool page's #install panel.
            'installMerged' => $install && $tool->install_page === false ? $this->mergedInstall($install['html']) : null,
            'releaseNotes' => $tool->release_notes ? $this->content->untrusted($tool->release_notes) : null,
        ]);
    }

    public function page(string $slug, string $page): View|RedirectResponse
    {
        $tool = $this->tools->find($slug);
        abort_if($tool === null || $page === 'index', 404);
        if ($page === 'how-to-install' && $tool->install_page === false) {
            return redirect()->to(url('/'.$tool->slug).'#install', 301);
        }
        $content = $this->tools->page($tool, $page);
        abort_if($content === null, 404);

        return view('tools.supporting', [
            'tool' => $tool, 'page' => $content, 'pageSlug' => $page, 'pages' => $this->tools->supportingPages($tool),
            'nextStep' => $page === 'how-to-install' ? $this->tools->nextStep($tool) : null,
        ]);
    }

    /**
     * Split the rendered index page into its intro, H2 sections and FAQ (H3 questions), so each gets its own card.
     *
     * @return array{intro: string, sections: list<array{title: string, html: string}>, faqs: list<array{q: string, html: string}>}
     */
    private function overview(string $html): array
    {
        $text = fn (string $s) => trim(html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5));
        $parts = preg_split('#<h2>(.*?)</h2>#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [''];
        $out = ['intro' => trim(preg_replace('#<h1>.*?</h1>#s', '', $parts[0], 1)), 'sections' => [], 'faqs' => []];

        for ($i = 1; $i + 1 < count($parts); $i += 2) {
            $title = $text($parts[$i]);
            $body = trim($parts[$i + 1]);
            // Same headings as StructuredData::faqPage(), so the visible FAQ always matches the JSON-LD.
            if (preg_match('/^(?:FAQ|Frequently asked questions)$/i', $title) && str_starts_with($body, '<h3>')) {
                $qs = preg_split('#<h3>(.*?)</h3>#s', $body, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [];
                for ($j = 1; $j + 1 < count($qs); $j += 2) {
                    $out['faqs'][] = ['q' => $text($qs[$j]), 'html' => trim($qs[$j + 1])];
                }
            } else {
                $out['sections'][] = ['title' => $title, 'html' => $body];
            }
        }

        return $out;
    }

    /**
     * A merged install guide: intro text, platform tabs, then every other H2 section (steps, troubleshooting).
     *
     * @return array{intro: string, sections: list<array{title: string, html: string}>}
     */
    private function mergedInstall(string $html): array
    {
        $tabs = array_column($this->installSections($html), 'label');
        $parts = preg_split('#<h2>(.*?)</h2>#s', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [''];
        $out = ['intro' => trim(preg_replace('#<h1>.*?</h1>#s', '', $parts[0], 1)), 'sections' => []];
        for ($i = 1; $i + 1 < count($parts); $i += 2) {
            $title = trim(html_entity_decode(strip_tags($parts[$i])));
            if (! in_array($title, $tabs, true)) {
                $out['sections'][] = ['title' => $title, 'html' => trim($parts[$i + 1])];
            }
        }

        return $out;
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
