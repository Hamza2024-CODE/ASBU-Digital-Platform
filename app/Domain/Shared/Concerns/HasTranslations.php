<?php

namespace App\Domain\Shared\Concerns;

use App\Domain\Shared\Support\LocaleRegistry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasTranslations
{
    abstract public function translations(): HasMany;

    public function translation(?string $locale = null): ?Model
    {
        $target = LocaleRegistry::normalize($locale ?? app()->getLocale());
        $items = $this->relationLoaded('translations')
            ? $this->getRelation('translations')
            : $this->translations()->get();

        return $items->firstWhere('locale', $target)
            ?? $items->firstWhere('locale', 'ar')
            ?? $items->firstWhere('locale', 'en')
            ?? $items->first();
    }
}
