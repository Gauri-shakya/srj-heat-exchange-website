<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReplacementPart extends Model
{
    protected $fillable = [
        'brand_id', 'name', 'slug', 'short_description', 'description',
        'image', 'gallery', 'models_supported', 'order', 'is_active',
        'meta_title', 'meta_description'
    ];

    protected $casts = [
        'gallery' => 'array',
        'models_supported' => 'array',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(ReplacementBrand::class, 'brand_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
