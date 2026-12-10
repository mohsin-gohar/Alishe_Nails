<?php

use App\Http\Middleware\EnsureActiveSubscription;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureSeller;
use App\Http\Middleware\LogVisitorActivity;
use App\Http\Middleware\ReloadLimiter;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetCspNonce;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->prepend(SetCspNonce::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->appendToGroup('web', ReloadLimiter::class);
        $middleware->appendToGroup('web', LogVisitorActivity::class);
        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'seller' => EnsureSeller::class,
            'seller.subscription' => EnsureActiveSubscription::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
