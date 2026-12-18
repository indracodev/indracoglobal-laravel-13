<?php

namespace App\Support;

class DefaultLegalDocuments
{
    /**
     * Default bilingual meta descriptions for all static CMS pages.
     *
     * @return array<string, array{id: string, en: string}>
     */
    public static function defaultMetaDescriptions(): array
    {
        return [
            'home' => [
                'id' => 'PT. INDRACO GLOBAL INDONESIA — Perusahaan FMCG Indonesia sejak 1971 yang menghadirkan kopi spesialti, produk minuman, jasa boga, serta mesin dan peralatan kopi.',
                'en' => 'PT. INDRACO GLOBAL INDONESIA — Leading Indonesian FMCG company since 1971 offering specialty coffee, beverages, food service solutions, and coffee equipment.',
            ],
            'about' => [
                'id' => 'Kenali sejarah, visi, misi, nilai inti, serta fasilitas produksi PT. INDRACO GLOBAL INDONESIA sejak 1971.',
                'en' => 'Discover the history, vision, mission, core values, and manufacturing facilities of PT. INDRACO GLOBAL INDONESIA since 1971.',
            ],
            'products' => [
                'id' => 'Jelajahi rangkaian produk konsumen, jasa boga, serta mesin dan peralatan kopi unggulan dari merek-merek PT. INDRACO GLOBAL INDONESIA.',
                'en' => 'Explore consumer coffee and beverage brands, food service lines, and specialty coffee equipment by PT. INDRACO GLOBAL INDONESIA.',
            ],
            'foodservice' => [
                'id' => 'Solusi produk jasa boga kopi, teh, cokelat, dan minuman berkualitas profesional untuk hotel, restoran, dan kafe dari INDRACO.',
                'en' => 'Professional coffee, tea, chocolate, and beverage food service solutions for hotels, restaurants, and cafes by INDRACO.',
            ],
            'equipment' => [
                'id' => 'Temukan mesin kapsul kopi, mesin espresso, alat penggiling, pembuih susu, dan peralatan seduh khusus dari INDRACO.',
                'en' => 'Discover coffee capsule machines, espresso machines, grinders, milk frothers, and specialty brewing equipment from INDRACO.',
            ],
            'businesses' => [
                'id' => 'Pelajari lini bisnis PT. INDRACO GLOBAL INDONESIA mencakup distribusi ritel, ekspor-impor, manufaktur, dan kemitraan global.',
                'en' => 'Learn about PT. INDRACO GLOBAL INDONESIA business lines across retail distribution, export-import, manufacturing, and global partnerships.',
            ],
            'store' => [
                'id' => 'Belanja produk resmi PT. INDRACO GLOBAL INDONESIA melalui INDRACO Store dan berbagai marketplace resmi di Indonesia.',
                'en' => 'Shop official PT. INDRACO GLOBAL INDONESIA products via INDRACO Store and authorized Indonesian online marketplaces.',
            ],
            'news' => [
                'id' => 'Ikuti berita terbaru, peluncuran produk, dan agenda acara dari PT. INDRACO GLOBAL INDONESIA.',
                'en' => 'Follow the latest news, product launches, and events from PT. INDRACO GLOBAL INDONESIA.',
            ],
            'downloads' => [
                'id' => 'Unduh profil perusahaan dan brosur spesifikasi produk resmi PT. INDRACO GLOBAL INDONESIA.',
                'en' => 'Download the official company profile and product specification brochures of PT. INDRACO GLOBAL INDONESIA.',
            ],
            'career' => [
                'id' => 'Bergabung dan berkembang bersama PT. INDRACO GLOBAL INDONESIA melalui portal lowongan kerja resmi kami.',
                'en' => 'Join and grow your career with PT. INDRACO GLOBAL INDONESIA through our official recruitment portals.',
            ],
            'contact' => [
                'id' => 'Hubungi kantor pusat, layanan pelanggan, serta tim penjualan domestik dan internasional PT. INDRACO GLOBAL INDONESIA.',
                'en' => 'Contact the headquarters, customer service, and domestic or international sales teams of PT. INDRACO GLOBAL INDONESIA.',
            ],
            'privacy' => [
                'id' => 'Kebijakan Privasi mengenai pengumpulan, penggunaan, dan perlindungan data pribadi pengguna situs web PT. INDRACO GLOBAL INDONESIA.',
                'en' => 'Privacy Policy describing how PT. INDRACO GLOBAL INDONESIA collects, uses, and protects personal data on our website.',
            ],
            'terms' => [
                'id' => 'Syarat dan Ketentuan penggunaan situs web dan layanan resmi PT. INDRACO GLOBAL INDONESIA.',
                'en' => 'Terms and Conditions governing access to and use of the official website and services of PT. INDRACO GLOBAL INDONESIA.',
            ],
            'links' => [
                'id' => 'Akses seluruh tautan resmi INDRACO Global Indonesia: situs web, toko daring, lokapasar, dan media sosial.',
                'en' => 'Access all official links of INDRACO Global Indonesia: website, online stores, marketplaces, and social media.',
            ],
        ];
    }

    /**
     * Render and sanitize the default bilingual HTML document for privacy or terms pages.
     *
     * @return array{id: string, en: string}|null
     */
    public static function forSlug(string $slug): ?array
    {
        $viewName = match ($slug) {
            'privacy' => 'pages.partials.default-privacy',
            'terms' => 'pages.partials.default-terms',
            default => null,
        };

        if ($viewName === null || ! view()->exists($viewName)) {
            return null;
        }

        $previousLocale = app()->getLocale();

        try {
            app()->setLocale('id');
            $rawId = view($viewName, ['locale' => 'id'])->render();

            app()->setLocale('en');
            $rawEn = view($viewName, ['locale' => 'en'])->render();
        } finally {
            app()->setLocale($previousLocale);
        }

        return [
            'id' => RichText::sanitize($rawId, RichText::MODE_DOCUMENT),
            'en' => RichText::sanitize($rawEn, RichText::MODE_DOCUMENT),
        ];
    }
}
