<?php

namespace App\Providers;

use App\Interfaces\ProductInterface;
use App\Models\DynamicPage;
use App\Models\SystemSetting;
use App\Repositories\ProductRepository;
use App\Services\TwilioService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductInterface::class, ProductRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $setting = SystemSetting::first();
            $dynamicpage = DynamicPage::where('status', 1)->get();

            $view->with('setting', $setting);
            $view->with('dynamicpages', $dynamicpage);
        });
    }
}
