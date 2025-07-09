<?php
namespace App\Repositories;

use App\Interfaces\ProductInterface;
use App\Models\Product;
use App\Traits\apiresponse;

class ProductRepository implements ProductInterface
{
    use apiresponse;
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getProducts()
    {
        $products = Product::where('user_id', auth()->user()->id)->where('status', 'active')->get();
        return $products;
    }

    public function createProduct($product)
    {
        return Product::create($product);
    }

    /**
     * 
     */
}
