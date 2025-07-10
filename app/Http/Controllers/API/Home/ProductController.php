<?php

namespace App\Http\Controllers\API\Home;

use App\Models\Product;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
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
        $products = Product::where('status', 'active')->get();
        return $this->success([], 'Products List', 200);
    }

}
