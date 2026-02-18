<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgentProductProfit extends Model
{
    protected $fillable = [
        'agent_id',
        'product_id',
        'profit_amount',
    ];

    protected $casts = [
        'profit_amount' => 'decimal:2',
    ];

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
