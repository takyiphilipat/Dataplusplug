<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderTransaction extends Model
{
    protected $fillable = [
        'type', 'amount', 'balance_before',
        'balance_after', 'reference', 'description', 'order_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
