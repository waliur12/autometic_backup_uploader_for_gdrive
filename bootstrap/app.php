<?php

use App\Http\Middleware\{AuthBasicMiddleware, CheckDevPrefixMiddleware, UserPermissionsMiddleware};
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\{Exceptions, Middleware};
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function () {
            Route::middleware('api')
                // ->prefix('api')
                ->group(base_path('routes/api.php'));
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'userPermission' => UserPermissionsMiddleware::class,
            'auth.once.basic' => AuthBasicMiddleware::class,
        ]);
        // applied to all api [is_dev]
        $middleware->group('api', [
            CheckDevPrefixMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
