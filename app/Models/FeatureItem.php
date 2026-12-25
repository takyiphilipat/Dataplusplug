<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureItem extends Model
{
    protected $fillable = ['icon', 'title', 'text', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
