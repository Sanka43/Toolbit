<?php

namespace App\Console\Commands;

use App\Core\ToolManifest;
use App\Core\ToolRegistry;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ToolCreate extends Command
{
    protected $signature = 'tool:create {slug} {--category= : category slug} {--repo= : GitHub owner/repo}';

    protected $description = 'Scaffold tools/<slug>/ as a draft manifest that passes tools:sync';

    public function handle(ToolRegistry $registry): int
    {
        $slug = (string) $this->argument('slug');
        $dir = $registry->path().DIRECTORY_SEPARATOR.$slug;
        if (file_exists($dir)) {
            $this->error("{$dir} already exists");

            return self::FAILURE;
        }

        $category = $this->option('category') ?: Category::orderBy('sort_order')->value('slug') ?? 'text-tools';
        $repo = $this->option('repo') ?: "OWNER/{$slug}";
        $manifest = [
            'name' => Str::headline($slug),
            'slug' => $slug,
            'category' => $category,
            'status' => 'draft',
            'repo' => $repo,
            'description' => 'TODO: one-sentence description.',
            'download' => ['fallback' => "https://github.com/{$repo}/releases/latest"],
            'downloads' => [],
            'features' => [],
            'screenshots' => [],
            'featured' => false,
        ];

        $errors = ToolManifest::errors($manifest, $slug, Category::pluck('slug')->all());
        if ($errors !== []) {
            $this->error(implode('; ', $errors));

            return self::FAILURE;
        }

        mkdir($dir.DIRECTORY_SEPARATOR.'screenshots', 0755, true);
        file_put_contents($dir.'/tool.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)."\n");
        file_put_contents($dir.'/screenshots/.gitkeep', '');
        file_put_contents($dir.'/index.md', "---\ntitle: \"{$manifest['name']}\"\ndescription: \"\"\n---\n");
        $this->info("Created draft {$dir}. Fill in repo, description and downloads, then run tools:sync.");

        return self::SUCCESS;
    }
}
