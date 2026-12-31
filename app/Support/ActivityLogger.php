<?php

namespace App\Support;

use App\Models\AdminActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

final class ActivityLogger
{
    /**
     * @var array<string, string>
     */
    private const array MODULE_LABELS = [
        'brands' => 'Merek Konsumen',
        'brand-collections' => 'Koleksi / Seri Merek',
        'product-variants' => 'Varian Produk',
        'products' => 'SKU / Produk',
        'product-banners' => 'Spanduk Produk',
        'foodservices' => 'Jasa Boga',
        'equipment-categories' => 'Kategori Peralatan',
        'equipment-items' => 'Mesin & Peralatan',
        'product-categories' => 'Kategori Konsumen',
        'product-types' => 'Jenis Produk',
        'packaging-types' => 'Jenis Kemasan',
        'grammages' => 'Gramatur',
        'catalog-spreadsheet' => 'Ekspor / Impor Excel',
        'pages' => 'Halaman Statis',
        'page-sections' => 'Bagian Halaman Statis',
        'news' => 'Berita & Acara',
        'downloads' => 'Unduhan / Brosur',
        'media' => 'Pustaka Media',
        'media-library' => 'Pustaka Media',
        'online-stores' => 'Toko Daring',
        'social-links' => 'Media Sosial',
        'links' => 'Daftar Tautan',
        'vcards' => 'vCard Karyawan',
        'sales-contacts' => 'Kontak Penjualan',
        'factories' => 'Lokasi Pabrik',
        'career-portals' => 'Portal Karir',
        'contact-messages' => 'Pesan Kontak',
        'subscribers' => 'Pelanggan Buletin',
        'settings' => 'Pengaturan Situs',
        'users' => 'Pengguna Admin',
        'profile' => 'Profil & Kata Sandi',
        'activity-logs' => 'Log Aktivitas',
    ];

