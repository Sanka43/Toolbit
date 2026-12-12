<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'text-tools' => 'Text & Writing',
            'image-tools' => 'Image',
            'pdf-tools' => 'PDF',
            'calculators' => 'Math & Calculators',
            'developer-tools' => 'Developer',
            'generators' => 'Generators',
            'network-tools' => 'Internet & Network',
            'date-time-tools' => 'Date & Time',
            'games' => 'Games',
            'mobile-tools' => 'Phone & Mobile',
            'system-utilities' => 'System & Utilities',
        ];

        $order = 0;
        foreach ($categories as $slug => $name) {
            Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'status' => 'published', 'sort_order' => ++$order],
            );
        }
    }
}
