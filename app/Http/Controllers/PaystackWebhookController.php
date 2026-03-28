<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\NagonuService;
use App\Services\PaystackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class PaystackWebhookController extends Controller
{
    protected PaystackService $paystack;
    protected NagonuService   $nagonu;

    public function __construct(PaystackService $paystack, NagonuService $nagonu)
    {
        $this->paystack = $paystack;
        $this->nagonu   = $nagonu;
    }

    public function handle(Request $request): JsonResponse
    {
        try {
            $payload   = $request->getContent();
            $signature = $request->header('x-paystack-signature');

            if (empty($signature) || !$this->paystack->verifyWebhookSignature($payload, $signature)) {
                Log::warning('Invalid webhook signature', ['ip' => $request->ip()]);
                return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 401);
            }

            $event = json_decode($payload, true);

            if (!$event || !isset($event['event'])) {
                return response()->json(['status' => 'error', 'message' => 'Invalid payload'], 400);
            }

            Log::info('Paystack webhook received', [
                'event'     => $event['event'],
                'reference' => $event['data']['reference'] ?? 'N/A',
            ]);

            switch ($event['event']) {
                case 'charge.success':
                    $this->handleChargeSuccess($event['data']);
                    break;
                case 'charge.failed':
                    $this->handleChargeFailed($event['data']);
                    break;
                default:
                    Log::info('Unhandled webhook event', ['event' => $event['event']]);
            }

            return response()->json(['status' => 'success'], 200);

        } catch (Exception $e) {
            Log::error('Webhook error', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error'], 200);
        }
    }

    protected function handleChargeSuccess(array $data): void
    {
        try {
            $reference = $data['reference'] ?? null;
            $amount    = isset($data['amount'])
                ? $this->paystack->convertFromKobo($data['amount'])
                : 0;

            if (empty($reference)) return;

            $order = Order::with('product')->where('order_number', $reference)->first();

            if (!$order) {
                Log::warning('Order not found', ['reference' => $reference]);
                return;
            }

            if ($order->payment_status === 'success') {
                if (!in_array($order->delivery_status, ['processing', 'delivered'])) {
                    Log::info('Payment already confirmed, retrying delivery via webhook', [
                        'order_id'        => $order->id,
                        'delivery_status' => $order->delivery_status,
                    ]);
                    $this->deliverDataToCustomer($order);
                }
                return;
            }

            if (abs($order->price - $amount) > 0.01) {
                Log::error('Amount mismatch', [
                    'order_id' => $order->id,
                    'expected' => $order->price,
                    'received' => $amount,
                ]);
                return;
            }

            $order->update([
                'payment_status'    => 'success',
                'payment_reference' => $reference,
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

            Log::info('Payment confirmed via webhook', [
                'order_id' => $order->id,
                'amount'   => $amount,
                'channel'  => $data['channel'] ?? null,
                'fees'     => $data['fees'] ?? null,
                'receipt'  => $data['receipt_number'] ?? null,
            ]);

            $this->deliverDataToCustomer($order);

        } catch (Exception $e) {
            Log::error('handleChargeSuccess error', ['error' => $e->getMessage()]);
        }
    }

    protected function deliverDataToCustomer(Order $order): void
    {
        try {
            if (in_array($order->delivery_status, ['processing', 'delivered'])) {
                Log::info('Delivery already triggered, webhook skipping', [
                    'order_id'        => $order->id,
                    'delivery_status' => $order->delivery_status,
                ]);
                return;
            }

            $order->update(['delivery_status' => 'processing']);

            $result = $this->nagonu->sendOrder($order);

            if ($result['success']) {
                $order->update([
                    'delivery_status'     => 'processing',
                    'delivery_response'   => json_encode($result['data']),
                    'nagonu_reference_id' => $result['reference_id'] ?? null,
                    'delivered_at'        => null,
                ]);

                Log::info('Nagonu order submitted successfully', [
                    'order_id'     => $order->id,
                    'reference_id' => $result['reference_id'] ?? null,
                ]);

            } else {
                $order->update([
                    'delivery_status'   => 'failed',
                    'delivery_response' => json_encode($result),
                ]);

                Log::error('Nagonu delivery failed', [
                    'order_id' => $order->id,
                    'error'    => $result['error'] ?? 'Unknown',
                ]);
            }

        } catch (Exception $e) {
            $order->update([
                'delivery_status'   => 'failed',
                'delivery_response' => json_encode(['error' => $e->getMessage()]),
            ]);

            Log::error('deliverDataToCustomer exception', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }

    protected function handleChargeFailed(array $data): void
    {
        try {
            $reference = $data['reference'] ?? null;
            if (empty($reference)) return;

            $order = Order::where('order_number', $reference)->first();
            if (!$order) return;

            if ($order->payment_status === 'pending') {
                $order->update([
                    'payment_status'    => 'failed',
                    'payment_reference' => $reference,
                    'delivery_status'   => 'failed',
                ]);

                Log::info('Payment failed', ['order_id' => $order->id]);
            }

        } catch (Exception $e) {
            Log::error('handleChargeFailed error', ['error' => $e->getMessage()]);
        }
    }
}
