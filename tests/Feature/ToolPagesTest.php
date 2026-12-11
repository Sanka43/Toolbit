<?php

use App\Core\ToolRegistry;
use App\Models\Category;
use App\Models\Tool;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed(CategorySeeder::class));

function makeTool(string $slug, string $category, string $status = 'published', bool $featured = false): Tool
{
    return Tool::create([
        'name' => ucfirst($slug), 'slug' => $slug, 'description' => "{$slug} description",
        'category_id' => Category::where('slug', $category)->value('id'), 'status' => $status, 'is_featured' => $featured,
        'repo_url' => "https://github.com/o/{$slug}", 'fallback_url' => "https://github.com/o/{$slug}/releases/latest",
    ]);
}

it('loads the real 2d-gamehub manifest and serves its pages', function () {
    $this->artisan('tools:sync')->assertSuccessful();

    $this->get('/2d-gamehub')->assertOk()
        ->assertSee('2D GameHub')
        ->assertSee('https://github.com/rajpoot-8047/2D-GameHub/releases/download/v7.8.1/GameHub-Setup-7.8.1.exe', false)
        ->assertSee('https://github.com/rajpoot-8047/2D-GameHub/releases"', false)
        ->assertDontSee('>License<', false)
        ->assertDontSee('noindex', false);
    $this->get('/2d-gamehub/how-to-install')->assertOk();
    $this->get('/2d-gamehub/nope')->assertNotFound();
    $this->get('/2d-gamehub/index')->assertNotFound();
    $this->get('/games')->assertOk()->assertSee('2D GameHub')->assertDontSee('noindex', false);
});

it('lists only published tools everywhere', function () {
    makeTool('shown', 'games', featured: true);
    makeTool('hidden', 'games', 'draft', true);

    foreach (['/', '/all-tools', '/games', '/all-tools?q=description'] as $uri) {
        $this->get($uri)->assertSee('Shown')->assertDontSee('Hidden');
    }
    $this->get('/hidden')->assertNotFound();
});

it('makes a category indexable once it has a published tool', function () {
    $this->get('/games')->assertSee('noindex, follow', false);
    makeTool('one', 'games');
    $this->get('/games')->assertDontSee('noindex', false);
});

it('shows related tools from the same category first', function () {
    makeTool('alpha', 'games');
    makeTool('beta', 'games');
    makeTool('gamma', 'text-tools');

    $related = app(ToolRegistry::class)->related(Tool::where('slug', 'alpha')->first());
    expect($related->pluck('slug')->all())->toBe(['beta', 'gamma']);
});

it('renders the default tool page sections from the manifest', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    $html = $this->get('/2d-gamehub')->assertOk()
        ->assertSee('id="download"', false)
        ->assertSee('Play in browser')
        ->assertSee('href="https://2dgamehub.netlify.app/" target="_blank" rel="noopener"', false)
        ->assertSee('All releases on GitHub')
        ->assertSee('78.0 MB', false)
        ->assertSee('Features')
        ->assertSee('Tap Away: Arrow Game')
        ->assertSee('How to install')
        ->assertSee('role="tablist"', false)
        ->assertSee('Latest release')
        ->assertSee('/releases/tag/v7.8.1', false)
        ->assertSee('alt="GameHub Arcade Library screen showing cards for all six games"', false)
        ->assertSee('/build/assets/gamehub-main', false)
        ->assertSee('MIT showcase licence')
        ->assertDontSee('data-ad-slot', false)
        ->getContent();

    expect(substr_count($html, '<h1'))->toBe(1)
        ->and($html)->not->toContain('/tools/2d-gamehub/screenshots/');
});

it('escapes GitHub release notes', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    Tool::where('slug', '2d-gamehub')->update(['release_notes' => '## Fixes
<script>alert(1)</script>
[site](https://example.com)']);

    $this->get('/2d-gamehub')->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false)
        ->assertSee('rel="nofollow noopener"', false);
});

it('shows the GitHub fallback when a tool has no downloads', function () {
    makeTool('bare-tool', 'games');

    $this->get('/bare-tool')->assertOk()->assertSee('View on GitHub')->assertDontSee('Latest release');
});
