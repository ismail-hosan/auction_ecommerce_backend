<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    use apiresponse;
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return $this->error([], 'Unauthorized', 401);
        }
        $cart = Cart::where('user_id', Auth::id())
            ->where('is_active', true)
            ->with('cartItems.product')
            ->firstOrCreate(['user_id' => Auth::id()]);
        return $this->success($cart, 'Cart fetched successfully', 200);
    }

    public function addItem(Request $request)
    {
        if (!Auth::check()) {
            return $this->error([], 'Unauthorized', 401);
        }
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
            return $this->error([], 'Cannot add auction product to cart', 422);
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

        return $this->success($cartItem, 'Item added to cart successfully', 201);
    }

    public function removeItem(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            return $this->error([], 'Unauthorized', 401);
        }
        $cartItem->delete();
        $cart = $cartItem->cart;
        $cart->update(['total_amount' => $cart->cartItems()->sum('subtotal')]);
        return $this->success($cart->load('cartItems.product'), 'Item removed from cart successfully', 200);
    }
}
