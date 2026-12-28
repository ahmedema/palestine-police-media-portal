<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PoliceMagazine extends Model
{
    protected $fillable = [
        'slug',
        'issue_title',
        'issue_number',
        'published_date',
        'cover_image_path',
        'pdf_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('issue_title', 'like', "%{$term}%")
              ->orWhere('issue_number', 'like', "%{$term}%");
        });
    }
}
