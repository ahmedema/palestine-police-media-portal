<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsArticleMediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isExternal = str_starts_with($this->url_or_path, 'http://') || str_starts_with($this->url_or_path, 'https://');

        return [
            'id' => $this->id,
            'kind' => $this->kind,
            'title' => $this->title,
            'url' => $isExternal ? $this->url_or_path : asset($this->url_or_path),
        ];
    }
}
