<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    protected $fillable = [
        'code',
        'type',
        'title',
        'published_date',
        'meta',
        'image_path',
        'video_path',
        'file_path',
        'sort_order',
    ];

    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        if (! $type || $type === 'الكل') {
            return $query;
        }

        return $query->where('type', $type);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('type', 'like', "%{$term}%")
              ->orWhere('meta', 'like', "%{$term}%");
        });
    }
}
