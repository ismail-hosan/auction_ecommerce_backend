<?php



use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\JWTMiddleware;
use App\Http\Middleware\SellerMiddleware;
use App\Http\Middleware\DetectSuspiciousSearch;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'admin', 'auth'])->prefix('admin')
                ->group(base_path('routes/backend.php'));
            Route::middleware(['jwt.verify', 'seller.api'])
                ->prefix('api/seller')
                ->name('api.seller.')
                ->group(base_path('routes/seller-api.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add DetectSuspiciousSearch to the global middleware stack
        $middleware->append(DetectSuspiciousSearch::class);

        // Register middleware aliases
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'jwt.verify' => JWTMiddleware::class,
            'seller.api' => SellerMiddleware::class,
        ]);
    })
    ->withBroadcasting(
        __DIR__ . '/../routes/channels.php',
        ['prefix' => 'api', 'middleware' => ['jwt.verify']],
    )
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();