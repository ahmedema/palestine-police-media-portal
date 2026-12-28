<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NewsArticle extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'published_date',
        'location',
        'province',
        'news_type',
        'image_path',
        'title',
        'excerpt',
        'body',
        'is_featured',
        'views_count',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'views_count' => 'integer',
        ];
    }

    public function heroSlide(): HasOne
    {
        return $this->hasOne(HeroSlide::class, 'article_id');
    }

    public function mediaItems(): HasMany
    {
        return $this->hasMany(NewsArticleMedia::class, 'news_article_id')->orderBy('sort_order');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (! $category || $category === 'الكل') {
            return $query;
        }

        return $query->where('category', $category);
    }

    public function scopeProvince(Builder $query, ?string $province): Builder
    {
        if (! $province || $province === 'الكل') {
            return $query;
        }

        return $query->where('province', $province);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('excerpt', 'like', "%{$term}%")
              ->orWhere('category', 'like', "%{$term}%")
              ->orWhere('location', 'like', "%{$term}%")
              ->orWhere('province', 'like', "%{$term}%");
        });
    }
}
