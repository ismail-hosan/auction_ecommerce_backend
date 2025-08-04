<?php

use App\Http\Controllers\API\Seller\StripeAccountController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     $product = Product::where('status', 'active')->with('bids')->first();
//     return view('home', compact('product'));
// });

Route::get("/", function () {
    return redirect()->route("dashboard");
});
// stripe.refresh
// stripe.success
Route::controller(StripeAccountController::class)->prefix('stripe/')->name('stripe.')->group(function () {
    Route::get('/refresh/{userId}', 'refresh')->name('refresh');
    Route::get('/success/{userId}', 'successConnect')->name('success');
    Route::get('create/connected/account', 'createConnectedAccount')->name('create.connected.account');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';
