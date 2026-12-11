<?php

namespace Database\Seeders;

use App\Models\EquipmentCategory;
use App\Models\EquipmentItem;
use App\Models\FoodserviceItem;
use Illuminate\Database\Seeder;

class FoodserviceAndEquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $foodservices = [
            [
                'slug' => 'kopi',
                'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
                'description' => [
                    'id' => 'Dari biji kopi Sumatra hingga Papua, serangkaian kopi spesial Indonesia yang terkenal di seluruh dunia.',
                    'en' => 'From Sumatra to Papua coffee beans, a curated range of specialty Indonesian coffees renowned worldwide.',
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'krimer',
                'name' => ['id' => 'Krimer', 'en' => 'Creamer'],
                'description' => [
                    'id' => 'Krimer berkualitas dengan standar produksi dan penjaminan mutu yang tinggi, untuk skala konsumsi rumah ataupun industri.',
                    'en' => 'High-quality creamer with strict production and quality assurance standards, for both household and industrial scale.',
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'teh',
                'name' => ['id' => 'Teh', 'en' => 'Tea'],
                'description' => [
                    'id' => 'Teh autentik Indonesia dengan pengalaman tradisi ngeteh yang kaya. Rasa yang kuat dengan tekstur yang lembut.',
                    'en' => 'Authentic Indonesian tea delivering a rich tea-drinking tradition with full flavor and smooth texture.',
                ],
                'sort_order' => 3,
            ],
            [
                'slug' => 'jahe',
                'name' => ['id' => 'Jahe', 'en' => 'Ginger'],
                'description' => [
                    'id' => 'Minuman jahe premium yang diracik untuk memberikan kehangatan yang seimbang sempurna, dalam berbagai varian yang istimewa.',
                    'en' => 'Premium ginger beverages crafted for perfectly balanced warmth across distinctive variants.',
                ],
                'sort_order' => 4,
            ],
            [
                'slug' => 'cokelat',
                'name' => ['id' => 'Cokelat', 'en' => 'Chocolate'],
                'description' => [
                    'id' => 'Dipetik dari kebun kakao asli Indonesia, lini produk cokelat kami mengutamakan rasa yang asli dengan tekstur yang lembut, kaya dan mewah.',
                    'en' => 'Harvested from authentic Indonesian cocoa plantations, our chocolate line delivers genuine flavor with a smooth, rich, and luxurious texture.',
                ],
                'sort_order' => 5,
            ],
            [
                'slug' => 'gula',
                'name' => ['id' => 'Gula', 'en' => 'Sugar'],
                'description' => [
                    'id' => 'Gula dan berbagai produk pemanis lainnya juga tersedia dalam berbagai tipe, ukuran dan skala produksi/bisnis.',
                    'en' => 'Sugar and a wide selection of sweeteners available in multiple types, sizes, and business production scales.',
                ],
                'sort_order' => 6,
            ],
        ];

        foreach ($foodservices as $item) {
            FoodserviceItem::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_active' => true]),
            );
        }

        $equipmentCategories = [
            [
                'slug' => 'mesin-kopi',
                'name' => ['id' => 'Mesin Kopi', 'en' => 'Coffee Machines'],
                'description' => [
                    'id' => 'Menjaga kualitas kopi tetap prima lewat proses cermat yang dilakukan dengan mesin kopi terbaik.',
                    'en' => 'Preserving coffee excellence through precision brewing with our finest coffee machines.',
                ],
                'sort_order' => 1,
                'items' => [
                    [
                        'slug' => 'mesin-kopi-full-otomatis',
                        'name' => ['id' => 'Mesin Kopi Full-Otomatis', 'en' => 'Full-Automatic Coffee Machines'],
                        'description' => [
                            'id' => 'Mesin kopi full-otomatis - Siapkan kopi dalam hitungan menit, dengan hanya tap pada mesin yang mudah penggunaannya. Bentuknya ergonomis dan bisa diandalkan setiap hari.',
                            'en' => 'Prepare coffee in minutes with a single tap on an intuitive, ergonomic, and dependable daily coffee machine.',
                        ],
                        'image' => 'template/assets/images/eq-coffee-machine-full-auto.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'mesin-kopi-semi-otomatis',
                        'name' => ['id' => 'Mesin Kopi Semi-Otomatis', 'en' => 'Semi-Automatic Coffee Machines'],
                        'description' => [
                            'id' => 'Sajikan kopi dengan mudah, memanfaatkan mesin semi-otomatis yang terpercaya. Mudah digunakan, siap dalam hitungan menit.',
                            'en' => 'Serve coffee effortlessly with a reliable semi-automatic machine that is easy to use and ready in minutes.',
                        ],
                        'image' => 'template/assets/images/eq-coffee-machine-semi-auto.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'sistem-seduh-kopi',
                        'name' => ['id' => 'Sistem Seduh Kopi', 'en' => 'Coffee Brewing Systems'],
                        'description' => [
                            'id' => 'Dengan pengetahuan pakar kopi, kami mempersembahkan sistem penyeduhan kopi yang sesuai untuk berbagai keperluan dan metode penyajian. Semua demi kualitas dan rasa kopi terbaik.',
                            'en' => 'Backed by coffee expertise, our brewing systems adapt to diverse serving methods for the finest cup quality.',
                        ],
                        'image' => 'template/assets/images/eq-seduh-kopi.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'mesin-kapsul-kopi',
                        'name' => ['id' => 'Mesin Kapsul Kopi', 'en' => 'Coffee Capsule Machines'],
                        'description' => [
                            'id' => 'Menyajikan kopi dengan lebih mudah. Mesin kapsul kopi yang mudah digunakan, hemat energi demi pengalaman kopi terbaik.',
                            'en' => 'Brew coffee effortlessly with easy-to-use, energy-efficient capsule machines for an exceptional coffee experience.',
                        ],
                        'image' => 'template/assets/images/eq-capsules-machine.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'alat-penggiling',
                        'name' => ['id' => 'Alat Penggiling', 'en' => 'Coffee Grinders'],
                        'description' => [
                            'id' => 'Untuk penggunaan pribadi dan profesional, dapatkan manfaat terbaik dari mesin giling kopi kami, cara lebih baik dalam menyajikan aslinya rasa kopi.',
                            'en' => 'For both personal and professional use, get the best performance from our coffee grinders to bring out authentic coffee flavor.',
                        ],
                        'image' => 'template/assets/images/eq-grinder.png',
                        'is_foreign_term' => false,
                    ],
                ],
            ],
            [
                'slug' => 'dispenser-minuman',
                'name' => ['id' => 'Dispenser Minuman', 'en' => 'Beverage Dispensers'],
                'description' => [
                    'id' => 'Set dispenser minuman dengan teknologi terbaru untuk berbagai acara.',
                    'en' => 'Modern beverage dispenser lineup built with the latest technology for every occasion.',
                ],
                'sort_order' => 2,
                'items' => [
                    [
                        'slug' => 'mesin-minuman-instan',
                        'name' => ['id' => 'Mesin Minuman Instan', 'en' => 'Instant Drink Machines'],
                        'description' => [
                            'id' => 'Jaga kualitas minuman tetap paling baik, dan sajikan lebih baik menggunakan mesin minuman instan kami.',
                            'en' => 'Maintain top beverage quality and serve faster with our instant drink dispensers.',
                        ],
                        'image' => 'template/assets/images/eq-instant-drink-machine.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'mesin-minuman-dingin',
                        'name' => ['id' => 'Mesin Minuman Dingin', 'en' => 'Cold Drink Dispensers'],
                        'description' => [
                            'id' => 'Untuk berbagai jenis minuman segar! Dispenser minuman dingin kami telah siap untuk berbagai kegunaan, semua untuk kelancaran aktivitas Anda.',
                            'en' => 'Designed for a variety of refreshing chilled beverages to support smooth daily operations.',
                        ],
                        'image' => 'template/assets/images/eq-dispenser-cold.png',
                        'is_foreign_term' => false,
                    ],
                ],
            ],
            [
                'slug' => 'aksesoris',
                'name' => ['id' => 'Aksesoris', 'en' => 'Accessories'],
                'description' => [
                    'id' => 'Dari mesin pengaduk susu sampai gelas berlapis dua, nikmati alat-alat tradisi kami.',
                    'en' => 'From milk frothers to double-wall glass cups, enjoy our curated brewing accessories.',
                ],
                'sort_order' => 3,
                'items' => [
                    [
                        'slug' => 'pembuih-susu',
                        'name' => ['id' => 'Pembuih Susu', 'en' => 'Milk Frothers'],
                        'description' => [
                            'id' => 'Menjaga kualitas produk susu Anda pada tingkat kesegaran paling tinggi. Koleksi alat pengaduk susu kami memudahkan Anda menikmati susu segar setiap hari.',
                            'en' => 'Keep your dairy at peak freshness and create creamy foam effortlessly every day.',
                        ],
                        'image' => 'template/assets/images/eq-acc-milk-shake.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'ketel-elektrik',
                        'name' => ['id' => 'Ketel Elektrik', 'en' => 'Electric Kettles'],
                        'description' => [
                            'id' => 'Menjaga kopi dan teh pada suhu optimum memerlukan dedikasi khusus. Ketel elektrik membuat suhu terjaga dalam waktu yang lebih lama, memastikan hasil seduhan tetap prima.',
                            'en' => 'Maintain optimal brewing temperatures longer for consistently excellent coffee and tea extractions.',
                        ],
                        'image' => 'template/assets/images/eq-acc-electric-ketel.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'french-press',
                        'name' => ['id' => 'French Press', 'en' => 'French Press'],
                        'description' => [
                            'id' => 'Sentuhan artistik dari alat French Press kini lebih dekat dengan keseharian Anda.',
                            'en' => 'Bring the classic artistry of French Press brewing closer to your everyday routine.',
                        ],
                        'image' => 'template/assets/images/eq-acc-french-press.png',
                        'is_foreign_term' => true,
                    ],
                    [
                        'slug' => 'moka-pot',
                        'name' => ['id' => 'Moka Pot', 'en' => 'Moka Pot'],
                        'description' => [
                            'id' => 'Menggunakan sistem aliran moka pot yang legendaris, metode seduh favorit kami menghasilkan produk dan pengalaman kopi yang nyata.',
                            'en' => 'Using the legendary moka pot extraction method for rich, authentic coffee experiences.',
                        ],
                        'image' => 'template/assets/images/eq-acc-moka-pot.png',
                        'is_foreign_term' => false,
                    ],
                    [
                        'slug' => 'gelas-dua-lapis',
                        'name' => ['id' => 'Gelas Dua Lapis', 'en' => 'Double-Wall Glass Cups'],
                        'description' => [
                            'id' => 'Sentuhan artistik dalam penyajian kopi, semua dalam bentuk gelas unik ini.',
                            'en' => 'An artistic touch to coffee presentation in uniquely crafted double-wall glassware.',
                        ],
                        'image' => 'template/assets/images/eq-acc-2glass.png',
                        'is_foreign_term' => false,
                    ],
                ],
            ],
        ];

        foreach ($equipmentCategories as $catData) {
            $items = $catData['items'];
            unset($catData['items']);

            $category = EquipmentCategory::query()->updateOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['is_active' => true]),
            );

            foreach ($items as $idx => $item) {
                EquipmentItem::query()->updateOrCreate(
                    ['slug' => $item['slug']],
                    array_merge($item, [
                        'equipment_category_id' => $category->id,
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]),
                );
            }
        }
    }
}
