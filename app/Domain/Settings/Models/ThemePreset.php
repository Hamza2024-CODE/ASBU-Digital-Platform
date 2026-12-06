<?php

namespace App\Domain\Settings\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThemePreset extends Model
{
    protected $fillable = [
        'slug',
        'name_ar',
        'name_en',
        'name_fr',
        'is_official_asbu',
        'is_active',
        'config_json',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_official_asbu' => 'boolean',
            'is_active' => 'boolean',
            'config_json' => 'array',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
