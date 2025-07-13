<?php
namespace App\Events;

use Illuminate\Support\Facades\Log;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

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

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn(): array
    {
        Log::info('BidPlaced broadcast channel', ['product_id' => $this->bid->product_id]);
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
