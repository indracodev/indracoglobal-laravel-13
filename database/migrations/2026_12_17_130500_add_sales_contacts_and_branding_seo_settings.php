<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sales_contacts')) {
            Schema::create('sales_contacts', function (Blueprint $table): void {
                $table->id();
                $table->string('group', 30)->index();
                $table->string('label', 120);
                $table->string('email', 255);
                $table->boolean('is_foreign_term')->default(true);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->index(['group', 'is_active', 'sort_order']);
            });
        }

        $now = now();

        if (Schema::hasTable('site_settings')) {
            $newSettings = [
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
            ];

            foreach ($newSettings as $setting) {
                $exists = DB::table('site_settings')->where('key', $setting['key'])->exists();
                if (! $exists) {
                    DB::table('site_settings')->insert([
                        'group' => $setting['group'],
                        'key' => $setting['key'],
                        'value' => json_encode($setting['value'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'is_translatable' => $setting['is_translatable'],
                        'type' => $setting['type'],
                        'sort_order' => $setting['sort_order'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        if (Schema::hasTable('sales_contacts') && DB::table('sales_contacts')->count() === 0) {
            $existingSalesEmails = [];
            if (Schema::hasTable('site_settings')) {
                $rows = DB::table('site_settings')
                    ->whereIn('key', ['email_getra', 'email_motra', 'email_ecom', 'email_fopro', 'email_fobev', 'email_inbus'])
                    ->get(['key', 'value']);

                foreach ($rows as $row) {
                    $decoded = json_decode((string) $row->value, true);
                    $val = is_array($decoded) ? trim((string) ($decoded['value'] ?? '')) : '';
                    if ($val !== '') {
                        $existingSalesEmails[$row->key] = $val;
                    }
                }
            }

            $defaults = [
                [
                    'group' => 'domestic',
                    'label' => 'General Trade',
                    'email' => $existingSalesEmails['email_getra'] ?? (string) config('company.emails.getra', 'getra@indracoglobal.com'),
                    'is_foreign_term' => true,
                    'sort_order' => 1,
                ],
                [
                    'group' => 'domestic',
                    'label' => 'Modern Trade',
                    'email' => $existingSalesEmails['email_motra'] ?? (string) config('company.emails.motra', 'motra@indracoglobal.com'),
                    'is_foreign_term' => true,
                    'sort_order' => 2,
                ],
                [
                    'group' => 'domestic',
                    'label' => 'E-commerce',
                    'email' => $existingSalesEmails['email_ecom'] ?? (string) config('company.emails.ecom', 'ecom@indracoglobal.com'),
                    'is_foreign_term' => true,
                    'sort_order' => 3,
                ],
                [
                    'group' => 'domestic',
                    'label' => 'Food Service',
                    'email' => $existingSalesEmails['email_fopro'] ?? (string) config('company.emails.fopro', 'fopro@indracoglobal.com'),
                    'is_foreign_term' => true,
                    'sort_order' => 4,
                ],
                [
                    'group' => 'domestic',
                    'label' => 'F&B Services',
                    'email' => $existingSalesEmails['email_fobev'] ?? (string) config('company.emails.fobev', 'fobev@indracoglobal.com'),
                    'is_foreign_term' => true,
                    'sort_order' => 5,
                ],
                [
                    'group' => 'international',
                    'label' => 'International Business',
                    'email' => $existingSalesEmails['email_inbus'] ?? (string) config('company.emails.inbus', 'inbus@indracoglobal.com'),
                    'is_foreign_term' => true,
                    'sort_order' => 1,
                ],
            ];

            foreach ($defaults as $item) {
                DB::table('sales_contacts')->insert(array_merge($item, [
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_contacts');

        if (Schema::hasTable('site_settings')) {
            DB::table('site_settings')->whereIn('key', [
                'logo_main_light',
                'logo_main_dark',
                'logo_navbar_light',
                'logo_navbar_dark',
                'logo_footer_light',
                'logo_footer_dark',
                'site_favicon',
                'seo_og_image',
                'auth_bg_image',
                'seo_default_description',
                'google_site_verification',
                'google_analytics_id',
                'contact_notify_enabled',
                'contact_notify_email',
            ])->delete();
        }
    }
};
