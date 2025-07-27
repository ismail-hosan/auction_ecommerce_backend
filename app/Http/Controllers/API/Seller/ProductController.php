<?php

namespace App\Http\Controllers\API\Seller;

use App\Models\Product;
use App\Models\ProductProperty;
use App\Traits\apiresponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\BookMark;
use App\Models\ProductBid;

use Exception;

class ProductController extends Controller
{
    use apiresponse;
    public $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $product = $this->productService->getProducts();
        return $this->success($product, 'Products fetched successfully');
    }

    /**
     * Create a new resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(ProductRequest $request)
{
    try {
        $product = $this->productService->createProduct($request);
        if (!$product || (isset($product->errors) && $product->errors)) {
            return $this->error([], 'Product creation failed', 500);
        }
        return $this->success($product, 'Product created successfully');
    } catch (Exception $e) {
        return $this->error([], 'Product not created: ' . $e->getMessage(), 500);
    }
}

    public function update(ProductUpdateRequest $request, $id)
    {
        $existingProduct = Product::where('user_id', auth()->user()->id)
            ->where('id', $id)
            ->first();

        if (!$existingProduct) {
            return $this->error([], 'Product not found', 404);
        }

        try {
            $product = $this->productService->updateProduct($id, $request);

            if (!$product) {
                return $this->error([], 'Product not updated', 500);
            }

            return $this->success($product, 'Product updated successfully');
        } catch (Exception $e) {
            Log::error('Product creation exception: ' . $e->getMessage());
            return $this->error([], 'Product not created: ' . $e->getMessage(), 500);
        }
    }

    public function propertys()
    {
        $propertys = ProductProperty::select(['id', 'title'])
            ->get()
            ->unique('title')
            ->values();

        return $this->success($propertys, 'Product Properties', 200);
    }

    public function titlePropertys($title)
    {
        $propertys = ProductProperty::select(['value'])->where('title', $title)->get()->unique('value')->values();

        return $this->success($propertys, 'Product Properties', 200);
    }




    // Seller End ----------------------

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


}
