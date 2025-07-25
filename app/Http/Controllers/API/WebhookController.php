<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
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
            $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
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

                    $payment->update([
                        'transaction_id' => $session->payment_intent,
                        'status' => 'completed',
                    ]);

                    if ($type === 'checkout') {
                        // 🧾 Create order only if type is 'checkout'
                        $order = \App\Models\Order::create([
                            'user_id' => $userId,
                            'payment_id' => $payment->id,
                            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
                            'total_amount' => $payment->amount,
                            'currency' => 'USD',
                            'status' => 'confirmed',
                            'ordered_at' => now(),
                        ]);

                        foreach ($items as $item) {
                            $product = \App\Models\Product::find($item['product_id']);
                            if (!$product) continue;

                            \App\Models\OrderItem::create([
                                'order_id' => $order->id,
                                'product_id' => $product->id,
                                'quantity' => $item['quantity'],
                                'unit_price' => $product->price,
                                'subtotal' => $product->price * $item['quantity'],
                            ]);
                        }

                        Log::info("✅ Order created from checkout. Order ID: {$order->id}");
                    } else {
                        Log::info("✅ Direct payment completed for Payment ID: {$paymentId}");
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
