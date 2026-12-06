<?php

namespace App\Domain\Cooperation\Models;

use App\Domain\Shared\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CooperationAgreement extends Model
{
    use HasTranslations;

    protected $fillable = ['partner_id', 'signed_at', 'status'];

    protected function casts(): array
    {
        return ['signed_at' => 'date'];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(CooperationAgreementTranslation::class);
    }
}
