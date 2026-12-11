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
}
