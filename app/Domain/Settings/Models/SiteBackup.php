<?php

namespace App\Domain\Settings\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteBackup extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'filename',
        'disk',
        'size_bytes',
        'tables_count',
        'summary_json',
        'created_by',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'summary_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
