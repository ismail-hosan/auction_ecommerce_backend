<?php

namespace App\Http\Controllers\Web\Frontend;

use Auth;
use App\Models\FAQ;
use App\Models\Product;
use App\Models\BookMark;
use App\Models\Category;
use App\Models\ProductBid;
use App\Models\DynamicPage;
use App\Traits\apiresponse;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
<<<<<<< HEAD
=======

>>>>>>> 10498cfb3cf9ebee3d2c649b3d348387ecc0449b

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
<<<<<<< HEAD
=======
{
    // Step 1: Validate Request
    $validate = Validator::make($request->all(), [
        'values'     => 'required|array',
        'subcat_id'  => 'nullable|array',
        'min'        => 'nullable|numeric',
        'max'        => 'nullable|numeric',
    ]);
>>>>>>> 10498cfb3cf9ebee3d2c649b3d348387ecc0449b
    {
        // Validate Request
        $validate = Validator::make($request->all(), [
            'values'    => 'nullable|array',
            'subcat_id' => 'nullable|array',
            'min'       => 'nullable|numeric',
            'max'       => 'nullable|numeric',
        ]);

        if ($validate->fails()) {
            return $this->error($validate->errors(), "Validation Error", 400);
        }

        // Build Base Query
        $query = Product::with('properties')
            ->where('status', 'active');

        // Filter by Product Properties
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

        //  Filter by Subcategory
        if (! empty($request->subcat_id)) {
            $query->whereIn('sub_category_id', $request->subcat_id);
        }

        // Filter by Min and Max (on both price and starting_price)
        if ($request->filled('min') && $request->filled('max')) {
            $min = $request->min;
            $max = $request->max;

            $query->where(function ($q) use ($min, $max) {
                $q->whereBetween('price', [$min, $max])
                    ->orWhereBetween('starting_price', [$min, $max]);
            });
        }

        // Paginate and Fetch
        $products = $query->latest()->paginate(24);

        // Add Bookmark Status Efficiently
        $bookmarkedIds = BookMark::where('user_id', auth()->id())
            ->whereIn('product_id', $products->pluck('id'))
            ->pluck('product_id')
            ->toArray();

        $products->getCollection()->transform(function ($product) use ($bookmarkedIds) {
            $product->bookmark = in_array($product->id, $bookmarkedIds);
            return $product;
        });

        return $this->success($products, "Products fetched successfully", 200);

    }

    public function filterProductsForAuction(Request $request)
    {
        // Step 1: Validate Request
        $validate = Validator::make($request->all(), [
            'values'    => 'nullable|array',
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

        return $this->success($products, "Products fetched successfully", 200);
    }

    /**
     * Searching Products
     * @return \Illuminate\Http\Response
     */
    public function searchProducts(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q'       => 'nullable|string',
            'cat'     => 'nullable|string',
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
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
            $product->first_image = $product->images[0] ?? null;
            return $product;
        });

        return $this->success($products, "Products fetched successfully", 200);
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

    // Popular Auctions
        public function popularAuctions()
    {
        $popularAuctions = Product::where('status', 'active')
            ->where('type', 'auction')
            ->where('auction_end_at', '>', now())
            ->with('bids')
            ->whereHas('bids') // Ensure auctions have bids for popularity
            ->select([
                'id',
                'category_id',
                'sub_category_id',
                'title',
                'images',
                'auction_end_at',
<<<<<<< HEAD
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
                'ship_within',
                'country',
                'city',
                'address',
            ])
            ->orderByDesc('bids_count') // Order by bid count for popularity
            ->withCount('bids')
            ->take(4)
            ->get();

        $popularAuctions->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
            $product->first_image = $product->first_image;
            // unset($product->bids); // Remove bids relationship
=======
            ]);
        // Add Bookmark Column
        $popularAuctions->each(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
>>>>>>> 10498cfb3cf9ebee3d2c649b3d348387ecc0449b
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
        $auctions = Product::where('type', 'auction')
            ->with('bids')
            ->select([
                'id',
                'category_id',
                'sub_category_id',
                'title',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
                'ship_within',
                'country',
                'city',
                'address',
                'auction_end_at',
            ])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $auctions->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
            $product->first_image = $product->first_image;
            // unset($product->bids); // Remove bids relationship for consistency
            return $product;
        });

        return $this->success($auctions, 'All Auctions', 200);
    }

    // All Active Auctions
    public function activeAuctions()
    {
        $auctions = Product::where('type', 'auction')
            ->where('status', 'active')
            ->with('bids')
            ->select([
                'id',
                'category_id',
                'sub_category_id',
                'title',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
                'ship_within',
                'auction_end_at',
                'country',
                'city',
                'address',
            ])
            ->orderBy('auction_end_at', 'asc')
            ->paginate(12);

        $auctions->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
            $product->first_image = $product->first_image;
            // unset($product->bids); // Remove bids relationship for consistency
            return $product;
        });

        return $this->success($auctions, 'Active Auctions', 200);
    }

    // All Sales
    public function sales()
    {
        $sales = Product::where('type', 'sale')
            ->select([
                'id',
                'title',
                'category_id',
                'sub_category_id',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
            ])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $sales->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->first_image = $product->first_image;
            return $product;
        });

        return $this->success($sales, 'All Sales', 200);
    }


    // All Active Sales
    public function activeSales()
    {
        $sales = Product::where('type', 'sale')
            ->where('status', 'active')
            ->select([
                'id',
                'category_id',
                'sub_category_id',
                'title',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
            ])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $sales->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->first_image = $product->first_image;
            return $product;
        });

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


    // Running Auctions (Only auctions that have not ended yet, for authenticated user)
    public function runningAuctions()
    {
        $user = Auth::user();

        if (!$user) {
            return $this->error('Unauthorized', 401);
        }

        $running = Product::where('type', 'auction')
            ->where('status', 'active')
            ->where('auction_end_at', '>', now())
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id) // Auctions created by the user
                    ->orWhereHas('bids', function ($query) use ($user) {
                        $query->where('user_id', $user->id); // Auctions the user bid on
                    });
            })
            ->with('bids')
            ->select([
                'id',
                'category_id',
                'sub_category_id',
                'title',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
                'ship_within',
                'country',
                'city',
                'address',
                'auction_end_at',
                'starting_price',
            ])
            ->orderBy('auction_end_at', 'asc')
            ->paginate(12);

        $running->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->where('user_id', Auth::id())
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
            $product->first_image = $product->first_image;
            // unset($product->bids); // Remove bids relationship
            return $product;
        });

        return $this->success($running, 'Running Auctions', 200);
    }

    // Completed Auctions (Only auctions that have ended, for authenticated user)
    public function completedAuctions()
{
    $user = Auth::user();

    if (!$user) {
        return $this->error('Unauthorized', 401);
    }

    $completed = Product::where('type', 'auction')
        ->where('auction_end_at', '<=', now())
        ->where(function ($query) use ($user) {
            $query->where('user_id', $user->id) // Auctions created by the user
                  ->orWhereHas('bids', function ($query) use ($user) {
                      $query->where('user_id', $user->id); // Auctions the user bid on
                  })
                  ->orWhere('winner_id', $user->id); // Auctions the user won
        })
        ->with([
            'bids',
            'winner' => function ($query) {
                $query->select('id', 'name', 'email');
            }
        ])
        ->select([
            'id',
            'category_id',
            'sub_category_id',
            'title',
            'images',
            'price',
            'type',
            'bid',
            'country',
            'city',
            'slug',
            'winner_id',
            'ship_within',
            'country',
            'city',
            'address',
            'auction_end_at',
            'starting_price',

        ])
        ->orderBy('auction_end_at', 'desc')
        ->paginate(12);
        return $this->success($running, 'Running Auctions', 200);
    }

    // Completed Auctions (Only auctions that have ended)
    public function completedAuctions()
    {
        $completed = Product::where('type', 'auction')
            ->where('auction_end_at', '<=', now())
            ->with([
                'bids',
                'winner' => function ($query) {
                    $query->select('id', 'name', 'email');
                },
            ])
            ->select([
                'id',
                'category_id',
                'sub_category_id',
                'title',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
                'slug',
                'winner_id',
                'ship_within',
                'country',
                'city',
                'address',
                'auction_end_at',
            ])
            ->orderBy('auction_end_at', 'desc') // Order by end date
            ->paginate(12);

    $completed->getCollection()->transform(function ($product) {
        $product->bookmark = BookMark::where('product_id', $product->id)
            ->where('user_id', Auth::id())
            ->exists();
        $product->highest_bid = $product->bids->max('amount') ?? $product->starting_price;
        $product->first_image = $product->first_image;
        // unset($product->bids); // Remove bids relationship
        return $product;
    });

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
            ->with([
                'product' => function ($query) {
                    $query->where('status', 'active')
                        ->select([
                            'id',
                            'title',
                            'images',
                            'price',
                            'type',
                            'bid',
                            'country',
                            'city',
                            'slug',
                            'starting_price',
                        ])
                        ->with('bids');
                },
            ])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $bids->getCollection()->transform(function ($bid) {
            if ($bid->product) {
                $bid->product->bookmark = BookMark::where('product_id', $bid->product->id)
                    ->exists();
                $bid->product->highest_bid = $bid->product->bids->max('amount') ?? ($bid->product->type === 'auction' ? $bid->product->starting_price : null);
                $bid->product->first_image = $bid->product->images[0] ?? null;
                // unset($bid->product->bids); // Remove bids relationship from product
            }
            return $bid;
        });

        return $this->success($bids, 'User Bids', 200);
    }

    // user id match with my all won bid list
    /**
     * Get all won bids for a specific user.
     *
     * @param int $userId
     * @return \Illuminate\Http\JsonResponse
     */
    public function userWonBids($userId)
    {
        $won = ProductBid::where('is_winner', true)
            ->where('user_id', $userId)
            ->with(['user', 'product'])
            ->paginate(12);

        return $this->success($won, 'User Won Bids', 200);
    }

    /**
     * Get recently won bids (within the last 7 days).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function recentWonBids()
    {
        $won = ProductBid::where('is_winner', true)
            ->where('created_at', '>=', now()->subDays(7))
            ->with(['user', 'product'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return $this->success($won, 'Recent Won Bids', 200);
    }

    /**
     * Get recently won bids for the authenticated user with product category and other products in the same category.
     *
     * @return JsonResponse
     */
    public function recentWonBidsWithCategory()
    {
        // Ensure user is authenticated
        if (!Auth::check()) {
            return $this->error('User not authenticated', 401);
        }

        $wonBids = ProductBid::where('is_winner', true)
            ->where('user_id', Auth::id())
            ->where('created_at', '>=', now()->subDays(7))
            ->with([
                'user' => fn($query) => $query->select('id', 'name'),
                'product' => fn($query) => $query->select('id', 'title', 'images', 'price', 'slug', 'category_id')
                    ->with(['category' => fn($query) => $query->select('id', 'title')])
            ])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        if ($wonBids->isEmpty()) {
            return $this->success($wonBids, 'No recent won bids found', 200);
        }

        $transformedBids = [];
        foreach ($wonBids->getCollection() as $bid) {
            // Skip if product or category is missing
            if (!$bid->product || !$bid->product->category) {
                continue;
            }

            $otherProducts = [];
            $relatedProducts = Product::where('category_id', $bid->product->category_id)
                ->where('id', '!=', $bid->product_id)
                ->select('id', 'title', 'images', 'price', 'slug')
                ->with(['bids' => fn($query) => $query->select('product_id', 'amount')->orderBy('amount', 'desc')->take(1)])
                ->take(5)
                ->get();

            foreach ($relatedProducts as $product) {
                $otherProducts[] = [
                    'id' => $product->id,
                    'title' => $product->title,
                    'first_image' => is_array($product->images) && !empty($product->images) ? $product->images[0] : null,
                    'price' => $product->price,
                    'slug' => $product->slug,
                    'bookmark' => auth()->check() && $product->bookmarked,
                    'highest_bid' => $product->bids->isEmpty() ? null : $product->bids->first()->amount
                ];
            }

            $transformedBids[] = [
                'bid_id' => $bid->id,
                'user' => [
                    'id' => $bid->user->id,
                    'name' => $bid->user->name
                ],
                'product' => [
                    'id' => $bid->product->id,
                    'title' => $bid->product->title,
                    'first_image' => is_array($bid->product->images) && !empty($bid->product->images) ? $bid->product->images[0] : null,
                    'price' => $bid->product->price,
                    'slug' => $bid->product->slug,
                    'bookmark' => auth()->check() && $bid->product->bookmarked,
                    'highest_bid' => $bid->amount
                ],
                'category' => [
                    'id' => $bid->product->category->id,
                    'title' => $bid->product->category->title
                ],
                'other_products' => $otherProducts
            ];
        }

        // Replace the collection with transformed data
        $wonBids->setCollection(collect($transformedBids));

        return $this->success($wonBids, 'Recent Won Bids with Category and Other Products', 200);
    }

    /**
     * Get bids won by users today.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userWonBidsToday()
    {
        $won = ProductBid::where('is_winner', true)
            ->whereDate('created_at', today())
            ->with(['user', 'product'])
            ->paginate(12);

        return $this->success($won, 'Won Bids Today', 200);
    }

    /**
     * Get bids won by users yesterday.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function userWonBidsYesterday()
    {
        $won = ProductBid::where('is_winner', true)
            ->whereDate('created_at', today()->subDay())
            ->with(['user', 'product'])
            ->paginate(12);

        return $this->success($won, 'Won Bids Yesterday', 200);
    }
}
