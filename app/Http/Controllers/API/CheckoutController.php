<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductBid;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CheckoutController extends Controller
{
    use apiresponse;
    public function __construct()
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bid_id' => 'required|exists:product_bids,id',
            'payment_method' => 'required|string|in:stripe', // Assuming Stripe for now
            'transaction_id' => 'nullable|string', // May not be needed for Stripe Checkout
        ]);

        if ($validator->fails()) {
            return $this->error([], [$validator->errors()->first()], 422);
        }

        $bid = ProductBid::find($request->bid_id);

        if (!$bid) {
            return $this->error([], "Bid not found", 404);
        }

        if ($bid->user_id !== auth()->id()) {
            return $this->error([], "You are not the owner of this bid.", 403);
        }

        if (!$bid->is_winner) {
            return $this->error([], "You are not the winning bidder for this product.", 403);
        }

        $check = $this->checkauction($bid->product_id);
        if (!$check['success']) {
            return $this->error([], $check['message'], 400);
        }

        $existingPayment = Payment::where('product_bid_id', $bid->id)
            ->where('user_id', auth()->id())
            ->where('payment_method', 'stripe')
            ->where('status', 'completed')
            ->first();
 

        if ($existingPayment) {
            return $this->error([], "Payment has already been made for this bid.", 409);
        }

        $product = $bid->product;
        $seller = $product->user;

        if (!$seller->stripe_account_id) {
            return $this->error([], "Seller is not connected to Stripe.", 400);
        }

        try {
            // Step 1: Create the payment record first
            $payment = Payment::create([
                'product_bid_id' => $bid->id,
                'user_id' => auth()->id(),
                'amount' => $bid->amount,
                'payment_method' => 'stripe',
                'status' => 'pending',
            ]);

            // Step 2: Create the Stripe Checkout session
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Winning bid for: ' . $product->name,
                        ],
                        'unit_amount' => intval($bid->amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'payment_intent_data' => [
                    'application_fee_amount' => intval($bid->amount * 100 * 0.10), // 10% platform fee
                    'transfer_data' => [
                        'destination' => $seller->stripe_account_id,
                    ],
                ],
                'customer_email' => auth()->user()->email,
                'success_url' => route('onboading.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('onboading.payment.error'),
                'metadata' => [
                    'payment_id' => $payment->id,
                    'product_bid_id' => $bid->id,
                    'user_id' => auth()->id(),
                ],
            ]);

            return $this->success(['checkout_url' => $session->url], "Stripe Checkout Session created.");
        } catch (\Exception $e) {
            return $this->error([], "Stripe Error: " . $e->getMessage(), 500);
        }
    }

    private function checkauction($productId)
    {
        // Example logic (customize this)
        $product = Product::find($productId);

        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }

        if ($product->auction_end_at && now()->lessThan($product->auction_end_at)) {
            return ['success' => false, 'message' => 'Auction has not ended yet'];
        }

        return ['success' => true];
    }

    public function success1()
    {
        return $this->success([], "Payment successful.", 200);
    }

    public function error1()
    {
        return $this->error([], "Payment failed.", 400);
    }
}
