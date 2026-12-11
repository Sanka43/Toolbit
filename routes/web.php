<?php

use App\Http\Controllers\SiteController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/all-tools', 'allTools')->name('tools.index');
    Route::get('/categories', 'categoryIndex')->name('categories.index');
    Route::get('/blog', 'blog')->name('blog.index');

    foreach (['about', 'contact', 'privacy'] as $slug) {
        Route::get("/{$slug}", 'page')->defaults('slug', $slug)->name("pages.{$slug}");
    }
});

// Root-level tool and category pages: must stay last. Tool pages resolve first; an unknown slug falls
// through to a published category, otherwise 404. Tool slugs can't equal a category (tools:sync).
Route::controller(ToolController::class)->where(['slug' => '[a-z0-9]+(?:-[a-z0-9]+)*', 'page' => '[a-z0-9]+(?:-[a-z0-9]+)*'])->group(function () {
    Route::get('/{slug}/{page}', 'page')->name('tools.page');
    Route::get('/{slug}', 'show')->name('tools.show');
});
