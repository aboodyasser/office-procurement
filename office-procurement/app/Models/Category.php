<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name_ar', 'name_en', 'slug'];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getNameAttribute()
    {
        if (app()->getLocale() === 'en') {
            return $this->attributes['name_en'] ?? $this->attributes['name_ar'];
        }
        return $this->attributes['name_ar'];
    }
}
