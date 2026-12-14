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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocaleMiddleware::class,
        ]);
<<<<<<< HEAD
<<<<<<< HEAD

        $middleware->alias([
            'staff' => \App\Http\Middleware\EnsureUserIsStaff::class,
        ]);

        $middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
            if ($request->is('admin*') || $request->is('dashboard*') || $request->is('transaksi*') || $request->is('stocks*') || $request->is('users*') || $request->is('laporan*')) {
                return route('login');
            }
            return route('customer.login');
        });
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
=======
>>>>>>> 2c588473933b6447f355cd7f232b8e17c2921cb6
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
