<?php

namespace App\Console\Commands;

use App\Core\ToolManifest;
use App\Core\ToolRegistry;
use App\Models\Category;
use App\Models\Tool;
use Illuminate\Console\Command;
use InvalidArgumentException;

class ToolsSync extends Command
{
    protected $signature = 'tools:sync';

    protected $description = 'Validate tools/*/tool.json and upsert the tools table';

    public function handle(ToolRegistry $registry): int
    {
        $categories = Category::pluck('id', 'slug');
        $failed = 0;
        $synced = [];

        foreach ($registry->folders() as $dir) {
            try {
                $m = ToolManifest::load($dir, $categories->keys()->all());
            } catch (InvalidArgumentException $e) {
                $this->error('Invalid manifest: '.$e->getMessage());
                $failed++;

                continue;
            }

            Tool::updateOrCreate(['slug' => $m['slug']], [
                'name' => $m['name'],
                'category_id' => $categories[$m['category']],
                'description' => $m['description'],
                'repo_url' => "https://github.com/{$m['repo']}",
                'homepage_url' => $m['homepage'],
                'download_url' => $m['download_url'],
                'fallback_url' => $m['fallback_url'],
                'downloads' => $m['downloads'],
                'version' => $m['version'],
                'released_at' => $m['released_at'],
                'platforms' => $m['platforms'],
                'file_size' => $m['file_size'],
                'license' => $m['license'],
                'license_file' => $m['license_file'],
                'install_page' => $m['install_page'],
                'features' => $m['features'],
                'screenshots' => $m['screenshots'],
                'status' => $m['status'],
                'is_featured' => $m['featured'],
                'sort_order' => $m['sort_order'],
            ]);
            $synced[] = $m['slug'];
            $this->line("Synced {$m['slug']} ({$m['status']})");
        }

        if ($failed === 0) {
            // Folder removed: unpublish rather than delete. Skipped when anything failed so a typo can't unpublish everything.
            Tool::whereNotIn('slug', $synced)->where('status', '!=', 'draft')->update(['status' => 'draft']);
        }

        $this->info(count($synced).' tool(s) synced, '.$failed.' invalid.');

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
