<?php

namespace App\Services;

use App\Models\AuditLog;
use Throwable;

class AuditLogger
{
    public bool $enabled = true;

    /**
     * Catat satu aktivitas CMS ke tabel audit_logs.
     *
     * @param  array<string, mixed>|null  $before
     * @param  array<string, mixed>|null  $after
     */
    public function log(string $action, string $targetType, int|string|null $targetId, ?array $before, ?array $after, ?int $actorId = null): ?AuditLog
    {
        if (! $this->enabled) {
            return null;
        }

        try {
            return AuditLog::query()->create([
                'actor_id' => $actorId ?? (auth()->id() ? (int) auth()->id() : null),
                'action' => $action,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'before_data' => $before,
                'after_data' => $after,
                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }
}
