<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Agent;
use App\Services\PaystackService;
use App\Services\NagonuService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class OrdersController extends Controller
{
    protected PaystackService $paystack;
    protected NagonuService $nagonu;

    public function __construct(PaystackService $paystack, NagonuService $nagonu)
    {
        $this->paystack = $paystack;
        $this->nagonu   = $nagonu;
    }

    public function store(Request $request, $referralCode = null)
    {
        try {
            $validated = $request->validate([
                'beneficiary_number' => [
                    'required',
                    'string',
                    'size:10',
                    'regex:/^0[0-9]{9}$/',
                ],
                'category_id' => 'required|exists:categories,id',
                'product_id'  => 'required|exists:products,id',
            ], [
                'beneficiary_number.required' => 'Please enter beneficiary phone number.',
                'beneficiary_number.size'     => 'Phone number must be exactly 10 digits.',
                'beneficiary_number.regex'    => 'Phone number must start with 0 and contain only digits.',
                'category_id.required'        => 'Please select a category.',
                'category_id.exists'          => 'Selected category is invalid.',
                'product_id.required'         => 'Please select a product package.',
                'product_id.exists'           => 'Selected product is invalid.',
            ]);

            $product = Product::findOrFail($validated['product_id']);

            if (isset($product->is_active) && !$product->is_active) {
                return redirect()->back()
                    ->with('error', 'Selected product is currently unavailable.')
                    ->withInput();
            }

            $agentId     = null;
            $agentProfit = 0;
            $finalPrice  = $product->price;

            if ($referralCode) {
                $agent = Agent::where('referral_code', $referralCode)
                    ->where('is_active', true)
                    ->first();

                if ($agent) {
                    $agentId = $agent->id;
                    $profit  = $agent->getProfitForProduct($product->id);

                    if ($profit > 0) {
                        $agentProfit = $profit;
                        $finalPrice  = $product->price + $profit;

                        Log::info('Agent referral detected', [
                            'agent_id'     => $agentId,
                            'product_id'   => $product->id,
                            'base_price'   => $product->price,
                            'agent_profit' => $agentProfit,
                            'final_price'  => $finalPrice,
                        ]);
                    }
                }
            }

            DB::beginTransaction();

            try {
                $reference = $this->generateOrderReference();

                $order = Order::create([
                    'order_number'       => $reference,
                    'beneficiary_number' => $validated['beneficiary_number'],
                    'category_id'        => $validated['category_id'],
                    'product_id'         => $product->id,
                    'agent_id'           => $agentId,
                    'price'              => $finalPrice,
                    'agent_profit'       => $agentProfit,
                    'payment_status'     => 'pending',
                ]);

                $metadata = [
                    'order_id'           => $order->id,
                    'beneficiary_number' => $order->beneficiary_number,
                    'customer_phone'     => $order->beneficiary_number,
                    'product_name'       => $product->name,
                    'category_id'        => $order->category_id,
                ];

                if ($agentId) {
                    $metadata['agent_id']      = $agentId;
                    $metadata['agent_profit']  = $agentProfit;
                    $metadata['referral_code'] = $referralCode;
                }

                $paymentData = $this->paystack->initializePayment(
                    $finalPrice,
                    $reference,
                    $metadata
                );

                if (!$paymentData['status']) {
                    DB::rollBack();

                    Log::error('Payment initialization failed', [
                        'order_id' => $order->id,
                        'error'    => $paymentData['message'] ?? 'Unknown error',
                    ]);

                    return redirect()->back()
                        ->with('error', $paymentData['message'] ?? 'Unable to initialize payment. Please try again.')
                        ->withInput();
                }

                DB::commit();

                Log::info('Order created and payment initialized', [
                    'order_id'      => $order->id,
                    'order_number'  => $reference,
                    'amount'        => $finalPrice,
                    'agent_id'      => $agentId,
                    'referral_code' => $referralCode,
                ]);

                return redirect()->away($paymentData['data']['authorization_url']);

            } catch (Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();

        } catch (Exception $e) {
            Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Unable to process your order. Please try again or contact support.')
                ->withInput();
        }
    }

   public function handlePaymentCallback(Request $request)
{
    $reference = $request->query('reference');

    if (empty($reference)) {
        return redirect()->route('home')
            ->with('error', 'Invalid payment reference.');
    }

    try {
        $paymentDetails = $this->paystack->verifyPayment($reference);

        if (!$paymentDetails['status']) {
            return redirect()->route('home')
                ->with('error', 'Unable to verify payment. Please contact support.');
        }

        $data  = $paymentDetails['data'];
        $order = Order::with(['agent', 'product'])->where('order_number', $reference)->first();

        if (!$order) {
            Log::error('Order not found for callback', ['reference' => $reference]);
            return redirect()->route('home')
                ->with('error', 'Order not found. Please contact support with reference: ' . $reference);
        }

        $redirectAfter = function (string $type, string $message) use ($order) {
            $route = ($order->agent_id && $order->agent)
                ? redirect()->route('agent.referral', $order->agent->referral_code)
                : redirect()->route('home');

            return $route->with($type, $message);
        };

        if ($data['status'] === 'success') {

            // Already fully processed — just redirect
            if ($order->payment_status === 'success') {
                return $redirectAfter(
                    'info',
                    'Payment already confirmed! Your order is being processed.'
                );
            }

            // ✅ Capture all Paystack details — same as webhook does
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

            Log::info('Payment confirmed via callback', [
                'order_id'     => $order->id,
                'order_number' => $order->order_number,
                'amount'       => $order->price,
                'channel'      => $data['channel'] ?? null,
                'fees'         => $data['fees'] ?? null,
                'receipt'      => $data['receipt_number'] ?? null,
                'agent_id'     => $order->agent_id,
                'agent_profit' => $order->agent_profit,
            ]);

            $this->deliverOrder($order);

            return $redirectAfter(
                'success',
                'Payment successful! Your data will be delivered to '
                    . $order->beneficiary_number
                    . ' shortly. Order #' . $order->order_number . ' is being processed.'
            );
        }

        if ($order->payment_status === 'pending') {
            $order->update(['payment_status' => 'failed']);
        }

        return $redirectAfter(
            'error',
            'Payment was not successful. Please try again or contact support if you were debited.'
        );

    } catch (Exception $e) {
        Log::error('Payment callback error', [
            'error'     => $e->getMessage(),
            'reference' => $reference,
        ]);

        return redirect()->route('home')
            ->with('error', 'Error processing payment. Please contact support with reference: ' . $reference);
    }
}

    /**
     * Shared delivery method — called by both callback and webhook
     * Idempotent: checks delivery_status before sending to Nagonu
     */
    protected function deliverOrder(Order $order): void
    {
        // Don't re-send if already processing or delivered
        if (in_array($order->delivery_status, ['processing', 'delivered'])) {
            Log::info('Delivery already triggered, skipping', [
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
    }

    protected function generateOrderReference(): string
    {
        do {
            $reference = 'ORD-' . strtoupper(Str::random(10));
        } while (Order::where('order_number', $reference)->exists());

        return $reference;
    }
}
