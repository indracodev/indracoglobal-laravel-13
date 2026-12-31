<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\ContactMessage;
use App\Models\NewsArticle;
use App\Models\ProductBanner;
use App\Models\ProductCategory;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Models\User;
use App\Models\Vcard;
use App\Support\QrCode;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminQualityOfLifeTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $email): User
    {
        $user = User::factory()->create([
            'email' => $email,
            'password' => 'SecretPass123!',
        ]);
        $user->assignRole($role);
        $user->save();

        return $user;
    }

    public function test_vcard_qr_svg_endpoint_and_iso_matrix_integrity(): void
    {
        $vcardAdmin = $this->createUser(User::ROLE_VCARD_ADMIN, 'qr-vcard@indracoglobal.com');
        $vcard = Vcard::query()->create([
            'short_name' => 'Haryadi',
            'full_name' => 'Haryadi T. Djanto',
            'job_title' => 'Chief Executive Officer',
            'email' => 'htd@indracoglobal.com',
            'phone' => '+62 811 310 060',
            'slug' => 'k3v1n',
            'is_active' => true,
        ]);

        // Inline preview for Admin vCard
        $inline = $this->actingAs($vcardAdmin)->get(route('admin.vcards.qr', $vcard));
        $inline->assertOk();
        $inline->assertHeader('Content-Type', 'image/svg+xml; charset=UTF-8');
        $inline->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('inline; filename="qr-vcard-k3v1n.svg"', (string) $inline->headers->get('Content-Disposition'));
        $this->assertNotFalse(simplexml_load_string((string) $inline->getContent()));

        // Download mode sends attachment disposition
        $download = $this->actingAs($vcardAdmin)->get(route('admin.vcards.qr', ['vcard' => $vcard, 'download' => 1]));
        $download->assertOk();
        $this->assertStringContainsString('attachment; filename="qr-vcard-k3v1n.svg"', (string) $download->headers->get('Content-Disposition'));

        // Verify matrix invariants across short, medium, and long URLs (Versions 1..10)
        foreach ([
            'https://icg.id/v/a',
            'https://indracoglobal.com/vcard/k3v1n',
            'https://indracoglobal.com/vcard/'.str_repeat('long-employee-slug-', 6),
        ] as $payload) {
            $matrix = QrCode::encodeMatrix($payload);
            $size = count($matrix);
            $this->assertGreaterThanOrEqual(21, $size);
            $this->assertSame(0, ($size - 17) % 4);

            // Top-left 7x7 finder center & dark module (x=8, y=size-8)
            $this->assertTrue($matrix[3][3]);
            $this->assertTrue($matrix[0][0]);
            $this->assertFalse($matrix[1][1]);
            $this->assertTrue($matrix[$size - 8][8]);
        }
    }

    public function test_contact_messages_mark_all_read_and_mark_unread_with_role_isolation(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, 'cm-admin@indracoglobal.com');
        $vcardAdmin = $this->createUser(User::ROLE_VCARD_ADMIN, 'cm-vcard@indracoglobal.com');

        $msg1 = ContactMessage::query()->create([
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'title' => 'Tanya Produk',
            'message' => 'Halo INDRACO',
            'is_read' => false,
        ]);
        $msg2 = ContactMessage::query()->create([
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'title' => 'Kerjasama',
            'message' => 'Mohon info distributor',
            'is_read' => false,
        ]);

        // vCard admin is strictly forbidden
        $this->actingAs($vcardAdmin)->patch(route('admin.contact-messages.mark-all-read'))->assertForbidden();
        $this->actingAs($vcardAdmin)->patch(route('admin.contact-messages.mark-unread', $msg1))->assertForbidden();

        // Mark all read
        $this->actingAs($admin)
            ->patch(route('admin.contact-messages.mark-all-read'))
            ->assertRedirect(route('admin.contact-messages.index'));

        $this->assertTrue($msg1->fresh()->is_read);
        $this->assertTrue($msg2->fresh()->is_read);
        $this->assertSame(0, SiteData::unreadMessagesCount());

        // Mark single message back to unread
        $this->actingAs($admin)
            ->patch(route('admin.contact-messages.mark-unread', $msg1))
            ->assertRedirect(route('admin.contact-messages.index'));

        $this->assertFalse($msg1->fresh()->is_read);
        $this->assertSame(1, SiteData::unreadMessagesCount());
    }

    public function test_media_purge_unused_removes_only_unreferenced_uploads_and_protects_used_and_vcards(): void
    {
        Storage::fake('public');

        $admin = $this->createUser(User::ROLE_ADMIN, 'media-admin@indracoglobal.com');
        $vcardAdmin = $this->createUser(User::ROLE_VCARD_ADMIN, 'media-vcard@indracoglobal.com');

        Storage::disk('public')->put('media/used-news.webp', 'fake-used');
        Storage::disk('public')->put('media/custom-favicon.ico', 'fake-ico');
        Storage::disk('public')->put('media/orphan-1.webp', 'fake-orphan-1');
        Storage::disk('public')->put('media/orphan-2.webp', 'fake-orphan-2');
        Storage::disk('public')->put('vcards/emp-photo.webp', 'fake-vcard');

        NewsArticle::query()->create([
            'slug' => 'berita-pakai-gambar',
            'published_at' => now()->toDateString(),
            'title' => ['id' => 'Berita Uji', 'en' => 'Test News'],
            'image' => 'media/used-news.webp',
            'is_published' => true,
        ]);

        SiteSetting::query()->updateOrCreate(
            ['key' => 'site_favicon'],
            [
                'group' => 'branding',
                'type' => 'icon',
                'is_translatable' => false,
                'sort_order' => 1,
                'value' => ['value' => 'media/custom-favicon.ico'],
            ],
        );

        // vCard admin cannot purge CMS media
        $this->actingAs($vcardAdmin)->delete(route('admin.media.purge-unused'))->assertForbidden();

        // Full admin purges unused media
        $this->actingAs($admin)
            ->delete(route('admin.media.purge-unused'))
            ->assertRedirect(route('admin.media.index'));

        Storage::disk('public')->assertExists('media/used-news.webp');
        Storage::disk('public')->assertExists('media/custom-favicon.ico');
        Storage::disk('public')->assertExists('vcards/emp-photo.webp');
        Storage::disk('public')->assertMissing('media/orphan-1.webp');
        Storage::disk('public')->assertMissing('media/orphan-2.webp');
    }

    public function test_public_preview_links_render_only_for_published_news_and_active_brands(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, 'prev-admin@indracoglobal.com');

        $published = NewsArticle::query()->create([
            'slug' => 'berita-terbit',
            'published_at' => now()->toDateString(),
            'title' => ['id' => 'Berita Terbit', 'en' => 'Published News'],
            'is_published' => true,
        ]);
        $draft = NewsArticle::query()->create([
            'slug' => 'berita-draf',
            'published_at' => now()->toDateString(),
            'title' => ['id' => 'Berita Draf', 'en' => 'Draft News'],
            'is_published' => false,
        ]);

        $cat = ProductCategory::query()->create([
            'slug' => 'kopi',
            'name' => ['id' => 'Kopi', 'en' => 'Coffee'],
            'sort_order' => 1,
        ]);
        $activeBrand = Brand::query()->create([
            'product_category_id' => $cat->id,
            'slug' => 'ucafe',
            'name' => 'UCAFÉ',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $inactiveBrand = Brand::query()->create([
            'product_category_id' => $cat->id,
            'slug' => 'balicafe',
            'name' => 'BaliCafé',
            'layout_type' => Brand::LAYOUT_STANDARD,
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.news.edit', $published))
            ->assertOk()
            ->assertSee(route('news', ['locale' => 'id', 'slug' => 'berita-terbit']), false);

        $this->actingAs($admin)
            ->get(route('admin.news.edit', $draft))
            ->assertOk()
            ->assertDontSee(route('news', ['locale' => 'id', 'slug' => 'berita-draf']), false);

        $this->actingAs($admin)
            ->get(route('admin.brands.edit', $activeBrand))
            ->assertOk()
            ->assertSee(route('products.non-supresso', ['locale' => 'id', 'brand' => 'ucafe']), false);

        $this->actingAs($admin)
            ->get(route('admin.brands.edit', $inactiveBrand))
            ->assertOk()
            ->assertDontSee(route('products.non-supresso', ['locale' => 'id', 'brand' => 'balicafe']), false);
    }

    public function test_inline_status_switch_works_across_admin_tables_including_news_and_blocks_vcard_admin(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, 'switch-admin@indracoglobal.com');
        $vcardAdmin = $this->createUser(User::ROLE_VCARD_ADMIN, 'switch-vcard@indracoglobal.com');

        $banner = ProductBanner::query()->create([
            'title' => ['id' => 'Spanduk Uji', 'en' => 'Test Banner'],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $article = NewsArticle::query()->create([
            'slug' => 'berita-sakelar',
            'published_at' => now()->toDateString(),
            'title' => ['id' => 'Berita Sakelar', 'en' => 'Switch News'],
            'is_published' => true,
        ]);

        $social = SocialLink::query()->create([
            'platform' => 'instagram',
            'name' => 'Instagram',
            'url' => 'https://instagram.com/indraco',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // vCard admin is strictly forbidden (403)
        $this->actingAs($vcardAdmin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'product-banners', 'id' => $banner->id]), ['is_active' => false])
            ->assertForbidden();

        // Full admin toggles ProductBanner (is_active)
        $this->actingAs($admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'product-banners', 'id' => $banner->id]), ['is_active' => false])
            ->assertOk()
            ->assertJson(['is_active' => false]);
        $this->assertFalse($banner->fresh()->is_active);

        // Full admin toggles NewsArticle (is_published)
        $this->actingAs($admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'news', 'id' => $article->id]), ['is_active' => false])
            ->assertOk()
            ->assertJson(['is_active' => false]);
        $this->assertFalse($article->fresh()->is_published);

        // Full admin toggles SocialLink (is_active)
        $this->actingAs($admin)
            ->patchJson(route('admin.catalog-status.update', ['resource' => 'social-links', 'id' => $social->id]), ['is_active' => false])
            ->assertOk()
            ->assertJson(['is_active' => false]);
        $this->assertFalse($social->fresh()->is_active);

        // Protected resources not in allowlist return 404
        $this->actingAs($admin)
            ->patchJson('/admin/catalog-status/pages/1', ['is_active' => false])
            ->assertNotFound();

        // Verify upgraded index views render cleanly with inline status toggles
        foreach ([
            'admin.product-banners.index',
            'admin.foodservices.index',
            'admin.equipment-categories.index',
            'admin.equipment-items.index',
            'admin.product-categories.index',
            'admin.product-types.index',
            'admin.packaging-types.index',
            'admin.grammages.index',
            'admin.news.index',
            'admin.downloads.index',
            'admin.online-stores.index',
            'admin.social-links.index',
            'admin.links.index',
            'admin.sales-contacts.index',
            'admin.factories.index',
            'admin.career-portals.index',
        ] as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('id="adminConfirmModal"', false)
                ->assertSee('id="adminToastContainer"', false);
        }

        // Inline sort order works on extended resources and blocks vcard_admin
        $this->actingAs($vcardAdmin)
            ->patchJson(route('admin.catalog-sort.update', ['resource' => 'product-banners']), [
                'items' => [['id' => $banner->id, 'sort_order' => 5]],
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->patchJson(route('admin.catalog-sort.update', ['resource' => 'product-banners']), [
                'items' => [['id' => $banner->id, 'sort_order' => 5]],
            ])
            ->assertOk()
            ->assertJson(['updated' => 1]);
        $this->assertSame(5, $banner->fresh()->sort_order);

        $this->actingAs($admin)
            ->patchJson(route('admin.catalog-sort.update', ['resource' => 'social-links']), [
                'items' => [['id' => $social->id, 'sort_order' => 3]],
            ])
            ->assertOk()
            ->assertJson(['updated' => 1]);
        $this->assertSame(3, $social->fresh()->sort_order);

        $this->actingAs($admin)
            ->patchJson('/admin/catalog-sort/users', [
                'items' => [['id' => 1, 'sort_order' => 1]],
            ])
            ->assertNotFound();
    }
}
