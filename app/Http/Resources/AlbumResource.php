<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlbumResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'coverImage' => $this->cover_image_path ? asset($this->cover_image_path) : null,
            'publishedDate' => $this->published_date,
            'photosCount' => $this->photos_count ?? $this->whenLoaded('photos', fn () => $this->photos->count(), 0),
            'videosCount' => $this->videos_count ?? $this->whenLoaded('videos', fn () => $this->videos->count(), 0),
            'items' => AlbumItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
