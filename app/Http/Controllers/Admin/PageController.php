<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\PageSectionSchema;
use App\Support\RichText;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->withCount('sections')->orderBy('id')->get(),
        ]);
    }

    public function edit(Page $page): View
    {
        $sections = $page->sections()->orderBy('sort_order')->orderBy('id')->get();
        $existingKeys = $sections->pluck('section_key')->all();

        return view('admin.pages.edit', [
            'page' => $page,
            'sections' => $sections,
            'publicUrl' => PageSectionSchema::publicUrl($page->slug),
            'hasDocumentContent' => PageSectionSchema::hasDocumentContent($page->slug),
            'supportsSections' => PageSectionSchema::supportsSections($page->slug) || $sections->isNotEmpty(),
            'canAddSection' => PageSectionSchema::canCreateSections($page->slug)
                || PageSectionSchema::missingFixedKeys($page->slug, $existingKeys) !== [],
            'dynamicPrefixes' => PageSectionSchema::dynamicPrefixes($page->slug),
            'managedNote' => PageSectionSchema::managedElsewhereNote($page->slug),
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $hasDocumentContent = PageSectionSchema::hasDocumentContent($page->slug);

        $rules = [
            'title_id' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_id' => ['nullable', 'string', 'max:500'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($hasDocumentContent) {
            $rules['content_id'] = ['nullable', 'string', 'max:100000'];
            $rules['content_en'] = ['nullable', 'string', 'max:100000'];
        }

        $validated = $request->validate($rules);

        $payload = [
            'title' => [
                'id' => $validated['title_id'],
                'en' => $validated['title_en'] ?? '',
            ],
            'meta_description' => [
                'id' => $validated['meta_description_id'] ?? '',
                'en' => $validated['meta_description_en'] ?? '',
            ],
            'is_active' => $request->boolean('is_active'),
        ];

        if ($hasDocumentContent) {
            $payload['content'] = [
                'id' => RichText::sanitize($validated['content_id'] ?? '', RichText::MODE_DOCUMENT),
                'en' => RichText::sanitize($validated['content_en'] ?? '', RichText::MODE_DOCUMENT),
            ];
        }

        $page->update($payload);

        SiteData::clearCache();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Pengaturan halaman berhasil diperbarui.');
    }
}
