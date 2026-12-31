<?php

use App\Http\Middleware\EnforceAdminIdleTimeout;
use App\Http\Middleware\EnsureUserCanAccessAdminPanel;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsSuperAdmin;
use App\Http\Middleware\RecordAdminActivity;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TrackPageView;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'superadmin' => EnsureUserIsSuperAdmin::class,
            'admin' => EnsureUserIsAdmin::class,
            'admin.panel' => EnsureUserCanAccessAdminPanel::class,
            'admin.idle' => EnforceAdminIdleTimeout::class,
            'admin.activity' => RecordAdminActivity::class,
            'set.locale' => SetLocale::class,
            'track.views' => TrackPageView::class,
        ]);

        $middleware->redirectUsersTo(static function (Request $request): string {
            $user = $request->user();
            if ($user !== null && ! $user->canAccessAdminPanel()) {
                Auth::logout();
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                return route('login');
            }

            return route($user?->defaultAdminRoute() ?? 'admin.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
