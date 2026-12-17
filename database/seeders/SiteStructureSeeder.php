<?php

namespace Database\Seeders;

use App\Models\CareerPortal;
use App\Models\FactoryLocation;
use App\Models\OnlineStore;
use App\Models\SalesContact;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Database\Seeder;

class SiteStructureSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['group' => 'company', 'key' => 'app_name', 'value' => ['value' => 'INDRACO GLOBAL INDONESIA'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 1],
            ['group' => 'company', 'key' => 'company_name', 'value' => ['value' => 'PT INDRACO GLOBAL INDONESIA'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 2],
            ['group' => 'company', 'key' => 'domain', 'value' => ['value' => 'www.indracoglobal.com'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 3],
            ['group' => 'company', 'key' => 'url', 'value' => ['value' => 'https://www.indracoglobal.com/'], 'is_translatable' => false, 'type' => 'url', 'sort_order' => 4],
            ['group' => 'company', 'key' => 'address', 'value' => ['id' => 'Jl. Semeru No. 133-135, Bambe, Kec. Driyorejo, Gresik 61177, Jawa Timur - Indonesia', 'en' => 'Jl. Semeru No. 133-135, Bambe, Driyorejo, Gresik 61177, East Java - Indonesia'], 'is_translatable' => true, 'type' => 'textarea', 'sort_order' => 5],
            ['group' => 'company', 'key' => 'maps_url', 'value' => ['value' => 'https://maps.app.goo.gl/vLD5kH5WLryYcZwy6'], 'is_translatable' => false, 'type' => 'url', 'sort_order' => 6],
            ['group' => 'company', 'key' => 'phone', 'value' => ['value' => '+62 31 766 8777'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 7],
            ['group' => 'company', 'key' => 'phone_2', 'value' => ['value' => '+62 31 766 7388'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 8],
            ['group' => 'company', 'key' => 'fax', 'value' => ['value' => '+62 31 766 9590'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 9],
            ['group' => 'company', 'key' => 'email', 'value' => ['value' => 'info@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 10],
            ['group' => 'sales', 'key' => 'email_getra', 'value' => ['value' => 'getra@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 11],
            ['group' => 'sales', 'key' => 'email_motra', 'value' => ['value' => 'motra@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 12],
            ['group' => 'sales', 'key' => 'email_ecom', 'value' => ['value' => 'ecom@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 13],
            ['group' => 'sales', 'key' => 'email_fopro', 'value' => ['value' => 'fopro@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 14],
            ['group' => 'sales', 'key' => 'email_fobev', 'value' => ['value' => 'fobev@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 15],
            ['group' => 'sales', 'key' => 'email_inbus', 'value' => ['value' => 'inbus@indracoglobal.com'], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 16],
            ['group' => 'structural', 'key' => 'admin_title', 'value' => ['id' => 'Panel Admin INDRACO', 'en' => 'INDRACO Admin Panel'], 'is_translatable' => true, 'type' => 'text', 'sort_order' => 17],
            ['group' => 'structural', 'key' => 'copyright_year', 'value' => ['value' => '2026'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 18],
            ['group' => 'structural', 'key' => 'footer_tagline', 'value' => ['id' => 'INDRACO roasting fine exquisite coffee since 1971.', 'en' => 'INDRACO roasting fine exquisite coffee since 1971.'], 'is_translatable' => true, 'type' => 'text', 'sort_order' => 19],
            ['group' => 'structural', 'key' => 'warranty_url', 'value' => ['value' => 'https://supresso.co.id/login'], 'is_translatable' => false, 'type' => 'url', 'sort_order' => 20],
            ['group' => 'structural', 'key' => 'youtube_hero_id', 'value' => ['value' => '3hBq81Sz_Vk'], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 21],
            ['group' => 'structural', 'key' => 'default_theme', 'value' => ['value' => 'light'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 22],
            ['group' => 'structural', 'key' => 'theme_control_style', 'value' => ['value' => 'toggle'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 23],
            ['group' => 'structural', 'key' => 'default_locale', 'value' => ['value' => 'auto'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 24],
            ['group' => 'structural', 'key' => 'admin_idle_timeout_minutes', 'value' => ['value' => '30'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 25],

            // Identitas Visual & Aset SEO (Branding)
            ['group' => 'branding', 'key' => 'logo_main_light', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 30],
            ['group' => 'branding', 'key' => 'logo_main_dark', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 31],
            ['group' => 'branding', 'key' => 'logo_navbar_light', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 32],
            ['group' => 'branding', 'key' => 'logo_navbar_dark', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 33],
            ['group' => 'branding', 'key' => 'logo_footer_light', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 34],
            ['group' => 'branding', 'key' => 'logo_footer_dark', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 35],
            ['group' => 'branding', 'key' => 'site_favicon', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'icon', 'sort_order' => 36],
            ['group' => 'branding', 'key' => 'seo_og_image', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 37],
            ['group' => 'branding', 'key' => 'auth_bg_image', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'image', 'sort_order' => 38],

            // SEO & Integrasi Eksternal
            [
                'group' => 'seo',
                'key' => 'seo_default_description',
                'value' => [
                    'id' => 'PT. INDRACO GLOBAL INDONESIA — Perusahaan FMCG terkemuka di Indonesia sejak 1971 dengan rangkaian produk kopi, minuman, jasa boga, serta mesin dan peralatan kopi berkualitas.',
                    'en' => 'PT. INDRACO GLOBAL INDONESIA — Leading Indonesian FMCG company since 1971 offering specialty coffee, beverages, food service solutions, and coffee machines.',
                ],
                'is_translatable' => true,
                'type' => 'textarea',
                'sort_order' => 40,
            ],
            ['group' => 'seo', 'key' => 'google_site_verification', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 41],
            ['group' => 'seo', 'key' => 'google_analytics_id', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'text', 'sort_order' => 42],

            // Notifikasi Surel Pesan Kontak
            ['group' => 'notifications', 'key' => 'contact_notify_enabled', 'value' => ['value' => '0'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 50],
            ['group' => 'notifications', 'key' => 'contact_notify_email', 'value' => ['value' => ''], 'is_translatable' => false, 'type' => 'email', 'sort_order' => 51],

            // Optimasi & Batas Media Gambar
            ['group' => 'media', 'key' => 'media_max_dimension', 'value' => ['value' => '1200'], 'is_translatable' => false, 'type' => 'number', 'sort_order' => 60],
            ['group' => 'media', 'key' => 'media_wide_max_dimension', 'value' => ['value' => '1920'], 'is_translatable' => false, 'type' => 'number', 'sort_order' => 61],
            ['group' => 'media', 'key' => 'media_target_max_kb', 'value' => ['value' => '500'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 62],
            ['group' => 'media', 'key' => 'media_upload_max_mb', 'value' => ['value' => '4'], 'is_translatable' => false, 'type' => 'select', 'sort_order' => 63],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(['key' => $setting['key']], $setting);
        }

        $salesContacts = [
            ['group' => SalesContact::GROUP_DOMESTIC, 'label' => 'General Trade', 'email' => 'getra@indracoglobal.com', 'is_foreign_term' => true, 'sort_order' => 1],
            ['group' => SalesContact::GROUP_DOMESTIC, 'label' => 'Modern Trade', 'email' => 'motra@indracoglobal.com', 'is_foreign_term' => true, 'sort_order' => 2],
            ['group' => SalesContact::GROUP_DOMESTIC, 'label' => 'E-commerce', 'email' => 'ecom@indracoglobal.com', 'is_foreign_term' => true, 'sort_order' => 3],
            ['group' => SalesContact::GROUP_DOMESTIC, 'label' => 'Food Service', 'email' => 'fopro@indracoglobal.com', 'is_foreign_term' => true, 'sort_order' => 4],
            ['group' => SalesContact::GROUP_DOMESTIC, 'label' => 'F&B Services', 'email' => 'fobev@indracoglobal.com', 'is_foreign_term' => true, 'sort_order' => 5],
            ['group' => SalesContact::GROUP_INTERNATIONAL, 'label' => 'International Business', 'email' => 'inbus@indracoglobal.com', 'is_foreign_term' => true, 'sort_order' => 1],
        ];

        foreach ($salesContacts as $contact) {
            SalesContact::query()->updateOrCreate(
                ['group' => $contact['group'], 'label' => $contact['label']],
                array_merge($contact, ['is_active' => true]),
            );
        }

        $socialLinks = [
            ['platform' => 'facebook', 'name' => 'Facebook', 'url' => 'https://www.facebook.com/indraco.official', 'sort_order' => 1],
            ['platform' => 'instagram', 'name' => 'Instagram', 'url' => 'https://www.instagram.com/indraco/', 'sort_order' => 2],
            ['platform' => 'youtube', 'name' => 'YouTube', 'url' => 'https://www.youtube.com/@indracogroup', 'sort_order' => 3],
            ['platform' => 'tiktok', 'name' => 'TikTok', 'url' => 'https://www.tiktok.com/@indracostore', 'sort_order' => 4],
            ['platform' => 'linkedin', 'name' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/indraco-group/', 'sort_order' => 5],
        ];

        foreach ($socialLinks as $social) {
            SocialLink::query()->updateOrCreate(
                ['platform' => $social['platform']],
                array_merge($social, ['is_active' => true]),
            );
        }

        $this->call(SiteLinkSeeder::class);

        $stores = [
            [
                'type' => OnlineStore::TYPE_OFFICIAL,
                'slug' => 'supresso',
                'name' => 'Supresso',
                'url' => 'https://supresso.com/',
                'logo_light' => 'assets/images/logo-supresso-typograph.png',
                'logo_dark' => 'assets/images/logo-supresso-typograph-invert.png',
                'sort_order' => 1,
            ],
            [
                'type' => OnlineStore::TYPE_OFFICIAL,
                'slug' => 'indraco-store',
                'name' => 'INDRACO Store',
                'url' => 'https://www.indracostore.com/',
                'logo_light' => 'assets/images/logo-indracostore.png',
                'logo_dark' => 'assets/images/logo-indracostore-invert.png',
                'sort_order' => 2,
            ],
            [
                'type' => OnlineStore::TYPE_MARKETPLACE,
                'slug' => 'tokopedia',
                'name' => 'Tokopedia',
                'url' => 'https://www.tokopedia.com/indracoofficial',
                'logo_light' => 'assets/images/logo-tokopedia.png',
                'logo_dark' => 'assets/images/logo-tokopedia-invert.png',
                'sort_order' => 1,
            ],
            [
                'type' => OnlineStore::TYPE_MARKETPLACE,
                'slug' => 'shopee',
                'name' => 'Shopee',
                'url' => 'https://shopee.co.id/indracoofficial',
                'logo_light' => 'assets/images/logo-shopee.png',
                'logo_dark' => 'assets/images/logo-shopee-invert.png',
                'sort_order' => 2,
            ],
            [
                'type' => OnlineStore::TYPE_MARKETPLACE,
                'slug' => 'lazada',
                'name' => 'Lazada',
                'url' => 'https://www.lazada.co.id/shop/indraco/',
                'logo_light' => 'assets/images/logo-lazada.png',
                'logo_dark' => 'assets/images/logo-lazada-invert.png',
                'sort_order' => 3,
            ],
            [
                'type' => OnlineStore::TYPE_MARKETPLACE,
                'slug' => 'blibli',
                'name' => 'Blibli',
                'url' => 'https://www.blibli.com/merchant/indraco/INT-60044',
                'logo_light' => 'assets/images/logo-blibli.png',
                'logo_dark' => 'assets/images/logo-blibli-invert.png',
                'sort_order' => 4,
            ],
            [
                'type' => OnlineStore::TYPE_MARKETPLACE,
                'slug' => 'tiktok-shop',
                'name' => 'TikTok Shop',
                'url' => 'https://www.tiktok.com/@indracostore',
                'logo_light' => 'assets/images/logo-tiktok-shop.png',
                'logo_dark' => 'assets/images/logo-tiktok-shop-invert.png',
                'sort_order' => 5,
            ],
        ];

        foreach ($stores as $store) {
            OnlineStore::query()->updateOrCreate(
                ['slug' => $store['slug']],
                array_merge($store, ['is_active' => true]),
            );
        }

        $careerPortals = [
            [
                'slug' => 'jobstreet',
                'name' => 'JobStreet',
                'url' => 'https://id.jobstreet.com/id/companies/indraco-168551422470741',
                'logo_light' => 'assets/images/JobS.png',
                'logo_dark' => 'assets/images/JobS-invert.png',
                'sort_order' => 1,
            ],
            [
                'slug' => 'linkedin',
                'name' => 'LinkedIn',
                'url' => 'https://www.linkedin.com/company/indraco-group/posts/?feedView=all',
                'logo_light' => 'assets/images/LinkedIn.png',
                'logo_dark' => 'assets/images/LinkedIn-invert.png',
                'sort_order' => 2,
            ],
        ];

        foreach ($careerPortals as $portal) {
            CareerPortal::query()->updateOrCreate(
                ['slug' => $portal['slug']],
                array_merge($portal, ['is_active' => true]),
            );
        }

        $factories = [
            [
                'slug' => 'bambe-gresik',
                'company_name' => 'PT INDRACO GLOBAL INDONESIA',
                'subtitle' => [
                    'id' => 'Fasilitas Produksi Driyorejo, Gresik',
                    'en' => 'Driyorejo Production Facility, Gresik',
                ],
                'address' => [
                    'id' => 'Jl. Semeru No. 133-135, Bambe, Kec. Driyorejo, Gresik 61177, Jawa Timur - Indonesia',
                    'en' => 'Jl. Semeru No. 133-135, Bambe, Driyorejo, Gresik 61177, East Java - Indonesia',
                ],
                'maps_url' => 'https://maps.app.goo.gl/vLD5kH5WLryYcZwy6',
                'image' => 'assets/images/factory-bambe.jpg',
                'sort_order' => 1,
            ],
            [
                'slug' => 'dumai',
                'company_name' => 'PT INDRACO GLOBAL INDONESIA',
                'subtitle' => [
                    'id' => 'Fasilitas Produksi Dumai',
                    'en' => 'Dumai Production Facility',
                ],
                'address' => [
                    'id' => 'Jl. Pemuda Darat No. 11, Kel. Pangkalan Sesai, Dumai Barat 28824 - Riau',
                    'en' => 'Jl. Pemuda Darat No. 11, Pangkalan Sesai, West Dumai 28824 - Riau',
                ],
                'maps_url' => 'https://maps.app.goo.gl/tmydyGwYoZvcbBVv5',
                'image' => 'assets/images/factory-dumai.jpg',
                'sort_order' => 2,
            ],
        ];

        foreach ($factories as $factory) {
            FactoryLocation::query()->updateOrCreate(
                ['slug' => $factory['slug']],
                array_merge($factory, ['is_active' => true]),
            );
        }
    }
}
