<?php
namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Namu\WireChat\Models\Attachment;

class MessageCustomEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    protected $authUserId;

    /**
     * Create a new event instance.
     */
    public function __construct($message, $authUserId)
    {
        $this->message    = $message;
        $this->authUserId = $authUserId;

        Log::info('MessageCustomEvent created', [
            'message_id'      => $message->id,
            'conversation_id' => $message->conversation_id,
        ]);
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->conversation_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id'              => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'content'         => $this->message->body,
            'sendable_id'     => $this->message->sendable_id,
            'sendable_type'   => $this->message->sendable_type,
            'sendable'        => optional($this->message->sendable)->toArray() ?? ['name' => 'Unknown'],
            'isMe'            => $this->message->sendable_id == $this->authUserId,
            'created_at'      => $this->message->created_at,
            'attachment'      => Attachment::where('attachable_id', $this->message->id)->get(),
        ];
    }
}
