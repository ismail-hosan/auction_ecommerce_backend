<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Stripe\Exception\CardException;
use Stripe\Exception\InvalidRequestException;
use App\Models\Payment;
use App\Models\ProductBid;
use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Charge;
use Stripe\Stripe;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NotifyProductUser;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_bid_id' => 'nullable|exists:product_bids,id',
            'order_id' => 'nullable|exists:orders,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'stripe_token' => 'required_if:payment_method,stripe|string',
        ]);

        if (!$request->product_bid_id && !$request->order_id) {
            return response()->json(['error' => 'Either product_bid_id or order_id is required'], 422);
        }
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $charge = Charge::create([
                'amount' => $request->amount * 100,
                'currency' => 'usd',
                'source' => $request->stripe_token,
                'description' => 'Payment for bid or order',
            ]);

            $payment = Payment::create([
                'user_id' => auth()->id(),
                'product_bid_id' => $request->product_bid_id,
                'order_id' => $request->order_id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $charge->id,
                'status' => 'completed',
            ]);

            if ($request->product_bid_id) {
                $bid = ProductBid::findOrFail($request->product_bid_id);
                $bid->update(['status' => 'accepted']);
                $bid->product->update(['winner_id' => auth()->id()]);

                // Send notification for auction product
                Notification::send(
                    auth()->user(),
                    new NotifyProductUser($payment, 'auction', $bid->product)
                );
            }

            if ($request->order_id) {
                $order = Order::findOrFail($request->order_id);
                $order->update(['payment_id' => $payment->id, 'status' => 'processing']);

                // Send notification for sale product
                $product = $order->product;
                Notification::send(
                    auth()->user(),
                    new NotifyProductUser($payment, 'sale', $product)
                );
            }

            return response()->json($payment, 201);
        } catch (CardException $e) {
            return response()->json(['error' => 'Card error: ' . $e->getMessage()], 422);
        } catch (InvalidRequestException $e) {
            return response()->json(['error' => 'Invalid request: ' . $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment failed: ' . $e->getMessage()], 422);
        }
    }
}
