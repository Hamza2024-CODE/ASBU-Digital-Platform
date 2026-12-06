<?php

namespace App\Domain\Editorial\Models;

use App\Domain\News\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EditorialComment extends Model
{
    public $timestamps = false;

    protected $fillable = ['article_id', 'user_id', 'comment', 'is_resolved', 'created_at'];

    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
