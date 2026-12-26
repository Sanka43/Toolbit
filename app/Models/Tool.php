<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Vite;

class Tool extends Model
{
    protected $fillable = [
        'name', 'slug', 'category_id', 'description', 'repo_url', 'homepage_url', 'download_url', 'fallback_url',
        'downloads', 'version', 'released_at', 'platforms', 'file_size', 'license', 'license_file', 'install_page', 'features', 'screenshots',
        'status', 'is_featured', 'sort_order', 'release_checked_at', 'release_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'install_page' => 'boolean',
            'sort_order' => 'integer',
            'downloads' => 'array',
            'platforms' => 'array',
            'features' => 'array',
            'screenshots' => 'array',
            'released_at' => 'datetime',
            'release_checked_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Real app icon from tools/<slug>/icon.{svg,png,webp}, versioned through Vite.
     * Null when the tool has none (views fall back to the Toolbit mark).
     */
    public function iconUrl(): ?string
    {
        foreach (['svg', 'png', 'webp'] as $ext) {
            $rel = "tools/{$this->slug}/icon.{$ext}";
            if (is_file(base_path($rel))) {
                try {
                    return Vite::asset($rel);
                } catch (\Throwable) {
                    return null;
                }
            }
        }

        return null;
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }
}
