<?php

use App\Http\Middleware\check_verify_level;
use App\Http\Middleware\production;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\superuser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/check_health',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'jwt.auth' => \App\Http\Middleware\JwtMiddleware::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'admin' => \App\Http\Middleware\admin::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'super' => superuser::class,
            'verify' => check_verify_level::class,
            'production' => production::class,
            'cache.response' => \Spatie\ResponseCache\Middlewares\CacheResponse::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            '/',
            'bookmarks',
            'ad_view/*',
            'v/*',
            'about_us',
            'contact_us',
            'terms',
            'category/*',
            'category/',
            'setup/init',
            'setup/',
            'livewire/update',
            'wallet-verify_payment',
        ]);

        $middleware->appendToGroup('web', [
            SetLocale::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->registered(function ($app) {
        $app->usePublicPath(path: realpath(base_path('public_html')));
    })
    ->create();
