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
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /**
     * Display Admin Panel
     * 
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $data = [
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
            'recentProducts' => Product::with(['user', 'category', 'bids'])
                ->latest()
                ->take(5)
                ->get(),
            'recentBids' => ProductBid::with(['user', 'product'])
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('backend.dashboard', $data);
    }

}
