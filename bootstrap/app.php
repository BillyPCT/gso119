<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
   ->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);

    // webhook Midtrans tidak membawa CSRF token
    $middleware->validateCsrfTokens(except: ['midtrans/notification']);

    // pembeli yang belum login diarahkan ke login pembeli
    $middleware->redirectGuestsTo(fn (Request $request) =>
        $request->is('pesanan*', 'checkout*')
            ? route('buyer.login')
            : route('login')
    );
})
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
    
