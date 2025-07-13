<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class MessageCustomEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct($message)
    {
        $this->message = $message;
        Log::info('MessageCustomEvent created', ['message_id' => $message->id, 'conversation_id' => $message->conversation_id]);
    }

    public function broadcastOn(): Channel
    {
        return new Channel("conversation.{$this->message->conversation_id}");
    }

    public function broadcastWith(): array
    {
        return [
            'id'              => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'content'         => $this->message->content,     // Include more data if needed
            'sendable_id'     => $this->message->sendable_id, // Include to address the original error
            'sendable_type'   => $this->message->sendable_type,
            'sendable'        => optional($this->message->sendable)->toArray() ?? ['name' => 'Unknown'],
        ];

    }
}
