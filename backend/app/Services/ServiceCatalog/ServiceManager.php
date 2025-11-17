<?php

namespace App\Services\ServiceCatalog;

use App\Enums\ServiceStatus;
use App\Models\Service;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ServiceManager
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return Service::query()
            ->with(['category', 'subcategory', 'sla'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['priority'] ?? null, fn ($query, $priority) => $query->where('priority', $priority))
            ->when($filters['category_id'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('keywords', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15);
    }

    public function listPublicCatalog(array $filters = []): Collection
    {
        return Service::query()
            ->where('status', ServiceStatus::Published)
            ->with(['category', 'sla'])
            ->orderBy('name')
            ->get();
    }

    public function store(array $data, ?User $user = null): Service
    {
        $data['slug'] ??= Str::slug($data['name'] . '-' . $data['code']);
        $data['created_by_id'] = $user?->id;
        $data['updated_by_id'] = $user?->id;
        return Service::create($data);
    }

    public function update(Service $service, array $data, ?User $user = null): Service
    {
        if (isset($data['name']) || isset($data['code'])) {
            $name = $data['name'] ?? $service->name;
            $code = $data['code'] ?? $service->code;
            $data['slug'] = Str::slug($name . '-' . $code);
        }

        $data['updated_by_id'] = $user?->id;
        $service->update($data);

        return $service->fresh(['category', 'subcategory', 'sla']);
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }
}
