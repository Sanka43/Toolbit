<?php

namespace App\Core;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\ExternalLink\ExternalLinkExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\MarkdownConverter;

/**
 * Loads markdown files from content/ and renders them to HTML.
 * Returns null when the file does not exist.
 */
class ContentManager
{
    /** @return array{title: string, description: string, html: string}|null */
    public function get(string $path): ?array
    {
        if (! preg_match('#^[a-z0-9/-]+$#', $path)) {
            return null;
        }

        return $this->fromFile(base_path("content/{$path}.md"));
    }

    /** Render untrusted Markdown (e.g. GitHub release notes): raw HTML escaped, external links nofollow/noopener. */
    public function untrusted(string $markdown): string
    {
        $environment = new Environment([
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'external_link' => ['internal_hosts' => ['toolbit.vip'], 'nofollow' => 'external', 'noopener' => 'external', 'noreferrer' => ''],
        ]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);
        $environment->addExtension(new ExternalLinkExtension);

        return (string) (new MarkdownConverter($environment))->convert($markdown);
    }

    /** @return array{title: string, description: string, html: string}|null */
    public function fromFile(string $file): ?array
    {
        if (! is_file($file)) {
            return null;
        }

        [$meta, $body] = $this->parse($file);

        return [
            'title' => (string) ($meta['title'] ?? ''),
            'description' => (string) ($meta['description'] ?? ''),
            'html' => $this->render($body),
        ];
    }

    /** Render our own Markdown (raw HTML is still escaped). */
    public function render(string $markdown): string
    {
        $environment = new Environment(['html_input' => 'escape', 'allow_unsafe_links' => false]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);

        return (string) (new MarkdownConverter($environment))->convert($markdown);
    }

    /** @return array{0: array<string, string>, 1: string} front matter and Markdown body */
    public function parse(string $file): array
    {
        return $this->splitFrontMatter((string) file_get_contents($file));
    }

    /**
     * Minimal front matter: flat `key: value` lines (optionally quoted) between --- fences.
     *
     * @return array{0: array<string, string>, 1: string}
     */
    private function splitFrontMatter(string $raw): array
    {
        $raw = str_replace("\r\n", "\n", $raw);
        if (! preg_match('/\A---\n(.*?)\n---\n?(.*)\z/s', $raw, $m)) {
            return [[], $raw];
        }

        $meta = [];
        foreach (explode("\n", $m[1]) as $line) {
            if (preg_match('/^([A-Za-z0-9_-]+):\s*(.*)$/', $line, $kv)) {
                $value = trim($kv[2]);
                if (preg_match('/^"(.*)"$/', $value, $q)) {
                    $value = stripcslashes($q[1]);
                } elseif (preg_match("/^'(.*)'$/", $value, $q)) {
                    $value = str_replace("''", "'", $q[1]);
                }
                $meta[$kv[1]] = $value;
            }
        }

        return [$meta, $m[2]];
    }
}
