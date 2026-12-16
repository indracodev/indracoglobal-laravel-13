<?php

namespace Tests\Feature;

use App\Models\DailyPageView;
use App\Models\DailySearchQuery;
use App\Models\Download;
use App\Models\NewsArticle;
use App\Models\NewsletterSubscriber;
use App\Models\SiteLink;
use App\Models\User;
use App\Support\CsvHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnalyticsAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_page_visits_are_tracked_deduplicated_and_ignore_bots(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->get('/id')
            ->assertOk();

        // Kunjungan ulang oleh pengunjung sama setelah > 60 detik pada hari yang sama tidak boleh menambah unique_visitors
        $this->travel(2)->minutes();

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->get('/id/about')
            ->assertOk();

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.11'])
            ->get('/id')
            ->assertOk();

        $this->withHeaders(['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])
            ->withServerVariables(['REMOTE_ADDR' => '192.0.2.99'])
            ->get('/id')
            ->assertOk();

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->getJson('/id/search/products?q=kopi')
            ->assertOk();

        $today = today()->toDateString();

        $homeRow = DailyPageView::query()
            ->where('visit_date', $today)
            ->where('route_name', 'home')
            ->where('locale', 'id')
            ->first();

        $aboutRow = DailyPageView::query()
            ->where('visit_date', $today)
            ->where('route_name', 'about')
            ->where('locale', 'id')
            ->first();

        $this->assertNotNull($homeRow);
        $this->assertSame(2, $homeRow->views);
        $this->assertSame(2, $homeRow->unique_visitors);

        $this->assertNotNull($aboutRow);
        $this->assertSame(1, $aboutRow->views);
        $this->assertSame(0, $aboutRow->unique_visitors);

        $this->assertDatabaseMissing('daily_page_views', [
            'route_name' => 'search.products',
        ]);
    }

    public function test_news_article_views_are_counted_once_per_visitor_and_displayed_publicly(): void
    {
        $article = NewsArticle::query()->create([
            'slug' => 'pameran-kopi-surabaya',
            'title' => ['id' => 'Pameran Kopi Surabaya', 'en' => 'Surabaya Coffee Expo'],
            'excerpt' => ['id' => 'Ringkasan', 'en' => 'Summary'],
            'body' => ['id' => 'Isi berita lengkap.', 'en' => 'Full news body.'],
            'published_at' => today()->subDay(),
            'is_published' => true,
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.1'])
            ->get('/id/news/'.$article->slug)
            ->assertOk()
            ->assertSee('Dibaca 1 kali');

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.1'])
            ->get('/id/news/'.$article->slug)
            ->assertOk()
            ->assertSee('Dibaca 1 kali');

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.2'])
            ->get('/en/news/'.$article->slug)
            ->assertOk()
            ->assertSee('2 views');

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; bingbot/2.0)'])
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.3'])
            ->get('/id/news/'.$article->slug)
            ->assertOk();

        $this->assertSame(2, $article->fresh()->views_count);
    }

    public function test_brochure_download_increments_downloads_count(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('local')->put('downloads/files/katalog-produk.pdf', '%PDF-1.4 sample');

        $download = Download::query()->create([
            'slug' => 'katalog-produk',
            'title' => 'Katalog Produk',
            'subtitle' => ['id' => 'Katalog resmi', 'en' => 'Official catalog'],
            'file_path' => 'downloads/files/katalog-produk.pdf',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get('/id/downloads/'.$download->slug.'/file')->assertOk();
        $this->get('/en/downloads/'.$download->slug.'/file')->assertOk();

        $this->withHeaders(['User-Agent' => 'curl/8.5.0'])
            ->get('/id/downloads/'.$download->slug.'/file')
            ->assertOk();

        $this->assertSame(2, $download->fresh()->downloads_count);
    }

    public function test_admin_dashboard_and_reporting_views_display_analytics_and_filter_subscribers(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $article = NewsArticle::query()->create([
            'slug' => 'berita-unggulan',
            'title' => ['id' => 'Berita Unggulan INDRACO', 'en' => 'INDRACO Featured News'],
            'excerpt' => ['id' => 'Ringkasan', 'en' => 'Summary'],
            'body' => ['id' => 'Isi berita.', 'en' => 'News body.'],
            'published_at' => today(),
            'is_published' => true,
        ]);
        NewsArticle::query()->whereKey($article->id)->update(['views_count' => 42]);

        $download = Download::query()->create([
            'slug' => 'brosur-profil',
            'title' => 'Profil Perusahaan',
            'subtitle' => ['id' => 'Profil', 'en' => 'Profile'],
            'file_path' => 'downloads/files/brosur-profil.pdf',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        Download::query()->whereKey($download->id)->update(['downloads_count' => 17]);

        DailyPageView::query()->create([
            'visit_date' => today()->toDateString(),
            'route_name' => 'home',
            'locale' => 'id',
            'views' => 25,
            'unique_visitors' => 12,
        ]);

        NewsletterSubscriber::query()->create([
            'email' => 'pembaca-id@example.com',
            'locale' => 'id',
            'subscribed_at' => now(),
        ]);

        NewsletterSubscriber::query()->create([
            'email' => 'reader-en@example.com',
            'locale' => 'en',
            'subscribed_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tren Kunjungan (14 Hari Terakhir)')
            ->assertSee('Berita Terpopuler')
            ->assertSee('Berita Unggulan INDRACO')
            ->assertSee('Beranda')
            ->assertSee('42')
            ->assertSee('17');

        $this->actingAs($admin)
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Dibaca')
            ->assertSee('42');

        $this->actingAs($admin)
            ->get(route('admin.downloads.index'))
            ->assertOk()
            ->assertSee('Unduhan')
            ->assertSee('17');

        $this->actingAs($admin)
            ->get(route('admin.subscribers.index', ['locale' => 'id']))
            ->assertOk()
            ->assertSee('pembaca-id@example.com')
            ->assertDontSee('reader-en@example.com');

        $this->actingAs($admin)
            ->getJson(route('admin.subscribers.emails', ['locale' => 'id']))
            ->assertOk()
            ->assertExactJson([
                'count' => 1,
                'truncated' => false,
                'emails' => ['pembaca-id@example.com'],
            ]);

        $exportResponse = $this->actingAs($admin)
            ->get(route('admin.subscribers.export', ['locale' => 'en']))
            ->assertOk();

        $this->assertStringContainsString('no-store', (string) $exportResponse->headers->get('Cache-Control'));
        $csv = $exportResponse->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('reader-en@example.com', $csv);
        $this->assertStringNotContainsString('pembaca-id@example.com', $csv);
    }

    public function test_site_link_clicks_and_product_search_queries_are_tracked(): void
    {
        $activeLink = SiteLink::query()->create([
            'title' => 'INDRACO Store',
            'url' => 'https://indracostore.com',
            'icon' => 'bi-shop',
            'open_in_new_tab' => true,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $inactiveLink = SiteLink::query()->create([
            'title' => 'Nonaktif',
            'url' => 'https://example.com',
            'icon' => 'bi-link-45deg',
            'open_in_new_tab' => true,
            'sort_order' => 2,
            'is_active' => false,
        ]);

        // Klik cepat berulang dari pengunjung sama dideduplikasi; pengunjung berbeda tetap dihitung
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.10'])
            ->get('/id/links/'.$activeLink->id.'/go')
            ->assertRedirect('https://indracostore.com');

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.10'])
            ->get('/id/links/'.$activeLink->id.'/go')
            ->assertRedirect('https://indracostore.com');

        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])
            ->withServerVariables(['REMOTE_ADDR' => '198.51.100.11'])
            ->get('/id/links/'.$activeLink->id.'/go')
            ->assertRedirect('https://indracostore.com');

        $this->flushHeaders();

        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.12'])
            ->get('/id/links/'.$activeLink->id.'/go')
            ->assertRedirect('https://indracostore.com');

        $this->get('/id/links/'.$inactiveLink->id.'/go')->assertNotFound();

        $this->assertSame(2, $activeLink->fresh()->clicks_count);
        $this->assertDatabaseMissing('daily_page_views', [
            'route_name' => 'links.redirect',
        ]);

        // Pencarian produk (normalisasi huruf kecil, deduplikasi pengunjung sama, abaikan 1 huruf & bot)
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->getJson('/id/search/products?q=%20%20Supresso%20%20')
            ->assertOk();

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->getJson('/id/search/products?q=supresso')
            ->assertOk();

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.11'])
            ->getJson('/id/search/products?q=SUPRESSO')
            ->assertOk();

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.12'])
            ->getJson('/id/search/products?q=a')
            ->assertOk();

        $this->withHeaders(['User-Agent' => 'curl/8.5.0'])
            ->withServerVariables(['REMOTE_ADDR' => '203.0.113.13'])
            ->getJson('/id/search/products?q=supresso')
            ->assertOk();

        $searchRow = DailySearchQuery::query()
            ->where('search_date', today()->toDateString())
            ->where('query', 'supresso')
            ->where('locale', 'id')
            ->first();

        $this->assertNotNull($searchRow);
        $this->assertSame(2, $searchRow->searches);
        $this->assertDatabaseMissing('daily_search_queries', ['query' => 'a']);
    }

    public function test_admin_reports_page_pdf_download_and_csv_export_work(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        DailyPageView::query()->create([
            'visit_date' => today()->toDateString(),
            'route_name' => 'home',
            'locale' => 'id',
            'views' => 30,
            'unique_visitors' => 15,
        ]);

        DailySearchQuery::query()->create([
            'search_date' => today()->toDateString(),
            'query' => 'aceh gayo',
            'locale' => 'id',
            'searches' => 9,
            'last_results_count' => 3,
        ]);

        $link = SiteLink::query()->create([
            'title' => 'Tokopedia INDRACO',
            'url' => 'https://tokopedia.com/indraco',
            'icon' => 'tokopedia',
            'open_in_new_tab' => true,
            'sort_order' => 1,
            'is_active' => true,
        ]);
        SiteLink::query()->whereKey($link->id)->update(['clicks_count' => 14]);

        // Guest diarahkan ke halaman login
        $this->get(route('admin.reports.index'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.pdf'))->assertRedirect(route('login'));
        $this->get(route('admin.reports.csv'))->assertRedirect(route('login'));

        // Halaman web laporan
        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['range' => '7d', 'locale' => 'id']))
            ->assertOk()
            ->assertSee('Laporan Situs')
            ->assertSee('Beranda')
            ->assertSee('Tokopedia INDRACO')
            ->assertSee('aceh gayo')
            ->assertSee('Unduh PDF');

        // Unduh laporan PDF
        $pdfResponse = $this->actingAs($admin)
            ->get(route('admin.reports.pdf', ['range' => '7d', 'locale' => 'id']))
            ->assertOk();

        $pdfResponse->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());

        // Ekspor laporan CSV
        $csvResponse = $this->actingAs($admin)
            ->get(route('admin.reports.csv', ['range' => '7d', 'locale' => 'id']))
            ->assertOk();

        $this->assertStringContainsString('no-store', (string) $csvResponse->headers->get('Cache-Control'));
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('LAPORAN EFEKTIVITAS SITUS WEB INDRACO GLOBAL', $csvContent);
        $this->assertStringContainsString('Tokopedia INDRACO', $csvContent);
        $this->assertStringContainsString('aceh gayo', $csvContent);

        // Rentang tanggal kustom di masa depan dibatasi aman ke hari ini (tidak menghasilkan repeat(0, ...))
        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'range' => 'custom',
                'start_date' => '2099-01-01',
                'end_date' => '2099-01-10',
            ]))
            ->assertOk()
            ->assertDontSee('repeat(0,', false)
            ->assertSee('repeat(1,', false);

        // Redirect root locale tidak boleh di-cache publik
        $rootRedirect = $this->get('/')->assertRedirect();
        $this->assertStringContainsString('no-store', (string) $rootRedirect->headers->get('Cache-Control'));
        $this->assertStringContainsString('Accept-Language', (string) $rootRedirect->headers->get('Vary'));

        // Tanggal kalender tidak valid (2026-02-31) jatuh kembali aman ke rentang 30 hari default
        $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'range' => 'custom',
                'start_date' => '2026-02-31',
                'end_date' => '2026-03-01',
            ]))
            ->assertOk()
            ->assertDontSee('03 Mar 2026');

        // CsvHelper menetralisasi karakter kontrol di awal sel mentah (\t, \r, \n)
        $this->assertSame("'\tfoo", CsvHelper::sanitizeCell("\tfoo"));
        $this->assertSame("'=SUM(A1)", CsvHelper::sanitizeCell('=SUM(A1)'));
    }
}
