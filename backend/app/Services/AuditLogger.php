<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogger
{
    public function log(
        string $module,
        string $action,
        ?User $user = null,
        ?Model $model = null,
        ?array $changes = null,
        ?Request $request = null,
        ?string $description = null,
    ): void {
        AuditLog::create([
            'module' => $module,
            'action' => $action,
            'user_id' => $user?->getKey(),
            'description' => $description,
            'affected_table' => $model?->getTable(),
            'affected_id' => $model?->getKey(),
            'changes' => $changes,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
