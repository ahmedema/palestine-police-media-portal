<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HeroSlideResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->code,
            'articleId' => $this->article_id,
            'shortTag' => $this->short_tag,
            'shortTagEn' => $this->short_tag_en,
            'shortTitle' => $this->short_title,
            'shortTitleEn' => $this->short_title_en,
            'eyebrow' => $this->eyebrow,
            'eyebrowEn' => $this->eyebrow_en,
            'title' => $this->title,
            'titleEn' => $this->title_en,
            'summary' => $this->summary,
            'summaryEn' => $this->summary_en,
            'image' => asset($this->image_path),
        ];
    }
}
