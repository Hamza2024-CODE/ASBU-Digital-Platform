<?php

namespace App\Domain\Publications\Models;

use App\Domain\Media\Models\Media;
use App\Domain\Shared\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publication extends Model
{
    use HasTranslations, SoftDeletes;

    protected $fillable = [
        'uuid',
        'publication_type',
        'published_year',
        'rights_status',
        'public_clearance_confirmed',
        'is_sample',
        'is_published',
        'file_media_id',
        'cover_media_id',
        'download_count',
    ];

    protected function casts(): array
    {
        return [
            'public_clearance_confirmed' => 'boolean',
            'is_sample' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PublicationTranslation::class);
    }

    public function fileMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'file_media_id');
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function scopePubliclyCleared(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where('rights_status', Media::RIGHTS_CLEARED_PUBLIC)
            ->where('public_clearance_confirmed', true);
    }

    public function downloadUrl(): ?string
    {
        return $this->fileMedia?->publicUrl();
    }

    public function coverUrl(): ?string
    {
        return $this->coverMedia?->publicUrl();
    }
}
