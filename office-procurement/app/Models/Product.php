<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name', 'name_en', 'description', 'price', 'stock_quantity', 'image', 'user_id', 'category_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getNameAttribute($value)
    {
        if (app()->getLocale() === 'en') {
            return $this->attributes['name_en'] ?? $value;
        }
        return $value;
    }
}
