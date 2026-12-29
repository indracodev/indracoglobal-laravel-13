<?php

use App\Http\Middleware\EnforceAdminIdleTimeout;
use App\Http\Middleware\EnsureUserCanAccessAdminPanel;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TrackPageView;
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
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'admin.panel' => EnsureUserCanAccessAdminPanel::class,
            'admin.idle' => EnforceAdminIdleTimeout::class,
            'set.locale' => SetLocale::class,
            'track.views' => TrackPageView::class,
        ]);

        $middleware->redirectUsersTo(static fn (Request $request): string => route(
            $request->user()?->defaultAdminRoute() ?? 'admin.dashboard',
        ));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
