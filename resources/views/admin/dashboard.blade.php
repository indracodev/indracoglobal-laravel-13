@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
@endphp

@section('title', 'Dasbor')
@section('page-title', 'Dasbor')

@section('content')
   @include('admin.partials.flash-alerts')

   {{-- Header Dasbor --}}
   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-speedometer2"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">Dasbor</h1>
            <p class="text-body-secondary mb-0 small">
               Ringkasan aktivitas situs, statistik pembaca, dan pesan masuk INDRACO Global.
            </p>
         </div>
      </div>
      <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm px-3 py-2">
         <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Laporan Lengkap
      </a>
   </div>

   {{-- Baris 1: 4 KPI Efektivitas Utama --}}
   <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-3">
      <div class="col">
         <div class="card admin-kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
               <div class="d-flex align-items-start gap-3 min-w-0">
                  <span class="admin-icon-badge admin-tone-blue" aria-hidden="true">
                     <i class="bi bi-graph-up-arrow"></i>
                  </span>
                  <div class="min-w-0">
                     <div class="text-body-secondary small fw-medium mb-1">Kunjungan (30 Hari)</div>
                     <div class="admin-kpi-number mb-1">{{ number_format($stats['views_30d']) }}</div>
                     <div class="admin-kpi-meta text-body-secondary text-truncate">
                        @if ($stats['views_growth_pct'] !== null)
                           <span class="fw-semibold {{ $stats['views_growth_pct'] >= 0 ? 'text-success' : 'text-danger' }}">
                              {{ $stats['views_growth_pct'] >= 0 ? '↑ +'.$stats['views_growth_pct'].'%' : '↓ '.$stats['views_growth_pct'].'%' }}
                           </span>
                           <span>&middot;</span>
                        @endif
                        Hari ini: <strong class="text-body">{{ number_format($stats['views_today']) }}</strong>
                     </div>
                  </div>
               </div>
               <svg class="admin-sparkline d-none d-sm-block" viewBox="0 0 72 28" fill="none" aria-hidden="true">
                  <polyline points="{{ $sparklines['views'] }}" stroke="var(--admin-tone-blue-fg)" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" />
               </svg>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card admin-kpi-card h-100 position-relative">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
               <div class="d-flex align-items-start gap-3 min-w-0">
                  <span class="admin-icon-badge admin-tone-green" aria-hidden="true">
                     <i class="bi bi-eye"></i>
                  </span>
                  <div class="min-w-0">
                     <div class="text-body-secondary small fw-medium mb-1">Pembaca Berita</div>
                     <div class="admin-kpi-number mb-1">
                        <a href="{{ route('admin.news.index') }}" class="stretched-link link-body-emphasis text-decoration-none">
                           {{ number_format($stats['news_views_total']) }}
                        </a>
                     </div>
                     <div class="admin-kpi-meta text-body-secondary text-truncate">
                        Dari {{ number_format($stats['news_published']) }} berita terbit
                     </div>
                  </div>
               </div>
               <svg class="admin-sparkline d-none d-sm-block" viewBox="0 0 72 28" fill="none" aria-hidden="true">
                  <polyline points="{{ $sparklines['news'] }}" stroke="var(--admin-tone-green-fg)" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" />
               </svg>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card admin-kpi-card h-100 position-relative">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
               <div class="d-flex align-items-start gap-3 min-w-0">
                  <span class="admin-icon-badge admin-tone-amber" aria-hidden="true">
                     <i class="bi bi-envelope-paper"></i>
                  </span>
                  <div class="min-w-0">
                     <div class="text-body-secondary small fw-medium mb-1">Pelanggan Buletin</div>
                     <div class="admin-kpi-number mb-1">
                        <a href="{{ route('admin.subscribers.index') }}" class="stretched-link link-body-emphasis text-decoration-none">
                           {{ number_format($stats['subscribers']) }}
                        </a>
                     </div>
                     <div class="admin-kpi-meta text-body-secondary text-truncate">
                        +{{ number_format($stats['subscribers_30d']) }} dalam 30 hari terakhir
                     </div>
                  </div>
               </div>
               <svg class="admin-sparkline d-none d-sm-block" viewBox="0 0 72 28" fill="none" aria-hidden="true">
                  <polyline points="{{ $sparklines['subscribers'] }}" stroke="var(--admin-tone-amber-fg)" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" />
               </svg>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card admin-kpi-card h-100 position-relative">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
               <div class="d-flex align-items-start gap-3 min-w-0">
                  <span class="admin-icon-badge {{ $stats['unread_messages'] > 0 ? 'admin-tone-rose' : 'admin-tone-violet' }}"
                     aria-hidden="true">
                     <i class="bi bi-chat-square-text"></i>
                  </span>
                  <div class="min-w-0">
                     <div class="text-body-secondary small fw-medium mb-1">Pesan Masuk</div>
                     <div class="admin-kpi-number mb-1">
                        <a href="{{ route('admin.contact-messages.index') }}" class="stretched-link link-body-emphasis text-decoration-none">
                           {{ number_format($stats['messages_total']) }}
                        </a>
                     </div>
                     <div class="admin-kpi-meta text-body-secondary text-truncate">
                        @if ($stats['unread_messages'] > 0)
                           <span class="admin-legend-dot admin-legend-danger me-1" aria-hidden="true"></span>
                           <span class="fw-semibold text-body">{{ number_format($stats['unread_messages']) }} belum dibaca</span>
                        @else
                           0 belum dibaca
                        @endif
                     </div>
                  </div>
               </div>
               <svg class="admin-sparkline d-none d-sm-block" viewBox="0 0 72 28" fill="none" aria-hidden="true">
                  <polyline points="{{ $sparklines['messages'] }}"
                     stroke="{{ $stats['unread_messages'] > 0 ? 'var(--admin-tone-rose-fg)' : 'var(--admin-tone-violet-fg)' }}"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
               </svg>
            </div>
         </div>
      </div>
   </div>

   {{-- Baris 2: 4 Kartu Ringkasan Katalog & Unduhan --}}
   @php
      $catalogCards = [
          [
              'label' => 'Unduhan Brosur',
              'value' => number_format($stats['downloads_total']),
              'meta' => number_format($stats['downloads']).' berkas aktif',
              'icon' => 'bi-folder2-open',
              'tone' => 'admin-tone-blue',
              'route' => route('admin.downloads.index'),
          ],
          [
              'label' => 'Merek',
              'value' => number_format($stats['brands']),
              'meta' => 'Katalog aktif',
              'icon' => 'bi-grid-fill',
              'tone' => 'admin-tone-green',
              'route' => route('admin.brands.index'),
          ],
          [
              'label' => 'Produk',
              'value' => number_format($stats['products']),
              'meta' => 'Total SKU terdaftar',
              'icon' => 'bi-box-seam-fill',
              'tone' => 'admin-tone-violet',
              'route' => route('admin.products.index'),
          ],
          [
              'label' => 'Berita & Acara',
              'value' => number_format($stats['news']),
              'meta' => number_format($stats['news_published']).' artikel terbit',
              'icon' => 'bi-tag-fill',
              'tone' => 'admin-tone-amber',
              'route' => route('admin.news.index'),
          ],
      ];
   @endphp

   <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
      @foreach ($catalogCards as $card)
         <div class="col">
            <div class="card admin-stat-card h-100 position-relative">
               <div class="card-body py-3 d-flex align-items-center justify-content-between gap-3">
                  <div class="d-flex align-items-center gap-3 min-w-0">
                     <span class="admin-icon-badge {{ $card['tone'] }}" aria-hidden="true">
                        <i class="bi {{ $card['icon'] }}"></i>
                     </span>
                     <div class="min-w-0">
                        <div class="text-body-secondary small text-truncate">{{ $card['label'] }}</div>
                        <div class="admin-quick-number">
                           <a href="{{ $card['route'] }}" class="stretched-link link-body-emphasis text-decoration-none">
                              {{ $card['value'] }}
                           </a>
                        </div>
                        <div class="admin-kpi-meta text-body-secondary text-truncate">{{ $card['meta'] }}</div>
                     </div>
                  </div>
                  <i class="bi bi-chevron-right admin-card-chevron flex-shrink-0" aria-hidden="true"></i>
               </div>
            </div>
         </div>
      @endforeach
   </div>

   {{-- Baris 3: Grafik Tren Kunjungan --}}
   <section class="card admin-card-clean mb-4" aria-labelledby="visitTrendHeading">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
         <div class="d-flex flex-wrap align-items-center gap-2">
            <h2 id="visitTrendHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
               <i class="bi bi-bar-chart-fill text-primary" aria-hidden="true"></i>
               <span>Tren Kunjungan ({{ $trendDays }} Hari Terakhir)</span>
            </h2>
            <span class="admin-kpi-meta text-body-secondary">
               &middot; Total <strong class="text-body">{{ number_format($trendSummary['views']) }}</strong> kunjungan
               ({{ number_format($trendSummary['unique']) }} unik)
            </span>
         </div>
         <div class="admin-period-pills" role="group" aria-label="Pilih rentang hari grafik kunjungan">
            @foreach ($trendDayOptions as $dayOption)
               <a href="{{ route('admin.dashboard', $dayOption === 14 ? [] : ['days' => $dayOption]) }}"
                  class="admin-period-pill {{ $trendDays === $dayOption ? 'is-active' : '' }}"
                  @if ($trendDays === $dayOption) aria-current="page" @endif>
                  {{ $dayOption }} Hari
               </a>
            @endforeach
         </div>
      </div>
      <div class="card-body">
         <div class="admin-chart-shell" role="img"
            aria-label="Grafik kunjungan {{ $trendDays }} hari terakhir, total {{ $trendSummary['views'] }} kunjungan dan {{ $trendSummary['unique'] }} pengunjung unik.">
            <div class="admin-chart-yaxis" aria-hidden="true">
               @foreach ($yTicks as $tick)
                  <span>{{ number_format($tick) }}</span>
               @endforeach
            </div>
            <div class="admin-chart-plot">
               <div class="admin-chart-gridlines" aria-hidden="true">
                  @foreach ($yTicks as $tick)
                     <div class="admin-chart-gridline"></div>
                  @endforeach
               </div>
               <div class="admin-trend-chart" style="--chart-cols: {{ count($dailyTrend) }};">
                  @foreach ($dailyTrend as $point)
                     <div class="admin-trend-col"
                        title="{{ $point['label'] }}: {{ number_format($point['views']) }} kunjungan ({{ number_format($point['unique']) }} unik)">
                        <div class="admin-trend-track">
                           <div class="admin-trend-bar {{ $point['is_today'] ? 'is-today' : '' }}"
                              style="height: {{ $point['views'] > 0 ? max(5, $point['pct']) : 2 }}%; animation-delay: {{ $loop->index * 22 }}ms;"></div>
                        </div>
                        <span class="admin-trend-label {{ $point['is_today'] ? 'fw-semibold text-body' : '' }}">
                           {{ $point['date_label'] }}
                        </span>
                     </div>
                  @endforeach
               </div>
            </div>
         </div>

         @if ($trendSummary['views'] === 0)
            <p class="small text-body-secondary text-center mt-3 mb-0">
               Belum ada data kunjungan tercatat dalam {{ $trendDays }} hari terakhir.
            </p>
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

   {{-- Baris 4: Berita Terpopuler & Halaman Populer (30 Hari) --}}
   <div class="row g-4 mb-4">
      <div class="col-12 col-lg-6">
         <section class="card admin-card-clean h-100" aria-labelledby="topNewsHeading">
            <div class="card-header d-flex align-items-center justify-content-between gap-2">
               <h2 id="topNewsHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
                  <i class="bi bi-card-list text-primary" aria-hidden="true"></i>
                  <span>Berita Terpopuler</span>
               </h2>
               <a href="{{ route('admin.news.index') }}"
                  class="small fw-medium text-decoration-none d-inline-flex align-items-center gap-1">
                  <span>Lihat Semua</span>
                  <i class="bi bi-arrow-right" aria-hidden="true"></i>
               </a>
            </div>
            <div class="card-body pt-2 pb-3 d-flex flex-column gap-1">
               @forelse ($topNews as $article)
                  @php
                     $newsThumb = SiteData::mediaUrl($article->image);
                  @endphp
                  <div class="admin-rank-item">
                     <span class="admin-rank-num">{{ $loop->iteration }}.</span>
                     <div class="admin-news-thumb">
                        @if ($newsThumb)
                           <img src="{{ $newsThumb }}" alt="" loading="lazy" decoding="async">
                        @else
                           <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                              data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                              loading="lazy" decoding="async" class="is-fallback">
                        @endif
                     </div>
                     <div class="min-w-0 flex-grow-1">
                        <a href="{{ route('admin.news.edit', $article) }}"
                           class="link-body-emphasis text-decoration-none fw-medium d-block text-truncate">
                           {{ $article->translated('title', 'id') }}
                        </a>
                        <div class="admin-kpi-meta text-body-secondary">
                           {{ $article->published_at?->locale('id')->translatedFormat('d F Y') ?? '—' }}
                           &middot; {{ number_format((int) $article->views_count) }} dibaca
                        </div>
                     </div>
                  </div>
               @empty
                  <p class="text-center text-body-secondary small my-4">Belum ada berita terbit.</p>
               @endforelse
            </div>
         </section>
      </div>

      <div class="col-12 col-lg-6">
         <section class="card admin-card-clean h-100" aria-labelledby="topPagesHeading">
            <div class="card-header d-flex align-items-center justify-content-between gap-2">
               <h2 id="topPagesHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
                  <i class="bi bi-bar-chart-steps text-primary" aria-hidden="true"></i>
                  <span>Halaman Populer (30 Hari)</span>
               </h2>
               <span class="admin-kpi-meta text-primary fw-medium">Berdasarkan Kunjungan</span>
            </div>
            <div class="card-body pt-2 pb-3 d-flex flex-column gap-1">
               @forelse ($topPages as $page)
                  <div class="admin-page-row">
                     <span class="admin-rank-num">{{ $loop->iteration }}.</span>
                     <span class="small fw-medium text-truncate" title="{{ $page['label'] }}">{{ $page['label'] }}</span>
                     <span class="admin-kpi-meta text-body-secondary text-nowrap">
                        {{ number_format($page['views']) }} kunjungan
                     </span>
                     <div class="admin-meter-track" aria-hidden="true">
                        <div class="admin-meter-fill" style="width: {{ max(5, $page['pct']) }}%;"></div>
                     </div>
                     <span class="admin-kpi-meta fw-semibold text-end admin-page-pct text-nowrap">
                        {{ $page['share_pct'] }}%
                     </span>
                  </div>
               @empty
                  <p class="text-center text-body-secondary small my-4">Belum ada data kunjungan halaman.</p>
               @endforelse
            </div>
         </section>
      </div>
   </div>

   {{-- Baris 5: Pesan Kontak Terbaru --}}
   <section class="card admin-card-clean" aria-labelledby="recentMessagesHeading">
      <div class="card-header d-flex align-items-center justify-content-between gap-2">
         <h2 id="recentMessagesHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
            <i class="bi bi-inbox text-primary" aria-hidden="true"></i>
            <span>Pesan Kontak Terbaru</span>
         </h2>
         <a href="{{ route('admin.contact-messages.index') }}"
            class="small fw-medium text-decoration-none d-inline-flex align-items-center gap-1">
            <span>Lihat Semua</span>
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
         </a>
      </div>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar pesan kontak terbaru</caption>
            <thead>
               <tr>
                  <th scope="col">Pengirim</th>
                  <th scope="col">Judul</th>
                  <th scope="col">Status</th>
                  <th scope="col">Tanggal</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($recentMessages as $msg)
                  <tr>
                     <td>
                        <div class="fw-medium">{{ $msg->name }}</div>
                        <div class="admin-kpi-meta text-body-secondary">{{ $msg->email }}</div>
                     </td>
                     <td>{{ $msg->title }}</td>
                     <td>
                        <x-admin.badge :tone="$msg->is_read ? 'secondary' : 'danger'">
                           {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                        </x-admin.badge>
                     </td>
                     <td class="admin-kpi-meta text-body-secondary">{{ $msg->created_at?->format('d/m/Y H:i') }}</td>
                     <td class="text-end">
                        <a href="{{ route('admin.contact-messages.show', $msg) }}"
                           class="btn btn-outline-secondary btn-sm">Baca</a>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada pesan kontak masuk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </section>
@endsection
