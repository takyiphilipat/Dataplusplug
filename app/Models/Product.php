<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'price',
        'nagonu_price',
        'nagonu_service_name',
        'nagonu_network',
        'nagonu_offer_id',
        'is_active',
        'in_stock',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'price'           => 'decimal:2',
        'nagonu_price'    => 'decimal:2',
        'nagonu_offer_id' => 'integer',
        'in_stock'        => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
