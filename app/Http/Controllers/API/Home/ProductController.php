<?php

namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
use App\Models\Product;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use App\Models\ProductProperty;

class ProductController extends Controller
{
    use apiresponse;
    /**
     * Get the products list For shop page
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::where('status', 'active')
            ->with('bids')
            ->select([
                'id',
                'title',
                'slug',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'starting_price',
                'city',
                'auction_end_at',
            ])
            ->paginate(12);

        /* ============  for auth user ============      
        $userId = auth()->id();

        $products->getCollection()->transform(function ($product) use ($userId) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->where('user_id', $userId)
                ->exists();
        ===========================================   */

        $products->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();

            // Optional: only if you need these custom attributes
            $product->highest_bid = $product->highest_bid;
            $product->first_image = $product->first_image;
            // Remove relationship if present (extra safety)
            // unset($product->bookmarks);

            return $product;
        });

        return $this->success($products, 'Products List', 200);
    }

    /**
     * Product Details
     * @praram $id
     * @return \Illuminate\Http\Response
     *
     */
public function details($slug)
    {
        $product = Product::where('status', 'active')
            ->where('slug', $slug)
            ->with(['bids', 'properties'])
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
                'auction_end_at',
                'user_id'
            ])
            ->firstOrFail();

        $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
        $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
        $product->first_image = $product->images[0] ?? null;
        // unset($product->bids); // Remove bids relationship

        return $this->success($product, 'Product Details', 200);
    }

    /**
     * Get Filter Item
     * @return \Illuminate\Http\Response
     */
    public function filters()
    {
        // Fetch product filter data and group by title, ensuring values are unique per group
        $data = ProductProperty::get(['title', 'value'])
            ->groupBy('title')
            ->map(function ($group) {
                return $group->pluck('value')->unique()->values();
            });

        return $this->success($data, 'Product Filter', 200);
    }

    /**
     * SubCategory Wise Products
     * @param SubCategory $subCategory
     * @return \Illuminate\Http\Response
     */
    public function subCategoryWiseProducts(SubCategory $subCategory)
    {
        $products = Product::where('status', 'active')
            ->where('sub_category_id', $subCategory->id)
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
                'slug',
                'auction_end_at'
            ])
            ->paginate(12);

        $products->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)
                ->exists();
            $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
            $product->first_image = $product->images[0] ?? null;
            // unset($product->bids); // Remove bids relationship
            return $product;
        });

        return $this->success($products, 'SubCategory Products List', 200);
    }


}
