<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <title>Laporan Efektivitas Situs Web — {{ $companyName }}</title>
   <style>
      @page {
         margin: 18mm 16mm 18mm 16mm;
      }

      body {
         font-family: "DejaVu Sans", sans-serif;
         font-size: 9.5pt;
         line-height: 1.45;
         color: #262626;
         margin: 0;
      }

      .header {
         border-bottom: 2px solid #01645b;
         padding-bottom: 10px;
         margin-bottom: 14px;
      }

      .header-table {
         width: 100%;
         border-collapse: collapse;
      }

      .header-table td {
         vertical-align: top;
      }

      .logo {
         height: 28px;
         width: auto;
      }

      .doc-title {
         font-size: 13pt;
         font-weight: bold;
         color: #01645b;
         margin: 0 0 2px 0;
      }

      .doc-subtitle {
         font-size: 8.5pt;
         color: #525252;
         margin: 0;
      }

      .accent-line {
         width: 48px;
         height: 3px;
         background-color: #fd4f00;
         margin-top: 6px;
      }

      .meta-box {
         background-color: #f4f4f4;
         padding: 8px 10px;
         margin-bottom: 14px;
         font-size: 8.5pt;
      }

      .meta-table {
         width: 100%;
         border-collapse: collapse;
      }

      .meta-table td {
         padding: 2px 4px;
      }

      .section-title {
         font-size: 10.5pt;
         font-weight: bold;
         color: #01645b;
         border-bottom: 1px solid #d4d4d4;
         padding-bottom: 3px;
         margin: 16px 0 8px 0;
      }

      .kpi-table {
         width: 100%;
         border-collapse: separate;
         border-spacing: 6px;
         margin: 0 -6px 10px -6px;
      }

      .kpi-cell {
         width: 33.33%;
         border: 1px solid #d4d4d4;
         padding: 8px 10px;
         vertical-align: top;
      }

      .kpi-label {
         font-size: 7.5pt;
         text-transform: uppercase;
         color: #525252;
         margin-bottom: 3px;
      }

      .kpi-value {
         font-size: 14pt;
         font-weight: bold;
         color: #262626;
         margin-bottom: 2px;
      }

      .kpi-sub {
         font-size: 7.5pt;
         color: #525252;
      }

      table.data-table {
         width: 100%;
         border-collapse: collapse;
         margin-bottom: 10px;
         font-size: 8.5pt;
      }

      table.data-table th {
         background-color: #f4f4f4;
         color: #262626;
         font-weight: bold;
         text-align: left;
         padding: 6px 8px;
         border-top: 1px solid #bdbdbd;
         border-bottom: 1px solid #bdbdbd;
      }

      table.data-table td {
         padding: 5px 8px;
         border-bottom: 1px solid #e5e5e5;
         vertical-align: top;
      }

      .text-right {
         text-align: right;
      }

      .text-muted {
         color: #666666;
      }

      .small {
         font-size: 7.8pt;
      }

      .badge {
         display: inline-block;
         padding: 1px 6px;
         font-size: 7.5pt;
         border-radius: 3px;
         background-color: #e8f3f1;
         color: #01645b;
      }

      .badge-muted {
         background-color: #eeeeee;
         color: #525252;
      }

      .badge-accent {
         background-color: #fff0e8;
         color: #c23d00;
      }

      .bar-track {
         width: 80px;
         height: 6px;
         background-color: #ececec;
         display: inline-block;
         vertical-align: middle;
      }

      .bar-fill {
         height: 6px;
         background-color: #01645b;
      }

      .footer {
         position: fixed;
         bottom: -10mm;
         left: 0;
         right: 0;
         border-top: 1px solid #d4d4d4;
         padding-top: 4px;
         font-size: 7.5pt;
         color: #666666;
      }

      .page-break {
         page-break-before: always;
      }
   </style>
</head>

