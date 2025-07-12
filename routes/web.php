<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $product = Product::where('status', 'active')->where('type', 'auction')->with('bids')->first();
    return view('home', compact('product'));
});

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';
