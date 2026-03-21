<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
class Category extends Model
{
    protected $fillable = ['name', 'slug', 'image'];

    // Only return active products on frontend
    public function products()
    {
        return $this->hasMany(Product::class)->where('is_active', true)->orderBy('price');
    }

    // All products (for admin)
    public function allProducts()
    {
        return $this->hasMany(Product::class)->orderBy('price');
    }

    protected static function booted()
    {


    
        static::deleting(function (Category $category) {
            if ($category->image) {
                $path = public_path('assets/images/categories/' . basename($category->image));

                if (File::exists($path)) {
                    File::delete($path);
                }
            }
        });
    }
}