<body>
   @php
      $filters = $report['filters'];
      $visits = $report['visits'];
      $news = $report['news'];
      $downloads = $report['downloads'];
      $links = $report['links'];
      $searches = $report['searches'];
      $interactions = $report['interactions'];

      $localeTotal = $visits['by_locale']['id'] + $visits['by_locale']['en'];
      $idShare = $localeTotal > 0 ? round(($visits['by_locale']['id'] / $localeTotal) * 100, 1) : 0;
      $enShare = $localeTotal > 0 ? round(($visits['by_locale']['en'] / $localeTotal) * 100, 1) : 0;
      $activeDays = array_slice(
          array_values(array_filter($visits['daily'], static fn (array $d): bool => $d['views'] > 0)),
          0,
          31,
      );
   @endphp

   <div class="footer">
      <table style="width: 100%; border-collapse: collapse;">
         <tr>
            <td>{{ $companyName }} &mdash; Laporan Internal Efektivitas Situs Web</td>
            <td class="text-right">Dibuat: {{ $report['generated_at'] }}</td>
         </tr>
      </table>
   </div>

   <div class="header">
      <table class="header-table">
         <tr>
            <td>
               <p class="doc-title">LAPORAN EFEKTIVITAS SITUS WEB</p>
               <p class="doc-subtitle">{{ $companyName }}</p>
               <div class="accent-line"></div>
            </td>
            <td class="text-right">
               @if ($logoDataUri)
                  <img src="{{ $logoDataUri }}" alt="Logo INDRACO" class="logo">
               @endif
            </td>
         </tr>
      </table>
   </div>

   <div class="meta-box">
      <table class="meta-table">
         <tr>
            <td><strong>Periode Laporan:</strong> {{ $filters['period_label'] }} ({{ $filters['days_count'] }} hari)</td>
            <td class="text-right"><strong>Filter Bahasa:</strong> {{ $filters['locale_label'] }}</td>
         </tr>
         <tr>
            <td><strong>Proporsi Kunjungan Bahasa:</strong> ID {{ number_format($visits['by_locale']['id']) }} ({{ $idShare }}%) &middot; EN {{ number_format($visits['by_locale']['en']) }} ({{ $enShare }}%)</td>
            <td class="text-right"><strong>Tanggal Cetak:</strong> {{ $report['generated_at'] }}</td>
         </tr>
      </table>
   </div>

   <div class="section-title">1. Ringkasan Eksekutif</div>
   <table class="kpi-table">
      <tr>
         <td class="kpi-cell">
            <div class="kpi-label">Kunjungan Situs (Periode)</div>
            <div class="kpi-value">{{ number_format($visits['total_views']) }}</div>
            <div class="kpi-sub">Pengunjung unik: {{ number_format($visits['total_unique']) }} &middot; Rata-rata {{ number_format($visits['avg_daily_views'], 1) }}/hari</div>
         </td>
         <td class="kpi-cell">
            <div class="kpi-label">Pembaca Berita (Kumulatif)</div>
            <div class="kpi-value">{{ number_format($news['total_views']) }}</div>
            <div class="kpi-sub">Dari {{ number_format($news['published_articles']) }} artikel terbit</div>
         </td>
         <td class="kpi-cell">
            <div class="kpi-label">Unduhan Brosur (Kumulatif)</div>
            <div class="kpi-value">{{ number_format($downloads['total_downloads']) }}</div>
            <div class="kpi-sub">Dari {{ number_format($downloads['total_files']) }} berkas PDF</div>
         </td>
      </tr>
      <tr>
         <td class="kpi-cell">
            <div class="kpi-label">Pelanggan Buletin</div>
            <div class="kpi-value">{{ number_format($interactions['subscribers_total']) }}</div>
            <div class="kpi-sub">+{{ number_format($interactions['subscribers_period']) }} pada periode (ID: {{ $interactions['subscribers_all_id'] }}, EN: {{ $interactions['subscribers_all_en'] }})</div>
         </td>
         <td class="kpi-cell">
            <div class="kpi-label">Pesan Kontak Masuk</div>
            <div class="kpi-value">{{ number_format($interactions['messages_period']) }}</div>
            <div class="kpi-sub">Total keseluruhan: {{ number_format($interactions['messages_total']) }} &middot; Belum dibaca: {{ number_format($interactions['messages_unread_total']) }}</div>
         </td>
         <td class="kpi-cell">
            <div class="kpi-label">Klik Tautan &amp; Pencarian</div>
            <div class="kpi-value">{{ number_format($links['total_clicks']) }}</div>
            <div class="kpi-sub">Klik tautan resmi &middot; {{ number_format($searches['total_searches']) }} pencarian produk</div>
         </td>
      </tr>
   </table>

   <div class="section-title">2. Kunjungan per Halaman (Periode)</div>
   <table class="data-table">
      <thead>
         <tr>
            <th>Halaman</th>
            <th>Rute</th>
            <th class="text-right">Kunjungan</th>
            <th class="text-right">Porsi</th>
         </tr>
      </thead>
      <tbody>
         @forelse ($visits['pages'] as $page)
            <tr>
               <td><strong>{{ $page['label'] }}</strong></td>
               <td class="text-muted">{{ $page['route_name'] }}</td>
               <td class="text-right">{{ number_format($page['views']) }}</td>
               <td class="text-right">
                  <span class="bar-track"><span class="bar-fill" style="display: block; width: {{ min(100, max(2, $page['share_pct'])) }}%;"></span></span>
                  {{ number_format($page['share_pct'], 1) }}%
               </td>
            </tr>
         @empty
            <tr>
               <td colspan="4" class="text-muted">Belum ada data kunjungan halaman pada periode ini.</td>
            </tr>
         @endforelse
      </tbody>
   </table>

   @if (count($activeDays) > 0)
      <div class="section-title">3. Rekap Kunjungan Harian Aktif</div>
      <table class="data-table">
         <thead>
            <tr>
               <th>Tanggal</th>
               <th class="text-right">Kunjungan</th>
               <th class="text-right">Pengunjung Unik</th>
            </tr>
         </thead>
         <tbody>
            @foreach ($activeDays as $day)
               <tr>
                  <td>{{ $day['label'] }}</td>
                  <td class="text-right">{{ number_format($day['views']) }}</td>
                  <td class="text-right">{{ number_format($day['unique']) }}</td>
               </tr>
            @endforeach
         </tbody>
      </table>
   @endif

   <div class="section-title">4. Pembaca Berita &amp; Acara (Kumulatif)</div>
   <table class="data-table">
      <thead>
         <tr>
            <th>Tanggal</th>
            <th>Judul Berita</th>
            <th>Status</th>
            <th class="text-right">Dibaca</th>
         </tr>
      </thead>
      <tbody>
         @forelse ($news['items']->take(20) as $article)
            <tr>
               <td style="white-space: nowrap;">{{ $article->published_at?->format('d/m/Y') ?? '—' }}</td>
               <td>{{ $article->translated('title', 'id') }}</td>
               <td>
                  <span class="badge {{ $article->is_published ? '' : 'badge-muted' }}">
                     {{ $article->is_published ? 'Terbit' : 'Draf' }}
                  </span>
               </td>
               <td class="text-right"><strong>{{ number_format((int) $article->views_count) }}</strong></td>
            </tr>
         @empty
            <tr>
               <td colspan="4" class="text-muted">Belum ada data berita.</td>
            </tr>
         @endforelse
      </tbody>
   </table>

   <div class="section-title">5. Unduhan Brosur PDF (Kumulatif)</div>
   <table class="data-table">
      <thead>
         <tr>
            <th>Judul Brosur</th>
            <th>Subjudul</th>
            <th>Status</th>
            <th class="text-right">Unduhan</th>
         </tr>
      </thead>
      <tbody>
         @forelse ($downloads['items'] as $download)
            <tr>
               <td><strong>{{ $download->title }}</strong></td>
               <td class="text-muted">{{ $download->translated('subtitle', 'id') }}</td>
               <td>
                  <span class="badge {{ $download->is_active ? '' : 'badge-muted' }}">
                     {{ $download->is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
               </td>
               <td class="text-right"><strong>{{ number_format((int) $download->downloads_count) }}</strong></td>
            </tr>
         @empty
            <tr>
               <td colspan="4" class="text-muted">Belum ada data brosur.</td>
            </tr>
         @endforelse
      </tbody>
   </table>

   <div class="section-title">6. Klik Tautan Resmi / Linktree (Kumulatif)</div>
   <table class="data-table">
      <thead>
         <tr>
            <th>Judul Tautan</th>
            <th>URL Tujuan</th>
            <th class="text-right">Klik</th>
         </tr>
      </thead>
      <tbody>
         @forelse ($links['items'] as $link)
            <tr>
               <td><strong>{{ $link->title }}</strong></td>
               <td class="text-muted small">{{ \Illuminate\Support\Str::limit($link->url, 55) }}</td>
               <td class="text-right"><strong>{{ number_format((int) $link->clicks_count) }}</strong></td>
            </tr>
         @empty
            <tr>
               <td colspan="3" class="text-muted">Belum ada data tautan resmi.</td>
            </tr>
         @endforelse
      </tbody>
   </table>

   <div class="section-title">7. Kata Kunci Pencarian Produk (Periode)</div>
   <table class="data-table">
      <thead>
         <tr>
            <th>Kata Kunci</th>
            <th class="text-right">Jumlah Pencarian</th>
            <th class="text-right">Hasil Terakhir</th>
         </tr>
      </thead>
      <tbody>
         @forelse (array_slice($searches['items'], 0, 20) as $item)
            <tr>
               <td><strong>{{ $item['query'] }}</strong></td>
               <td class="text-right">{{ number_format($item['searches']) }}</td>
               <td class="text-right">
                  @if ($item['results_count'] === 0)
                     <span class="badge badge-accent">0 hasil</span>
                  @else
                     {{ number_format($item['results_count']) }} produk
                  @endif
               </td>
            </tr>
         @empty
            <tr>
               <td colspan="3" class="text-muted">Belum ada pencarian produk tercatat pada periode ini.</td>
            </tr>
         @endforelse
      </tbody>
   </table>
</body>

</html>
