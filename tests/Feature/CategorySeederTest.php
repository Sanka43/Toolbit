<?php

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds the categories idempotently', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(CategorySeeder::class);

    expect(Category::count())->toBe(11)
        ->and(Category::orderBy('sort_order')->pluck('slug')->all())->toBe([
            'text-tools', 'image-tools', 'pdf-tools', 'calculators',
            'developer-tools', 'generators', 'network-tools', 'date-time-tools', 'games',
            'mobile-tools', 'system-utilities',
        ]);
});
