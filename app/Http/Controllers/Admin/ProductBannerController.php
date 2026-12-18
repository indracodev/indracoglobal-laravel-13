<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductBanner;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductBannerController extends Controller
{
    public function index(): View
    {
        return view('admin.product-banners.index', [
            'banners' => ProductBanner::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-banners.form', [
            'banner' => new ProductBanner(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'banners',
                'profile' => MediaUploader::PROFILE_WIDE,
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            ProductBanner::query()->create(array_merge($validated, $paths));
        });

        return redirect()
            ->route('admin.product-banners.index')
            ->with('success', 'Spanduk produk berhasil ditambahkan.');
    }

    public function edit(ProductBanner $productBanner): View
    {
        return view('admin.product-banners.form', [
            'banner' => $productBanner,
        ]);
    }

    public function update(Request $request, ProductBanner $productBanner): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'banners',
                'previous' => $productBanner->image,
                'remove' => $request->boolean('remove_image'),
                'selected' => $request->input('image_selected'),
                'profile' => MediaUploader::PROFILE_WIDE,
            ],
        ], static function (array $paths) use ($productBanner, $validated): void {
            $productBanner->update(array_merge($validated, $paths));
        });

        return redirect()
            ->route('admin.product-banners.index')
            ->with('success', 'Spanduk produk berhasil diperbarui.');
    }

    public function destroy(ProductBanner $productBanner): RedirectResponse
    {
        $imagePath = $productBanner->image;
        $productBanner->delete();
        MediaUploader::deleteIfManaged($imagePath);

        return redirect()
            ->route('admin.product-banners.index')
            ->with('success', 'Spanduk produk berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request): array
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_id' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'image' => MediaUploader::imageValidationRules(),
            'buy_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'title' => ['id' => $validated['title_id'], 'en' => $validated['title_en'] ?? ''],
            'description' => ['id' => $validated['description_id'] ?? '', 'en' => $validated['description_en'] ?? ''],
            'buy_url' => $validated['buy_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
