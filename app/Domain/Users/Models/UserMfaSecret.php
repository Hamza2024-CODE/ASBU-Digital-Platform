<?php

namespace App\Domain\Users\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMfaSecret extends Model
{
    protected $fillable = ['user_id', 'totp_secret_encrypted', 'recovery_codes_encrypted', 'confirmed_at'];

    protected $hidden = ['totp_secret_encrypted', 'recovery_codes_encrypted'];

    protected function casts(): array
    {
        return ['confirmed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
