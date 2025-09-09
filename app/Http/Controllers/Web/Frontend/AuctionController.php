<?php
namespace App\Http\Controllers\Web\Frontend;

use Stripe\Stripe;
use Stripe\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Events\BidPlaced;
use App\Models\ProductBid;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class AuctionController extends Controller
{
    use apiresponse;

    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function placeBid(Request $request, $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Product Not Found'], 404);
        }
        $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:' . ($product->bids()->max('amount') ?? $product->starting_price),
            ],
        ]);

        // Verify authentication
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Ensure the auction is still active
        if ($product->status != 'active' || $product->auction_end_at < now()) {
            return response()->json(['message' => 'Auction closed'], 400);
        }

        // Check Balance
        // $balanceCk = $this->balanceCheck($request->amount, $product);
        // if (! $balanceCk || ($balanceCk && $balanceCk['success'] == false)) {
        //     return response()->json(['message' => $balanceCk ? $balanceCk->message : 'Insufficient balance'], 400);
        // }

        $bid = $product->bids()->create([
            'user_id' => auth()->id(),
            'amount'  => $request->amount,
        ]);

        $product->increment('bid');

        // Get latest top 5 bids with user relationship
        $topBids = ProductBid::with('user')->where('product_id', $product->id)->orderBy('amount', 'desc')->take(5)->get();

        Log::info('Dispatching BidPlaced', ['product_id' => $bid->product_id, 'bid_id' => $bid->id]);

        // Broadcast the event and log for debugging
        broadcast(new BidPlaced($product, $topBids))->toOthers();

        return response()->json([
            'success' => true,
            'bid'     => $bid,
            'bidder'  => $bid->user->name,
        ]);
    }

    private function balanceCheck($amount, $product)
    {
        // Retrieve the user's payment method
        $user        = auth()->user();
        $customer_id = $user->stripe_customer_id;

        // Ensure that the user has a valid payment method attached
        if (! $customer_id) {
            return false;
        }

        $customer       = Customer::retrieve($customer_id);
        $paymentMethods = \Stripe\PaymentMethod::all([
            'customer' => $customer->id,
            'type'     => 'card',
        ]);

        // Check if the customer has at least one payment method
        if (count($paymentMethods->data) == 0) {
            return [
                'success' => false,
                'message' => 'No valid payment method found for the user.',
            ];
        }

        try {
            $paymentIntent = \Stripe\PaymentIntent::create([
                'amount'              => $amount * 100,
                'currency'            => 'usd',
                'payment_method'      => $paymentMethods->data[0]->id,
                'customer'            => $customer->id,
                'confirmation_method' => 'manual',
                'confirm'             => true,
                'capture_method'      => 'manual',
                'return_url'          => route('auction.bid', ['product' => $product->id]),
            ]);

            if ($paymentIntent->status === 'requires_action') {
                return [
                    'success' => false,
                    'message' => 'Payment requires additional authentication.',
                ];
            } elseif ($paymentIntent->status === 'requires_capture') {
                $user->last_bid_payment_intent = $paymentIntent->id;
                $user->save();

                return [
                    'success' => true,
                    'message' => 'Payment authorized successfully.',
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Payment failed.',
                ];
            }
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Close an auction and assign a winner.
     *
     * @param int $auctionId The ID of the auction to close.
     * @return \Illuminate\Http\JsonResponse
     */
    public function closeAuction($auctionId)
    {
        $auction = Product::findOrFail($auctionId);

        // Check if the auction is still open
        if ($auction->status === 'closed') {
            return response()->json(['message' => 'Auction already closed.'], 400);
        }

        // Find the winning bid
        $winningBid = ProductBid::where('auction_id', $auctionId)
            ->orderByDesc('amount')
            ->first();

        // Set auction status to closed
        $auction->status         = 'closed';
        $auction->winner_user_id = $winningBid->user_id; // Set winner
        $auction->save();

        // Create a payment record for the winner
        Payment::create([
            'auction_id' => $auction->id,
            'user_id'    => $winningBid->user_id,
            'amount'     => $winningBid->amount,
            'status'     => 'pending', // Payment is pending
        ]);

        return response()->json(['message' => 'Auction closed, winner assigned.'], 200);
    }
}
