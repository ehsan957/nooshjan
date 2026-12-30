<?php

use App\Http\Middleware\EnsureCookApproved;
use App\Http\Middleware\EnsureCourierApproved;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUserActive;
use App\Http\Middleware\UpdateLastActive;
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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureRole::class,
            'active' => EnsureUserActive::class,
            'cook.approved' => EnsureCookApproved::class,
            'courier.approved' => EnsureCourierApproved::class,
        ]);

        // Keep suspended users out of every request, not just the ones behind a role check.
        $middleware->appendToGroup('web', [EnsureUserActive::class, UpdateLastActive::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
