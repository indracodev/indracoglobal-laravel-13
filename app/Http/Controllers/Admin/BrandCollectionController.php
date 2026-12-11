<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BrandCollectionController extends Controller
{
    public function index(): View
    {
        return view('admin.brand-collections.index', [
            'collections' => BrandCollection::query()
                ->with('brand')
                ->withCount('variants')
                ->orderBy('brand_id')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        $supresso = Brand::query()->where('layout_type', Brand::LAYOUT_SUPRESSO)->first();

        return view('admin.brand-collections.form', [
            'collection' => new BrandCollection([
                'brand_id' => $supresso?->id,
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'brands' => Brand::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        BrandCollection::query()->create($this->validateData($request));

        return redirect()
            ->route('admin.brand-collections.index')
            ->with('success', 'Koleksi merek berhasil ditambahkan.');
    }

    public function edit(BrandCollection $brandCollection): View
    {
        return view('admin.brand-collections.form', [
            'collection' => $brandCollection,
            'brands' => Brand::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, BrandCollection $brandCollection): RedirectResponse
    {
        $brandCollection->update($this->validateData($request, $brandCollection));

        return redirect()
            ->route('admin.brand-collections.index')
            ->with('success', 'Koleksi merek berhasil diperbarui.');
    }

    public function destroy(BrandCollection $brandCollection): RedirectResponse
    {
        $brandCollection->delete();

        return redirect()
            ->route('admin.brand-collections.index')
            ->with('success', 'Koleksi merek berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?BrandCollection $collection = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $brandId = $request->integer('brand_id');

        $validated = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'slug' => [
                'required',
                'string',
                'max:100',
                Rule::unique('brand_collections', 'slug')
                    ->where(static fn ($query) => $query->where('brand_id', $brandId))
                    ->ignore($collection?->id),
            ],
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'brand_id' => (int) $validated['brand_id'],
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
