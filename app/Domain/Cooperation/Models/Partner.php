<?php

namespace App\Domain\Cooperation\Models;

use App\Domain\Media\Models\Media;
use App\Domain\Shared\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    use HasTranslations;

    protected $fillable = [
        'code',
        'partner_type',
        'region',
        'country_code',
        'map_x',
        'map_y',
        'is_headquarters',
        'is_featured_on_map',
        'logo_media_id',
        'website_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'map_x' => 'float',
            'map_y' => 'float',
            'is_headquarters' => 'boolean',
            'is_featured_on_map' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PartnerTranslation::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(CooperationAgreement::class);
    }

    public function logoMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_media_id');
    }
}
