<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class MediaLibrary
{
    /**
     * Allowed upload directories mapped to human-readable Indonesian labels.
     *
     * @var array<string, string>
     */
    public const array FOLDER_LABELS = [
        'media' => 'Pustaka Media',
        'products' => 'Produk',
        'variants/circles' => 'Ikon Varian',
        'variants/maps' => 'Peta / Latar Varian',
        'brands/logos' => 'Logo Merek',
        'brands/mega-menu' => 'Mega Menu Merek',
        'brands' => 'Merek',
        'banners' => 'Spanduk Produk',
        'foodservices' => 'Jasa Boga',
        'equipment' => 'Peralatan',
        'news' => 'Berita',
        'downloads/covers' => 'Sampul Unduhan',
        'stores' => 'Toko Daring',
        'career-portals' => 'Portal Karier',
        'factories' => 'Pabrik',
        'pages/sections' => 'Bagian Halaman',
        'branding' => 'Branding & SEO',
    ];

    public const string BUILTIN_FOLDER_KEY = 'assets';

    public const string BUILTIN_FOLDER_LABEL = 'Aset Bawaan';

    /**
     * @var list<string>
     */
    private const array IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * @var list<string>
     */
    private const array IGNORED_BUILTIN_PREFIXES = ['no-image', 'contoh-produk'];

    /**
     * List available gallery images across storage/app/public and (optionally) public/assets/images.
     *
     * @return array{items: list<array<string, mixed>>, folders: list<array{key: string, label: string, count: int}>, modules: list<array{label: string, count: int}>, total: int, active_folder: string}
     */
    public static function listItems(
        ?string $folder = null,
        ?string $search = null,
        string $sort = 'newest',
        bool $allowIco = false,
        string $disk = 'public',
        ?string $preferredFolder = null,
    ): array {
        $allowedExts = $allowIco
            ? array_merge(self::IMAGE_EXTENSIONS, ['ico'])
            : self::IMAGE_EXTENSIONS;

        $usage = self::usageMap();
        $rawItems = array_merge(
            self::scanStorageDisk($disk, $allowedExts),
            self::scanBuiltinAssets($allowedExts),
        );

        $allItems = [];
        $moduleCounts = [];
        foreach ($rawItems as $item) {
            $info = $usage[$item['path']] ?? ['count' => 0, 'modules' => []];
            $modules = $info['modules'];
            foreach ($modules as $modLabel) {
                $moduleCounts[$modLabel] = ($moduleCounts[$modLabel] ?? 0) + 1;
            }
            $allItems[] = array_merge($item, [
                'used_count' => (int) $info['count'],
                'used_in' => $modules,
            ]);
        }

        // Hitung jumlah berkas per folder untuk dropdown filter
        $folderCounts = [];
        foreach ($allItems as $item) {
            $key = $item['folder'];
            $folderCounts[$key] = ($folderCounts[$key] ?? 0) + 1;
        }

        $folders = [];
        foreach (self::FOLDER_LABELS as $key => $label) {
            if (($folderCounts[$key] ?? 0) > 0) {
                $folders[] = ['key' => $key, 'label' => $label, 'count' => $folderCounts[$key]];
            }
        }
        foreach ($folderCounts as $key => $count) {
            if ($key !== self::BUILTIN_FOLDER_KEY && ! isset(self::FOLDER_LABELS[$key])) {
                $folders[] = ['key' => $key, 'label' => $key, 'count' => $count];
            }
        }
        if (($folderCounts[self::BUILTIN_FOLDER_KEY] ?? 0) > 0) {
            $folders[] = [
                'key' => self::BUILTIN_FOLDER_KEY,
                'label' => self::BUILTIN_FOLDER_LABEL,
                'count' => $folderCounts[self::BUILTIN_FOLDER_KEY],
            ];
        }

        ksort($moduleCounts);
        $modulesList = [];
        foreach ($moduleCounts as $label => $count) {
            $modulesList[] = ['label' => $label, 'count' => $count];
        }

        $folderFilter = is_string($folder) ? trim($folder) : '';
        $preferred = is_string($preferredFolder) ? trim($preferredFolder) : '';
        if ($folderFilter === 'auto') {
            if ($preferred !== '' && ($folderCounts[$preferred] ?? 0) > 0) {
                $folderFilter = $preferred;
            } elseif (($folderCounts['media'] ?? 0) > 0) {
                $folderFilter = 'uploaded';
            } else {
                $folderFilter = 'all';
            }
        }
        $activeFolder = $folderFilter !== '' ? $folderFilter : 'all';
        $searchFilter = is_string($search) ? mb_strtolower(trim($search), 'UTF-8') : '';

        $filtered = array_values(array_filter(
            $allItems,
            static function (array $item) use ($folderFilter, $searchFilter): bool {
                if ($folderFilter !== '' && $folderFilter !== 'all') {
                    if ($folderFilter === 'uploaded') {
                        if ($item['is_builtin']) {
                            return false;
                        }
                    } elseif (str_starts_with($folderFilter, 'module:')) {
                        $mod = substr($folderFilter, strlen('module:'));
                        if (! in_array($mod, $item['used_in'], true)) {
                            return false;
                        }
                    } elseif ($item['folder'] !== $folderFilter) {
                        return false;
                    }
                }

                if ($searchFilter !== '') {
                    $haystack = mb_strtolower($item['name'].' '.$item['path'].' '.$item['folder_label'].' '.implode(' ', $item['used_in']), 'UTF-8');
                    if (! str_contains($haystack, $searchFilter)) {
                        return false;
                    }
                }

                return true;
            },
        ));

        usort($filtered, static function (array $a, array $b) use ($sort): int {
            return match ($sort) {
                'oldest' => $a['modified_at'] <=> $b['modified_at'],
                'name_asc' => strcasecmp($a['name'], $b['name']),
                'name_desc' => strcasecmp($b['name'], $a['name']),
                'size_asc' => $a['size_bytes'] <=> $b['size_bytes'],
                'size_desc' => $b['size_bytes'] <=> $a['size_bytes'],
                default => ($a['is_builtin'] <=> $b['is_builtin']) ?: ($b['modified_at'] <=> $a['modified_at']),
            };
        });

        return [
            'items' => $filtered,
            'folders' => $folders,
            'modules' => $modulesList,
            'total' => count($filtered),
            'active_folder' => $activeFolder,
        ];
    }

    /**
     * Build a single gallery item payload for a newly uploaded storage path.
     *
     * @return array<string, mixed>|null
     */
    public static function describeStoragePath(string $relativePath, string $disk = 'public'): ?array
    {
        $normalized = ltrim(trim($relativePath), '/');
        if ($normalized === '' || ! Storage::disk($disk)->exists($normalized)) {
            return null;
        }

        $size = (int) Storage::disk($disk)->size($normalized);
        $modified = (int) Storage::disk($disk)->lastModified($normalized);
        $folder = self::resolveFolderKey($normalized);

        return [
            'path' => $normalized,
            'name' => basename($normalized),
            'folder' => $folder,
            'folder_label' => self::FOLDER_LABELS[$folder] ?? $folder,
            'url' => SiteData::mediaUrl($normalized),
            'size_bytes' => $size,
            'size_label' => self::formatBytes($size),
            'modified_at' => $modified,
            'is_builtin' => false,
        ];
    }

    /**
     * Validate and normalize a user-selected gallery path.
     * Only permits existing image files inside storage/app/public or public/assets/images.
     */
    public static function resolveSelectablePath(?string $raw, bool $allowIco = false, string $disk = 'public'): ?string
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }

        $trimmed = trim($raw);
        if (
            preg_match('/^https?:\/\//i', $trimmed) === 1
            || str_contains($trimmed, '..')
            || str_contains($trimmed, '\\')
            || str_contains($trimmed, "\0")
        ) {
            return null;
        }

        $normalized = ltrim($trimmed, '/');
        if (str_starts_with($normalized, 'storage/')) {
            $normalized = substr($normalized, strlen('storage/'));
        }

        if (str_starts_with($normalized, MediaUploader::VCARD_MEDIA_DIRECTORY.'/')) {
            return null;
        }

        $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
        $allowedExts = $allowIco
            ? array_merge(self::IMAGE_EXTENSIONS, ['ico'])
            : self::IMAGE_EXTENSIONS;

        if (! in_array($ext, $allowedExts, true)) {
            return null;
        }

        if (str_starts_with($normalized, 'assets/images/')) {
            $publicCandidate = public_path($normalized);
            $realBase = realpath(public_path('assets/images'));
            $realTarget = realpath($publicCandidate);

            if (
                $realBase !== false
                && $realTarget !== false
                && str_starts_with($realTarget, $realBase.DIRECTORY_SEPARATOR)
                && is_file($realTarget)
            ) {
                return $normalized;
            }

            return null;
        }

        if (Storage::disk($disk)->exists($normalized)) {
            return $normalized;
        }

        return null;
    }

    /**
     * All public image uploads are consolidated into the single `media` directory.
     */
    public static function sanitizeUploadDirectory(?string $directory): string
    {
        return MediaUploader::DEFAULT_MEDIA_DIRECTORY;
    }

    /**
     * Check whether a managed storage path is still referenced by ANY database record across all CMS tables.
     */
    public static function isReferenced(string $relativePath): bool
    {
        $normalized = ltrim(trim($relativePath), '/');
        if ($normalized === '') {
            return false;
        }

        $candidates = [$normalized, 'storage/'.$normalized];

        /** @var array<string, list<string>> $directColumns */
        $directColumns = [
            'products' => ['image'],
            'product_variants' => ['circle_image', 'map_image'],
            'brands' => ['logo_light', 'logo_dark'],
            'product_banners' => ['image'],
            'foodservice_items' => ['image'],
            'equipment_items' => ['image'],
            'news_articles' => ['image'],
            'downloads' => ['cover_image'],
            'online_stores' => ['logo_light', 'logo_dark'],
            'career_portals' => ['logo_light', 'logo_dark'],
            'factories' => ['image'],
            'page_sections' => ['image_light', 'image_dark'],
            'vcards' => ['photo'],
        ];

        foreach ($directColumns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $exists = DB::table($table)
                ->where(static function ($query) use ($columns, $candidates): void {
                    foreach ($columns as $idx => $col) {
                        if ($idx === 0) {
                            $query->whereIn($col, $candidates);
                        } else {
                            $query->orWhereIn($col, $candidates);
                        }
                    }
                })
                ->exists();

            if ($exists) {
                return true;
            }
        }

        // Cek array JSON mega_menu_thumbnails pada tabel brands
        if (Schema::hasTable('brands')) {
            $brandThumbs = DB::table('brands')
                ->whereNotNull('mega_menu_thumbnails')
                ->pluck('mega_menu_thumbnails');

            foreach ($brandThumbs as $rawJson) {
                $decoded = is_string($rawJson) ? json_decode($rawJson, true) : $rawJson;
                if (! is_array($decoded)) {
                    continue;
                }
                foreach ($decoded as $entry) {
                    if (is_string($entry) && in_array(ltrim(trim($entry), '/'), $candidates, true)) {
                        return true;
                    }
                }
            }
        }

        // Cek pengaturan gambar & ikon (favicon) pada tabel site_settings
        if (Schema::hasTable('site_settings')) {
            $settingValues = DB::table('site_settings')
                ->whereIn('type', ['image', 'icon'])
                ->pluck('value');

            foreach ($settingValues as $rawJson) {
                $decoded = is_string($rawJson) ? json_decode($rawJson, true) : $rawJson;
                if (is_array($decoded)) {
                    foreach ($decoded as $val) {
                        if (is_string($val) && in_array(ltrim(trim($val), '/'), $candidates, true)) {
                            return true;
                        }
                    }
                } elseif (is_string($rawJson) && in_array(ltrim(trim($rawJson), '/'), $candidates, true)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Build a single-pass map of every referenced public image path to the module labels using it.
     *
     * @return array<string, array{count: int, modules: list<string>}>
     */
    public static function usageMap(): array
    {
        $map = [];

        $record = static function (?string $raw, string $moduleLabel) use (&$map): void {
            if (! is_string($raw) || trim($raw) === '') {
                return;
            }

            $normalized = ltrim(trim($raw), '/');
            if (str_starts_with($normalized, 'storage/')) {
                $normalized = substr($normalized, strlen('storage/'));
            }

            if ($normalized === '') {
                return;
            }

            if (! isset($map[$normalized])) {
                $map[$normalized] = ['count' => 0, 'modules' => []];
            }

            $map[$normalized]['count']++;
            if (! in_array($moduleLabel, $map[$normalized]['modules'], true)) {
                $map[$normalized]['modules'][] = $moduleLabel;
            }
        };

        /** @var array<string, array{label: string, columns: list<string>}> $directTables */
        $directTables = [
            'products' => ['label' => 'Produk', 'columns' => ['image']],
            'product_variants' => ['label' => 'Varian', 'columns' => ['circle_image', 'map_image']],
            'brands' => ['label' => 'Merek', 'columns' => ['logo_light', 'logo_dark']],
            'product_banners' => ['label' => 'Spanduk', 'columns' => ['image']],
            'foodservice_items' => ['label' => 'Jasa Boga', 'columns' => ['image']],
            'equipment_items' => ['label' => 'Peralatan', 'columns' => ['image']],
            'news_articles' => ['label' => 'Berita', 'columns' => ['image']],
            'downloads' => ['label' => 'Unduhan', 'columns' => ['cover_image']],
            'online_stores' => ['label' => 'Toko Daring', 'columns' => ['logo_light', 'logo_dark']],
            'career_portals' => ['label' => 'Portal Karir', 'columns' => ['logo_light', 'logo_dark']],
            'factories' => ['label' => 'Pabrik', 'columns' => ['image']],
            'page_sections' => ['label' => 'Halaman Statis', 'columns' => ['image_light', 'image_dark']],
            'vcards' => ['label' => 'vCard Karyawan', 'columns' => ['photo']],
        ];

        foreach ($directTables as $table => $spec) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach (DB::table($table)->get($spec['columns']) as $row) {
                foreach ($spec['columns'] as $col) {
                    $val = $row->{$col} ?? null;
                    if (is_string($val)) {
                        $record($val, $spec['label']);
                    }
                }
            }
        }

        if (Schema::hasTable('brands')) {
            foreach (DB::table('brands')->whereNotNull('mega_menu_thumbnails')->pluck('mega_menu_thumbnails') as $rawJson) {
                $decoded = is_string($rawJson) ? json_decode($rawJson, true) : $rawJson;
                if (! is_array($decoded)) {
                    continue;
                }
                foreach ($decoded as $entry) {
                    if (is_string($entry)) {
                        $record($entry, 'Mega Menu Merek');
                    }
                }
            }
        }

        if (Schema::hasTable('site_settings')) {
            foreach (DB::table('site_settings')->whereIn('type', ['image', 'icon'])->pluck('value') as $rawJson) {
                $decoded = is_string($rawJson) ? json_decode($rawJson, true) : $rawJson;
                if (is_array($decoded)) {
                    foreach ($decoded as $val) {
                        if (is_string($val)) {
                            $record($val, 'Pengaturan Situs');
                        }
                    }
                } elseif (is_string($rawJson)) {
                    $record($rawJson, 'Pengaturan Situs');
                }
            }
        }

        return $map;
    }

    /**
     * List gallery media enriched with cross-module usage counts and storage summary stats for the admin manager page.
     *
     * @return array{
     *   items: list<array<string, mixed>>,
     *   folders: list<array{key: string, label: string, count: int}>,
     *   modules: list<array{label: string, count: int}>,
     *   stats: array{uploaded_count: int, uploaded_bytes: int, uploaded_size_label: string, used_count: int, unused_count: int, unused_bytes: int, unused_size_label: string}
     * }
     */
    public static function listForManager(
        ?string $folder = 'uploaded',
        ?string $search = null,
        string $sort = 'newest',
        string $usageFilter = 'all',
        string $disk = 'public',
        ?string $moduleFilter = null,
    ): array {
        $base = self::listItems('all', null, $sort, allowIco: true, disk: $disk);

        $uploadedCount = 0;
        $uploadedBytes = 0;
        $usedCount = 0;
        $unusedCount = 0;
        $unusedBytes = 0;

        $enrichedAll = [];
        foreach ($base['items'] as $item) {
            $refCount = (int) ($item['used_count'] ?? 0);
            $isBuiltin = (bool) $item['is_builtin'];

            if (! $isBuiltin) {
                $uploadedCount++;
                $uploadedBytes += (int) $item['size_bytes'];
                if ($refCount > 0) {
                    $usedCount++;
                } else {
                    $unusedCount++;
                    $unusedBytes += (int) $item['size_bytes'];
                }
            }

            $enrichedAll[] = array_merge($item, [
                'can_delete' => ! $isBuiltin && $refCount === 0,
            ]);
        }

        $folderFilter = is_string($folder) && trim($folder) !== '' ? trim($folder) : 'uploaded';
        $moduleValue = is_string($moduleFilter) ? trim($moduleFilter) : '';
        $searchFilter = is_string($search) ? mb_strtolower(trim($search), 'UTF-8') : '';

        $filtered = array_values(array_filter(
            $enrichedAll,
            static function (array $item) use ($folderFilter, $moduleValue, $searchFilter, $usageFilter): bool {
                if ($folderFilter !== 'all') {
                    if ($folderFilter === 'uploaded') {
                        if ($item['is_builtin']) {
                            return false;
                        }
                    } elseif ($item['folder'] !== $folderFilter) {
                        return false;
                    }
                }

                if ($moduleValue !== '' && $moduleValue !== 'all') {
                    if (! in_array($moduleValue, $item['used_in'], true)) {
                        return false;
                    }
                }

                if ($usageFilter === 'used' && $item['used_count'] === 0) {
                    return false;
                }

                if ($usageFilter === 'unused' && ($item['is_builtin'] || $item['used_count'] > 0)) {
                    return false;
                }

                if ($searchFilter !== '') {
                    $haystack = mb_strtolower($item['name'].' '.$item['path'].' '.$item['folder_label'].' '.implode(' ', $item['used_in']), 'UTF-8');
                    if (! str_contains($haystack, $searchFilter)) {
                        return false;
                    }
                }

                return true;
            },
        ));

        return [
            'items' => $filtered,
            'folders' => $base['folders'],
            'modules' => $base['modules'],
            'stats' => [
                'uploaded_count' => $uploadedCount,
                'uploaded_bytes' => $uploadedBytes,
                'uploaded_size_label' => self::formatBytes($uploadedBytes),
                'used_count' => $usedCount,
                'unused_count' => $unusedCount,
                'unused_bytes' => $unusedBytes,
                'unused_size_label' => self::formatBytes($unusedBytes),
            ],
        ];
    }

    /**
     * Safely delete a single managed storage image only when it is not built-in and not referenced anywhere.
     *
     * @return array{deleted: bool, message: string}
     */
    public static function deleteIfUnused(string $rawPath, string $disk = 'public'): array
    {
        $valid = self::resolveSelectablePath($rawPath, allowIco: true, disk: $disk);
        if ($valid === null) {
            return ['deleted' => false, 'message' => 'Berkas media tidak ditemukan atau path tidak valid.'];
        }

        if (str_starts_with($valid, 'assets/')) {
            return ['deleted' => false, 'message' => 'Aset bawaan template tidak dapat dihapus dari Pustaka Media.'];
        }

        if (self::isReferenced($valid)) {
            return ['deleted' => false, 'message' => 'Gambar masih digunakan oleh konten aktif. Lepas atau ganti terlebih dahulu sebelum menghapus.'];
        }

        if (! Storage::disk($disk)->exists($valid)) {
            return ['deleted' => false, 'message' => 'Berkas sudah tidak tersedia di penyimpanan.'];
        }

        Storage::disk($disk)->delete($valid);

        return ['deleted' => true, 'message' => 'Berkas media berhasil dihapus dari penyimpanan.'];
    }

    /**
     * Move all legacy public subfolder image uploads into the single `media/` folder and update all DB references.
     *
     * @return array{moved: int, deduplicated: int, updated_rows: int, removed_dirs: int}
     */
    public static function consolidatePublicMediaToSingleFolder(string $disk = 'public'): array
    {
        $storage = Storage::disk($disk);
        $allowedExts = array_merge(self::IMAGE_EXTENSIONS, ['ico']);

        // Index existing files already in media/ by SHA-1 hash for deduplication
        $existingMediaHashes = [];
        foreach ($storage->files('media') as $existing) {
            $normalized = ltrim($existing, '/');
            $bytes = $storage->get($normalized);
            if (is_string($bytes) && $bytes !== '') {
                $existingMediaHashes[sha1($bytes)] = $normalized;
            }
        }

        $pathMap = [];
        $moved = 0;
        $deduplicated = 0;

        foreach ($storage->allFiles() as $file) {
            $normalized = ltrim($file, '/');
            $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
            if (! in_array($ext, $allowedExts, true)) {
                continue;
            }

            if (
                (str_starts_with($normalized, 'media/') && dirname($normalized) === 'media')
                || str_starts_with($normalized, MediaUploader::VCARD_MEDIA_DIRECTORY.'/')
            ) {
                continue;
            }

            $bytes = $storage->get($normalized);
            if (! is_string($bytes) || $bytes === '') {
                continue;
            }

            $hash = sha1($bytes);
            if (isset($existingMediaHashes[$hash])) {
                $targetPath = $existingMediaHashes[$hash];
                $storage->delete($normalized);
                $pathMap[$normalized] = $targetPath;
                $deduplicated++;

                continue;
            }

            $basename = basename($normalized);
            $targetPath = 'media/'.$basename;
            if ($storage->exists($targetPath)) {
                $nameOnly = pathinfo($basename, PATHINFO_FILENAME);
                $targetPath = 'media/'.$nameOnly.'-'.substr($hash, 0, 6).'.'.$ext;
            }

            if ($storage->move($normalized, $targetPath)) {
                $existingMediaHashes[$hash] = $targetPath;
                $pathMap[$normalized] = $targetPath;
                $moved++;
            }
        }

        $updatedRows = 0;
        if ($pathMap !== []) {
            DB::transaction(static function () use ($pathMap, &$updatedRows): void {
                $directTables = [
                    'products' => ['image'],
                    'product_variants' => ['circle_image', 'map_image'],
                    'brands' => ['logo_light', 'logo_dark'],
                    'product_banners' => ['image'],
                    'foodservice_items' => ['image'],
                    'equipment_items' => ['image'],
                    'news_articles' => ['image'],
                    'downloads' => ['cover_image'],
                    'online_stores' => ['logo_light', 'logo_dark'],
                    'career_portals' => ['logo_light', 'logo_dark'],
                    'factories' => ['image'],
                    'page_sections' => ['image_light', 'image_dark'],
                ];

                foreach ($directTables as $table => $columns) {
                    if (! Schema::hasTable($table)) {
                        continue;
                    }
                    foreach ($columns as $col) {
                        foreach ($pathMap as $old => $new) {
                            $updatedRows += DB::table($table)
                                ->whereIn($col, [$old, 'storage/'.$old])
                                ->update([$col => $new]);
                        }
                    }
                }

                if (Schema::hasTable('brands')) {
                    foreach (DB::table('brands')->whereNotNull('mega_menu_thumbnails')->get(['id', 'mega_menu_thumbnails']) as $row) {
                        $decoded = json_decode((string) $row->mega_menu_thumbnails, true);
                        if (! is_array($decoded)) {
                            continue;
                        }
                        $changed = false;
                        foreach ($decoded as $i => $entry) {
                            if (! is_string($entry)) {
                                continue;
                            }
                            $clean = ltrim(trim($entry), '/');
                            if (str_starts_with($clean, 'storage/')) {
                                $clean = substr($clean, strlen('storage/'));
                            }
                            if (isset($pathMap[$clean])) {
                                $decoded[$i] = $pathMap[$clean];
                                $changed = true;
                            }
                        }
                        if ($changed) {
                            DB::table('brands')->where('id', $row->id)->update([
                                'mega_menu_thumbnails' => json_encode($decoded, JSON_UNESCAPED_SLASHES),
                            ]);
                            $updatedRows++;
                        }
                    }
                }

                if (Schema::hasTable('site_settings')) {
                    foreach (DB::table('site_settings')->whereIn('type', ['image', 'icon'])->get(['id', 'value']) as $row) {
                        $decoded = json_decode((string) $row->value, true);
                        if (! is_array($decoded)) {
                            continue;
                        }
                        $changed = false;
                        foreach ($decoded as $k => $val) {
                            if (! is_string($val)) {
                                continue;
                            }
                            $clean = ltrim(trim($val), '/');
                            if (str_starts_with($clean, 'storage/')) {
                                $clean = substr($clean, strlen('storage/'));
                            }
                            if (isset($pathMap[$clean])) {
                                $decoded[$k] = $pathMap[$clean];
                                $changed = true;
                            }
                        }
                        if ($changed) {
                            DB::table('site_settings')->where('id', $row->id)->update([
                                'value' => json_encode($decoded, JSON_UNESCAPED_SLASHES),
                            ]);
                            $updatedRows++;
                        }
                    }
                }
            });
        }

        // Hapus subfolder lama yang kini kosong (kecuali folder 'media')
        $removedDirs = 0;
        $dirs = $storage->allDirectories();
        usort($dirs, static fn (string $a, string $b): int => substr_count($b, '/') <=> substr_count($a, '/'));
        foreach ($dirs as $dir) {
            $cleanDir = trim($dir, '/');
            if ($cleanDir === '' || $cleanDir === 'media' || $cleanDir === MediaUploader::VCARD_MEDIA_DIRECTORY) {
                continue;
            }
            if ($storage->allFiles($cleanDir) === [] && $storage->allDirectories($cleanDir) === []) {
                $storage->deleteDirectory($cleanDir);
                $removedDirs++;
            }
        }

        SiteData::clearCache();

        return [
            'moved' => $moved,
            'deduplicated' => $deduplicated,
            'updated_rows' => $updatedRows,
            'removed_dirs' => $removedDirs,
        ];
    }

    /**
     * @param  list<string>  $allowedExts
     * @return list<array<string, mixed>>
     */
    private static function scanStorageDisk(string $disk, array $allowedExts): array
    {
        $items = [];

        foreach (Storage::disk($disk)->allFiles() as $file) {
            $normalized = ltrim($file, '/');
            if (str_starts_with($normalized, MediaUploader::VCARD_MEDIA_DIRECTORY.'/')) {
                continue;
            }
            $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
            if (! in_array($ext, $allowedExts, true)) {
                continue;
            }

            $size = (int) Storage::disk($disk)->size($normalized);
            $modified = (int) Storage::disk($disk)->lastModified($normalized);
            $folder = self::resolveFolderKey($normalized);

            $items[] = [
                'path' => $normalized,
                'name' => basename($normalized),
                'folder' => $folder,
                'folder_label' => self::FOLDER_LABELS[$folder] ?? $folder,
                'url' => SiteData::mediaUrl($normalized),
                'size_bytes' => $size,
                'size_label' => self::formatBytes($size),
                'modified_at' => $modified,
                'is_builtin' => false,
            ];
        }

        return $items;
    }

    /**
     * @param  list<string>  $allowedExts
     * @return list<array<string, mixed>>
     */
    private static function scanBuiltinAssets(array $allowedExts): array
    {
        $baseDir = public_path('assets/images');
        if (! is_dir($baseDir)) {
            return [];
        }

        $items = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS),
        );

        /** @var SplFileInfo $fileInfo */
        foreach ($iterator as $fileInfo) {
            if (! $fileInfo->isFile()) {
                continue;
            }

            $ext = strtolower($fileInfo->getExtension());
            if (! in_array($ext, $allowedExts, true)) {
                continue;
            }

            $filename = $fileInfo->getFilename();
            $lowerName = strtolower($filename);
            $skip = false;
            foreach (self::IGNORED_BUILTIN_PREFIXES as $prefix) {
                if (str_starts_with($lowerName, $prefix)) {
                    $skip = true;
                    break;
                }
            }
            if ($skip) {
                continue;
            }

            $relativeFromBase = ltrim(
                str_replace('\\', '/', substr($fileInfo->getPathname(), strlen($baseDir))),
                '/',
            );
            $path = 'assets/images/'.$relativeFromBase;
            $size = (int) $fileInfo->getSize();
            $modified = (int) $fileInfo->getMTime();

            $items[] = [
                'path' => $path,
                'name' => $filename,
                'folder' => self::BUILTIN_FOLDER_KEY,
                'folder_label' => self::BUILTIN_FOLDER_LABEL,
                'url' => asset($path),
                'size_bytes' => $size,
                'size_label' => self::formatBytes($size),
                'modified_at' => $modified,
                'is_builtin' => true,
            ];
        }

        return $items;
    }

    private static function resolveFolderKey(string $relativePath): string
    {
        foreach (array_keys(self::FOLDER_LABELS) as $folderKey) {
            if (str_starts_with($relativePath, $folderKey.'/')) {
                return $folderKey;
            }
        }

        $dir = dirname($relativePath);

        return ($dir === '.' || $dir === '') ? 'media' : $dir;
    }

    private static function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1024 * 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return number_format($bytes / (1024 * 1024), 2).' MB';
    }
}
