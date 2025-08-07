<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Notifications\NotifyProductUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Stripe\Checkout\Session;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        // Verify webhook signature (recommended for security)
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );
        } catch (\Exception $e) {
            return response()->json(['error' => 'Webhook error: ' . $e->getMessage()], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            $payment = Payment::findOrFail($session->metadata->payment_id);
            $payment->update([
                'status' => 'completed',
                'transaction_id' => $session->payment_intent,
            ]);

            $productType = $session->metadata->type; // 'auction' or 'checkout' (sale)
            $product = null;

            if ($productType === 'auction') {
                $bid = \App\Models\ProductBid::findOrFail($session->metadata->product_bid_id);
                $product = $bid->product;
            } elseif ($productType === 'checkout') {
                $items = json_decode($session->metadata->items, true);
                $productId = $items[0]['product_id']; // Assuming single product for simplicity
                $product = Product::findOrFail($productId);
                $productType = 'sale'; // Map 'checkout' to 'sale'
            }

            // Send notification to the user
            $user = \App\Models\User::findOrFail($session->metadata->user_id);
            Notification::send(
                $user,
                new NotifyProductUser($payment, $productType, $product)
            );
        }

        return response()->json(['status' => 'success'], 200);
    }
}