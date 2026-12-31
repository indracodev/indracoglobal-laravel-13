<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsSuperAdmin
{
    /**
     * Restrict sensitive administrative modules (users, site settings, media settings, activity logs)
     * strictly to accounts holding the Superadmin role.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless((bool) $request->user()?->isSuperAdmin(), 403);

        return $next($request);
    }
}
