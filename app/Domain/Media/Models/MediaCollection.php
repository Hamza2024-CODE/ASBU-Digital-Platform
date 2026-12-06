<?php

namespace App\Domain\Media\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MediaCollection extends Model
{
    protected $fillable = ['slug', 'collection_type', 'is_public'];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    public function items(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'media_collection_items')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }
}
