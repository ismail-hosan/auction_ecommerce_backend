<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Traits\apiresponse;

class OrderController extends Controller
{
    use apiresponse;
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.product', 'user'])
            ->paginate(12);

        return $this->success($orders, 'Orders List', 200);
    }

    public function buyingOrders(Request $request)
    {
        // Get orders where the authenticated user is the buyer
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        $orders = Order::where('user_id', auth()->id())
            ->with(['orderItems.product', 'user'])
            ->paginate(12);

        return $this->success($orders, 'Buying Order List', 200);
    }

    public function sellingOrders(Request $request)
    {
        // Get orders where the authenticated user is the creator of the products in the order items
        if (!auth()->check()) {
            return $this->error([], 'Unauthorized', 401);
        }

        $orders = Order::whereHas('orderItems.product', function ($query) {
            $query->where('user_id', auth()->id());
        })
            ->with([
                'orderItems.product' => function ($query) {
                    $query->where('user_id', auth()->id());
                },
                'user'
            ])
            ->paginate(12);

        return $this->success($orders, 'Selling Order List', 200);
    }



    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'shipping_address' => 'required|array',
            'shipping_address.street' => 'required|string',
            'shipping_address.city' => 'required|string',
            'shipping_address.country' => 'required|string',
            'shipping_address.postal_code' => 'required|string',
        ]);

        // Fetch cart for the authenticated user
        $cart = Cart::where('user_id', auth()->id())
            ->where('id', $request->cart_id)
            ->with('cartItems.product') // Include product for stock validation
            ->firstOrFail();

        // Check if cart has items
        if ($cart->cartItems->isEmpty()) {
            return $this->error([], 'Cart is empty', 422);
        }

        // Validate stock
        foreach ($cart->cartItems as $cartItem) {
            if ($cartItem->product->stock < $cartItem->quantity) {
                return $this->error([], 'Insufficient stock', 403);
            }
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'cart_id' => $cart->id,
            'order_number' => Str::uuid(),
            'total_amount' => $cart->total_amount,
            'currency' => $cart->currency,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
            'ordered_at' => now(),
        ]);

        // Create order items and update stock
        foreach ($cart->cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->unit_price,
                'subtotal' => $cartItem->subtotal,
                'attributes' => $cartItem->attributes,
            ]);
            // Update product stock
            $cartItem->product->decrement('stock', $cartItem->quantity);
        }

        // Deactivate cart
        $cart->update(['is_active' => false]);

        return $this->success($order->load('orderItems'), 201);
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
        // If no valid fields are provided, return an error
        if (empty($updateData)) {
            return $this->error([], 'No valid fields provided for update', 422);
        }

        // If either company_name or tracking_number is provided, set status to 'shipping'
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

        $order->update(['status' => 'confirmed']);

        return $this->success($order->fresh(), 'Order confirmed successfully', 200);
    }
}