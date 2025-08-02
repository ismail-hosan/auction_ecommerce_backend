<?php

namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\BookMark;
use App\Models\ProductProperty;
use App\Models\Category;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Exception;

class ProductController extends Controller
{
    use apiresponse;

    /**
     * Get the products list For shop page
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $userId = auth()->id();
            $products = Product::where('status', 'active')
                ->with([
                    'bids' => function ($query) {
                        $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
                    }
                ])
                ->select([
                    'id',
                    'title',
                    'slug',
                    'images',
                    'price',
                    'type',
                    'bid',
                    'shipping_cost',
                    'starting_price',
                    'auction_end_at',
                ])
                ->orderBy('id', 'desc')
                ->paginate(12);

            $products->getCollection()->transform(function ($product) use ($userId) {
                $product->bookmark = $userId ? BookMark::where('product_id', $product->id)
                    ->where('user_id', $userId)
                    ->exists() : false;
                $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
                $product->first_image = $product->images[0] ?? null;
                unset($product->bids);
                return $product;
            });

            return $this->success($products, 'Products List', 200);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Product Details
     * @param string $slug
     * @return \Illuminate\Http\Response
     */
    public function details($slug)
    {
        try {
            $product = Product::where('status', 'active')
                ->where('slug', $slug)
                ->with(['bids', 'properties'])
                ->select([
                    'id',
                    'title',
                    'slug',
                    'images',
                    'description',
                    'price',
                    'type',
                    'bid',
                    'shipping_cost',
                    'slug',
                    'starting_price',
                    'auction_end_at',
                    'user_id',
                    'category_id',
                    'sub_category_id',
                ])
                ->firstOrFail();

            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
            $product->first_image = $product->images[0] ?? null;

            return $this->success($product, 'Product Details', 200);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * Get Filter Item
     * @return \Illuminate\Http\Response
     */
    public function filters()
    {
        try {
            $data = ProductProperty::select('title', 'value')
                ->get()
                ->groupBy('title')
                ->map(function ($group) {
                    return $group->pluck('value')->unique()->values();
                });

            return $this->success($data, 'Product Filter', 200);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    /**
     * SubCategory Wise Products
     * @param SubCategory $subCategory
     * @return \Illuminate\Http\Response
     */
    public function subCategoryWiseProducts(SubCategory $subCategory)
    {
        try {
            $userId = auth()->id();
            $products = Product::where('status', 'active')
                ->where('sub_category_id', $subCategory->id)
                ->with([
                    'bids' => function ($query) {
                        $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
                    }
                ])
                ->select([
                    'id',
                    'title',
                    'images',
                    'price',
                    'type',
                    'bid',
                    'shipping_cost',
                    'slug',
                    'auction_end_at',
                ])
                ->paginate(12);

            $products->getCollection()->transform(function ($product) use ($userId) {
                $product->bookmark = $userId ? BookMark::where('product_id', $product->id)
                    ->where('user_id', $userId)
                    ->exists() : false;
                $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
                $product->first_image = $product->images[0] ?? null;
                unset($product->bids);
                return $product;
            });

            return $this->success($products, 'SubCategory Products List', 200);
        } catch (Exception $e) {
            return $this->error($e->getMessage());
        }
    }


}