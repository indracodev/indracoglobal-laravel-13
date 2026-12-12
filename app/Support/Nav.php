<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

class Nav
{
    /**
     * Check whether the current request matches the given route name and optional query parameters.
     *
     * @param  array<string, string>  $query
     */
    public static function isActive(string $routeName, array $query = []): bool
    {
        if (! request()->routeIs($routeName)) {
            return false;
        }

        foreach ($query as $key => $value) {
            $actual = request()->query($key);

            if (! is_string($actual) || $actual !== $value) {
                return false;
            }
        }

        return true;
    }

    /**
     * Return active class string when the route matches.
     *
     * @param  array<string, string>  $query
     */
    public static function activeClass(string $routeName, array $query = [], string $class = 'active'): string
    {
        return self::isActive($routeName, $query) ? $class : '';
    }

    /**
     * Return aria-current="page" HTML attribute when the route matches.
     *
     * @param  array<string, string>  $query
     */
    public static function ariaCurrent(string $routeName, array $query = []): HtmlString
    {
        return new HtmlString(self::isActive($routeName, $query) ? 'aria-current="page"' : '');
    }

    /**
     * Sanitize a phone number string for use in tel: links.
     */
    public static function telHref(?string $phone): string
    {
        $sanitized = preg_replace('/[^\d+]/', '', $phone ?? '') ?? '';

        return 'tel:'.$sanitized;
    }

    /**
     * Generate the equivalent URL for the current public page in the requested locale,
     * preserving only content-defining query parameters.
     */
    public static function localeUrl(string $targetLocale): string
    {
        $route = request()->route();
        $routeName = $route?->getName();

        if (! is_string($routeName) || $route === null || ! $route->hasParameter('locale')) {
            return route('home', ['locale' => $targetLocale]);
        }

        $uriParamNames = array_flip($route->parameterNames());
        $params = array_intersect_key($route->parameters(), $uriParamNames);
        $params['locale'] = $targetLocale;

        $allowedQueryByRoute = [
            'products.non-supresso' => ['brand'],
        ];

        $allowedKeys = $allowedQueryByRoute[$routeName] ?? [];
        $safeQuery = [];

        foreach ($allowedKeys as $key) {
            $value = request()->query($key);
            if (is_string($value) && $value !== '') {
                $safeQuery[$key] = $value;
            }
        }

        return route($routeName, array_merge($safeQuery, $params));
    }

    /**
     * Generate the clean canonical URL for the current public page.
     */
    public static function canonicalUrl(): string
    {
        return self::localeUrl(app()->getLocale());
    }
}
