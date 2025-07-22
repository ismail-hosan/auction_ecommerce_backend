<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
use App\Models\Product;
use App\Models\ProductProperty;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Auth;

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
                'slug',
            ])
            ->paginate(12);

        // Add Bookmark Column
        $products->getCollection()->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
            return $product;
        });

        // Map the highest_bid attribute
        $products->getCollection()->transform(function ($product) {
            $product->highest_bid = $product->highest_bid;
            $product->first_image = $product->first_image;
            return $product;
        });

        return $this->success($products, 'Products List', 200);
    }
/**
 * Product Details
 * @param $slug
 * @return \Illuminate\Http\Response
 */
public function details($slug)
{
    $product = Product::with(['bids', 'properties', 'bookmarks'])
        ->where('slug', $slug)
        ->firstOrFail();

    // Add Bookmark Column
    $product->bookmark = BookMark::where('product_id', $product->id)
        ->where('user_id', auth()->id())
        ->exists();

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
                return $group->pluck('value')->unique()->values(); // Ensure unique values for each title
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
            ->limit(10)
            ->get([
                'id',
                'title',
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
            ]);

            

        // Add Bookmark Column
        $products->transform(function ($product) {
            $product->bookmark = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
            return $product;
        });

        $products->transform(function ($product) {
            $product->highest_bid = $product->highest_bid;
            $product->first_image = $product->images[0] ?? null;
            return $product;
        });

        return $this->success($products, 'Products List', 200);
    }

    //     public function search(Request $request)
    //     {
    //         $request->validate([
    //             'search' => 'nullable|string|max:255',
    //             'category_id' => 'nullable|exists:categories,id',
    //             'sub_category_id' => 'nullable|exists:sub_categories,id'
    //         ]);

    //         $query = Product::where('status', 'active')
    //             ->with('bids')
    //             ->select([
    //                 'id',
    //                 'title',
    //                 'images',
    //                 'price',
    //                 'type',
    //                 'bid',
    //                 'country',
    //                 'city',
    //                 'category_id',
    //                 'sub_category_id'
    //             ]);

    //         // Search by keyword if provided
    //         if ($request->has('search')) {
    //             $searchTerm = $request->input('search');
    //             $query->where('title', 'like', '%' . $searchTerm . '%');
    //         }

    //         // Filter by category if provided
    //         if ($request->has('category_id')) {
    //             $categoryId = $request->input('category_id');
    //             $query->where('category_id', $categoryId);
    //         }

    //         // Filter by subcategory if provided
    //         if ($request->has('sub_category_id')) {
    //             $subCategoryId = $request->input('sub_category_id');
    //             $query->where('sub_category_id', $subCategoryId);
    //         }

    //         $products = $query->paginate(12);

    //         // Map the highest_bid and first_image attributes
    //         $products->getCollection()->transform(function ($product) {
    //             $product->highest_bid = $product->highest_bid;
    //             $product->first_image = $product->first_image;
    //             return $product;
    //         });

    //         return $this->success($products, 'Search Results', 200);
    //     }

    // // Search all products: GET /api/products/search?search=keyword

    // // Search within a category: GET /api/products/search?search=keyword&category_id=1

    // // Search within a subcategory: GET /api/products/search?search=keyword&sub_category_id=5

    // // Get all products in a category: GET /api/products/search?category_id=1

}
