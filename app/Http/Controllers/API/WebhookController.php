<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductBid;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Webhook;

class WebhookController extends Controller
{
    use apiresponse;
    protected $stripe;
    public function __construct()
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
    }


    public function handle(Request $request)
    {
        Log::info("Stripe webhook received");

        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');

        if (!$endpoint_secret) {
            Log::error('Stripe webhook secret not configured.');
            return response()->json(['error' => 'Webhook secret not set'], 500);
        }

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\UnexpectedValueException $e) {
            Log::error('Invalid payload', ['exception' => $e]);
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            Log::error('Invalid Stripe signature', ['exception' => $e]);
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;

                // Extract metadata
                $type            = $session->metadata->type ?? null;
                $paymentId       = $session->metadata->payment_id ?? null;
                $seller_id       = $session->metadata->seller_id ?? null;
                $userId          = $session->metadata->user_id ?? null;
                $bidAmount       = isset($session->metadata->bid_amount) ? floatval($session->metadata->bid_amount) : 0;
                $shipping        = isset($session->metadata->shipping) ? floatval($session->metadata->shipping) : 0;
                $taxAmount       = isset($session->metadata->tax_amount) ? floatval($session->metadata->tax_amount) : 0;
                $platformFee     = isset($session->metadata->platform_fee) ? floatval($session->metadata->platform_fee) : 0;
                $sellerAmount    = isset($session->metadata->seller_amount) ? floatval($session->metadata->seller_amount) : 0;

                if (!$type || !$paymentId) {
                    Log::warning('Missing type or payment_id in metadata.');
                    return response()->json(['error' => 'Missing metadata'], 400);
                }

                try {
                    $payment = Payment::find($paymentId);

                    if (!$payment || $payment->status === 'completed') {
                        Log::info("Payment already handled or not found.");
                        return response()->json(['status' => 'already_processed'], 200);
                    }

                    // Update payment
                    $payment->update([
                        'transaction_id' => $session->payment_intent,
                        'status'         => 'completed',
                    ]);

                    // Handle Sale Type
                    if ($type === 'checkout') {
                        $items = isset($session->metadata->items) ? json_decode($session->metadata->items, true) : [];

                        $order = Order::create([
                            'user_id'         => $userId,
                            'payment_id'      => $payment->id,
                            'order_number'    => 'ORD-' . strtoupper(Str::random(10)),
                            'total_amount'    => $payment->amount,
                            'currency'        => 'USD',
                            'status'          => 'confirmed',
                            'ordered_at'      => now(),
                            'product_type'    => 'sale',
                            'tax_amount'      => $taxAmount,
                            'shipping_amount' => $shipping,
                            'platform_fee'    => $platformFee,
                            'seller_amount'   => $sellerAmount,
                            'notes'           => 'Standard sale order',
                        ]);

                        $buyer = \App\Models\User::find($userId); // Get buyer only once

                        foreach ($items as $item) {
                            $product = Product::find($item['product_id']);
                            if (!$product) continue;

                            OrderItem::create([
                                'order_id'   => $order->id,
                                'product_id' => $product->id,
                                'quantity'   => $item['quantity'],
                                'unit_price' => $product->price,
                                'subtotal'   => $product->price * $item['quantity'],
                            ]);

                            $product->update(['status' => 'inactive']);
                            $seller = $product->user;

                            if ($seller && $buyer) {
                                $seller->notify(new \App\Notifications\SoldNotification($product, $buyer));
                            }
                        }

                        Log::info("✅ Sale order created. ID: {$order->id}");
                    }


                    // Handle Auction Type
                    elseif ($type === 'auction') {
                        $productBidId = $session->metadata->product_bid_id ?? null;
                        $productBid   = ProductBid::find($productBidId);
                        $product      = $productBid?->product;

                        $order = Order::create([
                            'user_id'         => $userId,
                            'payment_id'      => $payment->id,
                            'order_number'    => 'ORD-' . strtoupper(Str::random(10)),
                            'total_amount'    => $payment->amount,
                            'currency'        => 'USD',
                            'status'          => 'confirmed',
                            'ordered_at'      => now(),
                            'product_type'    => 'auction',
                            'tax_amount'      => $taxAmount,
                            'shipping_amount' => $shipping,
                            'platform_fee'    => $platformFee,
                            'seller_amount'   => $sellerAmount,
                            'notes'           => "Auction payment for Bid ID: {$productBidId}",
                        ]);

                        if ($product) {
                            OrderItem::create([
                                'order_id'   => $order->id,
                                'product_id' => $product->id,
                                'quantity'   => 1,
                                'unit_price' => $bidAmount,
                                'subtotal'   => $bidAmount,
                            ]);

                            $product->update(['status' => 'inactive']);

                            // ✅ Define buyer and seller before notifying
                            $buyer  = \App\Models\User::find($userId);
                            $seller = $product->user;

                            // ✅ Send notification to seller
                            if ($seller && $buyer) {
                                $seller->notify(new \App\Notifications\SoldNotification($product, $buyer));
                            }
                        }

                        Log::info("✅ Auction order created. ID: {$order->id}");
                    }
                } catch (\Throwable $th) {
                    Log::error("Error handling {$type} session", ['exception' => $th]);
                    return response()->json(['error' => 'Internal Server Error'], 500);
                }

                break;

            default:
                Log::info("Unhandled event type: {$event->type}");
                break;
        }

        return response()->json(['status' => 'success'], 200);
    }
}
