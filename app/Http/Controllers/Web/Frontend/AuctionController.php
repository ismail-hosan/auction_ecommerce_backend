<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Events\BidPlaced;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Traits\apiresponse;
use Illuminate\Http\Request;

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
        $topBids = $product->bids()->with('user')->orderByDesc('amount')->take(5)->get();

        // Broadcast the event and log for debugging
        broadcast(new BidPlaced($product, $topBids))->toOthers();

        return response()->json([
            'success' => true,
            'bid'     => $bid,
            'bidder'  => $bid->user->name,
        ]);
    }

}
