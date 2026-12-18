<?php

namespace Tests\Feature;

use App\Models\NewsArticle;
use App\Support\SiteData;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        SiteData::clearCache();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_primary_public_pages_return_ok_with_seo_and_security_headers(): void
    {
        $paths = [
            '/id',
            '/en',
            '/id/about',
            '/id/products',
            '/id/products/supresso',
            '/id/products/non-supresso',
            '/id/foodservice',
            '/id/equipment',
            '/id/businesses',
            '/id/store',
            '/id/news',
            '/id/downloads',
            '/id/career',
            '/id/contact',
            '/id/privacy',
            '/id/terms',
            '/id/links',
            '/en/links',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
            $response->assertSee('<meta name="description"', false);
            $response->assertSee('<link rel="canonical"', false);
            $response->assertDontSee('template/assets/', false);
        }
    }

    public function test_english_privacy_and_terms_render_english_content(): void
    {
        $this->get('/en/privacy')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Privacy Policy')
            ->assertSee('Interpretation and Definitions');

        $this->get('/en/terms')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Terms and Conditions')
            ->assertSee('Limitation of Liability');
    }

    public function test_sitemap_xml_returns_valid_multilingual_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', false);
        $response->assertSee('hreflang="id"', false);
        $response->assertSee('hreflang="en"', false);
    }

    public function test_hreflang_and_canonical_strip_unrecognized_query_parameters(): void
    {
        $response = $this->get('/id/about?utm_source=test&foo=bar');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('about', ['locale' => 'id']).'">', false);
        $response->assertDontSee('utm_source=test', false);
    }

    public function test_unknown_non_supresso_brand_query_returns_404(): void
    {
        $this->get('/id/products/non-supresso?brand=merek-tidak-ada')->assertNotFound();
    }

    public function test_future_dated_news_articles_are_hidden_from_public_news(): void
    {
        NewsArticle::query()->create([
            'slug' => 'berita-masa-depan',
            'title' => ['id' => 'Berita Terjadwal Masa Depan', 'en' => 'Future Scheduled News'],
            'excerpt' => ['id' => 'Ringkasan', 'en' => 'Summary'],
            'body' => ['id' => 'Isi berita', 'en' => 'News body'],
            'published_at' => now()->addDays(7),
            'is_published' => true,
        ]);

        $this->get('/id/news')
            ->assertOk()
            ->assertDontSee('Berita Terjadwal Masa Depan');
    }

    public function test_links_page_and_footer_navigation_render_seeded_links(): void
    {
        $this->get('/id')
            ->assertOk()
            ->assertSee('href="'.route('links', ['locale' => 'id']).'" target="_blank" rel="noopener noreferrer"', false);

        $this->get('/id/products/supresso')
            ->assertOk()
            ->assertSee('activateHashTarget', false);

        $this->get('/links')
            ->assertRedirect(route('links', ['locale' => 'id']));

        $this->get('/id/links')
            ->assertOk()
            ->assertSee('Website')
            ->assertSee('INDRACO Store')
            ->assertSee('Tokopedia')
            ->assertSee('Shopee')
            ->assertSee('Lazada')
            ->assertSee('Blibli')
            ->assertSee('TikTok Shop')
            ->assertSee('INDONESIA');
    }

    public function test_news_compact_pagination_and_per_page_selector(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            NewsArticle::query()->create([
                'slug' => 'berita-paginasi-'.$i,
                'title' => ['id' => 'Berita Paginasi '.$i, 'en' => 'Paginated News '.$i],
                'excerpt' => ['id' => 'Ringkasan '.$i, 'en' => 'Excerpt '.$i],
                'body' => ['id' => 'Isi berita '.$i, 'en' => 'News body '.$i],
                'published_at' => now()->subDays($i),
                'is_published' => true,
            ]);
        }

        // Default 5 item per halaman dengan ikon navigasi ringkas (tanpa kunci mentah pagination.*)
        $pageOne = $this->get('/id/news');
        $pageOne->assertOk();
        $pageOne->assertDontSee('pagination.previous');
        $pageOne->assertDontSee('pagination.next');
        $pageOne->assertSee('id="news-per-page"', false);
        $pageOne->assertSee('bi-chevron-double-left', false);
        $pageOne->assertSee('bi-chevron-double-right', false);
        $pageOne->assertSee('aria-label="Halaman terakhir"', false);

        // Pilihan per_page=10 dimuat & dipertahankan di tautan paginasi
        $perTen = $this->get('/id/news?per_page=10');
        $perTen->assertOk();
        $perTen->assertSee('option value="10" selected', false);
        $perTen->assertSee('per_page=10', false);

        // Nilai per_page tidak valid aman kembali ke default (7)
        $invalid = $this->get('/id/news?per_page=999');
        $invalid->assertOk();
        $invalid->assertSee('option value="7" selected', false);
    }
}
