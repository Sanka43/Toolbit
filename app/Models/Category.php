<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'icon', 'status', 'sort_order'];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function tools(): HasMany
    {
        return $this->hasMany(Tool::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }

    /** Blade icon component name for this category (design system §6). */
    public function iconComponent(): string
    {
        return match ($this->slug) {
            'text-tools' => 'icons.type',
            'image-tools' => 'icons.image',
            'pdf-tools' => 'icons.file-text',
            'calculators' => 'icons.calculator',
            'developer-tools' => 'icons.code',
            'generators' => 'icons.sparkles',
            'network-tools' => 'icons.globe',
            'date-time-tools' => 'icons.clock',
            'games' => 'icons.gamepad',
            'mobile-tools' => 'icons.platform-android',
            'system-utilities' => 'icons.code',
            default => 'icons.logo',
        };
    }
}
