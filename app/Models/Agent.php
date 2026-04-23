<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Agent extends Model
{
    protected $fillable = [
        'user_id',
        'referral_code',
        'is_active',
         'afa_price',
    ];

    protected $casts = [
        'is_active' => 'boolean',
            'afa_price' => 'decimal:2',
    ];

    // Auto-generate referral code when creating agent
protected static function booted()
{
    static::creating(function ($agent) {
        if (empty($agent->referral_code) && $agent->user) {
            $agent->referral_code = $agent->user->name;
        }
    });


    static::deleting(function ($agent) {
        $agent->user()->delete();
    });
}


    public static function generateUniqueReferralCode(): string
    {
        do {
            $code = strtoupper(Str::random(8)); // Generates 8-character code
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }


    public function getAfaPrice(): float
{
    if ($this->afa_price !== null) {
        return (float) $this->afa_price;
    }

    return (float) \App\Models\Setting::get('afa_price', 13.00);
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productProfits()
    {
        return $this->hasMany(AgentProductProfit::class);
    }

    public function orders()
{
    return $this->hasMany(Order::class);
}

    public function getProfitForProduct($productId): float
    {
        $profit = $this->productProfits()
            ->where('product_id', $productId)
            ->first();

        return $profit ? $profit->profit_amount : 0;
    }

    public function withdrawalRequests()
{
    return $this->hasMany(WithdrawalRequest::class);
}

public function pendingWithdrawal()
{
    return $this->hasOne(WithdrawalRequest::class)->where('status', 'pending')->latest();
}

public function gifts()
{
    return $this->hasMany(AgentGift::class);
}


}
