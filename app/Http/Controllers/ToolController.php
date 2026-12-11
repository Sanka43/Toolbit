<?php

namespace App\Http\Controllers;

use App\Core\ToolRegistry;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function __construct(private ToolRegistry $tools) {}

    /** Root-level slug: a published tool wins, otherwise it is a category page (slugs never overlap, see tools:sync). */
    public function show(string $slug, SiteController $site): View
    {
        $tool = $this->tools->find($slug);
        if ($tool === null) {
            return $site->category($slug);
        }

        $view = view()->exists("tools.{$slug}") ? "tools.{$slug}" : 'tools.show';

        return view($view, [
            'tool' => $tool,
            'page' => $this->tools->page($tool),
            'pages' => $this->tools->supportingPages($tool),
            'related' => $this->tools->related($tool),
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
}
