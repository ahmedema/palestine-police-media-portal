<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaAssetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->code,
            'type' => $this->type,
            'title' => $this->title,
            'date' => $this->published_date,
            'meta' => $this->meta,
            'image' => asset($this->image_path),
            'videoUrl' => $this->video_path ? asset($this->video_path) : null,
            'fileUrl' => $this->file_path ? asset($this->file_path) : null,
        ];
    }
}
