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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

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

        // Check for 'values' query parameter
        if ($request->has('values') && !empty($request->input('values'))) {
            $values = explode(',', $request->input('values')); // Split comma-separated values

            // Step 1: Get product_ids from product_properties table
            $productIds = DB::table('product_properties')
                ->whereIn('value', $values)
                ->pluck('product_id')
                ->unique()
                ->toArray();

            // Step 2: Filter main products table
            $query->whereIn('id', $productIds);
        }

        // Step 3: Load properties and paginate with bookmarks
        $products = $query->with('properties', 'bookmarks')->latest()->paginate(24);

        // Add bookmark status directly
        foreach ($products as $product) {
            $product->bookmark = $product->bookmarks;
        }

        return response()->json([
            'products' => $products,
        ]);
    }


    /**
     * Get Fags
     * @return JsonResponse
     */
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
     * Get popular Categories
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
            ->with('bookmarks')
            ->take(4)
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);

        // Add bookmark status directly
        foreach ($popularAuctions as $product) {
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($popularAuctions, 'Popular Auctions', 200);
    }

     public function popularCategoriesProducts()
    {
        $popularCategories = Category::where('popular', '1')
            ->where('status', 'active')
            ->with(['products' => function ($query) {
                $query->where('status', 'active')
                    ->with('bids', 'bookmarks')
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
                    ->limit(5);
            }])
            ->get(['id', 'title', 'slug', 'image']);

        // Add bookmark status directly
        foreach ($popularCategories as $category) {
            foreach ($category->products as $product) {
                $product->bookmark = $product->bookmarks;
            }
        }

        return $this->success($popularCategories, 'Products for Popular Categories', 200);
    }





    public function auctions()
    {
        $auctions = Product::with(['bids', 'user', 'category', 'subcategory', 'bookmarks'])
            ->where('type', 'auction')
            ->withCount('bids')
            ->orderBy('created_at', 'desc')
            ->get();

        // Add bookmark status directly
        foreach ($auctions as $product) {
            $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($auctions, 'All Auctions', 200);
    }

    public function activeAuctions()
    {
        $auctions = Product::with(['bids', 'user', 'category', 'subcategory', 'bookmarks'])
            ->where('type', 'auction')
            ->where('status', 'active')
            ->withCount('bids')
            ->orderBy('auction_end_at', 'asc')
            ->get();

        // Add bookmark status directly
        foreach ($auctions as $product) {
            $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($auctions, 'Active Auctions', 200);
    }


    public function sales()
    {
        $sales = Product::with(['user', 'category', 'subcategory', 'bookmarks'])
            ->where('type', 'sale')
            ->orderBy('created_at', 'desc')
            ->get();

        // Add bookmark status directly
        foreach ($sales as $product) {
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($sales, 'All Sales', 200);
    }

    public function activeSales()
    {
        $sales = Product::with(['user', 'category', 'subcategory', 'bookmarks'])
            ->where('type', 'sale')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();

        // Add bookmark status directly
        foreach ($sales as $product) {
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($sales, 'Active Sales', 200);
    }


    // Seller End ----------------------

    // Auth Bid Won List
    public function authWonBids()
    {
        $userId = Auth::id();
        $won = ProductBid::where('is_winner', true)
            ->where('user_id', $userId)
            ->with(['user', 'product' => function ($query) {
                $query->with('bookmarks');
            }])
            ->get();

        // Add bookmark status directly
        foreach ($won as $bid) {
            $bid->product->bookmark = $bid->product->bookmarks->where('user_id', Auth::id())->isNotEmpty();
        }

        return $this->success($won, 'Auth Won Bids', 200);
    }

    public function authAuctionBids()
    {
        $userId = Auth::id();
        $bids = ProductBid::where('user_id', $userId)
            ->with(['product' => function ($query) {
                $query->with('bookmarks');
            }])
            ->get();

        // Add bookmark status directly
        foreach ($bids as $bid) {
            $bid->product->bookmark = $bid->product->bookmarks->where('user_id', Auth::id())->isNotEmpty();
        }

        return $this->success($bids, 'Auth Auction Bids', 200);
    }

    // Running Auctions (Only auctions that have not ended yet)
    public function runningAuctions()
    {
        $running = Product::with('bookmarks')
            ->where('type', 'auction')
            ->where('auction_end_at', '>', now())
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);

        // Add bookmark status directly
        foreach ($running as $product) {
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($running, 'Running Auctions', 200);
    }

    public function completedAuctions()
    {
        $completed = Product::with('bookmarks')
            ->where('type', 'auction')
            ->where('auction_end_at', '<=', now())
            ->with([
                'winner' => function ($query) {
                    $query->select('id', 'name', 'email');
                },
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

        // Add bookmark status directly
        foreach ($completed as $product) {
            $product->bookmark = $product->bookmarks;
        }

        return $this->success($completed, 'Completed Auctions', 200);
    }

    // Auth bids (Latest bids by authenticated user)
    public function authBids()
    {
        $userId = Auth::id();
        $bids = ProductBid::where('user_id', $userId)
            ->with(['product' => function ($query) {
                $query->with('bookmarks');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        // Add bookmark status directly
        foreach ($bids as $bid) {
            $bid->product->bookmark = $bid->product->bookmarks->where('user_id', Auth::id())->isNotEmpty();
        }

        return $this->success($bids, 'My Bids', 200);
    }

    public function userBids($userId)
    {
        $bids = ProductBid::where('user_id', $userId)
            ->with(['product' => function ($query) {
                $query->with('bookmarks');
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        // Add bookmark status directly
        foreach ($bids as $bid) {
            $bid->product->bookmark = $bid->product->bookmarks->where('user_id', Auth::id())->isNotEmpty();
        }

        return $this->success($bids, 'User Bids', 200);
    }

    // user id match with my all won bid list
   public function userWonBids()
    {
        $won = ProductBid::where('is_winner', true)
            ->with(['user', 'product' => function ($query) {
                $query->with('bookmarks');
            }])
            ->get();

        // Add bookmark status directly
        foreach ($won as $bid) {
            $bid->product->bookmark = $bid->product->bookmarks->where('user_id', Auth::id())->isNotEmpty();
        }

        return $this->success($won, 'Won Bids', 200);
    }

}
