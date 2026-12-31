<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquipmentCategory;
use App\Models\EquipmentItem;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EquipmentItemController extends Controller
{
    public function index(): View
    {
        return view('admin.equipment-items.index', [
            'items' => EquipmentItem::query()
                ->with('category')
                ->orderBy('equipment_category_id')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $duplicateId = $request->integer('duplicate');
        $duplicateSource = $duplicateId > 0 ? EquipmentItem::query()->find($duplicateId) : null;

        if ($duplicateSource instanceof EquipmentItem) {
            $item = $duplicateSource->replicate(['slug', 'image']);
            $item->slug = null;
            $item->image = null;
            $item->sort_order = min(9999, (int) $duplicateSource->sort_order + 1);
            $duplicateSourceLabel = $duplicateSource->translated('name', 'id');
        } else {
            $item = new EquipmentItem([
                'is_foreign_term' => false,
                'is_active' => true,
                'sort_order' => 0,
            ]);
            $duplicateSourceLabel = null;
        }

        return view('admin.equipment-items.form', [
            'item' => $item,
            'duplicateSourceLabel' => $duplicateSourceLabel,
            'categories' => EquipmentCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'equipment',
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            EquipmentItem::query()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.equipment-items.index')
            ->with('success', 'Item peralatan berhasil ditambahkan.');
    }

    public function edit(EquipmentItem $equipmentItem): View
    {
        return view('admin.equipment-items.form', [
            'item' => $equipmentItem,
            'categories' => EquipmentCategory::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, EquipmentItem $equipmentItem): RedirectResponse
    {
        $validated = $this->validateData($request, $equipmentItem);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'equipment',
                'previous' => $equipmentItem->image,
                'remove' => $request->boolean('remove_image'),
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($equipmentItem, $validated): void {
            $equipmentItem->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.equipment-items.index')
            ->with('success', 'Item peralatan berhasil diperbarui.');
    }

    public function destroy(EquipmentItem $equipmentItem): RedirectResponse
    {
        $imagePath = $equipmentItem->image;
        $equipmentItem->delete();
        MediaUploader::deleteIfManaged($imagePath);
        SiteData::clearCache();

        return redirect()
            ->route('admin.equipment-items.index')
            ->with('success', 'Item peralatan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?EquipmentItem $item = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 120), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'equipment_category_id' => ['required', 'exists:equipment_categories,id'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('equipment_items', 'slug')->ignore($item?->id)],
            'name_id' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'description_id' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'image' => MediaUploader::imageValidationRules(),
            'is_foreign_term' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'equipment_category_id' => (int) $validated['equipment_category_id'],
            'slug' => $validated['slug'],
            'name' => ['id' => $validated['name_id'], 'en' => $validated['name_en'] ?? ''],
            'description' => ['id' => $validated['description_id'] ?? '', 'en' => $validated['description_en'] ?? ''],
            'is_foreign_term' => $request->boolean('is_foreign_term'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
