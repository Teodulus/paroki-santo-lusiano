<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogService
{
    public function record(
        string $action,
        string $result = 'success',
        ?User $actor = null,
        ?string $entityType = null,
        ?string $entityId = null,
        ?string $reason = null,
        array $metadata = [],
        ?Request $request = null,
    ): AuditLog {
        $req = $request ?? request();
        $resolvedActor = $actor ?? auth()->user();

        // Jangan pernah menyimpan field sensitif di metadata audit
        $safeMetadata = collect($metadata)
            ->except(['password', 'password_confirmation', 'secret', 'token', 'supabase_secret_key'])
            ->all();

        return AuditLog::create([
            'actor_id' => $resolvedActor?->id,
            'actor_email' => $resolvedActor?->email ?? ($metadata['email'] ?? null),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId !== null ? (string) $entityId : null,
            'result' => $result,
            'reason' => $reason,
            'metadata' => $safeMetadata ?: null,
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent(),
            'created_at' => now(),
        ]);
    }
}
