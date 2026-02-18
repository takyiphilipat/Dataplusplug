<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Agent;
use App\Services\PaystackService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class OrdersController extends Controller
{
    protected PaystackService $paystack;

    public function __construct(PaystackService $paystack)
    {
        $this->paystack = $paystack;
    }

    /**
     * Store a new order and redirect to payment
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        try {
            // Validate incoming request
            $validated = $request->validate([
                'beneficiary_number' => [
                    'required',
                    'string',
                    'size:10',
                    'regex:/^0[0-9]{9}$/',
                ],
                'category_id' => 'required|exists:categories,id',
                'product_id' => 'required|exists:products,id',
                'referral_code' => 'nullable|string|exists:agents,referral_code',
            ], [
                'beneficiary_number.required' => 'Please enter beneficiary phone number.',
                'beneficiary_number.size' => 'Phone number must be exactly 10 digits.',
                'beneficiary_number.regex' => 'Phone number must start with 0 and contain only digits.',
                'category_id.required' => 'Please select a category.',
                'category_id.exists' => 'Selected category is invalid.',
                'product_id.required' => 'Please select a product package.',
                'product_id.exists' => 'Selected product is invalid.',
            ]);

            // Get product details
            $product = Product::findOrFail($validated['product_id']);

            // Check if product is available
            if (isset($product->is_active) && !$product->is_active) {
                return redirect()->back()
                    ->with('error', 'Selected product is currently unavailable.')
                    ->withInput();
            }

            // Initialize agent variables
            $agentId = null;
            $agentProfit = 0;
            $finalPrice = $product->price;

            // Check for referral code (from form or session)
            $referralCode = $validated['referral_code'] ?? session('referral_code');

            if ($referralCode) {
                $agent = Agent::where('referral_code', $referralCode)
                    ->where('is_active', true)
                    ->first();

                if ($agent) {
                    $agentId = $agent->id;
                    
                    // Get agent's profit for this product
                    $profit = $agent->getProfitForProduct($product->id);
                    
                    if ($profit > 0) {
                        $agentProfit = $profit;
                        $finalPrice = $product->price + $profit; // Customer pays more
                        
                        Log::info('Agent referral detected', [
                            'agent_id' => $agentId,
                            'product_id' => $product->id,
                            'base_price' => $product->price,
                            'agent_profit' => $agentProfit,
                            'final_price' => $finalPrice,
                        ]);
                    }
                }
            }

            DB::beginTransaction();

            try {
                // Generate unique order reference
                $reference = $this->generateOrderReference();

                // Create order with agent info
                $order = Order::create([
                    'order_number' => $reference,
                    'beneficiary_number' => $validated['beneficiary_number'],
                    'category_id' => $validated['category_id'],
                    'product_id' => $product->id,
                    'agent_id' => $agentId,
                    'price' => $finalPrice, // Final price (includes agent profit if applicable)
                    'agent_profit' => $agentProfit,
                    'payment_status' => 'pending',
                ]);

                // Prepare metadata for Paystack
                $metadata = [
                    'order_id' => $order->id,
                    'beneficiary_number' => $order->beneficiary_number,
                    'customer_phone' => $order->beneficiary_number,
                    'product_name' => $product->name,
                    'category_id' => $order->category_id,
                ];

                // Add agent info to metadata if present
                if ($agentId) {
                    $metadata['agent_id'] = $agentId;
                    $metadata['agent_profit'] = $agentProfit;
                }

                // Initialize Paystack payment with final price
                $paymentData = $this->paystack->initializePayment(
                    $finalPrice, // Use final price (with agent profit)
                    $reference,
                    $metadata
                );

                if (!$paymentData['status']) {
                    // Payment initialization failed
                    DB::rollBack();

                    Log::error('Payment initialization failed', [
                        'order_id' => $order->id,
                        'error' => $paymentData['message'] ?? 'Unknown error',
                    ]);

                    return redirect()->back()
                        ->with('error', $paymentData['message'] ?? 'Unable to initialize payment. Please try again.')
                        ->withInput();
                }

                DB::commit();

                // Clear referral code from session after successful order creation
                session()->forget('referral_code');

                // Log successful initialization
                Log::info('Order created and payment initialized', [
                    'order_id' => $order->id,
                    'order_number' => $reference,
                    'amount' => $finalPrice,
                    'agent_id' => $agentId,
                    'agent_profit' => $agentProfit,
                ]);

                // Redirect to Paystack payment page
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

    /**
     * Handle Paystack payment callback
     * This is a backup to webhooks for when user returns to site
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handlePaymentCallback(Request $request)
    {
        $reference = $request->query('reference');

        if (empty($reference)) {
            return redirect()->route('home')
                ->with('error', 'Invalid payment reference.');
        }

        try {
            // Verify payment with Paystack
            $paymentDetails = $this->paystack->verifyPayment($reference);

            if (!$paymentDetails['status']) {
                return redirect()->route('home')
                    ->with('error', 'Unable to verify payment. Please contact support.');
            }

            $data = $paymentDetails['data'];

            // Find order
            $order = Order::where('order_number', $reference)->first();

            if (!$order) {
                Log::error('Order not found for callback', ['reference' => $reference]);
                return redirect()->route('home')
                    ->with('error', 'Order not found. Please contact support with reference: ' . $reference);
            }

            // Check payment status
            if ($data['status'] === 'success') {

                // Check if already processed
                if ($order->payment_status === 'success') {
                    return redirect()->route('home')
                        ->with('info', 'Payment already confirmed! Your order is being processed.');
                }

                // Update order
                $order->update([
                    'payment_status' => 'success',
                    'payment_reference' => $reference,
                ]);

                // Log successful payment with agent info
                Log::info('Payment confirmed via callback', [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'amount' => $order->price,
                    'agent_id' => $order->agent_id,
                    'agent_profit' => $order->agent_profit,
                ]);

                return redirect()->route('home')
                    ->with('success', 'Payment successful! Your data will be delivered to ' . $order->beneficiary_number . ' shortly. Order #' . $order->order_number . ' is being processed.');
            }

            // Payment failed
            if ($order->payment_status === 'pending') {
                $order->update(['payment_status' => 'failed']);
            }

            return redirect()->route('home')
                ->with('error', 'Payment was not successful. Please try again or contact support if you were debited.');

        } catch (Exception $e) {
            Log::error('Payment callback error', [
                'error' => $e->getMessage(),
                'reference' => $reference,
            ]);

            return redirect()->route('home')
                ->with('error', 'Error processing payment. Please contact support with reference: ' . $reference);
        }
    }

    /**
     * Generate unique order reference
     *
     * @return string
     */
    protected function generateOrderReference(): string
    {
        do {
            $reference = 'ORD-' . strtoupper(Str::random(10));
        } while (Order::where('order_number', $reference)->exists());

        return $reference;
    }
}