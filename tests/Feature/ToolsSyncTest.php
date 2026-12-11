<?php

use App\Models\Tool;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CategorySeeder::class);
    $this->dir = sys_get_temp_dir().'/toolbit-tools-'.uniqid();
    File::ensureDirectoryExists($this->dir);
    config(['toolbit.tools_path' => $this->dir]);
});

afterEach(fn () => File::deleteDirectory($this->dir));

function writeTool(string $dir, string $slug, array $override = []): void
{
    File::ensureDirectoryExists("{$dir}/{$slug}");
    File::put("{$dir}/{$slug}/tool.json", json_encode(array_replace([
        'name' => 'Demo', 'slug' => $slug, 'category' => 'games', 'status' => 'published',
        'repo' => 'owner/demo', 'description' => 'Demo tool.',
        'download' => ['fallback' => 'https://github.com/owner/demo/releases/latest'],
        'downloads' => [['platform' => 'linux', 'label' => 'Linux', 'file' => 'demo.deb',
            'url' => 'https://github.com/owner/demo/releases/download/v1/demo.deb', 'size_bytes' => 5]],
    ], $override)));
}

it('syncs idempotently', function () {
    writeTool($this->dir, 'demo');

    $this->artisan('tools:sync')->assertSuccessful();
    $this->artisan('tools:sync')->assertSuccessful();

    expect(Tool::count())->toBe(1);
    $tool = Tool::first();
    expect($tool->platforms)->toBe(['linux'])
        ->and($tool->downloads[0]['size_bytes'])->toBe(5)
        ->and($tool->download_url)->toBe('https://github.com/owner/demo/releases/download/v1/demo.deb')
        ->and($tool->repo_url)->toBe('https://github.com/owner/demo');
});

it('fails with a message on an invalid manifest', function () {
    writeTool($this->dir, 'demo', ['download' => ['fallback' => 'https://evil.example/x']]);

    $this->artisan('tools:sync')
        ->expectsOutputToContain('Invalid manifest: demo: download.fallback host "evil.example" is not allowed')
        ->assertFailed();
    expect(Tool::count())->toBe(0);
});

it('rejects a tool slug that collides with a category', function () {
    writeTool($this->dir, 'games');

    $this->artisan('tools:sync')->expectsOutputToContain('is reserved')->assertFailed();
});

it('drafts a tool whose folder is removed', function () {
    writeTool($this->dir, 'demo');
    $this->artisan('tools:sync');
    File::deleteDirectory("{$this->dir}/demo");
    $this->artisan('tools:sync')->assertSuccessful();

    expect(Tool::first()->status)->toBe('draft');
});

it('scaffolds a draft tool that passes sync', function () {
    $this->artisan('tool:create', ['slug' => 'my-tool', '--category' => 'games', '--repo' => 'someone/my-tool'])->assertSuccessful();
    $this->artisan('tool:create', ['slug' => 'my-tool'])->assertFailed();
    $this->artisan('tools:sync')->assertSuccessful();

    expect(Tool::where('slug', 'my-tool')->value('status'))->toBe('draft');
});
