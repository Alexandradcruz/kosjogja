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
        // Pengunjung yang belum login dan membuka halaman admin diarahkan ke form login
        $middleware->redirectGuestsTo(fn () => route('admin.login'));

        // Admin yang sudah login lalu membuka /admin/login diarahkan ke dashboard
        $middleware->redirectUsersTo(fn () => route('admin.kos.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