    /**
     * Record an admin activity entry safely (never throws or interrupts primary user actions).
     */
    public static function record(
        Request $request,
        string $action,
        string $module,
        string $description,
        ?User $actor = null,
        ?string $fallbackEmail = null,
    ): void {
        try {
            $user = $actor ?? $request->user();
            $path = '/'.ltrim($request->path(), '/');

            AdminActivityLog::query()->create([
                'user_id' => $user?->id,
                'user_name' => Str::limit($user?->name ?? ($fallbackEmail ?: 'Tamu'), 120, ''),
                'user_email' => $user?->email ?? ($fallbackEmail !== null ? Str::limit($fallbackEmail, 255, '') : null),
                'user_role' => $user?->resolvedRole() ?? User::ROLE_NONE,
                'action' => Str::limit($action, 32, ''),
                'module' => Str::limit($module, 64, ''),
                'description' => Str::limit($description, 255, ''),
                'method' => strtoupper(Str::limit($request->getMethod(), 10, '')),
                'path' => Str::limit($path, 255, ''),
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 255, '') ?: null,
                'created_at' => now(),
            ]);
        } catch (Throwable) {
            // Jangan biarkan gangguan penulisan log mengganggu operasi utama admin
        }
    }

    /**
     * Resolve human-readable [action, module, description] from an authenticated admin route request.
     *
     * @return array{0: string, 1: string, 2: string}|null
     */
    public static function describeAdminRequest(Request $request): ?array
    {
        $route = $request->route();
        $routeName = is_string($route?->getName()) ? $route->getName() : '';

        if ($routeName === '' || $routeName === 'admin.session.ping') {
            return null;
        }

        // Inline sort order update
        if ($routeName === 'admin.catalog-sort.update') {
            $resource = (string) ($route?->parameter('resource') ?? '');
            $module = self::MODULE_LABELS[$resource] ?? 'Katalog';
            $count = count((array) $request->input('items', []));

            return ['sort', $module, "Memperbarui urutan tampilan ({$count} item) pada {$module}."];
        }

        // Inline 1-click status toggle
        if ($routeName === 'admin.catalog-status.update') {
            $resource = (string) ($route?->parameter('resource') ?? '');
            $id = (string) ($route?->parameter('id') ?? '');
            $module = self::MODULE_LABELS[$resource] ?? 'Katalog';
            $isActive = $request->boolean('is_active');
            $verb = $resource === 'news'
                ? ($isActive ? 'Menerbitkan' : 'Mengubah ke draf')
                : ($isActive ? 'Mengaktifkan' : 'Menonaktifkan');

            return ['status', $module, "{$verb} {$module} #{$id}."];
        }

        // vCard 1-click status toggle
        if ($routeName === 'admin.vcards.status') {
            $vcard = $route?->parameter('vcard');
            $label = is_object($vcard) && isset($vcard->full_name) ? (string) $vcard->full_name : '#'.(string) $vcard;
            $verb = $request->boolean('is_active') ? 'Mengaktifkan' : 'Menonaktifkan';

            return ['status', 'vCard Karyawan', "{$verb} vCard {$label}."];
        }

        // Media library actions
        if ($routeName === 'admin.media.bulk-upload' || $routeName === 'admin.media-library.upload') {
            $files = $request->file('files');
            $count = is_array($files) ? count($files) : 1;

            return ['upload', 'Pustaka Media', "Mengunggah {$count} gambar ke Pustaka Media."];
        }
        if ($routeName === 'admin.media.settings.update') {
            return ['update', 'Pustaka Media', 'Memperbarui pengaturan kompresi dan batas media.'];
        }
        if ($routeName === 'admin.media.purge-unused') {
            return ['purge', 'Pustaka Media', 'Membersihkan seluruh berkas media yang tidak terpakai.'];
        }
        if ($routeName === 'admin.media.destroy') {
            $rawPath = $request->input('path');
            $path = is_string($rawPath) && trim($rawPath) !== '' ? basename($rawPath) : 'berkas';

            return ['delete', 'Pustaka Media', "Menghapus berkas media ({$path})."];
        }

        // Catalog Excel import actions
        if ($routeName === 'admin.catalog-spreadsheet.preview') {
            return ['import', 'Ekspor / Impor Excel', 'Mengunggah berkas Excel katalog untuk pratinjau.'];
        }
        if ($routeName === 'admin.catalog-spreadsheet.commit') {
            return ['import', 'Ekspor / Impor Excel', 'Menerapkan perubahan katalog dari berkas Excel ke database.'];
        }
        if ($routeName === 'admin.catalog-spreadsheet.cancel') {
            return ['other', 'Ekspor / Impor Excel', 'Membatalkan pratinjau impor Excel katalog.'];
        }

        // Contact message read actions
        if ($routeName === 'admin.contact-messages.mark-all-read') {
            return ['status', 'Pesan Kontak', 'Menandai seluruh pesan kontak belum dibaca sebagai sudah dibaca.'];
        }
        if ($routeName === 'admin.contact-messages.mark-unread') {
            $msg = $route?->parameter('contactMessage');
            $id = is_object($msg) && isset($msg->id) ? (string) $msg->id : (string) $msg;

            return ['status', 'Pesan Kontak', "Menandai pesan kontak #{$id} sebagai belum dibaca."];
        }

        // Activity log prune
        if ($routeName === 'admin.activity-logs.prune') {
            return ['purge', 'Log Aktivitas', 'Membersihkan riwayat log aktivitas lebih dari 90 hari.'];
        }

        // Profile password vs info
        if ($routeName === 'admin.profile.password') {
            return ['update', 'Profil & Kata Sandi', 'Mengubah kata sandi akun sendiri.'];
        }
        if ($routeName === 'admin.profile.update') {
            return ['update', 'Profil & Kata Sandi', 'Memperbarui nama dan surel akun sendiri.'];
        }

        // Page sections nested resource (admin.pages.sections.{store|update|destroy})
        if (str_starts_with($routeName, 'admin.pages.sections.')) {
            $verb = Str::afterLast($routeName, '.');
            $page = $route?->parameter('page');
            $pageSlug = is_object($page) && isset($page->slug) ? (string) $page->slug : '';

            return match ($verb) {
                'store' => ['create', 'Bagian Halaman Statis', "Menambahkan bagian baru pada halaman {$pageSlug}."],
                'update' => ['update', 'Bagian Halaman Statis', "Memperbarui bagian pada halaman {$pageSlug}."],
                'destroy' => ['delete', 'Bagian Halaman Statis', "Menghapus bagian pada halaman {$pageSlug}."],
                default => ['other', 'Bagian Halaman Statis', "Melakukan aksi pada bagian halaman {$pageSlug}."],
            };
        }

        // Standard admin.{resource}.{store|update|destroy}
        $parts = explode('.', $routeName);
        $resourceKey = $parts[1] ?? '';
        $verb = $parts[2] ?? '';
        $module = self::MODULE_LABELS[$resourceKey] ?? Str::headline($resourceKey ?: 'Panel Admin');

        $targetHint = self::extractTargetHint($route?->parameters() ?? []);
        $suffix = $targetHint !== '' ? " ({$targetHint})" : '';

        return match ($verb) {
            'store' => ['create', $module, "Menambahkan data baru pada {$module}{$suffix}."],
            'update' => ['update', $module, "Memperbarui data pada {$module}{$suffix}."],
            'destroy' => ['delete', $module, "Menghapus data pada {$module}{$suffix}."],
            default => match (strtoupper($request->getMethod())) {
                'POST' => ['create', $module, "Menyimpan data pada {$module}{$suffix}."],
                'PUT', 'PATCH' => ['update', $module, "Memperbarui data pada {$module}{$suffix}."],
                'DELETE' => ['delete', $module, "Menghapus data pada {$module}{$suffix}."],
                default => ['other', $module, "Melakukan aksi pada {$module}{$suffix}."],
            },
        };
    }

    /**
     * Extract a safe, non-sensitive identifier from route parameters (never reads request secrets).
     *
     * @param  array<string, mixed>  $parameters
     */
    private static function extractTargetHint(array $parameters): string
    {
        foreach ($parameters as $param) {
            if (is_object($param)) {
                foreach (['full_name', 'name', 'title', 'email', 'slug', 'label'] as $attr) {
                    $val = $param->{$attr} ?? null;
                    if (is_string($val) && trim($val) !== '') {
                        return Str::limit(trim($val), 80);
                    }
                    if (is_array($val)) {
                        $idVal = $val['id'] ?? $val['en'] ?? null;
                        if (is_string($idVal) && trim($idVal) !== '') {
                            return Str::limit(trim($idVal), 80);
                        }
                    }
                }
                if (isset($param->id)) {
                    return '#'.$param->id;
                }
            } elseif (is_scalar($param) && (string) $param !== '') {
                return '#'.(string) $param;
            }
        }

        return '';
    }
}
