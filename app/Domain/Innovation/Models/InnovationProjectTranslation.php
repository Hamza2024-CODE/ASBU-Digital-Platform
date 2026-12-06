<?php

namespace App\Domain\Innovation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InnovationProjectTranslation extends Model
{
    public $timestamps = false;

    protected $fillable = ['innovation_project_id', 'locale', 'status_badge', 'title', 'description'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(InnovationProject::class, 'innovation_project_id');
    }
}
