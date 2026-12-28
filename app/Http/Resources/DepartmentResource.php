<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'description' => $this->description,
            'tasks' => $this->tasks,
            'coverImage' => $this->cover_image_path ? asset($this->cover_image_path) : null,
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'url' => asset($img->image_path),
                'isPrimary' => $img->is_primary,
            ])->values()),
            'contacts' => $this->whenLoaded('contacts', fn () => $this->contacts->map(fn ($c) => [
                'id' => $c->id,
                'type' => $c->type,
                'label' => $c->label,
                'value' => $c->value,
            ])->values()),
        ];
    }
}
