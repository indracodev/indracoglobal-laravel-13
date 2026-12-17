<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class DownloadController extends Controller
{
    public function index(): View
    {
        return view('admin.downloads.index', [
            'downloads' => Download::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.downloads.form', [
            'download' => new Download(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $newCoverPath = null;
        $newFilePath = null;

        try {
            if ($request->hasFile('cover_image')) {
                $newCoverPath = MediaUploader::store($request->file('cover_image'), 'downloads/covers', 'public');
                $validated['cover_image'] = $newCoverPath;
            }

            if ($request->hasFile('file')) {
                $newFilePath = MediaUploader::store($request->file('file'), 'downloads/files', 'local', MediaUploader::PROFILE_ORIGINAL);
                $validated['file_path'] = $newFilePath;
            }

            Download::query()->create($validated);
        } catch (Throwable $exception) {
            MediaUploader::deleteIfManaged($newCoverPath, 'public');
            MediaUploader::deleteIfManaged($newFilePath, 'local');

            throw $exception;
        }

        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Brosur unduhan berhasil ditambahkan.');
    }

    public function edit(Download $download): View
    {
        return view('admin.downloads.form', [
            'download' => $download,
        ]);
    }

    public function update(Request $request, Download $download): RedirectResponse
    {
        $validated = $this->validateData($request, $download);
        $previousCover = $download->cover_image;
        $previousFile = $download->file_path;
        $newCoverPath = null;
        $newFilePath = null;

        try {
            if ($request->hasFile('cover_image')) {
                $newCoverPath = MediaUploader::store($request->file('cover_image'), 'downloads/covers', 'public');
                $validated['cover_image'] = $newCoverPath;
            }

            if ($request->hasFile('file')) {
                $newFilePath = MediaUploader::store($request->file('file'), 'downloads/files', 'local', MediaUploader::PROFILE_ORIGINAL);
                $validated['file_path'] = $newFilePath;
            }

            $download->update($validated);
        } catch (Throwable $exception) {
            MediaUploader::deleteIfManaged($newCoverPath, 'public');
            MediaUploader::deleteIfManaged($newFilePath, 'local');

            throw $exception;
        }

        if ($newCoverPath !== null) {
            MediaUploader::deleteIfManaged($previousCover, 'public');
        }

        if ($newFilePath !== null) {
            MediaUploader::deleteIfManaged($previousFile, 'local');
            MediaUploader::deleteIfManaged($previousFile, 'public');
        }

        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Brosur unduhan berhasil diperbarui.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        $coverPath = $download->cover_image;
        $filePath = $download->file_path;

        $download->delete();

        MediaUploader::deleteIfManaged($coverPath, 'public');
        MediaUploader::deleteIfManaged($filePath, 'local');
        MediaUploader::deleteIfManaged($filePath, 'public');

        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Brosur unduhan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Download $download = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($request->string('title')->toString()), 0, 120), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('downloads', 'slug')->ignore($download?->id)],
            'subtitle_id' => ['nullable', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'cover_image' => MediaUploader::imageValidationRules(),
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'subtitle' => [
                'id' => $validated['subtitle_id'] ?? '',
                'en' => $validated['subtitle_en'] ?? '',
            ],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
