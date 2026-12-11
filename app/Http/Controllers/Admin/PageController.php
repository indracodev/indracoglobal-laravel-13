<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::query()->orderBy('id')->get(),
        ]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'meta_description_id' => ['nullable', 'string', 'max:500'],
            'meta_description_en' => ['nullable', 'string', 'max:500'],
            'content_id' => ['nullable', 'string', 'max:50000'],
            'content_en' => ['nullable', 'string', 'max:50000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $page->update([
            'title' => [
                'id' => $validated['title_id'],
                'en' => $validated['title_en'] ?? '',
            ],
            'meta_description' => [
                'id' => $validated['meta_description_id'] ?? '',
                'en' => $validated['meta_description_en'] ?? '',
            ],
            'content' => [
                'id' => $validated['content_id'] ?? '',
                'en' => $validated['content_en'] ?? '',
            ],
            'is_active' => $request->boolean('is_active'),
        ]);

        SiteData::clearCache();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Konten halaman berhasil diperbarui.');
    }
}
