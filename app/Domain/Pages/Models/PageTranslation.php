<?php

namespace App\Domain\Pages\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageTranslation extends Model
{
    protected $fillable = ['page_id', 'locale', 'title', 'slug', 'summary', 'content_html', 'sections_json'];

    protected function casts(): array
    {
        return ['sections_json' => 'array'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
