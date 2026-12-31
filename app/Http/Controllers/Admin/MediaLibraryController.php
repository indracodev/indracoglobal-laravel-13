<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\MediaLibrary;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MediaLibraryController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [12, 24, 48, 96];

    private const int DEFAULT_PER_PAGE = 24;

    public function manage(Request $request): View
    {
        $folder = $request->string('folder', 'uploaded')->toString();
        $module = $request->string('module', 'all')->toString();
        $search = trim($request->string('q')->toString());
        $sort = $request->string('sort', 'newest')->toString();
        $usage = $request->string('usage', 'all')->toString();
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

        $allowedSorts = ['newest', 'oldest', 'name_asc', 'name_desc', 'size_asc', 'size_desc'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }
        if (! in_array($usage, ['all', 'used', 'unused'], true)) {
            $usage = 'all';
        }

        $result = MediaLibrary::listForManager($folder, $search, $sort, $usage, 'public', $module);

        $allItems = $result['items'];
        $totalItems = count($allItems);
        $lastPage = max(1, (int) ceil($totalItems / $perPage));
        $page = min($lastPage, max(1, $request->integer('page', 1)));
        $slice = array_slice($allItems, ($page - 1) * $perPage, $perPage);

        $paginator = new LengthAwarePaginator(
            $slice,
            $totalItems,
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
            'modules' => $result['modules'],
            'stats' => $result['stats'],
            'selectedFolder' => $folder,
            'selectedModule' => $module,
            'selectedUsage' => $usage,
            'selectedSort' => $sort,
            'search' => $search,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'defaultPerPage' => self::DEFAULT_PER_PAGE,
            'mediaSettings' => [
                'media_max_dimension' => SiteData::mediaMaxDimension(),
                'media_wide_max_dimension' => SiteData::mediaWideMaxDimension(),
                'media_target_max_kb' => SiteData::mediaTargetMaxKb(),
                'media_upload_max_mb' => SiteData::mediaUploadMaxMb(),
                'php_limit_info' => SiteData::phpUploadMaxLabel(),
            ],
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

        $profile = (string) ($validated['profile'] ?? MediaUploader::PROFILE_STANDARD);

        $uploadedCount = 0;
        $duplicateCount = 0;
        foreach ($request->file('files', []) as $file) {
            if ($file !== null) {
                $stored = MediaUploader::storeDetailed($file, MediaUploader::DEFAULT_MEDIA_DIRECTORY, 'public', $profile);
                if ($stored['deduplicated']) {
                    $duplicateCount++;
                } else {
                    $uploadedCount++;
                }
            }
        }

        if ($uploadedCount > 0 && $duplicateCount > 0) {
            $message = "{$uploadedCount} gambar baru berhasil diunggah, {$duplicateCount} berkas identik dilewati karena sudah ada di Pustaka Media.";
        } elseif ($uploadedCount === 0 && $duplicateCount > 0) {
            $message = "{$duplicateCount} gambar yang diunggah sudah ada di Pustaka Media (tidak dibuat file ganda).";
        } else {
            $message = "{$uploadedCount} gambar berhasil diunggah ke Pustaka Media.";
        }

        return redirect()
            ->route('admin.media.index', ['folder' => 'uploaded'])
            ->with('success', $message);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'media_max_dimension' => ['required', 'integer', 'min:600', 'max:2400'],
            'media_wide_max_dimension' => ['required', 'integer', 'min:1200', 'max:2560'],
            'media_target_max_kb' => ['required', 'integer', Rule::in([300, 500, 750, 1000])],
            'media_upload_max_mb' => ['required', 'integer', Rule::in([2, 4, 6, 8])],
        ]);

        DB::transaction(static function () use ($validated): void {
            $sort = 1;
            foreach ($validated as $key => $value) {
                $type = in_array($key, ['media_target_max_kb', 'media_upload_max_mb'], true) ? 'select' : 'number';
                SiteSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'group' => 'media',
                        'type' => $type,
                        'is_translatable' => false,
                        'sort_order' => $sort++,
                        'value' => ['value' => (string) $value],
                    ],
                );
            }
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.media.index')
            ->with('success', 'Pengaturan kompresi dan batas media berhasil diperbarui.');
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

    public function purgeUnused(): RedirectResponse
    {
        $result = MediaLibrary::listForManager('uploaded', '', 'newest', 'unused', 'public', 'all');
        $deletedCount = 0;
        $skippedCount = 0;

        foreach ($result['items'] as $item) {
            if (empty($item['can_delete'])) {
                $skippedCount++;

                continue;
            }
            $outcome = MediaLibrary::deleteIfUnused((string) $item['path']);
            if ($outcome['deleted']) {
                $deletedCount++;
            } else {
                $skippedCount++;
            }
        }

        if ($deletedCount === 0) {
            return redirect()
                ->route('admin.media.index')
                ->with('success', 'Tidak ada berkas media tidak terpakai yang perlu dihapus.');
        }

        $message = "{$deletedCount} berkas media tidak terpakai berhasil dibersihkan.";
        if ($skippedCount > 0) {
            $message .= " ({$skippedCount} berkas dilewati karena terpakai atau terlindungi.)";
        }

        return redirect()
            ->route('admin.media.index')
            ->with('success', $message);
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

        $profile = (string) ($validated['profile'] ?? MediaUploader::PROFILE_STANDARD);

        $stored = MediaUploader::storeDetailed($request->file('file'), MediaUploader::DEFAULT_MEDIA_DIRECTORY, 'public', $profile);
        $item = MediaLibrary::describeStoragePath($stored['path']);

        return response()->json([
            'message' => $stored['deduplicated']
                ? 'Gambar identik sudah ada di pustaka media dan langsung dipilih.'
                : 'Gambar berhasil diunggah ke pustaka media.',
            'deduplicated' => $stored['deduplicated'],
            'item' => $item,
        ], $stored['deduplicated'] ? 200 : 201);
    }
}
