<?php

namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
use App\Models\ProductProperty;
use App\Models\Category;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use apiresponse;

    /**
     * Get the products list For shop page
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $userId = auth()->id();
        $products = Product::where('status', 'active')
            ->with(['bids' => function ($query) {
                $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
            }])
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
    }

    /**
     * Product Details
     * @param string $slug
     * @return \Illuminate\Http\Response
     */
    public function details($slug)
    {
        $userId = auth()->id();
        $product = Product::where('status', 'active')
            ->where('slug', $slug)
            ->with(['bids' => function ($query) {
                $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
            }, 'properties'])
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

        $product->bookmark = $userId ? BookMark::where('product_id', $product->id)
            ->where('user_id', $userId)
            ->exists() : false;
        $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
        $product->first_image = $product->images[0] ?? null;
        unset($product->bids);

        return $this->success($product, 'Product Details', 200);
    }

    /**
     * Get Filter Item
     * @return \Illuminate\Http\Response
     */
    public function filters()
    {
        $data = ProductProperty::select('title', 'value')
            ->get()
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
        $userId = auth()->id();
        $products = Product::where('status', 'active')
            ->where('sub_category_id', $subCategory->id)
            ->with(['bids' => function ($query) {
                $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
            }])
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
    }

    /**
     * Category Wise Products
     * @param Category $category
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function categoryByProducts(Category $category, Request $request)
    {
        $userId = auth()->id();
        $query = Product::where('status', 'active')
            ->where('category_id', $category->id)
            ->with([
                'bids' => function ($query) {
                    $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
                },
                'category' => function ($query) {
                    $query->select('id', 'title', 'slug', 'image');
                },
                'subcategory' => function ($query) {
                    $query->select('id', 'title', 'slug');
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
                'country',
                'city',
                'category_id',
                'sub_category_id',
                'created_at',
            ])
            ->orderBy('created_at', 'desc');

        if ($request->has('type') && in_array($request->type, ['auction', 'sale'])) {
            $query->where('type', $request->type);
        }

        $products = $query->paginate(12);

        $products->getCollection()->transform(function ($product) use ($userId) {
            $product->bookmark = $userId ? BookMark::where('product_id', $product->id)
                ->where('user_id', $userId)
                ->exists() : false;
            $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
            $product->first_image = $product->images[0] ?? null;
            unset($product->bids);
            return $product;
        });

        return $this->success([
            'category' => [
                'id' => $category->id,
                'title' => $category->title,
                'slug' => $category->slug,
                'image' => $category->image,
                'subcategories' => $category->subcategories()->select(['id', 'title', 'slug'])->get(),
            ],
            'products' => $products,
        ], $category->title . ' Products Retrieved Successfully', 200);
    }

    /**
     * SubCategory Wise Products
     * @param SubCategory $subCategory
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function subCategoryByProducts(SubCategory $subCategory, Request $request)
    {
        $userId = auth()->id();
        $query = Product::where('status', 'active')
            ->where('sub_category_id', $subCategory->id)
            ->with([
                'bids' => function ($query) {
                    $query->select('id', 'product_id', 'amount', 'user_id')->orderBy('amount', 'desc');
                },
                'category' => function ($query) {
                    $query->select('id', 'title', 'slug', 'image');
                },
                'subcategory' => function ($query) {
                    $query->select('id', 'title', 'slug');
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
                'country',
                'city',
                'category_id',
                'sub_category_id',
                'created_at',
            ])
            ->orderBy('created_at', 'desc');

        if ($request->has('type') && in_array($request->type, ['auction', 'sale'])) {
            $query->where('type', $request->type);
        }

        $products = $query->paginate(12);

        $products->getCollection()->transform(function ($product) use ($userId) {
            $product->bookmark = $userId ? BookMark::where('product_id', $product->id)
                ->where('user_id', $userId)
                ->exists() : false;
            $product->highest_bid = $product->bids->max('amount') ?? ($product->type === 'auction' ? $product->starting_price : null);
            $product->first_image = $product->images[0] ?? null;
            unset($product->bids);
            return $product;
        });

        return $this->success([
            'subcategory' => [
                'id' => $subCategory->id,
                'title' => $subCategory->title,
                'slug' => $subCategory->slug,
            ],
            'products' => $products,
        ], $subCategory->title . ' Products Retrieved Successfully', 200);
    }
}