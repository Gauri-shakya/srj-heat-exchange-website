<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReplacementBrand extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'logo', 'order', 'is_active', 'meta_title', 'meta_description'];

    public function parts(): HasMany
    {
        return $this->hasMany(ReplacementPart::class, 'brand_id');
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
