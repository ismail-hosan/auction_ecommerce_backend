<?php

use App\Models\Product;
use App\Models\ProductBid;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Artisan::command('auction:close', function () {
    try {
        // $startOfDay = Carbon::today(); // Ajker suru
        $endOfDay = Carbon::now();     // Ei moment porjonto

        // Shudhu ajker expired auctions
        $expiredAuctions = Product::where('type', 'auction')
            ->where('auction_end_at', '<=', Carbon::now())
            ->where('status', 'active')
            ->get();
        log::info("Today's expired auctions: " . $expiredAuctions->count());

        foreach ($expiredAuctions as $product) {
            $topBid = ProductBid::where('product_id', $product->id)
                ->orderByDesc('amount')
                ->first();

            if ($topBid) {
                DB::transaction(function () use ($topBid, $product) {
                    ProductBid::where('product_id', $product->id)
                        ->update(['is_winner' => 0]);

                    $topBid->is_winner = 1;
                    $topBid->save();

                    // $product->status = 'inactive';
                    // $product->save();
                });

                Log::info("Auction closed for product ID {$product->id}, winner user ID {$topBid->user_id}, amount {$topBid->amount}");
            } else {
                $product->status = 'inactive';
                $product->save();

                Log::info("Auction closed for product ID {$product->id}, no bids found.");
            }
        }

        $this->info("Today's expired auctions processed successfully.");
    } catch (\Throwable $e) {
        Log::error("Error closing today's auctions: " . $e->getMessage());
        $this->error("Something went wrong: " . $e->getMessage());
    }
})->purpose('Close Auction')->everyMinute();
