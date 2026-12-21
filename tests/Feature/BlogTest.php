<?php

use App\Models\BlogPost;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(CategorySeeder::class);
    $this->artisan('tools:sync');
    $this->artisan('blog:sync')->assertSuccessful();
});

it('renders every published post with one h1, unique anchors and article data', function () {
    expect(BlogPost::published()->count())->toBeGreaterThan(0);

    foreach (BlogPost::published()->get() as $post) {
        $html = $this->get('/blog/'.$post->slug)->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/blog/'.$post->slug).'">', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertDontSee('noindex', false)
            ->getContent();
        preg_match_all('#<h[23] id="([^"]+)"#', $html, $ids);

        expect(substr_count($html, '<h1'))->toBe(1)
            ->and($ids[1])->toBe(array_values(array_unique($ids[1])));
    }
});

it('has no broken internal links in posts', function () {
    foreach (BlogPost::published()->get() as $post) {
        preg_match_all('%\]\((/[^)#]*)%', $post->content, $m);
        foreach (array_unique($m[1]) as $path) {
            $this->get($path)->assertOk();
        }
    }
});

it('returns 404 for drafts and unknown posts', function () {
    BlogPost::query()->update(['status' => 'draft']);

    $this->get('/blog/iloader-guide')->assertNotFound();
    $this->get('/blog/nope')->assertNotFound();
    $this->get('/sitemap.xml')->assertOk()->assertDontSee('/blog');
});

it('lists posts and tools in the sitemap without noindex pages', function () {
    $this->get('/sitemap.xml')->assertOk()
        ->assertSee(url('/blog/iloader-guide'), false)
        ->assertSee(url('/iloader/how-to-install'), false)
        ->assertDontSee('/all-tools');
});
