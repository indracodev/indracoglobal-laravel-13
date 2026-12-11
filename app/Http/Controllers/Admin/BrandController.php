<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ProductCategory;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        return view('admin.brands.index', [
            'brands' => Brand::query()
                ->with('category')
                ->withCount(['variants', 'products'])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.brands.form', [
            'brand' => new Brand([
                'layout_type' => Brand::LAYOUT_STANDARD,
                'mega_menu_thumbnails' => [null, null, null],
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'categories' => ProductCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['logo_light'] = MediaUploader::replace($request->file('logo_light'), 'brands/logos');
        $validated['logo_dark'] = MediaUploader::replace($request->file('logo_dark'), 'brands/logos');
        $removedThumbs = [];
        $validated['mega_menu_thumbnails'] = $this->processMegaMenuThumbnails($request, [null, null, null], $removedThumbs);

        Brand::query()->create($validated);
        SiteData::clearCache();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Merek produk berhasil ditambahkan.');
    }

    public function edit(Brand $brand): View
    {
        return view('admin.brands.form', [
            'brand' => $brand,
            'categories' => ProductCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $validated = $this->validateData($request, $brand);
        $validated['logo_light'] = MediaUploader::replace($request->file('logo_light'), 'brands/logos', $brand->logo_light);
        $validated['logo_dark'] = MediaUploader::replace($request->file('logo_dark'), 'brands/logos', $brand->logo_dark);

        $removedThumbs = [];
        $validated['mega_menu_thumbnails'] = $this->processMegaMenuThumbnails(
            $request,
            is_array($brand->mega_menu_thumbnails) ? $brand->mega_menu_thumbnails : [null, null, null],
            $removedThumbs,
        );

        $brand->update($validated);
        foreach ($removedThumbs as $thumbPath) {
            MediaUploader::deleteIfManaged($thumbPath);
        }
        SiteData::clearCache();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Merek produk berhasil diperbarui.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        $pathsToDelete = [
            $brand->logo_light,
            $brand->logo_dark,
        ];

        if (is_array($brand->mega_menu_thumbnails)) {
            foreach ($brand->mega_menu_thumbnails as $thumb) {
                if (is_string($thumb)) {
                    $pathsToDelete[] = $thumb;
                }
            }
        }

        foreach ($brand->variants()->get(['circle_image', 'map_image']) as $variant) {
            $pathsToDelete[] = $variant->circle_image;
            $pathsToDelete[] = $variant->map_image;
        }

        foreach ($brand->products()->pluck('image') as $productImage) {
            if (is_string($productImage)) {
                $pathsToDelete[] = $productImage;
            }
        }

        $brand->delete();

        foreach ($pathsToDelete as $path) {
            MediaUploader::deleteIfManaged(is_string($path) ? $path : null);
        }

        SiteData::clearCache();

        return redirect()
            ->route('admin.brands.index')
            ->with('success', 'Merek produk berhasil dihapus.');
    }

    /**
     * @param  array<int, string|null>  $existing
     * @param  array<int, string>  $removedPaths
     * @return array<int, string|null>
     */
    private function processMegaMenuThumbnails(Request $request, array $existing, array &$removedPaths): array
    {
        $result = [];

        for ($slot = 0; $slot < 3; $slot++) {
            $current = isset($existing[$slot]) && is_string($existing[$slot]) ? $existing[$slot] : null;
            $removeRequested = $request->boolean("remove_mega_thumb_{$slot}");

            if ($removeRequested && ! $request->hasFile("mega_thumb_{$slot}")) {
                if ($current !== null) {
                    $removedPaths[] = $current;
                }
                $result[$slot] = null;

                continue;
            }

            $result[$slot] = MediaUploader::replace(
                $request->file("mega_thumb_{$slot}"),
                'brands/mega-menu',
                $current,
            );
        }

        return $result;
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Brand $brand = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($request->string('name')->toString()), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('brands', 'slug')->ignore($brand?->id)],
            'layout_type' => ['required', Rule::in([Brand::LAYOUT_SUPRESSO, Brand::LAYOUT_STANDARD])],
            'description_id' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'store_url' => ['nullable', 'url:http,https', 'max:255'],
            'logo_light' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo_dark' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'mega_thumb_0' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'mega_thumb_1' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'mega_thumb_2' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'product_category_id' => ($validated['product_category_id'] ?? null) ?: null,
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'layout_type' => $validated['layout_type'],
            'description' => [
                'id' => $validated['description_id'] ?? '',
                'en' => $validated['description_en'] ?? '',
            ],
            'store_url' => $validated['store_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
