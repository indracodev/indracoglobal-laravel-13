<?php

namespace App\Support;

use App\Models\PageSection;

class PageSectionSchema
{
    /**
     * All supported editable fields in the section form.
     *
     * @var list<string>
     */
    public const array ALL_FIELDS = ['title', 'subtitle', 'body', 'image_light', 'image_dark', 'year'];

    /**
     * Human-friendly Indonesian labels for section fields.
     *
     * @var array<string, string>
     */
    public const array FIELD_LABELS = [
        'title' => 'Judul',
        'subtitle' => 'Subjudul',
        'body' => 'Isi Konten',
        'image_light' => 'Gambar Terang',
        'image_dark' => 'Gambar Gelap',
        'year' => 'Tahun',
    ];

    /**
     * Static page metadata: public route, document editor support, section table visibility,
     * dynamic repeatable prefixes, and fixed section tracing metadata.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function pages(): array
    {
        return [
            'home' => [
                'public_route' => 'home',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => null,
                'dynamic_prefixes' => [
                    'focus_' => [
                        'label' => 'Kartu Fokus Usaha',
                        'example' => 'focus_export',
                        'location' => 'Grid kartu di bagian Fokus Usaha Kami',
                        'fields' => ['title', 'body', 'image_light'],
                    ],
                ],
                'fixed_sections' => [
                    'hero' => [
                        'location' => 'Hero banner utama di atas video latar beranda',
                        'fields' => ['title', 'subtitle', 'body'],
                    ],
                    'intro' => [
                        'location' => 'Paragraf pengantar perusahaan di sebelah kartu Buletin',
                        'fields' => ['title', 'body'],
                    ],
                    'newsletter' => [
                        'location' => 'Kartu formulir berlangganan Buletin',
                        'fields' => ['title'],
                    ],
                    'focus_header' => [
                        'location' => 'Judul bagian Fokus Usaha Kami',
                        'fields' => ['title'],
                    ],
                    'trust' => [
                        'location' => 'Blok angka kepercayaan pelanggan (1.000.000+) & tombol kontak',
                        'fields' => ['title', 'subtitle', 'body'],
                    ],
                    'store_promo' => [
                        'location' => 'Blok promosi INDRACO Store beserta ilustrasi keranjang',
                        'fields' => ['body', 'image_light'],
                    ],
                    'contact_header' => [
                        'location' => 'Judul bagian Hubungi Kami di bawah beranda',
                        'fields' => ['title'],
                    ],
                    'contact_office' => [
                        'location' => 'Kartu kontak Kantor Kami (alamat otomatis dari Pengaturan Situs)',
                        'fields' => ['title', 'image_light'],
                    ],
                    'contact_phone' => [
                        'location' => 'Kartu kontak Telepon (nomor otomatis dari Pengaturan Situs)',
                        'fields' => ['title', 'image_light'],
                    ],
                    'contact_email' => [
                        'location' => 'Kartu kontak Surel (surel otomatis dari Pengaturan Situs)',
                        'fields' => ['title', 'image_light'],
                    ],
                ],
            ],

            'about' => [
                'public_route' => 'about',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => null,
                'dynamic_prefixes' => [
                    'timeline_' => [
                        'label' => 'Item Linimasa Sejarah',
                        'example' => 'timeline_2025',
                        'location' => 'Bagian linimasa sejarah perusahaan (animasi gulir desktop)',
                        'fields' => ['year', 'title', 'subtitle', 'body', 'image_light'],
                    ],
                    'value_' => [
                        'label' => 'Item Nilai Perusahaan',
                        'example' => 'value_excellence',
                        'location' => 'Daftar kartu di bagian Nilai Kami',
                        'fields' => ['title', 'body', 'image_light', 'image_dark'],
                    ],
                ],
                'fixed_sections' => [
                    'intro' => [
                        'location' => 'Ilustrasi pembuka & pengantar Tentang Kami',
                        'fields' => ['title', 'body', 'image_light'],
                    ],
                    'vision' => [
                        'location' => 'Blok Visi sekaligus ilustrasi sketsa Visi & Misi',
                        'fields' => ['title', 'body', 'image_light'],
                    ],
                    'mission' => [
                        'location' => 'Blok Misi (berbagi ilustrasi sketsa dengan bagian Visi)',
                        'fields' => ['title', 'body'],
                    ],
                    'values_header' => [
                        'location' => 'Ilustrasi, judul, & pengantar bagian Nilai Kami',
                        'fields' => ['title', 'body', 'image_light'],
                    ],
                    'factories_header' => [
                        'location' => 'Ilustrasi, judul, & pengantar Pabrik Kami (daftar pabrik dikelola di Lokasi Pabrik)',
                        'fields' => ['title', 'body', 'image_light'],
                    ],
                ],
            ],

            'products' => [
                'public_route' => 'products.index',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => 'Spanduk atas dikelola di menu Spanduk Produk; daftar merek dikelola di Merek Konsumen.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [
                    'order_cta' => [
                        'location' => 'Blok ajakan pemesanan INDRACO Store & Lokapasar di bagian bawah halaman Produk',
                        'fields' => ['title', 'subtitle', 'body'],
                    ],
                ],
            ],

            'foodservice' => [
                'public_route' => 'foodservice',
                'has_document_content' => false,
                'supports_sections' => false,
                'managed_elsewhere' => 'Daftar layanan Jasa Boga dikelola di menu Katalog Produk → Jasa Boga. Halaman ini hanya mengatur judul & meta SEO.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],

            'equipment' => [
                'public_route' => 'equipment',
                'has_document_content' => false,
                'supports_sections' => false,
                'managed_elsewhere' => 'Kategori & item mesin kopi dikelola di menu Kategori Peralatan dan Mesin & Peralatan. Halaman ini hanya mengatur judul & meta SEO.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],

            'businesses' => [
                'public_route' => 'businesses',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => null,
                'dynamic_prefixes' => [],
                'fixed_sections' => [
                    'export' => [
                        'location' => 'Bagian Ekspor Produk Makanan & Minuman (judul 2 baris, pengantar, daftar poin, ikon)',
                        'fields' => ['title', 'subtitle', 'body', 'image_light', 'image_dark'],
                    ],
                    'oem' => [
                        'location' => 'Bagian Layanan Pengemasan Label Privat / OEM',
                        'fields' => ['title', 'subtitle', 'body', 'image_light', 'image_dark'],
                    ],
                    'distribution' => [
                        'location' => 'Judul & pengantar bagian Jalur-jalur Distribusi',
                        'fields' => ['title', 'subtitle'],
                    ],
                    'distribution_domestic' => [
                        'location' => 'Kartu Peta Distribusi Domestik',
                        'fields' => ['title', 'body', 'image_light', 'image_dark'],
                    ],
                    'distribution_international' => [
                        'location' => 'Kartu Peta Distribusi Internasional',
                        'fields' => ['title', 'body', 'image_light', 'image_dark'],
                    ],
                    'online' => [
                        'location' => 'Judul & pengantar bagian Belanja Online',
                        'fields' => ['title', 'subtitle'],
                    ],
                    'online_ecommerce' => [
                        'location' => 'Kartu Perdagangan Elektronik (logo toko otomatis dari Toko Daring)',
                        'fields' => ['title', 'body', 'image_light', 'image_dark'],
                    ],
                    'online_marketplace' => [
                        'location' => 'Kartu Lokapasar (logo lokapasar otomatis dari Toko Daring)',
                        'fields' => ['title', 'body', 'image_light', 'image_dark'],
                    ],
                ],
            ],

            'store' => [
                'public_route' => 'store',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => 'Daftar toko & lokapasar dikelola di menu Saluran & Perusahaan → Toko Daring.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [
                    'official_stores' => [
                        'location' => 'Judul kelompok Gerai Resmi',
                        'fields' => ['title'],
                    ],
                    'marketplaces' => [
                        'location' => 'Judul kelompok Lokapasar',
                        'fields' => ['title'],
                    ],
                ],
            ],

            'news' => [
                'public_route' => 'news',
                'has_document_content' => false,
                'supports_sections' => false,
                'managed_elsewhere' => 'Artikel berita dikelola di menu Konten & Publikasi → Berita & Acara. Halaman ini hanya mengatur judul & meta SEO.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],

            'downloads' => [
                'public_route' => 'downloads',
                'has_document_content' => false,
                'supports_sections' => false,
                'managed_elsewhere' => 'Daftar brosur PDF dikelola di menu Konten & Publikasi → Unduhan / Brosur. Halaman ini hanya mengatur judul & meta SEO.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],

            'career' => [
                'public_route' => 'career',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => 'Daftar portal lowongan dikelola di menu Saluran & Perusahaan → Portal Karir.',
                'dynamic_prefixes' => [
                    'stage_' => [
                        'label' => 'Tahap Rekrutmen',
                        'example' => 'stage_6',
                        'location' => 'Daftar ikon & judul alur tahapan rekrutmen',
                        'fields' => ['title', 'image_light', 'image_dark'],
                    ],
                ],
                'fixed_sections' => [
                    'hero' => [
                        'location' => 'Hero banner Karir (judul, subjudul, gambar banner, & paragraf pengantar)',
                        'fields' => ['title', 'subtitle', 'body', 'image_light'],
                    ],
                    'portals_header' => [
                        'location' => 'Judul di atas daftar logo Portal Lowongan',
                        'fields' => ['title'],
                    ],
                ],
            ],

            'contact' => [
                'public_route' => 'contact',
                'has_document_content' => false,
                'supports_sections' => true,
                'managed_elsewhere' => 'Alamat/telepon dikelola di Pengaturan Situs; divisi penjualan dikelola di menu Kontak Penjualan.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [
                    'header' => [
                        'location' => 'Judul utama & teks pengantar di atas formulir kontak',
                        'fields' => ['title', 'subtitle'],
                    ],
                    'domestic_sales' => [
                        'location' => 'Judul kolom Kontak Penjualan Domestik',
                        'fields' => ['title'],
                    ],
                    'international_sales' => [
                        'location' => 'Judul kolom Kontak Penjualan Internasional',
                        'fields' => ['title'],
                    ],
                ],
            ],

            'privacy' => [
                'public_route' => 'privacy',
                'has_document_content' => true,
                'supports_sections' => false,
                'managed_elsewhere' => null,
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],

            'terms' => [
                'public_route' => 'terms',
                'has_document_content' => true,
                'supports_sections' => false,
                'managed_elsewhere' => null,
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],

            'links' => [
                'public_route' => 'links',
                'has_document_content' => false,
                'supports_sections' => false,
                'managed_elsewhere' => 'Daftar tombol tautan dikelola di menu Saluran & Perusahaan → Daftar Tautan. Halaman ini hanya mengatur judul & meta SEO.',
                'dynamic_prefixes' => [],
                'fixed_sections' => [],
            ],
        ];
    }

    /**
     * Retrieve page schema config for a slug.
     *
     * @return array<string, mixed>
     */
    public static function forPage(string $slug): array
    {
        return self::pages()[$slug] ?? [
            'public_route' => null,
            'has_document_content' => true,
            'supports_sections' => true,
            'managed_elsewhere' => null,
            'dynamic_prefixes' => [],
            'fixed_sections' => [],
        ];
    }

