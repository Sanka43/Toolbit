<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/all-tools', 'allTools')->name('tools.index');
    Route::get('/categories', 'categoryIndex')->name('categories.index');
    Route::get('/blog', 'blog')->name('blog.index');

    foreach (['about', 'contact', 'privacy'] as $slug) {
        Route::get("/{$slug}", 'page')->defaults('slug', $slug)->name("pages.{$slug}");
    }

    // Category pages: root-level, must stay last. Unknown slugs 404 in the controller
    // (only published categories from the DB resolve).
    Route::get('/{category}', 'category')
        ->where('category', '[a-z0-9]+(?:-[a-z0-9]+)*')
        ->name('categories.show');
});
