<?php

use App\Http\Controllers\API\Seller\ProductController;
use Illuminate\Support\Facades\Route;

Route::controller(ProductController::class)->prefix('product/')->name('product.')->group(function () {
    Route::get('/', 'index');
    Route::post('/', 'store');
    Route::post('/{id}', 'update');
});


