<?php

use App\Core\ToolManifest;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

const MERGED = ['heretic', '2d-gamehub', 'artex', 'exebundle', 'idevice-pair', 'imagemagick', 'material-files', 'powertoys', 'superpowers'];

beforeEach(function () {
    $this->seed(CategorySeeder::class);
    $this->artisan('tools:sync')->assertSuccessful();
});

it('301-redirects merged install guides to the tool page install section', function () {
    foreach (MERGED as $slug) {
        $this->get("/{$slug}/how-to-install")->assertStatus(301)->assertRedirect(url("/{$slug}").'#install');
    }
});

it('shows the merged guide on the tool page without linking the old URL', function () {
    $this->get('/heretic')->assertOk()
        ->assertSee('id="install"', false)
        ->assertSee('pip install -U heretic-llm')
        ->assertSee('Choose a configuration')
        ->assertDontSee('/heretic/how-to-install', false);
    $this->get('/2d-gamehub')->assertOk()
        ->assertSee('role="tablist"', false)
        ->assertDontSee('/2d-gamehub/how-to-install', false);
});

it('keeps install guides that were not merged', function () {
    foreach (['magisk', 'revanced-manager', 'sidestore', 'termux'] as $slug) {
        $this->get("/{$slug}/how-to-install")->assertOk();
        $this->get("/{$slug}")->assertSee("/{$slug}/how-to-install", false);
    }
});

it('leaves merged and paginated URLs out of the sitemap', function () {
    $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
    foreach (MERGED as $slug) {
        expect($xml)->toContain('<loc>'.url("/{$slug}").'</loc>')->not->toContain("/{$slug}/how-to-install");
    }
    expect($xml)->toContain(url('/magisk/how-to-install'))->not->toContain('?page=')->not->toContain('page=');
});

it('validates install_page as a boolean and defaults it to true', function () {
    $dir = base_path('tools/termux');
    expect(ToolManifest::load($dir)['install_page'])->toBeTrue()
        ->and(ToolManifest::load(base_path('tools/heretic'))['install_page'])->toBeFalse();

    $m = json_decode(file_get_contents($dir.'/tool.json'), true);
    $m['install_page'] = 'no';
    expect(ToolManifest::errors($m, 'termux'))->toContain('install_page must be true or false');
});

it('shows hub intros on categories and all-tools but not on search results', function () {
    $this->get('/categories')->assertOk()->assertSee('The categories below group those tools');
    $this->get('/all-tools')->assertOk()->assertSee('This is the full list of tools on Toolbit');
    $this->get('/all-tools?q=android')->assertOk()->assertDontSee('This is the full list of tools on Toolbit');
});

it('renders each hub intro exactly once', function (string $url, string $phrase) {
    $html = $this->get($url)->assertOk()->getContent();
    expect(substr_count($html, $phrase))->toBe(1);
})->with([
    ['/categories', 'The categories below group those tools'],
    ['/all-tools', 'This is the full list of tools on Toolbit'],
    ['/games', 'Lutris is a Linux launcher that installs and runs games'],
    ['/developer-tools', 'This category lists open-source tools for programmers'],
    ['/network-tools', 'Send files to nearby devices'],
]);
