<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;

class DepartmentService
{
    public function listDepartments(?string $search = null): Collection
    {
        return Department::active()
            ->with(['images', 'contacts'])
            ->when(trim((string) $search) !== '', fn ($q) => $q->search(trim((string) $search)))
            ->get();
    }

    public function getDepartmentDetails(Department $department): Department
    {
        return $department->load(['images', 'contacts']);
    }
}
