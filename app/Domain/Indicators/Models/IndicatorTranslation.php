<?php

namespace App\Domain\Indicators\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndicatorTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['indicator_id', 'locale', 'label', 'unit_label'];

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }
}
