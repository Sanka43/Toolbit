<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'content', 'featured_image', 'featured_image_alt', 'image_credit', 'image_credit_url', 'tool_slug', 'content_updated_at', 'meta_title', 'meta_description', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'content_updated_at' => 'datetime'];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
