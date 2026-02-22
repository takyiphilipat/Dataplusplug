<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\AgentReferralController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;

use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'index'])->name('home');



Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');


//search routes
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/results', [SearchController::class, 'results'])->name('search.results');


Route::post('/orders', [OrdersController::class, 'store'])->name('orders.store');

// Payment callback (when user returns from Paystack)
Route::get('/payment/callback', [OrdersController::class, 'handlePaymentCallback'])->name('payment.callback');

// Paystack webhook (for payment notifications)
// This route is excluded from CSRF verification
Route::post('/webhook/paystack', [PaystackWebhookController::class, 'handle'])->name('webhook.paystack');


///TO BE CLEARED AFTER TESTING
Route::get('/run-migrations', function () {
    Artisan::call('migrate', ['--force' => true]);
    return 'Migrations executed!';
});


Route::get('/clear-cache-987654', function () {

    Artisan::call('optimize:clear');

    return 'Cache cleared successfully!';
});






//test route for dashboard

Route::get('/test-balance', function () {
    try {
        $apiKey = env('X_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'error' => 'API key not configured',
                'hint' => 'Check your .env file for X_API_KEY'
            ], 500);
        }

        $response = Http::timeout(30)
            ->withHeaders([
                'X-API-KEY' => $apiKey,
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'Accept' => 'application/json',
            ])
            ->get('https://www.databosshub.org/api/v1/balance');

        // Handle different status codes based on the API docs
        return match ($response->status()) {
            200 => response()->json([
                'success' => true,
                'data' => $response->json()
            ]),

            401 => response()->json([
                'error' => 'Unauthorized',
                'message' => 'Invalid or missing API key',
                'hint' => 'Check your X_API_KEY in .env'
            ], 401),

            403 => response()->json([
                'error' => 'Forbidden',
                'message' => 'Account inactive or insufficient permissions',
                'response' => $response->body()
            ], 403),

            429 => response()->json([
                'error' => 'Too Many Requests',
                'message' => 'Rate limit exceeded',
                'hint' => 'Wait a few minutes and try again'
            ], 429),

            500 => response()->json([
                'error' => 'Server Error',
                'message' => 'API server error',
                'response' => $response->body()
            ], 500),

            default => response()->json([
                'status_code' => $response->status(),
                'body' => $response->body(),
                'json' => $response->json()
            ], $response->status())
        };

    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        return response()->json([
            'error' => 'Connection timeout',
            'message' => $e->getMessage(),
            'hint' => 'The API took too long to respond'
        ], 504);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Request failed',
            'message' => $e->getMessage(),
            'trace' => config('app.debug') ? $e->getTraceAsString() : null
        ], 500);
    }
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



// 3. Agent-scoped routes (BEFORE the wildcard)
Route::prefix('/{referralCode}')->where(['referralCode' => '[A-Za-z0-9_]+'])->group(function () {
    Route::get('/contact', function ($referralCode) {
        return view('pages.contact');
    })->name('agent.contact');

    Route::get('/search', [SearchController::class, 'index'])->name('agent.search');
    Route::get('/search/results', [SearchController::class, 'results'])->name('agent.search.results');
});

// 4. Wildcard ALWAYS last — it will swallow everything above it if placed earlier
Route::get('/{referralCode}', [AgentReferralController::class, 'show'])
    ->where('referralCode', '[A-Za-z0-9_]+')
    ->name('agent.referral');
