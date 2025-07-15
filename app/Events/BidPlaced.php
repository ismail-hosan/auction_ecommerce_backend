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
                    'product_id' => $bid->product_id,
                    'user_id'      => $bid->user_id,
                    'amount'    => $bid->amount,
                    'is_winner' => $bid->is_winner,
                    'user'      => $bid->user,
                    'created_at' => $bid->created_at,
                    'updated_at' => $bid->updated_at,
                ];
            })->toArray(),
        ];
    }
}
