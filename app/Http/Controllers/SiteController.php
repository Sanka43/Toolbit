<?php

namespace App\Http\Controllers;

use App\Core\ContentManager;
use App\Core\StructuredData;
use App\Core\ToolRegistry;
use App\Models\BlogPost;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function __construct(private ContentManager $content, private ToolRegistry $tools) {}

    public function home(StructuredData $sd): View
    {
        $faqs = array_values(array_filter((array) config('home.faq', []), fn ($f) => is_array($f) && trim((string) ($f['q'] ?? '')) !== '' && trim((string) ($f['a'] ?? '')) !== ''));
        $homeUrl = url('/');

        return view('pages.home', [
            'homeCategories' => $this->publishedCategories()->where('tools_count', '>', 0)->values(),
            'featuredTools' => $this->tools->featured(6),
            'latestTools' => $this->tools->recent(6),
            'platformCount' => $this->tools->platformCount(),
            'faqs' => $faqs,
            'homeJsonLd' => array_values(array_filter([
                $sd->organization($homeUrl),
                $sd->webSite($homeUrl, route('tools.index')),
                $sd->faqFromItems($faqs),
            ])),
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
            'intro' => $q === '' ? $this->content->get('hubs/all-tools') : null,
        ]);
    }

    public function categoryIndex(): View
    {
        return view('pages.categories', ['categories' => $this->publishedCategories(), 'intro' => $this->content->get('hubs/categories')]);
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
