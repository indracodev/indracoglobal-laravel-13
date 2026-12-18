<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OnlineStore;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OnlineStoreController extends Controller
{
    public function index(): View
    {
        return view('admin.online-stores.index', [
            'stores' => OnlineStore::query()->orderBy('type')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.online-stores.form', [
            'store' => new OnlineStore([
                'type' => OnlineStore::TYPE_MARKETPLACE,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'logo_light' => [
                'file' => $request->file('logo_light'),
                'directory' => 'stores',
                'selected' => $request->input('logo_light_selected'),
            ],
            'logo_dark' => [
                'file' => $request->file('logo_dark'),
                'directory' => 'stores',
                'selected' => $request->input('logo_dark_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            OnlineStore::query()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.online-stores.index')
            ->with('success', 'Toko daring berhasil ditambahkan.');
    }

    public function edit(OnlineStore $onlineStore): View
    {
        return view('admin.online-stores.form', [
            'store' => $onlineStore,
        ]);
    }

    public function update(Request $request, OnlineStore $onlineStore): RedirectResponse
    {
        $validated = $this->validateData($request, $onlineStore);

        MediaUploader::commit([
            'logo_light' => [
                'file' => $request->file('logo_light'),
                'directory' => 'stores',
                'previous' => $onlineStore->logo_light,
                'remove' => $request->boolean('remove_logo_light'),
                'selected' => $request->input('logo_light_selected'),
            ],
            'logo_dark' => [
                'file' => $request->file('logo_dark'),
                'directory' => 'stores',
                'previous' => $onlineStore->logo_dark,
                'remove' => $request->boolean('remove_logo_dark'),
                'selected' => $request->input('logo_dark_selected'),
            ],
        ], static function (array $paths) use ($onlineStore, $validated): void {
            $onlineStore->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.online-stores.index')
            ->with('success', 'Toko daring berhasil diperbarui.');
    }

    public function destroy(OnlineStore $onlineStore): RedirectResponse
    {
        $logoLight = $onlineStore->logo_light;
        $logoDark = $onlineStore->logo_dark;

        $onlineStore->delete();

        MediaUploader::deleteIfManaged($logoLight);
        MediaUploader::deleteIfManaged($logoDark);
        SiteData::clearCache();

        return redirect()
            ->route('admin.online-stores.index')
            ->with('success', 'Toko daring berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?OnlineStore $store = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($request->string('name')->toString()), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'type' => ['required', Rule::in([OnlineStore::TYPE_OFFICIAL, OnlineStore::TYPE_MARKETPLACE])],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('online_stores', 'slug')->ignore($store?->id)],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'logo_light' => MediaUploader::imageValidationRules(),
            'logo_dark' => MediaUploader::imageValidationRules(),
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'type' => $validated['type'],
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'url' => $validated['url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
