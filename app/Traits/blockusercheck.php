<?php
namespace App\Traits;

use App\Models\BlockUser;

trait blockusercheck
{
    /**
     * Check if the user has blocked the given user
     * @param int $user_id The user id to check
     * @return bool True if the user has blocked the given user, false otherwise
     * Check user blocked or not
     * @param $user
     * @return bool
     */
    public function checkUserBlocked($user_id): bool
    {
        $block = BlockUser::where('user_id', auth()->id())->where('blocked_user_id', $user_id)->first();
        return $block ? true : false;
    }

    /**
     * Check user blocked me or not
     * @param $user
     * @return bool
     */
    public function checkBlockedMe($user_id)
    {
        $block = BlockUser::where('user_id', $user_id)->where('blocked_user_id', auth()->id())->first();
        return $block ? true : false;
    }
}
