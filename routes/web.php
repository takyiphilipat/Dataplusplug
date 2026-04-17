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
use App\Http\Controllers\AfaController;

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




Route::get('/session-test', function () {
    session()->put('test_key', 'hello');
    session()->save();
    return redirect('/session-check');
});

Route::get('/session-check', function () {
    return response()->json([
        'test_key'    => session('test_key'),
        'session_id'  => session()->getId(),
        'driver'      => config('session.driver'),
        'all'         => session()->all(),
    ]);
});



//cons jobs
Route::get('/run-scheduler-987654', function () {
    Artisan::call('nagonu:sync-orders');
    $output1 = Artisan::output();

    Artisan::call('orders:sync-pending-payments');
    $output2 = Artisan::output();

    return $output1 . $output2 ?: 'Sync complete.';
});


Route::get('/csrf-refresh', function () {
    return response()->json(['token' => csrf_token()]);
});

// Category image upload — bypasses Livewire temp storage
Route::post('/admin/upload-category-image', function (\Illuminate\Http\Request $request) {
    // Must be logged in and admin
    if (!auth()->check() || !auth()->user()->is_admin) {
        abort(403);
    }

    $request->validate([
        'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:10240'],
    ]);

    $file     = $request->file('image');
    $filename = now()->timestamp . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
    $dest     = public_path('assets/images/categories');

    if (!file_exists($dest)) {
        mkdir($dest, 0755, true);
    }

    $file->move($dest, $filename);

    return response()->json([
        'success'  => true,
        'filename' => $filename,
        'url'      => asset('assets/images/categories/' . $filename),
    ]);
})->middleware(['web', 'auth']);


///afa routes



// Standard AFA registration
Route::post('/afa/register',           [AfaController::class, 'store'])->name('afa.store');
Route::get('/afa/callback',            [AfaController::class, 'callback'])->name('afa.callback');

// Agent-referred AFA registration
Route::post('/afa/register/{referralCode}', [AfaController::class, 'store'])->name('agent.afa.store');





Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
     Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::prefix('/{referralCode}')
    ->where(['referralCode' => '[A-Za-z0-9_]+'])
    ->group(function () {

        Route::get('/', [AgentReferralController::class, 'show'])->name('agent.referral');

        Route::get('/contact', function ($referralCode) {
            $categories = Category::orderBy('name')->get();
            return view('pages.contact', compact('categories', 'referralCode'));
        })->name('agent.contact');

        Route::get('/search', [SearchController::class, 'index'])->name('agent.search');
        Route::get('/search/results', [SearchController::class, 'results'])->name('agent.search.results');

        // ✅ Orders now scoped under referral prefix
        Route::post('/orders', [OrdersController::class, 'store'])->name('agent.orders.store');
    });
