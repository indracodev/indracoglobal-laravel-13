<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\NewsArticle;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);
    }

    public function test_guest_and_non_admin_cannot_access_media_library_endpoints(): void
    {
        $this->getJson(route('admin.media-library.index'))->assertUnauthorized();
        $this->postJson(route('admin.media-library.upload'))->assertUnauthorized();

        $regularUser = User::factory()->create([
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $this->actingAs($regularUser)
            ->getJson(route('admin.media-library.index'))
            ->assertForbidden();

        $this->actingAs($regularUser)
            ->postJson(route('admin.media-library.upload'))
            ->assertForbidden();
    }

    public function test_admin_can_upload_readable_filename_list_search_and_filter_media_library(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $file = UploadedFile::fake()->image('Aceh Gayo Can 200g.png', 600, 600);

        $uploadRes = $this->actingAs($admin)
            ->postJson(route('admin.media-library.upload'), [
                'file' => $file,
                'directory' => 'products',
                'profile' => 'standard',
            ])
            ->assertCreated()
            ->assertJsonStructure(['message', 'item' => ['path', 'name', 'folder', 'folder_label', 'url', 'size_bytes', 'size_label']]);

        $path = (string) $uploadRes->json('item.path');
        $name = (string) $uploadRes->json('item.name');

        $this->assertStringStartsWith('products/aceh-gayo-can-200g-', $path);
        $this->assertStringEndsWith('.webp', $path);
        $this->assertStringStartsWith('aceh-gayo-can-200g-', $name);
        Storage::disk('public')->assertExists($path);

        // Pencarian berdasarkan nama berkas
        $this->actingAs($admin)
            ->getJson(route('admin.media-library.index', ['folder' => 'products', 'q' => 'aceh-gayo']))
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('items.0.path', $path);

        // Filter aset bawaan menampilkan peta Supresso
        $assetsRes = $this->actingAs($admin)
            ->getJson(route('admin.media-library.index', ['folder' => 'assets', 'q' => 'map-aceh']))
            ->assertOk();
        $this->assertGreaterThanOrEqual(1, (int) $assetsRes->json('total'));
    }

    public function test_shared_media_can_be_reused_across_variant_and_product_and_is_only_deleted_when_unreferenced(): void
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

        $variant = ProductVariant::query()->create([
            'brand_id' => $brand->id,
            'slug' => 'aceh-gayo',
            'name' => ['id' => 'Aceh Gayo', 'en' => 'Aceh Gayo'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $product = Product::query()->create([
            'brand_id' => $brand->id,
            'product_variant_id' => $variant->id,
            'slug' => 'aceh-gayo-beans-200g',
            'name' => ['id' => 'Aceh Gayo Biji Kopi', 'en' => 'Aceh Gayo Coffee Beans'],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // 1. Unggah sekali di Varian (circle_image)
        $this->actingAs($admin)
            ->put(route('admin.product-variants.update', $variant), [
                'brand_id' => $brand->id,
                'slug' => $variant->slug,
                'name_id' => 'Aceh Gayo',
                'name_en' => 'Aceh Gayo',
                'circle_image' => UploadedFile::fake()->image('Aceh Gayo Kaleng.png', 500, 500),
                'map_image_selected' => 'assets/images/map-aceh.png',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $variant->refresh();
        $sharedPath = (string) $variant->circle_image;
        $this->assertNotSame('', $sharedPath);
        $this->assertSame('assets/images/map-aceh.png', $variant->map_image);
        Storage::disk('public')->assertExists($sharedPath);

        // 2. Pakai ulang path yang sama di SKU Produk tanpa unggah ulang
        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'brand_id' => $brand->id,
                'product_variant_id' => $variant->id,
                'slug' => $product->slug,
                'name_id' => 'Aceh Gayo Biji Kopi',
                'image_selected' => $sharedPath,
                'is_active' => '1',
            ])
            ->assertRedirect();

        $product->refresh();
        $this->assertSame($sharedPath, $product->image);

        // 3. Hapus foto dari Produk -> file fisik HARUS tetap aman karena masih dipakai Varian
        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'brand_id' => $brand->id,
                'product_variant_id' => $variant->id,
                'slug' => $product->slug,
                'name_id' => 'Aceh Gayo Biji Kopi',
                'remove_image' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $product->refresh();
        $this->assertNull($product->image);
        Storage::disk('public')->assertExists($sharedPath);

        // 4. Hapus ikon dari Varian -> kini tidak ada referensi tersisa, file fisik baru dihapus
        $this->actingAs($admin)
            ->put(route('admin.product-variants.update', $variant), [
                'brand_id' => $brand->id,
                'slug' => $variant->slug,
                'name_id' => 'Aceh Gayo',
                'name_en' => 'Aceh Gayo',
                'remove_circle_image' => '1',
                'remove_map_image' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect();

        $variant->refresh();
        $this->assertNull($variant->circle_image);
        $this->assertNull($variant->map_image);
        Storage::disk('public')->assertMissing($sharedPath);
        // Aset bawaan static tidak pernah terhapus
        $this->assertFileExists(public_path('assets/images/map-aceh.png'));
    }

    public function test_invalid_or_traversal_selected_paths_are_rejected_and_gallery_works_on_news_and_settings(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $validUpload = $this->actingAs($admin)
            ->postJson(route('admin.media-library.upload'), [
                'file' => UploadedFile::fake()->image('Logo Resmi.png', 300, 120),
                'directory' => 'branding',
            ])
            ->assertCreated();
        $validPath = (string) $validUpload->json('item.path');

        // Percobaan path traversal / URL eksternal pada Berita harus diabaikan (image tetap null)
        $this->actingAs($admin)
            ->post(route('admin.news.store'), [
                'title_id' => 'Berita Uji Keamanan Media',
                'body_id' => 'Isi berita pengujian.',
                'published_at' => now()->toDateString(),
                'image_selected' => '../../.env',
                'is_published' => '1',
            ])
            ->assertRedirect();

        $news = NewsArticle::query()->where('slug', 'berita-uji-keamanan-media')->firstOrFail();
        $this->assertNull($news->image);

        // Pilih path valid dari galeri pada Berita
        $this->actingAs($admin)
            ->put(route('admin.news.update', $news), [
                'title_id' => 'Berita Uji Keamanan Media',
                'body_id' => 'Isi berita pengujian.',
                'published_at' => now()->toDateString(),
                'image_selected' => $validPath,
                'is_published' => '1',
            ])
            ->assertRedirect();

        $this->assertSame($validPath, $news->fresh()->image);

        // Pilih path valid dari galeri pada Pengaturan Branding
        SiteSetting::query()->updateOrCreate(
            ['key' => 'logo_main_light'],
            [
                'group' => 'branding',
                'value' => ['value' => ''],
                'is_translatable' => false,
                'type' => 'image',
                'sort_order' => 1,
            ],
        );

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'selected_images' => [
                    'logo_main_light' => $validPath,
                ],
            ])
            ->assertRedirect();

        $this->assertSame($validPath, SiteSetting::query()->where('key', 'logo_main_light')->firstOrFail()->resolvedValue(null, ''));
    }

    public function test_admin_media_manager_supports_bulk_upload_usage_filter_and_safe_deletion(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        // 1. Bulk upload 2 gambar sekaligus ke folder products
        $this->actingAs($admin)
            ->post(route('admin.media.bulk-upload'), [
                'directory' => 'products',
                'profile' => 'standard',
                'files' => [
                    UploadedFile::fake()->image('Bulk Produk Satu.png', 500, 500),
                    UploadedFile::fake()->image('Bulk Produk Dua.png', 500, 500),
                ],
            ])
            ->assertRedirect(route('admin.media.index', ['folder' => 'products']));

        $files = Storage::disk('public')->allFiles('products');
        $this->assertCount(2, $files);
        [$firstPath, $secondPath] = $files;

        // 2. Kaitkan file pertama ke sebuah berita agar berstatus "Dipakai"
        NewsArticle::query()->create([
            'slug' => 'berita-pakai-gambar',
            'title' => ['id' => 'Berita Pakai Gambar', 'en' => 'News Using Image'],
            'excerpt' => ['id' => '', 'en' => ''],
            'body' => ['id' => 'Isi berita.', 'en' => ''],
            'image' => $firstPath,
            'published_at' => now()->toDateString(),
            'is_published' => true,
        ]);

        // 3. Halaman Pustaka Media menampilkan filter dipakai & tidak terpakai dengan tepat
        $this->actingAs($admin)
            ->get(route('admin.media.index', ['folder' => 'products', 'usage' => 'used']))
            ->assertOk()
            ->assertSee(basename($firstPath))
            ->assertDontSee(basename($secondPath));

        $this->actingAs($admin)
            ->get(route('admin.media.index', ['folder' => 'products', 'usage' => 'unused']))
            ->assertOk()
            ->assertSee(basename($secondPath))
            ->assertDontSee(basename($firstPath));

        // 4. Mencoba hapus file yang masih dipakai -> ditolak & file tetap ada
        $this->actingAs($admin)
            ->delete(route('admin.media.destroy'), ['path' => $firstPath])
            ->assertSessionHas('error');
        Storage::disk('public')->assertExists($firstPath);

        // 5. Mencoba hapus aset bawaan statis -> ditolak & file statis tetap ada
        $this->actingAs($admin)
            ->delete(route('admin.media.destroy'), ['path' => 'assets/images/map-aceh.png'])
            ->assertSessionHas('error');
        $this->assertFileExists(public_path('assets/images/map-aceh.png'));

        // 6. Hapus file yang tidak terpakai -> berhasil & terhapus dari penyimpanan
        $this->actingAs($admin)
            ->delete(route('admin.media.destroy'), ['path' => $secondPath])
            ->assertSessionHas('success');
        Storage::disk('public')->assertMissing($secondPath);
    }
}
