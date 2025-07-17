<?php

use Illuminate\Support\Facades\Log;
use Namu\WireChat\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// routes/channels.php
Broadcast::channel('auction.{id}.bids', function ($user, $id) {
    return true;
});

Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    $conversation = Conversation::find($conversationId);
    Log::info('Channel authorization', [
        'user_id'             => $user->id,
        'conversation_id'     => $conversationId,
        'conversation_exists' => ! is_null($conversation),
        'belongs'             => $conversation ? $user->belongsToConversation($conversation) : false,
    ]);
    if ($conversation && $user->belongsToConversation($conversation)) {
        return true;
    }
    return false;
});
