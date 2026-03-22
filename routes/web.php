<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\AgentReferralController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ComplaintController;
use App\Models\Category;

use App\Http\Controllers\SearchController;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::get('/contact', function () {
    $categories = Category::orderBy('name')->get();
    return view('pages.contact', compact('categories'));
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



//complaints
Route::get('/complaints/products/{category}', [ComplaintController::class, 'productsByCategory'])
    ->name('complaints.products');

// Store complaint
Route::post('/complaints', [ComplaintController::class, 'store'])
    ->name('complaints.store');



///TO BE CLEARED AFTER TESTING
Route::get('/run-migrations', function () {
    Artisan::call('migrate', ['--force' => true]);
    return 'Migrations executed!';
});


Route::get('/clear-cache-987654', function () {

    Artisan::call('optimize:clear');

    return 'Cache cleared successfully!';
});

Route::get('/seed-nagonu-987654', function () {
    Artisan::call('db:seed', [
        '--class' => 'Database\\Seeders\\NagonuPackagesSeeder',
        '--force' => true
    ]);

    return 'Nagonu packages seeded successfully!';
});


Route::get('/seed-nagonu-normali', function () {
    Artisan::call('db:seed', [
        '--class' => 'Database\\Seeders\\NagonuNormalSeeder',
        '--force' => true, // allow running in production
    ]);

    return 'Nagonu Normal packages seeded successfully!';
});

//test route for dashboard


Route::get('/test-balance', function () {
    $response = Http::withHeaders([
        'X-API-KEY' => env('DATABOSS_API_KEY'),
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
        'User-Agent' => 'DataBossHub-API-Client/1.0',
    ])->timeout(30)->get(env('DATABOSS_API_URL') . '/balance');

    dd($response->status(), $response->json(), $response->body());
});


Route::get('/test-order', function () {
    $response = Http::withHeaders([
        'X-API-KEY' => env('DATABOSS_API_KEY'),
        'Accept' => 'application/json',
        'Content-Type' => 'application/json',
        'User-Agent' => 'DataBossHub-API-Client/1.0',
    ])->timeout(30)->post(env('DATABOSS_API_URL') . '/order', [
        "network" => "MTN",
        "data_plan" => "1GB",
        "beneficiary" => "0536561287"
    ]);

    dd($response->status(), $response->json(), $response->body());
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
        $categories = Category::orderBy('name')->get();
        return view('pages.contact', compact('categories'));
    })->name('agent.contact');

    Route::get('/search', [SearchController::class, 'index'])->name('agent.search');
    Route::get('/search/results', [SearchController::class, 'results'])->name('agent.search.results');
});

// 4. Wildcard ALWAYS last — it will swallow everything above it if placed earlier
Route::get('/{referralCode}', [AgentReferralController::class, 'show'])
    ->where('referralCode', '[A-Za-z0-9_]+')
    ->name('agent.referral');
