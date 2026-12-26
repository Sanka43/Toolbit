<?php

use App\Core\StructuredData;
use App\Core\ToolManifest;
use App\Core\ToolRegistry;
use App\Models\BlogPost;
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
    $this->get('/2d-gamehub/how-to-install')->assertStatus(301)->assertRedirect(url('/2d-gamehub').'#install');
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

it('splits same-category and related tools without repeats or unpublished tools', function () {
    $alpha = makeTool('alpha', 'games');
    $alpha->update(['platforms' => ['android']]);
    makeTool('beta', 'games');
    makeTool('hidden', 'games', 'draft');
    makeTool('gamma', 'text-tools')->update(['platforms' => ['windows']]);
    makeTool('delta', 'text-tools')->update(['platforms' => ['android']]);
    makeTool('draftother', 'text-tools', 'draft')->update(['platforms' => ['android']]);

    $reg = app(ToolRegistry::class);
    $same = $reg->sameCategory($alpha->fresh());
    expect($same->pluck('slug')->all())->toBe(['beta']);
    // Other categories only, shared platform (android) first, never the tool, a same-category tool or a draft.
    expect($reg->related($alpha->fresh(), 3, $same)->pluck('slug')->all())->toBe(['delta', 'gamma']);

    $this->get('/alpha')->assertOk()
        ->assertSeeInOrder(['More in Games', 'Beta', 'Related tools', 'Delta', 'Gamma'])
        ->assertDontSee('Hidden')->assertDontSee('Draftother');
});

it('links the install guide to a next step: the tool blog guide, else a same-category tool', function () {
    $alpha = makeTool('alpha', 'games');
    makeTool('beta', 'games');
    $reg = app(ToolRegistry::class);

    expect($reg->nextStep($alpha)['url'])->toBe(url('/beta'));

    BlogPost::create(['title' => 'Draft alpha post', 'slug' => 'draft-alpha', 'content' => 'x', 'tool_slug' => 'alpha', 'status' => 'draft']);
    expect($reg->nextStep($alpha)['url'])->toBe(url('/beta'));

    BlogPost::create(['title' => 'Alpha errors fixed', 'slug' => 'alpha-errors', 'content' => 'x', 'tool_slug' => 'alpha', 'status' => 'published', 'published_at' => now()->subDay()]);
    expect($reg->nextStep($alpha))->toBe(['url' => url('/blog/alpha-errors'), 'label' => 'Alpha errors fixed']);

    expect($reg->nextStep(makeTool('lonely', 'text-tools')))->toBeNull();
});

it('shows the next step at the end of real install guides only', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    $this->artisan('blog:sync')->assertSuccessful();
    $post = BlogPost::published()->where('tool_slug', 'termux')->first();

    $this->get('/termux/how-to-install')->assertOk()
        ->assertSee('data-next-step', false)
        ->assertSee('href="'.url('/blog/'.$post->slug).'"', false);
    $this->get('/termux')->assertOk()->assertDontSee('data-next-step', false);
});

it('marks each download with the platform from its filename and keeps every link without JS', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    $html = $this->get('/iloader')->assertOk()->getContent();

    expect($html)->toContain('data-os="windows"')->toContain('data-os="macos"')
        ->toContain('<noscript>')->toContain('navigator.userAgentData');
    // Every download link stays server-rendered and on an allow-listed GitHub host.
    preg_match_all('#href="([^"]+)" rel="nofollow noopener" data-platform#', $html, $m);
    expect($m[1])->not->toBeEmpty();
    foreach ($m[1] as $url) {
        expect(parse_url(html_entity_decode($url), PHP_URL_HOST))->toBeIn(['github.com', 'objects.githubusercontent.com', 'release-assets.githubusercontent.com']);
    }
});

it('renders the default tool page sections from the manifest', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    $html = $this->get('/2d-gamehub')->assertOk()
        ->assertSee('id="download"', false)
        ->assertSee('Play in browser')
        ->assertSee('href="https://2dgamehub.netlify.app/" target="_blank" rel="noopener"', false)
        ->assertSee('All releases on GitHub')
        ->assertSee('78.0 MB', false)
        ->assertSee('Key features')
        ->assertSee('Tap Away: Arrow Game')
        ->assertSee('How to install')
        ->assertSee('role="tablist"', false)
        ->assertSee('Latest release')
        ->assertSee('/releases/tag/v7.8.1', false)
        ->assertSee('alt="GameHub Arcade Library screen showing cards for all six games"', false)
        ->assertSee('/build/assets/gamehub-main', false)
        ->assertSee('used under the repository licence')
        ->assertDontSee('MIT showcase licence')
        ->assertSee('https://github.com/rajpoot-8047/2D-GameHub/blob/HEAD/LICENSE', false)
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

it('emits SoftwareApplication and FAQ JSON-LD without ratings', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    $html = $this->get('/iloader')->assertOk()->getContent();
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
    $types = collect($m[1])->map(fn ($j) => json_decode($j, true))->keyBy('@type');
    expect($types)->toHaveKeys(['SoftwareApplication', 'FAQPage', 'BreadcrumbList']);
    $app = $types['SoftwareApplication'];
    expect($app['name'])->toBe('iloader')
        ->and($app['url'])->toBe(url('/iloader'))
        ->and($app['operatingSystem'])->toBe('Windows, macOS, Linux')
        ->and($app['downloadUrl'])->toHaveCount(3)
        ->and($app)->not->toHaveKeys(['aggregateRating', 'review', 'offers']);
    expect($html)->not->toContain('aggregateRating');
    expect($types['FAQPage']['mainEntity'][0]['name'])->toBe('Is iloader free?');
});

