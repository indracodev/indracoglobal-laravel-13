<?php

namespace App\Http\Middleware;

use App\Support\LocaleDetector;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request for locale-prefixed public routes.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('company.supported_locales', ['id', 'en']);
        $routeLocale = $request->route('locale');

        $locale = is_string($routeLocale) && in_array($routeLocale, $supported, true)
            ? $routeLocale
            : LocaleDetector::detect($request);

        App::setLocale($locale);
        Carbon::setLocale($locale);
        URL::defaults(['locale' => $locale]);

        if ($request->hasSession()) {
            $request->session()->put(LocaleDetector::COOKIE_NAME, $locale);
        }

        $response = $next($request);

        if ($request->cookie(LocaleDetector::COOKIE_NAME) !== $locale) {
            Cookie::queue(LocaleDetector::COOKIE_NAME, $locale, 60 * 24 * 180);
        }

        return $response;
    }
}
