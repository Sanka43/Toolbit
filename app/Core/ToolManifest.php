<?php

namespace App\Core;

use InvalidArgumentException;

/**
 * Reads and validates tools/<slug>/tool.json. Schema: docs/tool-manifest.md.
 * Manifests are data only; nothing in them is executed.
 */
class ToolManifest
{
    public const ALLOWED_HOSTS = ['github.com', 'objects.githubusercontent.com', 'release-assets.githubusercontent.com'];

    public const PLATFORMS = ['windows', 'macos', 'linux', 'android', 'ios', 'web'];

    public const STATUSES = ['draft', 'published'];

    /** Root-level site paths a tool slug may not take. */
    public const RESERVED = ['all-tools', 'categories', 'blog', 'about', 'contact', 'privacy', 'search', 'sitemap', 'build', 'storage', 'up'];

    private const SLUG = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /** GitHub owner: 1-39 alnum/hyphen, no leading/trailing hyphen. Repo: 1-100 of [A-Za-z0-9._-], not "." or "..". */
    private const REPO = '/^(?!-)[A-Za-z0-9-]{1,39}(?<!-)\/(?!\.{1,2}$)[A-Za-z0-9._-]{1,100}$/';

    /**
     * Load and validate a manifest folder.
     *
     * @param  list<string>|null  $categories  known category slugs (null = skip the check)
     * @return array<string, mixed> the normalised manifest
     *
     * @throws InvalidArgumentException with all problems joined
     */
    public static function load(string $dir, ?array $categories = null): array
    {
        $folder = basename($dir);
        $file = $dir.DIRECTORY_SEPARATOR.'tool.json';
        if (! is_file($file)) {
            throw new InvalidArgumentException("{$folder}: tool.json is missing");
        }

        $data = json_decode((string) file_get_contents($file), true);
        if (! is_array($data) || array_is_list($data)) {
            throw new InvalidArgumentException("{$folder}: tool.json is not a JSON object (".json_last_error_msg().')');
        }

        $errors = self::errors($data, $folder, $categories);
        if ($errors !== []) {
            throw new InvalidArgumentException("{$folder}: ".implode('; ', $errors));
        }

        return self::normalise($data);
    }

