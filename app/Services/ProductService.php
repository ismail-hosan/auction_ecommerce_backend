<?php
namespace App\Services;

use App\Helper\Helper;
use App\Interfaces\ProductInterface;
use App\Models\Product;
use App\Traits\apiresponse;
use Illuminate\Support\Str;

class ProductService
{
    use apiresponse;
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
    // Validate and get data
    $validated = $request->validated();

    // Check if product already exists
    $pr = Product::where('slug', Str::slug($validated['title']))->first();
    if ($pr) {
        return $this->error([], 'Product already exists', 500);
    }

    // Map product data
    $productData = $this->mapProductFormData($request);

    // Prepare product properties
    $productProp = [
        'title' => $validated['product_prop_title'] ?? [],
        'value' => $validated['product_prop_value'] ?? [],
    ];

    // Call repository to create product
    $product = $this->productInterface->createProduct($productData, $productProp);

    $product = $this->mapProductFormData($request);
        

    if (empty($product)) {
        return $this->error([], 'Product creation failed', 500);
    }

    return $product;
}

    public function updateProduct($id, $request)
{
    $productData = $request->validated();

    if ($request->hasFile('images')) {
        $imgUrl = [];
        foreach ($request->file('images') as $key => $image) {
            if ($image->isValid()) {
                $imgUrl[] = Helper::fileUpload(
                    $image,
                    'product/' . Str::slug($request->title ?? Product::find($id)->title),
                    time() . $key
                );
            }
        }
        $productData['images'] = $imgUrl;
    }

    $product = $this->productInterface->updateProduct($id, $productData);

    if (!$product) {
        return $this->error([], 'Product not found or update failed', 500);
    }

    return $product;
}

    /**
     * Function: Map Product Data
     * @param $request
     */
public function mapProductFormData($request)
{
    // Image Handling
    $imgUrl = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $key => $image) {
            if ($image->isValid()) {
                $imgUrl[] = Helper::fileUpload(
                    $image,
                    'product/' . Str::slug($request->title),
                    time() . $key
                );
            }
        }
    }

    $vali = [
        'user_id' => auth()->user()->id,
        'title' => $request->title,
        'slug' => Str::slug($request->title),
        'images' => $imgUrl,
        'description' => $request->description,
        'category_id' => $request->category_id,
        'sub_category_id' => $request->subcategory_id,
        'country' => $request->country,
        'city' => $request->city,
        'address' => $request->address,
        'type' => $request->type,
        'ship_within' => $request->ship_within,
        'product_prop_title' => $request->product_prop_title,
        'product_prop_value' => $request->product_prop_value,
    ];

    if ($request->type == 'sale') {
        $vali['price'] = $request->price;
        $vali['care_guide'] = $request->care_guide;
        $vali['starting_price'] = 0;
        $vali['auction_end_at'] = null; // Set to null instead of empty string
    } elseif ($request->type == 'auction') {
        $vali['price'] = 0;
        $vali['care_guide'] = null;
        $vali['starting_price'] = $request->starting_price;
        $vali['auction_end_at'] = $request->auction_end_at;
    }

    return $vali;
}
}

