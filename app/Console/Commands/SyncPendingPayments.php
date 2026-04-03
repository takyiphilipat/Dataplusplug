<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\PaystackService;
use App\Services\NagonuService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncPendingPayments extends Command
{
    protected $signature   = 'orders:sync-pending-payments';
    protected $description = 'Re-verify pending orders against Paystack and trigger delivery if paid';

    public function __construct(
        protected PaystackService $paystack,
        protected NagonuService $nagonu
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $stuckOrders = Order::with(['product', 'agent'])
            ->where('payment_status', 'pending')
            ->where('created_at', '<', now()->subMinutes(5))
            ->where('created_at', '>', now()->subHours(24)) // don't re-check very old ones
            ->get();

        if ($stuckOrders->isEmpty()) {
            $this->info('No stuck orders found.');
            return self::SUCCESS;
        }

        $this->info("Found {$stuckOrders->count()} stuck order(s). Verifying...");

        foreach ($stuckOrders as $order) {
            $this->processOrder($order);
        }

        return self::SUCCESS;
    }

    protected function processOrder(Order $order): void
    {
        try {
            $result = $this->paystack->verifyPayment($order->order_number);

            if (!$result['status']) {
                $this->warn("Could not verify order #{$order->order_number} — Paystack API error.");
                return;
            }

            $data          = $result['data'];
            $paystackStatus = $data['status'] ?? 'unknown';

            if ($paystackStatus === 'success') {
                $this->info("Order #{$order->order_number} is paid. Updating and delivering...");

                $order->update([
                    'payment_status'    => 'success',
                    'payment_reference' => $order->order_number,
                    'receipt_number'    => $data['receipt_number'] ?? null,
                    'payment_channel'   => $data['channel'] ?? null,
                    'payment_fees'      => isset($data['fees'])
                                            ? $this->paystack->convertFromKobo($data['fees'])
                                            : null,
                    'paid_at'           => isset($data['paid_at'])
                                            ? \Carbon\Carbon::parse($data['paid_at'])
                                            : now(),
                    'payment_message'   => $data['message'] ?? null,
                    'customer_email'    => $data['customer']['email'] ?? null,
                ]);

                $this->deliverOrder($order);

                Log::info('SyncPendingPayments: order recovered', [
                    'order_id'     => $order->id,
                    'order_number' => $order->order_number,
                    'channel'      => $data['channel'] ?? null,
                ]);

            } elseif (in_array($paystackStatus, ['failed', 'abandoned'])) {
                $this->line("Order #{$order->order_number} is {$paystackStatus}. Marking as failed.");

                $order->update([
                    'payment_status'  => 'failed',
                    'delivery_status' => 'failed',
                ]);

                Log::info('SyncPendingPayments: order marked failed', [
                    'order_id'       => $order->id,
                    'paystack_status' => $paystackStatus,
                ]);

            } else {
                $this->line("Order #{$order->order_number} still {$paystackStatus} on Paystack. Skipping.");
            }

        } catch (\Exception $e) {
            $this->error("Error processing order #{$order->order_number}: {$e->getMessage()}");
            Log::error('SyncPendingPayments error', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    protected function deliverOrder(Order $order): void
    {
        if (in_array($order->delivery_status, ['processing', 'delivered'])) {
            $this->line("Order #{$order->order_number} delivery already triggered. Skipping.");
            return;
        }

        $order->update(['delivery_status' => 'processing']);

        $result = $this->nagonu->sendOrder($order);

        if ($result['success']) {
            $order->update([
                'delivery_status'     => 'processing',
                'delivery_response'   => json_encode($result['data']),
                'nagonu_reference_id' => $result['reference_id'] ?? null,
            ]);

            $this->info("Delivery submitted for order #{$order->order_number}.");
        } else {
            $order->update([
                'delivery_status'   => 'failed',
                'delivery_response' => json_encode($result),
            ]);

            $this->error("Delivery failed for order #{$order->order_number}: " . ($result['error'] ?? 'Unknown'));
        }
    }
}
