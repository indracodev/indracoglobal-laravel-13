<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanAccessAdminPanel
{
    /**
     * Allow access to authenticated users who hold an active admin panel role (Administrator or Admin vCard).
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless((bool) $request->user()?->canAccessAdminPanel(), 403);

        return $next($request);
    }
}
