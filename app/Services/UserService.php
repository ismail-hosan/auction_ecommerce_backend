<?php

namespace App\Services;

use App\Models\User;
use Exception;
use DB;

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

    public function delete($id)
    {
        try {
            DB::beginTransaction();
            $user = User::findOrFail($id);
            $user->bids()->delete();
            $user->orders()->delete();
            $user->bookmarks()->delete();
            $user->suspiciousActivities()->delete();
            $user->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception('Unable to delete user: ' . $e->getMessage());
        }
    }
}