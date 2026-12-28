<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PoliceMagazineResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'issueTitle' => $this->issue_title,
            'issueNumber' => $this->issue_number,
            'publishedDate' => $this->published_date,
            'coverImage' => asset($this->cover_image_path),
            'pdfUrl' => asset($this->pdf_path),
        ];
    }
}
