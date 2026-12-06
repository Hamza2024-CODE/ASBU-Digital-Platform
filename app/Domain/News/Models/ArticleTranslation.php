<?php

namespace App\Domain\News\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleTranslation extends Model
{
    protected $fillable = [
        'article_id',
        'locale',
        'title',
        'subtitle',
        'slug',
        'excerpt',
        'content_html',
        'body_plain',
        'translation_status',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
