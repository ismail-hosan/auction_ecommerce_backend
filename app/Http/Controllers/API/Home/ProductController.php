<?php
namespace App\Http\Controllers\API\Home;

use App\Models\Product;
use App\Models\SubCategory;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use App\Models\ProductProperty;
use App\Http\Controllers\Controller;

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
                'images',
                'price',
                'type',
                'bid',
                'country',
                'city',
            ])
            ->paginate(12);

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
     * @praram $id
     * @return \Illuminate\Http\Response
     */
    public function details($id)
    {
        $product = Product::with(['bids', 'properties'])->find($id);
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

        $products->transform(function ($product) {
            $product->highest_bid = $product->highest_bid;
            $product->first_image = $product->images[0] ?? null;
            return $product;
        });

        return $this->success($products, 'Products List', 200);
    }


}
