<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Album extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'cover_image_path',
        'published_date',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(AlbumItem::class)->where('is_active', true)->orderBy('sort_order');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(AlbumItem::class)->where('is_active', true)->where('media_type', 'photo')->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(AlbumItem::class)->where('is_active', true)->where('media_type', 'video')->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('title', 'like', "%{$term}%");
    }
}
