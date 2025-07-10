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
        // Exist Check
        $pr = Product::where('slug', Str::slug($request->title))->first();
        if ($pr) {
            return $this->error('Product already exist');
        }

        $product = $this->mapProductFormData($request);
        return $this->productInterface->createProduct($product);
    }

    public function updateProduct($id, $request)
    {
        $product = $this->mapProductFormData($request);
        return $this->productInterface->updateProduct($id, $product);
    }

    /**
     * Function: Map Product Data
     * @param $request
     */
    public function mapProductFormData($request)
    {
        // Image Handeling
        $imgUrl = [];
        if ($request->hasFile('images')) {
            foreach ($request->images as $key => $image) {
                if ($image) {
                    $imgUrl[] = Helper::fileUpload($image, 'product/' . Str::slug($request->title), time() . $key);
                }
            }
        }

        $vali = [
<<<<<<< HEAD
            'user_id'            => auth()->user()->id,
            'title'              => $request->title,
            'slug'               => Str::slug($request->title),
            'images'             => $imgUrl,
            'description'        => $request->description,
            'category_id'        => $request->category_id,
            'sub_category_id'    => $request->subcategory_id,
            'country'            => $request->country,
            'city'               => $request->city,
            'address'            => $request->address,
            'type'               => $request->type,
            'ship_within'        => $request->ship_within,
            'product_prop_title' => $request->product_prop_title,
            'product_prop_value' => $request->product_prop_value,
=======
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
>>>>>>> 0feb4335c322163e9c0b48774f23303a848948a9
        ];

        if ($request->type == 'auction') {
            $vali['starting_price'] = $request->starting_price;
            $vali['auction_end_at'] = $request->auction_end_at;
        } else {
<<<<<<< HEAD
            $vali['price']      = $request->price;
=======
            $vali['price'] = $request->price;
>>>>>>> 0feb4335c322163e9c0b48774f23303a848948a9
            $vali['care_guide'] = $request->care_guide;
        }

        return $vali;
    }
}

