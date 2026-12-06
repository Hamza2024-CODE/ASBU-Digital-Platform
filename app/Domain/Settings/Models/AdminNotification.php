<?php

namespace App\Domain\Settings\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminNotification extends Model
{
    protected $fillable = [
        'sender_id',
        'recipient_scope',
        'recipient_target',
        'channel',
        'severity',
        'subject',
        'body',
        'read_by_ids',
        'emailed_at',
    ];

    protected function casts(): array
    {
        return [
            'read_by_ids' => 'array',
            'emailed_at' => 'datetime',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function isReadBy(?User $user): bool
    {
        if ($user === null) {
            return true;
        }

        $ids = is_array($this->read_by_ids) ? $this->read_by_ids : [];

        return in_array($user->id, $ids, true);
    }
}
