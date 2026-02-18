<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    protected static function booted()
    {


        // ❌ Delete image when deleting category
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

