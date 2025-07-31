<?php

namespace App\Http\Controllers\Web\backend;

use App\Models\User;
use App\Models\Country;
use App\Models\Product;
use App\Models\BookMark;
use App\Models\Category;
use App\Models\ProductBid;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;

class DashboardController extends Controller
{

    public function index()
    {
        // Basic counts
        $stats = [
            'totalUsers' => User::count(),
            'totalProducts' => Product::count(),
            'activeAuctions' => Product::where('type', 'auction')
                ->where('status', 'active')
                ->where('auction_end_at', '>', now())
                ->count(),
            'totalBids' => ProductBid::count(),
            'regularProducts' => Product::where('type', 'regular')->count(),
            'auctionProducts' => Product::where('type', 'auction')->count(),
            'categoryCount' => Category::count(),
            'subCategoryCount' => SubCategory::count(),
            'totalBookmarks' => BookMark::count(),
            'adminCount' => User::where('is_admin', true)->count(),
            'regularUserCount' => User::where('is_admin', false)->count(),
            'totalRevenue' => Product::where('status', 'sold')->sum('price') ?? 0,
        ];

        // Chart data - Bids last 30 days
        $bidsData = [];
        $dates = [];
        $now = Carbon::now();

        for ($i = 30; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $dates[] = $date->format('M d');
            $bidsData[] = ProductBid::whereDate('created_at', $date)->count();
        }


        // Chat data - order last 30 days
        $orderData = [];
        $orderDates = [];
        $now = Carbon::now();

        for ($i = 30; $i >= 0; $i--) {
            $date = $now->copy()->subDays($i);
            $orderDates[] = $date->format('M d'); // e.g., 'Jul 25'
            $orderData[] = Order::whereDate('created_at', $date)->count();
        }

        // Auction status distribution
        $auctionStatus = [
            'Active' => Product::where('type', 'auction')
                ->where('status', 'active')
                ->where('auction_end_at', '>', now())
                ->count(),
            'Ended' => Product::where('type', 'auction')
                ->where('status', 'active')
                ->where('auction_end_at', '<=', now())
                ->count(),
            'Sold' => Product::where('type', 'auction')
                ->where('status', 'sold')
                ->count(),
            'Expired' => Product::where('type', 'auction')
                ->where('status', 'expired')
                ->count(),
        ];

        // payment status distributiona
        $paymentStatus = [
            'Pending' => Payment::where('status', 'pending')->count(),
            'Completed' => Payment::where('status', 'completed')->count(),
            'Failed' => Payment::where('status', 'failed')->count(),
            'Total' => Payment::count(),
        ];

        // Recent data
        $recentData = [
            'products' => Product::with(['user', 'category', 'bids'])
                ->latest()
                ->take(5)
                ->get(),
            'bids' => ProductBid::with(['user', 'product'])
                ->latest()
                ->take(5)
                ->get(),
            'users' => User::latest()
                ->take(5)
                ->get(),
        ];

        // Top performing auctions
        $topAuctions = Product::with(['bids', 'category'])
            ->where('type', 'auction')
            ->withCount('bids')
            ->orderBy('bids_count', 'desc')
            ->take(5)
            ->get();

        return view('backend.dashboard', compact(
            'stats',
            'bidsData',
            'dates',
            'auctionStatus',
            'recentData',
            'topAuctions',
            'paymentStatus',
            'orderData'
        ));
    }
}
