<?php

use App\Http\Controllers\API\UserAuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\Web\backend\StripePaymentMethodController;
use Illuminate\Support\Facades\Route;

Route::controller(UserAuthController::class)->group(function () {
    Route::post('login', 'login');
    Route::post('register', 'register');

    // Resend Otp
    Route::post('resend-otp', 'resendOtp');

    // Forget Password
    Route::post('forget-password', 'forgetPassword');
    Route::post('verify-otp-password', 'varifyOtpWithOutAuth');
    Route::post('reset-password', 'resetPassword');

    // Google Login
    Route::post('google/login', 'googleLogin');
});

Route::group(['middleware' => ['jwt.verify']], function () {
    Route::post('logout', [UserAuthController::class, 'logout']);
    Route::get('me', [UserAuthController::class, 'me']);
    Route::get('refresh', [UserAuthController::class, 'refresh']);

    // Complete Profile
    Route::post('profile/complete', [UserController::class, 'completeProfile']);
    Route::delete('/delete/user', [UserController::class, 'deleteUser']);

    Route::post('password/change', [UserController::class, 'changePassword']);
    Route::post('user-update', [UserController::class, 'updateUserInfo']);

    // Get Notifications
    Route::get('/my-notifications', [UserController::class, 'getMyNotifications']);


    // Stripe Payment Method Intigrate
    Route::post('stripe/card/add', [StripePaymentMethodController::class, 'addMethodToCustomer']);
    Route::get('/stripe/payment/methods', [StripePaymentMethodController::class, 'getCustomerPaymentMethods']);
    Route::delete('/stripe/payment/methods/{paymentMethodID}', [StripePaymentMethodController::class, 'removeCustomerPaymentMethod']);
});
