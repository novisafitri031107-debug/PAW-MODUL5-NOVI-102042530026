<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
        $middleware->trustProxies(at: '*');
    })
<<<<<<< HEAD
    ->withExceptions(function (Exceptions $exceptions) {
=======
    ->withExceptions(function (Exceptions $exceptions): void {
>>>>>>> 3e892b7b79072824ae9908ffd82cb804751c4560
        //
    })->create();