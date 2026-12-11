<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class MediaUploader
{
    /**
     * Store an uploaded file on the public disk and delete the previous uploaded file if it lived on the public disk.
     */
    public static function replace(?UploadedFile $file, string $directory, ?string $previousPath = null): ?string
    {
        if ($file === null) {
            return $previousPath;
        }

        $storedPath = $file->store($directory, 'public');

        if ($storedPath === false) {
            throw new RuntimeException('Gagal menyimpan berkas yang diunggah ke penyimpanan.');
        }

        self::deleteIfManaged($previousPath);

        return $storedPath;
    }

    /**
     * Delete a file only if it is a managed upload inside the public storage disk (never touch template archive assets).
     */
    public static function deleteIfManaged(?string $path): void
    {
        if ($path === null || trim($path) === '') {
            return;
        }

        $trimmed = trim($path);

        if (
            preg_match('/^https?:\/\//i', $trimmed) === 1
            || str_contains($trimmed, '..')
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

        if ($relative !== '' && Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }
}
