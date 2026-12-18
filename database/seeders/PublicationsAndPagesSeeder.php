<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\Page;
use App\Support\DefaultLegalDocuments;
use Illuminate\Database\Seeder;

class PublicationsAndPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => ['id' => 'Perusahaan FMCG Terkemuka di Indonesia Sejak 1971', 'en' => 'Leading Indonesian FMCG Company Since 1971'],
                'meta_description' => [
                    'id' => 'PT. INDRACO GLOBAL INDONESIA — Perusahaan FMCG Indonesia sejak 1971 yang menghadirkan kopi spesialti, produk minuman, jasa boga, serta mesin dan peralatan kopi.',
                    'en' => 'PT. INDRACO GLOBAL INDONESIA — Leading Indonesian FMCG company since 1971 offering specialty coffee, beverages, food service solutions, and coffee equipment.',
                ],
            ],
            [
                'slug' => 'about',
                'title' => ['id' => 'Tentang Kami', 'en' => 'About Us'],
                'meta_description' => [
                    'id' => 'Kenali sejarah, visi, misi, nilai inti, serta fasilitas produksi PT. INDRACO GLOBAL INDONESIA sejak 1971.',
                    'en' => 'Discover the history, vision, mission, core values, and manufacturing facilities of PT. INDRACO GLOBAL INDONESIA since 1971.',
                ],
            ],
            [
                'slug' => 'products',
                'title' => ['id' => 'Produk Kami', 'en' => 'Our Products'],
                'meta_description' => [
                    'id' => 'Jelajahi rangkaian produk konsumen, jasa boga, serta mesin dan peralatan kopi unggulan dari merek-merek PT. INDRACO GLOBAL INDONESIA.',
                    'en' => 'Explore consumer coffee and beverage brands, food service lines, and specialty coffee equipment by PT. INDRACO GLOBAL INDONESIA.',
                ],
            ],
            [
                'slug' => 'foodservice',
                'title' => ['id' => 'Jasa Boga', 'en' => 'Food Service'],
                'meta_description' => [
                    'id' => 'Solusi produk jasa boga kopi, teh, cokelat, dan minuman berkualitas profesional untuk hotel, restoran, dan kafe dari INDRACO.',
                    'en' => 'Professional coffee, tea, chocolate, and beverage food service solutions for hotels, restaurants, and cafes by INDRACO.',
                ],
            ],
            [
                'slug' => 'equipment',
                'title' => ['id' => 'Mesin-mesin & Peralatan Khusus', 'en' => 'Machines & Specialty Equipment'],
                'meta_description' => [
                    'id' => 'Temukan mesin kapsul kopi, mesin espresso, alat penggiling, pembuih susu, dan peralatan seduh khusus dari INDRACO.',
                    'en' => 'Discover coffee capsule machines, espresso machines, grinders, milk frothers, and specialty brewing equipment from INDRACO.',
                ],
            ],
            [
                'slug' => 'businesses',
                'title' => ['id' => 'Bisnis Kami', 'en' => 'Our Businesses'],
                'meta_description' => [
                    'id' => 'Pelajari lini bisnis PT. INDRACO GLOBAL INDONESIA mencakup distribusi ritel, ekspor-impor, manufaktur, dan kemitraan global.',
                    'en' => 'Learn about PT. INDRACO GLOBAL INDONESIA business lines across retail distribution, export-import, manufacturing, and global partnerships.',
                ],
            ],
            [
                'slug' => 'store',
                'title' => ['id' => 'Toko Daring', 'en' => 'Online Store'],
                'meta_description' => [
                    'id' => 'Belanja produk resmi PT. INDRACO GLOBAL INDONESIA melalui INDRACO Store dan berbagai marketplace resmi di Indonesia.',
                    'en' => 'Shop official PT. INDRACO GLOBAL INDONESIA products via INDRACO Store and authorized Indonesian online marketplaces.',
                ],
            ],
            [
                'slug' => 'news',
                'title' => ['id' => 'Berita & Acara', 'en' => 'News & Events'],
                'meta_description' => [
                    'id' => 'Ikuti berita terbaru, peluncuran produk, dan agenda acara dari PT. INDRACO GLOBAL INDONESIA.',
                    'en' => 'Follow the latest news, product launches, and events from PT. INDRACO GLOBAL INDONESIA.',
                ],
            ],
            [
                'slug' => 'downloads',
                'title' => ['id' => 'Unduhan', 'en' => 'Downloads'],
                'meta_description' => [
                    'id' => 'Unduh profil perusahaan dan brosur spesifikasi produk resmi PT. INDRACO GLOBAL INDONESIA.',
                    'en' => 'Download the official company profile and product specification brochures of PT. INDRACO GLOBAL INDONESIA.',
                ],
            ],
            [
                'slug' => 'career',
                'title' => ['id' => 'Karir', 'en' => 'Career'],
                'meta_description' => [
                    'id' => 'Bergabung dan berkembang bersama PT. INDRACO GLOBAL INDONESIA melalui portal lowongan kerja resmi kami.',
                    'en' => 'Join and grow your career with PT. INDRACO GLOBAL INDONESIA through our official recruitment portals.',
                ],
            ],
            [
                'slug' => 'contact',
                'title' => ['id' => 'Kontak', 'en' => 'Contact'],
                'meta_description' => [
                    'id' => 'Hubungi kantor pusat, layanan pelanggan, serta tim penjualan domestik dan internasional PT. INDRACO GLOBAL INDONESIA.',
                    'en' => 'Contact the headquarters, customer service, and domestic or international sales teams of PT. INDRACO GLOBAL INDONESIA.',
                ],
            ],
            [
                'slug' => 'privacy',
                'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy'],
                'meta_description' => [
                    'id' => 'Kebijakan Privasi mengenai pengumpulan, penggunaan, dan perlindungan data pribadi pengguna situs web PT. INDRACO GLOBAL INDONESIA.',
                    'en' => 'Privacy Policy describing how PT. INDRACO GLOBAL INDONESIA collects, uses, and protects personal data on our website.',
                ],
            ],
            [
                'slug' => 'terms',
                'title' => ['id' => 'Syarat dan Ketentuan', 'en' => 'Terms and Conditions'],
                'meta_description' => [
                    'id' => 'Syarat dan Ketentuan penggunaan situs web dan layanan resmi PT. INDRACO GLOBAL INDONESIA.',
                    'en' => 'Terms and Conditions governing access to and use of the official website and services of PT. INDRACO GLOBAL INDONESIA.',
                ],
            ],
            [
                'slug' => 'links',
                'title' => ['id' => 'Tautan Resmi', 'en' => 'Official Links'],
                'meta_description' => [
                    'id' => 'Akses seluruh tautan resmi INDRACO Global Indonesia: situs web, toko daring, lokapasar, dan media sosial.',
                    'en' => 'Access all official links of INDRACO Global Indonesia: website, online stores, marketplaces, and social media.',
                ],
            ],
        ];

        foreach ($pages as $page) {
            $record = Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'meta_description' => $page['meta_description'],
                    'is_active' => true,
                ],
            );

            if (in_array($page['slug'], ['privacy', 'terms'], true)) {
                $existingContent = is_array($record->content) ? $record->content : [];
                $hasId = trim((string) ($existingContent['id'] ?? '')) !== '';
                $hasEn = trim((string) ($existingContent['en'] ?? '')) !== '';

                if (! $hasId || ! $hasEn) {
                    $defaultDoc = DefaultLegalDocuments::forSlug($page['slug']);
                    if ($defaultDoc !== null) {
                        $record->update([
                            'content' => [
                                'id' => $hasId ? $existingContent['id'] : $defaultDoc['id'],
                                'en' => $hasEn ? $existingContent['en'] : $defaultDoc['en'],
                            ],
                        ]);
                    }
                }
            }
        }

        $downloads = [
            ['slug' => 'indraco-company-profile', 'title' => 'INDRACO', 'subtitle' => ['id' => 'Profil Perusahaan', 'en' => 'Company Profile'], 'cover_image' => 'assets/images/brochure-cp.jpg', 'sort_order' => 1],
            ['slug' => 'supresso-specifications', 'title' => 'SUPRESSO', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'assets/images/brochure-supresso.jpg', 'sort_order' => 2],
            ['slug' => 'ucafe-specifications', 'title' => 'UCAFÉ', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'assets/images/brochure-products.jpg', 'sort_order' => 3],
            ['slug' => 'brochoco-specifications', 'title' => 'BROCHOCO', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'assets/images/brochure-products.jpg', 'sort_order' => 4],
            ['slug' => 'jaheku-specifications', 'title' => 'Jaheku', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'assets/images/brochure-products.jpg', 'sort_order' => 5],
        ];

        foreach ($downloads as $download) {
            Download::query()->updateOrCreate(
                ['slug' => $download['slug']],
                array_merge($download, ['file_path' => null, 'is_active' => true]),
            );
        }

        NewsArticle::query()->updateOrCreate(
            ['slug' => 'kopi-uang-emas-semarakkan-roadshow-ludruk-merdeka-2026'],
            [
                'title' => [
                    'id' => 'Kopi Uang Emas Semarakkan Roadshow Ludruk Merdeka 2026',
                    'en' => 'Uang Emas Coffee Enlivens the 2026 Ludruk Merdeka Roadshow',
                ],
                'excerpt' => [
                    'id' => 'Kopi Uang Emas hadir menyapa masyarakat dalam rangkaian kegiatan budaya Roadshow Ludruk Merdeka 2026.',
                    'en' => 'Uang Emas Coffee connected with local communities throughout the 2026 Ludruk Merdeka cultural roadshow.',
                ],
                'body' => [
                    'id' => "Kopi Uang Emas kembali menghadirkan kehangatan bersama masyarakat melalui dukungan penuh pada rangkaian acara budaya Roadshow Ludruk Merdeka 2026.\n\nPengunjung dapat menikmati seduhan langsung berbagai varian unggulan Kopi Uang Emas sembari melestarikan kesenian tradisional Jawa Timur.",
                    'en' => "Uang Emas Coffee brought warmth to local communities by supporting the 2026 Ludruk Merdeka cultural roadshow.\n\nVisitors enjoyed freshly brewed Uang Emas coffee variants while celebrating traditional East Javanese performing arts.",
                ],
                'image' => null,
                'published_at' => now()->subDays(7)->toDateString(),
                'is_published' => true,
            ],
        );

        $this->call(PageSectionSeeder::class);
    }
}
