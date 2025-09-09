<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Traits\apiresponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use apiresponse;
    public function index() 
    {
        $auth = auth()->user();
        $products = $auth->products()->get();
        return $this->success($products, 'Products List', 200);
    }
}
