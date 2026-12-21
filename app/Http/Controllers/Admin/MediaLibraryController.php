<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\MediaLibrary;
use App\Support\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MediaLibraryController extends Controller
{
    public function manage(Request $request): View
    {
        $folder = $request->string('folder', 'uploaded')->toString();
        $search = trim($request->string('q')->toString());
        $sort = $request->string('sort', 'newest')->toString();
        $usage = $request->string('usage', 'all')->toString();

        $allowedSorts = ['newest', 'oldest', 'name_asc', 'name_desc', 'size_asc', 'size_desc'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }
        if (! in_array($usage, ['all', 'used', 'unused'], true)) {
            $usage = 'all';
        }

        $result = MediaLibrary::listForManager($folder, $search, $sort, $usage);

        $perPage = 24;
        $page = max(1, $request->integer('page', 1));
        $allItems = $result['items'];
        $slice = array_slice($allItems, ($page - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator(
            $slice,
            count($allItems),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        return view('admin.media.index', [
            'mediaItems' => $paginator,
            'folders' => $result['folders'],
            'uploadDirectories' => MediaLibrary::FOLDER_LABELS,
            'stats' => $result['stats'],
            'selectedFolder' => $folder,
            'selectedUsage' => $usage,
            'selectedSort' => $sort,
            'search' => $search,
        ]);
    }

    public function bulkUpload(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:20'],
            'files.*' => array_merge(
                ['required'],
                array_slice(MediaUploader::imageValidationRules(allowIco: true), 1),
            ),
            'directory' => ['nullable', 'string', 'max:60'],
            'profile' => ['nullable', Rule::in([
                MediaUploader::PROFILE_STANDARD,
                MediaUploader::PROFILE_WIDE,
                MediaUploader::PROFILE_PRESERVE_FORMAT,
                MediaUploader::PROFILE_ORIGINAL,
            ])],
        ], [
            'files.required' => 'Pilih minimal satu berkas gambar untuk diunggah.',
            'files.max' => 'Maksimal 20 gambar dalam sekali unggah.',
        ]);

        $directory = MediaLibrary::sanitizeUploadDirectory($validated['directory'] ?? null);
        $profile = (string) ($validated['profile'] ?? MediaUploader::PROFILE_STANDARD);

        $uploadedCount = 0;
        foreach ($request->file('files', []) as $file) {
            if ($file !== null) {
                MediaUploader::store($file, $directory, 'public', $profile);
                $uploadedCount++;
            }
        }

        return redirect()
            ->route('admin.media.index', ['folder' => $directory])
            ->with('success', $uploadedCount.' gambar berhasil diunggah ke Pustaka Media.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'path' => ['required', 'string', 'max:255'],
        ]);

        $outcome = MediaLibrary::deleteIfUnused($validated['path']);

        return redirect()
            ->back()
            ->with($outcome['deleted'] ? 'success' : 'error', $outcome['message']);
    }

    public function index(Request $request): JsonResponse
    {
        $folder = $request->string('folder')->toString();
        $preferredFolder = $request->string('preferred_folder')->toString();
        $search = $request->string('q')->toString();
        $sort = $request->string('sort', 'newest')->toString();
        $allowIco = $request->boolean('allow_ico');

        return response()->json(
            MediaLibrary::listItems($folder, $search, $sort, $allowIco, 'public', $preferredFolder !== '' ? $preferredFolder : null),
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
