<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePressInquiryRequest;
use App\Http\Resources\PressInquiryResource;
use App\Services\PressInquiryService;
use Illuminate\Http\JsonResponse;

class PressInquiryController extends Controller
{
    public function __construct(
        private readonly PressInquiryService $inquiryService
    ) {}

    public function store(StorePressInquiryRequest $request): JsonResponse
    {
        $inquiry = $this->inquiryService->createInquiry(
            $request->validated(),
            $request->ip()
        );

        return response()->json([
            'status' => 'created',
            'message' => 'تم استلام طلبكم الإعلامي بنجاح.',
            'data' => new PressInquiryResource($inquiry),
        ], 201);
    }
}
