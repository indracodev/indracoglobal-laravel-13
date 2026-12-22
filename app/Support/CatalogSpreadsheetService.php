<?php

namespace App\Support;

use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductType;
use App\Models\ProductVariant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Reader\ODS\Reader as OdsReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use RuntimeException;

class CatalogSpreadsheetService
{
    public const string SHEET_BRANDS = 'Merek';

    public const string SHEET_PRODUCTS = 'SKU Produk';

    public const string SHEET_VARIANTS = 'Varian Produk';

    public const string SHEET_REFERENCE = 'Referensi';

    private const int MAX_ROWS_PER_SHEET = 2000;

    /**
     * @var list<string>
     */
    public const array BRAND_HEADERS = [
        'id',
        'slug',
        'name',
        'product_category_slug',
        'layout_type',
        'description_id',
        'description_en',
        'store_url',
        'sort_order',
        'is_active',
        'has_logo_readonly',
    ];

    /**
     * @var list<string>
     */
    public const array PRODUCT_HEADERS = [
        'id',
        'brand_slug',
        'variant_slug',
        'slug',
        'product_category_slug',
        'product_type_slug',
        'packaging_slug',
        'grammage_slug',
        'name_id',
        'name_en',
        'pack_label_id',
        'pack_label_en',
        'buy_url',
        'sort_order',
        'is_active',
        'has_image_readonly',
    ];

    /**
     * @var list<string>
     */
    public const array VARIANT_HEADERS = [
        'id',
        'brand_slug',
        'collection_slug',
        'slug',
        'name_id',
        'name_en',
        'description_id',
        'description_en',
        'taste_notes_id',
        'taste_notes_en',
        'roast_level',
        'ingredient_id',
        'ingredient_en',
        'acidity_score',
        'body_score',
        'acidity_label_id',
        'acidity_label_en',
        'body_label_id',
        'body_label_en',
        'color_hex',
        'text_color_mode',
        'sort_order',
        'is_active',
        'has_media_readonly',
    ];

