<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class AuditService
{
    public static function log(string $action, ?Model $subject = null, ?array $old = null, ?array $new = null, ?string $description = null): AuditLog
    {
        return AuditLog::query()->create([
            'actor_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? $subject->getMorphClass() : null,
            'subject_id' => $subject?->getKey(),
            'old_values' => $old,
            'new_values' => $new ?: ($description ? ['description' => $description] : null),
            'ip' => Request::ip(),
            'user_agent' => substr((string) Request::userAgent(), 0, 255),
        ]);
    }
}
