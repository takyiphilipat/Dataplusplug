<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProviderBalance extends Model
{
    protected $table    = 'provider_balance';
    protected $fillable = ['balance'];

    public static function get(): self
    {
        return static::firstOrCreate([], ['balance' => 0.00]);
    }

    public static function deposit(float $amount, string $reference): void
    {
        $record        = static::get();
        $balanceBefore = $record->balance;
        $balanceAfter  = $balanceBefore + $amount;

        $record->update(['balance' => $balanceAfter]);

        ProviderTransaction::create([
            'type'           => 'deposit',
            'amount'         => $amount,
            'balance_before' => $balanceBefore,
            'balance_after'  => $balanceAfter,
            'reference'      => $reference,
            'description'    => 'Admin deposit via Paystack',
        ]);
    }

    public static function deduct(float $amount, int $orderId, string $description): bool
    {
        $record = static::get();

        if ($record->balance < $amount) {
            return false;
        }

        $balanceBefore = $record->balance;
        $balanceAfter  = $balanceBefore - $amount;

        $record->update(['balance' => $balanceAfter]);

        ProviderTransaction::create([
            'type'           => 'deduction',
            'amount'         => $amount,
            'balance_before' => $balanceBefore,
            'balance_after'  => $balanceAfter,
            'order_id'       => $orderId,
            'description'    => $description,
        ]);

        return true;
    }
}