    /**
     * Generate a multi-sheet .xlsx workbook of current SKU Products, Product Variants, and Master References.
     * Returns the absolute path to the temporary .xlsx file (caller should delete after sending).
     */
    public static function exportToTempXlsx(): string
    {
        $tempDir = storage_path('framework/cache');
        if (! is_dir($tempDir)) {
            @mkdir($tempDir, 0775, true);
        }

        $tempFile = tempnam($tempDir, 'indraco_catalog_');
        if ($tempFile === false) {
            throw new RuntimeException('Gagal membuat berkas sementara untuk ekspor katalog.');
        }

        $xlsxPath = $tempFile.'.xlsx';
        @unlink($tempFile);

        $writer = new XlsxWriter;
        $writer->openToFile($xlsxPath);

        $headerStyle = (new Style)
            ->withFontBold(true)
            ->withBackgroundColor('EFEFEF');

        // Sheet 1: Merek
        $sheetBrands = $writer->getCurrentSheet();
        $sheetBrands->setName(self::SHEET_BRANDS);
        $writer->addRow(Row::fromValuesWithStyle(self::BRAND_HEADERS, $headerStyle));

        $brands = Brand::query()
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($brands as $brand) {
            $hasLight = $brand->logo_light !== null && $brand->logo_light !== '';
            $hasDark = $brand->logo_dark !== null && $brand->logo_dark !== '';
            $logoSummary = sprintf('Terang:%s | Gelap:%s', $hasLight ? 'YA' : 'BELUM', $hasDark ? 'YA' : 'BELUM');

            $writer->addRow(Row::fromValues([
                (int) $brand->id,
                self::safeCell((string) $brand->slug),
                self::safeCell((string) $brand->name),
                self::safeCell($brand->category?->slug ?? ''),
                self::safeCell((string) ($brand->layout_type ?: Brand::LAYOUT_STANDARD)),
                self::safeCell($brand->rawTranslation('description', 'id')),
                self::safeCell($brand->rawTranslation('description', 'en')),
                self::safeCell((string) ($brand->store_url ?? '')),
                (int) $brand->sort_order,
                $brand->is_active ? 1 : 0,
                $logoSummary,
            ]));
        }

        // Sheet 2: SKU Produk
        $sheetProducts = $writer->addNewSheetAndMakeItCurrent();
        $sheetProducts->setName(self::SHEET_PRODUCTS);
        $writer->addRow(Row::fromValuesWithStyle(self::PRODUCT_HEADERS, $headerStyle));

        $products = Product::query()
            ->with(['brand', 'category', 'variant', 'productType', 'packagingType', 'grammage'])
            ->orderBy('brand_id')
            ->orderBy('product_variant_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($products as $product) {
            $writer->addRow(Row::fromValues([
                (int) $product->id,
                self::safeCell($product->brand?->slug ?? ''),
                self::safeCell($product->variant?->slug ?? ''),
                self::safeCell((string) $product->slug),
                self::safeCell($product->category?->slug ?? ''),
                self::safeCell($product->productType?->slug ?? ''),
                self::safeCell($product->packagingType?->slug ?? ''),
                self::safeCell($product->grammage?->slug ?? ''),
                self::safeCell($product->rawTranslation('name', 'id')),
                self::safeCell($product->rawTranslation('name', 'en')),
                self::safeCell($product->rawTranslation('pack_label', 'id')),
                self::safeCell($product->rawTranslation('pack_label', 'en')),
                self::safeCell((string) ($product->buy_url ?? '')),
                (int) $product->sort_order,
                $product->is_active ? 1 : 0,
                ($product->image !== null && $product->image !== '') ? 'YA' : 'BELUM',
            ]));
        }

        // Sheet 2: Varian Produk
        $sheetVariants = $writer->addNewSheetAndMakeItCurrent();
        $sheetVariants->setName(self::SHEET_VARIANTS);
        $writer->addRow(Row::fromValuesWithStyle(self::VARIANT_HEADERS, $headerStyle));

        $variants = ProductVariant::query()
            ->with(['brand', 'collection'])
            ->orderBy('brand_id')
            ->orderBy('brand_collection_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($variants as $variant) {
            $hasCircle = $variant->circle_image !== null && $variant->circle_image !== '';
            $hasMap = $variant->map_image !== null && $variant->map_image !== '';
            $mediaSummary = $variant->brand?->layout_type === Brand::LAYOUT_SUPRESSO
                ? sprintf('Ikon:%s | Peta:%s', $hasCircle ? 'YA' : 'BELUM', $hasMap ? 'YA' : 'BELUM')
                : ($hasCircle ? 'Ikon:YA' : 'Ikon:BELUM');

            $writer->addRow(Row::fromValues([
                (int) $variant->id,
                self::safeCell($variant->brand?->slug ?? ''),
                self::safeCell($variant->collection?->slug ?? ''),
                self::safeCell((string) $variant->slug),
                self::safeCell($variant->rawTranslation('name', 'id')),
                self::safeCell($variant->rawTranslation('name', 'en')),
                self::safeCell($variant->rawTranslation('description', 'id')),
                self::safeCell($variant->rawTranslation('description', 'en')),
                self::safeCell($variant->rawTranslation('taste_notes', 'id')),
                self::safeCell($variant->rawTranslation('taste_notes', 'en')),
                self::safeCell((string) ($variant->roast_level ?? '')),
                self::safeCell($variant->rawTranslation('ingredient', 'id')),
                self::safeCell($variant->rawTranslation('ingredient', 'en')),
                $variant->acidity_score !== null ? (float) $variant->acidity_score : '',
                $variant->body_score !== null ? (float) $variant->body_score : '',
                self::safeCell($variant->rawTranslation('acidity_label', 'id')),
                self::safeCell($variant->rawTranslation('acidity_label', 'en')),
                self::safeCell($variant->rawTranslation('body_label', 'id')),
                self::safeCell($variant->rawTranslation('body_label', 'en')),
                self::safeCell((string) ($variant->color_hex ?? '')),
                self::safeCell((string) ($variant->text_color_mode ?: ProductVariant::TEXT_COLOR_AUTO)),
                (int) $variant->sort_order,
                $variant->is_active ? 1 : 0,
                $mediaSummary,
            ]));
        }

        // Sheet 3: Referensi (Baca-Saja)
        $sheetRef = $writer->addNewSheetAndMakeItCurrent();
        $sheetRef->setName(self::SHEET_REFERENCE);
        $writer->addRow(Row::fromValuesWithStyle(['Kelompok', 'Kode / Slug Valid', 'Keterangan', 'Catatan'], $headerStyle));

        $writer->addRow(Row::fromValues(['ATURAN', 'id (kosong)', 'Tambah data baru', 'Kosongkan kolom id untuk menambah baris baru; isi id untuk memperbarui data lama.']));
        $writer->addRow(Row::fromValues(['ATURAN', 'is_active', '1 = Aktif, 0 = Nonaktif', 'Menghapus baris di Excel tidak menghapus data di web. Gunakan 0 untuk menyembunyikan.']));
        $writer->addRow(Row::fromValues(['ATURAN', 'layout_type', 'standard | supresso', 'Opsi tata letak halaman pada sheet Merek.']));
        $writer->addRow(Row::fromValues(['ATURAN', 'text_color_mode', 'auto | light | dark', 'Opsi warna teks latar varian Supresso.']));
        $writer->addRow(Row::fromValues(['ATURAN', 'Gambar', 'Aman (tidak disentuh)', 'Kolom *_readonly hanya informasi dan diabaikan saat impor (logo, thumbnail, foto, ikon, peta tetap aman).']));

        foreach (Brand::query()->orderBy('sort_order')->orderBy('id')->get() as $brand) {
            $writer->addRow(Row::fromValues([
                'brand_slug',
                self::safeCell($brand->slug),
                self::safeCell($brand->name),
                sprintf('Tata letak: %s | Status: %s', $brand->layout_type, $brand->is_active ? 'Aktif' : 'Nonaktif'),
            ]));
        }

        foreach (BrandCollection::query()->with('brand')->orderBy('brand_id')->orderBy('sort_order')->orderBy('id')->get() as $collection) {
            $writer->addRow(Row::fromValues([
                'collection_slug',
                self::safeCell($collection->slug),
                self::safeCell($collection->translated('name', 'id')),
                'Merek: '.($collection->brand?->slug ?? '-'),
            ]));
        }

        foreach (ProductCategory::query()->orderBy('sort_order')->orderBy('id')->get() as $cat) {
            $writer->addRow(Row::fromValues([
                'product_category_slug',
                self::safeCell($cat->slug),
                self::safeCell($cat->translated('name', 'id')),
                self::safeCell($cat->rawTranslation('name', 'en')),
            ]));
        }

        foreach (ProductType::query()->orderBy('sort_order')->orderBy('id')->get() as $type) {
            $writer->addRow(Row::fromValues([
                'product_type_slug',
                self::safeCell($type->slug),
                self::safeCell($type->translated('name', 'id')),
                self::safeCell($type->rawTranslation('name', 'en')),
            ]));
        }

        foreach (PackagingType::query()->orderBy('sort_order')->orderBy('id')->get() as $pack) {
            $writer->addRow(Row::fromValues([
                'packaging_slug',
                self::safeCell($pack->slug),
                self::safeCell($pack->translated('name', 'id')),
                self::safeCell($pack->rawTranslation('name', 'en')),
            ]));
        }

        foreach (Grammage::query()->orderBy('sort_order')->orderBy('id')->get() as $gram) {
            $writer->addRow(Row::fromValues([
                'grammage_slug',
                self::safeCell($gram->slug),
                self::safeCell($gram->label),
                self::safeCell((string) ($gram->label_en ?? '')),
            ]));
        }

        $writer->close();

        return $xlsxPath;
    }

