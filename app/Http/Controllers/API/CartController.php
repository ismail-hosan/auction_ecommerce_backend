<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())
                    ->where('is_active', true)
                    ->with('cartItems.product')
                    ->firstOrCreate(['user_id' => Auth::id()]);
        return response()->json($cart);
    }

    public function addItem(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'attributes' => 'nullable|array',
        ]);

        $cart = Cart::where('user_id', Auth::id())
                    ->where('is_active', true)
                    ->firstOrCreate(['user_id' => Auth::id()]);

        $product = Product::findOrFail($request->product_id);
        if ($product->type === 'auction') {
            return response()->json(['error' => 'Cannot add auction product to cart'], 422);
        }

        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'unit_price' => $product->price,
            'subtotal' => $product->price * $request->quantity,
            'attributes' => $request->attributes,
        ]);

        $cart->update(['total_amount' => $cart->cartItems()->sum('subtotal')]);

        return response()->json($cart->load('cartItems.product'), 201);
    }
}
