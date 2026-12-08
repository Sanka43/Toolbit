<?php

namespace App\Http\Controllers;

use App\Core\ContentManager;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function __construct(private ContentManager $content) {}

    public function home(): View
    {
        return view('pages.home', [
            'categories' => $this->publishedCategories(),
            'popularTools' => Tool::published()->with('category')->where('is_featured', true)->orderBy('sort_order')->limit(6)->get(),
            'recentTools' => Tool::published()->with('category')->latest()->limit(6)->get(),
            'posts' => BlogPost::published()->latest('published_at')->limit(3)->get(),
        ]);
    }

    public function allTools(Request $request): View
    {
        $q = $request->query('q', '');
        $q = is_string($q) ? trim($q) : '';
        $q = mb_substr($q, 0, 100);

        $tools = Tool::published()->with('category')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', '%'.addcslashes($q, '%_\\').'%')
                ->orWhere('description', 'like', '%'.addcslashes($q, '%_\\').'%')))
            ->orderBy('name')->get();

        return view('pages.all-tools', [
            'q' => $q,
            'tools' => $tools,
            'hasTools' => Tool::published()->exists(),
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
            'tools' => $category->tools()->published()->orderBy('sort_order')->orderBy('name')->get(),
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
