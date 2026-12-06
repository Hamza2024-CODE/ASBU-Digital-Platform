<?php

namespace App\Domain\Pages\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageRevision extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'page_id',
        'editor_id',
        'locale',
        'version_number',
        'title',
        'slug',
        'summary',
        'content_html',
        'sections_json',
        'status',
        'note',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'sections_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'editor_id');
    }
}
