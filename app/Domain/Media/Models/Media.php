<?php

namespace App\Domain\Media\Models;

use App\Domain\Shared\Concerns\HasTranslations;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasTranslations, SoftDeletes;

    public const RIGHTS_CLEARED_PUBLIC = 'cleared_public';

    public const RIGHTS_INTERNAL_ONLY = 'internal_only';

    public const RIGHTS_MEMBER_RESTRICTED = 'member_restricted';

    protected $fillable = [
        'uuid',
        'uploader_id',
        'folder_id',
        'disk',
        'visibility',
        'media_type',
        'rights_status',
        'rights_holder',
        'public_clearance_confirmed',
        'cleared_by',
        'cleared_at',
        'original_filename',
        'storage_path',
        'mime_type',
        'extension',
        'size_bytes',
        'width',
        'height',
        'duration_seconds',
        'sha256_hash',
        'variants',
        'external_url',
    ];

    protected function casts(): array
    {
        return [
            'public_clearance_confirmed' => 'boolean',
            'cleared_at' => 'datetime',
            'variants' => 'array',
        ];
    }

    public function translations(): HasMany
    {
        return $this->hasMany(MediaTranslation::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'folder_id');
    }

    public function scopePubliclyCleared(Builder $query): Builder
    {
        return $query
            ->where('visibility', 'public')
            ->where('rights_status', self::RIGHTS_CLEARED_PUBLIC)
            ->where('public_clearance_confirmed', true);
    }

    public function publicUrl(): ?string
    {
        if ($this->visibility !== 'public' || $this->rights_status !== self::RIGHTS_CLEARED_PUBLIC || ! $this->public_clearance_confirmed) {
            return null;
        }

        if ($this->disk === 'direct_public') {
            return '/'.ltrim($this->storage_path, '/');
        }

        return Storage::disk($this->disk)->url($this->storage_path);
    }
}
