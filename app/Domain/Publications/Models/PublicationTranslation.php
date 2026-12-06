<?php

namespace App\Domain\Publications\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicationTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['publication_id', 'locale', 'title', 'summary'];

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }
}
