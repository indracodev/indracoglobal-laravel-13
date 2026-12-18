<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Support\SiteData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NonSupressoCatalogSyncSeeder extends Seeder
{
    public function run(): void
    {
        $brands = Brand::query()
            ->whereIn('slug', array_keys(self::catalogData()))
            ->get()
            ->keyBy('slug');

        if ($brands->isEmpty()) {
            return;
        }

        DB::transaction(function () use ($brands): void {
            // 1. Pastikan seluruh master gramasi yang dibutuhkan 9 merek tersedia
            $grammageDefs = [
                ['slug' => '120-g', 'label' => '120 g', 'grams' => 120, 'sort_order' => 10],
                ['slug' => '150-g', 'label' => '150 g', 'grams' => 150, 'sort_order' => 11],
                ['slug' => '165-g', 'label' => '165 g', 'grams' => 165, 'sort_order' => 12],
                ['slug' => '200-g', 'label' => '200 g', 'grams' => 200, 'sort_order' => 2],
                ['slug' => '250-g', 'label' => '250 g', 'grams' => 250, 'sort_order' => 13],
                ['slug' => '350-g', 'label' => '350 g', 'grams' => 350, 'sort_order' => 14],
                ['slug' => '380-g', 'label' => '380 g', 'grams' => 380, 'sort_order' => 15],
                ['slug' => '400-g', 'label' => '400 g', 'grams' => 400, 'sort_order' => 16],
                ['slug' => '500-g', 'label' => '500 g', 'grams' => 500, 'sort_order' => 3],
                ['slug' => '600-g', 'label' => '600 g', 'grams' => 600, 'sort_order' => 17],
                ['slug' => '1000-g', 'label' => '1000 g', 'grams' => 1000, 'sort_order' => 4],
                ['slug' => '5-sachets-x-10-g', 'label' => '5 sachets x 10 g', 'grams' => 50, 'sort_order' => 7],
                ['slug' => '10-sachets-x-7-g', 'label' => '10 sachets x 7 g', 'grams' => 70, 'sort_order' => 20],
                ['slug' => '10-sachets-x-13-g', 'label' => '10 sachets x 13 g', 'grams' => 130, 'sort_order' => 21],
                ['slug' => '10-sachets-x-18-g', 'label' => '10 sachets x 18 g', 'grams' => 180, 'sort_order' => 22],
                ['slug' => '10-sachets-x-20-g', 'label' => '10 sachets x 20 g', 'grams' => 200, 'sort_order' => 23],
                ['slug' => '10-sachets-x-23-g', 'label' => '10 sachets x 23 g', 'grams' => 230, 'sort_order' => 24],
                ['slug' => '10-sachets-x-25-g', 'label' => '10 sachets x 25 g', 'grams' => 250, 'sort_order' => 25],
                ['slug' => '10-sachets-x-27-g', 'label' => '10 sachets x 27 g', 'grams' => 270, 'sort_order' => 26],
                ['slug' => '10-sachets-x-30-g', 'label' => '10 sachets x 30 g', 'grams' => 300, 'sort_order' => 27],
                ['slug' => '10-sachets-x-60-g', 'label' => '10 sachets x 60 g', 'grams' => 600, 'sort_order' => 28],
                ['slug' => '10-sachets-x-65-g', 'label' => '10 sachets x 65 g', 'grams' => 650, 'sort_order' => 29],
                ['slug' => '20-sachets-x-7-g', 'label' => '20 sachets x 7 g', 'grams' => 140, 'sort_order' => 30],
                ['slug' => '20-sachets-x-20-g', 'label' => '20 sachets x 20 g', 'grams' => 400, 'sort_order' => 31],
                ['slug' => '20-sachets-x-25-g', 'label' => '20 sachets x 25 g', 'grams' => 500, 'sort_order' => 32],
                ['slug' => '150-sachets-x-12-g', 'label' => '150 sachets x 12 g', 'grams' => 1800, 'sort_order' => 33],
            ];

            $grammages = [];
            foreach ($grammageDefs as $def) {
                $grammages[$def['slug']] = Grammage::query()->firstOrCreate(
                    ['slug' => $def['slug']],
                    [
                        'label' => $def['label'],
                        'grams' => $def['grams'],
                        'sort_order' => $def['sort_order'],
                        'is_active' => true,
                    ],
                );
            }

            $packagings = PackagingType::query()
                ->whereIn('slug', ['can', 'bag', 'box', 'strip-pack', 'sachet', 'tupper'])
                ->get()
                ->keyBy('slug');

            $productTypes = ProductType::query()
                ->whereIn('slug', [
                    'coffee-beans',
                    'ground-coffee',
                    'drip-coffee',
                    'instant-coffee',
                    'beverage-powder',
                    'coconut-milk-powder',
                ])
                ->get()
                ->keyBy('slug');

            // 2. Sinkronkan varian & SKU per merek
            foreach (self::catalogData() as $brandSlug => $brandData) {
                $brand = $brands->get($brandSlug);
                if (! $brand instanceof Brand) {
                    continue;
                }

                $variantModels = [];
                foreach ($brandData['variants'] as $vIdx => $vDef) {
                    $variantModels[$vDef['slug']] = ProductVariant::query()->updateOrCreate(
                        ['brand_id' => $brand->id, 'slug' => $vDef['slug']],
                        [
                            'name' => ['id' => $vDef['name'], 'en' => $vDef['name']],
                            'sort_order' => $vIdx + 1,
                            'is_active' => true,
                        ],
                    );
                }

                foreach ($brandData['products'] as $pIdx => $sku) {
                    $variant = $variantModels[$sku['variant']] ?? null;
                    $typeId = $productTypes->get($sku['type'])?->id;
                    $packId = $packagings->get($sku['packaging'])?->id;
                    $gramId = $grammages[$sku['grammage']]->id ?? null;

                    $payload = [
                        'product_variant_id' => $variant?->id,
                        'product_type_id' => $typeId,
                        'packaging_type_id' => $packId,
                        'grammage_id' => $gramId,
                        'name' => $sku['title'] !== null ? ['id' => $sku['title'], 'en' => $sku['title']] : null,
                        'pack_label' => null,
                        'buy_url' => $sku['buy_url'],
                        'sort_order' => $pIdx + 1,
                        'is_active' => true,
                    ];

                    $existing = Product::query()
                        ->where('brand_id', $brand->id)
                        ->where('slug', $sku['slug'])
                        ->first();

                    if ($existing instanceof Product) {
                        $existing->fill($payload);
                        $existing->save();

                        continue;
                    }

                    // Reuse baris placeholder lama bila ditentukan agar tidak menyisakan produk dummy
                    $legacySlug = $sku['legacy_slug'] ?? null;
                    $legacy = is_string($legacySlug)
                        ? Product::query()
                            ->where('brand_id', $brand->id)
                            ->where('slug', $legacySlug)
                            ->whereNull('buy_url')
                            ->first()
                        : null;

                    if ($legacy instanceof Product) {
                        $legacy->slug = $sku['slug'];
                        if ($legacy->image === 'assets/images/contoh-produk.webp') {
                            $legacy->image = null;
                        }
                        $legacy->fill($payload);
                        $legacy->save();
                    } else {
                        Product::query()->create(array_merge($payload, [
                            'brand_id' => $brand->id,
                            'slug' => $sku['slug'],
                            'image' => null,
                        ]));
                    }
                }
            }
        });

        SiteData::clearCache();
    }

    /**
     * Struktur lengkap 9 merek selain Supresso (40 varian, 74 SKU) dari situs lama indracoglobal.com.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function catalogData(): array
    {
        return [
            'balicafe' => [
                'variants' => [
                    ['slug' => 'arabica-gold', 'name' => 'Arabica Gold'],
                    ['slug' => 'peaberry-robusta', 'name' => 'Peaberry Robusta'],
                    ['slug' => 'robusta', 'name' => 'Robusta'],
                    ['slug' => 'sunset-blend', 'name' => 'Sunset Blend'],
                ],
                'products' => [
                    [
                        'slug' => 'balicafe-arabica-gold-coffee-beans-bag-500g',
                        'legacy_slug' => 'balicafe-arabica-gold',
                        'variant' => 'arabica-gold',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '500-g',
                        'title' => null,
                        'buy_url' => null,
                    ],
                    [
                        'slug' => 'balicafe-arabica-gold-coffee-beans-bag-1000g',
                        'variant' => 'arabica-gold',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '1000-g',
                        'title' => null,
                        'buy_url' => null,
                    ],
                    [
                        'slug' => 'balicafe-peaberry-robusta-coffee-beans-bag-1000g',
                        'legacy_slug' => 'balicafe-peaberry-robusta',
                        'variant' => 'peaberry-robusta',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '1000-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Peaberry-Robusta-Coffee-Beans-1-Bag-x-1000g',
                    ],
                    [
                        'slug' => 'balicafe-peaberry-robusta-coffee-beans-bag-500g',
                        'variant' => 'peaberry-robusta',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '500-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Peaberry-Robusta-Coffee-Beans-1-Bag-x-500g',
                    ],
                    [
                        'slug' => 'balicafe-robusta-coffee-beans-bag-1000g',
                        'legacy_slug' => 'balicafe-robusta',
                        'variant' => 'robusta',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '1000-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Robusta-Coffee-Beans-1-Bag-x-1000g',
                    ],
                    [
                        'slug' => 'balicafe-robusta-coffee-beans-bag-500g',
                        'variant' => 'robusta',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '500-g',
                        'title' => null,
                        'buy_url' => null,
                    ],
                    [
                        'slug' => 'balicafe-sunset-blend-coffee-beans-bag-1000g',
                        'variant' => 'sunset-blend',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '1000-g',
                        'title' => null,
                        'buy_url' => null,
                    ],
                    [
                        'slug' => 'balicafe-sunset-blend-coffee-beans-bag-500g',
                        'variant' => 'sunset-blend',
                        'type' => 'coffee-beans',
                        'packaging' => 'bag',
                        'grammage' => '500-g',
                        'title' => null,
                        'buy_url' => null,
                    ],
                    [
                        'slug' => 'balicafe-arabica-gold-coffee-beans-can-200g',
                        'variant' => 'arabica-gold',
                        'type' => 'coffee-beans',
                        'packaging' => 'can',
                        'grammage' => '200-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Arabica-Gold-Coffee-Beans-1-Can-x-200g',
                    ],
                    [
                        'slug' => 'balicafe-peaberry-robusta-coffee-beans-can-200g',
                        'variant' => 'peaberry-robusta',
                        'type' => 'coffee-beans',
                        'packaging' => 'can',
                        'grammage' => '200-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Peaberry-Robusta-Coffee-Beans-1-Can-x-200g',
                    ],
                    [
                        'slug' => 'balicafe-robusta-coffee-beans-can-200g',
                        'variant' => 'robusta',
                        'type' => 'coffee-beans',
                        'packaging' => 'can',
                        'grammage' => '200-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Robusta-Coffee-Beans-1-Can-x-200g',
                    ],
                    [
                        'slug' => 'balicafe-sunset-blend-coffee-beans-can-200g',
                        'variant' => 'sunset-blend',
                        'type' => 'coffee-beans',
                        'packaging' => 'can',
                        'grammage' => '200-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Sunset-Blend-Coffee-Beans-1-Can-x-200g',
                    ],
                    [
                        'slug' => 'balicafe-arabica-gold-drip-coffee-box-5x10g',
                        'variant' => 'arabica-gold',
                        'type' => 'drip-coffee',
                        'packaging' => 'box',
                        'grammage' => '5-sachets-x-10-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Arabica-Gold-Drip-Coffee-5-Sachets-x-10g',
                    ],
                    [
                        'slug' => 'balicafe-peaberry-robusta-drip-coffee-box-5x10g',
                        'variant' => 'peaberry-robusta',
                        'type' => 'drip-coffee',
                        'packaging' => 'box',
                        'grammage' => '5-sachets-x-10-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Peaberry-Robusta-Drip-Coffee-5-Sachets-x-10g',
                    ],
                    [
                        'slug' => 'balicafe-robusta-drip-coffee-box-5x10g',
                        'variant' => 'robusta',
                        'type' => 'drip-coffee',
                        'packaging' => 'box',
                        'grammage' => '5-sachets-x-10-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Robusta-Drip-Coffee-5-Sachets-x-10g',
                    ],
                    [
                        'slug' => 'balicafe-sunset-blend-drip-coffee-box-5x10g',
                        'variant' => 'sunset-blend',
                        'type' => 'drip-coffee',
                        'packaging' => 'box',
                        'grammage' => '5-sachets-x-10-g',
                        'title' => null,
                        'buy_url' => 'https://indracostore.com/product/Supresso-BaliCafe-Sunset-Blend-Drip-Coffee-5-Sachets-x-10g',
                    ],
                ],
            ],
            'ucafe' => [
                'variants' => [
                    ['slug' => 'instan-cappuccino', 'name' => 'Instan Cappuccino'],
                    ['slug' => 'instan-hazelnut', 'name' => 'Instan Hazelnut'],
                    ['slug' => 'instan-mochaccino', 'name' => 'Instan Mochaccino'],
                    ['slug' => 'instan-original', 'name' => 'Instan Original'],
                    ['slug' => 'instan-vanilla-latte', 'name' => 'Instan Vanilla Latte'],
                    ['slug' => 'pure-coffee-special', 'name' => 'Pure Coffee Special'],
                ],
                'products' => [
                    [
                        'slug' => 'ucafe-instan-cappuccino-r10-strip-pack-10x25g',
                        'legacy_slug' => 'ucafe-instan-cappuccino',
                        'variant' => 'instan-cappuccino',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'UCAFÉ Kopi Instan Cappuccino',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Kopi-Instan-Cappuccino-R10-10-sachets-x-25g',
                    ],
                    [
                        'slug' => 'ucafe-instan-hazelnut-r10-strip-pack-10x20g',
                        'legacy_slug' => 'ucafe-instan-hazelnut',
                        'variant' => 'instan-hazelnut',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'UCAFÉ Kopi Instan Hazelnut',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Kopi-Instan-Hazelnut-R10-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'ucafe-instan-mochaccino-r10-strip-pack-10x20g',
                        'legacy_slug' => 'ucafe-instan-mochaccino',
                        'variant' => 'instan-mochaccino',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'UCAFÉ Kopi Instan Mochaccino',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Kopi-Instan-Mochaccino-R10-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'ucafe-instan-original-r10-strip-pack-10x20g',
                        'variant' => 'instan-original',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'UCAFÉ Kopi Instan Original',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Kopi-Instan-Original-R10-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'ucafe-instan-vanilla-latte-r10-strip-pack-10x20g',
                        'variant' => 'instan-vanilla-latte',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'UCAFÉ Kopi Instan Vanilla Latte',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Kopi-Instan-Vanilla-Latte-R10-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'ucafe-pure-coffee-special-p20-bag-20x7g',
                        'variant' => 'pure-coffee-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '20-sachets-x-7-g',
                        'title' => 'UCAFÉ Pure Coffee Special',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Pure-Coffee-Special-P20-20-sachets-x-7g',
                    ],
                    [
                        'slug' => 'ucafe-pure-coffee-special-bag-150g',
                        'variant' => 'pure-coffee-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '150-g',
                        'title' => 'UCAFÉ Pure Coffee Special',
                        'buy_url' => 'https://indracostore.com/product/UCAF%C3%89-Pure-Coffee-Special-1-Bag-x-150g',
                    ],
                ],
            ],
            'rasa-sayang' => [
                'variants' => [
                    ['slug' => 'kopisusu', 'name' => 'Kopi+Susu'],
                    ['slug' => 'gold-special', 'name' => 'Gold Special'],
                    ['slug' => 'kopigula', 'name' => 'Kopi+Gula'],
                    ['slug' => 'kopi-mocha', 'name' => 'Kopi Mocha'],
                    ['slug' => 'kopi-jahe', 'name' => 'Kopi Jahe'],
                    ['slug' => 'kopi-karamelo', 'name' => 'Kopi Karamelo'],
                    ['slug' => 'kopi-sq', 'name' => 'Kopi SQ'],
                    ['slug' => 'kopi-bali', 'name' => 'Kopi Bali'],
                    ['slug' => 'kopi-sp-bintang', 'name' => 'Kopi SP Bintang'],
                    ['slug' => 'all-day-blend', 'name' => 'All-Day Blend'],
                    ['slug' => 'luwak-blend', 'name' => 'Luwak Blend'],
                ],
                'products' => [
                    [
                        'slug' => 'rasa-sayang-kopi-susu-strip-pack-10x25g',
                        'legacy_slug' => 'rasa-sayang-kopisusu',
                        'variant' => 'kopisusu',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'Rasa Sayang Kopi+Susu',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi+Susu-10-sachets-x-25g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-gold-special-strip-pack-10x65g',
                        'legacy_slug' => 'rasa-sayang-gold-special',
                        'variant' => 'gold-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-65-g',
                        'title' => 'Rasa Sayang Kopi Gold Special',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Gold-Special-10-sachets-x-65g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-gold-special-strip-pack-10x30g',
                        'variant' => 'gold-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-30-g',
                        'title' => 'Rasa Sayang Kopi Gold Special',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Gold-Special-10-sachets-x-30g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-gula-strip-pack-10x18g',
                        'legacy_slug' => 'rasa-sayang-kopigula',
                        'variant' => 'kopigula',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-18-g',
                        'title' => 'Rasa Sayang Kopi+Gula',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi+Gula-10-sachets-x-18g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-mocha-strip-pack-10x30g',
                        'variant' => 'kopi-mocha',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-30-g',
                        'title' => 'Rasa Sayang Kopi Mocha',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Mocha-10-sachets-x-30g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-jahe-strip-pack-10x23g',
                        'variant' => 'kopi-jahe',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-23-g',
                        'title' => 'Rasa Sayang Kopi Jahe',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Jahe-10-sachets-x-23g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-karamelo-strip-pack-10x30g',
                        'variant' => 'kopi-karamelo',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-30-g',
                        'title' => 'Rasa Sayang Kopi Karamelo',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Karamelo-10-sachets-x-30g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-gold-special-bag-380g',
                        'variant' => 'gold-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '380-g',
                        'title' => 'Rasa Sayang Kopi Gold Special',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Gold-Special-1-Bag-x-380g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-gold-special-sachet-165g',
                        'variant' => 'gold-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'sachet',
                        'grammage' => '165-g',
                        'title' => 'Rasa Sayang Kopi Gold Special',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Gold-Special-1-Sachet-x-165g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-sq-strip-pack-10x60g',
                        'variant' => 'kopi-sq',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-60-g',
                        'title' => 'Rasa Sayang Kopi SQ',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-SQ-10-sachets-x-60g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-bali-sachet-200g',
                        'variant' => 'kopi-bali',
                        'type' => 'ground-coffee',
                        'packaging' => 'sachet',
                        'grammage' => '200-g',
                        'title' => 'Rasa Sayang Kopi Bali',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Bali-1-Sachet-x-200g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-bali-tupper-400g',
                        'variant' => 'kopi-bali',
                        'type' => 'ground-coffee',
                        'packaging' => 'tupper',
                        'grammage' => '400-g',
                        'title' => 'Rasa Sayang Kopi Bali',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-Bali-1-Tuper-x-400g',
                    ],
                    [
                        'slug' => 'rasa-sayang-kopi-sp-bintang-strip-pack-10x60g',
                        'variant' => 'kopi-sp-bintang',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-60-g',
                        'title' => 'Rasa Sayang Kopi SP Bintang',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Kopi-SP-Bintang-10-sachets-x-60g',
                    ],
                    [
                        'slug' => 'rasa-sayang-all-day-blend-can-200g',
                        'variant' => 'all-day-blend',
                        'type' => 'ground-coffee',
                        'packaging' => 'can',
                        'grammage' => '200-g',
                        'title' => 'Rasa Sayang All-Day Blend',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-All-Day-Blend-200g-Can-1-Can-x-200g',
                    ],
                    [
                        'slug' => 'rasa-sayang-luwak-blend-can-200g',
                        'variant' => 'luwak-blend',
                        'type' => 'ground-coffee',
                        'packaging' => 'can',
                        'grammage' => '200-g',
                        'title' => 'Rasa Sayang Luwak Blend',
                        'buy_url' => 'https://indracostore.com/product/Rasa-Sayang-Luwak-Blend-200g-Can-1-Can-x-200g',
                    ],
                ],
            ],
            'tugu-buaya' => [
                'variants' => [
                    ['slug' => 'kopi-special', 'name' => 'Kopi Special'],
                    ['slug' => 'kopi-mocca', 'name' => 'Kopi Mocca'],
                    ['slug' => 'kopi-jahe', 'name' => 'Kopi Jahe'],
                    ['slug' => 'kopisusu', 'name' => 'Kopi+Susu'],
                    ['slug' => 'kopigula', 'name' => 'Kopi+Gula'],
                    ['slug' => 'kopigula-special-mix', 'name' => 'Kopi+Gula Special Mix'],
                    ['slug' => 'kopi-special-quality', 'name' => 'Kopi Special Quality'],
                ],
                'products' => [
                    [
                        'slug' => 'tugu-buaya-kopi-special-strip-pack-10x7g',
                        'legacy_slug' => 'tugu-buaya-kopi-special',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-7-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-10-sachets-x-7g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-tupper-600g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'tupper',
                        'grammage' => '600-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-1-Tuper-x-600g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-tupper-1000g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'tupper',
                        'grammage' => '1000-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-1-Tuper-x-1000g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-mocca-strip-pack-10x27g',
                        'legacy_slug' => 'tugu-buaya-kopi-mocca',
                        'variant' => 'kopi-mocca',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-27-g',
                        'title' => 'Tugu Buaya Kopi Mocca',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Mocca-10-sachets-x-27g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-jahe-strip-pack-10x25g',
                        'legacy_slug' => 'tugu-buaya-kopi-jahe',
                        'variant' => 'kopi-jahe',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'Tugu Buaya Kopi Jahe',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Jahe-10-sachets-x-25g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-susu-strip-pack-10x27g',
                        'variant' => 'kopisusu',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-27-g',
                        'title' => 'Tugu Buaya Kopi+Susu',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi+Susu-10-sachets-x-27g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-gula-strip-pack-10x18g',
                        'variant' => 'kopigula',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-18-g',
                        'title' => 'Tugu Buaya Kopi+Gula',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi+Gula-10-sachets-x-18g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-gula-special-mix-strip-pack-10x25g',
                        'variant' => 'kopigula-special-mix',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'Tugu Buaya Kopi+Gula Special Mix',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi+Gula-Special-Mix-10-sachets-x-25g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-strip-pack-10x60g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-60-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-10-sachets-x-60g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-12g-b30-bag-150x12g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '150-sachets-x-12-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-12g-B30-150-sachets-x-12g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-bag-350g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '350-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-1-Bag-x-350g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-sachet-120g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'sachet',
                        'grammage' => '120-g',
                        'title' => 'Tugu Buaya Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Tugu-Buaya-Kopi-Special-1-Bag-x-120g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-quality-bag-250g',
                        'variant' => 'kopi-special-quality',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '250-g',
                        'title' => 'Tugu Buaya Kopi Special Quality',
                        'buy_url' => 'https://indracostore.com/product/tugu-buaya-kopi-special-quality-120g-1-sachet-x-120g',
                    ],
                    [
                        'slug' => 'tugu-buaya-kopi-special-quality-sachet-120g',
                        'variant' => 'kopi-special-quality',
                        'type' => 'ground-coffee',
                        'packaging' => 'sachet',
                        'grammage' => '120-g',
                        'title' => 'Tugu Buaya Kopi Special Quality',
                        'buy_url' => 'https://indracostore.com/product/tugu-buaya-kopi-special-quality-120g-1-sachet-x-120g',
                    ],
                ],
            ],
            'uang-emas' => [
                'variants' => [
                    ['slug' => 'kopi-special', 'name' => 'Kopi Special'],
                    ['slug' => 'kopi-bro-kopi-gula-aren', 'name' => 'Kopi Bro Kopi Gula Aren'],
                    ['slug' => 'kopi-bro-kopi-susu-gula-aren', 'name' => 'Kopi Bro Kopi Susu Gula Aren'],
                ],
                'products' => [
                    [
                        'slug' => 'uang-emas-kopi-special-strip-pack-10x30g',
                        'legacy_slug' => 'uang-emas-kopi-special',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-30-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Special-10-sachets-x-30g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-special-strip-pack-10x7g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-7-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Special-1-sacehts-x-7g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-special-strip-pack-10x60g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-60-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Special-10-sachets-x-60g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-special-sachet-120g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'sachet',
                        'grammage' => '120-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Special-1-Sachet-x-120g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-special-tupper-600g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'tupper',
                        'grammage' => '600-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Special-1-Tuper-x-600g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-special-bag-1000g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '1000-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Special-1-Bag-x-1000g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-bro-susu-gula-aren-strip-pack-10x27g',
                        'legacy_slug' => 'uang-emas-kopi-bro-kopi-susu-gula-aren',
                        'variant' => 'kopi-bro-kopi-susu-gula-aren',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-27-g',
                        'title' => 'Uang Emas Kopi Bro Kopi Susu Gula Aren',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Bro-Kopi-Susu-Gula-Aren-10-sachets-x-27g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-bro-gula-aren-strip-pack-10x23g',
                        'legacy_slug' => 'uang-emas-kopi-bro-kopi-gula-aren',
                        'variant' => 'kopi-bro-kopi-gula-aren',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-23-g',
                        'title' => 'Uang Emas Kopi Bro Kopi Gula Aren',
                        'buy_url' => 'https://indracostore.com/product/Uang-Emas-Kopi-Bro-Kopi-Gula-Aren-10-sachets-x-23g',
                    ],
                    [
                        'slug' => 'uang-emas-kopi-special-bag-350g',
                        'variant' => 'kopi-special',
                        'type' => 'ground-coffee',
                        'packaging' => 'bag',
                        'grammage' => '350-g',
                        'title' => 'Uang Emas Kopi Special',
                        'buy_url' => 'https://indracostore.com/product/uang-emas-kopi-special-1-bag-x-350g',
                    ],
                ],
            ],
            'brochoco' => [
                'variants' => [
                    ['slug' => 'original', 'name' => 'Original'],
                    ['slug' => 'banana', 'name' => 'Banana'],
                ],
                'products' => [
                    [
                        'slug' => 'brochoco-banana-strip-pack-10x25g',
                        'legacy_slug' => 'brochoco-banana',
                        'variant' => 'banana',
                        'type' => 'beverage-powder',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'BROCHOCO Banana',
                        'buy_url' => 'https://indracostore.com/product/BROCHOCO-Banana-10-sachets-x-25g',
                    ],
                    [
                        'slug' => 'brochoco-original-strip-pack-10x25g',
                        'legacy_slug' => 'brochoco-original',
                        'variant' => 'original',
                        'type' => 'beverage-powder',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'BROCHOCO Original',
                        'buy_url' => 'https://indracostore.com/product/BROCHOCO-Original-10-sachets-x-25g',
                    ],
                    [
                        'slug' => 'brochoco-original-bag-20x25g',
                        'variant' => 'original',
                        'type' => 'beverage-powder',
                        'packaging' => 'bag',
                        'grammage' => '20-sachets-x-25-g',
                        'title' => 'BROCHOCO Original',
                        'buy_url' => 'https://indracostore.com/product/BROCHOCO-Original-20-sachets-x-25g',
                    ],
                    [
                        'slug' => 'brochoco-banana-bag-20x25g',
                        'variant' => 'banana',
                        'type' => 'beverage-powder',
                        'packaging' => 'bag',
                        'grammage' => '20-sachets-x-25-g',
                        'title' => 'BROCHOCO Banana',
                        'buy_url' => 'https://indracostore.com/product/BROCHOCO-Banana-20-sachets-x-25g',
                    ],
                ],
            ],
            'jaheku' => [
                'variants' => [
                    ['slug' => 'jahe-madu', 'name' => 'Jahe Madu'],
                    ['slug' => 'jahe-gula-aren', 'name' => 'Jahe Gula Aren'],
                ],
                'products' => [
                    [
                        'slug' => 'jaheku-jahe-madu-strip-pack-10x20g',
                        'legacy_slug' => 'jaheku-jahe-madu',
                        'variant' => 'jahe-madu',
                        'type' => 'beverage-powder',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'Jaheku Jahe Madu',
                        'buy_url' => 'https://indracostore.com/product/Jaheku-Jahe-Madu-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'jaheku-jahe-gula-aren-strip-pack-10x20g',
                        'legacy_slug' => 'jaheku-jahe-gula-aren',
                        'variant' => 'jahe-gula-aren',
                        'type' => 'beverage-powder',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'Jaheku Jahe Gula Aren',
                        'buy_url' => 'https://indracostore.com/product/Jaheku-Jahe-Gula-Aren-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'jaheku-jahe-gula-aren-p20-bag-20x20g',
                        'variant' => 'jahe-gula-aren',
                        'type' => 'beverage-powder',
                        'packaging' => 'bag',
                        'grammage' => '20-sachets-x-20-g',
                        'title' => 'Jaheku Jahe Gula Aren',
                        'buy_url' => 'https://indracostore.com/product/Jaheku-Jahe-Gula-Aren-P20-20-sachets-x-20g',
                    ],
                    [
                        'slug' => 'jaheku-jahe-madu-p20-bag-20x20g',
                        'variant' => 'jahe-madu',
                        'type' => 'beverage-powder',
                        'packaging' => 'bag',
                        'grammage' => '20-sachets-x-20-g',
                        'title' => 'Jaheku Jahe Madu',
                        'buy_url' => 'https://indracostore.com/product/Jaheku-Jahe-Madu-P20-20-sachets-x-20g',
                    ],
                ],
            ],
            'intirasa' => [
                'variants' => [
                    ['slug' => 'santan-bubuk-original', 'name' => 'Santan Bubuk Original'],
                ],
                'products' => [
                    [
                        'slug' => 'intirasa-santan-bubuk-original-strip-pack-10x13g',
                        'legacy_slug' => 'intirasa-santan-bubuk-original',
                        'variant' => 'santan-bubuk-original',
                        'type' => 'coconut-milk-powder',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-13-g',
                        'title' => 'intiRasa Santan Bubuk Original',
                        'buy_url' => 'https://indracostore.com/product/intiRasa-Santan-Bubuk-Original-10-sachets-x-13g',
                    ],
                ],
            ],
            'hao-cafe' => [
                'variants' => [
                    ['slug' => 'kopi-instan-vanilla-latte', 'name' => 'Kopi Instan Vanilla Latte'],
                    ['slug' => 'kopi-instan-the-original', 'name' => 'Kopi Instan The Original'],
                    ['slug' => 'kopi-instan-mocca-mocha', 'name' => 'Kopi Instan Mocca Mocha'],
                    ['slug' => 'kopi-instan-cappuccino', 'name' => 'Kopi Instan Cappuccino'],
                ],
                'products' => [
                    [
                        'slug' => 'hao-cafe-vanilla-latte-strip-pack-10x20g',
                        'legacy_slug' => 'hao-cafe-kopi-instan-vanilla-latte',
                        'variant' => 'kopi-instan-vanilla-latte',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'Hao Cafe Kopi Instan Vanilla Latte',
                        'buy_url' => 'https://indracostore.com/product/Hao-Cafe-Kopi-Instan-Vanilla-Latte-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'hao-cafe-the-original-strip-pack-10x20g',
                        'variant' => 'kopi-instan-the-original',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'Hao Cafe Kopi Instan The Original',
                        'buy_url' => 'https://indracostore.com/product/Hao-Cafe-Kopi-Instan-The-Original-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'hao-cafe-mocca-mocha-strip-pack-10x20g',
                        'legacy_slug' => 'hao-cafe-kopi-instan-mocca-mocha',
                        'variant' => 'kopi-instan-mocca-mocha',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-20-g',
                        'title' => 'Hao Cafe Kopi Instan Mocca Mocha',
                        'buy_url' => 'https://indracostore.com/product/Hao-Cafe-Kopi-Instan-Mocca-Mocha-10-sachets-x-20g',
                    ],
                    [
                        'slug' => 'hao-cafe-cappuccino-strip-pack-10x25g',
                        'legacy_slug' => 'hao-cafe-kopi-instan-cappuccino',
                        'variant' => 'kopi-instan-cappuccino',
                        'type' => 'instant-coffee',
                        'packaging' => 'strip-pack',
                        'grammage' => '10-sachets-x-25-g',
                        'title' => 'Hao Cafe Kopi Instan Cappuccino',
                        'buy_url' => 'https://indracostore.com/product/Hao-Cafe-Kopi-Instan-Cappuccino-10-sachets-x-25g',
                    ],
                ],
            ],
        ];
    }
}
