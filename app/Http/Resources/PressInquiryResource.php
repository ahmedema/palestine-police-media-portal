<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PressInquiryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reference_code' => $this->reference_code,
            'name' => $this->name,
            'organization' => $this->organization,
            'email' => $this->email,
            'request_type' => $this->request_type,
            'status' => $this->status,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
