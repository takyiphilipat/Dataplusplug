<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Order;
use App\Services\PaystackService;
use App\Services\DataBossHubService;
use Illuminate\Support\Facades\Log;
use Exception;

class PaystackWebhookController extends Controller
{
    protected PaystackService $paystack;
    protected DataBossHubService $dataBossHub;

    public function __construct(PaystackService $paystack, DataBossHubService $dataBossHub)
    {
        $this->paystack = $paystack;
        $this->dataBossHub = $dataBossHub;
    }

    /**
     * Handle incoming webhooks from Paystack
     */
    public function handle(Request $request): JsonResponse
    {
        try {
            $payload = $request->getContent();
            $signature = $request->header('x-paystack-signature');

            // Verify webhook signature
            if (empty($signature) || !$this->paystack->verifyWebhookSignature($payload, $signature)) {
                Log::warning('Invalid webhook signature attempt', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid signature'
                ], 401);
            }

            $event = json_decode($payload, true);

            if (!$event || !isset($event['event'])) {
                Log::error('Invalid webhook payload received', ['payload' => $payload]);
                return response()->json(['status' => 'error', 'message' => 'Invalid payload'], 400);
            }

            Log::info('Paystack webhook received', [
                'event' => $event['event'],
                'reference' => $event['data']['reference'] ?? 'N/A',
            ]);

            // Handle different event types
            switch ($event['event']) {
                case 'charge.success':
                    $this->handleChargeSuccess($event['data']);
                    break;

                case 'charge.failed':
                    $this->handleChargeFailed($event['data']);
                    break;

                default:
                    Log::info('Unhandled webhook event type', ['event' => $event['event']]);
            }

            return response()->json(['status' => 'success', 'message' => 'Webhook processed'], 200);

        } catch (Exception $e) {
            Log::error('Webhook processing error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['status' => 'error', 'message' => 'Internal error'], 200);
        }
    }

    /**
     * Handle successful charge event
     */
    protected function handleChargeSuccess(array $data): void
    {
        try {
            $reference = $data['reference'] ?? null;
            $amount = isset($data['amount']) ? $this->paystack->convertFromKobo($data['amount']) : 0;

            if (empty($reference)) {
                Log::error('Charge success webhook missing reference', ['data' => $data]);
                return;
            }

            $order = Order::where('order_number', $reference)->first();

            if (!$order) {
                Log::warning('Order not found for charge success webhook', ['reference' => $reference]);
                return;
            }

            // Check if already processed
            if ($order->payment_status === 'success') {
                Log::info('Order already marked as successful', [
                    'order_id' => $order->id,
                    'reference' => $reference,
                ]);
                return;
            }

            // Verify amount matches
            if (abs($order->price - $amount) > 0.01) {
                Log::error('Amount mismatch in webhook', [
                    'order_id' => $order->id,
                    'expected_amount' => $order->price,
                    'received_amount' => $amount,
                ]);
                return;
            }

            // Update order payment status
            $order->update([
                'payment_status' => 'success',
                'payment_reference' => $reference,
                'updated_at' => now(),
            ]);

            Log::info('Payment confirmed via webhook', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'amount' => $amount,
                'beneficiary' => $order->beneficiary_number,
            ]);

            // 🔥 NOW SEND TO DATABOSSHUB API
            $this->deliverDataToCustomer($order);

        } catch (Exception $e) {
            Log::error('Error handling charge success webhook', [
                'error' => $e->getMessage(),
                'reference' => $data['reference'] ?? 'N/A',
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Deliver data to customer via DataBossHub API
     */
    protected function deliverDataToCustomer(Order $order): void
    {
        try {
            // Update status to processing
            $order->update(['delivery_status' => 'processing']);

            Log::info('Attempting data delivery', [
                'order_id' => $order->id,
                'network' => $order->category->name,
                'plan' => $order->product->name,
                'beneficiary' => $order->beneficiary_number,
            ]);

            // Send to DataBossHub API
            $result = $this->dataBossHub->sendOrder($order);

            if ($result['success']) {
                // Delivery successful
                $order->update([
                    'delivery_status' => 'delivered',
                    'delivery_response' => json_encode($result['data']),
                    'delivered_at' => now(),
                ]);

                Log::info('Data delivery successful', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'response' => $result['data'],
                ]);
            } else {
                // Delivery failed
                $order->update([
                    'delivery_status' => 'failed',
                    'delivery_response' => json_encode($result),
                ]);

                Log::error('Data delivery failed', [
                    'order_id' => $order->id,
                    'error' => $result['error'] ?? 'Unknown error',
                ]);

                // TODO: Send notification to admin about failed delivery
                // TODO: Implement retry logic if needed
            }

        } catch (Exception $e) {
            $order->update([
                'delivery_status' => 'failed',
                'delivery_response' => json_encode(['error' => $e->getMessage()]),
            ]);

            Log::error('Exception during data delivery', [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Handle failed charge event
     */
    protected function handleChargeFailed(array $data): void
    {
        try {
            $reference = $data['reference'] ?? null;
            $gatewayResponse = $data['gateway_response'] ?? 'Unknown reason';

            if (empty($reference)) {
                Log::error('Charge failed webhook missing reference', ['data' => $data]);
                return;
            }

            $order = Order::where('order_number', $reference)->first();

            if (!$order) {
                Log::warning('Order not found for charge failed webhook', ['reference' => $reference]);
                return;
            }

            if ($order->payment_status === 'pending') {
                $order->update([
                    'payment_status' => 'failed',
                    'payment_reference' => $reference,
                    'delivery_status' => 'failed', // Also mark delivery as failed
                    'updated_at' => now(),
                ]);

                Log::info('Payment marked as failed via webhook', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'reason' => $gatewayResponse,
                ]);
            }

        } catch (Exception $e) {
            Log::error('Error handling charge failed webhook', [
                'error' => $e->getMessage(),
                'reference' => $data['reference'] ?? 'N/A',
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
