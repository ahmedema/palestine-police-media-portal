<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DepartmentController extends Controller
{
    public function __construct(
        private readonly DepartmentService $departmentService
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $departments = $this->departmentService->listDepartments($request->query('q'));

        return DepartmentResource::collection($departments);
    }

    public function show(Department $department): JsonResponse
    {
        $detailed = $this->departmentService->getDepartmentDetails($department);

        return response()->json([
            'status' => 'ok',
            'data' => new DepartmentResource($detailed),
        ]);
    }
}
