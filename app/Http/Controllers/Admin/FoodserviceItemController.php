<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodserviceItem;
use App\Support\MediaUploader;
use App\Support\SiteData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FoodserviceItemController extends Controller
{
    public function index(): View
    {
        return view('admin.foodservices.index', [
            'items' => FoodserviceItem::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.foodservices.form', [
            'item' => new FoodserviceItem(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'foodservices',
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            FoodserviceItem::query()->create(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.foodservices.index')
            ->with('success', 'Item jasa boga berhasil ditambahkan.');
    }

    public function edit(FoodserviceItem $foodservice): View
    {
        return view('admin.foodservices.form', [
            'item' => $foodservice,
        ]);
    }

    public function update(Request $request, FoodserviceItem $foodservice): RedirectResponse
    {
        $validated = $this->validateData($request, $foodservice);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'foodservices',
                'previous' => $foodservice->image,
                'remove' => $request->boolean('remove_image'),
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($foodservice, $validated): void {
            $foodservice->update(array_merge($validated, $paths));
        });

        SiteData::clearCache();

        return redirect()
            ->route('admin.foodservices.index')
            ->with('success', 'Item jasa boga berhasil diperbarui.');
    }

    public function destroy(FoodserviceItem $foodservice): RedirectResponse
    {
        $imagePath = $foodservice->image;
        $foodservice->delete();
        MediaUploader::deleteIfManaged($imagePath);
        SiteData::clearCache();

        return redirect()
            ->route('admin.foodservices.index')
            ->with('success', 'Item jasa boga berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?FoodserviceItem $item = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 100), '-');
        $request->merge(['slug' => $computedSlug]);

        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:100', Rule::unique('foodservice_items', 'slug')->ignore($item?->id)],
            'name_id' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'description_id' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'image' => MediaUploader::imageValidationRules(),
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
