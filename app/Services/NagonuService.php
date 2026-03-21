<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProviderBalance;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

        // ✅ Auto sync local balance with Nagonu live wallet before every order
        $liveBalance = $this->getWalletBalance();
        ProviderBalance::first()->update(['balance' => $liveBalance]);

        // Check provider balance against nagonu_price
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

        // Build payload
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

            // Deduct nagonu_price from local balance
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
}
