<?php

namespace App\Http\Controllers;

use App\Core\ContentManager;
use App\Core\StructuredData;
use App\Core\ToolRegistry;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function show(string $slug, ContentManager $content, StructuredData $sd, ToolRegistry $tools): View
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();
        $html = $content->render($post->content);
        $url = url('/blog/'.$post->slug);
        $image = $post->featured_image ? url(Vite::asset('resources/images/blog/'.$post->featured_image)) : null;
        $faq = $sd->faqPage($html);

        [$html, $toc] = $this->withAnchors($html);

        return view('pages.blog-post', [
            'post' => $post,
            'html' => $html,
            'toc' => $toc,
            'url' => $url,
            'image' => $image,
            'tool' => $post->tool_slug ? $tools->find($post->tool_slug) : null,
            'jsonLd' => array_values(array_filter([$sd->article($post, $url, $image), $faq])),
        ]);
    }

    /**
     * Give H2/H3 headings stable ids and list the H2s for the table of contents.
     *
     * @return array{0: string, 1: list<array{id: string, label: string}>}
     */
    private function withAnchors(string $html): array
    {
        $toc = [];
        $used = [];
        $html = preg_replace_callback('#<h([23])>(.*?)</h\1>#s', function (array $m) use (&$toc, &$used) {
            $label = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5));
            $id = $base = Str::slug($label) ?: 'section';
            for ($i = 2; isset($used[$id]); $i++) {
                $id = "{$base}-{$i}";
            }
            $used[$id] = true;
            if ($m[1] === '2') {
                $toc[] = ['id' => $id, 'label' => $label];
            }

            return "<h{$m[1]} id=\"{$id}\">{$m[2]}</h{$m[1]}>";
        }, $html);

        return [$html, $toc];
    }
}
