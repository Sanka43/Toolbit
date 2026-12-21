<?php

namespace App\Console\Commands;

use App\Core\ContentManager;
use App\Models\BlogPost;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class BlogSync extends Command
{
    protected $signature = 'blog:sync';

    protected $description = 'Validate content/blog/*.md and upsert the blog_posts table';

    public function handle(ContentManager $content): int
    {
        $failed = 0;
        $synced = [];

        foreach (glob(base_path('content/blog/*.md')) ?: [] as $file) {
            $slug = basename($file, '.md');
            [$meta, $body] = $content->parse($file);
            $validator = Validator::make([...$meta, 'slug' => $slug, 'body' => $body], [
                'slug' => ['required', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
                'title' => 'required|max:255',
                'meta_title' => 'nullable|max:255',
                'description' => 'required|max:320',
                'excerpt' => 'nullable|max:500',
                'published_at' => 'required|date',
                'updated_at' => 'nullable|date|after_or_equal:published_at',
                'status' => 'nullable|in:published,draft',
                'image' => ['nullable', 'regex:/^[a-z0-9-]+\.(?:jpe?g|png|webp)$/'],
                'image_alt' => 'required_with:image|max:255',
                'image_credit' => 'nullable|max:255',
                'image_credit_url' => 'nullable|url:https|max:255',
                'tool' => 'nullable|max:255',
                'body' => 'required',
            ]);

            if ($validator->fails()) {
                $this->error("Invalid post {$slug}: ".implode(' ', $validator->errors()->all()));
                $failed++;

                continue;
            }

            BlogPost::updateOrCreate(['slug' => $slug], [
                'title' => $meta['title'],
                'meta_title' => $meta['meta_title'] ?? null,
                'meta_description' => $meta['description'],
                'excerpt' => $meta['excerpt'] ?? $meta['description'],
                'content' => $body,
                'featured_image' => $meta['image'] ?? null,
                'featured_image_alt' => $meta['image_alt'] ?? null,
                'image_credit' => $meta['image_credit'] ?? null,
                'image_credit_url' => $meta['image_credit_url'] ?? null,
                'tool_slug' => $meta['tool'] ?? null,
                'status' => $meta['status'] ?? 'published',
                'published_at' => $meta['published_at'],
                'content_updated_at' => $meta['updated_at'] ?? $meta['published_at'],
            ]);
            $synced[] = $slug;
        }

        if ($failed === 0) {
            // File removed: unpublish rather than delete.
            BlogPost::whereNotIn('slug', $synced)->update(['status' => 'draft']);
        }

        $this->info(count($synced).' post(s) synced, '.$failed.' invalid.');

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
