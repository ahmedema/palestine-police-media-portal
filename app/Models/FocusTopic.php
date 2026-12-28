<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FocusTopic extends Model
{
    protected $fillable = [
        'code',
        'department',
        'title',
        'summary',
        'details',
        'points',
        'image_path',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'points' => 'array',
        ];
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('summary', 'like', "%{$term}%")
              ->orWhere('department', 'like', "%{$term}%");
        });
    }
}
