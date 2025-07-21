<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Support\Facades\Request;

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

    // Category By Product
    public function CategoryByProducts(Category $category)
    {
        $products = Product::where('status', 'active')
            ->where('category_id', $category->id)
            ->with(['bids', 'category', 'subcategory'])
            ->orderBy('created_at', 'desc')
            ->map(function ($product) {
                return [
                    'id'              => $product->id,
                    'title'           => $product->title,
                    'images'          => $product->images,
                    'price'           => $product->price,
                    'type'            => $product->type,
                    'bid'             => $product->bid,
                    'country'         => $product->country,
                    'city'            => $product->city,
                    'category_id'     => $product->category_id,
                    'sub_category_id' => $product->sub_category_id,
                    'created_at'      => $product->created_at,
                    'highest_bid'     => $product->highest_bid,
                    'first_image'     => $product->first_image,
                    'bookmark'        => BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists(),
                ];
            });

        if (request()->has('type') && request()->type == 'auction') {
            $products->where('type', 'auction');
        } else {
            $products->where('type', 'sale');
        }

        $products = $products->get();

        return $this->success([
            'category' => [
                'id'            => $category->id,
                'title'         => $category->title,
                'slug'          => $category->slug,
                'image'         => $category->image,
                'subcategories' => $category->subcategories()->select(['id', 'title', 'slug'])->get(),
            ],
            'products' => $products,
        ], $category->title . ' Products Retrieved Successfully');
    }

    /**
     * Get Sub Category Wise Product
     * @param SubCategory $subCategory
     * @return \Illuminate\Http\Response
     */
    public function subCategoryByProducts(SubCategory $subCategory, Request $request)
    {
        $products = Product::where('status', 'active')
            ->where('sub_category_id', $subCategory->id)
            ->with(['bids', 'category', 'subcategory', 'bookmarks'])
            ->orderBy('created_at', 'desc')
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
                'sub_category_id',
                'created_at',
            ])
            ->limit(10);

        if (request()->has('type') && request()->type == 'auction') {
            $products->where('type', 'auction');
        } else {
            $products->where('type', 'sale');
        }

        $products = $products->get();
        // Add Bookmark Column
        $products->each(function ($product) {
            $product->bookmark    = BookMark::where('product_id', $product->id)->where('user_id', auth()->id())->exists();
            $product->highest_bid = $product->highest_bid;
            return $product;
        });

        return $this->success([
            'products' => $products,
        ], $subCategory->title . ' Products Retrieved Successfully');
    }

}
