<?php

/**
 * ============================================================
 * NAMA FILE : app.php
 * LOKASI    : bootstrap/app.php
 * AKSI      : TIMPA SELURUH ISI FILE INI
 * ============================================================
 */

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
        /**
         * Daftarkan alias middleware 'role' di sini.
         * Dipakai di routes/web.php seperti:
         *   middleware(['auth', 'role:owner'])
         */
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
