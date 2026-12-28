<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PressInquiry extends Model
{
    protected $fillable = [
        'reference_code',
        'name',
        'organization',
        'email',
        'request_type',
        'message',
        'status',
        'ip_address',
    ];

    public static function generateReferenceCode(): string
    {
        $year = now()->format('Y');

        do {
            $code = sprintf('PMO-%s-%06d', $year, random_int(100000, 999999));
        } while (self::where('reference_code', $code)->exists());

        return $code;
    }
}
