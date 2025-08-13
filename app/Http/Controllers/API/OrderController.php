<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Traits\apiresponse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\PaymentIntent;


class OrderController extends Controller
{
    use apiresponse;


    public function index(Request $request)
    {
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        // Fetch all orders with their order items and products
        $orders = Order::with(['orderItems.product', 'user'])
            ->latest()
            ->get();

        return $this->success($orders, 'Orders retrieved successfully', 200);
    }

    public function buyingOrders(Request $request)
    {
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.product', 'user'])
            ->orderBy('created_at','desc')
            ->paginate(12);

        return $this->success($orders, 'Buying Order List', 200);
    }

    public function sellingOrders(Request $request)
    {
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        $orders = Order::whereHas('orderItems.product', function ($query) {
            $query->where('user_id', auth()->id());
        })
            ->with(['orderItems.product' => function ($query) {
                $query->where('user_id', auth()->id());
            }])
            ->get();

        return $this->success($orders, 'Orders retrieved successfully', 200);
    }

    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'shipping_address' => 'required|array',
            'shipping_address.street' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.country' => 'required|string',
            'shipping_address.postal_code' => 'required|string',
            'attributes' => 'nullable|array', // Optional attributes for the item
        ]);

        // Fetch authenticated user
        $user = auth()->user();
        if (!$user) {
            return $this->error([], 'Unauthorized', 401);
        }

        // Fetch product and validate stock
        $product = Product::find($request->product_id);
        if (!$product) {
            return $this->error([], "Product ID {$request->product_id} not found", 404);
        }

        // Calculate total amount
        $totalAmount = $product->price * $request->quantity;
        $currency = 'USD'; // Default currency, adjust as needed or fetch from config

        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => Str::uuid(),
            'total_amount' => $totalAmount,
            'currency' => $currency,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address, // Store as JSON
            'ordered_at' => now(),
        ]);

        // Create order item and update stock
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $request->product_id,
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price * $request->quantity,
            'attributes' => $request->attributes,
        ]);
        // Deactivate cart
        return $this->success($order->load('orderItems'), 'Order created successfully', 201);
    }

    public function update(Request $request, Order $order)
    {
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        $isBuyer = $order->user_id === auth()->id();
        $isSeller = $order->orderItems()->whereHas('product', function ($query) {
            $query->where('user_id', auth()->id());
        })->exists();

        if (!$isBuyer && !$isSeller) {
            return $this->error([], 'Unauthorized to update this order', 403);
        }

        $request->validate([
            'company_name' => 'sometimes|string|max:255',
            'tracking_number' => 'sometimes|string|max:255',
        ]);

        $updateData = $request->only(['company_name', 'tracking_number']);
        if (empty($updateData)) {
            return $this->error([], 'No valid fields provided for update', 422);
        }

        if ($request->has('company_name') || $request->has('tracking_number')) {
            $updateData['status'] = 'shipping';
        }

        $order->update($updateData);

        return $this->success($order, 'Order updated successfully', 200);
    }

    public function confirmOrder(Request $request, Order $order)
    {
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        if ($order->user_id !== auth()->id()) {
            return $this->error([], 'Unauthorized to confirm this order', 403);
        }

        if ($order->status !== 'shipping') {
            return $this->error([], 'Order must be in shipping status to confirm', 422);
        }

        if ($order->status === 'complited') {
            return $this->error([], 'Order already confirmed', 422);
        }

        try {
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

            $payment = Payment::find($order->payment->id);

            $paymentIntent = \Stripe\PaymentIntent::retrieve($payment->transaction_id);
            $paymentIntent->capture();

            $payment->status = 'captured';
            $payment->save();
        } catch (\Throwable $th) {
            Log::error($th->getMessage());
            return $this->error([], [$th->getMessage()], 500);
        }

        $order->update(['status' => 'complited']);

        return $this->success($order->fresh(), 'Order confirmed successfully', 200);
    }
}