    public static function publicUrl(string $slug): ?string
    {
        $routeName = self::forPage($slug)['public_route'] ?? null;

        return is_string($routeName) && $routeName !== '' ? route($routeName) : null;
    }

    public static function hasDocumentContent(string $slug): bool
    {
        return (bool) (self::forPage($slug)['has_document_content'] ?? false);
    }

    public static function supportsSections(string $slug): bool
    {
        return (bool) (self::forPage($slug)['supports_sections'] ?? false);
    }

    public static function managedElsewhereNote(string $slug): ?string
    {
        $note = self::forPage($slug)['managed_elsewhere'] ?? null;

        return is_string($note) && $note !== '' ? $note : null;
    }

    /**
     * Dynamic repeatable prefixes allowed for creating new sections on a page.
     *
     * @return array<string, array{label: string, example: string, location: string, fields: list<string>}>
     */
    public static function dynamicPrefixes(string $slug): array
    {
        /** @var array<string, array{label: string, example: string, location: string, fields: list<string>}> */
        return self::forPage($slug)['dynamic_prefixes'] ?? [];
    }

    public static function canCreateSections(string $slug): bool
    {
        return self::dynamicPrefixes($slug) !== [];
    }

    public static function isFixedSection(string $slug, string $sectionKey): bool
    {
        $fixed = self::forPage($slug)['fixed_sections'] ?? [];

        return array_key_exists($sectionKey, $fixed);
    }

