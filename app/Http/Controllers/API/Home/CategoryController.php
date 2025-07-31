<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\BookMark;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request; // Correct import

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