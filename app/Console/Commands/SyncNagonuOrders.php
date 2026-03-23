<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Services\NagonuService;
use Illuminate\Support\Facades\Log;

class SyncNagonuOrders extends Command
{
    protected $signature   = 'nagonu:sync-orders';
    protected $description = 'Sync delivery status for processing orders from Nagonu';

    public function handle(NagonuService $nagonu): void
    {
        // Only orders that are paid and still processing
        $orders = Order::where('payment_status', 'success')
            ->where('delivery_status', 'processing')
            ->whereNotNull('nagonu_reference_id')
            ->get();

        if ($orders->isEmpty()) {
            $this->info('No processing orders to sync.');
            return;
        }

        $this->info("Syncing {$orders->count()} orders...");

        foreach ($orders as $order) {
            $status = $nagonu->syncOrderStatus($order);

            $this->line("Order #{$order->order_number} → {$status}");

            Log::info('Nagonu sync', [
                'order_id' => $order->id,
                'status'   => $status,
            ]);
        }

        $this->info('Sync complete.');
    }
}
