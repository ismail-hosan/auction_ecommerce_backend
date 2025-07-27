<?php
namespace App\Repositories;

use Exception;
use App\Models\Product;
use App\Traits\apiresponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Models\ProductProperty;
use Illuminate\Support\Facades\DB;
use App\Interfaces\ProductInterface;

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

    public function createProduct($productData, $productProp)
{
    DB::beginTransaction();
    try {
        // Ensure user_id is set
        $productData['user_id'] = auth()->user()->id;
        $productData['status'] = $productData['status'] ?? 'active';

        // Create product
        $product = Product::create($productData);

        // Handle product properties
        if (!empty($productProp['title']) && !empty($productProp['value'])) {
            foreach ($productProp['title'] as $key => $prop) {
                if (!empty($prop) && isset($productProp['value'][$key])) {
                    ProductProperty::create([
                        'product_id' => $product->id,
                        'title' => $prop,
                        'value' => $productProp['value'][$key],
                    ]);
                }
            }
        }

        DB::commit();
        return $product;
    } catch (Exception $e) {
        DB::rollBack();
        throw new Exception('Failed to create product: ' . $e->getMessage());
    }
}


    public function updateProduct($id, $productData)
{
    $product = Product::where('user_id', auth()->user()->id)
        ->where('id', $id)
        ->first();

    if (!$product) {
        throw new Exception('Product not found');
    }

    // Remove fields that shouldn't be updated
    $productData = Arr::except($productData, [
        'type',
        'price',
        'starting_price',
        'auction_end_at',
    ]);

    if (isset($productData['images'])) {
        $existingImages = $product->images ?? [];
        $newImages = $productData['images'];
        $productData['images'] = array_merge($existingImages, $newImages);
    }

    if (isset($productData['title'])) {
        $productData['slug'] = Str::slug($productData['title']);
    }

    $product->update($productData);

    if (isset($productData['product_prop_title']) && isset($productData['product_prop_value'])) {
        ProductProperty::where('product_id', $product->id)->delete();

        foreach ($productData['product_prop_title'] as $key => $prop) {
            if (!empty($prop) && isset($productData['product_prop_value'][$key])) {
                ProductProperty::create([
                    'product_id' => $product->id,
                    'title' => $prop,
                    'value' => $productData['product_prop_value'][$key],
                ]);
            }
        }
    }

    return $product;
}
}
