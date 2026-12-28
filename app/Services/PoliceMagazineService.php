<?php

namespace App\Services;

use App\Models\PoliceMagazine;
use Illuminate\Database\Eloquent\Collection;

class PoliceMagazineService
{
    public function listIssues(?string $search = null): Collection
    {
        return PoliceMagazine::active()
            ->when(trim((string) $search) !== '', fn ($q) => $q->search(trim((string) $search)))
            ->get();
    }

    public function getLatestIssue(): ?PoliceMagazine
    {
        return PoliceMagazine::active()->first();
    }
}
