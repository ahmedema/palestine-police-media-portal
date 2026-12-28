<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PoliceMagazineResource;
use App\Models\PoliceMagazine;
use App\Services\PoliceMagazineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PoliceMagazineController extends Controller
{
    public function __construct(
        private readonly PoliceMagazineService $magazineService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $issues = $this->magazineService->listIssues($request->query('q'));

        return PoliceMagazineResource::collection($issues);
    }

    public function latest(): JsonResponse
    {
        $latest = $this->magazineService->getLatestIssue();

        return response()->json([
            'status' => 'ok',
            'data' => $latest ? new PoliceMagazineResource($latest) : null,
        ]);
    }

    public function show(PoliceMagazine $magazine): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'data' => new PoliceMagazineResource($magazine),
        ]);
    }
}
