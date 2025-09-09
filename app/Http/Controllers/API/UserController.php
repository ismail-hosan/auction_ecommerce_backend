<?php

namespace App\Http\Controllers\API;

use Exception;
use App\Models\User;
use App\Helper\Helper;
use App\Traits\apiresponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
class UserController extends Controller
{
    use apiresponse;

    /**
     * Complete Profile
     * @param Request $request
     */
    public function completeProfile(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip_code' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:15'],
            'lat' => ['nullable', 'string'],
            'lng' => ['nullable', 'string'],
            'terms' => ['required'],
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 500);
        }

        DB::beginTransaction();
        $user = Auth::user();
        try {
            $user = Auth::user();

            $user->update($request->only([
                'country',
                'city',
                'state',
                'zip_code',
                'address',
                'phone',
                'lat',
                'lng',
            ]));

            DB::commit();

            return $this->success([
                'user' => $user,
            ], 'User updated successfully', 200);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 400);
        }
    }

    /**
     * Update user primary info
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function updateUserInfo(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('users')->ignore(Auth::id()),
            ],
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip_code' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 500);
        }

        DB::beginTransaction();
        $user = Auth::user();
        try {
            $user = Auth::user();

            $user->update($request->only([
                'name',
                'country',
                'city',
                'state',
                'zip_code',
                'address',
            ]));

            if ($request->hasFile('avatar')) {
                $url = Helper::fileUpload($request->file('avatar'), 'users', $user->name . "-" . time());
                $user->avatar = $url;
                $user->save();
            }

            DB::commit();

            return $this->success([
                'user' => $user,
            ], 'User updated successfully', 200);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->error([], $e->getMessage(), 400);
        }
    }

    /**
     * Change Password
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function changePassword(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'old_password' => 'required|string|max:255',
            'new_password' => 'required|string|max:255',
        ]);

        if ($validation->fails()) {
            return $this->error([], $validation->errors(), 500);
        }

        try {
            $user = User::where('id', Auth::id())->first();
            if (password_verify($request->old_password, $user->password)) {
                $user->password = Hash::make($request->new_password);
                $user->save();
                return $this->success([], "Password changed successfully", 200);
            } else {
                return $this->error([], "Old password is incorrect", 500);
            }
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    /**
     * Get My Notifications
     * @return \Illuminate\Http\Response
     */
    public function getMyNotifications()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->latest()->get();
        return $this->success([
            'notifications' => $notifications,
        ], "Notifications fetched successfully", 200);
    }

    /**
     * Delete User
     * @return \Illuminate\Http\Response
     */
    public function deleteUser()
    {
        $user = User::where('id', Auth::id())->first();
        if ($user) {
            $user->delete();
            return $this->success([], "User deleted successfully", 200);
        } else {
            return $this->error("User not found", 404);
        }
    }
}
