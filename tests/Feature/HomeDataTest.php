<?php

use App\Models\Category;
use App\Models\Tool;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed(CategorySeeder::class));

function homeTool(string $slug, string $category, string $status = 'published', bool $featured = false): Tool
{
    return Tool::create([
        'name' => ucfirst($slug), 'slug' => $slug, 'description' => "{$slug} description",
        'category_id' => Category::where('slug', $category)->value('id'), 'status' => $status, 'is_featured' => $featured,
        'version' => 'v1.2.3', 'platforms' => ['windows', 'linux'],
        'repo_url' => "https://github.com/o/{$slug}", 'fallback_url' => "https://github.com/o/{$slug}/releases/latest",
    ]);
}

function homeJsonLd($response): array
{
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $response->getContent(), $m);

    return collect($m[1])->map(fn ($j) => json_decode($j, true))->keyBy('@type')->all();
}

it('lists only categories with published tools, with published-only counts', function () {
    $cats = Category::published()->orderBy('sort_order')->pluck('slug');
    homeTool('alpha', $cats[0]);
    homeTool('beta', $cats[0]);
    homeTool('gamma', $cats[0], 'draft');
    homeTool('delta', $cats[1], 'draft');

    $home = $this->get('/')->assertOk()->viewData('homeCategories');

    expect($home->pluck('slug')->all())->toBe([$cats[0]])
        ->and($home->first()->tools_count)->toBe(2);
});

it('gives featured and latest published tools with manifest version and platforms', function () {
    $cat = Category::published()->value('slug');
    homeTool('alpha', $cat, featured: true);
    homeTool('hidden', $cat, 'draft', featured: true);

    $r = $this->get('/')->assertOk();
    $featured = $r->viewData('featuredTools');
    expect($featured->pluck('slug')->all())->toBe(['alpha'])
        ->and($featured->first()->version)->toBe('v1.2.3')
        ->and($featured->first()->platforms)->toBe(['windows', 'linux'])
        ->and($r->viewData('latestTools')->pluck('slug')->all())->toBe(['alpha']);
});

it('emits Organization, WebSite with SearchAction, and FAQPage matching the FAQ config', function () {
    config(['home.faq' => [
        ['q' => 'Is it free?', 'a' => 'Yes & always.'],
        ['q' => '', 'a' => 'dropped'],
    ]]);

    $r = $this->get('/')->assertOk();
    $ld = homeJsonLd($r);

    expect($ld['Organization']['url'])->toBe(url('/'))
        ->and($ld['WebSite']['potentialAction']['target']['urlTemplate'])->toBe(url('/all-tools').'?q={search_term_string}')
        ->and($ld['WebSite']['potentialAction']['query-input'])->toBe('required name=search_term_string')
        ->and($ld['FAQPage']['mainEntity'])->toBe([
            ['@type' => 'Question', 'name' => 'Is it free?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Yes & always.']],
        ])
        ->and($r->viewData('faqs'))->toBe([['q' => 'Is it free?', 'a' => 'Yes & always.']]);
});

it('search URL in JSON-LD really serves search results', function () {
    homeTool('alpha', Category::published()->value('slug'));
    $this->get('/all-tools?q=alph')->assertOk()->assertSee('Alpha');
});

it('omits FAQPage when the FAQ list is empty', function () {
    config(['home.faq' => []]);
    expect(homeJsonLd($this->get('/')))->not->toHaveKey('FAQPage')->toHaveKeys(['Organization', 'WebSite']);
});
