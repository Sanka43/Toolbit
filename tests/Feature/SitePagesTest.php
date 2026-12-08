<?php

use App\Models\Category;
use App\Models\Tool;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed(CategorySeeder::class));

it('renders each static route', function (string $uri) {
    $this->get($uri)->assertOk()
        ->assertSee('<link rel="canonical" href="'.url($uri === '/' ? '/' : $uri).'">', false)
        ->assertSee('<meta name="description"', false);
})->with(['/', '/all-tools', '/categories', '/about', '/contact', '/privacy', '/blog']);

it('renders each seeded category page with a single h1', function (string $slug) {
    $this->get("/{$slug}")->assertSee('"@context":"https://schema.org"', false);
    $html = $this->get("/{$slug}")->assertOk()->getContent();

    expect(substr_count($html, '<h1'))->toBe(1);
})->with(['text-tools', 'image-tools', 'pdf-tools', 'calculators', 'developer-tools', 'generators', 'network-tools', 'date-time-tools']);

it('gives every page a unique title', function () {
    $uris = ['/', '/all-tools', '/categories', '/about', '/contact', '/privacy', '/blog', '/text-tools', '/pdf-tools'];
    $titles = collect($uris)->map(function ($uri) {
        preg_match('#<title>(.*?)</title>#s', $this->get($uri)->getContent(), $m);

        return $m[1] ?? '';
    });

    expect($titles->filter()->unique())->toHaveCount(count($uris));
});

it('returns 404 for unknown and unpublished slugs', function () {
    $this->get('/not-a-category')->assertNotFound();
    Category::where('slug', 'pdf-tools')->update(['status' => 'draft']);
    $this->get('/pdf-tools')->assertNotFound();
});

it('noindexes the empty blog and tool index', function () {
    $this->get('/blog')->assertSee('noindex', false);
    $this->get('/all-tools')->assertSee('noindex', false);
});

it('hides homepage tool sections when there are no published tools', function () {
    $this->get('/')->assertDontSee('Popular tools')->assertDontSee('Recently added')->assertSee('Browse by category');
});

it('shows published tools on the homepage and search', function () {
    Tool::create([
        'name' => 'Word Counter', 'slug' => 'word-counter', 'module_name' => 'WordCounter',
        'category_id' => Category::where('slug', 'text-tools')->value('id'),
        'status' => 'published', 'is_featured' => true,
    ]);

    $this->get('/')->assertSee('Popular tools')->assertSee('Word Counter');
    $this->get('/all-tools?q=word')->assertSee('Word Counter')->assertSee('noindex', false);
    $this->get('/all-tools?q=zzz')->assertSee('No tools match');
});

it('renders no ad slot when ads are disabled', function () {
    config(['ads.enabled' => false]);
    Tool::create([
        'name' => 'Word Counter', 'slug' => 'word-counter', 'module_name' => 'WordCounter',
        'category_id' => Category::where('slug', 'text-tools')->value('id'),
        'status' => 'published', 'is_featured' => true,
    ]);

    $this->get('/')->assertOk()->assertDontSee('Advertisement')->assertDontSee('data-ad-slot', false);
});

it('renders the ad slot when ads are enabled', function () {
    config(['ads.enabled' => true]);

    $this->blade('<x-ad-slot name="home-banner" />')->assertSee('data-ad-slot="home-banner"', false);
    $this->blade('<x-ad-slot name="unknown" />')->assertDontSee('data-ad-slot', false);
});

it('ignores array search queries', function () {
    $this->get('/all-tools?q[]=x')->assertOk();
});

it('noindexes empty categories and avoids double brand in titles', function () {
    $this->get('/text-tools')->assertSee('noindex, follow', false);
    $this->get('/about')->assertSee('<title>About Toolbit</title>', false);
});
