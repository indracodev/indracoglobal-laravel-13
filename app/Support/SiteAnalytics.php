<?php

namespace App\Support;

use App\Models\DailyPageView;
use App\Models\DailySearchQuery;
use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\SiteLink;
use App\Models\Vcard;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class SiteAnalytics
{
    /**
     * Pola User-Agent crawler/bot yang diabaikan dari statistik kunjungan manusia.
     *
     * @var list<string>
     */
    private const array BOT_PATTERNS = [
        'bot',
        'crawl',
        'spider',
        'slurp',
        'mediapartners',
        'facebookexternalhit',
        'whatsapp',
        'telegrambot',
        'linkedinbot',
        'bingpreview',
        'lighthouse',
        'headlesschrome',
        'phantomjs',
        'curl/',
        'wget/',
        'python-requests',
        'go-http-client',
        'axios/',
        'postmanruntime',
        'uptime',
        'pingdom',
        'statuscake',
    ];

    /**
     * Label Bahasa Indonesia untuk rute publik di tabel halaman populer dasbor.
     *
     * @var array<string, string>
     */
    private const array ROUTE_LABELS = [
        'home' => 'Beranda',
        'about' => 'Tentang Kami',
        'products.index' => 'Produk Konsumen',
        'products.supresso' => 'Produk Supresso',
        'products.non-supresso' => 'Produk Non-Supresso',
        'foodservice' => 'Jasa Boga',
        'equipment' => 'Mesin & Peralatan',
        'businesses' => 'Bisnis & Distribusi',
        'store' => 'Toko Daring',
        'news' => 'Berita & Acara',
        'downloads' => 'Unduhan / Brosur',
        'career' => 'Karir',
        'contact' => 'Kontak',
        'links' => 'Tautan Resmi',
        'privacy' => 'Kebijakan Privasi',
        'terms' => 'Syarat & Ketentuan',
    ];

    /**
     * Rute publik yang tidak dihitung sebagai kunjungan halaman (AJAX/file stream).
     *
     * @var list<string>
     */
    private const array EXCLUDED_ROUTES = [
        'search.products',
        'downloads.file',
        'links.redirect',
        'contact.captcha',
    ];

    public static function isBot(?string $userAgent): bool
    {
        $ua = strtolower(trim((string) $userAgent));
        if ($ua === '') {
            return true;
        }

        foreach (self::BOT_PATTERNS as $pattern) {
            if (str_contains($ua, $pattern)) {
                return true;
            }
        }

        return false;
    }

    public static function isTrackableRoute(?string $routeName): bool
    {
        return is_string($routeName)
            && $routeName !== ''
            && ! in_array($routeName, self::EXCLUDED_ROUTES, true);
    }

    public static function routeLabel(string $routeName): string
    {
        return self::ROUTE_LABELS[$routeName] ?? $routeName;
    }

    /**
     * Hash anonim harian berbasis kunci aplikasi (tidak menyimpan IP mentah).
     */
    public static function visitorHash(Request $request, string $date): string
    {
        $ip = (string) ($request->ip() ?? 'unknown');
        $ua = substr((string) $request->userAgent(), 0, 200);
        $secret = (string) config('app.key', 'indraco-analytics');

        return hash_hmac('sha256', "{$date}|{$ip}|{$ua}", $secret);
    }

    public static function recordPageView(Request $request, string $routeName, string $locale): void
    {
        if (! self::isTrackableRoute($routeName) || self::isBot($request->userAgent())) {
            return;
        }

        $safeLocale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $today = today()->toDateString();
        $now = now();
        $hash = self::visitorHash($request, $today);
        $uniqueCacheKey = "analytics:visit:{$today}:{$hash}";

        $ttlSeconds = (int) ceil($now->secondsUntilEndOfDay()) + 60;
        $isUniqueToday = self::claimOnce($request, $uniqueCacheKey, $ttlSeconds);

        try {
            $updated = self::incrementDailyRow($today, $routeName, $safeLocale, $isUniqueToday, $now);

            if ($updated === 0) {
                $inserted = DB::table('daily_page_views')->insertOrIgnore([
                    'visit_date' => $today,
                    'route_name' => $routeName,
                    'locale' => $safeLocale,
                    'views' => 1,
                    'unique_visitors' => $isUniqueToday ? 1 : 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($inserted === 0) {
                    self::incrementDailyRow($today, $routeName, $safeLocale, $isUniqueToday, $now);
                }
            }
        } catch (Throwable) {
            // Jangan sampai kegagalan pencatatan statistik mengganggu halaman publik.
        }
    }

    public static function recordNewsView(Request $request, NewsArticle $article): void
    {
        if (self::isBot($request->userAgent())) {
            return;
        }

        $today = today()->toDateString();
        $hash = self::visitorHash($request, $today);
        $dedupKey = "analytics:news:{$article->id}:{$hash}";

        if (! self::claimOnce($request, $dedupKey, 30 * 60)) {
            return;
        }

        try {
            NewsArticle::query()
                ->whereKey($article->id)
                ->increment('views_count');

            $article->views_count = (int) $article->views_count + 1;
        } catch (Throwable) {
            // Abaikan error pencatatan agar halaman berita tetap tampil normal.
        }
    }

    public static function recordVcardView(Request $request, Vcard $vcard): void
    {
        if (self::isBot($request->userAgent())) {
            return;
        }

        $today = today()->toDateString();
        $hash = self::visitorHash($request, $today);
        $dedupKey = "analytics:vcard:{$vcard->id}:{$hash}";

        if (! self::claimOnce($request, $dedupKey, 30 * 60)) {
            return;
        }

        try {
            Vcard::query()
                ->whereKey($vcard->id)
                ->increment('views_count');

            $vcard->views_count = (int) $vcard->views_count + 1;
        } catch (Throwable) {
            // Abaikan error pencatatan agar halaman vCard tetap tampil normal.
        }
    }

    public static function recordDownload(Request $request, Download $download): void
    {
        if (self::isBot($request->userAgent())) {
            return;
        }

        try {
            Download::query()
                ->whereKey($download->id)
                ->increment('downloads_count');

            $download->downloads_count = (int) $download->downloads_count + 1;
        } catch (Throwable) {
            // Abaikan error pencatatan agar berkas brosur tetap dapat diunduh.
        }
    }

    public static function recordLinkClick(Request $request, SiteLink $siteLink): void
    {
        if (self::isBot($request->userAgent())) {
            return;
        }

        $today = today()->toDateString();
        $hash = self::visitorHash($request, $today);
        $dedupKey = "analytics:link:{$siteLink->id}:{$hash}";

        if (! self::claimOnce($request, $dedupKey, 5 * 60)) {
            return;
        }

        try {
            SiteLink::query()
                ->whereKey($siteLink->id)
                ->increment('clicks_count');

            $siteLink->clicks_count = (int) $siteLink->clicks_count + 1;
        } catch (Throwable) {
            // Abaikan error pencatatan agar tautan tetap mengarah ke tujuan.
        }
    }

    public static function recordSearchQuery(Request $request, string $rawQuery, string $locale, int $resultsCount): void
    {
        if (self::isBot($request->userAgent())) {
            return;
        }

        $normalized = mb_strtolower(
            preg_replace('/\s+/u', ' ', trim($rawQuery)) ?? '',
            'UTF-8',
        );
        $normalized = mb_substr($normalized, 0, 100, 'UTF-8');

        if (mb_strlen($normalized, 'UTF-8') < 2) {
            return;
        }

        $safeLocale = in_array($locale, ['id', 'en'], true) ? $locale : 'id';
        $today = today()->toDateString();
        $now = now();
        $hash = self::visitorHash($request, $today);
        $dedupKey = 'analytics:search:'.$today.':'.$hash.':'.md5($safeLocale.'|'.$normalized);

        if (! self::claimOnce($request, $dedupKey, 120)) {
            return;
        }

        try {
            $updated = self::incrementSearchRow($today, $normalized, $safeLocale, $resultsCount, $now);

            if ($updated === 0) {
                $inserted = DB::table('daily_search_queries')->insertOrIgnore([
                    'search_date' => $today,
                    'query' => $normalized,
                    'locale' => $safeLocale,
                    'searches' => 1,
                    'last_results_count' => max(0, $resultsCount),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                if ($inserted === 0) {
                    self::incrementSearchRow($today, $normalized, $safeLocale, $resultsCount, $now);
                }
            }
        } catch (Throwable) {
            // Abaikan error pencatatan agar fitur pencarian tetap responsif.
        }
    }

    private static function incrementSearchRow(
        string $date,
        string $query,
        string $locale,
        int $resultsCount,
        Carbon $now,
    ): int {
        return DailySearchQuery::query()
            ->where('search_date', $date)
            ->where('query', $query)
            ->where('locale', $locale)
            ->update([
                'searches' => DB::raw('searches + 1'),
                'last_results_count' => max(0, $resultsCount),
                'updated_at' => $now,
            ]);
    }

    private static function incrementDailyRow(
        string $date,
        string $routeName,
        string $locale,
        bool $isUniqueToday,
        Carbon $now,
    ): int {
        $values = [
            'views' => DB::raw('views + 1'),
            'updated_at' => $now,
        ];

        if ($isUniqueToday) {
            $values['unique_visitors'] = DB::raw('unique_visitors + 1');
        }

        return DailyPageView::query()
            ->where('visit_date', $date)
            ->where('route_name', $routeName)
            ->where('locale', $locale)
            ->update($values);
    }

    /**
     * Klaim kunci deduplikasi sekali dalam TTL tertentu (Cache dengan fallback Session).
     */
    private static function claimOnce(Request $request, string $key, int $ttlSeconds): bool
    {
        try {
            return Cache::add($key, true, max(60, $ttlSeconds));
        } catch (Throwable) {
            if (! $request->hasSession()) {
                return false;
            }

            $sessionKey = "fallback_{$key}";
            if ($request->session()->has($sessionKey)) {
                return false;
            }

            $request->session()->put($sessionKey, true);

            return true;
        }
    }
}
