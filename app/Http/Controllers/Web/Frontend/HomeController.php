<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DynamicPage;
use App\Models\FAQ;
use App\Models\Product;
use App\Models\ProductBid;
use App\Models\SystemSetting;
use App\Traits\apiresponse;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

use function React\Promise\all;

class HomeController extends Controller
{
    use apiresponse;

    /**
     * System Settings
     * @return \Illuminate\Http\Response
     */
    public function getSettings()
    {
        $systemSetting = SystemSetting::first();
        return $this->success($systemSetting, "Settings fetched successfully", 200);
    }

    public function filterProducts(Request $request)
    {
        $query = Product::query()->where('status', 'active');

        if ($request->filled('values') && is_array($request->values)) {
            $values = $request->input('values');

            // Step 1: Get product_ids from product_properties table
            $productIds = DB::table('product_properties')
                ->whereIn('value', $values)
                ->pluck('product_id')
                ->unique()
                ->toArray();

            // Step 2: Filter main products table
            $query->whereIn('id', $productIds);
        }

        // Step 3: Load properties and paginate
        $products = $query->with('properties')->latest()->paginate(24);

        return response()->json([
            'products' => $products
        ]);
    }

    public function fags()
    {
        $faqs = FAQ::where('status', 'active')->get();
        return $this->success($faqs, 'Faqs Retrieved Successfully');
    }
    /**
     * Dynamic Pages
     * @return \Illuminate\Http\Response
     */
    public function dynamicPages()
    {
        $pages = DynamicPage::get([
            'id',
            'page_title',
            'page_slug',
        ]);
        if (empty($pages)) {
            return $this->error(null, "Pages not found", 404);
        } else {
            return $this->success($pages, "Pages fetched successfully", 200);
        }
    }
    /**
     * Dynamic Pages
     * @return \Illuminate\Http\Response
     */
    public function dynamicPage($slug)
    {
        $page = DynamicPage::where('page_slug', $slug)->first();
        if (empty($page)) {
            return $this->error(null, "Page not found", 404);
        }
        return $this->success($page, "Page fetched successfully", 200);
    }

    /**
     * Get trending Categories
     * @return \Illuminate\Http\Response
     */
    public function trendingCategories()
    {
        $trendingCategories = Category::where('trending', '1')->where('status', 'active')->get([
            'id',
            'title',
            'slug',
            'image',
        ]);
        return $this->success($trendingCategories, 'Trending Categories', 200);
    }
    /**
     * Get trending Categories
     * @return \Illuminate\Http\Response
     */
    public function popularCategories()
    {
        $popularCategories = Category::where('popular', '1')->where('status', 'active')->get([
            'id',
            'title',
            'slug',
            'image',
        ]);
        return $this->success($popularCategories, 'Popular Categories', 200);
    }



    public function popularAuctions()
    {
        $popularAuctions = Product::where('status', 'active')
            ->where('auction_end_at', '>', now())
            ->where('type', 'auction')
            ->whereHas('bids', function ($query) {
                $query->orderByDesc('amount');
            })
            ->take(4)
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);
        return $this->success($popularAuctions, 'Popular Auctions', 200);
    }

    public function popularCategoriesProducts()
    {
        $popularCategories = Category::where('popular', '1')
            ->where('status', 'active')
            ->get(['id', 'title', 'slug', 'image']);

        $popularCategories->each(function ($category) {
            $category->products = Product::where('status', 'active')
                ->where('category_id', $category->id)
                ->with('bids')
                ->select([
                    'id',
                    'title',
                    'images',
                    'price',
                    'type',
                    'bid',
                    'country',
                    'city',
                ])
                ->limit(5)
                ->get()
                ->map(function ($product) {
                    $product->highest_bid = $product->highest_bid;
                    $product->first_image = $product->first_image;
                    return $product;
                });
        });

        return $this->success($popularCategories, 'Products for Popular Categories', 200);
    }

    public function auctions(Request $request)
    {
        $user = null;
        if ($token = $request->bearerToken()) {
            $user = JWTAuth::setToken($token)->authenticate();
        }

        // Get bookmarked product IDs if authenticated
        $bookmarkedIds = $user ? $user->bookmarks()->pluck('product_id')->toArray() : [];

        // Fetch auctions
        $auctions = Product::with('bids')
            ->where('type', 'auction')
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ])
            ->map(function ($auction) use ($bookmarkedIds) {
                $auction->is_bookmarked = in_array($auction->id, $bookmarkedIds);
                return $auction;
            });

        return $this->success($auctions, 'All Auctions', 200);
    }

    // All Active Auctions
    public function activeAuctions()
    {
        $auctions = Product::where('type', 'auction')
            ->where('status', 'active')
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);

        return $this->success($auctions, 'Active Auctions', 200);
    }

    // All Sales
    public function sales()
    {
        $sales = Product::where('type', 'sale')
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);

        return $this->success($sales, 'All Sales', 200);
    }

    // All Active Sales
    public function activeSales(Request $request)
    {
        $user = null;
        if ($token = $request->bearerToken()) {
            $user = JWTAuth::setToken($token)->authenticate();
        }
        // Get bookmarked product IDs if authenticated
        $bookmarkedIds = $user ? $user->bookmarks()->pluck('product_id')->toArray() : [];

        $sales = Product::where('type', 'sale')
            ->where('status', 'active')
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ])->map(function ($sales) use ($bookmarkedIds) {
                $sales->is_bookmarked = in_array($sales->id, $bookmarkedIds);
                return $sales;
            });

        return $this->success($sales, 'Active Sales', 200);
    }


    // Seller End ----------------------

    // Auth Bid Won List
    public function authWonBids()
    {
        $userId = Auth::id();
        $won = ProductBid::where('is_winner', true)
            ->where('user_id', $userId)
            ->with(['user', 'product'])
            ->get();

        return $this->success($won, 'Auth Won Bids', 200);
    }

    // Auth Auction Bid All List (All auctions where the authenticated user placed any bids)
    public function authAuctionBids()
    {
        $userId = Auth::id();
        $bids = ProductBid::where('user_id', $userId)
            ->with(['product'])
            ->get();

        return $this->success($bids, 'Auth Auction Bids', 200);
    }

    // Running Auctions (Only auctions that have not ended yet)
    public function runningAuctions()
    {
        $running = Product::where('type', 'auction')
            ->where('auction_end_at', '>', now())
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);

        return $this->success($running, 'Running Auctions', 200);
    }


    // Completed Auctions (Only auctions that have ended)
    public function completedAuctions()
    {
        $completed = Product::where('type', 'auction')
            ->where('auction_end_at', '<=', now())
            ->with([
                'winner' => function ($query) {
                    $query->select('id', 'name', 'email');
                }
            ])
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
                'winner_id',
            ]);

        // // Optionally add highest bid information to each product
        // $completed->each(function ($product) {
        //     $product->highest_bid = $product->bids()->max('amount');
        // });

        return $this->success($completed, 'Completed Auctions', 200);
    }

    // Auth bids (Latest bids by authenticated user)
    public function authBids()
    {
        $userId = Auth::id();
        $bids = ProductBid::where('user_id', $userId)
            ->with(['product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->success($bids, 'My Bids', 200);
    }

    // User End ----------------------

    // user id match with my all bid list
    public function userBids($userId)
    {
        $bids = ProductBid::where('user_id', $userId)
            ->with(['product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->success($bids, 'User Bids', 200);
    }

    // user id match with my all won bid list
    public function userWonBids()
    {
        $won = ProductBid::where('is_winner', true)
            ->with(['user', 'product'])
            ->get();

        return $this->success($won, 'Won Bids', 200);
    }
}
