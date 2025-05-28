<?php
namespace App\Http\Controllers\Web\Frontend;

use App\Models\Product;
use App\Events\BidPlaced;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AuctionController extends Controller
{
    public function placeBid(Request $request, Product $product)
    {
        $request->validate([
            'amount' => 'required|numeric|min:' . ($product->base_price + 0.01),
        ]);

        $bid = $product->bids()->create([
            'user_id' => auth()->id(),
            'amount'  => $request->amount,
        ]);

        // Get latest top 5 bids
        $topBids = $product->bids()->latest('amount')->take(5)->get();

        // Broadcast to others
        broadcast(new BidPlaced($product->id, $topBids))->toOthers();

        return response()->json([
            'success'  => true,
            'bid'      => $bid,
            'top_bids' => $topBids,
        ]);
    }

}
