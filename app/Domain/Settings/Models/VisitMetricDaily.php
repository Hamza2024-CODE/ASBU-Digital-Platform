<?php

namespace App\Domain\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class VisitMetricDaily extends Model
{
    public $timestamps = false;

    protected $table = 'visit_metrics_daily';

    protected $fillable = ['metric_date', 'locale', 'path_group', 'views_count'];

    protected function casts(): array
    {
        return ['metric_date' => 'date'];
    }
}
