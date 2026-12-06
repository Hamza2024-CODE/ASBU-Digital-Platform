<?php

namespace App\Domain\Audit\Services;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\Audit\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

final class AuditLogger
{
    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function log(
        string $action,
        ?User $actor = null,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?Request $request = null,
    ): AuditLog {
        $req = $request ?? request();
        $roleSnapshot = $actor
            ? $actor->roles()->pluck('slug')->implode(',')
            : null;

        return AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'actor_role_snapshot' => $roleSnapshot !== '' ? $roleSnapshot : null,
            'action' => $action,
            'auditable_type' => $subject?->getMorphClass(),
            'auditable_id' => $subject?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent() ? mb_substr((string) $req->userAgent(), 0, 490) : null,
            'created_at' => now(),
        ]);
    }

    public function recordLoginAttempt(
        string $email,
        bool $succeeded,
        ?string $failureReason = null,
        ?Request $request = null,
    ): LoginAttempt {
        $req = $request ?? request();

        return LoginAttempt::query()->create([
            'email' => mb_strtolower($email),
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent() ? mb_substr((string) $req->userAgent(), 0, 490) : null,
            'succeeded' => $succeeded,
            'failure_reason' => $failureReason,
            'attempted_at' => now(),
        ]);
    }
}
