<?php

namespace App\Domain\Indicators\Models;

use App\Domain\Shared\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indicator extends Model
{
    use HasTranslations;

    protected $fillable = ['code', 'category', 'display_value', 'is_verified', 'is_featured_home', 'sort_order'];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'is_featured_home' => 'boolean',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(IndicatorTranslation::class);
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(IndicatorSnapshot::class)->orderBy('id');
    }
}
