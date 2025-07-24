<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ProductBid;
use Illuminate\Http\Request;
use Stripe\Charge;
use Stripe\Stripe;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_bid_id' => 'nullable|exists:product_bids,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string', // e.g., stripe, paypal
            'stripe_token' => 'required_if:payment_method,stripe|string',
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $charge = Charge::create([
                'amount' => $request->amount * 100, // Stripe expects cents
                'currency' => 'usd',
                'source' => $request->stripe_token,
                'description' => 'Payment for bid or order',
            ]);

            $payment = Payment::create([
                'user_id' => auth()->id(),
                'product_bid_id' => $request->product_bid_id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $charge->id,
                'status' => 'completed',
            ]);

            // Update ProductBid or create Order if needed
            if ($request->product_bid_id) {
                $bid = ProductBid::findOrFail($request->product_bid_id);
                $bid->update(['status' => 'accepted']);
                $bid->product->update(['winner_id' => auth()->id()]);
            }

            return response()->json($payment, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
