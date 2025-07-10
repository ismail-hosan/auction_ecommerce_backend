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

    public function createProduct($product, $productProp)
    {
        DB::beginTransaction();
        try {
            $product = Product::create($product);
            foreach ($productProp['title'] as $key => $prop) {
                $property = new ProductProperty();
                $property->product_id = $product->id;
                $property->title = $prop;
                $property->value = $productProp['value'][$key];
                $property->save();
            }
            DB::commit();
            return $product;
        } catch (Exception $e) {
            DB::rollBack();
            return [];
        }

    }


    public function updateProduct($id, $productData)
    {
        $product = Product::where('user_id', auth()->user()->id)
            ->where('id', $id)
            ->first();

        if (!$product) {
            return null;
        }

        // Remove fields that shouldn't be updated
        $productData = Arr::except($productData, [
            'type',
            'price',
            'starting_price',
            'auction_end_at',
            'care_guide'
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

        if (isset($productData['product_prop_title'])) {
            ProductProperty::where('product_id', $product->id)->delete();

            foreach ($productData['product_prop_title'] as $key => $prop) {
                ProductProperty::create([
                    'product_id' => $product->id,
                    'title' => $prop,
                    'value' => $productData['product_prop_value'][$key] ?? null
                ]);
            }
        }

        return $product;
    }
}
