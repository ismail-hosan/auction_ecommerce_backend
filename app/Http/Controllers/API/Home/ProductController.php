<?php
namespace App\Http\Controllers\API\Home;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductProperty;
use App\Traits\apiresponse;

class ProductController extends Controller
{
    use apiresponse;
    /**
     * Get the products list For shop page
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::where('status', 'active')->paginate(12);
        return $this->success($products, 'Products List', 200);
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

}