it('emits valid JSON-LD with only supported SoftwareApplication fields on every published tool', function () {
    $this->artisan('tools:sync')->assertSuccessful();

    foreach (glob(base_path('tools/*/tool.json')) as $file) {
        $m = json_decode(file_get_contents($file), true);
        if ($m['status'] !== 'published') {
            continue;
        }
        $html = $this->get('/'.$m['slug'])->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);
        expect($blocks[1])->not->toBeEmpty();
        $types = [];
        foreach ($blocks[1] as $json) {
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            expect($data['@context'])->toBe('https://schema.org');
            $types[$data['@type']] = $data;
        }
        $app = $types['SoftwareApplication'];
        expect($app)->not->toHaveKeys(['codeRepository', 'aggregateRating', 'review', 'offers'])
            ->and($app['author']['name'])->toBe(explode('/', $m['repo'])[0], $m['slug'])
            ->and($types['BreadcrumbList']['itemListElement'])->toHaveCount(3);
        if (isset($app['datePublished'])) {
            expect($app['datePublished'])->toMatch('/^\d{4}-\d{2}-\d{2}$/');
        }
        foreach (array_merge((array) ($app['image'] ?? []), (array) ($app['screenshot'] ?? [])) as $u) {
            expect($u)->toStartWith('http')->not->toContain('/tools/'.$m['slug'].'/screenshots/');
        }
    }
});

it('escapes HTML inside JSON-LD', function () {
    $json = StructuredData::encode(['name' => '</script><script>alert(1)</script>']);
    expect($json)->not->toContain('</script>');
    expect($json)->toContain('\u003C/script\u003E');
});

it('serves every published tool folder with its install page and real downloads', function () {
    $this->artisan('tools:sync')->assertSuccessful();

    foreach (glob(base_path('tools/*/tool.json')) as $file) {
        $m = json_decode(file_get_contents($file), true);
        if ($m['status'] !== 'published') {
            continue;
        }
        $slug = $m['slug'];
        expect(is_file(dirname($file).'/index.md'))->toBeTrue("{$slug} has no index.md");
        $html = $this->get("/{$slug}")->assertOk()->getContent();
        foreach ($m['downloads'] ?? [] as $d) {
            expect($html)->toContain(e($d['url']));
        }
        if (is_file(dirname($file).'/how-to-install.md')) {
            ($m['install_page'] ?? true)
                ? $this->get("/{$slug}/how-to-install")->assertOk()
                : $this->get("/{$slug}/how-to-install")->assertStatus(301);
        }
    }
});

it('marks the archived impactor project as archived', function () {
    $this->artisan('tools:sync')->assertSuccessful();
    $this->get('/impactor')->assertOk()->assertSee('Archived project');
});

it('splits the tool page into overview, section and FAQ cards', function () {
    $this->artisan('tools:sync')->assertSuccessful();

    $html = $this->get('/iloader')->assertOk()
        ->assertSeeInOrder(['Get latest release', 'Download for Windows', 'Download for macOS', 'Overview', 'What iloader does', 'Download only from official sources', 'iloader FAQ', 'Is iloader free?', 'Documentation &amp; guides', 'Related tools'], false)
        ->assertSee('Toolbit does not endorse iloader')
        ->getContent();
    expect(substr_count($html, '<h1'))->toBe(1);

    $this->get('/iloader/how-to-install')->assertOk()
        ->assertSee('aria-current="page"', false)
        ->assertSee('Documentation &amp; guides', false);
});

it('links the licence to the manifest license_file when set', function () {
    $this->artisan('tools:sync')->assertSuccessful();

    $this->get('/files')
        ->assertOk()
        ->assertSee('https://github.com/files-community/Files/blob/HEAD/LICENSE-MIT', false)
        ->assertDontSee('https://github.com/files-community/Files/blob/HEAD/LICENSE"', false);
});

it('rejects a license_file that escapes the repo path', function () {
    $errors = ToolManifest::errors(array_merge(
        json_decode(file_get_contents(base_path('tools/files/tool.json')), true),
        ['license_file' => '../secret']
    ), 'files');

    expect(implode(' ', $errors))->toContain('license_file');
});
