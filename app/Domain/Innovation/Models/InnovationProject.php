<?php

namespace App\Domain\Innovation\Models;

use App\Domain\Shared\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InnovationProject extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'stage', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(InnovationProjectTranslation::class);
    }
}
