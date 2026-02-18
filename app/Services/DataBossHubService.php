<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\DeliveryLog;
use Exception;

class DataBossHubService
{
    protected string $apiUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->apiUrl = config('services.databosshub.url', 'https://www.databosshub.org/api/v1');
        $this->apiKey = config('services.databosshub.api_key');
    }

    public function sendOrder(Order $order): array
    {
        // Create delivery log entry
        $deliveryLog = DeliveryLog::create([
            'order_id' => $order->id,
            'status' => 'processing',
            'api_endpoint' => $this->apiUrl . '/order',
        ]);

        try {
            $payload = [
                'network' => $order->category->name,
                'data_plan' => $order->product->name,
                'beneficiary' => $order->beneficiary_number,
                'reference' => $order->order_number,
            ];

            // Save request payload
            $deliveryLog->update([
                'request_payload' => json_encode($payload),
                'sent_at' => now(),
            ]);

            Log::info('Sending order to DataBossHub', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'delivery_log_id' => $deliveryLog->id,
            ]);

            $response = Http::withHeaders([
                'X-API-KEY' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->timeout(30)
            ->post($this->apiUrl . '/order', $payload);

            // Update delivery log with response
            $deliveryLog->update([
                'response_code' => $response->status(),
                'response_data' => $response->body(),
                'status' => $response->successful() ? 'success' : 'failed',
                'error_message' => $response->successful() ? null : 'API returned error status',
            ]);

            if ($response->successful()) {
                Log::info('Order successfully sent to DataBossHub', [
                    'order_id' => $order->id,
                    'delivery_log_id' => $deliveryLog->id,
                    'response' => $response->json(),
                ]);

                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status_code' => $response->status(),
                    'delivery_log_id' => $deliveryLog->id,
                ];
            }

            Log::error('DataBossHub API returned error', [
                'order_id' => $order->id,
                'delivery_log_id' => $deliveryLog->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'error' => $response->body(),
                'status_code' => $response->status(),
                'delivery_log_id' => $deliveryLog->id,
            ];

        } catch (Exception $e) {
            // Log exception
            $deliveryLog->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            Log::error('Exception sending order to DataBossHub', [
                'order_id' => $order->id,
                'delivery_log_id' => $deliveryLog->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }
}
