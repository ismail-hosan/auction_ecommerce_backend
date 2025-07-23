<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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
                $paymentId = $session->metadata->payment_id ?? null;

                if (!$paymentId) {
                    Log::warning('No payment_id in metadata.');
                    return response()->json(['error' => 'Missing payment_id'], 400);
                }

                try {
                    $payment = Payment::find($paymentId);
                    if ($payment) {
                        $payment->update([
                            'transaction_id' => $session->payment_intent,
                            'status' => 'completed'
                        ]);
                        Log::info("Payment ID {$paymentId} updated successfully.");
                    } else {
                        Log::warning("Payment with ID {$paymentId} not found.");
                    }
                } catch (\Throwable $th) {
                    Log::error('Error updating payment', ['exception' => $th]);
                    return response()->json(['error' => 'Internal Server Error'], 500);
                }
                break;

            case 'checkout.session.expired':
                Log::info('Checkout session expired.', ['event' => $event]);
                break;

            default:
                Log::info('Unhandled event type', ['type' => $event->type]);
                break;
        }

        // Always return 200 to acknowledge receipt to Stripe
        return response()->json(['status' => 'success'], 200);
    }
}
