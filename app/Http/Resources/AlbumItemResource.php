<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlbumItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'albumId' => $this->album_id,
            'mediaType' => $this->media_type,
            'title' => $this->title,
            'url' => asset($this->file_path),
            'thumbnail' => $this->thumbnail_path ? asset($this->thumbnail_path) : asset($this->file_path),
            'mimeType' => $this->mime_type,
            'fileSize' => $this->file_size,
        ];
    }
}
