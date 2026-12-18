<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FactoryLocation;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FactoryLocationController extends Controller
{
    public function index(): View
    {
        return view('admin.factories.index', [
            'factories' => FactoryLocation::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.factories.form', [
            'factory' => new FactoryLocation([
                'company_name' => SiteData::setting('company_name'),
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'factories',
                'profile' => MediaUploader::PROFILE_WIDE,
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            FactoryLocation::query()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.factories.index')
            ->with('success', 'Lokasi pabrik berhasil ditambahkan.');
    }

    public function edit(FactoryLocation $factory): View
    {
        return view('admin.factories.form', [
            'factory' => $factory,
        ]);
    }

    public function update(Request $request, FactoryLocation $factory): RedirectResponse
    {
        $validated = $this->validateData($request, $factory);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'factories',
                'previous' => $factory->image,
                'remove' => $request->boolean('remove_image'),
                'selected' => $request->input('image_selected'),
                'profile' => MediaUploader::PROFILE_WIDE,
            ],
        ], static function (array $paths) use ($factory, $validated): void {
            $factory->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.factories.index')
            ->with('success', 'Lokasi pabrik berhasil diperbarui.');
    }

    public function destroy(FactoryLocation $factory): RedirectResponse
    {
        $image = $factory->image;

        $factory->delete();

        MediaUploader::deleteIfManaged($image);
        SiteData::clearCache();

        return redirect()
            ->route('admin.factories.index')
            ->with('success', 'Lokasi pabrik berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?FactoryLocation $factory = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $subtitleId = trim($request->string('subtitle_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($subtitleId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('factories', 'slug')->ignore($factory?->id)],
            'subtitle_id' => ['required', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'address_id' => ['required', 'string', 'max:1000'],
            'address_en' => ['nullable', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'url:http,https', 'max:500'],
            'image' => MediaUploader::imageValidationRules(),
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'company_name' => $validated['company_name'],
            'slug' => $validated['slug'],
            'subtitle' => [
                'id' => $validated['subtitle_id'],
                'en' => $validated['subtitle_en'] ?? '',
            ],
            'address' => [
                'id' => $validated['address_id'],
                'en' => $validated['address_en'] ?? '',
            ],
            'maps_url' => $validated['maps_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
