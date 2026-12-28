<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\PortalContentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function __construct(
        private readonly PortalContentService $portalService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'data' => $this->portalService->getBootstrapPayload(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = (string) $request->query('q', '');
        $scope = (string) $request->query('scope', 'بحث شامل');

        return response()->json([
            'status' => 'ok',
            'data' => $this->portalService->unifiedSearch($query, $scope),
        ]);
    }
}
