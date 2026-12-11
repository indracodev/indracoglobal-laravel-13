<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PackagingType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackagingTypeController extends Controller
{
    public function index(): View
    {
        return view('admin.packaging-types.index', [
            'packagings' => PackagingType::query()
                ->withCount('products')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.packaging-types.form', [
            'packaging' => new PackagingType(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        PackagingType::query()->create($this->validateData($request));

        return redirect()
            ->route('admin.packaging-types.index')
            ->with('success', 'Jenis kemasan berhasil ditambahkan.');
    }

    public function edit(PackagingType $packagingType): View
    {
        return view('admin.packaging-types.form', [
            'packaging' => $packagingType,
        ]);
    }

    public function update(Request $request, PackagingType $packagingType): RedirectResponse
    {
        $packagingType->update($this->validateData($request, $packagingType));

        return redirect()
            ->route('admin.packaging-types.index')
            ->with('success', 'Jenis kemasan berhasil diperbarui.');
    }

    public function destroy(PackagingType $packagingType): RedirectResponse
    {
        $packagingType->delete();

        return redirect()
            ->route('admin.packaging-types.index')
            ->with('success', 'Jenis kemasan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?PackagingType $packaging = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', Rule::unique('packaging_types', 'slug')->ignore($packaging?->id)],
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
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
