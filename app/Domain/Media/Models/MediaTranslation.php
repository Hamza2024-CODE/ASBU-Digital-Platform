<?php

namespace App\Domain\Media\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaTranslation extends Model
{
    protected $fillable = ['media_id', 'locale', 'title', 'alt_text', 'caption', 'credit'];

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}
