<?php

use App\Models\Product;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});


// routes/channels.php
Broadcast::channel('auction.{id}.bids', function ($user, $id) {
    return true;
});

