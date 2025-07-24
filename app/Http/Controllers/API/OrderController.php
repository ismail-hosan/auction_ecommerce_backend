<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'shipping_address' => 'required|array',
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->where('id', $request->cart_id)
            ->with('cartItems')
            ->firstOrFail();

        $order = Order::create([
            'user_id' => auth()->id(),
            'cart_id' => $cart->id,
            'order_number' => Str::uuid(),
            'total_amount' => $cart->total_amount,
            'currency' => $cart->currency,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address,
        ]);

        foreach ($cart->cartItems as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->unit_price,
                'subtotal' => $cartItem->subtotal,
                'attributes' => $cartItem->attributes,
            ]);
        }

        $cart->update(['is_active' => false]);

        return response()->json($order->load('orderItems'), 201);
    }
}