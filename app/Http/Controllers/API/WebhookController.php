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

                $type = $session->metadata->type ?? null;
                $paymentId = $session->metadata->payment_id ?? null;
                $userId = $session->metadata->user_id ?? null;
                $items = isset($session->metadata->items) ? json_decode($session->metadata->items, true) : [];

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

                    // 🔐 Set Stripe secret key
                    \Stripe\Stripe::setApiKey(config('services.stripe.secret'));

                    // ✅ Fetch the full PaymentIntent object
                    $paymentIntent = \Stripe\PaymentIntent::retrieve($session->payment_intent);

                    $platformFee = $paymentIntent->application_fee_amount / 100 ?? 0;
                    $shipping = isset($session->metadata->shipping) ? $session->metadata->shipping / 100 : 0;
                    $tax = isset($session->metadata->tax) ? $session->metadata->tax / 100 : 0;
                    $sellerAmount = $payment->amount - $platformFee;

                    $payment->update([
                        'transaction_id' => $session->payment_intent,
                        'status'         => 'completed',
                    ]);

                    if ($type === 'checkout') {
                        $order = Order::create([
                            'user_id'         => $userId,
                            'payment_id'      => $payment->id,
                            'order_number'    => 'ORD-' . strtoupper(Str::random(10)),
                            'total_amount'    => $payment->amount,
                            'currency'        => 'USD',
                            'status'          => 'confirmed',
                            'ordered_at'      => now(),
                            'product_type'    => 'sale',
                            'tax_amount'      => $tax,
                            'shipping_amount' => $shipping,
                            'flatform_fee'    => $platformFee,
                            'seller_amount'   => $sellerAmount,
                            'notes'           => 'Standard sale order',
                        ]);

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
                        }

                        Log::info("✅ Sale order created. ID: {$order->id}");
                    } elseif ($type === 'auction') {
                        $productBidId = $session->metadata->product_bid_id ?? null;
                        $productBid = ProductBid::find($productBidId);
                        $product = $productBid?->product;

                        $order = Order::create([
                            'user_id'         => $userId,
                            'payment_id'      => $payment->id,
                            'order_number'    => 'ORD-' . strtoupper(Str::random(10)),
                            'total_amount'    => $payment->amount,
                            'currency'        => 'USD',
                            'status'          => 'confirmed',
                            'ordered_at'      => now(),
                            'product_type'    => 'auction',
                            'tax_amount'      => $tax,
                            'shipping_amount' => $shipping,
                            'flatform_fee'    => $platformFee,
                            'seller_amount'   => $sellerAmount,
                            'notes'           => "Auction payment for Bid ID: {$productBidId}",
                        ]);

                        if ($product) {
                            OrderItem::create([
                                'order_id'   => $order->id,
                                'product_id' => $product->id,
                                'quantity'   => 1,
                                'unit_price' => $productBid->amount,
                                'subtotal'   => $productBid->amount,
                            ]);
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
