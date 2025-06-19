<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Interfaces\ProductInterface;
use App\Services\ProductService;
use App\Traits\apiresponse;

class ProductController extends Controller
{
    use apiresponse;
    public $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $product = $this->productInterface->getProducts();

        return $this->success($product, 'Products fetched successfully');
    }

    /**
     * Create a new resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        $product = $this->productInterface->createProduct($request);
        if (! $product) {
            return $this->error('Product not created');
        }
        return $this->success($product, 'Product created successfully');
    }
}
