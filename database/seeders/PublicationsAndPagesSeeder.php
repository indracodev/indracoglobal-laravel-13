<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\Page;
use Illuminate\Database\Seeder;

class PublicationsAndPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['slug' => 'home', 'title' => ['id' => 'Perusahaan FMCG Terkemuka di Indonesia Sejak 1971', 'en' => 'Leading Indonesian FMCG Company Since 1971']],
            ['slug' => 'about', 'title' => ['id' => 'Tentang Kami', 'en' => 'About Us']],
            ['slug' => 'products', 'title' => ['id' => 'Produk Kami', 'en' => 'Our Products']],
            ['slug' => 'foodservice', 'title' => ['id' => 'Jasa Boga', 'en' => 'Food Service']],
            ['slug' => 'equipment', 'title' => ['id' => 'Mesin-mesin & Peralatan Khusus', 'en' => 'Machines & Specialty Equipment']],
            ['slug' => 'businesses', 'title' => ['id' => 'Bisnis Kami', 'en' => 'Our Businesses']],
            ['slug' => 'store', 'title' => ['id' => 'Toko Daring', 'en' => 'Online Store']],
            ['slug' => 'news', 'title' => ['id' => 'Berita & Acara', 'en' => 'News & Events']],
            ['slug' => 'downloads', 'title' => ['id' => 'Unduhan', 'en' => 'Downloads']],
            ['slug' => 'career', 'title' => ['id' => 'Karir', 'en' => 'Career']],
            ['slug' => 'contact', 'title' => ['id' => 'Kontak', 'en' => 'Contact']],
            ['slug' => 'privacy', 'title' => ['id' => 'Kebijakan Privasi', 'en' => 'Privacy Policy']],
            ['slug' => 'terms', 'title' => ['id' => 'Syarat dan Ketentuan', 'en' => 'Terms and Conditions']],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'is_active' => true,
                ],
            );
        }

        $downloads = [
            ['slug' => 'indraco-company-profile', 'title' => 'INDRACO', 'subtitle' => ['id' => 'Profil Perusahaan', 'en' => 'Company Profile'], 'cover_image' => 'template/assets/images/brochure-cp.jpg', 'sort_order' => 1],
            ['slug' => 'supresso-specifications', 'title' => 'SUPRESSO', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'template/assets/images/brochure-supresso.jpg', 'sort_order' => 2],
            ['slug' => 'ucafe-specifications', 'title' => 'UCAFÉ', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'template/assets/images/brochure-products.jpg', 'sort_order' => 3],
            ['slug' => 'brochoco-specifications', 'title' => 'BROCHOCO', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'template/assets/images/brochure-products.jpg', 'sort_order' => 4],
            ['slug' => 'jaheku-specifications', 'title' => 'Jaheku', 'subtitle' => ['id' => 'Spesifikasi Produk', 'en' => 'Product Specifications'], 'cover_image' => 'template/assets/images/brochure-products.jpg', 'sort_order' => 5],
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
                'published_at' => '2026-09-10',
                'is_published' => true,
            ],
        );
    }
}