    /**
     * @param  array<string, mixed>  $m
     * @param  list<string>|null  $categories
     * @return list<string>
     */
    public static function errors(array $m, string $folder, ?array $categories = null): array
    {
        $e = [];

        foreach (['name', 'slug', 'category', 'status', 'repo', 'description'] as $key) {
            if (! isset($m[$key]) || ! is_string($m[$key]) || trim($m[$key]) === '') {
                $e[] = "{$key} is required and must be a non-empty string";
            }
        }
        if ($e !== []) {
            return $e;
        }

        if (! preg_match(self::SLUG, $m['slug'])) {
            $e[] = 'slug must be lowercase letters, digits and single hyphens';
        }
        if ($m['slug'] !== $folder) {
            $e[] = "slug \"{$m['slug']}\" must equal the folder name \"{$folder}\"";
        }
        if (! in_array($m['status'], self::STATUSES, true)) {
            $e[] = 'status must be draft or published';
        }
        if ($categories !== null && ! in_array($m['category'], $categories, true)) {
            $e[] = "category \"{$m['category']}\" does not exist";
        }
        if (in_array($m['slug'], [...($categories ?? []), ...self::RESERVED], true)) {
            $e[] = "slug \"{$m['slug']}\" is reserved (category or site page)";
        }
        if (mb_strlen($m['name']) > 100 || mb_strlen($m['description']) > 300) {
            $e[] = 'name max 100 and description max 300 characters';
        }

        $repoOk = (bool) preg_match(self::REPO, $m['repo']);
        if (! $repoOk) {
            $e[] = 'repo must be "owner/repo" using GitHub name rules';
        }

        foreach (['version', 'license', 'released_at', 'file_size'] as $key) {
            if (isset($m[$key]) && (! is_string($m[$key]) || mb_strlen($m[$key]) > 50)) {
                $e[] = "{$key} must be a string (max 50)";
            }
        }
        if (isset($m['released_at']) && is_string($m['released_at']) && strtotime($m['released_at']) === false) {
            $e[] = 'released_at must be a date';
        }
        if (isset($m['license_file']) && (! is_string($m['license_file']) || ! preg_match('#^[A-Za-z0-9._-]+(/[A-Za-z0-9._-]+)*$#', $m['license_file']) || str_contains($m['license_file'], '..') || mb_strlen($m['license_file']) > 100)) {
            $e[] = 'license_file must be a relative repo file path (letters, digits, . _ - /; max 100)';
        }
        if (isset($m['install_page']) && ! is_bool($m['install_page'])) {
            $e[] = 'install_page must be true or false';
        }
        if (isset($m['featured']) && ! is_bool($m['featured'])) {
            $e[] = 'featured must be true or false';
        }
        if (isset($m['sort_order']) && (! is_int($m['sort_order']) || $m['sort_order'] < 0)) {
            $e[] = 'sort_order must be a non-negative integer';
        }
        if (isset($m['homepage']) && (! is_string($m['homepage']) || ! self::isHttps($m['homepage']))) {
            $e[] = 'homepage must be an https:// URL';
        }

        $link = function (mixed $url, string $label) use (&$e, $m, $repoOk): void {
            if (! is_string($url) || ! self::isHttps($url)) {
                $e[] = "{$label} must be an https:// URL";

                return;
            }
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            if (! in_array($host, self::ALLOWED_HOSTS, true)) {
                $e[] = "{$label} host \"{$host}\" is not allowed";

                return;
            }
            if ($host === 'github.com' && $repoOk && ! str_starts_with(strtolower($url), strtolower("https://github.com/{$m['repo']}/"))) {
                $e[] = "{$label} must point inside https://github.com/{$m['repo']}/";
            }
        };

        $download = $m['download'] ?? null;
        if (! is_array($download) || ! isset($download['fallback'])) {
            $e[] = 'download.fallback is required';
        } else {
            $link($download['fallback'], 'download.fallback');
            if (isset($download['url'])) {
                $link($download['url'], 'download.url');
            }
        }

        $downloads = $m['downloads'] ?? [];
        if (! is_array($downloads) || ! array_is_list($downloads)) {
            $e[] = 'downloads must be a list';
            $downloads = [];
        }
        $seen = [];
        foreach ($downloads as $i => $d) {
            $p = "downloads[{$i}]";
            if (! is_array($d)) {
                $e[] = "{$p} must be an object";

                continue;
            }
            if (! in_array($d['platform'] ?? null, self::PLATFORMS, true)) {
                $e[] = "{$p}.platform must be one of ".implode(', ', self::PLATFORMS);
            } elseif (isset($seen[$d['platform']])) {
                $e[] = "{$p}.platform \"{$d['platform']}\" is listed twice";
            } else {
                $seen[$d['platform']] = true;
            }
            foreach (['label', 'file'] as $key) {
                if (! is_string($d[$key] ?? null) || trim($d[$key]) === '' || mb_strlen($d[$key]) > 150) {
                    $e[] = "{$p}.{$key} is required (max 150)";
                }
            }
            if (is_string($d['file'] ?? null) && preg_match('#[/\\\\]#', $d['file'])) {
                $e[] = "{$p}.file must be a file name, not a path";
            }
            $link($d['url'] ?? null, "{$p}.url");
            if (isset($d['size_bytes']) && (! is_int($d['size_bytes']) || $d['size_bytes'] <= 0)) {
                $e[] = "{$p}.size_bytes must be a positive integer";
            }
        }

        if (isset($m['platforms']) && (! is_array($m['platforms']) || array_diff($m['platforms'], self::PLATFORMS) !== [])) {
            $e[] = 'platforms must only contain '.implode(', ', self::PLATFORMS);
        }
        if (isset($m['features']) && (! is_array($m['features']) || ! array_is_list($m['features'])
            || collect($m['features'])->contains(fn ($f) => ! is_string($f)))) {
            $e[] = 'features must be a list of strings';
        }
        if (isset($m['screenshots'])) {
            if (! is_array($m['screenshots']) || ! array_is_list($m['screenshots'])) {
                $e[] = 'screenshots must be a list';
            } else {
                foreach ($m['screenshots'] as $i => $s) {
                    if (! is_array($s) || ! is_string($s['file'] ?? null) || ! preg_match('/^[A-Za-z0-9_-]+\.(webp|png|jpe?g)$/', $s['file'])
                        || ! is_string($s['alt'] ?? null) || trim($s['alt']) === '') {
                        $e[] = "screenshots[{$i}] needs file (name.webp|png|jpg) and alt";
                    }
                }
            }
        }

        return $e;
    }

    private static function isHttps(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && strtolower((string) parse_url($url, PHP_URL_SCHEME)) === 'https'
            && parse_url($url, PHP_URL_USER) === null;
    }

    /**
     * @param  array<string, mixed>  $m
     * @return array<string, mixed>
     */
    private static function normalise(array $m): array
    {
        $downloads = array_map(fn (array $d) => [
            'platform' => $d['platform'],
            'label' => $d['label'],
            'file' => $d['file'],
            'url' => $d['url'],
            'size_bytes' => $d['size_bytes'] ?? null,
        ], $m['downloads'] ?? []);

        $platforms = $m['platforms'] ?? array_column($downloads, 'platform');

        return [
            'name' => trim($m['name']),
            'slug' => $m['slug'],
            'category' => $m['category'],
            'status' => $m['status'],
            'repo' => $m['repo'],
            'description' => trim($m['description']),
            'homepage' => $m['homepage'] ?? null,
            'version' => $m['version'] ?? null,
            'released_at' => $m['released_at'] ?? null,
            'license' => $m['license'] ?? null,
            'license_file' => $m['license_file'] ?? null,
            'file_size' => $m['file_size'] ?? null,
            'download_url' => $m['download']['url'] ?? ($downloads[0]['url'] ?? null),
            'fallback_url' => $m['download']['fallback'],
            'downloads' => $downloads,
            'platforms' => array_values(array_unique($platforms)),
            'features' => $m['features'] ?? [],
            'screenshots' => $m['screenshots'] ?? [],
            'install_page' => $m['install_page'] ?? true,
            'featured' => $m['featured'] ?? false,
            'sort_order' => $m['sort_order'] ?? 0,
        ];
    }
}
