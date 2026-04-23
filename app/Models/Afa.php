<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Afa extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone_number',
        'date_of_birth',
        'location',
        'ghana_card_number',
        'amount',
        'paystack_reference',
        'payment_status',
          'base_price',  
       'agent_profit',
        'registration_status',
        'referral_code',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'amount'        => 'decimal:2',
    ];

    /** Whether this registration has been paid for */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
