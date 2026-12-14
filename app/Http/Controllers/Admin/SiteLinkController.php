<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteLink;
use App\Support\LinkIcon;
use App\Support\SiteData;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.links.index', [
            'links' => SiteLink::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.links.form', [
            'siteLink' => new SiteLink([
                'open_in_new_tab' => true,
                'is_active' => true,
                'sort_order' => (int) SiteLink::query()->max('sort_order') + 1,
            ]),
            'iconGroups' => LinkIcon::groupedOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        SiteLink::query()->create($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.links.index')
            ->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        return view('admin.links.form', [
            'siteLink' => $siteLink,
            'iconGroups' => LinkIcon::groupedOptions(),
        ]);
    }

    public function update(Request $request, SiteLink $siteLink): RedirectResponse
    {
        $validated = $this->validateData($request);
        $siteLink->update($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.links.index')
            ->with('success', 'Tautan berhasil diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $siteLink->delete();
        SiteData::clearCache();

        return redirect()
            ->route('admin.links.index')
            ->with('success', 'Tautan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request): array
    {
        $customIcon = strtolower(trim($request->string('custom_icon')->toString()));
        $selectedIcon = strtolower(trim($request->string('icon')->toString()));
        $resolvedIcon = $customIcon !== '' ? $customIcon : ($selectedIcon !== '' ? $selectedIcon : null);

        $request->merge([
            'resolved_icon' => $resolvedIcon,
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'url' => ['required', 'url:http,https', 'max:500'],
            'resolved_icon' => [
                'nullable',
                'string',
                'max:64',
                static function (string $attribute, mixed $value, Closure $fail): void {
                    if (is_string($value) && ! LinkIcon::isValid($value)) {
                        $fail('Ikon tidak valid. Pilih ikon dari daftar atau gunakan nama class Bootstrap Icons yang valid (contoh: bi-whatsapp).');
                    }
                },
            ],
            'open_in_new_tab' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'title' => $validated['title'],
            'url' => $validated['url'],
            'icon' => $validated['resolved_icon'] ?? null,
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
