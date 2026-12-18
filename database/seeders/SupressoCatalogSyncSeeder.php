<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Support\SiteData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupressoCatalogSyncSeeder extends Seeder
{
    public function run(): void
    {
        $supresso = Brand::query()->where('slug', 'supresso')->first();
        if (! $supresso instanceof Brand) {
            return;
        }

        DB::transaction(function () use ($supresso): void {
            // 1. Pastikan master packaging & grammage yang dibutuhkan Supresso tersedia
            $packagingUnit = PackagingType::query()->firstOrCreate(
                ['slug' => 'unit'],
                [
                    'name' => ['id' => 'Unit', 'en' => 'Unit'],
                    'sort_order' => 8,
                    'is_active' => true,
                ],
            );

            $packagings = PackagingType::query()
                ->whereIn('slug', ['can', 'bag', 'box', 'unit'])
                ->get()
                ->keyBy('slug');
            $packagings->put('unit', $packagingUnit);

            $grammageDefs = [
                ['slug' => '100-g', 'label' => '100 g', 'grams' => 100, 'sort_order' => 1],
                ['slug' => '200-g', 'label' => '200 g', 'grams' => 200, 'sort_order' => 2],
                ['slug' => '500-g', 'label' => '500 g', 'grams' => 500, 'sort_order' => 3],
                ['slug' => '1000-g', 'label' => '1000 g', 'grams' => 1000, 'sort_order' => 4],
                ['slug' => '60-g', 'label' => '60 g', 'grams' => 60, 'sort_order' => 5],
                ['slug' => '10-capsules-x-6-g', 'label' => '10 capsules x 6 g', 'grams' => 60, 'sort_order' => 6],
                ['slug' => '5-sachets-x-10-g', 'label' => '5 sachets x 10 g', 'grams' => 50, 'sort_order' => 7],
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

            $productTypes = ProductType::query()
                ->whereIn('slug', ['coffee-beans', 'coffee-capsules', 'drip-coffee', 'coffee-machine'])
                ->get()
                ->keyBy('slug');

            // 2. Sinkronkan deskripsi EN merek Supresso dari situs lama (tetap jaga deskripsi ID)
            $brandDesc = is_array($supresso->description) ? $supresso->description : [];
            $supresso->description = [
                'id' => trim((string) ($brandDesc['id'] ?? '')) !== ''
                    ? $brandDesc['id']
                    : 'Dengan biji-biji kopi yang berasal dari timur hingga barat Indonesia, koleksi kopi single-origin Supresso menghasilkan profil rasa yang premium, mewah sekaligus unik. Dengan sepenuh hati, kami fokus menyajikan kopi kualitas tinggi untuk penikmat kopi di seluruh dunia dalam bentuk biji, bubuk, drip, dan kapsul. Nikmati pengalaman kopi Indonesia dalam kualitas dan kemurniannya, bersama Supresso.',
                'en' => "With coffee beans sourced from east to west Indonesia, Supresso's single-origin coffee collection delivers premium, luxurious, and unique flavor profiles. We wholeheartedly focus on serving high-quality coffee to coffee lovers worldwide in bean, ground, drip, and capsule forms. Experience Indonesian coffee in its purest form with Supresso.",
            ];
            $supresso->save();

            // 3. Sinkronkan 5 koleksi, 24 varian, dan 65 SKU Supresso
            $catalog = self::catalogData();

            foreach ($catalog as $colOrder => $colData) {
                $collection = BrandCollection::query()->updateOrCreate(
                    ['brand_id' => $supresso->id, 'slug' => $colData['slug']],
                    [
                        'name' => $colData['name'],
                        'sort_order' => $colOrder + 1,
                        'is_active' => true,
                    ],
                );

                foreach ($colData['variants'] as $varOrder => $vData) {
                    $existingVariant = ProductVariant::query()
                        ->where('brand_id', $supresso->id)
                        ->where('slug', $vData['slug'])
                        ->first();

                    $preserveCustomIndonesian = $vData['slug'] === 'aceh-gayo' && $existingVariant instanceof ProductVariant;

                    $description = $vData['description'];
                    if ($preserveCustomIndonesian && is_array($existingVariant->description) && trim((string) ($existingVariant->description['id'] ?? '')) !== '') {
                        $description['id'] = $existingVariant->description['id'];
                    }

                    $tasteNotes = $vData['taste_notes'];
                    if ($preserveCustomIndonesian && is_array($existingVariant->taste_notes) && trim((string) ($existingVariant->taste_notes['id'] ?? '')) !== '') {
                        $tasteNotes['id'] = $existingVariant->taste_notes['id'];
                    }

                    $acidityLabel = $vData['acidity_label'];
                    if ($preserveCustomIndonesian && is_array($existingVariant->acidity_label) && trim((string) ($existingVariant->acidity_label['id'] ?? '')) !== '') {
                        $acidityLabel = $existingVariant->acidity_label;
                    }

                    $bodyLabel = $vData['body_label'];
                    if ($preserveCustomIndonesian && is_array($existingVariant->body_label) && trim((string) ($existingVariant->body_label['id'] ?? '')) !== '') {
                        $bodyLabel = $existingVariant->body_label;
                    }

                    $variantPayload = [
                        'brand_collection_id' => $collection->id,
                        'name' => ['id' => $vData['name'], 'en' => $vData['name']],
                        'color_hex' => $vData['color_hex'],
                        'description' => $description,
                        'taste_notes' => $tasteNotes,
                        'acidity_label' => $acidityLabel,
                        'acidity_score' => $vData['acidity_score'],
                        'body_label' => $bodyLabel,
                        'body_score' => $vData['body_score'],
                        'roast_level' => $vData['roast_level'],
                        'ingredient' => $vData['ingredient'],
                        'sort_order' => $varOrder + 1,
                        'is_active' => true,
                    ];

                    if ($existingVariant instanceof ProductVariant) {
                        // Pertahankan circle_image dan map_image yang sudah ada
                        $existingVariant->fill($variantPayload);
                        $existingVariant->save();
                        $variant = $existingVariant;
                    } else {
                        $variant = ProductVariant::query()->create(array_merge($variantPayload, [
                            'brand_id' => $supresso->id,
                            'slug' => $vData['slug'],
                            'circle_image' => null,
                            'map_image' => $vData['map_image'] ?? null,
                        ]));
                    }

                    // Ambil placeholder SKU lama (bila ada dan belum punya buy_url) agar direuse pada SKU pertama
                    $legacyPlaceholderSlug = $vData['legacy_product_slug'] ?? ($vData['slug'].'-200g');
                    $legacyProduct = Product::query()
                        ->where('brand_id', $supresso->id)
                        ->where('product_variant_id', $variant->id)
                        ->where('slug', $legacyPlaceholderSlug)
                        ->whereNull('buy_url')
                        ->first();

                    foreach ($vData['products'] as $skuOrder => $sku) {
                        $typeId = $productTypes->get($sku['type'])?->id;
                        $packId = $sku['packaging'] !== null ? ($packagings->get($sku['packaging'])?->id) : null;
                        $gramId = $sku['grammage'] !== null ? ($grammages[$sku['grammage']]->id ?? null) : null;

                        $skuData = [
                            'product_variant_id' => $variant->id,
                            'product_type_id' => $typeId,
                            'packaging_type_id' => $packId,
                            'grammage_id' => $gramId,
                            'name' => $sku['name'] ?? null,
                            'pack_label' => $sku['pack_label'] ?? null,
                            'buy_url' => $sku['buy_url'],
                            'sort_order' => $skuOrder + 1,
                            'is_active' => true,
                        ];

                        $existingSku = Product::query()
                            ->where('brand_id', $supresso->id)
                            ->where('slug', $sku['slug'])
                            ->first();

                        if ($existingSku instanceof Product) {
                            $existingSku->fill($skuData);
                            $existingSku->save();
                        } elseif ($skuOrder === 0 && $legacyProduct instanceof Product) {
                            // Ubah placeholder awal menjadi SKU pertama agar tidak ada data dummy tersisa
                            $legacyProduct->slug = $sku['slug'];
                            if ($legacyProduct->image === 'assets/images/contoh-produk.webp') {
                                $legacyProduct->image = null;
                            }
                            $legacyProduct->fill($skuData);
                            $legacyProduct->save();
                            $legacyProduct = null;
                        } else {
                            Product::query()->create(array_merge($skuData, [
                                'brand_id' => $supresso->id,
                                'slug' => $sku['slug'],
                                'image' => null,
                            ]));
                        }
                    }
                }
            }
        });

        SiteData::clearCache();
    }

    /**
     * Struktur lengkap 5 koleksi, 24 varian, dan 65 SKU Supresso dari situs lama indracoglobal.com.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function catalogData(): array
    {
        $acidityLbl = ['id' => 'Keasaman', 'en' => 'Acidity'];
        $bodyLbl = ['id' => 'Tekstur (Body)', 'en' => 'Body'];
        $arabica100 = ['id' => '100% Kopi Arabika', 'en' => '100% Arabica Coffee'];
        $robusta100 = ['id' => '100% Kopi Robusta', 'en' => '100% Robusta Coffee'];

        return [
            [
                'slug' => 'single-origin',
                'name' => ['id' => 'Single Origin', 'en' => 'Single Origin'],
                'variants' => [
                    [
                        'slug' => 'aceh-gayo',
                        'name' => 'Aceh Gayo',
                        'color_hex' => '#00a5cd',
                        'map_image' => 'assets/images/map-aceh.png',
                        'description' => [
                            'id' => 'Kopi Aceh Gayo sering digunakan di berbagai kedai kopi, terutama untuk sajian café latte. Memiliki sentuhan aroma tanah yang ringan dengan body sedang dan rasa cokelat berbumbu yang manis sekaligus sedikit pahit. Dengan keasaman yang lembut, kopi ini menghadirkan nuansa karamel dan buah yang elegan, memadukan cita rasa rempah dan manis secara sempurna.',
                            'en' => 'Aceh Gayo coffee is often used in most coffee shops commonly for cafe latte. It has light earthy notes with a mild body and bittersweet spicy chocolate taste. Soft in acidity, this coffee reveals some elegant caramel-fruity flavours, marrying a perfect combination of spicy and sweet. Its unique taste will make you crave for more.',
                        ],
                        'taste_notes' => [
                            'id' => 'Rempah - Karamel & Cokelat - Nuansa Buah - Sedikit Aroma Tanah',
                            'en' => 'Spicy - Caramel & Chocolaty - Fruity - Slightly Earthy Note',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 3.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 2.5,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'aceh-gayo-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Aceh-Gayo-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'aceh-gayo-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Aceh-Gayo-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'aceh-gayo-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Aceh-Gayo-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'sumatra-mandheling',
                        'name' => 'Sumatra Mandheling',
                        'color_hex' => '#d2441e',
                        'map_image' => 'assets/images/map-sumatra.png',
                        'description' => [
                            'id' => 'Biji kopi Arabika ini tidak hanya langka dan kaya sejarah, tetapi juga diakui secara luas oleh para produsen kopi gourmet dunia. Karakter body Sumatra Mandheling yang kental dan penuh, berpadu dengan keasaman yang halus, menghasilkan secangkir kopi yang elegan dan lembut dengan paduan rasa manis dan rempah yang eksotis.',
                            'en' => 'These Arabica coffee beans are not only rare and rich in history but also one of the highly recognised by gourmet coffee producers in the world. The syrupy, full body of Sumatra Mandheling, combined with its muted acidity, makes an elegant, smooth cup of coffee. A blend of sweet and spicy, exuding an exotic flavour.',
                        ],
                        'taste_notes' => [
                            'id' => 'Floral & Buah - Manis & Rempah - Sedikit Aroma Tanah',
                            'en' => 'Floral & Fruity - Sweet & Spicy - Slightly Earthy Undertones',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 4.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'sumatra-mandheling-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Sumatra-Mandheling-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'sumatra-mandheling-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Sumatra-Mandheling-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'sumatra-mandheling-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Sumatra-Mandheling-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'lampung',
                        'name' => 'Lampung',
                        'color_hex' => '#e54078',
                        'map_image' => 'assets/images/map-lampung.png',
                        'description' => [
                            'id' => 'Banyak dicari oleh industri kopi dunia, kopi Robusta ini menghadirkan rasa pahit dengan body sangat kuat, nuansa cokelat, aroma tanah tipis, dan sentuhan tembakau. Ketiadaan rasa asam menjadi ciri khas utama kopi Lampung.',
                            'en' => 'Well-sought after by the worlds coffee industry, this Robusta coffee gives off an immense strong-bodied bitter taste with the essence of chocolate, slightly earthy aroma and tobacco undertones. The absence of acidity is Lampungs trademark.',
                        ],
                        'taste_notes' => [
                            'id' => 'Cokelat - Sedikit Aroma Tanah - Nuansa Tembakau',
                            'en' => 'Chocolaty - Slightly Earthy - Tobacco Notes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 0.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 5.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100, // Sesuai situs lama (untuk ditinjau saat audit konten)
                        'products' => [
                            [
                                'slug' => 'lampung-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Lampung-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'lampung-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Lampung-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'lampung-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Lampung-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'manglayang',
                        'name' => 'Manglayang',
                        'color_hex' => '#ff595b',
                        'map_image' => 'assets/images/map-manglayang.png',
                        'description' => [
                            'id' => 'Terkenal akan budidaya tradisional yang menjaga karakter asli dan cita rasa khasnya, kopi Arabika Manglayang menghadirkan body sedang yang halus. Keasaman lembut khas buah plum berpadu dengan manisnya sirup maple, meninggalkan sensasi buah yang tahan lama di mulut.',
                            'en' => 'Famous for its traditional coffee cultivation that retains its original character and distinctive flavours, our Manglayang Arabica coffee provides a smooth, medium body. The gentle plum acidity flavour it exudes, complements its sweet maple syrup notes, leaving a fruity lingering mouthfeel.',
                        ],
                        'taste_notes' => [
                            'id' => 'Sirup Maple Manis - Nuansa Buah - Asam Buah Plum',
                            'en' => 'Sweet Maple Syrup - Fruity - Acidic Plum',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 2.5,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'manglayang-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Manglayang-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'manglayang-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Manglayang-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'west-java',
                        'name' => 'West Java',
                        'color_hex' => '#046240',
                        'map_image' => 'assets/images/map-west-java.png',
                        'description' => [
                            'id' => 'Rasa asam pada kopi West Java tidak terlalu dominan dan tidak terlalu earthy. Memiliki cita rasa buah beri dan wine dengan aroma madu manis yang nikmat diminum langsung maupun dipadukan dengan hidangan penutup cokelat hitam.',
                            'en' => 'West Java coffees sour flavour is not too dominant yet not too earthy. They have a berry-like, wine taste with a sweet honey aroma that taste great on their own or paired well with dark chocolate desserts that accentuates its flavour. To bring out its earthiness, enjoy it with a hearty brunch made with cheese, mushrooms or bacon.',
                        ],
                        'taste_notes' => [
                            'id' => 'Rasa Wine - Nuansa Beri - Madu Manis',
                            'en' => 'Wine Taste - Berry Like - Sweet Hone',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 0.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 4.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'west-java-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-West-Java-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'west-java-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-West-Java-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'java',
                        'name' => 'Java',
                        'color_hex' => '#80bc04',
                        'map_image' => 'assets/images/map-java.png',
                        'description' => [
                            'id' => 'Biji kopi Robusta Java Supresso diproses basah secara menyeluruh sehingga menekan keasaman, menyeimbangkan body, dan mengubah nuansa tanah menjadi rasa manis yang unik. Cita rasa malt yang kuat dengan sentuhan tembakau berpadu sempurna bila dicampur kakao — cocok untuk meracik moka yang nikmat.',
                            'en' => 'Supresso Java Robusta coffee beans are thoroughly wet-processed, kicking off the acidity, drops the body and reduces the earthiness of the cup to a unique sweetness. Its strong malty taste with hints of tobacco notes will give a perfect combination when added with cocoa - great for brewing your delicious mocha.',
                        ],
                        'taste_notes' => [
                            'id' => 'Manis - Malt Kuat - Nuansa Tembakau',
                            'en' => 'Sweetness - Strong Malty - Tobacco Notes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 0.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100, // Sesuai situs lama (untuk ditinjau saat audit konten)
                        'products' => [
                            [
                                'slug' => 'java-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Java-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'java-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Java-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'bali-kintamani',
                        'name' => 'Bali Kintamani',
                        'color_hex' => '#e90b2a',
                        'map_image' => 'assets/images/map-bali.png',
                        'description' => [
                            'id' => 'Tumbuh di dataran tinggi Kintamani, kopi ini memiliki karakter unik dari metode proses basah yang menjadikannya sedikit lebih manis. Body yang ringan menghasilkan rasa bersih, segar, dengan akhir rasa sitrus dan buah yang cocok bagi penikmat kopi yang tidak menyukai rasa pahit.',
                            'en' => 'Grown in the highlands of Kintamani, this coffee has unique characteristics derived from wet processing method, making them slightly sweeter. The mild body of the coffee exudes a clean light and refreshing taste exhibiting a citrusy, fruity finish. It is a must-try for those who do not like the bitter taste.',
                        ],
                        'taste_notes' => [
                            'id' => 'Seimbang - Herbal & Kacang - Keasaman Segar - Sitrus Manis',
                            'en' => 'Good Balance - Herbal & Nutty - Lively Acidity - Sweet Citrus Notes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 3.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 2.5,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'bali-kintamani-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Bali-Kintamani-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'bali-kintamani-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Bali-Kintamani-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'bali-kintamani-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Bali-Kintamani-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'flores-bajawa',
                        'name' => 'Flores Bajawa',
                        'color_hex' => '#d939b3',
                        'map_image' => 'assets/images/map-flores.png',
                        'description' => [
                            // Sesuai situs lama (catatan: deskripsi di situs lama tertukar dengan Aceh Gayo — siap ditinjau saat audit)
                            'id' => 'Aceh Gayo coffee is often used in most coffee shops commonly for cafe latte. It has light earthy notes with a mild body and bittersweet spicy chocolate taste. Soft in acidity, this coffee reveals some elegant caramel-fruity flavours, marrying a perfect combination of spicy and sweet. Its unique taste will make you crave for more.',
                            'en' => 'Aceh Gayo coffee is often used in most coffee shops commonly for cafe latte. It has light earthy notes with a mild body and bittersweet spicy chocolate taste. Soft in acidity, this coffee reveals some elegant caramel-fruity flavours, marrying a perfect combination of spicy and sweet. Its unique taste will make you crave for more.',
                        ],
                        'taste_notes' => [
                            'id' => 'Cokelat Fudge - Manis Nektar Bunga - Sentuhan Vanila - Nuansa Karamel',
                            'en' => 'Chocolate Fudges - Floral Nectareous Sweetness - Vanilla Hints - Caramel Undertones',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 2.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 4.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'flores-bajawa-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Flores-Bajawa-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'flores-bajawa-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Flores-Bajawa-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'flores-bajawa-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Flores-Bajawa-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'toraja-kalosi',
                        'name' => 'Toraja Kalosi',
                        'color_hex' => '#facd00',
                        'map_image' => 'assets/images/map-toraja.png',
                        'description' => [
                            'id' => 'Supresso Toraja Kalosi sangat dihargai oleh para penikmat kopi di Jepang berkat proses pengolahan tradisional berkualitas yang menghadirkan lapisan rasa kaya pada setiap tegukan. Kopi ber-body tebal dengan keasaman rendah ini memancarkan aroma rempah hangat dengan akhir rasa manis dan lembut.',
                            'en' => 'Our Supresso Toraja Kalosi is highly valued among Japans coffee drinkers because of its quality traditional processing, offering multiple layers of flavours that reveal something upon each sip. The heavy-bodied coffee is low in acidity, and its delicate aroma denotes warm spices with a sweet and smooth aftertaste.',
                        ],
                        'taste_notes' => [
                            'id' => 'Rempah Hangat - Akhir Rasa Manis & Lembut',
                            'en' => 'Warm Spices - Sweet & Smooth Aftertastes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 2.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.5,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'toraja-kalosi-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Toraja-Kalosi-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'toraja-kalosi-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Toraja-Kalosi-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'toraja-kalosi-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Toraja-Kalosi-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'gourmet',
                'name' => ['id' => 'Gourmet', 'en' => 'Gourmet'],
                'variants' => [
                    [
                        'slug' => 'ombre-blend',
                        'name' => 'Ombre Blend',
                        'color_hex' => '#483749',
                        'description' => [
                            'id' => '100% Robusta. Racikan Robusta yang terdiri dari biji kopi Indonesia pilihan dan disangrai dengan profil Full City Roast. Berkarakter tanpa keasaman dengan body kuat, dilengkapi akhir rasa cokelat karamel yang kaya serta sentuhan kayu dan kacang.',
                            'en' => '100% Robusta. A robusta blend consisting of only Indonesian beans roasted to Full City roast. Characterised with no acidity and a strong body, rich choco caramel aftertastes and woody nuttiness in its undertones complete this blend.',
                        ],
                        'taste_notes' => [
                            'id' => 'Cokelat Karamel Kaya - Kacang - Rempah - Cokelat Manis',
                            'en' => 'Rich Choco Caramel - Nutty - Spicy - Sweet Chocolaty',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 0.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 5.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $robusta100,
                        'products' => [
                            [
                                'slug' => 'ombre-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Ombre-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'ombre-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Ombre-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'ombre-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Ombre-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'ombre-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-ombre-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'decafeine-blend',
                        'name' => 'Décaféiné Blend',
                        'color_hex' => '#345461',
                        'description' => [
                            'id' => 'Memancarkan aroma istimewa dengan sentuhan karamel dan rempah, kopi dark roast tanpa kafein ini terasa lembut dengan body sedang dan keasaman yang halus.',
                            'en' => 'Teeming with exceptional fragrances alongside hints of caramel and spices, this dark roast coffee is smooth and medium-bodied with delicate acidity, all wrapped in a decaffeinated package.',
                        ],
                        'taste_notes' => [
                            'id' => 'Sangrai Kuat - Nuansa Karamel & Rempah - Keasaman Halus',
                            'en' => 'Boldly Roasted - Notes of Caramel & Spices - Delicate Acidity',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 0.5,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'DARK ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'decafeine-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Decafeine-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'decafeine-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Decafeine-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'decafeine-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Decafeine-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'decafeine-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-decafeine-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'signature-blend',
                        'name' => 'Signature Blend',
                        'color_hex' => '#797a7d',
                        'description' => [
                            'id' => '100% Arabika. Biji kopi Arabika murni dari berbagai daerah di Indonesia yang disangrai dengan profil Full City Roast. Nikmati keasaman yang istimewa bersama sentuhan rempah hangat, buah tropis, dan nuansa cokelat karamel.',
                            'en' => '100% Arabica. Pure 100% Arabica coffee beans originating from various regions in Indonesia, and roasted with the Full City Roast mode. Relish in unmatched acidity along with hints of warm spices, tropical fruits and chocolaty caramel nuances.',
                        ],
                        'taste_notes' => [
                            'id' => 'Buah Tropis - Rempah Hangat - Nuansa Cokelat Karamel',
                            'en' => 'Tropical Fruity - Warm Spices - Choco Caramel Nuances',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 3.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'signature-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Signature-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'signature-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Signature-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'signature-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Signature-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'signature-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-signature-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'espresso-blend',
                        'name' => 'Espresso Blend',
                        'color_hex' => '#24a8a3',
                        'description' => [
                            'id' => '70% Arabika - 30% Robusta. Perpaduan 70/30 biji Arabika dan Robusta dari berbagai wilayah Indonesia dengan profil sangrai Full City Roast. Rasakan sentuhan cokelat hitam bersama karamel dan aroma bunga dengan keasaman sedang serta body tebal.',
                            'en' => '70% Arabica - 30% Robusta. A 70/30 blend of Arabica and Robusta beans originating from the vast regions of Indonesia and roasted with the Full City Roast mode. Experience the dark chocolate hints alongside caramel and romantic florals of this one of a kind blend with medium acidity and heavy body.',
                        ],
                        'taste_notes' => [
                            'id' => 'Cokelat Hitam - Karamel - Aroma Bunga',
                            'en' => 'Dark Chocolate - Caramel - Romantic Florals',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 3.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 4.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => ['id' => '70% Kopi Arabika & 30% Kopi Robusta', 'en' => '70% Arabica & 30% Robusta Coffee'],
                        'products' => [
                            [
                                'slug' => 'espresso-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Espresso-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'espresso-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Espresso-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'espresso-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Espresso-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'espresso-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-espresso-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'equilibre-blend',
                        'name' => 'Equilibre Blend',
                        'color_hex' => '#7b7727',
                        'description' => [
                            'id' => '50% Arabika - 50% Robusta. Racikan seimbang 50/50 biji Arabika dan Robusta Indonesia yang disangrai dengan profil City+ Roast. Dengan keasaman lebih rendah dibanding Signature dan Espresso, Equilibre menghadirkan body yang baik dengan akhir rasa buah manis, floral, kacang, dan rempah hangat.',
                            'en' => '50% Arabica - 50% Robusta. A 50/50 blend of Arabica and Robusta beans made with coffee grown and farmed in Indonesia and roasted with the City+ Roast mode. With a lower acidity compared to our Signature and Espresso blends, Equilibre is a balanced blend which possesses good body alongside sweet fruity and floral aftertastes with nutty and warm spice nuances.',
                        ],
                        'taste_notes' => [
                            'id' => 'Akhir Rasa Buah & Floral Manis - Nuansa Kacang & Rempah Hangat',
                            'en' => 'Sweet Fruity Floral Aftertaste - Nutty Warm Spice Nuances',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 2.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'CITY+ ROAST',
                        'ingredient' => ['id' => '50% Kopi Arabika & 50% Kopi Robusta', 'en' => '50% Arabica & 50% Robusta Coffee'],
                        'products' => [
                            [
                                'slug' => 'equilibre-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Equilibre-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'equilibre-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Equilibre-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'equilibre-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Equilibre-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'equilibre-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-equilibre-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'lumiere-blend',
                        'name' => 'Lumiere Blend',
                        'color_hex' => '#837bfa',
                        'description' => [
                            'id' => '30% Arabika - 70% Robusta. Racikan 30/70 biji Arabika dan Robusta dari berbagai daerah Indonesia dengan profil City+ Roast. Rasakan sentuhan cokelat manis, rempah hangat, dan sedikit aroma tanah di balik nuansa karamel cokelat dengan keasaman rendah dan body kuat.',
                            'en' => '30% Arabica - 70% Robusta. A 30/70 blend of Arabica and Robusta beans originating from the different regions of Indonesia and roasted with the City+ Roast mode. Taste the complementary sweet chocolaty hints, warm spices and slight earthiness amongst the caramel chocolaty undertones, with lower acidity and strong body.',
                        ],
                        'taste_notes' => [
                            'id' => 'Cokelat Manis & Rempah Hangat - Sedikit Aroma Tanah - Nuansa Karamel Cokelat',
                            'en' => 'Sweet Chocolaty & Warm Spices - Slight Earthy - Caramel Chocolaty Undertones',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 1.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 4.5,
                        'roast_level' => 'CITY+ ROAST',
                        'ingredient' => ['id' => '30% Kopi Arabika & 70% Robusta', 'en' => '30% Arabica Coffee & 70% Robusta'],
                        'products' => [
                            [
                                'slug' => 'lumiere-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Lumiere-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'lumiere-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Lumiere-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'lumiere-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Lumiere-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'lumiere-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-lumiere-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'exotic-blend',
                        'name' => 'Exotic Blend',
                        'color_hex' => '#ac1239',
                        'description' => [
                            'id' => '20% Arabika - 80% Robusta. Racikan 20/80 biji Arabika dan Robusta Indonesia yang disangrai dengan profil City+ Roast. Memiliki keasaman paling rendah di koleksi Gourmet dengan kepahitan khas, akhir rasa cokelat manis, serta nuansa kayu dan kacang.',
                            'en' => '20% Arabica - 80% Robusta. An 20/80 blend of Arabica and Robusta roasted with the City+ Roast mode and consisting of only Indonesian beans. Its lowest acidity amongst our Gourmet Collection and high bitterness characterise this blend, with sweet chocolaty aftertastes and woody, nuttiness in its undertones.',
                        ],
                        'taste_notes' => [
                            'id' => 'Akhir Rasa Cokelat Manis - Kayu - Kacang - Nuansa Cokelat',
                            'en' => 'Sweet Chocolaty Aftertaste - Woody - Nutty - Chocolaty Undertones',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 1.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 4.0,
                        'roast_level' => 'CITY+ ROAST',
                        'ingredient' => ['id' => '20% Kopi Arabika & 80% Robusta', 'en' => '20% Arabica Coffee & 80% Robusta'],
                        'products' => [
                            [
                                'slug' => 'exotic-blend-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Exotic-Blend-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'exotic-blend-coffee-beans-bag-500g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '500-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Exotic-Blend-Coffee-Beans-1-Bag-x-500g',
                            ],
                            [
                                'slug' => 'exotic-blend-coffee-beans-bag-1000g',
                                'type' => 'coffee-beans',
                                'packaging' => 'bag',
                                'grammage' => '1000-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Exotic-Blend-Coffee-Beans-1-Bag-x-1000g',
                            ],
                            [
                                'slug' => 'exotic-blend-coffee-capsules-box-60g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '60-g',
                                'buy_url' => 'https://indracostore.com/product/supresso-exotic-blend-coffee-capsules-1-box-x-60g',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'world-blend',
                'name' => ['id' => 'World Blend', 'en' => 'World Blend'],
                'variants' => [
                    [
                        'slug' => 'costa-rica-blend',
                        'name' => 'Costa Rica Blend',
                        'color_hex' => '#6E3629',
                        'description' => null,
                        'taste_notes' => null,
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 3.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => ['id' => '60% Kopi Kosta Rika & 40% Kopi Arabika', 'en' => '60% Costa Rican Coffee & 40% Arabica Coffee'],
                        'products' => [
                            [
                                'slug' => 'costa-rica-blend-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Costa-Rica-Blend-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'brazilia-blend',
                        'name' => 'Brazilia Blend',
                        'color_hex' => '#250187',
                        'description' => null,
                        'taste_notes' => null,
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 2.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 4.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => ['id' => '60% Kopi Brasil & 40% Kopi Arabika', 'en' => '60% Brazilian Coffee & 40% Arabica Coffee'],
                        'products' => [
                            [
                                'slug' => 'brazilia-blend-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Brazilia-Blend-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'nanyang-coffee',
                        'name' => 'Nanyang Coffee',
                        'color_hex' => '#ECC6A1',
                        'description' => null,
                        'taste_notes' => null,
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 0.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 0.0,
                        'roast_level' => 'RICH & STRONG',
                        'ingredient' => ['id' => '100% Kopi Murni', 'en' => '100% Pure Coffee'],
                        'products' => [
                            [
                                'slug' => 'nanyang-coffee-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Nanyang-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'the-collection',
                'name' => ['id' => 'The Collection', 'en' => 'The Collection'],
                'variants' => [
                    [
                        'slug' => 'luwak-prestige',
                        'name' => 'Luwak Prestige',
                        'color_hex' => '#85754e',
                        'description' => [
                            'id' => 'Berkarakter lembut seperti beludru dengan profil rasa cokelat karamel yang manis, Luwak adalah kopi langka dan eksotis yang memikat para penikmat kopi dunia. Pilihan sempurna bagi Anda yang menyukai kopi halus dengan akhir rasa yang bersih.',
                            'en' => 'Characterised by its velvety and sweet chocolaty-caramel taste profile, Luwak is a rare and exotic coffee that leaves every coffee lover intrigued and typically found on bucket lists around the world. A perfect cup for you if you like your coffee smooth with a clean aftertaste.',
                        ],
                        'taste_notes' => [
                            'id' => 'Cokelat Karamel - Manis Lembut - Akhir Rasa Bersih',
                            'en' => 'Chocolaty Caramel - Velvety Sweetness - Clean Aftertastes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 1.5,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => ['id' => '100% Kopi Arabika Luwak', 'en' => '100% Civet Arabica Coffee'],
                        'products' => [
                            [
                                'slug' => 'luwak-prestige-coffee-beans-can-100g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '100-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Luwak-Prestige-Arabica-Coffee-Beans-1-Can-x-100g',
                            ],
                            [
                                'slug' => 'luwak-prestige-coffee-capsules-box-10x6g',
                                'type' => 'coffee-capsules',
                                'packaging' => 'box',
                                'grammage' => '10-capsules-x-6-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Luwak-Prestige-Arabica-Coffee-Capsules-10-Capsules-x-6g',
                            ],
                            [
                                'slug' => 'luwak-prestige-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Luwak-Prestige-Arabica-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'sumatra-peaberry',
                        'name' => 'Sumatra Peaberry',
                        'color_hex' => '#0c86ad',
                        'description' => [
                            'id' => 'Peaberry dikenal jauh lebih manis dibanding biji kopi lainnya karena penyerapan nutrisi buah yang eksklusif. Dengan aroma buah yang halus serta karakter kacang dan herbal lembut, keasaman sedang yang dibalut rasa manis ini berlanjut hingga akhir rasa yang panjang.',
                            'en' => 'Peaberry is known to be significantly sweeter than other beans because of its exclusive access to the fruit. With delicate fruity fragrance, as well as subtle nutty and herbal character, the medium acidity enveloped in sweetness carries through into the long finish.',
                        ],
                        'taste_notes' => [
                            'id' => 'Herbal Segar - Sereal Buah - Akhir Rasa Manis & Panjang',
                            'en' => 'Fresh Herbal - Fruity Cereal - Sweet & Long Aftertastes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 3.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'sumatra-peaberry-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Peaberry-Coffee-Beans-1-Can-x-200g',
                            ],
                            [
                                'slug' => 'sumatra-peaberry-drip-coffee-box-5x10g',
                                'type' => 'drip-coffee',
                                'packaging' => 'box',
                                'grammage' => '5-sachets-x-10-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Peaberry-Drip-Coffee-5-Sachets-x-10g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'sumatra-mandheling-rainforest',
                        'name' => 'Sumatra Mandheling Rainforest',
                        'color_hex' => '#1c8000',
                        'description' => [
                            'id' => 'Dianggap sebagai salah satu biji kopi terbaik dari Sumatra, kopi Sumatra Mandheling Rainforest bersertifikasi Rainforest Alliance ini kaya akan rasa bunga dan buah manis, serta aroma rempah yang diakhiri sentuhan tanah tipis. Cocok dipadukan dengan hidangan penutup yang manis dan creamy.',
                            'en' => 'Considered by many to be the best coffee beans that Sumatra produces, our Rainforest Alliance Certified Sumatra Mandheling Rainforest coffee is packed with sweet floral and fruity flavours, and a spicy aroma that finishes off with a slightly earthy undertone. You can try pairing our Sumatran coffee with sweet and creamy desserts.',
                        ],
                        'taste_notes' => [
                            'id' => 'Floral & Buah - Manis - Rempah - Sedikit Aroma Tanah',
                            'en' => 'Floral & Fruity - Sweet - Spicy - Slightly Earthy Undertones',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 4.0,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'sumatra-mandheling-rainforest-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Sumatra-Mandheling-Rainforest-Coffee-Beans-1-Can-x-200g',
                            ],
                        ],
                    ],
                    [
                        'slug' => 'java-arabica-organic',
                        'name' => 'Java Arabica Organic',
                        'color_hex' => '#7f0099',
                        'description' => [
                            'id' => 'Salah satu kopi terbaik Indonesia dari Jawa. Biji kopi bersertifikasi organik USDA ini ditanam di dataran tinggi tanpa pestisida, herbisida, atau bahan kimia lainnya. Dengan keasaman lembut dan body kuat, rasanya manis elegan dengan nuansa tanah tipis yang bertahan lama.',
                            'en' => 'One of the best farm-to-cup Indonesian coffee comes from Java. These USDA organic approved beans are grown in high altitude without the use of pesticides, herbicides, or other chemicals. With mild acidity and heavy-body, its flavour is elegantly sweet with a subtle earthiness that lingers on.',
                        ],
                        'taste_notes' => [
                            'id' => 'Manis Halus - Sedikit Aroma Tanah - Kayu & Herbal - Akhir Rasa Panjang',
                            'en' => 'Delicate Sweetness - Slightly Earthy - Woody & Herbal - Long Aftertastes',
                        ],
                        'acidity_label' => $acidityLbl,
                        'acidity_score' => 1.5,
                        'body_label' => $bodyLbl,
                        'body_score' => 3.0,
                        'roast_level' => 'FULL CITY ROAST',
                        'ingredient' => $arabica100,
                        'products' => [
                            [
                                'slug' => 'java-arabica-organic-coffee-beans-can-200g',
                                'type' => 'coffee-beans',
                                'packaging' => 'can',
                                'grammage' => '200-g',
                                'buy_url' => 'https://indracostore.com/product/Supresso-Java-Arabica-Organic-Coffee-Beans-1-Can-x-200g',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'kraton',
                'name' => ['id' => 'Kraton', 'en' => 'Kraton'],
                'variants' => [
                    [
                        'slug' => 'kraton',
                        'name' => 'Kraton',
                        'color_hex' => '#ff7a33',
                        'legacy_product_slug' => 'kraton-coffee-machine',
                        'description' => [
                            'id' => 'New Normal, New Changes. Spesifikasi — Dimensi: 102 mm × 337 mm × 220 mm | Berat: 2,6 kg | Kapasitas tangki air: 550 ml.',
                            'en' => 'New Normal, New Changes. Specification Dimensions : 102mm x 337mm x 220mm Weight : 2.6kg Water container capacity : 550ml',
                        ],
                        'taste_notes' => null,
                        'acidity_label' => null,
                        'acidity_score' => null,
                        'body_label' => null,
                        'body_score' => null,
                        'roast_level' => null,
                        'ingredient' => null,
                        'products' => [
                            [
                                'slug' => 'kraton-coffee-capsule-machine-black',
                                'type' => 'coffee-machine',
                                'packaging' => 'unit',
                                'grammage' => null,
                                'name' => [
                                    'id' => 'Supresso KRATON Mesin Kapsul Kopi (Hitam)',
                                    'en' => 'Supresso KRATON Coffee Capsule Machine (Black)',
                                ],
                                'buy_url' => 'https://indracostore.com/product/Supresso-KRATON-Coffee-Capsule-Machine-(Black)-1-Unit-x-5000g',
                            ],
                            [
                                'slug' => 'kraton-coffee-capsule-machine-white',
                                'type' => 'coffee-machine',
                                'packaging' => 'unit',
                                'grammage' => null,
                                'name' => [
                                    'id' => 'Supresso KRATON Mesin Kapsul Kopi (Putih)',
                                    'en' => 'Supresso KRATON Coffee Capsule Machine (White)',
                                ],
                                'buy_url' => 'https://indracostore.com/product/Supresso-KRATON-Coffee-Capsule-Machine-(White)-1-Unit-x-5000g',
                            ],
                            [
                                'slug' => 'kraton-coffee-capsule-machine-orange',
                                'type' => 'coffee-machine',
                                'packaging' => 'unit',
                                'grammage' => null,
                                'name' => [
                                    'id' => 'Supresso KRATON Mesin Kapsul Kopi (Oranye)',
                                    'en' => 'Supresso KRATON Coffee Capsule Machine (Orange)',
                                ],
                                'buy_url' => 'https://indracostore.com/product/Supresso-KRATON-Coffee-Capsule-Machine-(Orange)-1-Unit-x-5000g',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
