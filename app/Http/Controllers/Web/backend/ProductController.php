<?php

namespace App\Http\Controllers\Web\backend;

use Exception;
use App\Models\User;
use App\Helper\Helper;
use App\Models\Product;
use App\Models\Category;
use App\Traits\apiresponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Http\Requests\CategoryRequest;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
        use apiresponse;
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Product::with(['user', 'category', 'winner'])->latest();
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    $firstImage = $data->images ? asset($data->images[0]) : asset('backend/app-assets/images/elements/homepod.png');
                    return '<img src="' . $firstImage . '" class="img-fluid" width="50" height="50">';
                })
                ->addColumn('category', function ($data) {
                    return $data->category ? $data->category->title : 'N/A';
                })
                ->addColumn('user', function ($data) {
                    return $data->user ? $data->user->name : 'N/A';
                })
                ->addColumn('type', function ($data) {
                    return ucfirst($data->type);
                })
                ->addColumn('price', function ($data) {
                    return $data->type === 'auction' 
                        ? 'Start: $'.number_format($data->starting_price, 2)
                        : '$'.number_format($data->price, 2);
                })
                // ->addColumn('status', function ($data) {
                //     $status = $data->status;
                //     return '<div class="form-check form-switch">
                //                 <input class="form-check-input" onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" ' . ($status == 'active' ? 'checked' : '') . '>
                //             </div>';
                // })
                ->addColumn('auction_end', function ($data) {
                    // Fix: Convert string to Carbon instance if needed
                    $endDate = $data->auction_end_at;
                    if ($data->type === 'auction' && $endDate) {
                        try {
                            $date = is_string($endDate) ? \Carbon\Carbon::parse($endDate) : $endDate;
                            return $date->format('Y-m-d H:i');
                        } catch (\Exception $e) {
                            return 'Invalid Date';
                        }
                    }
                    return 'N/A';
                })
                ->addColumn('bulk_check', function ($data) {
                    return '<input type="checkbox" class="select_data" value="'.$data->id.'">';
                })
                // ->addColumn('action', function ($data) {
                //     $viewRoute = route('admin.product.edit', ['product' => $data->id]);
                //     return '<div>
                //         <a class="btn btn-sm btn-primary" href="' . $viewRoute . '">
                //             <i class="fa-solid fa-pen"></i>
                //         </a>
                //         <button type="button" onclick="showDeleteAlert(' . $data->id . ')" class="btn btn-sm btn-danger">
                //             <i class="fa-regular fa-trash-can"></i>
                //         </button>
                //     </div>';
                // })
                ->rawColumns(['bulk_check', 'image', 'status', 'action'])
                ->make(true);
        }

        return view('backend.layout.product.index');
    }

    /**
     * Store a newly created resource in storage.
     * @return View
     */
    public function create()
    {
        $categories = Category::all(); // Assuming you have a Category model
        $users = User::all(); // Assuming you need to select a user
        return view('backend.layout.product.create', compact('categories', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(Request $request)
{
            $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'description' => 'required|string',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Added webp and made more flexible
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'type' => 'required|in:regular,auction',
            'price' => 'required_if:type,regular|nullable|numeric|min:0',
            'starting_price' => 'required_if:type,auction|nullable|numeric|min:0',
            'auction_end_at' => 'required_if:type,auction|nullable|date|after:now',
            'ship_within' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $product = new Product();
            $product->title = $request->title;
            $product->slug = Str::slug($request->title) ?? Str::random(10); // Fallback for slug
            $product->description = $request->description;
            $product->user_id = $request->user_id;
            $product->category_id = $request->category_id;
            $product->country = $request->country;
            $product->city = $request->city;
            $product->address = $request->address;
            $product->stock = $request->stock;
            $product->type = $request->type;
            $product->ship_within = $request->ship_within;
            $product->status = $request->status;
            
            // Handle different product types
            if ($request->type === 'regular') {
                $product->price = $request->price;
                $product->starting_price = null;
                $product->auction_end_at = null;
            } else {
                $product->starting_price = $request->starting_price;
                $product->auction_end_at = $request->auction_end_at;
                $product->price = null;
            }

            // Handle image uploads
            if ($request->hasFile('images')) {
                $uploadedImages = [];
                foreach ($request->file('images') as $image) {
                    if ($image->isValid()) {
                        $uploadedImages[] = Helper::fileUpload($image, 'products', Str::slug($request->title) ?? Str::random(10));
                    }
                }
                
                if (empty($uploadedImages)) {
                    throw new Exception('At least one valid image is required');
                }
                
                $product->images = $uploadedImages;
            }

            $product->save();

            return redirect()->route('admin.product.index')->with('success', 'Product created successfully');
        } catch (Exception $exception) {
            return redirect()->back()
                ->with('error', $exception->getMessage())
                ->withInput()
                ->withErrors(['exception' => $exception->getMessage()]);
        }
    }


    /**
     * Edit the specified resource in storage.
     * @return View
     */
    public function edit(Product $product)
    {
        // $this->authorize('update', $product);
        $categories = Category::all();
        $users = User::all();
        
        return view('backend.layout.product.edit', compact('product', 'categories', 'users'));
    }

    /**
     * Update the specified resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @param  Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Product $product)
    {
        // $this->authorize('update', $product);
        $request->validate([
            'title' => 'required|string|max:255|unique:products,title,'.$product->id,
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'required|exists:users,id',
            'description' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'type' => 'required|in:regular,auction',
            'price' => 'required_if:type,regular|numeric|min:0|nullable',
            // 'starting_price' => 'required_if:type,auction|numeric|min:0|nullable',
            // 'auction_end_at' => 'required_if:type,auction|date|after:now|nullable',
            'ship_within' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            $product->title = $request->title;
            $product->slug = Str::slug($request->title);
            $product->description = $request->description;
            $product->user_id = $request->user_id;
            $product->category_id = $request->category_id;
            $product->country = $request->country;
            $product->city = $request->city;
            $product->address = $request->address;
            $product->stock = $request->stock;
            $product->type = $request->type;
            $product->ship_within = $request->ship_within;
            $product->status = $request->status;
            
            // if ($request->type === 'regular') {
            //     $product->price = $request->price;
            //     $product->starting_price = null;
            //     $product->auction_end_at = null;
            // } else {
            //     $product->price = null;
            //     $product->starting_price = $request->starting_price;
            //     $product->auction_end_at = $request->auction_end_at;
            // }

            // Only update images if new ones are uploaded
            if ($request->hasFile('images')) {
                // Delete old images
                if ($product->images) {
                    foreach ($product->images as $image) {
                        if (File::exists(public_path($image))) {
                            File::delete(public_path($image));
                        }
                    }
                }
                
                $uploadedImages = [];
                foreach ($request->file('images') as $image) {
                    $uploadedImages[] = Helper::fileUpload($image, 'products', Str::slug($request->title));
                }
                $product->images = $uploadedImages;
            }

            $product->save();

            return redirect()->route('admin.product.index')->with('success', 'Product updated successfully');
        } catch (Exception $exception) {
            return redirect()->back()
                ->with('error', $exception->getMessage())
                ->withInput();
        }
    }

    /**
     * Change the status of the specified resource.
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse
    {
        $data = Product::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param  Product  $product
     * @return JsonResponse
     */
    public function destroy(Product $product)
    {
        // $this->authorize('delete', $product);
        try {
            // Delete all images
            if ($product->images) {
                foreach ($product->images as $image) {
                    if (File::exists(public_path($image))) {
                        File::delete(public_path($image));
                    }
                }
            }
            
            $product->delete();
            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Bulk delete products
     * @param  Request  $request
     * @return JsonResponse
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id'
        ]);

        try {
            $products = Product::whereIn('id', $request->ids)->get();

            // Delete associated images
            foreach ($products as $product) {
                if ($product->images) {
                    foreach ($product->images as $image) {
                        if (File::exists(public_path($image))) {
                            File::delete(public_path($image));
                        }
                    }
                }
            }
            
            Product::destroy($request->ids);

            return response()->json([
                'success' => true,
                'message' => 'Products deleted successfully',
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ]);
        }
    }
}
