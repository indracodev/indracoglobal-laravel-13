<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerPortal;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CareerPortalController extends Controller
{
    public function index(): View
    {
        return view('admin.career-portals.index', [
            'portals' => CareerPortal::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.career-portals.form', [
            'portal' => new CareerPortal(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'logo_light' => [
                'file' => $request->file('logo_light'),
                'directory' => 'career-portals',
                'selected' => $request->input('logo_light_selected'),
            ],
            'logo_dark' => [
                'file' => $request->file('logo_dark'),
                'directory' => 'career-portals',
                'selected' => $request->input('logo_dark_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            CareerPortal::query()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.career-portals.index')
            ->with('success', 'Portal karir berhasil ditambahkan.');
    }

    public function edit(CareerPortal $careerPortal): View
    {
        return view('admin.career-portals.form', [
            'portal' => $careerPortal,
        ]);
    }

    public function update(Request $request, CareerPortal $careerPortal): RedirectResponse
    {
        $validated = $this->validateData($request, $careerPortal);

        MediaUploader::commit([
            'logo_light' => [
                'file' => $request->file('logo_light'),
                'directory' => 'career-portals',
                'previous' => $careerPortal->logo_light,
                'remove' => $request->boolean('remove_logo_light'),
                'selected' => $request->input('logo_light_selected'),
            ],
            'logo_dark' => [
                'file' => $request->file('logo_dark'),
                'directory' => 'career-portals',
                'previous' => $careerPortal->logo_dark,
                'remove' => $request->boolean('remove_logo_dark'),
                'selected' => $request->input('logo_dark_selected'),
            ],
        ], static function (array $paths) use ($careerPortal, $validated): void {
            $careerPortal->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.career-portals.index')
            ->with('success', 'Portal karir berhasil diperbarui.');
    }

    public function destroy(CareerPortal $careerPortal): RedirectResponse
    {
        $logoLight = $careerPortal->logo_light;
        $logoDark = $careerPortal->logo_dark;

        $careerPortal->delete();

        MediaUploader::deleteIfManaged($logoLight);
        MediaUploader::deleteIfManaged($logoDark);
        SiteData::clearCache();

        return redirect()
            ->route('admin.career-portals.index')
            ->with('success', 'Portal karir berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?CareerPortal $portal = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($request->string('name')->toString()), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('career_portals', 'slug')->ignore($portal?->id)],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'logo_light' => MediaUploader::imageValidationRules(),
            'logo_dark' => MediaUploader::imageValidationRules(),
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'url' => $validated['url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
