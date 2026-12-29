<?php

namespace App\Support;

use Closure;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MediaUploader
{
    public const string DEFAULT_MEDIA_DIRECTORY = 'media';

    public const string VCARD_MEDIA_DIRECTORY = 'vcards';

    public const string PROFILE_STANDARD = 'standard';

    public const string PROFILE_WIDE = 'wide';

    public const string PROFILE_PRESERVE_FORMAT = 'preserve_format';

    public const string PROFILE_ORIGINAL = 'original';

    private const int MAX_DECODE_PIXELS = 40_000_000;

    /**
     * Build consistent Laravel validation rules for uploaded images respecting configured max upload size.
     *
     * @return list<string>
     */
    public static function imageValidationRules(bool $allowIco = false, ?int $maxKb = null): array
    {
        $limitKb = $maxKb ?? SiteData::mediaUploadMaxKb();

        if ($allowIco) {
            return ['nullable', 'file', 'mimes:ico,jpg,jpeg,png,webp', 'max:'.$limitKb];
        }

        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.$limitKb];
    }

    /**
     * Store an uploaded file on the target storage disk (auto-optimizing raster images by default).
     * All public image uploads are consolidated into the single `media/` folder with automatic deduplication.
     */
    public static function store(
        UploadedFile $file,
        string $directory = self::DEFAULT_MEDIA_DIRECTORY,
        string $disk = 'public',
        string $profile = self::PROFILE_STANDARD,
    ): string {
        return self::storeDetailed($file, $directory, $disk, $profile)['path'];
    }

    /**
     * Store an uploaded file and report whether an identical file was already present (deduplicated).
     *
     * @return array{path: string, deduplicated: bool}
     */
    public static function storeDetailed(
        UploadedFile $file,
        string $directory = self::DEFAULT_MEDIA_DIRECTORY,
        string $disk = 'public',
        string $profile = self::PROFILE_STANDARD,
    ): array {
        $cleanDir = trim($directory, '/');
        $targetDirectory = $disk === 'public'
            ? ($cleanDir === self::VCARD_MEDIA_DIRECTORY ? self::VCARD_MEDIA_DIRECTORY : self::DEFAULT_MEDIA_DIRECTORY)
            : $cleanDir;

        if ($profile !== self::PROFILE_ORIGINAL) {
            $optimized = self::storeOptimizedImage($file, $targetDirectory, $disk, $profile);
            if ($optimized !== null) {
                return $optimized;
            }
        }

        if ($disk === 'public') {
            $realPath = $file->getRealPath();
            if ($realPath !== false && is_file($realPath)) {
                $rawBytes = @file_get_contents($realPath);
                if (is_string($rawBytes) && $rawBytes !== '') {
                    $duplicate = self::findDuplicateOnDisk($rawBytes, $disk, $targetDirectory);
                    if ($duplicate !== null) {
                        return ['path' => $duplicate, 'deduplicated' => true];
                    }
                }
            }
        }

        $storedPath = $file->storeAs(
            $targetDirectory,
            self::buildReadableFilename($file, strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin')),
            $disk,
        );

        if ($storedPath === false) {
            throw new RuntimeException('Gagal menyimpan berkas yang diunggah ke penyimpanan.');
        }

        return ['path' => $storedPath, 'deduplicated' => false];
    }

    /**
     * Execute a persistence callback with atomic managed-media uploads.
     *
     * Stores new uploads first, rolls them back if $persist throws, and deletes
     * replaced/removed previous files only after $persist succeeds.
     *
     * @param  array<string, array{file: ?UploadedFile, directory: string, previous?: ?string, disk?: string, remove?: bool, selected?: ?string, allow_ico?: bool, profile?: string}>  $uploads
     * @param  Closure(array<string, ?string>): mixed  $persist
     */
    public static function commit(array $uploads, Closure $persist): mixed
    {
        $resolvedPaths = [];
        $newlyStored = [];
        $toDeleteAfter = [];

        try {
            foreach ($uploads as $key => $spec) {
                $disk = $spec['disk'] ?? 'public';
                $previous = $spec['previous'] ?? null;
                $file = $spec['file'] ?? null;
                $remove = (bool) ($spec['remove'] ?? false);
                $selectedRaw = $spec['selected'] ?? null;
                $allowIco = (bool) ($spec['allow_ico'] ?? false);
                $profile = (string) ($spec['profile'] ?? self::PROFILE_STANDARD);

                if ($file instanceof UploadedFile) {
                    $storedResult = self::storeDetailed($file, $spec['directory'], $disk, $profile);
                    $stored = $storedResult['path'];
                    if (! $storedResult['deduplicated']) {
                        $newlyStored[] = ['path' => $stored, 'disk' => $disk];
                    }
                    $resolvedPaths[$key] = $stored;

                    if (is_string($previous) && $previous !== '' && $previous !== $stored) {
                        $toDeleteAfter[] = ['path' => $previous, 'disk' => $disk];
                    }

                    continue;
                }

                if ($remove) {
                    $resolvedPaths[$key] = null;

                    if (is_string($previous) && $previous !== '') {
                        $toDeleteAfter[] = ['path' => $previous, 'disk' => $disk];
                    }

                    continue;
                }

                if (is_string($selectedRaw) && trim($selectedRaw) !== '') {
                    $validSelected = MediaLibrary::resolveSelectablePath($selectedRaw, $allowIco, $disk);
                    if ($validSelected !== null) {
                        $resolvedPaths[$key] = $validSelected;

                        if (is_string($previous) && $previous !== '' && $previous !== $validSelected) {
                            $toDeleteAfter[] = ['path' => $previous, 'disk' => $disk];
                        }

                        continue;
                    }
                }

                $resolvedPaths[$key] = $previous;
            }

            $result = $persist($resolvedPaths);
        } catch (Throwable $exception) {
            foreach ($newlyStored as $item) {
                self::deleteIfManaged($item['path'], $item['disk']);
            }

            throw $exception;
        }

        foreach ($toDeleteAfter as $item) {
            self::deleteIfManaged($item['path'], $item['disk']);
        }

        return $result;
    }

    /**
     * Store an uploaded file on the target disk and delete the previous managed upload if present.
     */
    public static function replace(
        ?UploadedFile $file,
        string $directory,
        ?string $previousPath = null,
        string $disk = 'public',
        string $profile = self::PROFILE_STANDARD,
    ): ?string {
        if ($file === null) {
            return $previousPath;
        }

        $storedPath = self::store($file, $directory, $disk, $profile);

        self::deleteIfManaged($previousPath, $disk);

        return $storedPath;
    }

    /**
     * Delete a file only if it is a managed upload inside the target storage disk (never touch static template/assets).
     */
    public static function deleteIfManaged(?string $path, string $disk = 'public'): void
    {
        if ($path === null || trim($path) === '') {
            return;
        }

        $trimmed = trim($path);

        if (
            preg_match('/^https?:\/\//i', $trimmed) === 1
            || str_contains($trimmed, '..')
            || str_contains($trimmed, '\\')
            || str_contains($trimmed, "\0")
        ) {
            return;
        }

        $normalized = ltrim($trimmed, '/');

        if (str_starts_with($normalized, 'template/') || str_starts_with($normalized, 'assets/')) {
            return;
        }

        $relative = str_starts_with($normalized, 'storage/')
            ? substr($normalized, strlen('storage/'))
            : $normalized;

        if ($relative !== '' && Storage::disk($disk)->exists($relative)) {
            if ($disk === 'public' && MediaLibrary::isReferenced($relative)) {
                return;
            }

            Storage::disk($disk)->delete($relative);
        }
    }

    /**
     * Resize proportionally, auto-orient EXIF, and compress JPEG/PNG/WebP uploads via PHP GD.
     * Returns null when the file is not a supported raster image (e.g. PDF or ICO) so caller falls back to raw store.
     *
     * @return array{path: string, deduplicated: bool}|null
     */
    private static function storeOptimizedImage(
        UploadedFile $file,
        string $directory,
        string $disk,
        string $profile,
    ): ?array {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            return null;
        }

        $realPath = $file->getRealPath();
        if ($realPath === false || ! is_file($realPath)) {
            return null;
        }

        $info = @getimagesize($realPath);
        if (! is_array($info)) {
            return null;
        }

        $width = (int) ($info[0] ?? 0);
        $height = (int) ($info[1] ?? 0);
        $imageType = (int) ($info[2] ?? 0);

        if ($width <= 0 || $height <= 0 || ($width * $height) > self::MAX_DECODE_PIXELS) {
            return null;
        }

        if (! in_array($imageType, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }

        $source = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($realPath),
            IMAGETYPE_PNG => @imagecreatefrompng($realPath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($realPath),
        };

        if (! $source instanceof GdImage) {
            return null;
        }

        if ($imageType === IMAGETYPE_JPEG) {
            $source = self::autoOrientJpeg($source, $realPath);
        }

        $source = self::ensureTrueColorWithAlpha($source);

        $maxDimension = $profile === self::PROFILE_WIDE
            ? SiteData::mediaWideMaxDimension()
            : SiteData::mediaMaxDimension();

        $canvas = self::resizeProportionally($source, $maxDimension);
        $targetBytes = SiteData::mediaTargetMaxKb() * 1024;

        if ($profile === self::PROFILE_PRESERVE_FORMAT) {
            [$binary, $extension] = self::encodePreservingFormat($canvas, $imageType, $targetBytes);
        } else {
            [$binary, $extension] = self::encodeAdaptiveWebp($canvas, $targetBytes);
        }

        if ($binary === null || $binary === '') {
            return null;
        }

        if ($disk === 'public') {
            $duplicate = self::findDuplicateOnDisk($binary, $disk, $directory);
            if ($duplicate !== null) {
                return ['path' => $duplicate, 'deduplicated' => true];
            }
        }

        $cleanDir = trim($directory, '/');
        $relativePath = ($cleanDir !== '' ? $cleanDir.'/' : '').self::buildReadableFilename($file, $extension);

        if (! Storage::disk($disk)->put($relativePath, $binary)) {
            throw new RuntimeException('Gagal menyimpan gambar teroptimasi ke penyimpanan.');
        }

        return ['path' => $relativePath, 'deduplicated' => false];
    }

    /**
     * Look up an existing file on the target disk with identical byte size and SHA-1 digest.
     */
    private static function findDuplicateOnDisk(string $binary, string $disk, ?string $scopeDirectory = null): ?string
    {
        $targetSize = strlen($binary);
        if ($targetSize === 0) {
            return null;
        }

        $targetHash = sha1($binary);
        $storage = Storage::disk($disk);
        $cleanScope = is_string($scopeDirectory) ? trim($scopeDirectory, '/') : '';
        $files = $cleanScope === self::VCARD_MEDIA_DIRECTORY
            ? $storage->allFiles(self::VCARD_MEDIA_DIRECTORY)
            : $storage->allFiles();

        foreach ($files as $candidate) {
            $normalized = ltrim($candidate, '/');
            if ($cleanScope !== self::VCARD_MEDIA_DIRECTORY && str_starts_with($normalized, self::VCARD_MEDIA_DIRECTORY.'/')) {
                continue;
            }
            $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'ico'], true)) {
                continue;
            }

            if ((int) $storage->size($normalized) !== $targetSize) {
                continue;
            }

            $existingBytes = $storage->get($normalized);
            if (is_string($existingBytes) && sha1($existingBytes) === $targetHash) {
                return $normalized;
            }
        }

        return null;
    }

    /**
     * Build a safe, searchable filename keeping the slugified original basename plus a short random suffix.
     */
    private static function buildReadableFilename(UploadedFile $file, string $extension): string
    {
        $rawBase = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $slugBase = Str::slug($rawBase);
        $safeBase = Str::substr($slugBase !== '' ? $slugBase : 'media', 0, 60);
        $safeExt = preg_replace('/[^a-z0-9]/', '', strtolower($extension)) ?: 'webp';

        return rtrim($safeBase, '-').'-'.Str::lower(Str::random(6)).'.'.$safeExt;
    }

    private static function autoOrientJpeg(GdImage $image, string $realPath): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($realPath);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;

        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = @imagerotate($image, $angle, 0);

        return $rotated instanceof GdImage ? $rotated : $image;
    }

    private static function ensureTrueColorWithAlpha(GdImage $image): GdImage
    {
        if (! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $image;
    }

    private static function resizeProportionally(GdImage $source, int $maxDimension): GdImage
    {
        $srcW = imagesx($source);
        $srcH = imagesy($source);

        if ($srcW <= $maxDimension && $srcH <= $maxDimension) {
            return $source;
        }

        $scale = min($maxDimension / $srcW, $maxDimension / $srcH);
        $dstW = max(1, (int) round($srcW * $scale));
        $dstH = max(1, (int) round($srcH * $scale));

        $canvas = imagecreatetruecolor($dstW, $dstH);
        if (! $canvas instanceof GdImage) {
            return $source;
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        if ($transparent !== false) {
            imagefilledrectangle($canvas, 0, 0, $dstW, $dstH, $transparent);
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        return $canvas;
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private static function encodeAdaptiveWebp(GdImage $canvas, int $targetBytes): array
    {
        $binary = self::encodeWebpQualityStep($canvas, $targetBytes, [85, 78, 70, 62, 54, 45]);

        if ($binary !== null && strlen($binary) <= $targetBytes) {
            return [$binary, 'webp'];
        }

        // Jika masih di atas target dan dimensi cukup besar, lakukan satu tahap pengecilan lembut
        $longestSide = max(imagesx($canvas), imagesy($canvas));
        if ($longestSide > 600) {
            $smallerMax = max(600, (int) round($longestSide * 0.8));
            $smaller = self::resizeProportionally($canvas, $smallerMax);
            $smallerBinary = self::encodeWebpQualityStep($smaller, $targetBytes, [70, 60, 50]);

            if ($smallerBinary !== null && ($binary === null || strlen($smallerBinary) < strlen($binary))) {
                $binary = $smallerBinary;
            }
        }

        return [$binary, 'webp'];
    }

    /**
     * @param  list<int>  $qualities
     */
    private static function encodeWebpQualityStep(GdImage $canvas, int $targetBytes, array $qualities): ?string
    {
        $last = null;

        foreach ($qualities as $quality) {
            ob_start();
            $ok = @imagewebp($canvas, null, $quality);
            $data = ob_get_clean();

            if ($ok && is_string($data) && $data !== '') {
                $last = $data;
                if (strlen($data) <= $targetBytes) {
                    return $data;
                }
            }
        }

        return $last;
    }

    /**
     * @return array{0: ?string, 1: string}
     */
    private static function encodePreservingFormat(GdImage $canvas, int $imageType, int $targetBytes): array
    {
        if ($imageType === IMAGETYPE_WEBP) {
            return self::encodeAdaptiveWebp($canvas, $targetBytes);
        }

        if ($imageType === IMAGETYPE_PNG) {
            ob_start();
            $ok = @imagepng($canvas, null, 9);
            $data = ob_get_clean();

            return [$ok && is_string($data) && $data !== '' ? $data : null, 'png'];
        }

        // IMAGETYPE_JPEG
        $last = null;
        foreach ([85, 78, 70, 62, 54, 45] as $quality) {
            ob_start();
            $ok = @imagejpeg($canvas, null, $quality);
            $data = ob_get_clean();

            if ($ok && is_string($data) && $data !== '') {
                $last = $data;
                if (strlen($data) <= $targetBytes) {
                    return [$data, 'jpg'];
                }
            }
        }

        return [$last, 'jpg'];
    }
}
