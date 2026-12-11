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
        $validated['cover_image'] = MediaUploader::replace($request->file('cover_image'), 'downloads/covers');
        $validated['file_path'] = MediaUploader::replace($request->file('file'), 'downloads/files');

        Download::query()->create($validated);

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
        $validated['cover_image'] = MediaUploader::replace($request->file('cover_image'), 'downloads/covers', $download->cover_image);
        $validated['file_path'] = MediaUploader::replace($request->file('file'), 'downloads/files', $download->file_path);

        $download->update($validated);

        return redirect()
            ->route('admin.downloads.index')
            ->with('success', 'Brosur unduhan berhasil diperbarui.');
    }

    public function destroy(Download $download): RedirectResponse
    {
        MediaUploader::deleteIfManaged($download->cover_image);
        MediaUploader::deleteIfManaged($download->file_path);
        $download->delete();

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
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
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
