<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\ProductCategory;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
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

        MediaUploader::commit(
            $this->buildBrandUploads($request),
            static function (array $paths) use ($validated): void {
                Brand::query()->create(array_merge($validated, [
                    'logo_light' => $paths['logo_light'],
                    'logo_dark' => $paths['logo_dark'],
                    'mega_menu_thumbnails' => [$paths['mega_thumb_0'], $paths['mega_thumb_1'], $paths['mega_thumb_2']],
                ]));
            },
        );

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

        MediaUploader::commit(
            $this->buildBrandUploads($request, $brand),
            static function (array $paths) use ($brand, $validated): void {
                $brand->update(array_merge($validated, [
                    'logo_light' => $paths['logo_light'],
                    'logo_dark' => $paths['logo_dark'],
                    'mega_menu_thumbnails' => [$paths['mega_thumb_0'], $paths['mega_thumb_1'], $paths['mega_thumb_2']],
                ]));
            },
        );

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
     * @return array<string, array{file: ?UploadedFile, directory: string, previous?: ?string, remove?: bool, selected?: ?string}>
     */
    private function buildBrandUploads(Request $request, ?Brand $brand = null): array
    {
        $existingThumbs = is_array($brand?->mega_menu_thumbnails) ? $brand->mega_menu_thumbnails : [null, null, null];

        $uploads = [
            'logo_light' => [
                'file' => $request->file('logo_light'),
                'directory' => 'brands/logos',
                'previous' => $brand?->logo_light,
                'remove' => $request->boolean('remove_logo_light'),
                'selected' => $request->input('logo_light_selected'),
            ],
            'logo_dark' => [
                'file' => $request->file('logo_dark'),
                'directory' => 'brands/logos',
                'previous' => $brand?->logo_dark,
                'remove' => $request->boolean('remove_logo_dark'),
                'selected' => $request->input('logo_dark_selected'),
            ],
        ];

        for ($slot = 0; $slot < 3; $slot++) {
            $current = isset($existingThumbs[$slot]) && is_string($existingThumbs[$slot]) ? $existingThumbs[$slot] : null;
            $uploads["mega_thumb_{$slot}"] = [
                'file' => $request->file("mega_thumb_{$slot}"),
                'directory' => 'brands/mega-menu',
                'previous' => $current,
                'remove' => $request->boolean("remove_mega_thumb_{$slot}"),
                'selected' => $request->input("mega_thumb_{$slot}_selected"),
            ];
        }

        return $uploads;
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
            'layout_type' => [
                'required',
                Rule::in([Brand::LAYOUT_SUPRESSO, Brand::LAYOUT_STANDARD]),
                static function (string $attribute, mixed $value, Closure $fail) use ($brand): void {
                    if ($value !== Brand::LAYOUT_SUPRESSO) {
                        return;
                    }

                    $exists = Brand::query()
                        ->where('layout_type', Brand::LAYOUT_SUPRESSO)
                        ->when($brand?->id, static fn ($q, $id) => $q->where('id', '!=', $id))
                        ->exists();

                    if ($exists) {
                        $fail('Hanya satu merek yang dapat menggunakan tata letak khusus Supresso.');
                    }
                },
            ],
            'description_id' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'store_url' => ['nullable', 'url:http,https', 'max:255'],
            'logo_light' => MediaUploader::imageValidationRules(),
            'logo_dark' => MediaUploader::imageValidationRules(),
            'mega_thumb_0' => MediaUploader::imageValidationRules(),
            'mega_thumb_1' => MediaUploader::imageValidationRules(),
            'mega_thumb_2' => MediaUploader::imageValidationRules(),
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
