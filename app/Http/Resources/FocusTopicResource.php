<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FocusTopicResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->code,
            'department' => $this->department,
            'title' => $this->title,
            'summary' => $this->summary,
            'details' => $this->details,
            'points' => $this->points,
            'image' => asset($this->image_path),
        ];
    }
}
