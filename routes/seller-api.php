<?php

use App\Http\Controllers\API\Seller\DasboardController;
use App\Http\Controllers\API\Seller\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(ProductController::class)->prefix('product/')->name('product.')->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::post('/{id}', 'update');
    Route::get('/all/propertys', 'propertys');
    Route::get('/propertys/{title}', 'titlePropertys');
    Route::get('/delete/{id}', 'destroy');
});


// Route::controller(AuctionController::class)->group(function () {
//     // Route::get('/', 'index');
//     // Route::post('/', 'store');
//     // Route::post('/{id}', 'update');

//     // Bid A Prodct
//     Route::post('auction/bid/{product}', 'placeBid');
// });



/**
 * Dashboard Apis
 */
Route::controller(DasboardController::class)->prefix('dashboard/')->name('dashboard.')->group(function () {
    Route::get('/index', 'index');
});