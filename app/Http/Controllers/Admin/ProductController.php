<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Support\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * @var list<int>
     */
    public const array PER_PAGE_OPTIONS = [15, 25, 50, 100];

    private const int DEFAULT_PER_PAGE = 25;

    public function index(Request $request): View
    {
        $brandId = $request->integer('brand_id');
        $variantId = $request->integer('variant_id');
        $imageStatus = $request->string('image_status')->toString();
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());
        $rawPerPage = $request->integer('per_page', self::DEFAULT_PER_PAGE);
        $perPage = in_array($rawPerPage, self::PER_PAGE_OPTIONS, true) ? $rawPerPage : self::DEFAULT_PER_PAGE;

        $brands = Brand::query()->orderBy('sort_order')->orderBy('id')->get();
        $selectedBrand = $brandId > 0 ? $brands->firstWhere('id', $brandId) : null;

        $canDragReorder = $search === ''
            && ! in_array($imageStatus, ['missing', 'present'], true)
            && ! in_array($status, ['active', 'inactive'], true)
            && (
                $variantId > 0
                || ($selectedBrand !== null && $selectedBrand->layout_type !== Brand::LAYOUT_SUPRESSO)
            );

        $query = Product::query()
            ->with(['brand.category', 'category', 'variant', 'productType', 'packagingType', 'grammage']);

        if ($variantId > 0 || ($selectedBrand !== null && $selectedBrand->layout_type !== Brand::LAYOUT_SUPRESSO)) {
            $query->orderBy('sort_order')->orderBy('id');
        } else {
            $query->orderBy('brand_id')
                ->orderBy('product_variant_id')
                ->orderBy('sort_order')
                ->orderBy('id');
        }

        if ($brandId > 0) {
            $query->where('brand_id', $brandId);
        }

        if ($variantId > 0) {
            $query->where('product_variant_id', $variantId);
        }

        if ($imageStatus === 'missing') {
            $query->where(static function ($q): void {
                $q->whereNull('image')->orWhere('image', '');
            });
        } elseif ($imageStatus === 'present') {
            $query->whereNotNull('image')->where('image', '!=', '');
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($search !== '') {
            $tokens = array_values(array_unique(array_filter(
                preg_split('/\s+/u', mb_strtolower($search, 'UTF-8')) ?: [],
                static fn (string $token): bool => $token !== '',
            )));
            $tokens = array_slice($tokens, 0, 5);

            foreach ($tokens as $token) {
                $escaped = addcslashes($token, '%_\\');
                $pattern = '%'.$escaped.'%';
                $query->where(static function ($sub) use ($pattern): void {
                    $sub->whereRaw('LOWER(slug) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(COALESCE(pack_label, \'\')) LIKE ?', [$pattern])
                        ->orWhereHas('variant', static function ($v) use ($pattern): void {
                            $v->whereRaw('LOWER(slug) LIKE ?', [$pattern])
                                ->orWhereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', [$pattern]);
                        })
                        ->orWhereHas('brand', static function ($b) use ($pattern): void {
                            $b->whereRaw('LOWER(name) LIKE ?', [$pattern]);
                        })
                        ->orWhereHas('productType', static function ($t) use ($pattern): void {
                            $t->whereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', [$pattern]);
                        })
                        ->orWhereHas('packagingType', static function ($p) use ($pattern): void {
                            $p->whereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', [$pattern]);
                        })
                        ->orWhereHas('grammage', static function ($g) use ($pattern): void {
                            $g->whereRaw('LOWER(label) LIKE ?', [$pattern])
                                ->orWhereRaw('LOWER(COALESCE(label_en, \'\')) LIKE ?', [$pattern]);
                        });
                });
            }
        }

        $variantsQuery = ProductVariant::query()
            ->with('brand')
            ->orderBy('brand_id')
            ->orderBy('sort_order');
        if ($brandId > 0) {
            $variantsQuery->where('brand_id', $brandId);
        }

        $effectivePerPage = $canDragReorder ? max($perPage, 100) : $perPage;
        $products = $query->paginate($effectivePerPage)->withQueryString();
        if ($canDragReorder && $products->lastPage() > 1) {
            $canDragReorder = false;
        }

        return view('admin.products.index', [
            'products' => $products,
            'brands' => $brands,
            'variants' => $variantsQuery->get(),
            'selectedBrandId' => $brandId > 0 ? $brandId : null,
            'selectedVariantId' => $variantId > 0 ? $variantId : null,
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
        $duplicateSource = $duplicateId > 0
            ? Product::query()->with(['brand', 'variant', 'productType', 'packagingType', 'grammage'])->find($duplicateId)
            : null;

        if ($duplicateSource instanceof Product) {
            $product = $duplicateSource->replicate(['slug', 'image']);
            $product->slug = null;
            $product->image = null;
            $product->sort_order = min(9999, (int) $duplicateSource->sort_order + 1);
            $duplicateSourceLabel = $duplicateSource->displayName('id');
        } else {
            $defaultBrandId = $request->integer('brand_id') ?: Brand::query()->orderBy('sort_order')->value('id');
            $product = new Product([
                'brand_id' => $defaultBrandId,
                'is_active' => true,
                'sort_order' => 0,
            ]);
            $duplicateSourceLabel = null;
        }

        return view('admin.products.form', [
            'product' => $product,
            'duplicateSourceLabel' => $duplicateSourceLabel,
            'categories' => ProductCategory::query()->orderBy('sort_order')->get(),
            'brands' => Brand::query()->orderBy('sort_order')->get(),
            'variants' => ProductVariant::query()->with('brand')->orderBy('brand_id')->orderBy('sort_order')->get(),
            'productTypes' => ProductType::query()->with('category')->orderBy('sort_order')->get(),
            'packagings' => PackagingType::query()->orderBy('sort_order')->get(),
            'grammages' => Grammage::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'products',
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($validated): void {
            Product::query()->create(array_merge($validated, $paths));
        });

        return redirect()
            ->route('admin.products.index', ['brand_id' => $validated['brand_id']])
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Request $request, Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'returnFilters' => $this->extractReturnFilters($request),
            'categories' => ProductCategory::query()->orderBy('sort_order')->get(),
            'brands' => Brand::query()->orderBy('sort_order')->get(),
            'variants' => ProductVariant::query()->with('brand')->orderBy('brand_id')->orderBy('sort_order')->get(),
            'productTypes' => ProductType::query()->with('category')->orderBy('sort_order')->get(),
            'packagings' => PackagingType::query()->orderBy('sort_order')->get(),
            'grammages' => Grammage::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateData($request, $product);

        MediaUploader::commit([
            'image' => [
                'file' => $request->file('image'),
                'directory' => 'products',
                'previous' => $product->image,
                'remove' => $request->boolean('remove_image'),
                'selected' => $request->input('image_selected'),
            ],
        ], static function (array $paths) use ($product, $validated): void {
            $product->update(array_merge($validated, $paths));
        });

        $returnFilters = $this->extractReturnFilters($request);
        if ($returnFilters === []) {
            $returnFilters = ['brand_id' => $validated['brand_id']];
        }

        return redirect()
            ->route('admin.products.index', $returnFilters)
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $brandId = $product->brand_id;
        $imagePath = $product->image;
        $product->delete();
        MediaUploader::deleteIfManaged($imagePath);

        $returnFilters = $this->extractReturnFilters($request);
        if ($returnFilters === []) {
            $returnFilters = ['brand_id' => $brandId];
        }

        return redirect()
            ->route('admin.products.index', $returnFilters)
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Extract an allowlisted set of list-filter parameters so saving returns to the same filtered page.
     *
     * @return array<string, string|int>
     */
    private function extractReturnFilters(Request $request): array
    {
        $params = [];

        $brandId = $request->integer('return_brand_id') ?: $request->integer('brand_id');
        if ($request->has('return_brand_id')) {
            $brandId = $request->integer('return_brand_id');
        }
        if ($brandId > 0) {
            $params['brand_id'] = $brandId;
        }

        $variantId = $request->has('return_variant_id')
            ? $request->integer('return_variant_id')
            : $request->integer('variant_id');
        if ($variantId > 0) {
            $params['variant_id'] = $variantId;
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

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?Product $product = null): array
    {
        $brandId = $request->integer('brand_id');
        $variantId = $request->integer('product_variant_id') ?: null;
        $productTypeId = $request->integer('product_type_id') ?: null;
        $packagingTypeId = $request->integer('packaging_type_id') ?: null;
        $grammageId = $request->integer('grammage_id') ?: null;

        $slugInput = trim($request->string('slug')->toString());
        $nameId = trim($request->string('name_id')->toString());
        $nameEn = trim($request->string('name_en')->toString());

        $slugSource = '';
        if ($slugInput === '') {
            $slugParts = [];
            if ($nameId !== '') {
                $slugParts[] = $nameId;
            } else {
                if ($variantId !== null) {
                    $variant = ProductVariant::query()->find($variantId);
                    if ($variant !== null) {
                        $slugParts[] = $variant->translated('name', 'id');
                    }
                }
                if ($productTypeId !== null) {
                    $type = ProductType::query()->find($productTypeId);
                    if ($type !== null) {
                        $slugParts[] = $type->translated('name', 'id');
                    }
                }
            }
            if ($packagingTypeId !== null) {
                $pack = PackagingType::query()->find($packagingTypeId);
                if ($pack !== null) {
                    $slugParts[] = $pack->translated('name', 'id');
                }
            }
            if ($grammageId !== null) {
                $gram = Grammage::query()->find($grammageId);
                if ($gram !== null) {
                    $slugParts[] = $gram->label;
                }
            }
            $slugSource = implode(' ', array_filter($slugParts));
        }

        $computedSlug = $slugInput !== ''
            ? Str::slug($slugInput)
            : rtrim(Str::substr(Str::slug($slugSource), 0, 160), '-');
        $request->merge(['slug' => $computedSlug]);

        $needsManualName = $variantId === null && $productTypeId === null;

        $validated = $request->validate([
            'brand_id' => ['required', 'exists:brands,id'],
            'product_category_id' => ['nullable', 'exists:product_categories,id'],
            'product_variant_id' => [
                'nullable',
                Rule::exists('product_variants', 'id')->where(static fn ($q) => $q->where('brand_id', $brandId)),
            ],
            'product_type_id' => ['nullable', 'exists:product_types,id'],
            'packaging_type_id' => ['nullable', 'exists:packaging_types,id'],
            'grammage_id' => ['nullable', 'exists:grammages,id'],
            'slug' => [
                'required',
                'string',
                'max:160',
                Rule::unique('products', 'slug')
                    ->where(static fn ($q) => $q->where('brand_id', $brandId))
                    ->ignore($product?->id),
            ],
            'name_id' => [Rule::requiredIf($needsManualName), 'nullable', 'string', 'max:200'],
            'name_en' => ['nullable', 'string', 'max:200'],
            'pack_label_id' => ['nullable', 'string', 'max:160'],
            'pack_label_en' => ['nullable', 'string', 'max:160'],
            'image' => MediaUploader::imageValidationRules(),
            'buy_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $packLabelId = trim((string) ($validated['pack_label_id'] ?? ''));
        $packLabelEn = trim((string) ($validated['pack_label_en'] ?? ''));

        $namePayload = ($nameId !== '' || $nameEn !== '')
            ? ['id' => $nameId, 'en' => $nameEn]
            : null;

        $packLabelPayload = ($packLabelId !== '' || $packLabelEn !== '')
            ? ['id' => $packLabelId, 'en' => $packLabelEn]
            : null;

        return [
            'brand_id' => (int) $validated['brand_id'],
            'product_category_id' => ($validated['product_category_id'] ?? null) ?: null,
            'product_variant_id' => ($validated['product_variant_id'] ?? null) ?: null,
            'product_type_id' => ($validated['product_type_id'] ?? null) ?: null,
            'packaging_type_id' => ($validated['packaging_type_id'] ?? null) ?: null,
            'grammage_id' => ($validated['grammage_id'] ?? null) ?: null,
            'slug' => $validated['slug'],
            'name' => $namePayload,
            'pack_label' => $packLabelPayload,
            'buy_url' => $validated['buy_url'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
