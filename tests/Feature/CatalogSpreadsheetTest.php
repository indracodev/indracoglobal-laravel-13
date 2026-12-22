<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use App\Support\CatalogSpreadsheetService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\ODS\Writer as OdsWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Tests\TestCase;

class CatalogSpreadsheetTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_guest_cannot_access_catalog_spreadsheet_routes(): void
    {
        $this->get(route('admin.catalog-spreadsheet.index'))->assertRedirect(route('login'));
        $this->get(route('admin.catalog-spreadsheet.export'))->assertRedirect(route('login'));
    }

    public function test_export_xlsx_and_lossless_round_trip_preview_produces_zero_changes(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Supresso Sheet',
            'slug' => 'supresso-sheet',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $collection = BrandCollection::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'single-origin-sheet',
            'name' => ['id' => 'Single Origin', 'en' => 'Single Origin'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'brand_collection_id' => $collection->id,
            'slug' => 'west-java-sheet',
            'name' => ['id' => 'West Java', 'en' => 'West Java'],
            'description' => ['id' => 'Deskripsi ID', 'en' => 'Description EN'],
            'taste_notes' => ['id' => 'Manis', 'en' => 'Sweet Honey'],
            'roast_level' => 'FULL CITY ROAST',
            'ingredient' => ['id' => '100% Kopi Arabika', 'en' => '100% Arabica Coffee'],
            'acidity_score' => 3.5,
            'body_score' => 3.0,
            'color_hex' => '#005A3C',
            'text_color_mode' => ProductVariant::TEXT_COLOR_AUTO,
            'circle_image' => 'media/west-java-circle.webp',
            'map_image' => 'media/west-java-map.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $type = ProductType::query()->create([
            'slug' => 'biji-kopi-sheet',
            'name' => ['id' => 'Biji Kopi', 'en' => 'Coffee Beans'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $pack = PackagingType::query()->create([
            'slug' => 'kaleng-sheet',
            'name' => ['id' => 'Kaleng', 'en' => 'Can'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $gram = Grammage::query()->create([
            'slug' => '200g-sheet',
            'label' => '200 g',
            'label_en' => '200 g',
            'grams' => 200,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $variant->id,
            'product_type_id' => $type->id,
            'packaging_type_id' => $pack->id,
            'grammage_id' => $gram->id,
            'slug' => 'west-java-beans-can-200g',
            'buy_url' => 'https://indracostore.com/product/west-java-200g',
            'image' => 'media/west-java-can.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.catalog-spreadsheet.index'))
            ->assertOk()
            ->assertSee('Ekspor &amp; Impor Katalog Produk', false);

        $this->actingAs($this->admin)
            ->get(route('admin.catalog-spreadsheet.export'))
            ->assertOk();

        // Round-trip via service directly: zero diffs, zero errors
        $exportedPath = CatalogSpreadsheetService::exportToTempXlsx();
        try {
            $preview = CatalogSpreadsheetService::previewImport($exportedPath, 'xlsx');

            $this->assertSame([], $preview['errors']);
            $this->assertCount(0, $preview['brands']['create']);
            $this->assertCount(0, $preview['brands']['update']);
            $this->assertSame(1, $preview['brands']['unchanged']);
            $this->assertCount(0, $preview['variants']['create']);
            $this->assertCount(0, $preview['variants']['update']);
            $this->assertSame(1, $preview['variants']['unchanged']);
            $this->assertCount(0, $preview['products']['create']);
            $this->assertCount(0, $preview['products']['update']);
            $this->assertSame(1, $preview['products']['unchanged']);
        } finally {
            @unlink($exportedPath);
        }
    }

    public function test_ods_and_xlsx_dry_run_preview_and_commit_update_and_create_without_touching_images(): void
    {
        $brand = Brand::query()->create([
            'name' => 'Supresso ODS',
            'slug' => 'supresso-ods',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $collection = BrandCollection::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'gourmet-ods',
            'name' => ['id' => 'Gourmet', 'en' => 'Gourmet'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $existingVariant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'brand_collection_id' => $collection->id,
            'slug' => 'lampung-ods',
            'name' => ['id' => 'Lampung', 'en' => 'Lampung'],
            'ingredient' => ['id' => '100% Kopi Arabika', 'en' => '100% Arabica Coffee'],
            'circle_image' => 'media/lampung-circle-keep.webp',
            'map_image' => 'media/lampung-map-keep.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $existingSku = Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $existingVariant->id,
            'slug' => 'lampung-can-200g',
            'name' => ['id' => 'Lampung Lama', 'en' => 'Old Lampung'],
            'image' => 'media/lampung-sku-keep.webp',
            'buy_url' => null,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $untouchedSku = Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $existingVariant->id,
            'slug' => 'untouched-sku',
            'name' => ['id' => 'Jangan Hapus', 'en' => 'Do Not Delete'],
            'sort_order' => 9,
            'is_active' => true,
        ]);

        // Buat berkas LibreOffice Calc (.ods) yang mengubah 1 varian + tambah 1 varian baru + ubah 1 SKU + tambah 1 SKU baru yg mengacu varian baru
        $odsPath = sys_get_temp_dir().'/indraco_test_'.uniqid().'.ods';
        $writer = new OdsWriter;
        $writer->openToFile($odsPath);

        $sheetProducts = $writer->getCurrentSheet();
        $sheetProducts->setName(CatalogSpreadsheetService::SHEET_PRODUCTS);
        $writer->addRow(Row::fromValues(CatalogSpreadsheetService::PRODUCT_HEADERS));
        // Update existing SKU
        $writer->addRow(Row::fromValues([
            $existingSku->id,
            'supresso-ods',
            'lampung-ods',
            'lampung-can-200g',
            '',
            '',
            '',
            '',
            'Lampung Baru',
            'New Lampung',
            '',
            '',
            'https://indracostore.com/product/lampung-can-200g',
            1,
            0,
            'YA',
        ]));
        // Create new SKU pointing to newly created variant in same workbook
        $writer->addRow(Row::fromValues([
            '',
            'supresso-ods',
            'toraja-baru',
            'toraja-baru-200g',
            '',
            '',
            '',
            '',
            'Supresso Toraja Baru',
            'Supresso New Toraja',
            'Kaleng 200 g',
            'Can 200 g',
            'https://indracostore.com/product/toraja-baru',
            2,
            1,
            '',
        ]));

        $sheetVariants = $writer->addNewSheetAndMakeItCurrent();
        $sheetVariants->setName(CatalogSpreadsheetService::SHEET_VARIANTS);
        $writer->addRow(Row::fromValues(CatalogSpreadsheetService::VARIANT_HEADERS));
        // Update existing variant ingredient
        $writer->addRow(Row::fromValues([
            $existingVariant->id,
            'supresso-ods',
            'gourmet-ods',
            'lampung-ods',
            'Lampung',
            'Lampung',
            '',
            '',
            '',
            '',
            'FULL CITY ROAST',
            '100% Kopi Robusta',
            '100% Robusta Coffee',
            1.5,
            4.5,
            '',
            '',
            '',
            '',
            '#E32968',
            'light',
            1,
            1,
            '',
        ]));
        // Create brand-new variant
        $writer->addRow(Row::fromValues([
            '',
            'supresso-ods',
            'gourmet-ods',
            'toraja-baru',
            'Toraja Baru',
            'New Toraja',
            'Kopi Toraja pilihan',
            'Selected Toraja coffee',
            'Rempah - Cokelat',
            'Spices - Chocolate',
            'CITY ROAST',
            '100% Kopi Arabika',
            '100% Arabica Coffee',
            3.0,
            4.0,
            '',
            '',
            '',
            '',
            '#1D4E89',
            'auto',
            2,
            1,
            '',
        ]));
        $writer->close();

        try {
            $upload = new UploadedFile($odsPath, 'revisi-katalog.ods', 'application/vnd.oasis.opendocument.spreadsheet', null, true);

            // 1. Upload & preview -> database belum berubah
            $this->actingAs($this->admin)
                ->post(route('admin.catalog-spreadsheet.preview'), [
                    'spreadsheet' => $upload,
                ])
                ->assertRedirect(route('admin.catalog-spreadsheet.index'));

            $this->assertSame('Lampung Lama', $existingSku->fresh()->rawTranslation('name', 'id'));
            $this->assertNull(ProductVariant::query()->where('slug', 'toraja-baru')->first());

            $sessionState = session('admin_catalog_spreadsheet_preview');
            $this->assertIsArray($sessionState);
            $this->assertSame([], $sessionState['preview']['errors']);

            // 2. Commit perubahan
            $this->actingAs($this->admin)
                ->post(route('admin.catalog-spreadsheet.commit'), [
                    'preview_token' => $sessionState['token'],
                ])
                ->assertRedirect(route('admin.catalog-spreadsheet.index'))
                ->assertSessionHas('success');

            // Cek update varian + gambar tetap utuh
            $refreshedVariant = $existingVariant->fresh();
            $this->assertSame('100% Robusta Coffee', $refreshedVariant->rawTranslation('ingredient', 'en'));
            $this->assertSame('media/lampung-circle-keep.webp', $refreshedVariant->circle_image);
            $this->assertSame('media/lampung-map-keep.webp', $refreshedVariant->map_image);

            // Cek update SKU + gambar tetap utuh
            $refreshedSku = $existingSku->fresh();
            $this->assertSame('Lampung Baru', $refreshedSku->rawTranslation('name', 'id'));
            $this->assertSame('https://indracostore.com/product/lampung-can-200g', $refreshedSku->buy_url);
            $this->assertFalse((bool) $refreshedSku->is_active);
            $this->assertSame('media/lampung-sku-keep.webp', $refreshedSku->image);

            // Cek varian baru & SKU baru yang mengacu varian baru
            $newVariant = ProductVariant::query()->where('slug', 'toraja-baru')->first();
            $newSku = Product::query()->where('slug', 'toraja-baru-200g')->first();
            $this->assertNotNull($newVariant);
            $this->assertNotNull($newSku);
            $this->assertSame($newVariant->id, $newSku->product_variant_id);

            // Cek SKU yang tidak ada di spreadsheet TIDAK ikut terhapus
            $this->assertNotNull($untouchedSku->fresh());
        } finally {
            @unlink($odsPath);
        }
    }

    public function test_invalid_rows_are_reported_in_preview_and_blocked_from_commit(): void
    {
        $xlsxPath = sys_get_temp_dir().'/indraco_bad_'.uniqid().'.xlsx';
        $writer = new XlsxWriter;
        $writer->openToFile($xlsxPath);
        $sheet = $writer->getCurrentSheet();
        $sheet->setName(CatalogSpreadsheetService::SHEET_PRODUCTS);
        $writer->addRow(Row::fromValues(CatalogSpreadsheetService::PRODUCT_HEADERS));
        $writer->addRow(Row::fromValues([
            '',
            'merek-tidak-ada',
            '',
            'sku-gagal',
            '',
            '',
            '',
            '',
            'SKU Gagal',
            '',
            '',
            '',
            'bukan-url',
            1,
            1,
            '',
        ]));
        $writer->close();

        try {
            $upload = new UploadedFile($xlsxPath, 'bad-catalog.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

            $this->actingAs($this->admin)
                ->post(route('admin.catalog-spreadsheet.preview'), [
                    'spreadsheet' => $upload,
                ])
                ->assertRedirect(route('admin.catalog-spreadsheet.index'));

            $sessionState = session('admin_catalog_spreadsheet_preview');
            $this->assertNotEmpty($sessionState['preview']['errors']);

            $this->actingAs($this->admin)
                ->post(route('admin.catalog-spreadsheet.commit'), [
                    'preview_token' => $sessionState['token'],
                ])
                ->assertRedirect(route('admin.catalog-spreadsheet.index'))
                ->assertSessionHas('error');

            $this->assertDatabaseMissing('products', ['slug' => 'sku-gagal']);
        } finally {
            @unlink($xlsxPath);
        }
    }

    public function test_brands_sheet_updates_description_preserving_logos_and_supports_new_brand_with_chained_sku(): void
    {
        $existingBrand = Brand::query()->create([
            'name' => 'Jaheku Test',
            'slug' => 'jaheku-test',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'description' => ['id' => 'Deskripsi lama', 'en' => 'Old description'],
            'logo_light' => 'media/jaheku-logo-keep.webp',
            'logo_dark' => 'media/jaheku-logo-dark-keep.webp',
            'mega_menu_thumbnails' => ['media/t1.webp', 'media/t2.webp', 'media/t3.webp'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $xlsxPath = sys_get_temp_dir().'/indraco_brands_'.uniqid().'.xlsx';
        $writer = new XlsxWriter;
        $writer->openToFile($xlsxPath);

        $sheetBrands = $writer->getCurrentSheet();
        $sheetBrands->setName(CatalogSpreadsheetService::SHEET_BRANDS);
        $writer->addRow(Row::fromValues(CatalogSpreadsheetService::BRAND_HEADERS));
        // Update existing brand description
        $writer->addRow(Row::fromValues([
            $existingBrand->id,
            'jaheku-test',
            'Jaheku Test',
            '',
            'standard',
            'Minuman jahe hangat khas Nusantara.',
            'Traditional warm Indonesian ginger drink.',
            'https://indracostore.com/brand/jaheku',
            1,
            1,
            'Terang:YA | Gelap:YA',
        ]));
        // Create brand-new brand
        $writer->addRow(Row::fromValues([
            '',
            'merek-baru-sheet',
            'Merek Baru Sheet',
            '',
            'standard',
            'Deskripsi merek baru ID.',
            'New brand EN description.',
            '',
            2,
            1,
            '',
        ]));

        // SKU baru yang langsung mengacu ke merek baru dalam file yang sama
        $sheetProducts = $writer->addNewSheetAndMakeItCurrent();
        $sheetProducts->setName(CatalogSpreadsheetService::SHEET_PRODUCTS);
        $writer->addRow(Row::fromValues(CatalogSpreadsheetService::PRODUCT_HEADERS));
        $writer->addRow(Row::fromValues([
            '',
            'merek-baru-sheet',
            '',
            'produk-merek-baru-100g',
            '',
            '',
            '',
            '',
            'Produk Merek Baru',
            'New Brand Product',
            'Pouch 100 g',
            'Pouch 100 g',
            '',
            1,
            1,
            '',
        ]));
        $writer->close();

        try {
            $upload = new UploadedFile($xlsxPath, 'brands-update.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

            $this->actingAs($this->admin)
                ->post(route('admin.catalog-spreadsheet.preview'), ['spreadsheet' => $upload])
                ->assertRedirect(route('admin.catalog-spreadsheet.index'));

            $sessionState = session('admin_catalog_spreadsheet_preview');
            $this->assertSame([], $sessionState['preview']['errors']);
            $this->assertCount(1, $sessionState['preview']['brands']['update']);
            $this->assertCount(1, $sessionState['preview']['brands']['create']);
            $this->assertCount(1, $sessionState['preview']['products']['create']);

            $this->actingAs($this->admin)
                ->post(route('admin.catalog-spreadsheet.commit'), ['preview_token' => $sessionState['token']])
                ->assertRedirect(route('admin.catalog-spreadsheet.index'))
                ->assertSessionHas('success');

            $refreshed = $existingBrand->fresh();
            $this->assertSame('Minuman jahe hangat khas Nusantara.', $refreshed->rawTranslation('description', 'id'));
            $this->assertSame('Traditional warm Indonesian ginger drink.', $refreshed->rawTranslation('description', 'en'));
            $this->assertSame('media/jaheku-logo-keep.webp', $refreshed->logo_light);
            $this->assertSame('media/jaheku-logo-dark-keep.webp', $refreshed->logo_dark);
            $this->assertSame(['media/t1.webp', 'media/t2.webp', 'media/t3.webp'], $refreshed->mega_menu_thumbnails);

            $newBrand = Brand::query()->where('slug', 'merek-baru-sheet')->first();
            $newSku = Product::query()->where('slug', 'produk-merek-baru-100g')->first();
            $this->assertNotNull($newBrand);
            $this->assertNotNull($newSku);
            $this->assertSame($newBrand->id, $newSku->brand_id);
        } finally {
            @unlink($xlsxPath);
        }
    }
}
