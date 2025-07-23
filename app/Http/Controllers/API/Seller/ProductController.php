<?php

namespace App\Http\Controllers\API\Seller;

use App\Models\Product;
use App\Models\ProductProperty;
use App\Traits\apiresponse;
use Illuminate\Support\Str;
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
        // Exist Check
        $pr = Product::where('slug', Str::slug($request->title))->first();
        if ($pr) {
            return $this->error([], 'Product already exist', 500);
        }

        $product = $this->productService->createProduct($request);
        if (!$product) {
            return $this->error([], 'Product not created', 500);
        }
        if (empty($product)) {
            return $this->error([], 'Product not created', 500);
        }
        if ($product->errors) {
            return $this->error($product->errors);
        }
        return $this->success($product, 'Product created successfully');
    }

    public function update(ProductUpdateRequest $request, $id)
    {
        $existingProduct = Product::where('user_id', auth()->user()->id)
            ->where('id', $id)
            ->first();

        if (!$existingProduct) {
            return $this->error([], 'Product not found', 404);
        }

        $product = $this->productService->updateProduct($id, $request);

        if (!$product) {
            return $this->error([], 'Product not updated', 500);
        }

        return $this->success($product, 'Product updated successfully');
    }

    public function propertys()
    {
        $propertys = ProductProperty::select(['id', 'title'])
            ->get()
            ->unique('title') 
            ->values(); 

        return $this->success($propertys, 'Product Properties', 200);
    }

    public function titlePropertys($title)
    {
        $propertys = ProductProperty::select(['value'])->where('title', $title)->get()->unique('value')->values(); 

        return $this->success($propertys, 'Product Properties', 200);
    }
}
