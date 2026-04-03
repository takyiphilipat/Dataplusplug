<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class PaystackService
{
    protected ?string $secretKey = null;
    protected ?string $publicKey = null;
    protected string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key') ?? '';
        $this->publicKey = config('services.paystack.public_key') ?? '';

        if (empty($this->secretKey) || empty($this->publicKey)) {
            throw new Exception('Paystack keys not configured. Please check your .env file.');
        }
    }

    public function initializePayment(float $amount, string $reference, array $metadata = []): array
    {
        try {
            $email = $metadata['customer_phone'] . '@customer.vjaydataplus.com';

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type'  => 'application/json',
                'Cache-Control' => 'no-cache',
            ])->timeout(30)->post($this->baseUrl . '/transaction/initialize', [
                'amount'       => $this->convertToKobo($amount),
                'email'        => $email,
                'reference'    => $reference,
                'currency'     => 'GHS',
                'metadata'     => $metadata,
                'callback_url' => route('payment.callback'),
                'channels'     => ['card', 'mobile_money'],
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['status']) && $responseData['status']) {
                Log::info('Paystack payment initialized', [
                    'reference' => $reference,
                    'amount'    => $amount,
                ]);

                return [
                    'status'  => true,
                    'data'    => $responseData['data'],
                    'message' => 'Payment initialized successfully',
                ];
            }

            Log::error('Paystack initialization failed', [
                'response'  => $responseData,
                'reference' => $reference,
            ]);

            return [
                'status'  => false,
                'message' => $responseData['message'] ?? 'Unable to initialize payment',
            ];

        } catch (Exception $e) {
            Log::error('Paystack initialization exception', [
                'error'     => $e->getMessage(),
                'reference' => $reference,
            ]);

            return [
                'status'  => false,
                'message' => 'Payment service unavailable. Please try again later.',
            ];
        }
    }

    public function verifyPayment(string $reference): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Cache-Control' => 'no-cache',
            ])->timeout(30)->get($this->baseUrl . '/transaction/verify/' . $reference);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['status']) && $responseData['status']) {
                return [
                    'status' => true,
                    'data'   => $responseData['data'],
                ];
            }

            return [
                'status'  => false,
                'message' => $responseData['message'] ?? 'Payment verification failed',
            ];

        } catch (Exception $e) {
            Log::error('Paystack verification exception', [
                'error'     => $e->getMessage(),
                'reference' => $reference,
            ]);

            return [
                'status'  => false,
                'message' => 'Unable to verify payment',
            ];
        }
    }

    public function verifyWebhookSignature(string $payload, string $signature): bool
    {
        $computedSignature = hash_hmac('sha512', $payload, $this->secretKey);
        return hash_equals($signature, $computedSignature);
    }

    protected function convertToKobo(float $amount): int
    {
        return (int) ($amount * 100);
    }

    public function convertFromKobo(int $kobo): float
    {
        return $kobo / 100;
    }

    public function getPublicKey(): string
    {
        return $this->publicKey ?? '';
    }
}
