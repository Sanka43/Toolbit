<?php

namespace App\Http\Controllers;

use App\Core\ContentManager;
use App\Core\ToolRegistry;
use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function __construct(private ContentManager $content, private ToolRegistry $tools) {}

    public function home(): View
    {
        return view('pages.home', [
            'categories' => $this->publishedCategories(),
            'popularTools' => $this->tools->featured(6),
            'recentTools' => $this->tools->recent(6),
            'posts' => BlogPost::published()->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function allTools(Request $request): View
    {
        $q = $request->query('q', '');
        $q = is_string($q) ? trim($q) : '';
        $q = mb_substr($q, 0, 100);

        $tools = $q === '' ? $this->tools->all() : $this->tools->search($q);

        return view('pages.all-tools', [
            'q' => $q,
            'tools' => $tools,
            'hasTools' => $this->tools->hasPublished(),
        ]);
    }

    public function categoryIndex(): View
    {
        return view('pages.categories', ['categories' => $this->publishedCategories()]);
    }

    public function category(string $slug): View
    {
        $category = Category::published()->where('slug', $slug)->firstOrFail();
        $page = $this->content->get("categories/{$slug}");

        return view('pages.category', [
            'category' => $category,
            'page' => $page,
            'tools' => $this->tools->inCategory($category),
            'otherCategories' => $this->publishedCategories()->where('id', '!=', $category->id),
        ]);
    }

    public function page(string $slug): View
    {
        $page = $this->content->get("pages/{$slug}");
        abort_if($page === null, 404);

        return view('pages.content', ['page' => $page, 'slug' => $slug]);
    }

    public function blog(): View
    {
        return view('pages.blog', [
            'posts' => BlogPost::published()->latest('published_at')->paginate(12),
        ]);
    }

    private function publishedCategories()
    {
        return Category::published()
            ->withCount(['tools' => fn ($q) => $q->published()])
            ->orderBy('sort_order')->get();
    }
}
