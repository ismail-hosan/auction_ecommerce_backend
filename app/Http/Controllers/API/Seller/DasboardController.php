<?php
namespace App\Http\Controllers\API\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductBid;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class DasboardController extends Controller
{
    /**
     * Get Dashboard Data For seller
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get All AUctions
        $auctionsAll = Product::where('user_id', auth()->user()->id)->count();

        // On Going Auctions
        $auctionsOnGoing = Product::where('user_id', auth()->user()->id)
            ->whereDate('auction_end_at', '>', now())
            ->where('status', 'active')
            ->where('type', 'auction')
            ->count();

        // Step 1: Get the seller's product IDs
        $productIds = Product::where('user_id', auth()->id())->pluck('id');

        // Step 2: Get order IDs that have at least one item of the seller's product
        $orderIds = OrderItem::whereIn('product_id', $productIds)->pluck('order_id');

        // Step 3: Sum the seller_amount from those orders
        $totalEarning = Order::whereIn('id', $orderIds)->where('status', 'completed')->sum('seller_amount');
        // Sold Items
        $soldItems = OrderItem::whereIn('product_id', $productIds)
            ->whereHas('order', function ($query) {
                $query->where('status', 'completed'); 
            })
            ->count();

        // top auction overview

        $startOfMonth = now()->startOfMonth();
        $today        = now();

        //Fetch daily bid counts from DB
        $bids = ProductBid::select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->whereBetween('created_at', [$startOfMonth, $today])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Fill missing days with 0
        $dailyData = [];
        $date      = $startOfMonth->copy();

        while ($date <= $today) {
            $dateStr             = $date->toDateString(); // 'YYYY-MM-DD'
            $dailyData[$dateStr] = $bids[$dateStr] ?? 0;
            $date->addDay();
        }

        // Top Bidder For my Auctions
        $topBidders = ProductBid::whereHas('product', function ($query) {
            $query->where('user_id', auth()->id()); // Your auctions
        })
            ->select('user_id', DB::raw('MAX(amount) as max_bid'))
            ->groupBy('user_id')
            ->orderByDesc('max_bid')
            ->with('user') // assuming ProductBid has `user()` relationship
            ->limit(5)
            ->get();


        // Earning Performance
        $startMonthOfThisYear = now()->startOfMonth();
        $thisMonth = now()->format('m');

        $earning = [
            'Jan' => 0,
            'Feb' => 0,
            'Mar' => 0,
            'Apr' => 0,
            'May' => 0,
            'Jun' => 0,
            'Jul' => 0,
            'Aug' => 0,
            'Sep' => 0,
            'Oct' => 0,
            'Nov' => 0,
            'Dec' => 0,
        ];

        // Recent Auctions
        $recentAuctions = Product::where('user_id', auth()->id())
            ->where('status', 'active')
            ->where('type', 'auction')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get([
                'id',
                'title',
                'slug',
                'images',
                'auction_end_at',
                'starting_price',
            ]);


        return [
            'auctionsAll'     => $auctionsAll,
            'auctionsOnGoing' => $auctionsOnGoing,
            'totalEarning'    => $totalEarning,
            'soldItems'       => $soldItems,
            'dailyData'       => $dailyData,
            'topBidder'       => $topBidders,
            'earning'         => $earning,
            'recentAuctions'  => $recentAuctions
        ];
    }
}
