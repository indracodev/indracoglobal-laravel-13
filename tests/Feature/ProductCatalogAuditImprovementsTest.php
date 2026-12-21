<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\BrandCollection;
use App\Models\Grammage;
use App\Models\PackagingType;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCatalogAuditImprovementsTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function test_supresso_variant_contrast_text_class_adapts_to_light_and_dark_theme_colors(): void
    {
        $lightYellow = new ProductVariant(['color_hex' => '#facd00']);
        $lightBeige = new ProductVariant(['color_hex' => '#ECC6A1']);
        $darkGreen = new ProductVariant(['color_hex' => '#046240']);
        $darkPlum = new ProductVariant(['color_hex' => '#483749']);

        $this->assertSame('text-dark', $lightYellow->contrastTextClass());
        $this->assertSame('text-dark', $lightBeige->contrastTextClass());
        $this->assertSame('text-white', $darkGreen->contrastTextClass());
        $this->assertSame('text-white', $darkPlum->contrastTextClass());

        // Override manual Warna Teks Header (Putih / Gelap / Otomatis)
        $lightYellowForcedWhite = new ProductVariant([
            'color_hex' => '#facd00',
            'text_color_mode' => ProductVariant::TEXT_COLOR_LIGHT,
        ]);
        $darkPlumForcedDark = new ProductVariant([
            'color_hex' => '#483749',
            'text_color_mode' => ProductVariant::TEXT_COLOR_DARK,
        ]);

        $this->assertSame('text-white', $lightYellowForcedWhite->contrastTextClass());
        $this->assertSame('text-dark', $darkPlumForcedDark->contrastTextClass());
    }

    public function test_admin_can_filter_products_by_missing_image_search_and_return_to_same_filters(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $category = ProductCategory::query()->create([
            'slug' => 'kopi',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'tugu-buaya',
            'name' => 'Tugu Buaya',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'kopi-special',
            'name' => ['id' => 'Kopi Special', 'en' => 'Kopi Special'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $withPhoto = Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $variant->id,
            'slug' => 'tugu-buaya-with-photo',
            'name' => ['id' => 'Tugu Buaya Ada Foto', 'en' => 'Tugu Buaya Ada Foto'],
            'image' => 'products/sample.webp',
            'is_active' => true,
            'sort_order' => 1,
        ]);
        Storage::disk('public')->put('products/sample.webp', 'dummy-webp');

        $withoutPhoto = Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $variant->id,
            'slug' => 'tugu-buaya-no-photo',
            'name' => ['id' => 'Tugu Buaya Belum Foto', 'en' => 'Tugu Buaya Belum Foto'],
            'image' => null,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.index', [
                'brand_id' => $brand->id,
                'image_status' => 'missing',
                'q' => 'belum',
            ]))
            ->assertOk()
            ->assertSee('Tugu Buaya Belum Foto')
            ->assertDontSee('Tugu Buaya Ada Foto');

        // Hapus foto melalui checkbox remove_image sekaligus mempertahankan filter balik
        $this->actingAs($admin)
            ->put(route('admin.products.update', $withPhoto), [
                'brand_id' => $brand->id,
                'product_variant_id' => $variant->id,
                'slug' => $withPhoto->slug,
                'name_id' => 'Tugu Buaya Ada Foto',
                'name_en' => 'Tugu Buaya Ada Foto',
                'remove_image' => '1',
                'is_active' => '1',
                'return_brand_id' => (string) $brand->id,
                'return_image_status' => 'missing',
                'return_q' => 'tugu',
            ])
            ->assertRedirect(route('admin.products.index', [
                'brand_id' => $brand->id,
                'image_status' => 'missing',
                'q' => 'tugu',
            ]));

        $withPhoto->refresh();
        $this->assertNull($withPhoto->image);
        Storage::disk('public')->assertMissing('products/sample.webp');
        $this->assertNotNull($withoutPhoto->id);
    }

    public function test_admin_product_auto_slug_appends_packaging_and_grammage_for_custom_names(): void
    {
        $admin = $this->createAdmin();

        $category = ProductCategory::query()->create([
            'slug' => 'kopi',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'uang-emas',
            'name' => 'Uang Emas',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $packBag = PackagingType::query()->create([
            'slug' => 'bag',
            'name' => ['id' => 'Tas', 'en' => 'Bag'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $gram350 = Grammage::query()->create([
            'slug' => '350-g',
            'label' => '350 g',
            'grams' => 350,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $gram1000 = Grammage::query()->create([
            'slug' => '1000-g',
            'label' => '1000 g',
            'grams' => 1000,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        $type = ProductType::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'ground-coffee',
            'name' => ['id' => 'Kopi Bubuk', 'en' => 'Ground Coffee'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'brand_id' => $brand->id,
                'product_type_id' => $type->id,
                'packaging_type_id' => $packBag->id,
                'grammage_id' => $gram350->id,
                'slug' => '',
                'name_id' => 'Uang Emas Kopi Special',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'brand_id' => $brand->id,
                'product_type_id' => $type->id,
                'packaging_type_id' => $packBag->id,
                'grammage_id' => $gram1000->id,
                'slug' => '',
                'name_id' => 'Uang Emas Kopi Special',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('products', ['slug' => 'uang-emas-kopi-special-tas-350-g']);
        $this->assertDatabaseHas('products', ['slug' => 'uang-emas-kopi-special-tas-1000-g']);
    }

    public function test_admin_variant_can_upload_wide_map_image_and_remove_circle_and_map_images(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $category = ProductCategory::query()->create([
            'slug' => 'kopi',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'supresso',
            'name' => 'Supresso',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $collection = BrandCollection::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'single-origin',
            'name' => ['id' => 'Single Origin', 'en' => 'Single Origin'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'brand_collection_id' => $collection->id,
            'slug' => 'toraja-kalosi',
            'name' => ['id' => 'Toraja Kalosi', 'en' => 'Toraja Kalosi'],
            'color_hex' => '#facd00',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $wideMap = UploadedFile::fake()->image('toraja-map.png', 1600, 900);
        $circle = UploadedFile::fake()->image('toraja-circle.png', 400, 400);

        $this->actingAs($admin)
            ->put(route('admin.product-variants.update', $variant), [
                'brand_id' => $brand->id,
                'brand_collection_id' => $collection->id,
                'slug' => 'toraja-kalosi',
                'name_id' => 'Toraja Kalosi',
                'name_en' => 'Toraja Kalosi',
                'color_hex' => '#facd00',
                'text_color_mode' => ProductVariant::TEXT_COLOR_LIGHT,
                'circle_image' => $circle,
                'map_image' => $wideMap,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $variant->refresh();
        $this->assertSame(ProductVariant::TEXT_COLOR_LIGHT, $variant->text_color_mode);
        $this->assertSame('text-white', $variant->contrastTextClass());
        $this->assertNotNull($variant->circle_image);
        $this->assertNotNull($variant->map_image);

        // Pastikan profil WIDE menjaga lebar > 1200 px (tidak terpotong ke 1200 px seperti PROFILE_STANDARD)
        $mapInfo = getimagesize(Storage::disk('public')->path($variant->map_image));
        $this->assertIsArray($mapInfo);
        $this->assertGreaterThan(1200, $mapInfo[0]);

        $storedCircle = $variant->circle_image;
        $storedMap = $variant->map_image;

        $this->actingAs($admin)
            ->put(route('admin.product-variants.update', $variant), [
                'brand_id' => $brand->id,
                'brand_collection_id' => $collection->id,
                'slug' => 'toraja-kalosi',
                'name_id' => 'Toraja Kalosi',
                'name_en' => 'Toraja Kalosi',
                'color_hex' => '#facd00',
                'remove_circle_image' => '1',
                'remove_map_image' => '1',
                'is_active' => '1',
                'return_brand_id' => (string) $brand->id,
                'return_image_status' => 'missing',
            ])
            ->assertRedirect(route('admin.product-variants.index', [
                'brand_id' => $brand->id,
                'image_status' => 'missing',
            ]));

        $variant->refresh();
        $this->assertNull($variant->circle_image);
        $this->assertNull($variant->map_image);
        Storage::disk('public')->assertMissing($storedCircle);
        Storage::disk('public')->assertMissing($storedMap);
    }

    public function test_bilingual_grammage_renders_and_searches_per_locale(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.grammages.store'), [
                'label' => '60 g (10 kapsul * 6 g)',
                'label_en' => '60 g (10 capsules * 6 g)',
                'grams' => 60,
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.grammages.index'));

        $grammage = Grammage::query()->where('label', '60 g (10 kapsul * 6 g)')->firstOrFail();
        $this->assertSame('60 g (10 kapsul * 6 g)', $grammage->displayLabel('id'));
        $this->assertSame('60 g (10 capsules * 6 g)', $grammage->displayLabel('en'));

        $category = ProductCategory::query()->create([
            'slug' => 'kopi',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $brand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'supresso',
            'name' => 'Supresso',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $packBox = PackagingType::query()->create([
            'slug' => 'box',
            'name' => ['id' => 'Kotak', 'en' => 'Box'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = Product::query()->create([
            'brand_id' => $brand->id,
            'packaging_type_id' => $packBox->id,
            'grammage_id' => $grammage->id,
            'slug' => 'supresso-test-kapsul',
            'name' => ['id' => 'Supresso Tes Kapsul', 'en' => 'Supresso Test Capsules'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->assertSame('Kotak 60 g (10 kapsul * 6 g)', $product->displayPackLabel('id'));
        $this->assertSame('Box 60 g (10 capsules * 6 g)', $product->displayPackLabel('en'));

        $this->getJson('/id/search/products?q=kapsul')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.pack', 'Kotak 60 g (10 kapsul * 6 g)');

        $this->getJson('/en/search/products?q=capsules')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.pack', 'Box 60 g (10 capsules * 6 g)');
    }
}
