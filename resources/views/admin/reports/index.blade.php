@extends('layouts.admin')

@section('title', 'Laporan Situs')
@section('page-title', 'Laporan Situs')

@section('content')
   @include('admin.partials.flash-alerts')

   @php
      $filters = $report['filters'];
      $visits = $report['visits'];
      $news = $report['news'];
      $downloads = $report['downloads'];
      $links = $report['links'];
      $searches = $report['searches'];
      $interactions = $report['interactions'];

      $exportQuery = array_filter([
          'range' => $filters['range'],
          'start_date' => $filters['range'] === 'custom' ? $filters['start_date'] : null,
          'end_date' => $filters['range'] === 'custom' ? $filters['end_date'] : null,
          'locale' => $filters['locale'],
      ], static fn (mixed $v): bool => $v !== null && $v !== '');

      $localeTotal = $visits['by_locale']['id'] + $visits['by_locale']['en'];
      $idShare = $localeTotal > 0 ? round(($visits['by_locale']['id'] / $localeTotal) * 100, 1) : 0;
      $enShare = $localeTotal > 0 ? round(($visits['by_locale']['en'] / $localeTotal) * 100, 1) : 0;
   @endphp

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-file-earmark-bar-graph"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">Laporan Situs</h1>
            <p class="text-body-secondary small mb-0">
               Periode <strong>{{ $filters['period_label'] }}</strong> &middot; {{ $filters['locale_label'] }}
            </p>
         </div>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         <a href="{{ route('admin.reports.csv', $exportQuery) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i> Ekspor CSV
         </a>
         <a href="{{ route('admin.reports.pdf', $exportQuery) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh PDF
         </a>
      </div>
   </div>

   {{-- Filter Periode & Bahasa --}}
   <section class="mb-4" aria-label="Filter laporan">
      <form method="get" action="{{ route('admin.reports.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-lg-auto">
               <span class="form-label d-block small text-body-secondary mb-1">Periode Cepat</span>
               <div class="btn-group btn-group-sm" role="group" aria-label="Pilihan periode cepat">
                  @foreach (['7d' => '7 Hari', '30d' => '30 Hari', '90d' => '90 Hari'] as $key => $label)
                     <a href="{{ route('admin.reports.index', array_filter(['range' => $key, 'locale' => $filters['locale']])) }}"
                        class="btn {{ $filters['range'] === $key ? 'btn-secondary' : 'btn-outline-secondary' }}"
                        @if ($filters['range'] === $key) aria-current="true" @endif>
                        {{ $label }}
                     </a>
                  @endforeach
               </div>
            </div>

            <input type="hidden" name="range" value="custom">

            <div class="col-6 col-sm-auto">
               <label for="reportStartDate" class="form-label small text-body-secondary mb-1">Dari Tanggal</label>
               <input type="date" id="reportStartDate" name="start_date" value="{{ $filters['start_date'] }}"
                  max="{{ today()->toDateString() }}" class="form-control form-control-sm">
            </div>

            <div class="col-6 col-sm-auto">
               <label for="reportEndDate" class="form-label small text-body-secondary mb-1">Sampai Tanggal</label>
               <input type="date" id="reportEndDate" name="end_date" value="{{ $filters['end_date'] }}"
                  max="{{ today()->toDateString() }}" class="form-control form-control-sm">
            </div>

            <div class="col-6 col-sm-auto">
               <label for="reportLocale" class="form-label small text-body-secondary mb-1">Bahasa</label>
               <select id="reportLocale" name="locale" class="form-select form-select-sm">
                  <option value="" @selected($filters['locale'] === null)>Semua (ID &amp; EN)</option>
                  <option value="id" @selected($filters['locale'] === 'id')>Bahasa Indonesia (ID)</option>
                  <option value="en" @selected($filters['locale'] === 'en')>Bahasa Inggris (EN)</option>
               </select>
            </div>

            <div class="col-6 col-sm-auto">
               <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                  <i class="bi bi-funnel me-1" aria-hidden="true"></i> Terapkan
               </button>
            </div>
      </form>
   </section>

   {{-- Ringkasan 6 Metrik Utama --}}
   <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3 mb-4">
      <div class="col">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3">
               <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="text-body-secondary small fw-medium text-truncate">Kunjungan</span>
                  <span class="admin-icon-badge-sm admin-tone-blue" aria-hidden="true">
                     <i class="bi bi-bar-chart"></i>
                  </span>
               </div>
               <div class="admin-quick-number mb-1">{{ number_format($visits['total_views']) }}</div>
               <div class="admin-kpi-meta text-body-secondary">
                  Rata-rata {{ number_format($visits['avg_daily_views'], 1) }}/hari
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3">
               <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="text-body-secondary small fw-medium text-truncate">Pengunjung Unik</span>
                  <span class="admin-icon-badge-sm admin-tone-violet" aria-hidden="true">
                     <i class="bi bi-person-check"></i>
                  </span>
               </div>
               <div class="admin-quick-number mb-1">{{ number_format($visits['total_unique']) }}</div>
               <div class="admin-kpi-meta text-body-secondary">
                  Dalam {{ $filters['days_count'] }} hari
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3">
               <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="text-body-secondary small fw-medium text-truncate">Pembaca Berita</span>
                  <span class="admin-icon-badge-sm admin-tone-green" aria-hidden="true">
                     <i class="bi bi-eye"></i>
                  </span>
               </div>
               <div class="admin-quick-number mb-1">{{ number_format($news['total_views']) }}</div>
               <div class="admin-kpi-meta text-body-secondary">
                  {{ number_format($news['published_articles']) }} berita terbit
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3">
               <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="text-body-secondary small fw-medium text-truncate">Unduhan Brosur</span>
                  <span class="admin-icon-badge-sm admin-tone-blue" aria-hidden="true">
                     <i class="bi bi-file-earmark-arrow-down"></i>
                  </span>
               </div>
               <div class="admin-quick-number mb-1">{{ number_format($downloads['total_downloads']) }}</div>
               <div class="admin-kpi-meta text-body-secondary">
                  {{ number_format($downloads['total_files']) }} berkas PDF
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3">
               <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="text-body-secondary small fw-medium text-truncate">Klik Tautan</span>
                  <span class="admin-icon-badge-sm admin-tone-amber" aria-hidden="true">
                     <i class="bi bi-link-45deg"></i>
                  </span>
               </div>
               <div class="admin-quick-number mb-1">{{ number_format($links['total_clicks']) }}</div>
               <div class="admin-kpi-meta text-body-secondary">
                  {{ number_format($links['total_links']) }} tautan resmi
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3">
               <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <span class="text-body-secondary small fw-medium text-truncate">Pencarian Produk</span>
                  <span class="admin-icon-badge-sm admin-tone-violet" aria-hidden="true">
                     <i class="bi bi-search"></i>
                  </span>
               </div>
               <div class="admin-quick-number mb-1">{{ number_format($searches['total_searches']) }}</div>
               <div class="admin-kpi-meta text-body-secondary">
                  {{ number_format($searches['unique_queries']) }} kata kunci
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Navigasi Tab Laporan --}}
   <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
      <li class="nav-item" role="presentation">
         <button class="nav-link active" id="tab-visits-btn" data-bs-toggle="tab" data-bs-target="#tab-visits"
            type="button" role="tab" aria-controls="tab-visits" aria-selected="true">
            Kunjungan Situs
         </button>
      </li>
      <li class="nav-item" role="presentation">
         <button class="nav-link" id="tab-content-btn" data-bs-toggle="tab" data-bs-target="#tab-content"
            type="button" role="tab" aria-controls="tab-content" aria-selected="false">
            Berita &amp; Brosur
         </button>
      </li>
      <li class="nav-item" role="presentation">
         <button class="nav-link" id="tab-links-search-btn" data-bs-toggle="tab" data-bs-target="#tab-links-search"
            type="button" role="tab" aria-controls="tab-links-search" aria-selected="false">
            Tautan &amp; Pencarian
         </button>
      </li>
      <li class="nav-item" role="presentation">
         <button class="nav-link" id="tab-interactions-btn" data-bs-toggle="tab" data-bs-target="#tab-interactions"
            type="button" role="tab" aria-controls="tab-interactions" aria-selected="false">
            Pelanggan &amp; Pesan
         </button>
      </li>
   </ul>

   <div class="tab-content" id="reportTabsContent">
      {{-- Tab 1: Kunjungan Situs --}}
      <div class="tab-pane fade show active" id="tab-visits" role="tabpanel" aria-labelledby="tab-visits-btn">
         <section class="card mb-4" aria-labelledby="reportChartHeading">
            <div class="card-header bg-body d-flex flex-wrap align-items-center justify-content-between gap-2">
               <h2 id="reportChartHeading" class="h6 mb-0 fw-semibold">
                  Grafik Kunjungan Harian
                  @if ($visits['chart_truncated'])
                     <span class="fw-normal text-body-secondary">(30 hari terakhir dalam rentang)</span>
                  @endif
               </h2>
               <div class="small text-body-secondary">
                  ID: <strong class="text-body">{{ number_format($visits['by_locale']['id']) }}</strong> ({{ $idShare }}%)
                  &middot;
                  EN: <strong class="text-body">{{ number_format($visits['by_locale']['en']) }}</strong> ({{ $enShare }}%)
               </div>
            </div>
            <div class="card-body">
               <div class="admin-chart-plot">
                  <div class="admin-chart-gridlines" aria-hidden="true">
                     <div class="admin-chart-gridline"></div>
                     <div class="admin-chart-gridline"></div>
                     <div class="admin-chart-gridline"></div>
                     <div class="admin-chart-gridline"></div>
                  </div>
                  <div class="admin-trend-chart"
                     style="grid-template-columns: repeat({{ count($visits['chart']) }}, minmax(2.5rem, 1fr));"
                     role="img"
                     aria-label="Grafik kunjungan harian pada periode {{ $filters['period_label'] }}, total {{ $visits['total_views'] }} kunjungan.">
                     @foreach ($visits['chart'] as $point)
                        @php
                           $shortDateLabel = strlen((string) $point['date_label']) >= 5
                               ? substr((string) $point['date_label'], 0, 5)
                               : (string) $point['date_label'];
                        @endphp
                        <div class="admin-trend-col"
                           title="{{ $point['label'] }}: {{ number_format($point['views']) }} kunjungan ({{ number_format($point['unique']) }} unik)">
                           <span class="admin-trend-value">{{ $point['views'] > 0 ? number_format($point['views']) : '' }}</span>
                           <div class="admin-trend-track">
                              <div class="admin-trend-bar {{ $point['is_today'] ? 'is-today' : '' }}"
                                 style="height: {{ $point['views'] > 0 ? max(5, $point['pct']) : 2 }}%; animation-delay: {{ min($loop->index * 16, 400) }}ms;"></div>
                           </div>
                           <span class="admin-trend-label {{ $point['is_today'] ? 'fw-semibold text-body' : '' }}">
                              {{ $shortDateLabel }}
                           </span>
                        </div>
                     @endforeach
                  </div>
               </div>
               @if ($visits['total_views'] === 0)
                  <p class="small text-body-secondary text-center mt-3 mb-0">Belum ada data kunjungan pada periode ini.</p>
               @else
                  <div class="d-flex flex-wrap align-items-center justify-content-center gap-4 mt-3 admin-kpi-meta text-body-secondary">
                     <span class="d-inline-flex align-items-center gap-2">
                        <span class="admin-legend-dot admin-legend-secondary" aria-hidden="true"></span> Hari sebelumnya
                     </span>
                     <span class="d-inline-flex align-items-center gap-2">
                        <span class="admin-legend-dot admin-legend-primary" aria-hidden="true"></span> Hari ini
                     </span>
                  </div>
               @endif
            </div>
         </section>

         <div class="row g-4">
            <div class="col-12 col-lg-6">
               <section class="card h-100" aria-labelledby="reportPagesHeading">
                  <div class="card-header bg-body">
                     <h2 id="reportPagesHeading" class="h6 mb-0 fw-semibold">Kunjungan per Halaman</h2>
                  </div>
                  <div class="table-responsive">
                     <table class="table table-hover align-middle mb-0">
                        <caption class="visually-hidden">Daftar kunjungan per halaman dalam periode terpilih</caption>
                        <thead>
                           <tr>
                              <th scope="col">Halaman</th>
                              <th scope="col" class="text-end">Kunjungan</th>
                              <th scope="col" class="text-end">Porsi</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse ($visits['pages'] as $page)
                              <tr>
                                 <td>
                                    <div class="fw-medium">{{ $page['label'] }}</div>
                                    <div class="small text-body-secondary"><code>{{ $page['route_name'] }}</code></div>
                                 </td>
                                 <td class="text-end text-nowrap fw-semibold">{{ number_format($page['views']) }}</td>
                                 <td class="text-end text-nowrap small text-body-secondary">{{ number_format($page['share_pct'], 1) }}%</td>
                              </tr>
                           @empty
                              <tr>
                                 <td colspan="3" class="text-center text-body-secondary py-4">Belum ada data halaman.</td>
                              </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>

            <div class="col-12 col-lg-6">
               <section class="card h-100" aria-labelledby="reportDailyHeading">
                  <div class="card-header bg-body">
                     <h2 id="reportDailyHeading" class="h6 mb-0 fw-semibold">Rekap Kunjungan Harian</h2>
                  </div>
                  <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                     <table class="table table-hover align-middle mb-0">
                        <caption class="visually-hidden">Rekap kunjungan harian dalam periode terpilih</caption>
                        <thead>
                           <tr>
                              <th scope="col">Tanggal</th>
                              <th scope="col" class="text-end">Kunjungan</th>
                              <th scope="col" class="text-end">Pengunjung Unik</th>
                           </tr>
                        </thead>
                        <tbody>
                           @php
                              $activeDays = array_values(array_filter($visits['daily'], static fn (array $d): bool => $d['views'] > 0));
                           @endphp
                           @forelse ($activeDays as $day)
                              <tr>
                                 <td class="small text-nowrap">{{ $day['label'] }}</td>
                                 <td class="text-end text-nowrap fw-medium">{{ number_format($day['views']) }}</td>
                                 <td class="text-end text-nowrap small text-body-secondary">{{ number_format($day['unique']) }}</td>
                              </tr>
                           @empty
                              <tr>
                                 <td colspan="3" class="text-center text-body-secondary py-4">Belum ada kunjungan harian tercatat.</td>
                              </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>
         </div>
      </div>

      {{-- Tab 2: Berita & Brosur --}}
      <div class="tab-pane fade" id="tab-content" role="tabpanel" aria-labelledby="tab-content-btn">
         <div class="row g-4">
            <div class="col-12 col-lg-7">
               <section class="card h-100" aria-labelledby="reportNewsHeading">
                  <div class="card-header bg-body d-flex align-items-center justify-content-between">
                     <h2 id="reportNewsHeading" class="h6 mb-0 fw-semibold">Pembaca Berita (Kumulatif)</h2>
                     <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm">Kelola Berita</a>
                  </div>
                  <div class="table-responsive">
                     <table class="table table-hover align-middle mb-0">
                        <caption class="visually-hidden">Daftar jumlah pembaca tiap berita</caption>
                        <thead>
                           <tr>
                              <th scope="col">Judul Berita</th>
                              <th scope="col">Status</th>
                              <th scope="col" class="text-end">Dibaca</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse ($news['items'] as $article)
                              <tr>
                                 <td>
                                    <a href="{{ route('admin.news.edit', $article) }}"
                                       class="link-body-emphasis text-decoration-none fw-medium d-block">
                                       {{ $article->translated('title', 'id') }}
                                    </a>
                                    <div class="small text-body-secondary">{{ $article->published_at?->format('d/m/Y') ?? '—' }}</div>
                                 </td>
                                 <td>
                                    <x-admin.badge :tone="$article->is_published ? 'success' : 'secondary'">
                                       {{ $article->is_published ? 'Terbit' : 'Draf' }}
                                    </x-admin.badge>
                                 </td>
                                 <td class="text-end text-nowrap fw-semibold">{{ number_format((int) $article->views_count) }}</td>
                              </tr>
                           @empty
                              <tr>
                                 <td colspan="3" class="text-center text-body-secondary py-4">Belum ada data berita.</td>
                              </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>

            <div class="col-12 col-lg-5">
               <section class="card h-100" aria-labelledby="reportDownloadsHeading">
                  <div class="card-header bg-body d-flex align-items-center justify-content-between">
                     <h2 id="reportDownloadsHeading" class="h6 mb-0 fw-semibold">Unduhan Brosur (Kumulatif)</h2>
                     <a href="{{ route('admin.downloads.index') }}" class="btn btn-outline-secondary btn-sm">Kelola Brosur</a>
                  </div>
                  <div class="table-responsive">
                     <table class="table table-hover align-middle mb-0">
                        <caption class="visually-hidden">Daftar jumlah unduhan tiap brosur</caption>
                        <thead>
                           <tr>
                              <th scope="col">Brosur</th>
                              <th scope="col">Status</th>
                              <th scope="col" class="text-end">Unduhan</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse ($downloads['items'] as $download)
                              <tr>
                                 <td>
                                    <div class="fw-medium">{{ $download->title }}</div>
                                    <div class="small text-body-secondary">{{ $download->translated('subtitle', 'id') }}</div>
                                 </td>
                                 <td>
                                    <x-admin.badge :tone="$download->is_active ? 'success' : 'secondary'">
                                       {{ $download->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-admin.badge>
                                 </td>
                                 <td class="text-end text-nowrap fw-semibold">{{ number_format((int) $download->downloads_count) }}</td>
                              </tr>
                           @empty
                              <tr>
                                 <td colspan="3" class="text-center text-body-secondary py-4">Belum ada data brosur.</td>
                              </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>
         </div>
      </div>

      {{-- Tab 3: Tautan & Pencarian --}}
      <div class="tab-pane fade" id="tab-links-search" role="tabpanel" aria-labelledby="tab-links-search-btn">
         <div class="row g-4">
            <div class="col-12 col-lg-6">
               <section class="card h-100" aria-labelledby="reportLinksHeading">
                  <div class="card-header bg-body d-flex align-items-center justify-content-between">
                     <h2 id="reportLinksHeading" class="h6 mb-0 fw-semibold">Klik Tautan Resmi / <span lang="en">Linktree</span> (Kumulatif)</h2>
                     <a href="{{ route('admin.links.index') }}" class="btn btn-outline-secondary btn-sm">Kelola Tautan</a>
                  </div>
                  <div class="table-responsive">
                     <table class="table table-hover align-middle mb-0">
                        <caption class="visually-hidden">Daftar jumlah klik tiap tautan resmi</caption>
                        <thead>
                           <tr>
                              <th scope="col">Tautan</th>
                              <th scope="col">Status</th>
                              <th scope="col" class="text-end">Klik</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse ($links['items'] as $link)
                              <tr>
                                 <td>
                                    <div class="fw-medium">{{ $link->title }}</div>
                                    <div class="small text-body-secondary text-truncate" style="max-width: 260px;">{{ $link->url }}</div>
                                 </td>
                                 <td>
                                    <x-admin.badge :tone="$link->is_active ? 'success' : 'secondary'">
                                       {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-admin.badge>
                                 </td>
                                 <td class="text-end text-nowrap fw-semibold">{{ number_format((int) $link->clicks_count) }}</td>
                              </tr>
                           @empty
                              <tr>
                                 <td colspan="3" class="text-center text-body-secondary py-4">Belum ada data tautan resmi.</td>
                              </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>

            <div class="col-12 col-lg-6">
               <section class="card h-100" aria-labelledby="reportSearchesHeading">
                  <div class="card-header bg-body d-flex align-items-center justify-content-between">
                     <h2 id="reportSearchesHeading" class="h6 mb-0 fw-semibold">Kata Kunci Pencarian Produk (Periode)</h2>
                     <span class="small text-body-secondary">30 Teratas</span>
                  </div>
                  <div class="table-responsive">
                     <table class="table table-hover align-middle mb-0">
                        <caption class="visually-hidden">Daftar kata kunci pencarian produk terbanyak</caption>
                        <thead>
                           <tr>
                              <th scope="col">Kata Kunci</th>
                              <th scope="col" class="text-end">Dicari</th>
                              <th scope="col" class="text-end">Hasil Terakhir</th>
                           </tr>
                        </thead>
                        <tbody>
                           @forelse ($searches['items'] as $item)
                              <tr>
                                 <td class="fw-medium">{{ $item['query'] }}</td>
                                 <td class="text-end text-nowrap fw-semibold">{{ number_format($item['searches']) }}</td>
                                 <td class="text-end text-nowrap small">
                                    @if ($item['results_count'] === 0)
                                       <x-admin.badge tone="warning">0 hasil</x-admin.badge>
                                    @else
                                       <span class="text-body-secondary">{{ number_format($item['results_count']) }} produk</span>
                                    @endif
                                 </td>
                              </tr>
                           @empty
                              <tr>
                                 <td colspan="3" class="text-center text-body-secondary py-4">Belum ada pencarian produk tercatat pada periode ini.</td>
                              </tr>
                           @endforelse
                        </tbody>
                     </table>
                  </div>
               </section>
            </div>
         </div>
      </div>

      {{-- Tab 4: Pelanggan & Pesan --}}
      <div class="tab-pane fade" id="tab-interactions" role="tabpanel" aria-labelledby="tab-interactions-btn">
         <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
               <section class="card h-100" aria-labelledby="reportSubscribersHeading">
                  <div class="card-header bg-body d-flex align-items-center justify-content-between">
                     <h2 id="reportSubscribersHeading" class="h6 mb-0 fw-semibold">Pelanggan Buletin</h2>
                     <div class="d-flex gap-2">
                        <a href="{{ route('admin.subscribers.export', array_filter(['locale' => $filters['locale']])) }}"
                           class="btn btn-outline-secondary btn-sm">CSV Surel</a>
                        <a href="{{ route('admin.subscribers.index') }}" class="btn btn-outline-secondary btn-sm">Kelola</a>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="row g-3">
                        <div class="col-6">
                           <div class="text-body-secondary small">Baru di Periode</div>
                           <div class="fs-3 fw-semibold">+{{ number_format($interactions['subscribers_period']) }}</div>
                           <div class="small text-body-secondary">
                              ID: {{ number_format($interactions['subscribers_period_id']) }}
                              &middot; EN: {{ number_format($interactions['subscribers_period_en']) }}
                           </div>
                        </div>
                        <div class="col-6">
                           <div class="text-body-secondary small">Total Keseluruhan</div>
                           <div class="fs-3 fw-semibold">{{ number_format($interactions['subscribers_total']) }}</div>
                           <div class="small text-body-secondary">
                              ID: {{ number_format($interactions['subscribers_all_id']) }}
                              &middot; EN: {{ number_format($interactions['subscribers_all_en']) }}
                           </div>
                        </div>
                     </div>
                  </div>
               </section>
            </div>

            <div class="col-12 col-md-6">
               <section class="card h-100" aria-labelledby="reportMessagesHeading">
                  <div class="card-header bg-body d-flex align-items-center justify-content-between">
                     <h2 id="reportMessagesHeading" class="h6 mb-0 fw-semibold">Pesan Kontak</h2>
                     <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
                  </div>
                  <div class="card-body">
                     <div class="row g-3">
                        <div class="col-6">
                           <div class="text-body-secondary small">Masuk di Periode</div>
                           <div class="fs-3 fw-semibold">{{ number_format($interactions['messages_period']) }}</div>
                           <div class="small text-body-secondary">
                              Dibaca: {{ number_format($interactions['messages_period_read']) }}
                              &middot; Baru: {{ number_format($interactions['messages_period_unread']) }}
                           </div>
                        </div>
                        <div class="col-6">
                           <div class="text-body-secondary small">Total Keseluruhan</div>
                           <div class="fs-3 fw-semibold">{{ number_format($interactions['messages_total']) }}</div>
                           <div class="small text-body-secondary">
                              {{ number_format($interactions['messages_unread_total']) }} belum dibaca
                           </div>
                        </div>
                     </div>
                  </div>
               </section>
            </div>
         </div>

         <section class="card" aria-labelledby="reportRecentMessagesHeading">
            <div class="card-header bg-body">
               <h2 id="reportRecentMessagesHeading" class="h6 mb-0 fw-semibold">Pesan Masuk pada Periode Terpilih (Maks. 10)</h2>
            </div>
            <div class="table-responsive">
               <table class="table table-hover align-middle mb-0">
                  <caption class="visually-hidden">Daftar pesan kontak masuk dalam periode terpilih</caption>
                  <thead>
                     <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Pengirim</th>
                        <th scope="col">Judul</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Aksi</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($interactions['recent_messages'] as $msg)
                        <tr>
                           <td class="small text-nowrap text-body-secondary">{{ $msg->created_at?->format('d/m/Y H:i') }}</td>
                           <td>
                              <div class="fw-medium">{{ $msg->name }}</div>
                              <div class="small text-body-secondary">{{ $msg->email }}</div>
                           </td>
                           <td>{{ $msg->title }}</td>
                           <td>
                              <x-admin.badge :tone="$msg->is_read ? 'secondary' : 'danger'">
                                 {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                              </x-admin.badge>
                           </td>
                           <td class="text-end">
                              <a href="{{ route('admin.contact-messages.show', $msg) }}"
                                 class="btn btn-outline-secondary btn-sm">Baca</a>
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="5" class="text-center text-body-secondary py-4">Tidak ada pesan kontak pada periode ini.</td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </section>
      </div>
   </div>
@endsection
