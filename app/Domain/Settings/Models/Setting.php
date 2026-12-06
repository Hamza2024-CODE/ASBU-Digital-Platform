<?php

namespace App\Domain\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;

    protected $fillable = ['group', 'key', 'value', 'is_public', 'updated_by', 'updated_at'];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
            'updated_at' => 'datetime',
        ];
    }
}
