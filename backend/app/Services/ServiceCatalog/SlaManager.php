<?php

namespace App\Services\ServiceCatalog;

use App\Models\SlaLevel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SlaManager
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return SlaLevel::query()
            ->when($filters['active'] ?? null, fn ($query, $active) => $query->where('active', filter_var($active, FILTER_VALIDATE_BOOL)))
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function store(array $data): SlaLevel
    {
        return SlaLevel::create($data);
    }

    public function update(SlaLevel $sla, array $data): SlaLevel
    {
        $sla->update($data);
        return $sla;
    }

    public function delete(SlaLevel $sla): void
    {
        $sla->delete();
    }
}
