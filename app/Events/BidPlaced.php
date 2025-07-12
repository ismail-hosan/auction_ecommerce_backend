<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BidPlaced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $product;
    public $topBids;

    public function __construct($product, $topBids)
    {
        $this->product = $product;
        $this->topBids = $topBids;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('auction.' . $this->product->id . '.bids'),
        ];
    }

    public function broadcastWith()
    {
        return [
            'product_id' => $this->product->id,
            'top_bids'   => $this->topBids->map(function ($bid) {
                return [
                    'user'      => $bid->user->name,
                    'amount'    => $bid->amount,
                    'timestamp' => $bid->created_at->toDateTimeString(),
                ];
            })->toArray(),
        ];
    }
}
