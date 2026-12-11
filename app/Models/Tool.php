<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tool extends Model
{
    protected $fillable = [
        'name', 'slug', 'category_id', 'description', 'repo_url', 'homepage_url', 'download_url', 'fallback_url',
        'downloads', 'version', 'released_at', 'platforms', 'file_size', 'license', 'features', 'screenshots',
        'status', 'is_featured', 'sort_order', 'release_checked_at', 'release_notes',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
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

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }
}
