<?php

namespace App\Services;

use App\Models\PressInquiry;

class PressInquiryService
{
    public function createInquiry(array $validated, ?string $ipAddress = null): PressInquiry
    {
        return PressInquiry::create([
            'reference_code' => PressInquiry::generateReferenceCode(),
            'name' => $validated['name'],
            'organization' => $validated['organization'],
            'email' => $validated['email'],
            'request_type' => $validated['request_type'],
            'message' => $validated['message'],
            'status' => 'pending',
            'ip_address' => $ipAddress,
        ]);
    }
}
