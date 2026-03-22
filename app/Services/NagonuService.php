<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProviderBalance;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Exception;

class NagonuService
{
    protected string $baseUrl = 'https://www.nagonu.com';
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.nagonu.key');
    }

    protected function headers(): array
    {
        return ['x-api-key' => $this->apiKey];
    }

    public function getWalletBalance(): float
    {
        try {
            $response = Http::withHeaders($this->headers())
                ->get("{$this->baseUrl}/api/wallet.php");

            return (float) $response->json('data.wallet', 0.00);
        } catch (Exception $e) {
            Log::error('Nagonu wallet fetch failed', ['error' => $e->getMessage()]);
            return 0.00;
        }
    }

    public function getPackages(): array
    {
        try {
            $response = Http::withHeaders($this->headers())
                ->get("{$this->baseUrl}/api/packages.php");

            return $response->json('data.data', []);
        } catch (Exception $e) {
            Log::error('Nagonu packages fetch failed', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function sendOrder(Order $order): array
    {
        try {
            $product = $order->product;

            // Auto sync local balance with Nagonu live wallet
            $liveBalance = $this->getWalletBalance();
            ProviderBalance::first()->update(['balance' => $liveBalance]);

            if ($liveBalance < $product->nagonu_price) {
                Log::error('Insufficient provider balance', [
                    'order_id'         => $order->id,
                    'nagonu_price'     => $product->nagonu_price,
                    'provider_balance' => $liveBalance,
                ]);
                return [
                    'success' => false,
                    'error'   => 'Insufficient provider balance.',
                ];
            }

            $payload = [
                'recipient_number' => $order->beneficiary_number,
                'service_name'     => $product->nagonu_service_name,
                'network'          => $product->nagonu_network,
                'offer_id'         => $product->nagonu_offer_id,
            ];

            Log::info('Sending order to Nagonu', [
                'order_id'     => $order->id,
                'payload'      => $payload,
                'nagonu_price' => $product->nagonu_price,
                'sell_price'   => $order->price,
                'profit'       => $order->price - $product->nagonu_price,
            ]);

            $response = Http::withHeaders($this->headers())
                ->timeout(60)
                ->post("{$this->baseUrl}/api/send_order.php", $payload);

            $result = $response->json();

            Log::info('Nagonu response', [
                'order_id' => $order->id,
                'response' => $result,
            ]);

            if (isset($result['status']) && $result['status'] === 200) {
                ProviderBalance::deduct(
                    $product->nagonu_price,
                    $order->id,
                    "Order #{$order->order_number} → {$order->beneficiary_number} ({$product->name})"
                );

                return [
                    'success'      => true,
                    'data'         => $result,
                    'reference_id' => $result['reference_id'] ?? null,
                    'nagonu_order' => $result['order_id'] ?? null,
                ];
            }

            return [
                'success' => false,
                'error'   => $result['message'] ?? 'Nagonu API error',
                'data'    => $result,
            ];

        } catch (Exception $e) {
            Log::error('Nagonu sendOrder exception', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    public function getOrderStatus(string $referenceId, bool $isBigTime = false): array
    {
        try {
            $endpoint = $isBigTime
                ? '/api/response_big_time.php'
                : '/api/response_regular.php';

            $response = Http::withHeaders($this->headers())
                ->get("{$this->baseUrl}{$endpoint}", [
                    'reference_id' => $referenceId,
                ]);

            return $response->json();
        } catch (Exception $e) {
            Log::error('Nagonu status fetch failed', [
                'reference_id' => $referenceId,
                'error'        => $e->getMessage(),
            ]);
            return [];
        }
    }

    // ✅ NEW — Sync order status from Nagonu to local DB
    public function syncOrderStatus(Order $order): string
{
    try {
        if (!$order->nagonu_reference_id) {
            return $order->delivery_status;
        }

        $response = $this->getOrderStatus($order->nagonu_reference_id);

        // Check top-level status code first
        $statusCode = $response['status'] ?? null;

        // These status codes mean the order failed
        $failedCodes = [101, 102, 103, 500, 555];

        if (in_array($statusCode, $failedCodes)) {
            $order->update(['delivery_status' => 'failed']);
            Log::info('Order marked failed via status code', [
                'order_id'    => $order->id,
                'status_code' => $statusCode,
            ]);
            return 'failed';
        }

        if (!isset($response['data']['order_status'])) {
            return $order->delivery_status;
        }

        $nagouStatus = strtolower($response['data']['order_status']);

        // Map Nagonu order_status → your local status
        $statusMap = [
            'pending'    => 'processing', // still being processed
            'processing' => 'processing', // still being processed
            'successful' => 'delivered',  // ✅ confirmed delivered
            'failed'     => 'failed',
        ];

        $localStatus = $statusMap[$nagouStatus] ?? 'processing';
        $updateData  = ['delivery_status' => $localStatus];

        // Use Nagonu's order_date + order_time as delivered_at
        if ($localStatus === 'delivered' && !$order->delivered_at) {
            try {
                $dateStr = ($response['data']['order_date'] ?? '') . ' ' . ($response['data']['order_time'] ?? '');
                $updateData['delivered_at'] = Carbon::parse($dateStr);
            } catch (\Exception $e) {
                $updateData['delivered_at'] = now();
            }
        }

        $order->update($updateData);

        Log::info('Order status synced', [
            'order_id'      => $order->id,
            'nagonu_status' => $nagouStatus,
            'local_status'  => $localStatus,
        ]);

        return $localStatus;

    } catch (Exception $e) {
        Log::error('Order status sync failed', [
            'order_id' => $order->id,
            'error'    => $e->getMessage(),
        ]);
        return $order->delivery_status;
    }
}
}
