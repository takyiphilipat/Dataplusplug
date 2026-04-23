<?php

namespace App\Http\Controllers;

use App\Models\Afa;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AfaController extends Controller
{
    // ─────────────────────────────────────────────────────────────
    // STEP 1 — Validate, create pending record, redirect to Paystack
    // ─────────────────────────────────────────────────────────────
    public function store(Request $request, ?string $referralCode = null)
    {
        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:100'],
            'phone_number'      => ['required', 'regex:/^0[0-9]{9}$/'],
            'date_of_birth'     => ['nullable', 'date', 'before:today'],
            'location'          => ['nullable', 'string', 'max:100'],
            'ghana_card_number' => ['nullable', 'regex:/^GHA-[A-Z0-9]{9}-[0-9]$/i'],
        ]);

        // Always get base price first
        $basePrice   = (float) Setting::get('afa_price', 13.00);
        $amount      = $basePrice;
        $agentProfit = 0;

        // If coming via agent link, use agent's custom price
        if ($referralCode) {
            $agent = \App\Models\Agent::where('referral_code', $referralCode)
                ->where('is_active', true)
                ->first();

            if ($agent) {
                $amount      = $agent->getAfaPrice();
                $agentProfit = max(0, $amount - $basePrice);
            }
        }

        $reference = 'AFA-' . strtoupper(Str::random(12));

        $afa = Afa::create([
            'name'                => $validated['name'],
            'phone_number'        => $validated['phone_number'],
            'date_of_birth'       => $validated['date_of_birth'] ?? null,
            'location'            => $validated['location'] ?? null,
            'ghana_card_number'   => isset($validated['ghana_card_number'])
                                        ? strtoupper($validated['ghana_card_number'])
                                        : null,
            'amount'              => $amount,
            'base_price'          => $basePrice,
            'agent_profit'        => $agentProfit,
            'paystack_reference'  => $reference,
            'payment_status'      => 'pending',
            'registration_status' => 'pending',
            'referral_code'       => $referralCode,
        ]);

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email'        => config('services.paystack.merchant_email'),
                'amount'       => (int)($amount * 100),
                'reference'    => $reference,
                'currency'     => 'GHS',
                'callback_url' => route('afa.callback'),
                'metadata'     => [
                    'afa_id'        => $afa->id,
                    'name'          => $afa->name,
                    'phone_number'  => $afa->phone_number,
                    'custom_fields' => [
                        ['display_name' => 'Service', 'variable_name' => 'service', 'value' => 'AFA Registration'],
                        ['display_name' => 'Phone',   'variable_name' => 'phone',   'value' => $afa->phone_number],
                    ],
                ],
            ]);

        if (! $response->successful() || ! $response->json('status')) {
            Log::error('Paystack AFA init failed', ['afa_id' => $afa->id, 'body' => $response->body()]);
            $afa->update(['payment_status' => 'failed']);
            return back()->withInput()->with('error', 'Payment initialisation failed. Please try again.');
        }

        return redirect($response->json('data.authorization_url'));
    }

    // ─────────────────────────────────────────────────────────────
    // STEP 2 — Paystack redirects here after payment attempt
    // ─────────────────────────────────────────────────────────────
    public function callback(Request $request)
    {
        $reference = $request->query('reference') ?? $request->query('trxref');

        if (! $reference) {
            return redirect()->route('home')
                ->with('error', 'Invalid payment callback. Please contact support.');
        }

        $response = Http::withToken(config('services.paystack.secret_key'))
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (! $response->successful()) {
            Log::error('Paystack AFA verify failed', ['reference' => $reference]);
            return redirect()->route('home')
                ->with('error', 'Could not verify your payment. Please contact support.');
        }

        $data   = $response->json('data');
        $status = $data['status'] ?? 'failed';

        $afa = Afa::where('paystack_reference', $reference)->first();

        if (! $afa) {
            return redirect()->route('home')
                ->with('error', 'Registration record not found. Please contact support.');
        }

        // Helper — smart redirect based on referral code
        $redirectTo = fn(string $flash, string $msg) =>
            ($afa->referral_code
                ? redirect()->route('agent.referral', $afa->referral_code)
                : redirect()->route('home')
            )->with($flash, $msg);

        // Guard — don't re-process an already paid record
        if ($afa->payment_status === 'paid') {
            return $redirectTo('info', 'This registration has already been paid for.');
        }

        if ($status === 'success') {
            $afa->update(['payment_status' => 'paid']);

            return $redirectTo(
                'success',
                "AFA Registration successful for {$afa->name}! Your registration will be completed within 24 hours."
            );
        }

        $afa->update(['payment_status' => 'failed']);

        return $redirectTo('error', 'Payment was not successful. Please try again.');
    }
}
