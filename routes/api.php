<?php

use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\CmsController;
use App\Http\Controllers\API\Home\BannerController;
use App\Http\Controllers\API\Home\BookMarkController;
use App\Http\Controllers\API\Home\CategoryController;
use App\Http\Controllers\API\Home\ProductController;
use App\Http\Controllers\API\Seller\ProductController as SellerProductController;
use App\Http\Controllers\API\Home\SwitchAccountController;
use App\Http\Controllers\API\Message\MessageController;
use App\Http\Controllers\API\NewsletterController;
use App\Http\Controllers\API\Seller\PaymentController;
use App\Http\Controllers\API\Seller\StripeAccountController;
use App\Http\Controllers\API\SuspiciusController as Suspicious;
use App\Http\Controllers\API\UserAuthController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\WebhookController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\Web\Frontend\AuctionController;
use App\Http\Controllers\Web\Frontend\HomeController;
use App\Http\Middleware\AuthWithoutRestrictionMiddleware;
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

Route::get('onboading/payment/success', [CheckoutController::class, 'success1'])->name('onboading.payment.success');
Route::get('onboading/payment/error', [CheckoutController::class, 'error1'])->name('onboading.payment.error');

Route::post('stripewebhooks', [WebhookController::class, 'handle']);

Route::group(['middleware' => ['jwt.verify']], function () {
    Route::apiResource('orders', OrderController::class)->only(['index', 'show', 'store']);
    Route::get('auth_buying_orders', [OrderController::class, 'buyingOrders']);
    Route::get('auth_selling_orders', [OrderController::class, 'sellingOrders']);
    Route::post('orders/{order}', [OrderController::class, 'update']);
    Route::post('orders/{order}/accept', [OrderController::class, 'confirmOrder']);
    Route::post('payments', [PaymentController::class, 'store']);
});

Route::group(['middleware' => ['jwt.verify']], function () {
    Route::post('logout', [UserAuthController::class, 'logout']);
    Route::get('me', [UserAuthController::class, 'me']);
    Route::get('refresh', [UserAuthController::class, 'refresh']);

    // Complete Profile
    Route::post('profile/complete', [UserController::class, 'completeProfile']);
    Route::delete('/delete/user', [UserController::class, 'deleteUser']);

    Route::post('password/change', [UserController::class, 'changePassword']);
    Route::post('update/user', [UserController::class, 'updateUserInfo']);

    // Get Notifications
    Route::get('/my-notifications', [UserController::class, 'getMyNotifications']);

    // Stripe Payment Method Intigrate
    Route::post('stripe/card/add', [PaymentController::class, 'addMethodToCustomer']);
    Route::get('/stripe/payment/methods', [PaymentController::class, 'getCustomerPaymentMethods']);
    Route::delete('/stripe/payment/methods/{paymentMethodID}', [PaymentController::class, 'removeCustomerPaymentMethod']);


    // Stripe Payment onboading
    Route::post('stripe/onboading', [CheckoutController::class, 'store']);

    // Stripe Payment checkout
    Route::post('stripe/checkout', [CheckoutController::class, 'checkout']);

    // Bookmark
    Route::controller(BookMarkController::class)->prefix('bookmark/')->name('bookmark.')->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');
    });

    Route::controller(AuctionController::class)->group(function () {
        // Bid A Prodct
        Route::post('auction/bid/{product}', 'placeBid')->name('auction.bid');
    });

    // Messaging
    Route::controller(MessageController::class)->prefix('messages/')->name('messages.')->group(function () {
        Route::get('/', 'getConversations');
        Route::post('/create', 'createCovesation');
        Route::post('/', 'sendMessage');
        Route::get('/{user}', 'getUserConversation');

        // Block USer
        Route::post('/block/{user}', 'covesationBlock');

        // User Search
        Route::post('/search', 'searchUsers');
    });

    // Connect Stripe Account into seller account
    Route::get('/stripe/connect', [StripeAccountController::class, 'createConnectedAccount']);

    // Switching User Account
    Route::post('/switch', SwitchAccountController::class);
});

