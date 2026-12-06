<?php

namespace App\Domain\Indicators\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndicatorSnapshot extends Model
{
    public $timestamps = false;

    protected $fillable = ['indicator_id', 'period_label', 'numeric_value', 'verified_by', 'recorded_at'];

    protected function casts(): array
    {
        return [
            'numeric_value' => 'float',
            'recorded_at' => 'datetime',
        ];
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }
}
