<?php

namespace App\Support;

use Illuminate\Http\Request;

class LocaleDetector
{
    public const string COOKIE_NAME = 'app_locale';

    /**
     * Detect the preferred locale ('id' or 'en') from user preference, GeoIP headers, or browser language.
     */
    public static function detect(Request $request): string
    {
        $supported = config('company.supported_locales', ['id', 'en']);

        if ($request->hasSession()) {
            $sessionLocale = $request->session()->get(self::COOKIE_NAME);
            if (is_string($sessionLocale) && in_array($sessionLocale, $supported, true)) {
                return $sessionLocale;
            }
        }

        $cookieLocale = $request->cookie(self::COOKIE_NAME);
        if (is_string($cookieLocale) && in_array($cookieLocale, $supported, true)) {
            return $cookieLocale;
        }

        $configuredDefault = SiteData::defaultLocale();
        if ($configuredDefault !== 'auto' && in_array($configuredDefault, $supported, true)) {
            return $configuredDefault;
        }

        $countryCode = self::detectCountryCode($request);
        if ($countryCode !== null) {
            return $countryCode === 'ID' ? 'id' : 'en';
        }

        foreach ($request->getLanguages() as $language) {
            $primary = strtolower(substr($language, 0, 2));
            if (in_array($primary, $supported, true)) {
                return $primary;
            }
        }

        return (string) config('company.default_locale', 'id');
    }

    /**
     * Read ISO 3166-1 alpha-2 country code from reverse proxy / CDN GeoIP headers when present.
     */
    public static function detectCountryCode(Request $request): ?string
    {
        $headerCandidates = [
            'CF-IPCountry',
            'X-Country-Code',
            'X-Vercel-IP-Country',
            'CloudFront-Viewer-Country',
            'X-Geo-Country',
        ];

        foreach ($headerCandidates as $header) {
            $value = $request->header($header);
            $code = self::normalizeCountryCode($value);
            if ($code !== null) {
                return $code;
            }
        }

        foreach (['GEOIP_COUNTRY_CODE', 'HTTP_GEOIP_COUNTRY_CODE'] as $serverKey) {
            $value = $request->server($serverKey);
            $code = self::normalizeCountryCode($value);
            if ($code !== null) {
                return $code;
            }
        }

        return null;
    }

    private static function normalizeCountryCode(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $code = strtoupper(trim($value));

        if (preg_match('/^[A-Z]{2}$/', $code) !== 1) {
            return null;
        }

        if (in_array($code, ['XX', 'T1'], true)) {
            return null;
        }

        return $code;
    }
}