// Home Controller For additional Data
Route::controller(HomeController::class)->group(function () {

    // Get System Settings
    Route::get('/settings', 'getSettings');

    // Get States
    Route::get('/states', 'states');

    // Get Fags
    Route::get('/faqs', 'fags');

    // Dynamic Pages
    Route::get('/dynamic-pages', 'dynamicPages');

    // Dynamic Page
    Route::get('/dynamic-page/{slug}', 'dynamicPage');

    // Trending Categories
    Route::get('/categories/trending', 'trendingCategories');

    // Popular Categories
    Route::get('/categories/popular', 'popularCategories');

    // Popular Categories wise products
    Route::get('/categories/popular/products', 'popularCategoriesProducts');

    // Public Routes
    Route::get('/auctions', 'auctions');
    Route::get('/auctions/active', 'activeAuctions');
    Route::get('/sales', 'sales');
    Route::get('/sales/active', 'activeSales');
    Route::get('/auctions/popular', 'popularAuctions');

    // All Products
    Route::post('/all/products/filter', 'filterProducts');

    Route::post('/all/products/auction/filter', [HomeController::class, 'filterProductsForAuction']);

    // Searching Api
    Route::post('/products/search', [HomeController::class, 'searchProducts']);

    // Get All Country from Product
    Route::get('/countries', [HomeController::class, 'getCountryFromProduct']);
    Route::get('/auctions/popular', 'popularAuctions');
    Route::get('/all/products/filter', 'filterProducts');



    // User-Based Routes (admin or open user profile)
    Route::get('/bids/user/{userId}', [HomeController::class, 'userBids']);
    Route::get('/bids/user/{userId}/won', [HomeController::class, 'userWonBids']);
    Route::get('/bids/recent/won', [HomeController::class, 'recentWonBids']);
    Route::get('/bids/recent/won/with-category', [HomeController::class, 'recentWonBidsWithCategory'])->middleware('auth:api');
    Route::get('/bids/leatest/won/today', [HomeController::class, 'userWonBidsToday']);
    Route::get('/bids/leatest/won/yesterday', [HomeController::class, 'userWonBidsYesterday']);
});

// Authenticated Routes
Route::middleware('auth:api')->controller(SellerProductController::class)->group(function () {
    Route::get('/bids/auth', 'authBids');
    Route::get('/bids/auth/won', 'authWonBids');
    Route::get('/auth/auctions', 'authAuctionBids');
    Route::get('/auctions/running', 'runningAuctions');
    Route::get('/auctions/completed', 'completedAuctions');
});

// Category Controller
Route::controller(CategoryController::class)->group(function () {
    Route::get('/categories', 'index');
    Route::get('/subcategories', 'SubCategory');
    Route::get('/subcategories/{category}', 'SubCategoryByCategory');
    Route::get('/categories/{category}/products', 'categoryByProducts');
    Route::get('/subcategories/{subCategory}/products', 'subCategoryByProducts')->middleware(AuthWithoutRestrictionMiddleware::class);
});

// Banner Controller
Route::controller(BannerController::class)->group(function () {
    Route::get('/banners', 'index');
    Route::post('/banner/create', 'store');
    Route::get('/banner/{id}', 'show');
    Route::post('/banner/{id}', 'update');
    Route::delete('/banner/{id}', 'destroy');
});

// Products
Route::controller(ProductController::class)->prefix('products/')->name('products.')->group(function () {
    Route::get('/', 'index')->middleware(AuthWithoutRestrictionMiddleware::class);
    Route::get('/{slug}', 'details');
    Route::get('/filter/items', 'filters');

    // SubCategory Wise Products
    Route::get('/subcategories/{subCategory}', 'subCategoryWiseProducts');
});

// Stripe Webhook
Route::post('/stripe/webhook', [\App\Http\Controllers\API\StripeWebhookController::class, 'handleWebhook'])->name('stripe.webhook');


Route::middleware('auth:api')->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\API\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\API\NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe']);


// CMS
Route::prefix('cms/about')->group(function () {
    Route::get('/section-one', [CmsController::class, 'getAboutSectionOne']);
    Route::post('/section-one', [CmsController::class, 'storeAboutSectionOne']);

    Route::get('/section-two', [CmsController::class, 'getAboutSectionTwo']);
    Route::post('/section-two', [CmsController::class, 'storeAboutSectionTwo']);

    Route::get('/section-three', [CmsController::class, 'getAboutSectionThree']);
    Route::post('/section-three', [CmsController::class, 'storeAboutSectionThree']);

    Route::get('/section-four', [CmsController::class, 'getAboutSectionFour']);
    Route::post('/section-four', [CmsController::class, 'storeAboutSectionFour']);
});


// Suspicious
Route::prefix('suspicious')->name('suspicious.')->group(function () {
    // Get all suspicious items
    Route::get('/', [Suspicious::class, 'index'])->name('index');

    // Create new suspicious item
    Route::post('/', [Suspicious::class, 'store'])->name('store');

    // Get single suspicious item
    Route::get('/{id}', [Suspicious::class, 'show'])->name('show');

    // Update suspicious item
    Route::post('/{id}', [Suspicious::class, 'update'])->name('update');

    // Delete suspicious item
    Route::delete('/{id}', [Suspicious::class, 'destroy'])->name('destroy');
});
