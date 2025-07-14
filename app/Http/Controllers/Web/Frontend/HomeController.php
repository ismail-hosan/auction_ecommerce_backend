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

    /**
     * Get Popular Auction Based On Bids Count
     * @return \Illuminate\Http\Response
     */
    public function auctions()
    {
        $auctions = Product::where('type', 'auction')
            ->get([
                'id',
                'title',
                'slug',
                'description',
                'images',
                'auction_end_at',
            ]);
        return $this->success($auctions, 'Auctions', 200);
    }

    //     public function currentBids()
// {
//     return Product::with([
//             'highestBid',
//             'bids' => function($query) {
//                 $query->where('user_id', auth()->id())
//                       ->orderBy('amount', 'desc');
//             },
//             'user'
//         ])
//         ->where('type', 'auction')
//         ->where('status', 'active')
//         ->where('auction_end_at', '>', now())
//         ->whereHas('bids', function($query) {
//             $query->where('user_id', auth()->id());
//         })
//         ->orderBy('auction_end_at', 'asc')
//         ->get([
//             'id',
//             'title',
//             'slug',
//             'images',
//             'starting_price',
//             'auction_end_at',
//             'user_id'
//         ]);
// }

    //     public function wonBids()
//     {
//         return Product::with([
//             'bids' => function ($query) {
//                 $query->where('is_winner', true)
//                     ->where('user_id', auth()->id());
//             }
//         ])
//             ->where('type', 'auction')
//             ->where('winner_id', auth()->id())
//             ->where('auction_end_at', '<', now()) // Ended auctions
//             ->orderBy('auction_end_at', 'desc') // Recently won first
//             ->get([
//                 'id',
//                 'title',
//                 'slug',
//                 'images',
//                 'starting_price',
//                 'auction_end_at',
//                 'winner_id'
//             ]);
//     }

    //     public function allUserBids()
//     {
//         return ProductBid::with([
//             'product' => function ($query) {
//                 $query->select('id', 'title', 'slug', 'images', 'auction_end_at');
//             }
//         ])
//             ->where('user_id', auth()->id())
//             ->orderBy('created_at', 'desc')
//             ->get([
//                 'id',
//                 'product_id',
//                 'amount',
//                 'is_winner',
//                 'created_at'
//             ]);
//     }



    // All users' won bids
    public function won()
    {
        $won = ProductBid::where('is_winner', true)->with(['user', 'product'])->get();
        return $this->success($won, 'Won Bids', 200);
    }


    // Auth bids
    public function authAuctions()
    {
        // dd(auth()->id());
        $authWonBids = ProductBid::where('user_id', auth()->id())
            ->with('product')
            ->get();

        return $this->success($authWonBids, 'Auth Auctions', 200);
    }

    // Auth user's won bids
    public function authWonBids()
    {
        // dd(auth()->id());
        $authWonBids = ProductBid::where('is_winner', true)
            ->where('user_id', auth()->id())
            ->with('product')
            ->get();

        return $this->success($authWonBids, 'Auth Won Bids', 200);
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


}
