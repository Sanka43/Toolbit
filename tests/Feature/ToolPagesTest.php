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
        ->assertSee('https://github.com/rajpoot-8047/2D-GameHub/releases/latest', false)
        ->assertSee('See repository')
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
