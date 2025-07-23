<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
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
use Illuminate\Support\Facades\Validator;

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
        // Step 1: Validate Request
        $validate = Validator::make($request->all(), [
            'values'    => 'required|array',
            'subcat_id' => 'nullable|array',
            'min'       => 'nullable|numeric',
            'max'       => 'nullable|numeric',
        ]);

        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Error", 400);
        }

        // Step 2: Build Base Query
        $query = Product::with('properties')
            ->where('status', 'active');

        // Step 3: Filter by Product Properties
        if (! empty($request->values)) {
            $productIds = DB::table('product_properties')
                ->whereIn('value', $request->values)
                ->pluck('product_id')
                ->unique()
                ->toArray();

            if (count($productIds) === 0) {
                // No matching product_ids, short-circuit with empty response
                return response()->json(['products' => []]);
            }

            $query->whereIn('id', $productIds);
        }

        // Step 4: Filter by Subcategory
        if (! empty($request->subcat_id)) {
            $query->whereIn('sub_category_id', $request->subcat_id);
        }

        // Step 5: Filter by Min and Max (on both price and starting_price)
        if ($request->filled('min') && $request->filled('max')) {
            $min = $request->min;
            $max = $request->max;

            $query->where(function ($q) use ($min, $max) {
                $q->whereBetween('price', [$min, $max])
                    ->orWhereBetween('starting_price', [$min, $max]);
            });
        }

        // Step 6: Paginate and Fetch
        $products = $query->latest()->paginate(24);

        // Step 7: Add Bookmark Status Efficiently
        $bookmarkedIds = BookMark::where('user_id', auth()->id())
            ->whereIn('product_id', $products->pluck('id'))
            ->pluck('product_id')
            ->toArray();

        $products->getCollection()->transform(function ($product) use ($bookmarkedIds) {
            $product->bookmark = in_array($product->id, $bookmarkedIds);
            return $product;
        });

        return response()->json(['products' => $products]);
    }

    public function filterProductsForAuction(Request $request)
    {
        // Step 1: Validate Request
        $validate = Validator::make($request->all(), [
            'values'    => 'required|array',
            'subcat_id' => 'nullable|array',
            'min'       => 'nullable|numeric',
            'max'       => 'nullable|numeric',
        ]);

        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Error", 400);
        }

        // Step 2: Build Base Query
        $query = Product::with('properties')
            ->where('status', 'active')
            ->where('type', 'auction');

        // Step 3: Filter by Product Properties
        if (! empty($request->values)) {
            $productIds = DB::table('product_properties')
                ->whereIn('value', $request->values)
                ->pluck('product_id')
                ->unique()
                ->toArray();

            if (count($productIds) === 0) {
                // No matching product_ids, short-circuit with empty response
                return response()->json(['products' => []]);
            }

            $query->whereIn('id', $productIds);
        }

        // Step 4: Filter by Subcategory
        if (! empty($request->subcat_id)) {
            $query->whereIn('sub_category_id', $request->subcat_id);
        }

        // Step 5: Filter by Min and Max (on both price and starting_price)
        if ($request->filled('min') && $request->filled('max')) {
            $min = $request->min;
            $max = $request->max;

            $query->where(function ($q) use ($min, $max) {
                $q->whereBetween('price', [$min, $max])
                    ->orWhereBetween('starting_price', [$min, $max]);
            });
        }

        // Step 6: Paginate and Fetch
        $products = $query->latest()->paginate(24);

        // Step 7: Add Bookmark Status Efficiently
        $bookmarkedIds = BookMark::where('user_id', auth()->id())
            ->whereIn('product_id', $products->pluck('id'))
            ->pluck('product_id')
            ->toArray();

        $products->getCollection()->transform(function ($product) use ($bookmarkedIds) {
            $product->bookmark = in_array($product->id, $bookmarkedIds);
            return $product;
        });

        return response()->json(['products' => $products]);
    }

    /**
     * Searching Products
     * @return \Illuminate\Http\Response
     */
    public function searchProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q'   => 'required|string',
            'cat' => 'nullable|string',
            'country' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), "Validation Error", 400);
        }

        $products = Product::query()
            ->where('status', 'active');

        if ($request->filled('cat')) {
            $products->where('category_id', $request->cat)
                ->orWhere('sub_category_id', $request->cat);
        }

        if ($request->filled('country')) {
            $products->where('country', $request->country);
        }

        $products = $products->where(function ($query) use ($request) {
            $query->where('title', 'like', '%' . $request->q . '%')
                ->orWhere('description', 'like', '%' . $request->q . '%');
        });

        $products = $products->latest()->paginate(24);

        // Add Bookmark Column
        $products->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
            return $product;
        });

        if ($products->isEmpty()) {
            return $this->error(null, "No products found", 404);
        } else {
            return $this->success($products, "Products fetched successfully", 200);
        }

    }

    /**
     * Get Country From Productaa
     * @return \Illuminate\Http\Response
     */
    public function getCountryFromProduct()
    {
        $product = Product::where('status', 'active')->get()->pluck('country')->unique()->toArray();
        return $this->success($product, "Country fetched successfully", 200);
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
        // Add Bookmark Column
        $popularAuctions->each(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
            return $product;
        });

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
                    $product->bookmark    = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
                    return $product;
                });
        });

        return $this->success($popularCategories, 'Products for Popular Categories', 200);
    }

// All Auctions
    public function auctions()
    {
        $auctions = Product::with(['bids', 'user', 'category', 'subcategory'])
            ->where('type', 'auction')
            ->withCount('bids')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($product) {
                $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
                return $product;
            });

        return $this->success($auctions, 'All Auctions', 200);
    }

// All Active Auctions
    public function activeAuctions()
    {
        $auctions = Product::with(['bids', 'user', 'category', 'subcategory'])
            ->where('type', 'auction')
            ->where('status', 'active')
            ->withCount('bids')
            ->orderBy('auction_end_at', 'asc')
            ->get()
            ->map(function ($product) {
                $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
                return $product;
            });

        return $this->success($auctions, 'Active Auctions', 200);
    }

// All Sales
    public function sales()
    {
        $sales = Product::with(['user', 'category', 'subcategory'])
            ->where('type', 'sale')
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->success($sales, 'All Sales', 200);
    }

// All Active Sales
    public function activeSales()
    {
        $sales = Product::with(['user', 'category', 'subcategory'])
            ->where('type', 'sale')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->success($sales, 'Active Sales', 200);
    }

    // Seller End ----------------------

    // Auth Bid Won List
    public function authWonBids()
    {
        $userId = Auth::id();
        $won    = ProductBid::where('is_winner', true)
            ->where('user_id', $userId)
            ->with(['user', 'product'])
            ->get();

        return $this->success($won, 'Auth Won Bids', 200);
    }

    // Auth Auction Bid All List (All auctions where the authenticated user placed any bids)
    public function authAuctionBids()
    {
        $userId = Auth::id();
        $bids   = ProductBid::where('user_id', $userId)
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
        $bids   = ProductBid::where('user_id', $userId)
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
