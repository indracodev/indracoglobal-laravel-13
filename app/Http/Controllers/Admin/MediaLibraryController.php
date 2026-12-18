<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MediaLibrary;
use App\Support\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MediaLibraryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $folder = $request->string('folder')->toString();
        $search = $request->string('q')->toString();
        $sort = $request->string('sort', 'newest')->toString();
        $allowIco = $request->boolean('allow_ico');

        return response()->json(
            MediaLibrary::listItems($folder, $search, $sort, $allowIco),
        );
    }

    public function upload(Request $request): JsonResponse
    {
        $allowIco = $request->boolean('allow_ico');

        $validated = $request->validate([
            'file' => array_merge(
                ['required'],
                array_slice(MediaUploader::imageValidationRules(allowIco: $allowIco), 1),
            ),
            'directory' => ['nullable', 'string', 'max:60'],
            'profile' => ['nullable', Rule::in([
                MediaUploader::PROFILE_STANDARD,
                MediaUploader::PROFILE_WIDE,
                MediaUploader::PROFILE_PRESERVE_FORMAT,
                MediaUploader::PROFILE_ORIGINAL,
            ])],
        ]);

        $directory = MediaLibrary::sanitizeUploadDirectory($validated['directory'] ?? null);
        $profile = (string) ($validated['profile'] ?? MediaUploader::PROFILE_STANDARD);

        $storedPath = MediaUploader::store($request->file('file'), $directory, 'public', $profile);
        $item = MediaLibrary::describeStoragePath($storedPath);

        return response()->json([
            'message' => 'Gambar berhasil diunggah ke pustaka media.',
            'item' => $item,
        ], 201);
    }
}
