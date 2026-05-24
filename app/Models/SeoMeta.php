<?php

// app/Models/SeoMeta.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    protected $fillable = [
        'meta_title','meta_description','focus_keyphrase','canonical_url',
        'og_title','og_description','og_image',
        'twitter_title','twitter_description','twitter_image',
        'robots_noindex','robots_nofollow',
        'jsonld','meta_extra',
    ];

    protected $casts = [
        'robots_noindex' => 'bool',
        'robots_nofollow'=> 'bool',
        'meta_extra'     => 'array',
    ];

    public function seoable(){ return $this->morphTo(); }
}
