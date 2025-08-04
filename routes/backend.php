<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\backend\RoleController;
use App\Http\Controllers\Web\backend\UserController;
use App\Http\Controllers\Web\backend\OrderController;
use App\Http\Controllers\Web\backend\ProductController;
use App\Http\Controllers\Web\backend\SettingController;
use App\Http\Controllers\Web\backend\CategoryController;
use App\Http\Controllers\Web\backend\BannerController;
use App\Http\Controllers\Web\backend\admin\FAQController;
use App\Http\Controllers\Web\backend\DashboardController;
use App\Http\Controllers\Web\backend\PremissionController;
use App\Http\Controllers\Web\backend\SubCategoryController;
use App\Http\Controllers\Web\backend\settings\DynamicPagesController;
use App\Http\Controllers\Web\Backend\CMS\AboutPage\AboutPageController;
use App\Http\Controllers\Web\backend\settings\ProfileSettingController;
use App\Http\Controllers\Web\backend\SuspiciousController;
use App\Http\Controllers\Web\backend\SuspiciousActivityMonitorController;

//Dashboard Routes
Route::controller(DashboardController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
});

Route::controller(SettingController::class)->group(function () {
    Route::get('/general/setting', 'create')->name('general.setting');
    Route::post('/system/update', 'update')->name('system.update');
    Route::get('/setting', 'adminSetting')->name('admin.setting');
    Route::post('/setting/update', 'adminSettingUpdate')->name('admin.settingupdate');
    Route::post('/system/maintenance', 'systemMaintenance')->name('system.maintenance');
});

//profile Settings Controller
Route::controller(ProfileSettingController::class)->group(function () {
    Route::get('/profile', 'index')->name('profile');
    Route::post('/profile/update', 'updateProfile')->name('profile.update');
    Route::post('/profile/update/password', 'updatePassword')->name('profile.update.password');
    Route::post('/profile/update/profile-picture', 'updateProfilePicture')->name('profile.update.profile.picture');
});

Route::controller(UserController::class)->group(function () {
    Route::get('/users/list', 'index')->name('user.list');
    Route::get('/users/{id}', 'show')->name('user.show');
    Route::get('/users/status/{id}', 'status')->name('user.status');
    Route::delete('/users/{id}', 'destroy')->name('user.destroy');
});

Route::controller(OrderController::class)->group(function () {
    Route::get('/orders/list', 'index')->name('order.list');
    Route::get('/orders/{id}', 'view')->name('order.view');
});

Route::prefix('permissions')->controller(PremissionController::class)->group(function () {
    Route::get('/list', 'index')->name('admin.permissions.list');
    Route::get('/view/users/{id}', 'show')->name('show.user');
});

Route::prefix('role')->controller(RoleController::class)->group(function () {
    Route::get('/list', 'index')->name('admin.role.list');
    Route::get('/create', 'create')->name('admin.role.create');
    Route::post('/store', 'store')->name('admin.role.store');
    Route::get('/edit/{id}', 'edit')->name('admin.role.edit');
    Route::post('/update/{id}', 'update')->name('admin.role.update');
    Route::delete('/destroy/{id}', 'destroy')->name('admin.role.destroy');

});
//Dynamic Pages Route
Route::resource('dynamicpages', DynamicPagesController::class);
Route::post('dynamicpages/status/{id}', [DynamicPagesController::class, 'changeStatus'])->name('dynamicpages.status');
Route::post('dynamicpages/bulk-delete', [DynamicPagesController::class, 'bulkDelete'])->name('dynamicpages.bulk-delete');

//FAQ Route
Route::resource('faq', FAQController::class);
Route::post('faq/status/{id}', [FAQController::class, 'changeStatus'])->name('faq.status');

// Category Route
Route::prefix('category')->controller(CategoryController::class)->as('admin.category.')->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{category}', 'edit')->name('edit');
    Route::post('/update/{category}', 'update')->name('update');
    Route::delete('/destroy/{category}', 'destroy')->name('destroy');
    Route::get('/status/{id}', 'status')->name('status');
    Route::post('bulk-delete', 'bulkDelete')->name('bulk-delete');
});

// SubCategory Route
Route::prefix('subcategory')->controller(SubCategoryController::class)->as('admin.subcategory.')->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{subcategory}', 'edit')->name('edit');
    Route::post('/update/{subcategory}', 'update')->name('update');
    Route::delete('/destroy/{subcategory}', 'destroy')->name('destroy');
    Route::get('/status/{id}', 'status')->name('status');
    Route::post('bulk-delete', 'bulkDelete')->name('bulk-delete');
});

// Product Route
Route::prefix('product')->controller(ProductController::class)->as('admin.product.')->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{product}', 'edit')->name('edit');
    Route::post('/update/{product}', 'update')->name('update');
    Route::delete('/destroy/{product}', 'destroy')->name('destroy');
    Route::get('/status/{id}', 'status')->name('status');
    Route::post('bulk-delete', 'bulkDelete')->name('bulk-delete');
});

// Banner Route
Route::prefix('banner')->controller(BannerController::class)->as('admin.banner.')->group(function () {
    Route::get('/index', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{banner}', 'edit')->name('edit');
    Route::post('/update/{banner}', 'update')->name('update');
    Route::delete('/destroy/{banner}', 'destroy')->name('destroy');
    Route::get('/status/{id}', 'status')->name('status');
    Route::post('bulk-delete', 'bulkDelete')->name('bulk-delete');
});


// CMS Route
Route::prefix('cms')->controller(AboutPageController::class)->as('admin.cms.')->group(function () {
    // About Section one route
    Route::get('/about-page/about-one', 'aboutOneSection')->name('about-page.about-one');
    Route::patch('/about-page/about-one', 'storeAboutOneSection')->name('about-page.about-one.update');

    // About Section two route
    Route::get('/about-page/about-two', 'aboutTwoSection')->name('about-page.about-two');
    Route::patch('/about-page/about-two', 'storeAboutTwoSection')->name('about-page.about-two.update');

    // About Section three route
    Route::get('/about-page/about-three', 'aboutThreeSection')->name('about-page.about-three');
    Route::patch('/about-page/about-three', 'storeAboutThreeSection')->name('about-page.about-three.update');

    // About Section four route
    Route::get('/about-page/about-four', 'aboutFourSection')->name('about-page.about-four');
    Route::patch('/about-page/about-four', 'storeAboutFourSection')->name('about-page.about-four.update');
});




Route::prefix('suspicious')->controller(SuspiciousController::class)->name('admin.suspicious.')->group(function () {
    Route::get('/list', 'list')->name('list');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
    Route::get('/status/{id}', 'status')->name('status');
    Route::post('/bulk-delete', 'bulkDelete')->name('bulk-delete');
});


Route::prefix('suspicious_activity_monitor')->controller(SuspiciousActivityMonitorController::class)->name('admin.suspicious_activity_monitor.')->group(function () {
    Route::get('/list', 'list')->name('list');
    Route::get('/view/{id}', 'view')->name('view');
    Route::post('/ban/{id}', 'banUser')->name('ban');
});






