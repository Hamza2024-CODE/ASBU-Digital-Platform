<?php

namespace App\Domain\Events\Models;

use App\Domain\Media\Models\Media;
use App\Domain\Shared\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'starts_at', 'ends_at', 'status', 'is_sample', 'is_published', 'featured_media_id', 'registration_url'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'is_sample' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(EventTranslation::class);
    }

    public function featuredMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_media_id');
    }
}
