<?php
namespace App\Services;

use App\Helper\Helper;
use App\Interfaces\ProductInterface;
use Illuminate\Support\Str;

class ProductService
{
    public $productInterface;
    /**
     * Create a new class instance.
     */
    public function __construct(ProductInterface $productInterface)
    {
        $this->productInterface = $productInterface;
    }

    /**
     * Fatch all Of products
     */
    public function getProducts()
    {
        return $this->productInterface->getProducts();
    }

    /**
     * Function: Save Product
     * @param $request
     */
    public function createProduct($request)
    {

        $product = $this->mapProductFormData($request);

        return $this->productInterface->createProduct($product);
    }

    /**
     * Function: Map Product Data
     * @param $request
     */
    public function mapProductFormData($request)
    {
        // Image Handeling
        $imgUrl = [];
        foreach ($request->images as $key => $image) {
            if ($image) {
                $imgUrl[] = Helper::fileUpload($image, 'product/' . auth()->user()->name, time() . $key);
            }
        }

        // End Date Calculate
        if ($request->type == 'auction') {
            $request->merge([
                'auction_end_at' => now()->addDays($request->ship_within),
            ]);
        }

        return [
            'user_id'        => auth()->userId(),
            'title'          => $request->title,
            'slug'           => Str::slug($request->title),
            'images'         => $imgUrl,
            'description'    => $request->description,
            'category_id'    => $request->category_id,
            'country'        => $request->country,
            'city'           => $request->city,
            'address'        => $request->address,
            'stock'          => $request->stock,
            'type'           => $request->type,
            'ship_within'    => $request->ship_within,
            'price'          => $request->price,
            'starting_price' => $request->starting_price,
            'auction_end_at' => $request->auction_end_at,
        ];
    }
}
