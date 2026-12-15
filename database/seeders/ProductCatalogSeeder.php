<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductBanner;
use App\Models\ProductCategory;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categoriesData = [
            ['slug' => 'kopi', 'name' => ['id' => 'Kopi', 'en' => 'Coffee'], 'display_group' => ProductCategory::GROUP_COFFEE, 'sort_order' => 1],
            ['slug' => 'jahe', 'name' => ['id' => 'Jahe', 'en' => 'Ginger'], 'display_group' => ProductCategory::GROUP_OTHER, 'sort_order' => 2],
            ['slug' => 'santan', 'name' => ['id' => 'Santan', 'en' => 'Coconut Milk'], 'display_group' => ProductCategory::GROUP_OTHER, 'sort_order' => 3],
            ['slug' => 'cokelat', 'name' => ['id' => 'Cokelat', 'en' => 'Chocolate'], 'display_group' => ProductCategory::GROUP_OTHER, 'sort_order' => 4],
            ['slug' => 'krimer-gula', 'name' => ['id' => 'Krimer & Gula', 'en' => 'Creamer & Sugar'], 'display_group' => ProductCategory::GROUP_OTHER, 'sort_order' => 5],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = ProductCategory::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true]),
            );
        }

        $packagings = [
            ['slug' => 'can', 'name' => ['id' => 'Can', 'en' => 'Can'], 'sort_order' => 1],
            ['slug' => 'bag', 'name' => ['id' => 'Bag', 'en' => 'Bag'], 'sort_order' => 2],
            ['slug' => 'box', 'name' => ['id' => 'Box', 'en' => 'Box'], 'sort_order' => 3],
            ['slug' => 'strip-pack', 'name' => ['id' => 'Strip Pack', 'en' => 'Strip Pack'], 'sort_order' => 4],
            ['slug' => 'sachet', 'name' => ['id' => 'Sachet', 'en' => 'Sachet'], 'sort_order' => 5],
            ['slug' => 'pouch', 'name' => ['id' => 'Pouch', 'en' => 'Pouch'], 'sort_order' => 6],
            ['slug' => 'tupper', 'name' => ['id' => 'Tupper (Toples/Tub)', 'en' => 'Tupper (Jar/Tub)'], 'sort_order' => 7],
        ];

        foreach ($packagings as $pack) {
            PackagingType::query()->updateOrCreate(
                ['slug' => $pack['slug']],
                array_merge($pack, ['is_active' => true]),
            );
        }

        $productTypesData = [
            ['slug' => 'coffee-beans', 'category' => 'kopi', 'name' => ['id' => 'Biji Kopi', 'en' => 'Coffee Beans'], 'sort_order' => 1],
            ['slug' => 'ground-coffee', 'category' => 'kopi', 'name' => ['id' => 'Kopi Bubuk', 'en' => 'Ground Coffee'], 'sort_order' => 2],
            ['slug' => 'coffee-capsules', 'category' => 'kopi', 'name' => ['id' => 'Kapsul Kopi', 'en' => 'Coffee Capsules'], 'sort_order' => 3],
            ['slug' => 'drip-coffee', 'category' => 'kopi', 'name' => ['id' => 'Kopi Drip', 'en' => 'Drip Coffee'], 'sort_order' => 4],
            ['slug' => 'instant-coffee', 'category' => 'kopi', 'name' => ['id' => 'Kopi Instan', 'en' => 'Instant Coffee'], 'sort_order' => 5],
            ['slug' => 'beverage-powder', 'category' => null, 'name' => ['id' => 'Minuman Bubuk', 'en' => 'Beverage Powder'], 'sort_order' => 6],
            ['slug' => 'coconut-milk-powder', 'category' => 'santan', 'name' => ['id' => 'Santan Bubuk', 'en' => 'Coconut Milk Powder'], 'sort_order' => 7],
            ['slug' => 'coffee-machine', 'category' => 'kopi', 'name' => ['id' => 'Mesin Kopi', 'en' => 'Coffee Machine'], 'sort_order' => 8],
        ];

        $productTypes = [];
        foreach ($productTypesData as $pt) {
            $categoryId = $pt['category'] !== null ? ($categories[$pt['category']]->id ?? null) : null;
            $productTypes[$pt['slug']] = ProductType::query()->updateOrCreate(
                ['slug' => $pt['slug']],
                [
                    'product_category_id' => $categoryId,
                    'name' => $pt['name'],
                    'sort_order' => $pt['sort_order'],
                    'is_active' => true,
                ],
            );
        }

        $grammages = [
            ['slug' => '200-g', 'label' => '200 g', 'grams' => 200, 'sort_order' => 1],
            ['slug' => '500-g', 'label' => '500 g', 'grams' => 500, 'sort_order' => 2],
            ['slug' => '1000-g', 'label' => '1000 g', 'grams' => 1000, 'sort_order' => 3],
            ['slug' => '10-sachets-x-65-g', 'label' => '10 sachets x 65 g', 'grams' => 650, 'sort_order' => 4],
        ];

        $grammageModels = [];
        foreach ($grammages as $gram) {
            $grammageModels[$gram['slug']] = Grammage::query()->updateOrCreate(
                ['slug' => $gram['slug']],
                array_merge($gram, ['is_active' => true]),
            );
        }

        $brandsData = [
            [
                'slug' => 'supresso',
                'name' => 'Supresso',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_SUPRESSO,
                'description' => [
                    'id' => 'Dengan biji-biji kopi yang berasal dari timur hingga barat Indonesia, koleksi kopi single-origin Supresso menghasilkan profil rasa yang premium, mewah sekaligus unik. Dengan sepenuh hati, kami fokus menyajikan kopi kualitas tinggi untuk penikmat kopi di seluruh dunia dalam bentuk biji, bubuk, drip, dan kapsul. Nikmati pengalaman kopi Indonesia dalam kualitas dan kemurniannya, bersama Supresso.',
                    'en' => 'Sourced from coffee beans across Indonesia from east to west, Supresso single-origin coffee collection delivers a premium, luxurious, and distinctive flavor profile in whole beans, ground, drip, and capsules.',
                ],
                'logo_light' => 'assets/images/logo-supresso.png',
                'logo_dark' => null,
                'store_url' => 'https://indracostore.com/produk/supresso',
                'sort_order' => 1,
            ],
            [
                'slug' => 'balicafe',
                'name' => 'BaliCafé',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Cita rasa otentik kopi Bali, diproses dengan metode tradisional untuk aroma yang unik dan kuat.',
                    'en' => 'Authentic Balinese coffee flavor, crafted with traditional methods for a unique and bold aroma.',
                ],
                'logo_light' => 'assets/images/logo-balicafe.png',
                'logo_dark' => null,
                'store_url' => null,
                'sort_order' => 2,
                'variants' => ['Arabica Gold', 'Peaberry Robusta', 'Robusta'],
            ],
            [
                'slug' => 'ucafe',
                'name' => 'UCAFÉ',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Kopi modern untuk energi harian Anda, mudah dinikmati di mana saja.',
                    'en' => 'Modern coffee for your daily energy, easy to enjoy anywhere.',
                ],
                'logo_light' => 'assets/images/logo-ucafe.png',
                'logo_dark' => 'assets/images/logo-ucafe-invert.png',
                'store_url' => null,
                'sort_order' => 3,
                'variants' => ['Instan Cappuccino', 'Instan Hazelnut', 'Instan Mochaccino'],
            ],
            [
                'slug' => 'rasa-sayang',
                'name' => 'Rasa Sayang',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Campuran kopi nostalgia yang menghadirkan kehangatan momen keluarga.',
                    'en' => 'A nostalgic coffee blend that brings warmth to every family moment.',
                ],
                'logo_light' => 'assets/images/logo-rasa-sayang.png',
                'logo_dark' => null,
                'store_url' => null,
                'sort_order' => 4,
                'variants' => ['Kopi+Susu', 'Gold Special', 'Kopi+Gula'],
            ],
            [
                'slug' => 'tugu-buaya',
                'name' => 'Tugu Buaya',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Kopi legendaris dari Surabaya yang kuat dan berani sejak tahun 1971.',
                    'en' => 'Legendary bold and robust coffee from Surabaya since 1971.',
                ],
                'logo_light' => 'assets/images/logo-tugu-buaya.png',
                'logo_dark' => 'assets/images/logo-tugu-buaya-invert.png',
                'store_url' => null,
                'sort_order' => 5,
                'variants' => ['Kopi Special', 'Kopi Mocca', 'Kopi Jahe'],
            ],
            [
                'slug' => 'uang-emas',
                'name' => 'Uang Emas',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Biji kopi berkualitas tinggi yang dipilih untuk seduhan pagi yang sempurna.',
                    'en' => 'Carefully selected high-quality coffee beans for a perfect morning brew.',
                ],
                'logo_light' => 'assets/images/logo-uang-emas.png',
                'logo_dark' => 'assets/images/logo-uang-emas-invert.png',
                'store_url' => 'https://www.indracostore.com/produk/uangemas',
                'sort_order' => 6,
                'variants' => ['Kopi Special', 'Kopi Bro Kopi Gula Aren', 'Kopi Bro Kopi Susu Gula Aren'],
            ],
            [
                'slug' => 'brochoco',
                'name' => 'BROCHOCO',
                'category' => 'cokelat',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Minuman cokelat lezat untuk seluruh keluarga, kaya akan rasa dan nutrisi.',
                    'en' => 'Delicious chocolate beverage for the whole family, rich in taste and nutrition.',
                ],
                'logo_light' => 'assets/images/logo-brochoco.png',
                'logo_dark' => 'assets/images/logo-brochoco-invert.png',
                'store_url' => null,
                'sort_order' => 7,
                'variants' => ['Original', 'Banana'],
            ],
            [
                'slug' => 'jaheku',
                'name' => 'Jaheku',
                'category' => 'jahe',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Minuman jahe alami murni untuk menghangatkan tubuh dan pikiran Anda.',
                    'en' => 'Pure natural ginger beverage to warm your body and mind.',
                ],
                'logo_light' => 'assets/images/logo-jaheku.png',
                'logo_dark' => null,
                'store_url' => null,
                'sort_order' => 8,
                'variants' => ['Jahe Madu', 'Jahe Gula Aren'],
            ],
            [
                'slug' => 'intirasa',
                'name' => 'intiRasa',
                'category' => 'santan',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Santan bubuk intiRasa merupakan versi praktis dari cita rasa gurih ala santan kelapa yang sesungguhnya, berkualitas dan disesuaikan dengan kebutuhan dapur anda yang serba cepat.',
                    'en' => 'intiRasa coconut milk powder brings the authentic savory richness of real coconut milk in a practical format for your fast-paced kitchen.',
                ],
                'logo_light' => 'assets/images/logo-intirasa.png',
                'logo_dark' => null,
                'store_url' => null,
                'sort_order' => 9,
                'variants' => ['Santan Bubuk Original'],
            ],
            [
                'slug' => 'hao-cafe',
                'name' => 'Hao Cafe',
                'category' => 'kopi',
                'layout_type' => Brand::LAYOUT_STANDARD,
                'description' => [
                    'id' => 'Campuran kopi yang lembut dan kental, terinspirasi oleh budaya kopi Asia.',
                    'en' => 'Smooth and creamy coffee blends inspired by Asian coffee culture.',
                ],
                'logo_light' => 'assets/images/logo-haocafe.png',
                'logo_dark' => null,
                'store_url' => null,
                'sort_order' => 10,
                'variants' => ['Kopi Instan Vanilla Latte', 'Kopi Instan Cappuccino', 'Kopi Instan Mocca Mocha'],
            ],
        ];

        $brands = [];
        foreach ($brandsData as $brandData) {
            $variants = $brandData['variants'] ?? [];
            unset($brandData['variants']);

            $categorySlug = $brandData['category'];
            unset($brandData['category']);

            $brand = Brand::query()->updateOrCreate(
                ['slug' => $brandData['slug']],
                array_merge($brandData, [
                    'product_category_id' => $categories[$categorySlug]->id,
                    'mega_menu_thumbnails' => [null, null, null],
                    'is_active' => true,
                ]),
            );

            $brands[$brand->slug] = $brand;

            foreach ($variants as $idx => $variantName) {
                $variantSlug = Str::slug($variantName);
                $variant = ProductVariant::query()->updateOrCreate(
                    ['brand_id' => $brand->id, 'slug' => $variantSlug],
                    [
                        'name' => ['id' => $variantName, 'en' => $variantName],
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ],
                );

                Product::query()->updateOrCreate(
                    ['brand_id' => $brand->id, 'slug' => Str::slug($brand->name.' '.$variantName)],
                    [
                        'product_variant_id' => $variant->id,
                        'name' => [
                            'id' => $brand->name.' '.$variantName,
                            'en' => $brand->name.' '.$variantName,
                        ],
                        'pack_label' => ['id' => null, 'en' => null],
                        'image' => 'assets/images/contoh-produk.webp',
                        'buy_url' => null,
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ],
                );
            }
        }

        // Koleksi & Varian Khusus Supresso (5 kategori — tanpa Aksesoris sesuai konfirmasi)
        $supresso = $brands['supresso'];
        $collectionsConfig = [
            [
                'slug' => 'single-origin',
                'name' => ['id' => 'Single Origin', 'en' => 'Single Origin'],
                'sort_order' => 1,
                'variants' => [
                    ['name' => 'Aceh Gayo', 'color' => '#0c86ad', 'map' => 'assets/images/map-aceh.png'],
                    ['name' => 'Sumatra Mandheling', 'color' => '#b64935', 'map' => 'assets/images/map-sumatra.png'],
                    ['name' => 'Lampung', 'color' => '#d23666', 'map' => 'assets/images/map-lampung.png'],
                    ['name' => 'Manglayang', 'color' => '#fe7678', 'map' => 'assets/images/map-manglayang.png'],
                    ['name' => 'West Java', 'color' => '#308158', 'map' => 'assets/images/map-west-java.png'],
                    ['name' => 'Java', 'color' => '#8cc43d', 'map' => 'assets/images/map-java.png'],
                    ['name' => 'Bali Kintamani', 'color' => '#d8303f', 'map' => 'assets/images/map-bali.png'],
                    ['name' => 'Flores Bajawa', 'color' => '#d949bb', 'map' => 'assets/images/map-flores.png'],
                    ['name' => 'Toraja Kalosi', 'color' => '#f5c644', 'map' => 'assets/images/map-toraja.png'],
                ],
            ],
            [
                'slug' => 'gourmet',
                'name' => ['id' => 'Gourmet', 'en' => 'Gourmet'],
                'sort_order' => 2,
                'variants' => [
                    ['name' => 'Ombre Blend', 'color' => '#2b2d42'],
                    ['name' => 'Décaféiné Blend', 'color' => '#4a5759'],
                    ['name' => 'Signature Blend', 'color' => '#8d5b4c'],
                    ['name' => 'Equilibre Blend', 'color' => '#5c6b73'],
                    ['name' => 'Lumiere Blend', 'color' => '#c89b3c'],
                    ['name' => 'Exotic Blend', 'color' => '#7f4f24'],
                ],
            ],
            [
                'slug' => 'world-blend',
                'name' => ['id' => 'World Blend', 'en' => 'World Blend'],
                'sort_order' => 3,
                'variants' => [
                    ['name' => 'Costa Rica Blend', 'color' => '#2a6f97'],
                    ['name' => 'Brazilia Blend', 'color' => '#2d6a4f'],
                    ['name' => 'Nanyang Coffee', 'color' => '#6f4e37'],
                ],
            ],
            [
                'slug' => 'the-collection',
                'name' => ['id' => 'The Collection', 'en' => 'The Collection'],
                'sort_order' => 4,
                'variants' => [
                    ['name' => 'Luwak Prestige', 'color' => '#3c2a21'],
                    ['name' => 'Sumatra Peaberry', 'color' => '#6b2d2c'],
                    ['name' => 'Sumatra Mandheling Rainforest', 'color' => '#2d4739'],
                    ['name' => 'Java Arabica Organic', 'color' => '#4f772d'],
                ],
            ],
            [
                'slug' => 'kraton',
                'name' => ['id' => 'Kraton', 'en' => 'Kraton'],
                'sort_order' => 5,
                'variants' => [
                    [
                        'name' => 'KRATON',
                        'color' => '#1f2933',
                        'description' => [
                            'id' => 'Produk mesin kopi premium dari Supresso dengan merek KRATON.',
                            'en' => 'Premium coffee machine series from Supresso under the KRATON brand.',
                        ],
                    ],
                ],
            ],
        ];

        $canPackaging = PackagingType::query()->where('slug', 'can')->first();

        foreach ($collectionsConfig as $colConfig) {
            $collection = BrandCollection::query()->updateOrCreate(
                ['brand_id' => $supresso->id, 'slug' => $colConfig['slug']],
                [
                    'name' => $colConfig['name'],
                    'sort_order' => $colConfig['sort_order'],
                    'is_active' => true,
                ],
            );

            foreach ($colConfig['variants'] as $vIdx => $vData) {
                $variantSlug = Str::slug($vData['name']);
                $isSingleOrigin = $colConfig['slug'] === 'single-origin';

                $variant = ProductVariant::query()->updateOrCreate(
                    ['brand_id' => $supresso->id, 'slug' => $variantSlug],
                    [
                        'brand_collection_id' => $collection->id,
                        'name' => ['id' => $vData['name'], 'en' => $vData['name']],
                        'color_hex' => $vData['color'],
                        'circle_image' => 'assets/images/contoh-produk.webp',
                        'map_image' => $vData['map'] ?? null,
                        'description' => $vData['description'] ?? ($isSingleOrigin ? [
                            'id' => 'Kopi '.$vData['name'].' pilihan dari koleksi Single Origin Supresso dengan profil rasa khas dan seimbang.',
                            'en' => 'Selected '.$vData['name'].' coffee from the Supresso Single Origin collection with a distinctive, balanced flavor profile.',
                        ] : null),
                        'taste_notes' => $isSingleOrigin ? [
                            'id' => 'Nuansa rempah - Karamel & Cokelat - Buah segar - Natural',
                            'en' => 'Spice notes - Caramel & Chocolate - Fresh fruit - Natural',
                        ] : null,
                        'acidity_label' => $isSingleOrigin ? ['id' => 'medium acidity', 'en' => 'medium acidity'] : null,
                        'acidity_score' => $isSingleOrigin ? 3.5 : null,
                        'body_label' => $isSingleOrigin ? ['id' => 'mild body', 'en' => 'mild body'] : null,
                        'body_score' => $isSingleOrigin ? 3.5 : null,
                        'roast_level' => $isSingleOrigin ? 'FULL CITY ROAST' : null,
                        'ingredient' => $isSingleOrigin ? ['id' => '100% Kopi Arabica', 'en' => '100% Arabica Coffee'] : null,
                        'sort_order' => $vIdx + 1,
                        'is_active' => true,
                    ],
                );

                $isKraton = $colConfig['slug'] === 'kraton';

                Product::query()->updateOrCreate(
                    ['brand_id' => $supresso->id, 'slug' => $isKraton ? 'kraton-coffee-machine' : $variantSlug.'-200g'],
                    [
                        'product_variant_id' => $variant->id,
                        'product_type_id' => $isKraton ? $productTypes['coffee-machine']->id : $productTypes['coffee-beans']->id,
                        'packaging_type_id' => $isKraton ? null : $canPackaging?->id,
                        'grammage_id' => $isKraton ? null : $grammageModels['200-g']->id,
                        'name' => null,
                        'pack_label' => $isKraton ? ['id' => 'Mesin Kopi', 'en' => 'Coffee Machine'] : null,
                        'image' => 'assets/images/contoh-produk.webp',
                        'buy_url' => null,
                        'sort_order' => 1,
                        'is_active' => true,
                    ],
                );
            }
        }

        // Hero Banner Carousel Produk (dinamis dari admin)
        $banners = [
            [
                'sort_order' => 1,
                'title' => [
                    'id' => 'Koleksi Kopi Single Origin Supresso',
                    'en' => 'Supresso Single Origin Coffee Collection',
                ],
                'description' => [
                    'id' => 'Nikmati kekayaan cita rasa kopi asli Indonesia dari Aceh hingga Papua dalam kualitas premium.',
                    'en' => 'Experience the richness of authentic Indonesian coffee from Aceh to Papua in premium quality.',
                ],
                'image' => null,
                'buy_url' => 'https://www.indracostore.com/',
            ],
            [
                'sort_order' => 2,
                'title' => [
                    'id' => 'Cita Rasa Kopi Tradisional & Modern',
                    'en' => 'Traditional & Modern Coffee Flavors',
                ],
                'description' => [
                    'id' => 'Dari kopi legendaris hingga sajian praktis harian untuk menemani setiap momen Anda.',
                    'en' => 'From legendary heritage coffee to practical everyday brews for every moment.',
                ],
                'image' => null,
                'buy_url' => 'https://www.indracostore.com/',
            ],
            [
                'sort_order' => 3,
                'title' => [
                    'id' => 'Minuman Jahe, Santan & Cokelat Pilihan',
                    'en' => 'Selected Ginger, Coconut Milk & Chocolate',
                ],
                'description' => [
                    'id' => 'Beragam pilihan minuman dan bahan dapur berkualitas tinggi untuk keluarga Indonesia.',
                    'en' => 'High-quality beverages and kitchen essentials crafted for families.',
                ],
                'image' => null,
                'buy_url' => 'https://www.indracostore.com/',
            ],
        ];

        foreach ($banners as $banner) {
            ProductBanner::query()->updateOrCreate(
                ['sort_order' => $banner['sort_order']],
                array_merge($banner, ['is_active' => true]),
            );
        }
    }
}
