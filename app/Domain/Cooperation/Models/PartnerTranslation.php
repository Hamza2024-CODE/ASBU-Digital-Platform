<?php

namespace App\Domain\Cooperation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['partner_id', 'locale', 'name', 'role_label', 'description'];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }
}
