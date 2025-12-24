<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /**
         * Register middleware aliases.
         * These aliases allow middleware to be referenced by short names
         * when defining route middleware in the routes file.
         */
        $middleware->validateCsrfTokens(except: [
        'admin/queue-demo/mail',
        ]);
        $middleware->alias([
            'auth'  => \App\Http\Middleware\Authenticate::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'role'  => \App\Http\Middleware\RoleMiddleware::class, // Custom role-based middleware
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        /**
         * Configure exception handling.
         *
         * You can register custom exception reporting, custom exception renderers,
         * or override default Laravel exception-handling behavior here.
         */
    })
    ->create();
