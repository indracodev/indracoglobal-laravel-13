<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Support\MediaUploader;
use App\Support\PageSectionSchema;
use App\Support\RichText;
use App\Support\SiteData;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageSectionController extends Controller
{
    public function create(Page $page): View|RedirectResponse
    {
        $existingKeys = $page->sections()->pluck('section_key')->all();
        $missingFixed = PageSectionSchema::missingFixedKeys($page->slug, $existingKeys);

        if (! PageSectionSchema::canCreateSections($page->slug) && $missingFixed === []) {
            return redirect()
                ->route('admin.pages.edit', $page)
                ->with('error', 'Halaman ini tidak mendukung penambahan bagian dinamis baru.');
        }

        $prefixes = PageSectionSchema::dynamicPrefixes($page->slug);
        $defaultPrefix = array_key_first($prefixes);

        return view('admin.pages.sections.form', [
            'page' => $page,
            'section' => new PageSection([
                'page_id' => $page->id,
                'section_key' => is_string($defaultPrefix) ? $defaultPrefix : ($missingFixed[0] ?? ''),
                'sort_order' => (int) $page->sections()->max('sort_order') + 1,
                'is_active' => true,
            ]),
            'sectionMeta' => PageSectionSchema::describeSection($page->slug, null),
            'dynamicPrefixes' => $prefixes,
            'missingFixedKeys' => $missingFixed,
        ]);
    }

    public function store(Request $request, Page $page): RedirectResponse
    {
        $existingKeys = $page->sections()->pluck('section_key')->all();
        $missingFixed = PageSectionSchema::missingFixedKeys($page->slug, $existingKeys);

        if (! PageSectionSchema::canCreateSections($page->slug) && $missingFixed === []) {
            return redirect()
                ->route('admin.pages.edit', $page)
                ->with('error', 'Halaman ini tidak mendukung penambahan bagian dinamis baru.');
        }

        $validated = $this->validateData($request, $page);

        MediaUploader::commit([
            'image_light' => [
                'file' => $request->file('image_light'),
                'directory' => 'pages/sections',
                'profile' => MediaUploader::PROFILE_WIDE,
                'selected' => $request->input('image_light_selected'),
            ],
            'image_dark' => [
                'file' => $request->file('image_dark'),
                'directory' => 'pages/sections',
                'profile' => MediaUploader::PROFILE_WIDE,
                'selected' => $request->input('image_dark_selected'),
            ],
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
            'sectionMeta' => PageSectionSchema::describeSection($page->slug, $section->section_key),
            'dynamicPrefixes' => PageSectionSchema::dynamicPrefixes($page->slug),
            'missingFixedKeys' => [],
        ]);
    }

    public function update(Request $request, Page $page, PageSection $section): RedirectResponse
    {
        $validated = $this->validateData($request, $page, $section);
        $meta = PageSectionSchema::describeSection($page->slug, $section->section_key);
        $fields = $meta['fields'];

        $uploads = [];
        if (in_array('image_light', $fields, true)) {
            $uploads['image_light'] = [
                'file' => $request->file('image_light'),
                'directory' => 'pages/sections',
                'previous' => $section->image_light,
                'remove' => $request->boolean('remove_image_light'),
                'selected' => $request->input('image_light_selected'),
                'profile' => MediaUploader::PROFILE_WIDE,
            ];
        }
        if (in_array('image_dark', $fields, true)) {
            $uploads['image_dark'] = [
                'file' => $request->file('image_dark'),
                'directory' => 'pages/sections',
                'previous' => $section->image_dark,
                'remove' => $request->boolean('remove_image_dark'),
                'selected' => $request->input('image_dark_selected'),
                'profile' => MediaUploader::PROFILE_WIDE,
            ];
        }

        MediaUploader::commit($uploads, static function (array $paths) use ($section, $validated): void {
            $section->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Bagian halaman berhasil diperbarui.');
    }

    public function destroy(Page $page, PageSection $section): RedirectResponse
    {
        if (! PageSectionSchema::canDelete($page->slug, $section)) {
            return redirect()
                ->route('admin.pages.edit', $page)
                ->with('error', 'Bagian bawaan halaman tidak dapat dihapus. Anda dapat menonaktifkannya melalui menu Ubah.');
        }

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
        $isFixedExisting = $section !== null && PageSectionSchema::isFixedSection($page->slug, $section->section_key);

        if ($isFixedExisting) {
            $normalizedKey = $section->section_key;
        } else {
            $rawKey = strtolower(trim($request->string('section_key')->toString()));
            $normalizedKey = preg_replace('/[^a-z0-9_-]+/', '_', $rawKey) ?? '';
            $normalizedKey = trim($normalizedKey, '_-');
        }
        $request->merge(['section_key' => $normalizedKey]);

        $prefixes = PageSectionSchema::dynamicPrefixes($page->slug);

        $validated = $request->validate([
            'section_key' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9][a-z0-9_-]*$/',
                Rule::unique('page_sections', 'section_key')
                    ->where(static fn ($q) => $q->where('page_id', $page->id))
                    ->ignore($section?->id),
                static function (string $attribute, mixed $value, Closure $fail) use ($page, $isFixedExisting, $prefixes): void {
                    if ($isFixedExisting) {
                        return;
                    }

                    $key = (string) $value;
                    if (! PageSectionSchema::isAllowedKey($page->slug, $key)) {
                        $allowedPrefixes = implode(', ', array_map(static fn (string $p): string => $p.'*', array_keys($prefixes)));
                        $msg = $allowedPrefixes !== ''
                            ? 'Kunci bagian untuk halaman ini harus diawali salah satu prefiks dinamis: '.$allowedPrefixes.'.'
                            : 'Kunci bagian tidak dikenali oleh tata letak halaman ini.';
                        $fail($msg);
                    }
                },
            ],
            'label' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'string', 'max:20'],
            'title_id' => ['nullable', 'string', 'max:2000'],
            'title_en' => ['nullable', 'string', 'max:2000'],
            'subtitle_id' => ['nullable', 'string', 'max:4000'],
            'subtitle_en' => ['nullable', 'string', 'max:4000'],
            'body_id' => ['nullable', 'string', 'max:50000'],
            'body_en' => ['nullable', 'string', 'max:50000'],
            'image_light' => MediaUploader::imageValidationRules(),
            'image_dark' => MediaUploader::imageValidationRules(),
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $meta = PageSectionSchema::describeSection($page->slug, $validated['section_key']);
        $fields = $meta['fields'];

        $extra = is_array($section?->extra) ? $section->extra : [];
        $label = trim((string) ($validated['label'] ?? ''));

        if ($label !== '') {
            $extra['label'] = $label;
        } else {
            unset($extra['label']);
        }

        if (in_array('year', $fields, true)) {
            $year = trim((string) ($validated['year'] ?? ''));
            if ($year !== '') {
                $extra['year'] = $year;
            } else {
                unset($extra['year']);
            }
        }

        $payload = [
            'section_key' => $validated['section_key'],
            'extra' => $extra !== [] ? $extra : null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];

        if (in_array('title', $fields, true)) {
            $payload['title'] = [
                'id' => RichText::sanitize($validated['title_id'] ?? '', RichText::MODE_INLINE),
                'en' => RichText::sanitize($validated['title_en'] ?? '', RichText::MODE_INLINE),
            ];
        } elseif ($section === null) {
            $payload['title'] = ['id' => '', 'en' => ''];
        }

        if (in_array('subtitle', $fields, true)) {
            $payload['subtitle'] = [
                'id' => RichText::sanitize($validated['subtitle_id'] ?? '', RichText::MODE_INLINE),
                'en' => RichText::sanitize($validated['subtitle_en'] ?? '', RichText::MODE_INLINE),
            ];
        } elseif ($section === null) {
            $payload['subtitle'] = ['id' => '', 'en' => ''];
        }

        if (in_array('body', $fields, true)) {
            $payload['body'] = [
                'id' => RichText::sanitize($validated['body_id'] ?? '', RichText::MODE_BLOCK),
                'en' => RichText::sanitize($validated['body_en'] ?? '', RichText::MODE_BLOCK),
            ];
        } elseif ($section === null) {
            $payload['body'] = ['id' => '', 'en' => ''];
        }

        return $payload;
    }
}
