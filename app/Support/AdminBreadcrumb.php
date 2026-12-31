<?php

namespace App\Support;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;

class AdminBreadcrumb
{
    /**
     * Map admin route resource prefixes to their Indonesian label and index route name.
     *
     * @var array<string, array{label: string, index: string}>
     */
    private const array RESOURCE_MAP = [
        'admin.brands' => ['label' => 'Merek Konsumen', 'index' => 'admin.brands.index'],
        'admin.brand-collections' => ['label' => 'Koleksi / Seri Merek', 'index' => 'admin.brand-collections.index'],
        'admin.product-variants' => ['label' => 'Varian Produk', 'index' => 'admin.product-variants.index'],
        'admin.products' => ['label' => 'SKU / Produk', 'index' => 'admin.products.index'],
        'admin.catalog-spreadsheet' => ['label' => 'Ekspor / Impor Katalog', 'index' => 'admin.catalog-spreadsheet.index'],
        'admin.product-banners' => ['label' => 'Spanduk Produk', 'index' => 'admin.product-banners.index'],
        'admin.foodservices' => ['label' => 'Jasa Boga', 'index' => 'admin.foodservices.index'],
        'admin.equipment-categories' => ['label' => 'Kategori Peralatan', 'index' => 'admin.equipment-categories.index'],
        'admin.equipment-items' => ['label' => 'Mesin & Peralatan', 'index' => 'admin.equipment-items.index'],
        'admin.product-categories' => ['label' => 'Kategori Konsumen', 'index' => 'admin.product-categories.index'],
        'admin.product-types' => ['label' => 'Jenis Produk', 'index' => 'admin.product-types.index'],
        'admin.packaging-types' => ['label' => 'Jenis Kemasan', 'index' => 'admin.packaging-types.index'],
        'admin.grammages' => ['label' => 'Gramatur', 'index' => 'admin.grammages.index'],
        'admin.settings' => ['label' => 'Pengaturan Situs', 'index' => 'admin.settings.index'],
        'admin.social-links' => ['label' => 'Media Sosial', 'index' => 'admin.social-links.index'],
        'admin.links' => ['label' => 'Daftar Tautan', 'index' => 'admin.links.index'],
        'admin.online-stores' => ['label' => 'Toko Daring', 'index' => 'admin.online-stores.index'],
        'admin.career-portals' => ['label' => 'Portal Karir', 'index' => 'admin.career-portals.index'],
        'admin.factories' => ['label' => 'Lokasi Pabrik', 'index' => 'admin.factories.index'],
        'admin.sales-contacts' => ['label' => 'Kontak Penjualan', 'index' => 'admin.sales-contacts.index'],
        'admin.vcards' => ['label' => 'vCard Karyawan', 'index' => 'admin.vcards.index'],
        'admin.users' => ['label' => 'Pengguna Admin', 'index' => 'admin.users.index'],
        'admin.activity-logs' => ['label' => 'Log Aktivitas', 'index' => 'admin.activity-logs.index'],
        'admin.pages' => ['label' => 'Halaman Statis', 'index' => 'admin.pages.index'],
        'admin.news' => ['label' => 'Berita & Acara', 'index' => 'admin.news.index'],
        'admin.downloads' => ['label' => 'Unduhan / Brosur', 'index' => 'admin.downloads.index'],
        'admin.media' => ['label' => 'Pustaka Media', 'index' => 'admin.media.index'],
        'admin.contact-messages' => ['label' => 'Pesan Kontak', 'index' => 'admin.contact-messages.index'],
        'admin.subscribers' => ['label' => 'Pelanggan Buletin', 'index' => 'admin.subscribers.index'],
        'admin.reports' => ['label' => 'Laporan Situs', 'index' => 'admin.reports.index'],
    ];

    /**
     * Build ordered breadcrumb items for the current admin request.
     *
     * @return list<array{label: string, url: ?string}>
     */
    public static function items(?Request $request = null): array
    {
        $request ??= request();
        $route = $request->route();
        $routeName = $route?->getName();
        $isVcardAdmin = (bool) $request->user()?->isVcardAdmin();

        if (! is_string($routeName) || $routeName === 'admin.dashboard' || $routeName === 'admin.index') {
            return [
                ['label' => $isVcardAdmin ? 'vCard Karyawan' : 'Dasbor', 'url' => null],
            ];
        }

        if ($isVcardAdmin) {
            if ($routeName === 'admin.vcards.index') {
                return [
                    ['label' => 'vCard Karyawan', 'url' => null],
                ];
            }

            $trail = [
                ['label' => 'vCard Karyawan', 'url' => route('admin.vcards.index')],
            ];

            if (str_starts_with($routeName, 'admin.profile.')) {
                $trail[] = ['label' => 'Profil & Kata Sandi', 'url' => null];

                return $trail;
            }

            $parts = explode('.', $routeName);
            $action = $parts[2] ?? '';
            $trail[] = [
                'label' => match ($action) {
                    'create' => 'Tambah',
                    'edit' => 'Ubah',
                    default => ucfirst($action),
                },
                'url' => null,
            ];

            return $trail;
        }

        $trail = [
            ['label' => 'Dasbor', 'url' => route('admin.dashboard')],
        ];

        // Single-page route: admin.profile.edit
        if (str_starts_with($routeName, 'admin.profile.')) {
            $trail[] = ['label' => 'Profil & Kata Sandi', 'url' => null];

            return $trail;
        }

        // Nested route: admin.pages.sections.{create,edit}
        if (str_starts_with($routeName, 'admin.pages.sections.')) {
            $trail[] = ['label' => 'Halaman Statis', 'url' => route('admin.pages.index')];

            $page = $route?->parameter('page');
            if ($page instanceof Page) {
                $trail[] = ['label' => $page->slug, 'url' => route('admin.pages.edit', $page)];
            }

            if ($routeName === 'admin.pages.sections.create') {
                $trail[] = ['label' => 'Tambah Bagian', 'url' => null];
            } else {
                $section = $route?->parameter('section');
                $label = $section instanceof PageSection
                    ? 'Ubah Bagian ('.$section->section_key.')'
                    : 'Ubah Bagian';
                $trail[] = ['label' => $label, 'url' => null];
            }

            return $trail;
        }

        // Standard 3-segment route: admin.<resource>.<action>
        $parts = explode('.', $routeName);
        if (count($parts) >= 3) {
            $prefix = $parts[0].'.'.$parts[1];
            $action = $parts[2];

            if (isset(self::RESOURCE_MAP[$prefix])) {
                $meta = self::RESOURCE_MAP[$prefix];

                if ($action === 'index') {
                    $trail[] = ['label' => $meta['label'], 'url' => null];

                    return $trail;
                }

                $trail[] = ['label' => $meta['label'], 'url' => route($meta['index'])];

                if ($prefix === 'admin.pages' && $action === 'edit') {
                    $page = $route?->parameter('page');
                    $trail[] = [
                        'label' => $page instanceof Page ? 'Ubah: '.$page->slug : 'Ubah',
                        'url' => null,
                    ];

                    return $trail;
                }

                $actionLabel = match ($action) {
                    'create' => 'Tambah',
                    'edit' => 'Ubah',
                    'show' => 'Detail',
                    default => ucfirst($action),
                };

                $trail[] = ['label' => $actionLabel, 'url' => null];

                return $trail;
            }
        }

        return $trail;
    }
}
