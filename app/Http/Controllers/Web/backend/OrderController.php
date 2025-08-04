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
     * Display a listing of orders with DataTable support.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Order::with(['user', 'cart', 'orderItems.product', 'payment'])->latest();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user', function ($data) {
                    return $data->user ? $data->user->name : 'N/A';
                })
                ->addColumn('order_number', function ($data) {
                    return '<strong><i class="text-primary">' . $data->order_number . '</i></strong>';
                })
                ->addColumn('total_amount', function ($data) {
                    return '$' . number_format($data->total_amount, 2);
                })
                ->addColumn('shipping_address', function ($data) {
                    $address = $data->shipping_address;
                    return $address
                        ? ($address['street'] ?? '') . ', ' .
                        ($address['city'] ?? '') . ', ' .
                        ($address['country'] ?? '') . ' ' .
                        ($address['postal_code'] ?? '')
                        : 'N/A';
                })
                ->addColumn('ordered_at', function ($data) {
                    if ($data->ordered_at) {
                        $date = $data->ordered_at->setTimezone('America/New_York');
                        return 'Date: ' . $date->format('d, F, Y (l)') . '<br>' .
                            'Time: ' . $date->format('h:i A') . ' (America/New_York)';
                    }
                    return 'N/A';
                })
                ->addColumn('items_count', function ($data) {
                    return $data->orderItems->count();
                })
                ->addColumn('product_type', function ($data) {
                    $productType = $data->product_type ? ucfirst($data->product_type) : 'N/A';
                    $badgeClass = match (strtolower($productType)) {
                        'sale' => 'badge bg-success',
                        'auction' => 'badge bg-primary',
                        default => 'badge bg-secondary',
                    };
                    return '<span class="' . $badgeClass . '">' . $productType . '</span>';
                })
                ->addColumn('tax_amount', function ($data) {
                    return $data->tax_amount ? '$' . number_format($data->tax_amount, 2) : 'N/A';
                })
                ->addColumn('shipping_amount', function ($data) {
                    return $data->shipping_amount ? '$' . number_format($data->shipping_amount, 2) : 'N/A';
                })
                ->addColumn('platform_fee', function ($data) {
                    return $data->platform_fee ? '$' . number_format($data->platform_fee, 2) : 'N/A';
                })
                ->addColumn('seller_amount', function ($data) {
                    return $data->seller_amount ? '$' . number_format($data->seller_amount, 2) : 'N/A';
                })
                ->addColumn('status', function ($data) {
                    $status = ucfirst($data->status ?? 'unknown');
                    $badgeClass = match (strtolower($status)) {
                        'pending' => 'badge bg-warning text-dark',
                        'processing' => 'badge bg-info text-dark',
                        'shipped' => 'badge bg-primary',
                        'delivered' => 'badge bg-success',
                        'confirmed' => 'badge bg-success',
                        'cancelled' => 'badge bg-danger',
                        default => 'badge bg-secondary',
                    };
                    return '<span class="' . $badgeClass . '">' . $status . '</span>';
                })
                ->addColumn('action', function ($data) {
                    return '<a href="' . route('order.view', $data->id) . '" class="btn btn-sm btn-primary" title="View Order"><i class="fas fa-eye"></i></a>';
                })
                ->rawColumns(['status', 'product_type', 'action', 'order_number', 'ordered_at'])
                ->make(true);
        }

        return view('backend.layout.order.index');
    }

    /**
     * Display the specified order with payment details.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function view($id)
    {
        try {
            $order = Order::with(['user', 'cart', 'orderItems.product', 'orderItems.productBid', 'payment.user'])
                ->findOrFail($id);
            return view('backend.layout.order.view', compact('order'));
        } catch (Exception $e) {
            return redirect()->route('order.list')->with('error', 'Order not found.');
        }
    }
}