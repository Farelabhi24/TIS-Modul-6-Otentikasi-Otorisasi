<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
    )

    ->withMiddleware(function ($middleware) {
        $middleware->alias([
            'auth.token' => \App\Http\Middleware\Authorization::class,
        ]);
    })

    ->withMiddleware(function ($middleware) {
        $middleware->alias([
            'jwt.auth' => \App\Http\Middleware\JwtMiddleware::class,
        ]);
    })

    ->withMiddleware(function (Middleware $middleware): void {
            //
    })
    
    ->withExceptions(function (Exceptions $exceptions): void {
            //
    })->create();
