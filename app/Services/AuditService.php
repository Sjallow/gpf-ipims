<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditService
{
    public function log(
        string $action,
        string $module,
        ?Model $record = null,
        array $oldValues = [],
        array $newValues = [],
        ?string $reason = null
    ): AuditLog {
        $request = app()->bound('request')
            ? app(Request::class)
            : null;

        return AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'module' => $module,
            'auditable_type' => $record ? get_class($record) : null,
            'auditable_id' => $record?->getKey(),
            'old_values' => $oldValues ?: null,
            'new_values' => $newValues ?: null,
            'reason' => $reason,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
