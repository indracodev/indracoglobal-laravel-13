<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaUploader
{
    /**
     * Store an uploaded file on the target storage disk without deleting any previous file yet.
     */
    public static function store(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $storedPath = $file->store($directory, $disk);

        if ($storedPath === false) {
            throw new RuntimeException('Gagal menyimpan berkas yang diunggah ke penyimpanan.');
        }

        return $storedPath;
    }

    /**
     * Store an uploaded file on the target disk and delete the previous managed upload if present.
     */
    public static function replace(?UploadedFile $file, string $directory, ?string $previousPath = null, string $disk = 'public'): ?string
    {
        if ($file === null) {
            return $previousPath;
        }

        $storedPath = self::store($file, $directory, $disk);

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
            Storage::disk($disk)->delete($relative);
        }
    }
}
