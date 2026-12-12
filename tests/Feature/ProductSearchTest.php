<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductCategory;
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
}
