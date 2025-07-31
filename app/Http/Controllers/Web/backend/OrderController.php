<?php

namespace App\Http\Controllers\Web\backend;

use Exception;
use App\Models\User;
use App\Helper\Helper;
use App\Models\Product;
use App\Models\Order;
use App\Traits\apiresponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    use apiresponse;
    /**
     * Display a listing of the resource.
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::with(['user', 'cart', 'orderItems.product'])->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user', function ($data) {
                    return $data->user ? $data->user->name : 'N/A';
                })
                ->addColumn('order_number', function ($data) {
                    return $data->order_number;
                })
                ->addColumn('total_amount', function ($data) {
                    return '$' . number_format($data->total_amount, 2);
                })
                ->addColumn('status', function ($data) {
                    return ucfirst($data->status);
                })
                ->addColumn('shipping_address', function ($data) {
                    $address = $data->shipping_address;
                    return $address ?
                        ($address['street'] ?? '') . ', ' .
                        ($address['city'] ?? '') . ', ' .
                        ($address['country'] ?? '') . ' ' .
                        ($address['postal_code'] ?? '') : 'N/A';
                })
                ->addColumn('ordered_at', function ($data) {
                    return $data->ordered_at ? $data->ordered_at->format('Y-m-d H:i') : 'N/A';
                })
                ->addColumn('items_count', function ($data) {
                    return $data->orderItems->count();
                })
                ->addColumn('action', function ($data) {
                    return '<a href="' . route('order.view', $data->id) . '" class="btn btn-sm btn-primary" title="View Order"><i class="fas fa-eye"></i></a>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('backend.layout.order.index');
    }

    /**
     * Display the specified order.
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function view($id)
    {
        $order = Order::with(['user', 'cart', 'orderItems.product', 'orderItems.productBid'])->findOrFail($id);
        return view('backend.layout.order.view', compact('order'));
    }

}
