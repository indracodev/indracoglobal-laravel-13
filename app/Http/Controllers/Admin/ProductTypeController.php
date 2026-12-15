<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use App\Models\ProductType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductTypeController extends Controller
{
    public function index(): View
    {
        return view('admin.product-types.index', [
            'productTypes' => ProductType::query()
                ->with('category')
                ->withCount('products')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.product-types.form', [
            'productType' => new ProductType([
                'is_active' => true,
                'sort_order' => (int) ProductType::query()->max('sort_order') + 1,
            ]),
            'categories' => ProductCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        ProductType::query()->create($this->validateData($request));

        return redirect()
            ->route('admin.product-types.index')
            ->with('success', 'Jenis produk berhasil ditambahkan.');
    }

    public function edit(ProductType $productType): View
    {
        return view('admin.product-types.form', [
            'productType' => $productType,
            'categories' => ProductCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, ProductType $productType): RedirectResponse
    {
        $productType->update($this->validateData($request, $productType));

        return redirect()
            ->route('admin.product-types.index')
            ->with('success', 'Jenis produk berhasil diperbarui.');
    }

    public function destroy(ProductType $productType): RedirectResponse
    {
        $productType->delete();

        return redirect()
            ->route('admin.product-types.index')
            ->with('success', 'Jenis produk berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?ProductType $productType = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('product_types', 'slug')->ignore($productType?->id)],
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'product_category_id' => ($validated['product_category_id'] ?? null) ?: null,
            'slug' => $validated['slug'],
            'name' => [
                'id' => $validated['name_id'],
                'en' => $validated['name_en'] ?? '',
            ],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
