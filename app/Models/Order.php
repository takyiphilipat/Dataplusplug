<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_number',
        'beneficiary_number',
        'category_id',
        'product_id',
        'agent_id',
        'price',
        'agent_profit',
        'payment_status',
        'payment_reference',
          'delivery_status',
        'delivery_response',
        'delivered_at',
        'nagonu_reference_id',
        'payment_channel',
        'payment_fees',
        'receipt_number',
        'paid_at',
        'payment_message',
        'customer_email',

    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'agent_profit' => 'decimal:2',
         'payment_fees' => 'decimal:2', // Cast payment_fees as decimal
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'delivered_at' => 'datetime',
        'paid_at'      => 'datetime', 

    ];

    /**
     * Get the category associated with the order.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the product associated with the order.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope a query to only include successful orders.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('payment_status', 'success');
    }

    /**
     * Scope a query to only include pending orders.
     */
    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

     public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    /**
     * Scope a query to only include failed orders.
     */
    public function scopeFailed($query)
    {
        return $query->where('payment_status', 'failed');
    }

    /**
     * Check if order payment was successful.
     */
    public function isSuccessful(): bool
    {
        return $this->payment_status === 'success';
    }

    /**
     * Check if order payment is pending.
     */
    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    /**
     * Check if order payment failed.
     */
    public function isFailed(): bool
    {
        return $this->payment_status === 'failed';
    }
}
