<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsArticleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'category' => $this->category,
            'date' => $this->published_date,
            'location' => $this->location,
            'province' => $this->province,
            'newsType' => $this->news_type,
            'image' => asset($this->image_path),
            'title' => $this->title,
            'excerpt' => $this->excerpt,
            'body' => $this->body,
            'is_featured' => $this->is_featured,
            'viewsCount' => $this->views_count,
            'attachments' => NewsArticleMediaResource::collection($this->whenLoaded('mediaItems')),
        ];
    }
}
