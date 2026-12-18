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
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_search_is_case_insensitive_and_excludes_inactive_records(): void
    {
        $category = ProductCategory::query()->create([
            'slug' => 'coffee',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $activeBrand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'uang-emas',
            'name' => 'Kopi Uang Emas',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $inactiveBrand = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'hidden-brand',
            'name' => 'Hidden Brand',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'is_active' => false,
            'sort_order' => 2,
        ]);

        Product::query()->create([
            'brand_id' => $activeBrand->id,
            'slug' => 'kopi-tubruk-arabica',
            'name' => ['id' => 'Kopi Tubruk Arabica', 'en' => 'Arabica Tubruk Coffee'],
            'pack_label' => ['id' => 'Kemasan 200g', 'en' => '200g Pack'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::query()->create([
            'brand_id' => $activeBrand->id,
            'slug' => 'kopi-nonaktif',
            'name' => ['id' => 'Kopi Arsip Arabica', 'en' => 'Archived Arabica'],
            'is_active' => false,
            'sort_order' => 2,
        ]);

        Product::query()->create([
            'brand_id' => $inactiveBrand->id,
            'slug' => 'produk-merek-nonaktif',
            'name' => ['id' => 'Arabica Tersembunyi', 'en' => 'Hidden Arabica'],
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $this->getJson('/id/search/products?q=arabica')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Kopi Tubruk Arabica');

        $this->getJson('/en/search/products?q=TUBRUK')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Arabica Tubruk Coffee');

        $this->getJson('/id/search/products?q=%25_wildcard')
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_product_search_excludes_products_under_inactive_variants_or_collections_and_escapes_wildcards(): void
    {
        $category = ProductCategory::query()->create([
            'slug' => 'coffee',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'display_group' => ProductCategory::GROUP_COFFEE,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $supresso = Brand::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'supresso',
            'name' => 'Supresso',
            'layout_type' => Brand::LAYOUT_SUPRESSO,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $activeCollection = BrandCollection::query()->create([
            'brand_id' => $supresso->id,
            'slug' => 'gourmet',
            'name' => ['id' => 'Gourmet', 'en' => 'Gourmet'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $inactiveCollection = BrandCollection::query()->create([
            'brand_id' => $supresso->id,
            'slug' => 'archived-collection',
            'name' => ['id' => 'Arsip', 'en' => 'Archived'],
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $activeVariant = ProductVariant::query()->create([
            'brand_id' => $supresso->id,
            'brand_collection_id' => $activeCollection->id,
            'slug' => 'arabica-gold',
            'name' => ['id' => 'Arabica Gold', 'en' => 'Arabica Gold'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $inactiveVariant = ProductVariant::query()->create([
            'brand_id' => $supresso->id,
            'brand_collection_id' => $activeCollection->id,
            'slug' => 'arabica-hidden',
            'name' => ['id' => 'Arabica Hidden', 'en' => 'Arabica Hidden'],
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $variantInInactiveCollection = ProductVariant::query()->create([
            'brand_id' => $supresso->id,
            'brand_collection_id' => $inactiveCollection->id,
            'slug' => 'arabica-archived',
            'name' => ['id' => 'Arabica Archived', 'en' => 'Arabica Archived'],
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Product::query()->create([
            'brand_id' => $supresso->id,
            'product_variant_id' => $activeVariant->id,
            'slug' => 'arabica-gold-200g',
            'name' => ['id' => 'Arabica Gold 200g', 'en' => 'Arabica Gold 200g'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::query()->create([
            'brand_id' => $supresso->id,
            'product_variant_id' => $inactiveVariant->id,
            'slug' => 'arabica-hidden-200g',
            'name' => ['id' => 'Arabica Hidden 200g', 'en' => 'Arabica Hidden 200g'],
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Product::query()->create([
            'brand_id' => $supresso->id,
            'product_variant_id' => $variantInInactiveCollection->id,
            'slug' => 'arabica-archived-200g',
            'name' => ['id' => 'Arabica Archived 200g', 'en' => 'Arabica Archived 200g'],
            'is_active' => true,
            'sort_order' => 3,
        ]);

        $this->getJson('/id/search/products?q=arabica')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Arabica Gold 200g');

        // A bare "%" or "_" wildcard must be escaped literally and NOT match every product on SQLite
        $this->getJson('/id/search/products?q=%25')
            ->assertOk()
            ->assertJsonPath('count', 0);
    }

    public function test_product_search_matches_product_type_and_auto_composes_bilingual_name_and_pack_label(): void
    {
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

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'aceh-gayo',
            'name' => ['id' => 'Aceh Gayo', 'en' => 'Aceh Gayo'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $type = ProductType::query()->create([
            'product_category_id' => $category->id,
            'slug' => 'coffee-beans',
            'name' => ['id' => 'Biji Kopi', 'en' => 'Coffee Beans'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $packaging = PackagingType::query()->create([
            'slug' => 'can',
            'name' => ['id' => 'Can', 'en' => 'Can'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $grammage = Grammage::query()->create([
            'slug' => '200-g',
            'label' => '200 g',
            'grams' => 200,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $variant->id,
            'product_type_id' => $type->id,
            'packaging_type_id' => $packaging->id,
            'grammage_id' => $grammage->id,
            'slug' => 'aceh-gayo-coffee-beans-can-200g',
            'name' => null,
            'pack_label' => null,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->getJson('/en/search/products?q=coffee+beans')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Supresso Aceh Gayo Coffee Beans')
            ->assertJsonPath('data.0.pack', 'Can 200 g');

        $this->getJson('/id/search/products?q=biji+kopi')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Supresso Aceh Gayo Biji Kopi')
            ->assertJsonPath('data.0.pack', 'Can 200 g');

        // Pencarian gabungan lintas kolom (Merek + Varian + Tipe + Gramatur) pada produk mode auto-compose
        $this->getJson('/id/search/products?q=supresso+aceh+gayo')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Supresso Aceh Gayo Biji Kopi');

        $this->getJson('/en/search/products?q=aceh+gayo+beans+200')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.name', 'Supresso Aceh Gayo Coffee Beans');
    }
}
