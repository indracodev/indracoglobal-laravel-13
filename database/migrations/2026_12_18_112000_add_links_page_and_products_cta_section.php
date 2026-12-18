<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (Schema::hasTable('pages') && ! DB::table('pages')->where('slug', 'links')->exists()) {
            DB::table('pages')->insert([
                'slug' => 'links',
                'title' => json_encode([
                    'id' => 'Tautan Resmi',
                    'en' => 'Official Links',
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'meta_description' => json_encode([
                    'id' => 'Akses seluruh tautan resmi INDRACO Global Indonesia: situs web, toko daring, lokapasar, dan media sosial.',
                    'en' => 'Access all official links of INDRACO Global Indonesia: website, online stores, marketplaces, and social media.',
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'content' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (Schema::hasTable('pages') && Schema::hasTable('page_sections')) {
            $productsPageId = DB::table('pages')->where('slug', 'products')->value('id');
            if ($productsPageId !== null) {
                $exists = DB::table('page_sections')
                    ->where('page_id', $productsPageId)
                    ->where('section_key', 'order_cta')
                    ->exists();

                if (! $exists) {
                    DB::table('page_sections')->insert([
                        'page_id' => $productsPageId,
                        'section_key' => 'order_cta',
                        'title' => json_encode([
                            'id' => 'Pesan produk kami melalui',
                            'en' => 'Order our products through',
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'subtitle' => json_encode([
                            'id' => 'Toko resmi kami',
                            'en' => 'Our official store',
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'body' => json_encode([
                            'id' => '<p>Juga tersedia di</p>',
                            'en' => '<p>Also available on</p>',
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'image_light' => null,
                        'image_dark' => null,
                        'extra' => json_encode([
                            'label' => 'Ajakan Pemesanan Produk (CTA)',
                        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'sort_order' => 1,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages') && Schema::hasTable('page_sections')) {
            $productsPageId = DB::table('pages')->where('slug', 'products')->value('id');
            if ($productsPageId !== null) {
                DB::table('page_sections')
                    ->where('page_id', $productsPageId)
                    ->where('section_key', 'order_cta')
                    ->delete();
            }
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('slug', 'links')->delete();
        }
    }
};
