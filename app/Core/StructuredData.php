<?php

namespace App\Core;

use App\Models\BlogPost;
use App\Models\Tool;

/**
 * Builds schema.org JSON-LD for tool pages from manifest/DB data only.
 * Never adds ratings, reviews or counts (CLAUDE.md rule 7).
 */
class StructuredData
{
    private const OS = [
        'windows' => 'Windows', 'macos' => 'macOS', 'linux' => 'Linux',
        'android' => 'Android', 'ios' => 'iOS', 'web' => 'Web browser',
    ];

    private const CATEGORY = [
        'games' => 'GameApplication',
        'developer-tools' => 'DeveloperApplication',
    ];

    /**
     * @param  list<string>  $screenshots  built URLs of the screenshots shown on the page
     */
    public function softwareApplication(Tool $tool, string $url, array $screenshots = []): array
    {
        $downloads = collect($tool->downloads ?? [])->pluck('url')->filter()->values()->all();
        if ($downloads === [] && ($tool->download_url ?? null)) {
            $downloads = [$tool->download_url];
        }

        $data = [
            '@'.'context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => $tool->name,
            'description' => $tool->description,
            'url' => $url,
            'applicationCategory' => self::CATEGORY[$tool->category?->slug] ?? 'UtilitiesApplication',
            'operatingSystem' => collect($tool->platforms ?? [])->map(fn ($p) => self::OS[$p] ?? null)->filter()->implode(', ') ?: null,
            'softwareVersion' => $tool->version ?: null,
            'downloadUrl' => count($downloads) === 1 ? $downloads[0] : ($downloads ?: null),
            'license' => $tool->license && strtoupper($tool->license) !== 'NOASSERTION'
                ? 'https://spdx.org/licenses/'.rawurlencode($tool->license).'.html' : null,
            'sameAs' => array_values(array_filter([$tool->repo_url ?? null, $tool->homepage_url ?? null])) ?: null,
            // released_at is the release date of softwareVersion (manifest/GitHub), never a page-updated date.
            'datePublished' => $tool->version && $tool->released_at ? $tool->released_at->toDateString() : null,
            'author' => $this->repoOwner($tool->repo_url ?? null),
            'image' => ($icon = $tool->iconUrl()) ? $this->absolute($icon) : null,
            'screenshot' => array_map(fn (string $s) => $this->absolute($s), $screenshots) ?: null,
        ];

        return array_filter($data, fn ($v) => $v !== null && $v !== '');
    }

    /** The project behind the tool (GitHub repo owner), never Toolbit. */
    private function repoOwner(?string $repoUrl): ?array
    {
        if (! $repoUrl || ! preg_match('#^https://github\.com/([A-Za-z0-9-]+)/[^/]+/?$#', $repoUrl, $m)) {
            return null;
        }

        return ['@type' => 'Organization', 'name' => $m[1], 'url' => 'https://github.com/'.$m[1]];
    }

    private function absolute(string $u): string
    {
        return str_starts_with($u, 'http') ? $u : url($u);
    }

    public function article(BlogPost $post, string $url, ?string $image): array
    {
        $publisher = ['@type' => 'Organization', 'name' => 'Toolbit', 'url' => url('/')];

        return array_filter([
            '@'.'context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->meta_description,
            'image' => $image,
            'datePublished' => $post->published_at->toIso8601String(),
            'dateModified' => ($post->content_updated_at ?? $post->published_at)->toIso8601String(),
            'author' => $publisher,
            'publisher' => $publisher,
            'mainEntityOfPage' => $url,
        ]);
    }

    /** FAQPage from a "Frequently asked questions"/"FAQ" H2 with H3 questions in rendered HTML. */
    public function faqPage(string $html): ?array
    {
        if (! preg_match('#<h2[^>]*>\s*(?:FAQ|Frequently asked questions)\s*</h2>(.*?)(?=<h2|\z)#is', $html, $m)) {
            return null;
        }
        preg_match_all('#<h3[^>]*>(.*?)</h3>(.*?)(?=<h3|\z)#is', $m[1], $qs, PREG_SET_ORDER);
        $clean = fn (string $s) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5)));
        $items = [];
        foreach ($qs as $q) {
            $question = $clean($q[1]);
            $answer = $clean($q[2]);
            if ($question !== '' && $answer !== '') {
                $items[] = ['@type' => 'Question', 'name' => $question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
            }
        }

        return $items ? ['@'.'context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $items] : null;
    }

    /** @param list<array{q: string, a: string}> $items */
    public function faqFromItems(array $items): ?array
    {
        $entities = [];
        foreach ($items as $item) {
            $q = trim((string) ($item['q'] ?? ''));
            $a = trim((string) ($item['a'] ?? ''));
            if ($q !== '' && $a !== '') {
                $entities[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
            }
        }

        return $entities ? ['@'.'context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities] : null;
    }

    public function organization(string $homeUrl): array
    {
        return ['@'.'context' => 'https://schema.org', '@type' => 'Organization', '@id' => $homeUrl.'#organization', 'name' => 'Toolbit', 'url' => $homeUrl];
    }

    /** WebSite with a SearchAction aimed at the real search page (/all-tools?q=). */
    public function webSite(string $homeUrl, string $searchUrl): array
    {
        return [
            '@'.'context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $homeUrl.'#website',
            'name' => 'Toolbit',
            'url' => $homeUrl,
            'publisher' => ['@id' => $homeUrl.'#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => ['@type' => 'EntryPoint', 'urlTemplate' => $searchUrl.'?q={search_term_string}'],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    public static function encode(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    }
}
