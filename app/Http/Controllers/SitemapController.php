<?php

namespace App\Http\Controllers;

use App\Core\ToolRegistry;
use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /** Published, indexable pages only (BLUEPRINT: no drafts, no noindex pages). */
    public function __invoke(ToolRegistry $tools): Response
    {
        $urls = collect(['/', '/categories', '/about', '/contact', '/privacy'])->map(fn ($p) => ['loc' => url($p)]);

        Category::published()->whereHas('tools', fn ($q) => $q->published())->orderBy('sort_order')->get()
            ->each(fn ($c) => $urls->push(['loc' => url('/'.$c->slug)]));

        foreach ($tools->all() as $tool) {
            $urls->push(['loc' => url('/'.$tool->slug)]);
            foreach ($tools->supportingPages($tool) as $page) {
                $urls->push(['loc' => url("/{$tool->slug}/{$page}")]);
            }
        }

        $posts = BlogPost::published()->latest('published_at')->get();
        if ($posts->isNotEmpty()) {
            $urls->push(['loc' => url('/blog')]);
        }
        foreach ($posts as $post) {
            $urls->push([
                'loc' => url('/blog/'.$post->slug),
                'lastmod' => ($post->content_updated_at ?? $post->published_at)->toDateString(),
            ]);
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $lastmod = isset($u['lastmod']) ? "<lastmod>{$u['lastmod']}</lastmod>" : '';
            $xml .= '  <url><loc>'.e($u['loc'])."</loc>{$lastmod}</url>\n";
        }

        return response($xml."</urlset>\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
