<?php

namespace App\Domain\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected $fillable = [
        'seoable_type',
        'seoable_id',
        'locale',
        'meta_title',
        'meta_description',
        'canonical_url',
        'og_title',
        'og_description',
        'robots',
        'schema_type',
    ];
}
