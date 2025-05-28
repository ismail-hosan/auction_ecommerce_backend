<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BidPlaced
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $productId;
    public $topBids;

    /**
     * Create a new event instance.
     */
    public function __construct($productId, $topBids)
    {
        $this->productId = $productId;
        $this->topBids = $topBids;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
         return [
            new Channel('product.' . $this->productId . '.bids')
         ];
    }

    public function broadcastWith()
    {
        return ['top_bids' => $this->topBids];
    }
}
