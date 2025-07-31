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
            $productData['shipping_cost'] = $productData['shipping_cost'] ?? 0; // Default to 0

            // Validate type
            if (!isset($productData['type']) || !in_array($productData['type'], ['sale', 'auction'])) {
                $productData['type'] = 'sale'; // Default to sale if invalid
            }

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

        // Remove fields that shouldn't be updated, but allow type if provided
        $productData = Arr::except($productData, [
            'price',
            'starting_price',
            'auction_end_at',
        ]);

        // Handle type-specific fields
        if (isset($productData['type']) && in_array($productData['type'], ['sale', 'auction'])) {
            if ($productData['type'] === 'sale') {
                $productData['price'] = $productData['price'] ?? $product->price ?? 0;
                $productData['starting_price'] = 0;
                $productData['auction_end_at'] = null;
            } elseif ($productData['type'] === 'auction') {
                $productData['price'] = 0;
                $productData['starting_price'] = $productData['starting_price'] ?? $product->starting_price ?? 0;
                $productData['auction_end_at'] = $productData['auction_end_at'] ?? $product->auction_end_at;
            }
        }

        // Set default shipping_cost if not provided
        $productData['shipping_cost'] = $productData['shipping_cost'] ?? $product->shipping_cost;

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