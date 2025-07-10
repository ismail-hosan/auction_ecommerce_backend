<?php

namespace App\Http\Controllers\API\Seller;

use App\Traits\apiresponse;
use Illuminate\Http\Request;
use App\Services\ProductService;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;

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
        $product = $this->productService->getProducts();
        return $this->success($product, 'Products fetched successfully');
    }

    /**
     * Create a new resource.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ProductRequest $request)
    {
        $product = $this->productService->createProduct($request);
        if (!$product) {
            return $this->error('Product not created');
        }
        if ($product->errors) {
            return $this->error($product->errors);
        }
        return $this->success($product, 'Product created successfully');
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        $product = $this->productService->updateProduct($id, $request);
        if (!$product) {
            return $this->error('Product not updated');
        }
        return $this->success($product, 'Product updated successfully');
    }
}