    public static function matchesDynamicPrefix(string $slug, string $sectionKey): bool
    {
        foreach (array_keys(self::dynamicPrefixes($slug)) as $prefix) {
            if (str_starts_with($sectionKey, $prefix) && strlen($sectionKey) > strlen($prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve tracing info (kind, location, rendered fields, deletable/key-locked flags) for a section.
     *
     * @return array{kind: string, location: string, fields: list<string>, key_locked: bool, deletable: bool}
     */
    public static function describeSection(string $slug, ?string $sectionKey): array
    {
        $pageSchema = self::forPage($slug);
        $fixed = $pageSchema['fixed_sections'] ?? [];
        $prefixes = self::dynamicPrefixes($slug);

        if (is_string($sectionKey) && $sectionKey !== '') {
            if (isset($fixed[$sectionKey])) {
                return [
                    'kind' => 'fixed',
                    'location' => (string) $fixed[$sectionKey]['location'],
                    'fields' => $fixed[$sectionKey]['fields'],
                    'key_locked' => true,
                    'deletable' => false,
                ];
            }

            foreach ($prefixes as $prefix => $meta) {
                if (str_starts_with($sectionKey, $prefix)) {
                    return [
                        'kind' => 'dynamic',
                        'location' => $meta['location'],
                        'fields' => $meta['fields'],
                        'key_locked' => false,
                        'deletable' => true,
                    ];
                }
            }
        }

        // Saat membuat bagian baru pada halaman ber-prefix dinamis, gabungkan field dari prefix yang tersedia
        if (($sectionKey === null || $sectionKey === '') && $prefixes !== []) {
            $unionFields = [];
            foreach ($prefixes as $meta) {
                foreach ($meta['fields'] as $field) {
                    if (! in_array($field, $unionFields, true)) {
                        $unionFields[] = $field;
                    }
                }
            }

            return [
                'kind' => 'dynamic',
                'location' => 'Bagian dinamis baru pada halaman '.$slug,
                'fields' => $unionFields,
                'key_locked' => false,
                'deletable' => true,
            ];
        }

        return [
            'kind' => 'custom',
            'location' => 'Kunci khusus (pastikan cocok dengan template halaman publik)',
            'fields' => self::ALL_FIELDS,
            'key_locked' => false,
            'deletable' => true,
        ];
    }

    /**
     * Format field names into concise Indonesian badges for admin table tracing.
     *
     * @param  list<string>  $fields
     * @return list<string>
     */
    public static function fieldBadges(array $fields): array
    {
        $labels = [];
        foreach ($fields as $field) {
            if (isset(self::FIELD_LABELS[$field])) {
                $labels[] = self::FIELD_LABELS[$field];
            }
        }

        return $labels;
    }

    public static function canDelete(string $slug, PageSection $section): bool
    {
        return ! self::isFixedSection($slug, $section->section_key);
    }

    public static function isAllowedKey(string $slug, string $sectionKey): bool
    {
        if (! array_key_exists($slug, self::pages())) {
            return true;
        }

        return self::isFixedSection($slug, $sectionKey)
            || self::matchesDynamicPrefix($slug, $sectionKey);
    }

    /**
     * Fixed section keys defined in schema for this page that do not exist yet in DB.
     *
     * @param  list<string>  $existingKeys
     * @return list<string>
     */
    public static function missingFixedKeys(string $slug, array $existingKeys): array
    {
        $fixed = array_keys(self::forPage($slug)['fixed_sections'] ?? []);

        return array_values(array_diff($fixed, $existingKeys));
    }
}