    /**
     * Parse and dry-run validate an uploaded .xlsx or .ods file without modifying the database.
     *
     * @return array{
     *   sheets_found: list<string>,
     *   brands: array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int},
     *   variants: array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int},
     *   products: array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int},
     *   errors: list<array{sheet: string, row: int, message: string}>
     * }
     */
    public static function previewImport(string $filePath, string $extension): array
    {
        $ext = strtolower(trim($extension));
        $reader = match ($ext) {
            'xlsx' => new XlsxReader,
            'ods' => new OdsReader,
            default => throw new RuntimeException('Format berkas tidak didukung. Gunakan berkas .xlsx atau .ods.'),
        };

        $rawSheets = [];
        $reader->open($filePath);

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $sheetName = trim($sheet->getName());
                if (! in_array($sheetName, [self::SHEET_BRANDS, self::SHEET_VARIANTS, self::SHEET_PRODUCTS], true)) {
                    continue;
                }

                $rows = [];
                $rowNum = 0;
                foreach ($sheet->getRowIterator() as $row) {
                    $rowNum++;
                    if ($rowNum > self::MAX_ROWS_PER_SHEET + 1) {
                        return [
                            'sheets_found' => array_keys($rawSheets),
                            'brands' => ['create' => [], 'update' => [], 'unchanged' => 0],
                            'variants' => ['create' => [], 'update' => [], 'unchanged' => 0],
                            'products' => ['create' => [], 'update' => [], 'unchanged' => 0],
                            'errors' => [[
                                'sheet' => $sheetName,
                                'row' => $rowNum,
                                'message' => 'Jumlah baris melebihi batas maksimal ('.self::MAX_ROWS_PER_SHEET.' baris per sheet).',
                            ]],
                        ];
                    }
                    $rows[$rowNum] = $row->toArray();
                }

                $rawSheets[$sheetName] = $rows;
            }
        } finally {
            $reader->close();
        }

        $errors = [];
        if ($rawSheets === []) {
            $errors[] = [
                'sheet' => 'Workbook',
                'row' => 1,
                'message' => 'Tidak ditemukan sheet "'.self::SHEET_BRANDS.'", "'.self::SHEET_PRODUCTS.'", atau "'.self::SHEET_VARIANTS.'". Pastikan memakai berkas hasil unduhan sistem.',
            ];

            return [
                'sheets_found' => [],
                'brands' => ['create' => [], 'update' => [], 'unchanged' => 0],
                'variants' => ['create' => [], 'update' => [], 'unchanged' => 0],
                'products' => ['create' => [], 'update' => [], 'unchanged' => 0],
                'errors' => $errors,
            ];
        }

        // Siapkan lookup master dari database
        $existingBrandsById = Brand::query()->get()->keyBy('id');
        $brandsBySlug = $existingBrandsById->keyBy('slug');
        $collectionsByBrandAndSlug = [];
        foreach (BrandCollection::query()->get() as $col) {
            $collectionsByBrandAndSlug[$col->brand_id.':'.$col->slug] = $col;
        }
        $categoriesBySlug = ProductCategory::query()->get()->keyBy('slug');
        $typesBySlug = ProductType::query()->get()->keyBy('slug');
        $packagingsBySlug = PackagingType::query()->get()->keyBy('slug');
        $grammagesBySlug = Grammage::query()->get()->keyBy('slug');

        $existingVariantsById = ProductVariant::query()->get()->keyBy('id');
        $existingVariantsByKey = [];
        foreach ($existingVariantsById as $v) {
            $existingVariantsByKey[$v->brand_id.':'.$v->slug] = $v;
        }

        $existingProductsById = Product::query()->get()->keyBy('id');
        $existingProductsByKey = [];
        foreach ($existingProductsById as $p) {
            $existingProductsByKey[$p->brand_id.':'.$p->slug] = $p;
        }

        // Lacak merek & varian (lama + baru) agar sheet berikutnya di file yang sama dapat mereferensikannya
        $plannedBrandsBySlug = [];
        foreach ($brandsBySlug as $bSlug => $bModel) {
            $plannedBrandsBySlug[$bSlug] = ['id' => (int) $bModel->id, 'name' => (string) $bModel->name];
        }

        $brandResult = ['create' => [], 'update' => [], 'unchanged' => 0];
        if (isset($rawSheets[self::SHEET_BRANDS])) {
            $brandResult = self::parseBrandsSheet(
                $rawSheets[self::SHEET_BRANDS],
                $categoriesBySlug,
                $existingBrandsById,
                $brandsBySlug,
                $plannedBrandsBySlug,
                $errors,
            );
        }

        $plannedVariantSlugs = [];
        foreach ($existingVariantsByKey as $k => $v) {
            $bSlug = $existingBrandsById->get($v->brand_id)?->slug;
            if (is_string($bSlug) && $bSlug !== '') {
                $plannedVariantSlugs[$bSlug.':'.$v->slug] = (int) $v->id;
            }
        }

        $variantResult = ['create' => [], 'update' => [], 'unchanged' => 0];
        if (isset($rawSheets[self::SHEET_VARIANTS])) {
            $variantResult = self::parseVariantsSheet(
                $rawSheets[self::SHEET_VARIANTS],
                $plannedBrandsBySlug,
                $collectionsByBrandAndSlug,
                $existingVariantsById,
                $existingVariantsByKey,
                $plannedVariantSlugs,
                $errors,
            );
        }

        $productResult = ['create' => [], 'update' => [], 'unchanged' => 0];
        if (isset($rawSheets[self::SHEET_PRODUCTS])) {
            $productResult = self::parseProductsSheet(
                $rawSheets[self::SHEET_PRODUCTS],
                $plannedBrandsBySlug,
                $categoriesBySlug,
                $typesBySlug,
                $packagingsBySlug,
                $grammagesBySlug,
                $plannedVariantSlugs,
                $existingProductsById,
                $existingProductsByKey,
                $errors,
            );
        }

        return [
            'sheets_found' => array_keys($rawSheets),
            'brands' => $brandResult,
            'variants' => $variantResult,
            'products' => $productResult,
            'errors' => $errors,
        ];
    }

    /**
     * Atomically apply a validated preview payload inside a single DB transaction (never touches image columns).
     *
     * @param  array{
     *   brands?: array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int},
     *   variants: array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int},
     *   products: array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int},
     *   errors: list<array{sheet: string, row: int, message: string}>
     * }  $preview
     * @return array{brands_created: int, brands_updated: int, variants_created: int, variants_updated: int, products_created: int, products_updated: int}
     */
    public static function commitPreview(array $preview): array
    {
        if (($preview['errors'] ?? []) !== []) {
            throw new RuntimeException('Pratinjau masih mengandung kesalahan validasi dan tidak dapat diterapkan.');
        }

        $counts = [
            'brands_created' => 0,
            'brands_updated' => 0,
            'variants_created' => 0,
            'variants_updated' => 0,
            'products_created' => 0,
            'products_updated' => 0,
        ];

        DB::transaction(static function () use ($preview, &$counts): void {
            // 1. Buat / perbarui Merek terlebih dahulu (tidak menyentuh logo_light, logo_dark, mega_menu_thumbnails)
            foreach ($preview['brands']['create'] ?? [] as $item) {
                Brand::query()->create(array_merge($item['payload'], [
                    'mega_menu_thumbnails' => [null, null, null],
                ]));
                $counts['brands_created']++;
            }

            foreach ($preview['brands']['update'] ?? [] as $item) {
                $brand = Brand::query()->find($item['id']);
                if ($brand instanceof Brand) {
                    $brand->update($item['payload']);
                    $counts['brands_updated']++;
                }
            }

            $brandIdBySlug = Brand::query()->pluck('id', 'slug')->all();

            // 2. Buat / perbarui Varian Produk
            foreach ($preview['variants']['create'] ?? [] as $item) {
                $payload = $item['payload'];
                if ($payload['brand_id'] === null && ! empty($item['brand_slug'])) {
                    $payload['brand_id'] = (int) ($brandIdBySlug[$item['brand_slug']] ?? 0);
                }
                ProductVariant::query()->create($payload);
                $counts['variants_created']++;
            }

            foreach ($preview['variants']['update'] ?? [] as $item) {
                $variant = ProductVariant::query()->find($item['id']);
                if ($variant instanceof ProductVariant) {
                    $payload = $item['payload'];
                    if ($payload['brand_id'] === null && ! empty($item['brand_slug'])) {
                        $payload['brand_id'] = (int) ($brandIdBySlug[$item['brand_slug']] ?? 0);
                    }
                    $variant->update($payload);
                    $counts['variants_updated']++;
                }
            }

            // 3. Bangun ulang peta variant_id terbaru agar SKU baru bisa mengacu varian yang baru saja dibuat
            $brandSlugById = array_flip($brandIdBySlug);
            $variantIdByKey = [];
            foreach (ProductVariant::query()->get(['id', 'brand_id', 'slug']) as $v) {
                $bSlug = $brandSlugById[$v->brand_id] ?? null;
                if (is_string($bSlug)) {
                    $variantIdByKey[$bSlug.':'.$v->slug] = (int) $v->id;
                }
            }

            // 4. Buat / perbarui SKU Produk (tidak menyentuh kolom image)
            foreach ($preview['products']['create'] ?? [] as $item) {
                $payload = $item['payload'];
                if ($payload['brand_id'] === null && ! empty($item['brand_slug'])) {
                    $payload['brand_id'] = (int) ($brandIdBySlug[$item['brand_slug']] ?? 0);
                }
                if ($payload['product_variant_id'] === null && ! empty($item['variant_key'])) {
                    $payload['product_variant_id'] = $variantIdByKey[$item['variant_key']] ?? null;
                }
                Product::query()->create($payload);
                $counts['products_created']++;
            }

            foreach ($preview['products']['update'] ?? [] as $item) {
                $product = Product::query()->find($item['id']);
                if ($product instanceof Product) {
                    $payload = $item['payload'];
                    if ($payload['brand_id'] === null && ! empty($item['brand_slug'])) {
                        $payload['brand_id'] = (int) ($brandIdBySlug[$item['brand_slug']] ?? 0);
                    }
                    if ($payload['product_variant_id'] === null && ! empty($item['variant_key'])) {
                        $payload['product_variant_id'] = $variantIdByKey[$item['variant_key']] ?? null;
                    }
                    $product->update($payload);
                    $counts['products_updated']++;
                }
            }
        });

        SiteData::clearCache();

        return $counts;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @param  Collection<string, ProductCategory>  $categoriesBySlug
     * @param  Collection<int, Brand>  $existingBrandsById
     * @param  Collection<string, Brand>  $brandsBySlug
     * @param  array<string, array{id: ?int, name: string}>  $plannedBrandsBySlug
     * @param  list<array{sheet: string, row: int, message: string}>  $errors
     * @return array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int}
     */
    private static function parseBrandsSheet(
        array $rows,
        $categoriesBySlug,
        $existingBrandsById,
        $brandsBySlug,
        array &$plannedBrandsBySlug,
        array &$errors,
    ): array {
        $result = ['create' => [], 'update' => [], 'unchanged' => 0];
        if ($rows === []) {
            return $result;
        }

        $headerMap = self::mapHeaders($rows[1] ?? []);
        foreach (['name'] as $requiredCol) {
            if (! isset($headerMap[$requiredCol])) {
                $errors[] = [
                    'sheet' => self::SHEET_BRANDS,
                    'row' => 1,
                    'message' => "Kolom wajib \"{$requiredCol}\" tidak ditemukan pada baris judul.",
                ];

                return $result;
            }
        }

        $seenSlugsInFile = [];

        foreach ($rows as $rowNum => $cells) {
            if ($rowNum === 1 || self::isRowBlank($cells)) {
                continue;
            }

            $idRaw = self::cellString($cells, $headerMap, 'id');
            $slugRaw = self::cellString($cells, $headerMap, 'slug');
            $name = self::cellString($cells, $headerMap, 'name');
            $categorySlug = self::cellString($cells, $headerMap, 'product_category_slug');
            $layoutType = strtolower(self::cellString($cells, $headerMap, 'layout_type'));
            $descId = self::cellString($cells, $headerMap, 'description_id');
            $descEn = self::cellString($cells, $headerMap, 'description_en');
            $storeUrl = self::cellString($cells, $headerMap, 'store_url');

            if ($name === '') {
                $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => 'Kolom name wajib diisi.'];

                continue;
            }

            $slug = $slugRaw !== '' ? Str::slug($slugRaw) : rtrim(Str::substr(Str::slug($name), 0, 120), '-');
            if ($slug === '') {
                $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => 'Slug merek tidak valid atau kosong.'];

                continue;
            }

            $categoryId = null;
            if ($categorySlug !== '') {
                $cat = $categoriesBySlug->get($categorySlug);
                if (! $cat instanceof ProductCategory) {
                    $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "product_category_slug \"{$categorySlug}\" tidak ditemukan."];

                    continue;
                }
                $categoryId = $cat->id;
            }

            if ($layoutType === '') {
                $layoutType = Brand::LAYOUT_STANDARD;
            } elseif (! in_array($layoutType, [Brand::LAYOUT_STANDARD, Brand::LAYOUT_SUPRESSO], true)) {
                $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "layout_type \"{$layoutType}\" tidak valid (gunakan: standard atau supresso)."];

                continue;
            }

            if ($storeUrl !== '' && (filter_var($storeUrl, FILTER_VALIDATE_URL) === false || preg_match('/^https?:\/\//i', $storeUrl) !== 1)) {
                $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "Format store_url \"{$storeUrl}\" tidak valid (harus diawali http:// atau https://)."];

                continue;
            }

            $existing = null;
            if ($idRaw !== '') {
                if (! ctype_digit($idRaw)) {
                    $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "Kolom id \"{$idRaw}\" harus berupa angka bulat."];

                    continue;
                }
                $existing = $existingBrandsById->get((int) $idRaw);
                if (! $existing instanceof Brand) {
                    $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "Merek dengan id={$idRaw} tidak ditemukan di database."];

                    continue;
                }
            } elseif ($brandsBySlug->has($slug)) {
                $existing = $brandsBySlug->get($slug);
            }

            if (isset($seenSlugsInFile[$slug])) {
                $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "Duplikat slug merek \"{$slug}\" dalam file."];

                continue;
            }
            $seenSlugsInFile[$slug] = true;

            $conflict = $brandsBySlug->get($slug);
            if ($conflict instanceof Brand && ($existing === null || $conflict->id !== $existing->id)) {
                $errors[] = ['sheet' => self::SHEET_BRANDS, 'row' => $rowNum, 'message' => "Slug \"{$slug}\" sudah dipakai oleh merek lain."];

                continue;
            }

            $sortOrder = self::parseSortOrder(self::cellString($cells, $headerMap, 'sort_order'), self::SHEET_BRANDS, $rowNum, $errors);
            $isActive = self::parseBoolFlag(self::cellString($cells, $headerMap, 'is_active'), true, self::SHEET_BRANDS, $rowNum, $errors);
            if ($sortOrder === null || $isActive === null) {
                continue;
            }

            $payload = [
                'product_category_id' => $categoryId,
                'slug' => $slug,
                'name' => $name,
                'layout_type' => $layoutType,
                'description' => ['id' => $descId, 'en' => $descEn],
                'store_url' => $storeUrl !== '' ? $storeUrl : null,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ];

            $plannedBrandsBySlug[$slug] = [
                'id' => $existing instanceof Brand ? (int) $existing->id : null,
                'name' => $name,
            ];

            if ($existing === null) {
                $result['create'][] = [
                    'row' => $rowNum,
                    'slug' => $slug,
                    'label' => $name,
                    'payload' => $payload,
                ];
            } else {
                $changedFields = self::diffBrand($existing, $payload);
                if ($changedFields === []) {
                    $result['unchanged']++;
                } else {
                    $result['update'][] = [
                        'id' => $existing->id,
                        'row' => $rowNum,
                        'slug' => $slug,
                        'label' => $name,
                        'changed' => $changedFields,
                        'payload' => $payload,
                    ];
                }
            }
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    private static function diffBrand(Brand $existing, array $payload): array
    {
        $changed = [];
        if ($existing->product_category_id !== $payload['product_category_id']) {
            $changed[] = 'product_category_slug';
        }
        if ((string) $existing->slug !== (string) $payload['slug']) {
            $changed[] = 'slug';
        }
        if ((string) $existing->name !== (string) $payload['name']) {
            $changed[] = 'name';
        }
        if ((string) ($existing->layout_type ?: Brand::LAYOUT_STANDARD) !== (string) $payload['layout_type']) {
            $changed[] = 'layout_type';
        }
        if ($existing->rawTranslation('description', 'id') !== (string) ($payload['description']['id'] ?? '')) {
            $changed[] = 'description_id';
        }
        if ($existing->rawTranslation('description', 'en') !== (string) ($payload['description']['en'] ?? '')) {
            $changed[] = 'description_en';
        }
        if ((string) ($existing->store_url ?? '') !== (string) ($payload['store_url'] ?? '')) {
            $changed[] = 'store_url';
        }
        if ((int) $existing->sort_order !== (int) $payload['sort_order']) {
            $changed[] = 'sort_order';
        }
        if ((bool) $existing->is_active !== (bool) $payload['is_active']) {
            $changed[] = 'is_active';
        }

        return $changed;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @param  array<string, array{id: ?int, name: string}>  $plannedBrandsBySlug
     * @param  array<string, BrandCollection>  $collectionsByBrandAndSlug
     * @param  Collection<int, ProductVariant>  $existingVariantsById
     * @param  array<string, ProductVariant>  $existingVariantsByKey
     * @param  array<string, int|null>  $plannedVariantSlugs
     * @param  list<array{sheet: string, row: int, message: string}>  $errors
     * @return array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int}
     */
    private static function parseVariantsSheet(
        array $rows,
        array $plannedBrandsBySlug,
        array $collectionsByBrandAndSlug,
        $existingVariantsById,
        array $existingVariantsByKey,
        array &$plannedVariantSlugs,
        array &$errors,
    ): array {
        $result = ['create' => [], 'update' => [], 'unchanged' => 0];
        if ($rows === []) {
            return $result;
        }

        $headerMap = self::mapHeaders($rows[1] ?? []);
        foreach (['brand_slug', 'name_id'] as $requiredCol) {
            if (! isset($headerMap[$requiredCol])) {
                $errors[] = [
                    'sheet' => self::SHEET_VARIANTS,
                    'row' => 1,
                    'message' => "Kolom wajib \"{$requiredCol}\" tidak ditemukan pada baris judul.",
                ];

                return $result;
            }
        }

        $seenKeysInFile = [];

        foreach ($rows as $rowNum => $cells) {
            if ($rowNum === 1 || self::isRowBlank($cells)) {
                continue;
            }

            $idRaw = self::cellString($cells, $headerMap, 'id');
            $brandSlug = self::cellString($cells, $headerMap, 'brand_slug');
            $collectionSlug = self::cellString($cells, $headerMap, 'collection_slug');
            $slugRaw = self::cellString($cells, $headerMap, 'slug');
            $nameId = self::cellString($cells, $headerMap, 'name_id');
            $nameEn = self::cellString($cells, $headerMap, 'name_en');

            $brandInfo = $plannedBrandsBySlug[$brandSlug] ?? null;
            if (! is_array($brandInfo)) {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "brand_slug \"{$brandSlug}\" tidak ditemukan di daftar Merek."];

                continue;
            }
            $brandId = $brandInfo['id'];
            $brandName = $brandInfo['name'];

            if ($nameId === '') {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => 'Kolom name_id wajib diisi.'];

                continue;
            }

            $collectionId = null;
            if ($collectionSlug !== '') {
                $col = $brandId !== null ? ($collectionsByBrandAndSlug[$brandId.':'.$collectionSlug] ?? null) : null;
                if (! $col instanceof BrandCollection) {
                    $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "collection_slug \"{$collectionSlug}\" tidak ditemukan pada merek \"{$brandSlug}\"."];

                    continue;
                }
                $collectionId = $col->id;
            }

            $slug = $slugRaw !== '' ? Str::slug($slugRaw) : rtrim(Str::substr(Str::slug($nameId), 0, 140), '-');
            if ($slug === '') {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => 'Slug varian tidak valid atau kosong.'];

                continue;
            }

            $existing = null;
            if ($idRaw !== '') {
                if (! ctype_digit($idRaw)) {
                    $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "Kolom id \"{$idRaw}\" harus berupa angka bulat."];

                    continue;
                }
                $existing = $existingVariantsById->get((int) $idRaw);
                if (! $existing instanceof ProductVariant) {
                    $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "Varian dengan id={$idRaw} tidak ditemukan di database."];

                    continue;
                }
            } elseif ($brandId !== null && isset($existingVariantsByKey[$brandId.':'.$slug])) {
                $existing = $existingVariantsByKey[$brandId.':'.$slug];
            }

            $fileKey = $brandSlug.':'.$slug;
            if (isset($seenKeysInFile[$fileKey])) {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "Duplikat kombinasi brand_slug + slug (\"{$brandSlug}\" / \"{$slug}\") dalam file."];

                continue;
            }
            $seenKeysInFile[$fileKey] = true;

            if ($brandId !== null && isset($existingVariantsByKey[$brandId.':'.$slug]) && ($existing === null || $existingVariantsByKey[$brandId.':'.$slug]->id !== $existing->id)) {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "Slug \"{$slug}\" sudah dipakai oleh varian lain pada merek \"{$brandSlug}\"."];

                continue;
            }

            $colorHex = self::cellString($cells, $headerMap, 'color_hex');
            if ($colorHex !== '' && preg_match('/^#[0-9A-Fa-f]{6}$/', $colorHex) !== 1) {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "Format color_hex \"{$colorHex}\" harus berupa #RRGGBB (contoh: #0C86AD)."];

                continue;
            }

            $textColorMode = strtolower(self::cellString($cells, $headerMap, 'text_color_mode'));
            if ($textColorMode === '') {
                $textColorMode = ProductVariant::TEXT_COLOR_AUTO;
            } elseif (! in_array($textColorMode, ProductVariant::TEXT_COLOR_MODES, true)) {
                $errors[] = ['sheet' => self::SHEET_VARIANTS, 'row' => $rowNum, 'message' => "text_color_mode \"{$textColorMode}\" tidak valid (gunakan: auto, light, atau dark)."];

                continue;
            }

            $acidityScore = self::parseOptionalScore(self::cellString($cells, $headerMap, 'acidity_score'), 'acidity_score', self::SHEET_VARIANTS, $rowNum, $errors);
            $bodyScore = self::parseOptionalScore(self::cellString($cells, $headerMap, 'body_score'), 'body_score', self::SHEET_VARIANTS, $rowNum, $errors);
            if ($acidityScore === false || $bodyScore === false) {
                continue;
            }

            $sortOrder = self::parseSortOrder(self::cellString($cells, $headerMap, 'sort_order'), self::SHEET_VARIANTS, $rowNum, $errors);
            $isActive = self::parseBoolFlag(self::cellString($cells, $headerMap, 'is_active'), true, self::SHEET_VARIANTS, $rowNum, $errors);
            if ($sortOrder === null || $isActive === null) {
                continue;
            }

            $payload = [
                'brand_id' => $brandId,
                'brand_collection_id' => $collectionId,
                'slug' => $slug,
                'name' => ['id' => $nameId, 'en' => $nameEn],
                'description' => [
                    'id' => self::cellString($cells, $headerMap, 'description_id'),
                    'en' => self::cellString($cells, $headerMap, 'description_en'),
                ],
                'taste_notes' => [
                    'id' => self::cellString($cells, $headerMap, 'taste_notes_id'),
                    'en' => self::cellString($cells, $headerMap, 'taste_notes_en'),
                ],
                'roast_level' => self::nullableString(self::cellString($cells, $headerMap, 'roast_level')),
                'ingredient' => [
                    'id' => self::cellString($cells, $headerMap, 'ingredient_id'),
                    'en' => self::cellString($cells, $headerMap, 'ingredient_en'),
                ],
                'acidity_score' => $acidityScore,
                'body_score' => $bodyScore,
                'acidity_label' => [
                    'id' => self::cellString($cells, $headerMap, 'acidity_label_id'),
                    'en' => self::cellString($cells, $headerMap, 'acidity_label_en'),
                ],
                'body_label' => [
                    'id' => self::cellString($cells, $headerMap, 'body_label_id'),
                    'en' => self::cellString($cells, $headerMap, 'body_label_en'),
                ],
                'color_hex' => $colorHex !== '' ? $colorHex : null,
                'text_color_mode' => $textColorMode,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ];

            $plannedVariantSlugs[$fileKey] = $existing?->id;

            if ($existing === null) {
                $result['create'][] = [
                    'row' => $rowNum,
                    'brand' => $brandName,
                    'brand_slug' => $brandSlug,
                    'slug' => $slug,
                    'label' => $nameId,
                    'payload' => $payload,
                ];
            } else {
                $changedFields = self::diffVariant($existing, $payload);
                if ($changedFields === []) {
                    $result['unchanged']++;
                } else {
                    $result['update'][] = [
                        'id' => $existing->id,
                        'row' => $rowNum,
                        'brand' => $brandName,
                        'brand_slug' => $brandSlug,
                        'slug' => $slug,
                        'label' => $nameId,
                        'changed' => $changedFields,
                        'payload' => $payload,
                    ];
                }
            }
        }

        return $result;
    }

    /**
     * @param  array<int, array<int, mixed>>  $rows
     * @param  array<string, array{id: ?int, name: string}>  $plannedBrandsBySlug
     * @param  Collection<string, ProductCategory>  $categoriesBySlug
     * @param  Collection<string, ProductType>  $typesBySlug
     * @param  Collection<string, PackagingType>  $packagingsBySlug
     * @param  Collection<string, Grammage>  $grammagesBySlug
     * @param  array<string, int|null>  $plannedVariantSlugs
     * @param  Collection<int, Product>  $existingProductsById
     * @param  array<string, Product>  $existingProductsByKey
     * @param  list<array{sheet: string, row: int, message: string}>  $errors
     * @return array{create: list<array<string, mixed>>, update: list<array<string, mixed>>, unchanged: int}
     */
    private static function parseProductsSheet(
        array $rows,
        array $plannedBrandsBySlug,
        $categoriesBySlug,
        $typesBySlug,
        $packagingsBySlug,
        $grammagesBySlug,
        array $plannedVariantSlugs,
        $existingProductsById,
        array $existingProductsByKey,
        array &$errors,
    ): array {
        $result = ['create' => [], 'update' => [], 'unchanged' => 0];
        if ($rows === []) {
            return $result;
        }

        $headerMap = self::mapHeaders($rows[1] ?? []);
        foreach (['brand_slug', 'slug'] as $requiredCol) {
            if (! isset($headerMap[$requiredCol])) {
                $errors[] = [
                    'sheet' => self::SHEET_PRODUCTS,
                    'row' => 1,
                    'message' => "Kolom wajib \"{$requiredCol}\" tidak ditemukan pada baris judul.",
                ];

                return $result;
            }
        }

        $seenKeysInFile = [];

        foreach ($rows as $rowNum => $cells) {
            if ($rowNum === 1 || self::isRowBlank($cells)) {
                continue;
            }

            $idRaw = self::cellString($cells, $headerMap, 'id');
            $brandSlug = self::cellString($cells, $headerMap, 'brand_slug');
            $variantSlug = self::cellString($cells, $headerMap, 'variant_slug');
            $slugRaw = self::cellString($cells, $headerMap, 'slug');
            $categorySlug = self::cellString($cells, $headerMap, 'product_category_slug');
            $typeSlug = self::cellString($cells, $headerMap, 'product_type_slug');
            $packagingSlug = self::cellString($cells, $headerMap, 'packaging_slug');
            $grammageSlug = self::cellString($cells, $headerMap, 'grammage_slug');
            $nameId = self::cellString($cells, $headerMap, 'name_id');
            $nameEn = self::cellString($cells, $headerMap, 'name_en');
            $packLabelId = self::cellString($cells, $headerMap, 'pack_label_id');
            $packLabelEn = self::cellString($cells, $headerMap, 'pack_label_en');
            $buyUrl = self::cellString($cells, $headerMap, 'buy_url');

            $brandInfo = $plannedBrandsBySlug[$brandSlug] ?? null;
            if (! is_array($brandInfo)) {
                $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "brand_slug \"{$brandSlug}\" tidak ditemukan di daftar Merek."];

                continue;
            }
            $brandId = $brandInfo['id'];
            $brandName = $brandInfo['name'];

            $variantId = null;
            $variantKey = null;
            if ($variantSlug !== '') {
                $vKey = $brandSlug.':'.$variantSlug;
                if (! array_key_exists($vKey, $plannedVariantSlugs)) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "variant_slug \"{$variantSlug}\" tidak ditemukan pada merek \"{$brandSlug}\"."];

                    continue;
                }
                $variantId = $plannedVariantSlugs[$vKey];
                $variantKey = $vKey;
            }

            $categoryId = null;
            if ($categorySlug !== '') {
                $cat = $categoriesBySlug->get($categorySlug);
                if (! $cat instanceof ProductCategory) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "product_category_slug \"{$categorySlug}\" tidak ditemukan."];

                    continue;
                }
                $categoryId = $cat->id;
            }

            $typeId = null;
            $typeObj = null;
            if ($typeSlug !== '') {
                $typeObj = $typesBySlug->get($typeSlug);
                if (! $typeObj instanceof ProductType) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "product_type_slug \"{$typeSlug}\" tidak ditemukan."];

                    continue;
                }
                $typeId = $typeObj->id;
            }

            $packagingId = null;
            $packObj = null;
            if ($packagingSlug !== '') {
                $packObj = $packagingsBySlug->get($packagingSlug);
                if (! $packObj instanceof PackagingType) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "packaging_slug \"{$packagingSlug}\" tidak ditemukan."];

                    continue;
                }
                $packagingId = $packObj->id;
            }

            $grammageId = null;
            $gramObj = null;
            if ($grammageSlug !== '') {
                $gramObj = $grammagesBySlug->get($grammageSlug);
                if (! $gramObj instanceof Grammage) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "grammage_slug \"{$grammageSlug}\" tidak ditemukan."];

                    continue;
                }
                $grammageId = $gramObj->id;
            }

            if ($variantSlug === '' && $typeId === null && $nameId === '') {
                $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => 'Isi name_id apabila variant_slug dan product_type_slug keduanya kosong.'];

                continue;
            }

            if ($buyUrl !== '' && (filter_var($buyUrl, FILTER_VALIDATE_URL) === false || preg_match('/^https?:\/\//i', $buyUrl) !== 1)) {
                $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "Format buy_url \"{$buyUrl}\" tidak valid (harus diawali http:// atau https://)."];

                continue;
            }

            $slug = $slugRaw !== ''
                ? Str::slug($slugRaw)
                : rtrim(Str::substr(Str::slug(implode(' ', array_filter([
                    $nameId !== '' ? $nameId : trim($variantSlug.' '.($typeObj?->translated('name', 'id') ?? '')),
                    $packObj?->translated('name', 'id') ?? '',
                    $gramObj?->label ?? '',
                ]))), 0, 160), '-');

            if ($slug === '') {
                $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => 'Slug produk tidak valid atau kosong.'];

                continue;
            }

            $existing = null;
            if ($idRaw !== '') {
                if (! ctype_digit($idRaw)) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "Kolom id \"{$idRaw}\" harus berupa angka bulat."];

                    continue;
                }
                $existing = $existingProductsById->get((int) $idRaw);
                if (! $existing instanceof Product) {
                    $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "Produk dengan id={$idRaw} tidak ditemukan di database."];

                    continue;
                }
            } elseif ($brandId !== null && isset($existingProductsByKey[$brandId.':'.$slug])) {
                $existing = $existingProductsByKey[$brandId.':'.$slug];
            }

            $fileKey = $brandSlug.':'.$slug;
            if (isset($seenKeysInFile[$fileKey])) {
                $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "Duplikat kombinasi brand_slug + slug (\"{$brandSlug}\" / \"{$slug}\") dalam file."];

                continue;
            }
            $seenKeysInFile[$fileKey] = true;

            if ($brandId !== null && isset($existingProductsByKey[$brandId.':'.$slug]) && ($existing === null || $existingProductsByKey[$brandId.':'.$slug]->id !== $existing->id)) {
                $errors[] = ['sheet' => self::SHEET_PRODUCTS, 'row' => $rowNum, 'message' => "Slug \"{$slug}\" sudah dipakai oleh produk lain pada merek \"{$brandSlug}\"."];

                continue;
            }

            $sortOrder = self::parseSortOrder(self::cellString($cells, $headerMap, 'sort_order'), self::SHEET_PRODUCTS, $rowNum, $errors);
            $isActive = self::parseBoolFlag(self::cellString($cells, $headerMap, 'is_active'), true, self::SHEET_PRODUCTS, $rowNum, $errors);
            if ($sortOrder === null || $isActive === null) {
                continue;
            }

            $namePayload = ($nameId !== '' || $nameEn !== '') ? ['id' => $nameId, 'en' => $nameEn] : null;
            $packLabelPayload = ($packLabelId !== '' || $packLabelEn !== '') ? ['id' => $packLabelId, 'en' => $packLabelEn] : null;

            $payload = [
                'brand_id' => $brandId,
                'product_category_id' => $categoryId,
                'product_variant_id' => $variantId,
                'product_type_id' => $typeId,
                'packaging_type_id' => $packagingId,
                'grammage_id' => $grammageId,
                'slug' => $slug,
                'name' => $namePayload,
                'pack_label' => $packLabelPayload,
                'buy_url' => $buyUrl !== '' ? $buyUrl : null,
                'sort_order' => $sortOrder,
                'is_active' => $isActive,
            ];

            $label = $nameId !== '' ? $nameId : $slug;

            if ($existing === null) {
                $result['create'][] = [
                    'row' => $rowNum,
                    'brand' => $brandName,
                    'brand_slug' => $brandSlug,
                    'slug' => $slug,
                    'label' => $label,
                    'variant_key' => $variantKey,
                    'payload' => $payload,
                ];
            } else {
                $changedFields = self::diffProduct($existing, $payload, $variantKey !== null && $variantId === null);
                if ($changedFields === []) {
                    $result['unchanged']++;
                } else {
                    $result['update'][] = [
                        'id' => $existing->id,
                        'row' => $rowNum,
                        'brand' => $brandName,
                        'brand_slug' => $brandSlug,
                        'slug' => $slug,
                        'label' => $label,
                        'variant_key' => $variantKey,
                        'changed' => $changedFields,
                        'payload' => $payload,
                    ];
                }
            }
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    private static function diffVariant(ProductVariant $existing, array $payload): array
    {
        $changed = [];
        if ((int) $existing->brand_id !== (int) $payload['brand_id']) {
            $changed[] = 'brand_slug';
        }
        if ($existing->brand_collection_id !== $payload['brand_collection_id']) {
            $changed[] = 'collection_slug';
        }
        if ((string) $existing->slug !== (string) $payload['slug']) {
            $changed[] = 'slug';
        }
        foreach (['name', 'description', 'taste_notes', 'ingredient', 'acidity_label', 'body_label'] as $trField) {
            if ($existing->rawTranslation($trField, 'id') !== (string) ($payload[$trField]['id'] ?? '')) {
                $changed[] = $trField.'_id';
            }
            if ($existing->rawTranslation($trField, 'en') !== (string) ($payload[$trField]['en'] ?? '')) {
                $changed[] = $trField.'_en';
            }
        }
        if ((string) ($existing->roast_level ?? '') !== (string) ($payload['roast_level'] ?? '')) {
            $changed[] = 'roast_level';
        }
        if (self::normalizeDecimal($existing->acidity_score) !== self::normalizeDecimal($payload['acidity_score'])) {
            $changed[] = 'acidity_score';
        }
        if (self::normalizeDecimal($existing->body_score) !== self::normalizeDecimal($payload['body_score'])) {
            $changed[] = 'body_score';
        }
        if (strtoupper((string) ($existing->color_hex ?? '')) !== strtoupper((string) ($payload['color_hex'] ?? ''))) {
            $changed[] = 'color_hex';
        }
        if ((string) ($existing->text_color_mode ?: ProductVariant::TEXT_COLOR_AUTO) !== (string) $payload['text_color_mode']) {
            $changed[] = 'text_color_mode';
        }
        if ((int) $existing->sort_order !== (int) $payload['sort_order']) {
            $changed[] = 'sort_order';
        }
        if ((bool) $existing->is_active !== (bool) $payload['is_active']) {
            $changed[] = 'is_active';
        }

        return $changed;
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    private static function diffProduct(Product $existing, array $payload, bool $pointsToNewVariant): array
    {
        $changed = [];
        if ((int) $existing->brand_id !== (int) $payload['brand_id']) {
            $changed[] = 'brand_slug';
        }
        if ($existing->product_category_id !== $payload['product_category_id']) {
            $changed[] = 'product_category_slug';
        }
        if ($pointsToNewVariant || $existing->product_variant_id !== $payload['product_variant_id']) {
            $changed[] = 'variant_slug';
        }
        if ($existing->product_type_id !== $payload['product_type_id']) {
            $changed[] = 'product_type_slug';
        }
        if ($existing->packaging_type_id !== $payload['packaging_type_id']) {
            $changed[] = 'packaging_slug';
        }
        if ($existing->grammage_id !== $payload['grammage_id']) {
            $changed[] = 'grammage_slug';
        }
        if ((string) $existing->slug !== (string) $payload['slug']) {
            $changed[] = 'slug';
        }
        if ($existing->rawTranslation('name', 'id') !== (string) ($payload['name']['id'] ?? '')) {
            $changed[] = 'name_id';
        }
        if ($existing->rawTranslation('name', 'en') !== (string) ($payload['name']['en'] ?? '')) {
            $changed[] = 'name_en';
        }
        if ($existing->rawTranslation('pack_label', 'id') !== (string) ($payload['pack_label']['id'] ?? '')) {
            $changed[] = 'pack_label_id';
        }
        if ($existing->rawTranslation('pack_label', 'en') !== (string) ($payload['pack_label']['en'] ?? '')) {
            $changed[] = 'pack_label_en';
        }
        if ((string) ($existing->buy_url ?? '') !== (string) ($payload['buy_url'] ?? '')) {
            $changed[] = 'buy_url';
        }
        if ((int) $existing->sort_order !== (int) $payload['sort_order']) {
            $changed[] = 'sort_order';
        }
        if ((bool) $existing->is_active !== (bool) $payload['is_active']) {
            $changed[] = 'is_active';
        }

        return $changed;
    }

    /**
     * @param  array<int, mixed>  $headerRow
     * @return array<string, int>
     */
    private static function mapHeaders(array $headerRow): array
    {
        $map = [];
        foreach ($headerRow as $index => $label) {
            $key = strtolower(trim((string) $label));
            if ($key !== '') {
                $map[$key] = (int) $index;
            }
        }

        return $map;
    }

    /**
     * @param  array<int, mixed>  $cells
     * @param  array<string, int>  $headerMap
     */
    private static function cellString(array $cells, array $headerMap, string $column): string
    {
        if (! isset($headerMap[$column])) {
            return '';
        }

        $raw = $cells[$headerMap[$column]] ?? '';
        if ($raw === null) {
            return '';
        }

        if (is_bool($raw)) {
            return $raw ? '1' : '0';
        }

        $str = trim((string) $raw);
        // Lepas awalan apostrof sanitasi bila diekspor dengan proteksi formula
        if (str_starts_with($str, "'") && strlen($str) > 1 && in_array($str[1], ['=', '+', '-', '@'], true)) {
            $str = substr($str, 1);
        }

        return $str;
    }

    /**
     * @param  array<int, mixed>  $cells
     */
    private static function isRowBlank(array $cells): bool
    {
        foreach ($cells as $val) {
            if (trim((string) ($val ?? '')) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  list<array{sheet: string, row: int, message: string}>  $errors
     */
    private static function parseSortOrder(string $raw, string $sheet, int $rowNum, array &$errors): ?int
    {
        if ($raw === '') {
            return 0;
        }

        if (! is_numeric($raw) || (int) $raw < 0 || (int) $raw > 9999) {
            $errors[] = ['sheet' => $sheet, 'row' => $rowNum, 'message' => "sort_order \"{$raw}\" harus berupa angka 0–9999."];

            return null;
        }

        return (int) $raw;
    }

    /**
     * @param  list<array{sheet: string, row: int, message: string}>  $errors
     */
    private static function parseBoolFlag(string $raw, bool $default, string $sheet, int $rowNum, array &$errors): ?bool
    {
        if ($raw === '') {
            return $default;
        }

        $lower = strtolower($raw);
        if (in_array($lower, ['1', 'true', 'ya', 'yes', 'aktif'], true)) {
            return true;
        }
        if (in_array($lower, ['0', 'false', 'tidak', 'no', 'nonaktif'], true)) {
            return false;
        }

        $errors[] = ['sheet' => $sheet, 'row' => $rowNum, 'message' => "is_active \"{$raw}\" tidak valid (gunakan 1 untuk Aktif atau 0 untuk Nonaktif)."];

        return null;
    }

    /**
     * @param  list<array{sheet: string, row: int, message: string}>  $errors
     */
    private static function parseOptionalScore(string $raw, string $field, string $sheet, int $rowNum, array &$errors): float|null|false
    {
        if ($raw === '') {
            return null;
        }

        $normalized = str_replace(',', '.', $raw);
        if (! is_numeric($normalized)) {
            $errors[] = ['sheet' => $sheet, 'row' => $rowNum, 'message' => "{$field} \"{$raw}\" harus berupa angka 0–5 (mis. 3.5)."];

            return false;
        }

        $val = round((float) $normalized, 1);
        if ($val < 0.0 || $val > 5.0) {
            $errors[] = ['sheet' => $sheet, 'row' => $rowNum, 'message' => "{$field} \"{$raw}\" harus berada pada rentang 0–5."];

            return false;
        }

        return $val;
    }

    private static function normalizeDecimal(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return number_format((float) $value, 1, '.', '');
    }

    private static function nullableString(string $value): ?string
    {
        return $value !== '' ? $value : null;
    }

    /**
     * Neutralize spreadsheet formula injection when exporting strings to Excel/Calc.
     */
    private static function safeCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
