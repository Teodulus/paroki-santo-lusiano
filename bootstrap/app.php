<?php

use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureScope;
use App\Http\Middleware\SetPostgresRlsContext;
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
        $middleware->alias([
            'role' => EnsureRole::class,
            'permission' => EnsurePermission::class,
            'scope' => EnsureScope::class,
            'rls.context' => SetPostgresRlsContext::class,
        ]);

        // Terapkan security headers dan konteks identitas RLS pada seluruh rute web
        $middleware->web(append: [
            AddSecurityHeaders::class,
            SetPostgresRlsContext::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
