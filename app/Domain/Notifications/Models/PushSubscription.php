<?php

namespace App\Domain\Notifications\Models;

use Illuminate\Database\Eloquent\Model;

class PushSubscription extends Model
{
    protected $fillable = ['endpoint_hash', 'endpoint', 'public_key', 'auth_token', 'locale', 'topics', 'is_active', 'last_used_at'];

    protected function casts(): array
    {
        return [
            'topics' => 'array',
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }
}
