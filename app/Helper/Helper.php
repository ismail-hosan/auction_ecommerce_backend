<?php
namespace App\Helper;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Account;
use Stripe\Stripe;

class Helper
{

    // Upload Image
    public static function fileUpload($file, $folder, $name)
    {
        $imageName = Str::slug($name) . '.' . $file->extension();
        $file->move(public_path('uploads/' . $folder), $imageName);
        $path = 'uploads/' . $folder . '/' . $imageName;
        return $path;
    }
    //tableCheckbox
    public static function tableCheckbox($row_id)
    {
        return '<div class="form-checkbox">
                <input type="checkbox" class="form-check-input select_data" id="checkbox-' . $row_id . '" value="' . $row_id . '" onClick="select_single_item(' . $row_id . ')">
                <label class="form-check-label" for="checkbox-' . $row_id . '"></label>
            </div>';
    }

    //video upload
    public static function videoUpload($file, $folder, $name)
    {
        $videoName = Str::slug($name) . '.' . $file->extension();
        $file->move(public_path('uploads/' . $folder), $videoName);
        $path = 'uploads/' . $folder . '/' . $videoName;
        return $path;
    }

    // audio upload
    public static function audioUpload($file, $folder, $name)
    {
        $audioName = Str::slug($name) . '.' . $file->extension();
        $file->move(public_path('uploads/' . $folder), $audioName);
        $path = 'uploads/' . $folder . '/' . $audioName;
        return $path;
    }

    // delete file
    public static function deleteFile($path)
    {
        try {
            if ($path && file_exists(public_path($path))) {
                unlink(public_path($path));
                return true;
            }
            return false;
        } catch (Exception $e) {
            Log::error('File deletion error: ' . $e->getMessage());
            return false;
        }
    }

    public static function checkStripeOnboarding($user, $message): true | \Illuminate\Http\JsonResponse
    {
        if (! $user->onboard_complete) {
            Stripe::setApiKey(config('services.stripe.secret'));
            $accountID = $user->stripe_account_id;
            if ($accountID) {
                $stripeAccount = Account::retrieve($accountID, []);
                if ($stripeAccount && $stripeAccount?->charges_enabled && $stripeAccount?->payouts_enabled) {
                    $user->update(['onboard_complete' => 1]);
                    return true;
                } else {
                    return response()->json([
                        'status'                => false,
                        'message'               => $message,
                        'onboard_complete'      => $user->onboard_complete,
                        'connected_account_url' => route('stripe.create.connected.account', ['userId' => $user->id]),
                        'code'                  => 403,
                    ], 403);
                }
            } else {
                return response()->json([
                    'status'                => false,
                    'message'               => $message,
                    'onboard_complete'      => $user->onboard_complete,
                    'connected_account_url' => route('stripe.create.connected.account', ['userId' => $user->id]),
                    'code'                  => 403,
                ], 403);
            }
        }
        return true;
    }

}
