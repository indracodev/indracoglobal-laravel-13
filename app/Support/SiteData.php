<?php

namespace App\Support;

use App\Models\Brand;
use App\Models\CareerPortal;
use App\Models\ContactMessage;
use App\Models\EquipmentCategory;
use App\Models\EquipmentItem;
use App\Models\FactoryLocation;
use App\Models\FoodserviceItem;
use App\Models\OnlineStore;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\ProductCategory;
use App\Models\SalesContact;
use App\Models\SiteLink;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SiteData
{
    private const string CACHE_KEY_PREFIX = 'indraco.site_data.';

    /**
     * Built-in static fallback paths (relative to public/) for global branding & SEO assets.
     *
     * @var array<string, string>
     */
    public const array BRANDING_DEFAULTS = [
        'logo_main_light' => 'assets/images/logo-indraco.png',
        'logo_main_dark' => 'assets/images/logo-indraco-invert.png',
        'logo_navbar_light' => 'assets/images/logo-indraco-est.png',
        'logo_navbar_dark' => 'assets/images/logo-indraco-est-invert.png',
        'logo_footer_light' => 'assets/images/logo-indraco-dark.png',
        'logo_footer_dark' => 'assets/images/logo-indraco-light.png',
        'site_favicon' => 'assets/images/icon-indraco.ico',
        'seo_og_image' => 'assets/images/og-indraco.jpg',
        'auth_bg_image' => 'assets/images/bg-bambe.jpg',
    ];

    /**
     * In-memory request memoization to avoid redundant cache/DB reads across multiple views.
     *
     * @var array<string, mixed>
     */
    private static array $memo = [];

    /**
     * Reset in-memory request memoization (useful for multi-request tests or long-lived workers).
     */
    public static function resetMemo(): void
    {
        self::$memo = [];
    }

    /**
     * Clear all cached structural & catalog navigation data after an admin update.
     */
    public static function clearCache(): void
    {
        self::$memo = [];

        $suffixes = [
            'settings',
            'social_links',
            'site_links',
            'online_stores',
            'career_portals',
            'factories',
            'sales_contacts',
            'product_categories',
            'brands',
            'foodservice_items',
            'equipment_categories',
            'equipment_items',
            'pages',
            'page_sections',
            'unread_messages',
        ];

        foreach ($suffixes as $suffix) {
            Cache::forget(self::CACHE_KEY_PREFIX.$suffix);
        }

        Cache::forget('indraco.sitemap.xml');
    }

    /**
     * Retrieve cached unread contact messages count for the admin sidebar & dashboard.
     */
    public static function unreadMessagesCount(): int
    {
        if (isset(self::$memo['unread_messages'])) {
            return (int) self::$memo['unread_messages'];
        }

        $count = (int) Cache::remember(self::CACHE_KEY_PREFIX.'unread_messages', 300, static function (): int {
            return ContactMessage::query()->where('is_read', false)->count();
        });

        return self::$memo['unread_messages'] = $count;
    }

    /**
     * Clear cached unread contact messages counter after create, read, or delete.
     */
    public static function clearUnreadMessagesCache(): void
    {
        unset(self::$memo['unread_messages']);
        Cache::forget(self::CACHE_KEY_PREFIX.'unread_messages');
    }

    /**
     * Resolve the canonical INDRACO Store OnlineStore record if active.
     */
    public static function indracoStore(): ?OnlineStore
    {
        $store = self::onlineStores(OnlineStore::TYPE_OFFICIAL)
            ->firstWhere('slug', 'indraco-store');

        return $store instanceof OnlineStore ? $store : null;
    }

    /**
     * Resolve the canonical INDRACO Store URL from OnlineStore records with config fallback.
     */
    public static function indracoStoreUrl(): string
    {
        $url = self::indracoStore()?->url;

        return is_string($url) && trim($url) !== ''
            ? $url
            : (string) config('company.indraco_store_url', 'https://indracostore.com');
    }

    /**
     * Resolve public URL for a branding/SEO asset setting with built-in fallback.
     */
    public static function brandingUrl(string $key): string
    {
        $custom = self::setting($key, null, '');
        if ($custom !== '') {
            $url = self::mediaUrl($custom);
            if ($url !== null) {
                return $url;
            }
        }

        $fallback = self::BRANDING_DEFAULTS[$key] ?? '';

        return $fallback !== '' ? asset($fallback) : '';
    }

    /**
     * Determine whether a branding asset key currently uses a custom uploaded path.
     */
    public static function brandingIsCustom(string $key): bool
    {
        return self::setting($key, null, '') !== '';
    }

    /**
     * Resolve a safe local filesystem path for a branding asset (used e.g. by Dompdf PDF reports).
     */
    public static function brandingLocalPath(string $key): ?string
    {
        $custom = self::setting($key, null, '');
        if ($custom !== '' && ! str_contains($custom, '..') && ! str_contains($custom, "\0")) {
            $normalized = ltrim(trim($custom), '/');
            if (str_starts_with($normalized, 'assets/')) {
                $candidate = public_path($normalized);
                if (is_file($candidate) && is_readable($candidate)) {
                    return $candidate;
                }
            } elseif (preg_match('/^https?:\/\//i', $normalized) !== 1) {
                $relative = str_starts_with($normalized, 'storage/')
                    ? substr($normalized, strlen('storage/'))
                    : $normalized;

                if ($relative !== '' && Storage::disk('public')->exists($relative)) {
                    $candidate = Storage::disk('public')->path($relative);
                    if (is_file($candidate) && is_readable($candidate)) {
                        return $candidate;
                    }
                }
            }
        }

        $fallback = self::BRANDING_DEFAULTS[$key] ?? '';
        if ($fallback !== '') {
            $candidate = public_path($fallback);
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Determine the MIME type string for a favicon URL based on its file extension.
     */
    public static function faviconMimeType(string $url): string
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($ext) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/x-icon',
        };
    }

    /**
     * Resolve a strictly validated Google Search Console site verification token, or null.
     */
    public static function googleSiteVerification(): ?string
    {
        $token = trim(self::setting('google_site_verification', null, ''));

        return preg_match('/^[A-Za-z0-9_-]{10,128}$/', $token) === 1 ? $token : null;
    }

    /**
     * Resolve a strictly validated Google Analytics 4 Measurement ID (G-XXXXXXXXXX), or null.
     */
    public static function googleAnalyticsId(): ?string
    {
        $id = strtoupper(trim(self::setting('google_analytics_id', null, '')));

        return preg_match('/^G-[A-Z0-9]{6,12}$/', $id) === 1 ? $id : null;
    }

    /**
     * Resolve maximum dimension (px) for standard uploaded images (clamped 600..2400).
     */
    public static function mediaMaxDimension(): int
    {
        $raw = self::setting('media_max_dimension', null, '1200');
        $px = is_numeric($raw) ? (int) $raw : 1200;

        return max(600, min(2400, $px));
    }

    /**
     * Resolve maximum dimension (px) for wide/background uploaded images (clamped 1200..2560).
     */
    public static function mediaWideMaxDimension(): int
    {
        $raw = self::setting('media_wide_max_dimension', null, '1920');
        $px = is_numeric($raw) ? (int) $raw : 1920;

        return max(1200, min(2560, $px));
    }

    /**
     * Resolve target compressed output file size in KB (300|500|750|1000).
     */
    public static function mediaTargetMaxKb(): int
    {
        $raw = self::setting('media_target_max_kb', null, '500');
        $kb = is_numeric($raw) ? (int) $raw : 500;

        return in_array($kb, [300, 500, 750, 1000], true) ? $kb : 500;
    }

    /**
     * Resolve maximum raw upload file size allowed before optimization in MB (2|4|6|8).
     */
    public static function mediaUploadMaxMb(): int
    {
        $raw = self::setting('media_upload_max_mb', null, '4');
        $mb = is_numeric($raw) ? (int) $raw : 4;

        return in_array($mb, [2, 4, 6, 8], true) ? $mb : 4;
    }

    /**
     * Resolve maximum raw upload file size in KB for Laravel validation rules.
     */
    public static function mediaUploadMaxKb(): int
    {
        return self::mediaUploadMaxMb() * 1024;
    }

    /**
     * Report PHP server upload_max_filesize / post_max_size for admin guidance.
     */
    public static function phpUploadMaxLabel(): string
    {
        $upload = (string) ini_get('upload_max_filesize');
        $post = (string) ini_get('post_max_size');

        if ($upload === '' && $post === '') {
            return '';
        }

        return sprintf('upload_max_filesize: %s, post_max_size: %s', $upload ?: '-', $post ?: '-');
    }

    /**
     * Resolve the recipient email for contact form notifications if enabled, or null.
     */
    public static function contactNotificationEmail(): ?string
    {
        if (self::setting('contact_notify_enabled', null, '0') !== '1') {
            return null;
        }

        $target = trim(self::setting('contact_notify_email', null, ''));
        if ($target === '') {
            $target = trim(self::setting('email', null, ''));
        }

        return filter_var($target, FILTER_VALIDATE_EMAIL) !== false ? $target : null;
    }

    /**
     * Retrieve active sales contacts, optionally filtered by group (domestic|international).
     *
     * @return Collection<int, SalesContact>
     */
    public static function salesContacts(?string $group = null): Collection
    {
        if (! isset(self::$memo['sales_contacts'])) {
            $rows = Cache::remember(self::CACHE_KEY_PREFIX.'sales_contacts', 3600, static function (): array {
                if (! Schema::hasTable('sales_contacts')) {
                    return [];
                }

                return SalesContact::active()
                    ->get()
                    ->map(static fn (SalesContact $model): array => $model->getAttributes())
                    ->all();
            });

            self::$memo['sales_contacts'] = SalesContact::hydrate($rows);
        }

        /** @var Collection<int, SalesContact> $all */
        $all = self::$memo['sales_contacts'];

        if ($group === null) {
            return $all;
        }

        return $all->where('group', $group)->values();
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
     * Resolve configured initial site theme for first-time visitors (light|dark|auto).
     */
    public static function defaultTheme(): string
    {
        $value = self::setting('default_theme', null, 'light');

        return in_array($value, ['light', 'dark', 'auto'], true) ? $value : 'light';
    }

    /**
     * Resolve configured theme switcher control style (toggle|dropdown).
     */
    public static function themeControlStyle(): string
    {
        $value = self::setting('theme_control_style', null, 'toggle');

        return in_array($value, ['toggle', 'dropdown'], true) ? $value : 'toggle';
    }

    /**
     * Resolve configured initial site language for first-time visitors (id|en|auto).
     */
    public static function defaultLocale(): string
    {
        $value = self::setting('default_locale', null, 'auto');

        return in_array($value, ['id', 'en', 'auto'], true) ? $value : 'auto';
    }

    /**
     * Resolve configured admin idle auto-logout timeout in minutes (0 disables timer).
     */
    public static function adminIdleTimeoutMinutes(): int
    {
        $raw = self::setting('admin_idle_timeout_minutes', null, '30');
        $minutes = is_numeric($raw) ? (int) $raw : 30;

        return in_array($minutes, [0, 5, 15, 30, 60, 120], true) ? $minutes : 30;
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
     * @return Collection<int, SiteLink>
     */
    public static function siteLinks(): Collection
    {
        if (isset(self::$memo['site_links'])) {
            /** @var Collection<int, SiteLink> */
            return self::$memo['site_links'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'site_links', 3600, static function (): array {
            if (! Schema::hasTable('site_links')) {
                return [];
            }

            return SiteLink::active()
                ->get()
                ->map(static fn (SiteLink $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<int, SiteLink> $collection */
        $collection = SiteLink::hydrate($rows);

        return self::$memo['site_links'] = $collection;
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
     * @return Collection<int, ProductCategory>
     */
    public static function productCategories(): Collection
    {
        if (isset(self::$memo['product_categories'])) {
            /** @var Collection<int, ProductCategory> */
            return self::$memo['product_categories'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'product_categories', 3600, static function (): array {
            if (! Schema::hasTable('product_categories')) {
                return [];
            }

            return ProductCategory::active()
                ->get()
                ->map(static fn (ProductCategory $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<int, ProductCategory> $collection */
        $collection = ProductCategory::hydrate($rows);

        return self::$memo['product_categories'] = $collection;
    }

    /**
     * Active brands with hydrated category relation (no N+1 queries, plain-array cached).
     *
     * @return Collection<int, Brand>
     */
    public static function brands(): Collection
    {
        if (isset(self::$memo['brands'])) {
            /** @var Collection<int, Brand> */
            return self::$memo['brands'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'brands', 3600, static function (): array {
            if (! Schema::hasTable('brands')) {
                return [];
            }

            return Brand::active()
                ->get()
                ->map(static fn (Brand $model): array => $model->getAttributes())
                ->all();
        });

        $categoriesById = self::productCategories()->keyBy('id');

        /** @var Collection<int, Brand> $collection */
        $collection = Brand::hydrate($rows);
        foreach ($collection as $brand) {
            $brand->setRelation('category', $categoriesById->get($brand->product_category_id));
        }

        return self::$memo['brands'] = $collection;
    }

    /**
     * @return Collection<int, FoodserviceItem>
     */
    public static function foodserviceItems(): Collection
    {
        if (isset(self::$memo['foodservice_items'])) {
            /** @var Collection<int, FoodserviceItem> */
            return self::$memo['foodservice_items'];
        }

        $rows = Cache::remember(self::CACHE_KEY_PREFIX.'foodservice_items', 3600, static function (): array {
            if (! Schema::hasTable('foodservice_items')) {
                return [];
            }

            return FoodserviceItem::active()
                ->get()
                ->map(static fn (FoodserviceItem $model): array => $model->getAttributes())
                ->all();
        });

        /** @var Collection<int, FoodserviceItem> $collection */
        $collection = FoodserviceItem::hydrate($rows);

        return self::$memo['foodservice_items'] = $collection;
    }

    /**
     * Active equipment categories with hydrated active items relation (no N+1, plain-array cached).
     *
     * @return Collection<int, EquipmentCategory>
     */
    public static function equipmentCategories(): Collection
    {
        if (isset(self::$memo['equipment_categories'])) {
            /** @var Collection<int, EquipmentCategory> */
            return self::$memo['equipment_categories'];
        }

        $catRows = Cache::remember(self::CACHE_KEY_PREFIX.'equipment_categories', 3600, static function (): array {
            if (! Schema::hasTable('equipment_categories')) {
                return [];
            }

            return EquipmentCategory::active()
                ->get()
                ->map(static fn (EquipmentCategory $model): array => $model->getAttributes())
                ->all();
        });

        $itemRows = Cache::remember(self::CACHE_KEY_PREFIX.'equipment_items', 3600, static function (): array {
            if (! Schema::hasTable('equipment_items')) {
                return [];
            }

            return EquipmentItem::active()
                ->get()
                ->map(static fn (EquipmentItem $model): array => $model->getAttributes())
                ->all();
        });

        $itemsByCategory = EquipmentItem::hydrate($itemRows)->groupBy('equipment_category_id');

        /** @var Collection<int, EquipmentCategory> $categories */
        $categories = EquipmentCategory::hydrate($catRows);
        foreach ($categories as $category) {
            $category->setRelation('items', $itemsByCategory->get($category->id, new Collection));
        }

        return self::$memo['equipment_categories'] = $categories;
    }

    /**
     * Retrieve an active CMS page by slug (plain-array cached, hydrated safely).
     */
    public static function page(string $slug): ?Page
    {
        if (! isset(self::$memo['pages'])) {
            $rows = Cache::remember(self::CACHE_KEY_PREFIX.'pages', 3600, static function (): array {
                if (! Schema::hasTable('pages')) {
                    return [];
                }

                return Page::query()
                    ->where('is_active', true)
                    ->get()
                    ->map(static fn (Page $model): array => $model->getAttributes())
                    ->all();
            });

            self::$memo['pages'] = Page::hydrate($rows)->keyBy('slug');
        }

        /** @var Collection<string, Page> $pages */
        $pages = self::$memo['pages'];

        return $pages->get($slug);
    }

    /**
     * Retrieve ALL sections (active and inactive) for a CMS page keyed by section_key (plain-array cached).
     *
     * @return Collection<string, PageSection>
     */
    public static function allPageSections(string $pageSlug): Collection
    {
        if (! isset(self::$memo['page_sections'])) {
            $rows = Cache::remember(self::CACHE_KEY_PREFIX.'page_sections', 3600, static function (): array {
                if (! Schema::hasTable('page_sections')) {
                    return [];
                }

                return PageSection::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                    ->map(static fn (PageSection $model): array => $model->getAttributes())
                    ->all();
            });

            self::$memo['page_sections'] = PageSection::hydrate($rows)->groupBy('page_id');
        }

        $page = self::page($pageSlug);
        if (! $page instanceof Page) {
            return new Collection;
        }

        /** @var Collection<int, Collection<int, PageSection>> $grouped */
        $grouped = self::$memo['page_sections'];

        /** @var Collection<int, PageSection> $forPage */
        $forPage = $grouped->get($page->id, new Collection);

        return $forPage->keyBy('section_key');
    }

    /**
     * Retrieve all active sections for a CMS page keyed by section_key (plain-array cached).
     *
     * @return Collection<string, PageSection>
     */
    public static function pageSections(string $pageSlug): Collection
    {
        return self::allPageSections($pageSlug)
            ->filter(static fn (PageSection $section): bool => (bool) $section->is_active);
    }

    /**
     * Retrieve a single active section for a CMS page by its section_key.
     */
    public static function pageSection(string $pageSlug, string $sectionKey): ?PageSection
    {
        return self::pageSections($pageSlug)->get($sectionKey);
    }

    /**
     * Determine whether a section record exists in DB and was explicitly deactivated by an admin.
     */
    public static function isSectionDisabled(string $pageSlug, string $sectionKey): bool
    {
        $record = self::allPageSections($pageSlug)->get($sectionKey);

        return $record instanceof PageSection && ! $record->is_active;
    }

    /**
     * Determine whether any section (active or inactive) exists for a page with the given key prefix.
     */
    public static function hasPageSectionsWithPrefix(string $pageSlug, string $prefix): bool
    {
        return self::allPageSections($pageSlug)
            ->contains(static fn (PageSection $section): bool => str_starts_with($section->section_key, $prefix));
    }

    /**
     * Retrieve ordered active sections for a CMS page whose section_key starts with $prefix.
     *
     * @return Collection<int, PageSection>
     */
    public static function pageSectionsByPrefix(string $pageSlug, string $prefix): Collection
    {
        return self::pageSections($pageSlug)
            ->filter(static fn (PageSection $section): bool => str_starts_with($section->section_key, $prefix))
            ->values();
    }

    /**
     * Render a 5-dot visual rating scale (e.g. 3.5 -> "● ● ● ◐ ○") for Supresso coffee profiles.
     */
    public static function ratingDots(?float $score): string
    {
        $clamped = max(0.0, min(5.0, (float) ($score ?? 0)));
        $dots = [];

        for ($i = 1; $i <= 5; $i++) {
            if ($clamped >= $i) {
                $dots[] = '●';
            } elseif ($clamped >= ($i - 0.5)) {
                $dots[] = '◐';
            } else {
                $dots[] = '○';
            }
        }

        return implode(' ', $dots);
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

        if (str_starts_with($normalized, 'template/assets/')) {
            $normalized = 'assets/'.substr($normalized, strlen('template/assets/'));
        }

        if (str_starts_with($normalized, 'assets/') || str_starts_with($normalized, 'storage/')) {
            return asset($normalized);
        }

        return asset('storage/'.$normalized);
    }

    /**
     * Resolve a local public asset URL with an automatic filemtime cache-busting query string.
     */
    public static function assetUrl(string $path): string
    {
        $normalized = ltrim(trim($path), '/');
        if ($normalized === '' || str_contains($normalized, '..') || str_contains($normalized, "\0")) {
            return asset($normalized);
        }

        $memoKey = 'asset_url:'.$normalized;
        if (isset(self::$memo[$memoKey]) && is_string(self::$memo[$memoKey])) {
            return self::$memo[$memoKey];
        }

        $url = asset($normalized);
        $fullPath = public_path($normalized);
        if (is_file($fullPath)) {
            $mtime = @filemtime($fullPath);
            if ($mtime !== false) {
                $url .= '?v='.$mtime;
            }
        }

        return self::$memo[$memoKey] = $url;
    }
}
