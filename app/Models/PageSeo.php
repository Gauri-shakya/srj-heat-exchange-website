<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    protected $fillable = ['page_slug', 'meta_title', 'meta_description', 'meta_keywords', 'og_image', 'schema_markup', 'canonical_url'];

    public static function getForPage($slug)
    {
        return static::where('page_slug', $slug)->first();
    }
}
