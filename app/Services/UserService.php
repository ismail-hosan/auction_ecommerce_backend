<?php

namespace App\Services;

use App\Models\User;
use Exception;

class UserService extends Service
{
public function show($id)
    {
        try {
            $user = User::with(['bids.product', 'orders.orderItems.product'])
                ->findOrFail($id);
            return view('backend.layout.user.show', compact('user'));
        } catch (Exception $e) {
            return redirect()->route('user.list')->with('error', 'User not found.');
        }
    }
}
