<?php

// ============================================================
// bootstrap/app.php (Laravel 11+)
// ============================================================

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
        // Daftarkan alias middleware CheckRole
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

// ============================================================
// CATATAN UNTUK LARAVEL 10 KE BAWAH:
// Daftarkan middleware di app/Http/Kernel.php:
//
// protected $middlewareAliases = [
//     ...
//     'role' => \App\Http\Middleware\CheckRole::class,
// ];
// ============================================================
