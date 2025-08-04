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
                    $product_type = $data->type ? ucfirst($data->type) : 'N/A';
                    $badgeClass = match (strtolower($product_type)) {
                        'sale' => 'badge bg-success',
                        'auction' => 'badge bg-primary',
                        default => 'badge bg-secondary',
                    };
                    return '<span class="' . $badgeClass . '">' . $product_type . '</span>';
                })
                ->addColumn('shipping_cost', function ($data) {
                    return '$' . number_format($data->price, 2);
                })
                ->addColumn('price', function ($data) {
                    return $data->type === 'auction'
                        ? 'Start: $' . number_format($data->starting_price, 2)
                        : '$' . number_format($data->price, 2);
                })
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
                ->rawColumns(['bulk_check', 'image', 'status', 'type', 'action'])
                ->make(true);
        }

        return view('backend.layout.product.index');
    }

}
