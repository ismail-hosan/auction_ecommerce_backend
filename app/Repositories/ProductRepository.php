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
        $products = Product::where('user_id', auth()->user()->id)
                          ->where('status', 'active')
                          ->get();
        return $products;
    }

    public function createProduct($product)
    {
        return Product::create($product);
    }

    public function updateProduct($id, $productData)
    {
        $product = Product::where('user_id', auth()->user()->id)
                         ->where('id', $id)
                         ->first();

        if (!$product) {
            return null;
        }

        // Handle image updates - merge new images with existing ones if needed
        if (isset($productData['images'])) {
            $existingImages = $product->images ?? [];
            $newImages = $productData['images'];
            $productData['images'] = array_merge($existingImages, $newImages);
        }

        $product->update($productData);
        return $product;
    }
}
