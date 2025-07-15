<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Models\Product;
use App\Events\BidPlaced;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\ProductBid;

class AuctionController extends Controller
{
    use apiresponse;
    public function placeBid(Request $request, Product $product)
    {
        $request->validate([
            'amount' => [
                'required',
                'numeric',
                'gt:' . ($product->bids()->max('amount') ?? $product->starting_price),
            ],
        ]);

        // Ensure the auction is still active
        if ($product->status != 'active' || $product->auction_end_at < now()) {
            return response()->json(['message' => 'Auction closed'], 400);
        }

        // Verify authentication
        if (! auth()->check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $bid = $product->bids()->create([
            'user_id' => auth()->id(),
            'amount'  => $request->amount,
        ]);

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

}
