<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteData;
use App\Support\SiteReport;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.reports.index', [
            'report' => SiteReport::build($request),
        ]);
    }

    public function pdf(Request $request): Response
    {
        $report = SiteReport::build($request);

        $logoDataUri = null;
        $logoPath = public_path('assets/images/logo-indraco.png');
        if (is_file($logoPath) && is_readable($logoPath)) {
            $raw = file_get_contents($logoPath);
            if ($raw !== false) {
                $logoDataUri = 'data:image/png;base64,'.base64_encode($raw);
            }
        }

        $html = view('admin.reports.pdf', [
            'report' => $report,
            'logoDataUri' => $logoDataUri,
            'companyName' => SiteData::setting('company_name') ?: 'PT. INDRACO GLOBAL INDONESIA',
        ])->render();

        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = sprintf(
            'laporan-situs-indraco-%s-sd-%s.pdf',
            $report['filters']['start_date'],
            $report['filters']['end_date'],
        );

        $disposition = $request->boolean('preview') ? 'inline' : 'attachment';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition.'; filename="'.$filename.'"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function csv(Request $request): StreamedResponse
    {
        $report = SiteReport::build($request);

        $filename = sprintf(
            'laporan-situs-indraco-%s-sd-%s.csv',
            $report['filters']['start_date'],
            $report['filters']['end_date'],
        );

        return response()->streamDownload(static function () use ($report): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar Excel membaca karakter Indonesia dengan tepat
            fwrite($handle, "\xEF\xBB\xBF");

            $write = static function (array $row) use ($handle): void {
                $sanitized = array_map(
                    static fn (mixed $cell): string => self::sanitizeCsvCell((string) $cell),
                    $row,
                );
                fputcsv($handle, $sanitized, ',', '"', '');
            };

            // Ringkasan Utama
            $write(['LAPORAN EFEKTIVITAS SITUS WEB INDRACO GLOBAL']);
            $write(['Periode', $report['filters']['period_label']]);
            $write(['Filter Bahasa', $report['filters']['locale_label']]);
            $write(['Dibuat Pada', $report['generated_at']]);
            $write([]);

            $write(['RINGKASAN METRIK', 'NILAI']);
            $write(['Total Kunjungan (Periode)', $report['visits']['total_views']]);
            $write(['Pengunjung Unik (Periode)', $report['visits']['total_unique']]);
            $write(['Rata-rata Kunjungan Harian', $report['visits']['avg_daily_views']]);
            $write(['Kunjungan Bahasa Indonesia (ID)', $report['visits']['by_locale']['id']]);
            $write(['Kunjungan Bahasa Inggris (EN)', $report['visits']['by_locale']['en']]);
            $write(['Total Pembaca Berita (Kumulatif)', $report['news']['total_views']]);
            $write(['Total Unduhan Brosur (Kumulatif)', $report['downloads']['total_downloads']]);
            $write(['Total Klik Tautan Resmi (Kumulatif)', $report['links']['total_clicks']]);
            $write(['Total Pencarian Produk (Periode)', $report['searches']['total_searches']]);
            $write(['Pelanggan Buletin Baru (Periode)', $report['interactions']['subscribers_period']]);
            $write(['Total Pelanggan Buletin', $report['interactions']['subscribers_total']]);
            $write(['Pesan Kontak Masuk (Periode)', $report['interactions']['messages_period']]);
            $write(['Total Pesan Belum Dibaca', $report['interactions']['messages_unread_total']]);
            $write([]);

            // Kunjungan per Halaman
            $write(['KUNJUNGAN PER HALAMAN (PERIODE)']);
            $write(['Halaman', 'Rute', 'Kunjungan', 'Porsi (%)']);
            foreach ($report['visits']['pages'] as $page) {
                $write([$page['label'], $page['route_name'], $page['views'], $page['share_pct']]);
            }
            $write([]);

            // Kunjungan Harian
            $write(['KUNJUNGAN HARIAN (PERIODE)']);
            $write(['Tanggal', 'Kunjungan', 'Pengunjung Unik']);
            foreach ($report['visits']['daily'] as $day) {
                $write([$day['date'], $day['views'], $day['unique']]);
            }
            $write([]);

            // Pembaca Berita
            $write(['PEMBACA BERITA (KUMULATIF)']);
            $write(['Tanggal Terbit', 'Judul Berita', 'Status', 'Dibaca']);
            foreach ($report['news']['items'] as $article) {
                $write([
                    $article->published_at?->format('Y-m-d') ?? '-',
                    $article->translated('title', 'id'),
                    $article->is_published ? 'Terbit' : 'Draf',
                    (int) $article->views_count,
                ]);
            }
            $write([]);

            // Unduhan Brosur
            $write(['UNDUHAN BROSUR (KUMULATIF)']);
            $write(['Judul Brosur', 'Subjudul (ID)', 'Status', 'Jumlah Unduhan']);
            foreach ($report['downloads']['items'] as $download) {
                $write([
                    $download->title,
                    $download->translated('subtitle', 'id'),
                    $download->is_active ? 'Aktif' : 'Nonaktif',
                    (int) $download->downloads_count,
                ]);
            }
            $write([]);

            // Klik Tautan Resmi
            $write(['KLIK TAUTAN RESMI / LINKTREE (KUMULATIF)']);
            $write(['Judul Tautan', 'URL', 'Status', 'Jumlah Klik']);
            foreach ($report['links']['items'] as $link) {
                $write([
                    $link->title,
                    $link->url,
                    $link->is_active ? 'Aktif' : 'Nonaktif',
                    (int) $link->clicks_count,
                ]);
            }
            $write([]);

            // Kata Kunci Pencarian Produk
            $write(['KATA KUNCI PENCARIAN PRODUK (PERIODE)']);
            $write(['Kata Kunci', 'Jumlah Pencarian', 'Hasil Terakhir']);
            foreach ($report['searches']['items'] as $item) {
                $write([$item['query'], $item['searches'], $item['results_count']]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private static function sanitizeCsvCell(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r\n]/', ltrim($value)) === 1) {
            return "'".$value;
        }

        return $value;
    }
}
