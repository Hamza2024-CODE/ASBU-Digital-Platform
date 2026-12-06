<?php

namespace App\Domain\Cooperation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CooperationAgreementTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['cooperation_agreement_id', 'locale', 'title', 'summary'];

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(CooperationAgreement::class, 'cooperation_agreement_id');
    }
}
