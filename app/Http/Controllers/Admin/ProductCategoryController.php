<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.product-categories.index', [
            'categories' => ProductCategory::query()
                ->withCount('brands')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-categories.form', [
            'category' => new ProductCategory([
                'display_group' => ProductCategory::GROUP_OTHER,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        ProductCategory::query()->create($this->validateData($request));
        SiteData::clearCache();

        return redirect()
            ->route('admin.product-categories.index')
            ->with('success', 'Kategori produk konsumen berhasil ditambahkan.');
    }

    public function edit(ProductCategory $productCategory): View
    {
        return view('admin.product-categories.form', [
            'category' => $productCategory,
        ]);
    }

    public function update(Request $request, ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->update($this->validateData($request, $productCategory));
        SiteData::clearCache();

        return redirect()
            ->route('admin.product-categories.index')
            ->with('success', 'Kategori produk konsumen berhasil diperbarui.');
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->delete();
        SiteData::clearCache();

        return redirect()
            ->route('admin.product-categories.index')
            ->with('success', 'Kategori produk konsumen berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?ProductCategory $category = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', Rule::unique('product_categories', 'slug')->ignore($category?->id)],
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'display_group' => ['required', Rule::in([ProductCategory::GROUP_COFFEE, ProductCategory::GROUP_OTHER])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'slug' => $validated['slug'],
            'name' => [
                'id' => $validated['name_id'],
                'en' => $validated['name_en'] ?? '',
            ],
            'display_group' => $validated['display_group'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
