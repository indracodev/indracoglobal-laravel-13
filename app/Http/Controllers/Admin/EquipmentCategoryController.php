<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquipmentCategory;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.equipment-categories.index', [
            'categories' => EquipmentCategory::query()
                ->withCount('items')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.equipment-categories.form', [
            'category' => new EquipmentCategory(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        EquipmentCategory::query()->create($this->validateData($request));
        SiteData::clearCache();

        return redirect()
            ->route('admin.equipment-categories.index')
            ->with('success', 'Kategori peralatan berhasil ditambahkan.');
    }

    public function edit(EquipmentCategory $equipmentCategory): View
    {
        return view('admin.equipment-categories.form', [
            'category' => $equipmentCategory,
        ]);
    }

    public function update(Request $request, EquipmentCategory $equipmentCategory): RedirectResponse
    {
        $equipmentCategory->update($this->validateData($request, $equipmentCategory));
        SiteData::clearCache();

        return redirect()
            ->route('admin.equipment-categories.index')
            ->with('success', 'Kategori peralatan berhasil diperbarui.');
    }

    public function destroy(EquipmentCategory $equipmentCategory): RedirectResponse
    {
        $childImages = $equipmentCategory->items()->pluck('image')->all();

        $equipmentCategory->delete();

        foreach ($childImages as $image) {
            MediaUploader::deleteIfManaged(is_string($image) ? $image : null);
        }

        SiteData::clearCache();

        return redirect()
            ->route('admin.equipment-categories.index')
            ->with('success', 'Kategori peralatan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?EquipmentCategory $category = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', Rule::unique('equipment_categories', 'slug')->ignore($category?->id)],
            'name_id' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'description_id' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'slug' => $validated['slug'],
            'name' => ['id' => $validated['name_id'], 'en' => $validated['name_en'] ?? ''],
            'description' => ['id' => $validated['description_id'] ?? '', 'en' => $validated['description_en'] ?? ''],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
