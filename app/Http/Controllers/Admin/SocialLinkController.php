<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    public function index(): View
    {
        return view('admin.social-links.index', [
            'socialLinks' => SocialLink::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.social-links.form', [
            'socialLink' => new SocialLink(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        SocialLink::query()->create($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('success', 'Media sosial berhasil ditambahkan.');
    }

    public function edit(SocialLink $socialLink): View
    {
        return view('admin.social-links.form', [
            'socialLink' => $socialLink,
        ]);
    }

    public function update(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $validated = $this->validateData($request, $socialLink);
        $socialLink->update($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('success', 'Media sosial berhasil diperbarui.');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();
        SiteData::clearCache();

        return redirect()
            ->route('admin.social-links.index')
            ->with('success', 'Media sosial berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?SocialLink $socialLink = null): array
    {
        $request->merge([
            'platform' => strtolower(trim($request->string('platform')->toString())),
        ]);

        $validated = $request->validate([
            'platform' => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('social_links', 'platform')->ignore($socialLink?->id)],
            'name' => ['required', 'string', 'max:100'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'platform' => $validated['platform'],
            'name' => $validated['name'],
            'url' => $validated['url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
