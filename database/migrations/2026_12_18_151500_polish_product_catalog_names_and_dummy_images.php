<?php

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\SiteData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('brands') || ! Schema::hasTable('product_variants') || ! Schema::hasTable('products')) {
            return;
        }

        if (! Brand::query()->whereIn('slug', ['supresso', 'balicafe'])->exists()) {
            return;
        }

        DB::transaction(static function (): void {
            // 1. Bersihkan circle_image dummy contoh-produk.webp agar seragam memakai fallback no-image
            ProductVariant::query()
                ->where('circle_image', 'assets/images/contoh-produk.webp')
                ->update(['circle_image' => null]);

            // 2. Seragamkan 16 SKU BaliCafe ke mode auto-compose bilingual (tanpa awalan "Supresso BaliCafe")
            $balicafeId = Brand::query()->where('slug', 'balicafe')->value('id');
            if ($balicafeId !== null) {
                Product::query()
                    ->where('brand_id', $balicafeId)
                    ->whereNotNull('product_variant_id')
                    ->whereNotNull('product_type_id')
                    ->update(['name' => null]);
            }

            // 3. Bersihkan akhiran ukuran/kemasan/kode distribusi yang redundan pada judul Non-Supresso
            $cleanTitles = [
                'ucafe-instan-cappuccino-r10-strip-pack-10x25g' => 'UCAFÉ Kopi Instan Cappuccino',
                'ucafe-instan-hazelnut-r10-strip-pack-10x20g' => 'UCAFÉ Kopi Instan Hazelnut',
                'ucafe-instan-mochaccino-r10-strip-pack-10x20g' => 'UCAFÉ Kopi Instan Mochaccino',
                'ucafe-instan-original-r10-strip-pack-10x20g' => 'UCAFÉ Kopi Instan Original',
                'ucafe-instan-vanilla-latte-r10-strip-pack-10x20g' => 'UCAFÉ Kopi Instan Vanilla Latte',
                'ucafe-pure-coffee-special-p20-bag-20x7g' => 'UCAFÉ Pure Coffee Special',
                'rasa-sayang-all-day-blend-can-200g' => 'Rasa Sayang All-Day Blend',
                'rasa-sayang-luwak-blend-can-200g' => 'Rasa Sayang Luwak Blend',
                'tugu-buaya-kopi-special-12g-b30-bag-150x12g' => 'Tugu Buaya Kopi Special',
                'tugu-buaya-kopi-special-quality-bag-250g' => 'Tugu Buaya Kopi Special Quality',
                'tugu-buaya-kopi-special-quality-sachet-120g' => 'Tugu Buaya Kopi Special Quality',
                'jaheku-jahe-gula-aren-p20-bag-20x20g' => 'Jaheku Jahe Gula Aren',
                'jaheku-jahe-madu-p20-bag-20x20g' => 'Jaheku Jahe Madu',
            ];

            foreach ($cleanTitles as $slug => $title) {
                Product::query()
                    ->where('slug', $slug)
                    ->update(['name' => json_encode(['id' => $title, 'en' => $title], JSON_UNESCAPED_UNICODE)]);
            }
        });

        SiteData::clearCache();
    }

    public function down(): void
    {
        // Penyeragaman judul dan pembersihan placeholder tidak dibatalkan otomatis.
    }
};
