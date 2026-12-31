<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\ProductVariant;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [15, 25, 50, 100];

    private const int DEFAULT_PER_PAGE = 25;

    public function index(Request $request): View
    {
        $brandId = $request->integer('brand_id');
        $collectionId = $request->integer('collection_id');
        $imageStatus = $request->string('image_status')->toString();
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

        $brands = Brand::query()->orderBy('sort_order')->orderBy('id')->get();
        $selectedBrand = $brandId > 0 ? $brands->firstWhere('id', $brandId) : null;

        $collectionsQuery = BrandCollection::query()
            ->with('brand')
            ->orderBy('brand_id')
            ->orderBy('sort_order')
            ->orderBy('id');
        if ($brandId > 0) {
            $collectionsQuery->where('brand_id', $brandId);
        }
        $collections = $collectionsQuery->get();

        $canDragReorder = $search === ''
            && ! in_array($imageStatus, ['missing', 'present'], true)
            && ! in_array($status, ['active', 'inactive'], true)
            && (
                $collectionId > 0
                || ($selectedBrand !== null && $selectedBrand->layout_type !== Brand::LAYOUT_SUPRESSO)
            );

        $query = ProductVariant::query()
            ->with(['brand', 'collection'])
            ->withCount('products');

        if ($canDragReorder) {
            $query->orderBy('sort_order')->orderBy('id');
        } else {
            $query->orderBy('brand_id')
                ->orderBy('brand_collection_id')
                ->orderBy('sort_order')
                ->orderBy('id');
        }

        if ($brandId > 0) {
            $query->where('brand_id', $brandId);
        }

        if ($collectionId > 0) {
            $query->where('brand_collection_id', $collectionId);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($imageStatus === 'missing') {
            $query->where(static function ($q): void {
                $q->whereNull('circle_image')
                    ->orWhere('circle_image', '')
                    ->orWhere(static function ($sup): void {
                        $sup->whereHas('brand', static fn ($b) => $b->where('layout_type', Brand::LAYOUT_SUPRESSO))
                            ->where(static function ($m): void {
                                $m->whereNull('map_image')->orWhere('map_image', '');
                            });
                    });
            });
        } elseif ($imageStatus === 'present') {
            $query->whereNotNull('circle_image')
                ->where('circle_image', '!=', '')
                ->where(static function ($q): void {
                    $q->whereHas('brand', static fn ($b) => $b->where('layout_type', '!=', Brand::LAYOUT_SUPRESSO))
                        ->orWhere(static function ($m): void {
                            $m->whereNotNull('map_image')->where('map_image', '!=', '');
                        });
                });
        }

        if ($search !== '') {
            $escaped = addcslashes(mb_strtolower($search, 'UTF-8'), '%_\\');
            $pattern = '%'.$escaped.'%';
            $query->where(static function ($sub) use ($pattern): void {
                $sub->whereRaw('LOWER(slug) LIKE ?', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', [$pattern])
                    ->orWhereHas('brand', static function ($b) use ($pattern): void {
                        $b->whereRaw('LOWER(name) LIKE ?', [$pattern]);
                    });
            });
        }

        $effectivePerPage = $canDragReorder ? max($perPage, 100) : $perPage;
        $variants = $query->paginate($effectivePerPage)->withQueryString();
        if ($canDragReorder && $variants->lastPage() > 1) {
            $canDragReorder = false;
        }

        return view('admin.product-variants.index', [
            'variants' => $variants,
            'brands' => $brands,
            'collections' => $collections,
            'selectedBrandId' => $brandId > 0 ? $brandId : null,
            'selectedCollectionId' => $collectionId > 0 ? $collectionId : null,
            'selectedImageStatus' => in_array($imageStatus, ['missing', 'present'], true) ? $imageStatus : '',
            'selectedStatus' => in_array($status, ['active', 'inactive'], true) ? $status : '',
            'search' => $search,
            'perPage' => $perPage,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'defaultPerPage' => self::DEFAULT_PER_PAGE,
            'canDragReorder' => $canDragReorder,
            'returnFilters' => $this->extractReturnFilters($request),
        ]);
    }

    public function create(Request $request): View
    {
        $duplicateId = $request->integer('duplicate');
        $duplicateSource = $duplicateId > 0 ? ProductVariant::query()->find($duplicateId) : null;

        if ($duplicateSource instanceof ProductVariant) {
            $variant = $duplicateSource->replicate(['slug', 'circle_image', 'map_image']);
            $variant->slug = null;
            $variant->circle_image = null;
            $variant->map_image = null;
            $variant->sort_order = min(9999, (int) $duplicateSource->sort_order + 1);
            $duplicateSourceLabel = $duplicateSource->translated('name', 'id');
        } else {
            $defaultBrandId = $request->integer('brand_id') ?: Brand::query()->orderBy('sort_order')->value('id');
            $variant = new ProductVariant([
                'brand_id' => $defaultBrandId,
                'color_hex' => '#0c86ad',
                'is_active' => true,
                'sort_order' => 0,
            ]);
            $duplicateSourceLabel = null;
        }

        return view('admin.product-variants.form', [
            'variant' => $variant,
            'duplicateSourceLabel' => $duplicateSourceLabel,
            'brands' => Brand::query()->orderBy('sort_order')->get(),
            'collections' => BrandCollection::query()->with('brand')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'circle_image' => [
                'file' => $request->file('circle_image'),
                'directory' => 'variants/circles',
                'selected' => $request->input('circle_image_selected'),
            ],
            'map_image' => [
                'file' => $request->file('map_image'),
                'directory' => 'variants/maps',
                'profile' => MediaUploader::PROFILE_WIDE,
                'selected' => $request->input('map_image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            ProductVariant::query()->create(array_merge($validated, $paths));
        });

        return redirect()
            ->route('admin.product-variants.index', ['brand_id' => $validated['brand_id']])
            ->with('success', 'Varian produk berhasil ditambahkan.');
    }

    public function edit(Request $request, ProductVariant $productVariant): View
    {
        return view('admin.product-variants.form', [
            'variant' => $productVariant,
            'returnFilters' => $this->extractReturnFilters($request),
            'brands' => Brand::query()->orderBy('sort_order')->get(),
            'collections' => BrandCollection::query()->with('brand')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, ProductVariant $productVariant): RedirectResponse
    {
        $validated = $this->validateData($request, $productVariant);

        MediaUploader::commit([
            'circle_image' => [
                'file' => $request->file('circle_image'),
                'directory' => 'variants/circles',
                'previous' => $productVariant->circle_image,
                'remove' => $request->boolean('remove_circle_image'),
                'selected' => $request->input('circle_image_selected'),
            ],
            'map_image' => [
                'file' => $request->file('map_image'),
                'directory' => 'variants/maps',
                'previous' => $productVariant->map_image,
                'remove' => $request->boolean('remove_map_image'),
                'selected' => $request->input('map_image_selected'),
                'profile' => MediaUploader::PROFILE_WIDE,
            ],
        ], static function (array $paths) use ($productVariant, $validated): void {
            $productVariant->update(array_merge($validated, $paths));
        });

        $returnFilters = $this->extractReturnFilters($request);
        if ($returnFilters === []) {
            $returnFilters = ['brand_id' => $validated['brand_id']];
        }

        return redirect()
            ->route('admin.product-variants.index', $returnFilters)
            ->with('success', 'Varian produk berhasil diperbarui.');
    }

    /**
     * Extract an allowlisted set of list-filter parameters so saving returns to the same filtered page.
     *
     * @return array<string, string|int>
     */
    private function extractReturnFilters(Request $request): array
    {
        $params = [];

        $brandId = $request->has('return_brand_id')
            ? $request->integer('return_brand_id')
            : $request->integer('brand_id');
        if ($brandId > 0) {
            $params['brand_id'] = $brandId;
        }

        $collectionId = $request->has('return_collection_id')
            ? $request->integer('return_collection_id')
            : $request->integer('collection_id');
        if ($collectionId > 0) {
            $params['collection_id'] = $collectionId;
        }

        $imageStatus = $request->has('return_image_status')
            ? $request->string('return_image_status')->toString()
            : $request->string('image_status')->toString();
        if (in_array($imageStatus, ['missing', 'present'], true)) {
            $params['image_status'] = $imageStatus;
        }

        $status = $request->has('return_status')
            ? $request->string('return_status')->toString()
            : $request->string('status')->toString();
        if (in_array($status, ['active', 'inactive'], true)) {
            $params['status'] = $status;
        }

        $q = trim($request->has('return_q')
            ? $request->string('return_q')->toString()
            : $request->string('q')->toString());
        if ($q !== '') {
            $params['q'] = $q;
        }

        $perPage = $request->has('return_per_page')
            ? $request->integer('return_per_page')
            : $request->integer('per_page');
        if (in_array($perPage, self::PER_PAGE_OPTIONS, true) && $perPage !== self::DEFAULT_PER_PAGE) {
            $params['per_page'] = $perPage;
        }

        $page = $request->has('return_page')
            ? $request->integer('return_page')
            : $request->integer('page');
        if ($page > 1) {
            $params['page'] = $page;
        }

        return $params;
    }

    public function destroy(Request $request, ProductVariant $productVariant): RedirectResponse
    {
        $brandId = $productVariant->brand_id;
        $circleImage = $productVariant->circle_image;
        $mapImage = $productVariant->map_image;
        $productVariant->delete();

        MediaUploader::deleteIfManaged($circleImage);
        MediaUploader::deleteIfManaged($mapImage);

        $returnFilters = $this->extractReturnFilters($request);
        if ($returnFilters === []) {
            $returnFilters = ['brand_id' => $brandId];
        }

        return redirect()
            ->route('admin.product-variants.index', $returnFilters)
            ->with('success', 'Varian produk berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?ProductVariant $variant = null): array
    {
        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($nameId), 0, 120), '-');
        $request->merge(['slug' => $computedSlug]);

        $brandId = $request->integer('brand_id');

        $validated = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'brand_collection_id' => [
                'nullable',
                Rule::exists('brand_collections', 'id')->where(static fn ($q) => $q->where('brand_id', $brandId)),
            ],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('product_variants', 'slug')
                    ->where(static fn ($q) => $q->where('brand_id', $brandId))
                    ->ignore($variant?->id),
            ],
            'name_id' => ['required', 'string', 'max:160'],
            'name_en' => ['nullable', 'string', 'max:160'],
            'color_hex' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color_mode' => ['nullable', Rule::in(ProductVariant::TEXT_COLOR_MODES)],
            'circle_image' => MediaUploader::imageValidationRules(),
            'map_image' => MediaUploader::imageValidationRules(),
            'description_id' => ['nullable', 'string', 'max:4000'],
            'description_en' => ['nullable', 'string', 'max:4000'],
            'taste_notes_id' => ['nullable', 'string', 'max:500'],
            'taste_notes_en' => ['nullable', 'string', 'max:500'],
            'acidity_label_id' => ['nullable', 'string', 'max:120'],
            'acidity_label_en' => ['nullable', 'string', 'max:120'],
            'acidity_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'body_label_id' => ['nullable', 'string', 'max:120'],
            'body_label_en' => ['nullable', 'string', 'max:120'],
            'body_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'roast_level' => ['nullable', 'string', 'max:100'],
            'ingredient_id' => ['nullable', 'string', 'max:255'],
            'ingredient_en' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'brand_id' => (int) $validated['brand_id'],
            'brand_collection_id' => ($validated['brand_collection_id'] ?? null) ?: null,
            'slug' => $validated['slug'],
            'name' => ['id' => $validated['name_id'], 'en' => $validated['name_en'] ?? ''],
            'color_hex' => $validated['color_hex'] ?? null,
            'text_color_mode' => ($validated['text_color_mode'] ?? null) ?: ProductVariant::TEXT_COLOR_AUTO,
            'description' => ['id' => $validated['description_id'] ?? '', 'en' => $validated['description_en'] ?? ''],
            'taste_notes' => ['id' => $validated['taste_notes_id'] ?? '', 'en' => $validated['taste_notes_en'] ?? ''],
            'acidity_label' => ['id' => $validated['acidity_label_id'] ?? '', 'en' => $validated['acidity_label_en'] ?? ''],
            'acidity_score' => isset($validated['acidity_score']) ? round((float) $validated['acidity_score'], 1) : null,
            'body_label' => ['id' => $validated['body_label_id'] ?? '', 'en' => $validated['body_label_en'] ?? ''],
            'body_score' => isset($validated['body_score']) ? round((float) $validated['body_score'], 1) : null,
            'roast_level' => $validated['roast_level'] ?? null,
            'ingredient' => ['id' => $validated['ingredient_id'] ?? '', 'en' => $validated['ingredient_en'] ?? ''],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
