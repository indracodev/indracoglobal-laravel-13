<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Support\MediaUploader;
use App\Support\RichText;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageSectionController extends Controller
{
    public function create(Page $page): View
    {
        return view('admin.pages.sections.form', [
            'page' => $page,
            'section' => new PageSection([
                'page_id' => $page->id,
                'sort_order' => (int) $page->sections()->max('sort_order') + 1,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request, Page $page): RedirectResponse
    {
        $validated = $this->validateData($request, $page);

        MediaUploader::commit([
            'image_light' => ['file' => $request->file('image_light'), 'directory' => 'pages/sections'],
            'image_dark' => ['file' => $request->file('image_dark'), 'directory' => 'pages/sections'],
        ], static function (array $paths) use ($page, $validated): void {
            $page->sections()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Bagian halaman berhasil ditambahkan.');
    }

    public function edit(Page $page, PageSection $section): View
    {
        return view('admin.pages.sections.form', [
            'page' => $page,
            'section' => $section,
        ]);
    }

    public function update(Request $request, Page $page, PageSection $section): RedirectResponse
    {
        $validated = $this->validateData($request, $page, $section);

        MediaUploader::commit([
            'image_light' => [
                'file' => $request->file('image_light'),
                'directory' => 'pages/sections',
                'previous' => $section->image_light,
                'remove' => $request->boolean('remove_image_light'),
            ],
            'image_dark' => [
                'file' => $request->file('image_dark'),
                'directory' => 'pages/sections',
                'previous' => $section->image_dark,
                'remove' => $request->boolean('remove_image_dark'),
            ],
        ], static function (array $paths) use ($section, $validated): void {
            $section->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Bagian halaman berhasil diperbarui.');
    }

    public function destroy(Page $page, PageSection $section): RedirectResponse
    {
        $imageLight = $section->image_light;
        $imageDark = $section->image_dark;

        $section->delete();

        MediaUploader::deleteIfManaged($imageLight);
        MediaUploader::deleteIfManaged($imageDark);
        SiteData::clearCache();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Bagian halaman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, Page $page, ?PageSection $section = null): array
    {
        $rawKey = strtolower(trim($request->string('section_key')->toString()));
        $normalizedKey = preg_replace('/[^a-z0-9_-]+/', '_', $rawKey) ?? '';
        $normalizedKey = trim($normalizedKey, '_-');
        $request->merge(['section_key' => $normalizedKey]);

        $validated = $request->validate([
            'section_key' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9][a-z0-9_-]*$/',
                Rule::unique('page_sections', 'section_key')
                    ->where(static fn ($q) => $q->where('page_id', $page->id))
                    ->ignore($section?->id),
            ],
            'label' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'string', 'max:20'],
            'title_id' => ['nullable', 'string', 'max:2000'],
            'title_en' => ['nullable', 'string', 'max:2000'],
            'subtitle_id' => ['nullable', 'string', 'max:4000'],
            'subtitle_en' => ['nullable', 'string', 'max:4000'],
            'body_id' => ['nullable', 'string', 'max:50000'],
            'body_en' => ['nullable', 'string', 'max:50000'],
            'image_light' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_dark' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $extra = is_array($section?->extra) ? $section->extra : [];
        $label = trim((string) ($validated['label'] ?? ''));
        $year = trim((string) ($validated['year'] ?? ''));

        if ($label !== '') {
            $extra['label'] = $label;
        } else {
            unset($extra['label']);
        }

        if ($year !== '') {
            $extra['year'] = $year;
        } else {
            unset($extra['year']);
        }

        return [
            'section_key' => $validated['section_key'],
            'title' => [
                'id' => RichText::sanitize($validated['title_id'] ?? '', RichText::MODE_INLINE),
                'en' => RichText::sanitize($validated['title_en'] ?? '', RichText::MODE_INLINE),
            ],
            'subtitle' => [
                'id' => RichText::sanitize($validated['subtitle_id'] ?? '', RichText::MODE_INLINE),
                'en' => RichText::sanitize($validated['subtitle_en'] ?? '', RichText::MODE_INLINE),
            ],
            'body' => [
                'id' => RichText::sanitize($validated['body_id'] ?? '', RichText::MODE_BLOCK),
                'en' => RichText::sanitize($validated['body_en'] ?? '', RichText::MODE_BLOCK),
            ],
            'extra' => $extra !== [] ? $extra : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
