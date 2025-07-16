<?php

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Artisan::command('auction:close', function () {
    
    $auctions = Product::where('type', 'auction')->where('auction_end_at', '<', now())->where('status', 'active')->get();
    Log::info("Auctions to close: " . $auctions);

    
    
    
})->purpose('Close Auction')->hourly();


