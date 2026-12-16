<?php

namespace App\Http\Middleware;

use App\Support\SiteAnalytics;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if (
            $request->isMethod('GET')
            && ! $request->expectsJson()
            && $response->getStatusCode() === 200
        ) {
            $routeName = $request->route()?->getName();
            $locale = (string) ($request->route('locale') ?? app()->getLocale());

            if (is_string($routeName)) {
                SiteAnalytics::recordPageView($request, $routeName, $locale);
            }
        }
    }
}
