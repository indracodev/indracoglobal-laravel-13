<?php

namespace App\Support;

use App\Models\CareerPortal;
use App\Models\FactoryLocation;
use App\Models\OnlineStore;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteData
{
    private const string CACHE_KEY_PREFIX = 'indraco.site_data.';

    /**
     * In-memory request memoization to avoid redundant cache/DB reads across multiple views.
     *
     * @var array<string, mixed>
     */
    private static array $memo = [];

    /**
     * Clear all cached structural site data after an admin update.
     */
    public static function clearCache(): void
    {
        self::$memo = [];

        foreach (['settings', 'social_links', 'online_stores', 'career_portals', 'factories'] as $suffix) {
            Cache::forget(self::CACHE_KEY_PREFIX.$suffix);
        }
    }

    /**
     * Retrieve all site settings keyed by their unique key.
     *
     * @return Collection<string, SiteSetting>
     */
    public static function settings(): Collection
    {
        if (isset(self::$memo['settings'])) {
            /** @var Collection<string, SiteSetting> */
            return self::$memo['settings'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'settings', 3600, static function (): array {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            return SiteSetting::query()
                ->orderBy('sort_order')
                ->get()
                ->map(static fn (SiteSetting $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<string, SiteSetting> $collection */
        $collection = SiteSetting::hydrate($rows)->keyBy('key');

        return self::$memo['settings'] = $collection;
    }

    /**
     * Resolve a single setting value with fallback to config/company.php.
     */
    public static function setting(string $key, ?string $locale = null, string $default = ''): string
    {
        $record = self::settings()->get($key);

        if ($record instanceof SiteSetting) {
            $resolved = $record->resolvedValue($locale, '');
            if ($resolved !== '') {
                return $resolved;
            }
        }

        $fallbackMap = [
            'app_name' => 'company.name',
            'company_name' => 'company.company',
            'domain' => 'company.domain',
            'url' => 'company.url',
            'address' => 'company.address',
            'maps_url' => 'company.maps_url',
            'phone' => 'company.phone',
            'phone_2' => 'company.phone_2',
            'fax' => 'company.fax',
            'email' => 'company.email',
            'email_getra' => 'company.emails.getra',
            'email_motra' => 'company.emails.motra',
            'email_ecom' => 'company.emails.ecom',
            'email_fopro' => 'company.emails.fopro',
            'email_fobev' => 'company.emails.fobev',
            'email_inbus' => 'company.emails.inbus',
            'admin_title' => 'company.admin_title',
            'copyright_year' => 'company.year',
            'warranty_url' => 'company.warranty_url',
            'youtube_hero_id' => 'company.youtube_hero_id',
        ];

        if (isset($fallbackMap[$key])) {
            $configValue = config($fallbackMap[$key]);
            if (is_string($configValue) && $configValue !== '') {
                return $configValue;
            }
        }

        return $default;
    }

    /**
     * @return Collection<int, SocialLink>
     */
    public static function socialLinks(): Collection
    {
        if (isset(self::$memo['social_links'])) {
            /** @var Collection<int, SocialLink> */
            return self::$memo['social_links'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'social_links', 3600, static function (): array {
            if (! Schema::hasTable('social_links')) {
                return [];
            }

            return SocialLink::active()
                ->get()
                ->map(static fn (SocialLink $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<int, SocialLink> $collection */
        $collection = SocialLink::hydrate($rows);

        return self::$memo['social_links'] = $collection;
    }

    /**
     * @return Collection<int, OnlineStore>
     */
    public static function onlineStores(?string $type = null): Collection
    {
        if (! isset(self::$memo['online_stores'])) {
            $rows = Cache::remember(self::CACHE_KEY_PREFIX.'online_stores', 3600, static function (): array {
                if (! Schema::hasTable('online_stores')) {
                    return [];
                }

                return OnlineStore::active()
                    ->get()
                    ->map(static fn (OnlineStore $model): array => $model->getAttributes())
                    ->all();
            });

            self::$memo['online_stores'] = OnlineStore::hydrate($rows);
        }

        /** @var Collection<int, OnlineStore> $all */
        $all = self::$memo['online_stores'];

        if ($type === null) {
            return $all;
        }

        return $all->where('type', $type)->values();
    }

    /**
     * @return Collection<int, CareerPortal>
     */
    public static function careerPortals(): Collection
    {
        if (isset(self::$memo['career_portals'])) {
            /** @var Collection<int, CareerPortal> */
            return self::$memo['career_portals'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'career_portals', 3600, static function (): array {
            if (! Schema::hasTable('career_portals')) {
                return [];
            }

            return CareerPortal::active()
                ->get()
                ->map(static fn (CareerPortal $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<int, CareerPortal> $collection */
        $collection = CareerPortal::hydrate($rows);

        return self::$memo['career_portals'] = $collection;
    }

    /**
     * @return Collection<int, FactoryLocation>
     */
    public static function factories(): Collection
    {
        if (isset(self::$memo['factories'])) {
            /** @var Collection<int, FactoryLocation> */
            return self::$memo['factories'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'factories', 3600, static function (): array {
            if (! Schema::hasTable('factories')) {
                return [];
            }

            return FactoryLocation::active()
                ->get()
                ->map(static fn (FactoryLocation $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<int, FactoryLocation> $collection */
        $collection = FactoryLocation::hydrate($rows);

        return self::$memo['factories'] = $collection;
    }

    /**
     * Resolve a stored media path (public storage, template asset, or external URL) into a valid browser URL.
     */
    public static function mediaUrl(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $trimmed = trim($path);

        if (str_contains($trimmed, '..') || str_contains($trimmed, "\0")) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $trimmed) === 1) {
            return $trimmed;
        }

        $normalized = ltrim($trimmed, '/');

        if (str_starts_with($normalized, 'template/') || str_starts_with($normalized, 'assets/') || str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/'.$normalized);
    }
}
