<?php

namespace App\Http\Controllers\API\Home;

use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    use apiresponse;
    /**
     * Get All Active Category
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::where('status', 'active')->with('subcategories')->get();
        return $this->success($categories, 'Categories Retrieved Successfully');
    }

    /**
     * Get Sub Category
     * @return \Illuminate\Http\Response
     */
    public function SubCategory()
    {
        $subCat = SubCategory::with('category')->get();
        return $this->success($subCat, 'Sub Categories Retrieved Successfully');
    }

    /**
     * Category wise Sub Category
     * @param Category $category
     * @return \Illuminate\Http\Response
     */
    public function SubCategoryByCategory(Category $category)
    {
        $subCat = SubCategory::where('category_id', $category->id)->get();
        return $this->success($subCat, $category->title . ' Sub Categories Retrieved Successfully');
    }






    public function categoryWiseProducts(Category $category, Request $request)
    {
        // Validate request parameters
        $request->validate([
            'sort' => 'nullable|in:price_asc,price_desc,newest',
            'sub_category_id' => 'nullable|exists:sub_categories,id',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'search' => 'nullable|string|max:255'
        ]);

        // Base query
        $query = Product::where('status', 'active')
            ->where('category_id', $category->id)
            ->with(['bids', 'category', 'subcategory']);

        // Search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Price range filter
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Subcategory filter
        if ($request->has('sub_category_id')) {
            $query->where('sub_category_id', $request->sub_category_id);
        }

        // Sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            // Default sorting
            $query->orderBy('created_at', 'desc');
        }

        // Select fields and paginate
        $products = $query->select([
            'id',
            'title',
            'images',
            'price',
            'type',
            'bid',
            'country',
            'city',
            'category_id',
            'sub_category_id',
            'created_at'
        ])->paginate($request->per_page ?? 12); // Allow custom pagination size

        // Transform the products collection
        $products->getCollection()->transform(function ($product) {
            $product->highest_bid = $product->highest_bid;
            $product->first_image = $product->first_image;
            return $product;
        });

        return $this->success([
            'category' => [
                'id' => $category->id,
                'title' => $category->title,
                'slug' => $category->slug,
                'image' => $category->image,
                'subcategories' => $category->subcategories()->select(['id', 'title', 'slug'])->get()
            ],
            'filters' => [
                'applied' => $request->only(['sort', 'sub_category_id', 'min_price', 'max_price', 'search']),
                'available' => [
                    'price_range' => [
                        'min' => Product::where('category_id', $category->id)->min('price') ?? 0,
                        'max' => Product::where('category_id', $category->id)->max('price') ?? 1000
                    ]
                ]
            ],
            'products' => $products
        ], 'Products for ' . $category->title, 200);
    }



    /* 

Example API Calls:

Basic category products:
categories/1/products

With sorting (price low to high):
categories/1/products?sort=price_asc

Filter by subcategory:
categories/1/products?sub_category_id=5

Price range filter:
categories/1/products?min_price=100&max_price=500

Search within category:
categories/1/products?search=smartphone

Custom pagination:
categories/1/products?per_page=24

Combined filters:
categories/1/products?sub_category_id=5&sort=newest&min_price=200

    */

    /* 
        public function categoryWiseProducts(Category $category)
        {
            $products = Product::where('status', 'active')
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
                    'category_id',
                    'sub_category_id'
                ])
                ->paginate(12); // You can adjust the pagination number

            // Transform the products collection
            $products->getCollection()->transform(function ($product) {
                $product->highest_bid = $product->highest_bid;
                $product->first_image = $product->first_image;
                return $product;
            });

            return $this->success([
                'category' => [
                    'id' => $category->id,
                    'title' => $category->title,
                    'slug' => $category->slug,
                    'image' => $category->image
                ],
                'products' => $products
            ], 'Products for ' . $category->title, 200);
        }
     */


}
