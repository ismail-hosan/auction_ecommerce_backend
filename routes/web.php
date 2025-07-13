<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $product = Product::where('status', 'active')->where('id','==', 2)->with('bids')->first();
    return $product;
    return view('home', compact('product'));
});

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';
