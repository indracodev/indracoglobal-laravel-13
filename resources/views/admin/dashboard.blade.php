@extends('layouts.admin')

@section('title', 'Dasbor')
@section('page-title', 'Dasbor')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-speedometer2 text-primary" aria-hidden="true"></i>
            <span>Dasbor</span>
         </h1>
         <p class="text-body-secondary mb-0 small">Ringkasan efektivitas situs, statistik pembaca, dan pesan masuk INDRACO Global.</p>
      </div>
      <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm">
         <i class="bi bi-file-earmark-bar-graph me-1" aria-hidden="true"></i> Laporan Lengkap
      </a>
   </div>

   {{-- KPI Efektivitas Utama --}}
   <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-3">
      <div class="col">
         <div class="card admin-kpi-card h-100">
            <div class="card-body">
               <div class="d-flex align-items-center justify-content-between text-body-secondary small mb-2">
                  <span>Kunjungan (30 Hari)</span>
                  <span class="admin-icon-badge-sm bg-primary-subtle text-primary-emphasis" aria-hidden="true">
                     <i class="bi bi-bar-chart"></i>
                  </span>
               </div>
               <div class="fs-3 fw-semibold mb-1">{{ number_format($stats['views_30d']) }}</div>
               <div class="small text-body-secondary">
                  Hari ini: <strong class="text-body">{{ number_format($stats['views_today']) }}</strong>
                  &middot; Unik: {{ number_format($stats['unique_30d']) }}
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card admin-kpi-card h-100 position-relative">
            <div class="card-body">
               <div class="d-flex align-items-center justify-content-between text-body-secondary small mb-2">
                  <span>Pembaca Berita</span>
                  <span class="admin-icon-badge-sm bg-info-subtle text-info-emphasis" aria-hidden="true">
                     <i class="bi bi-eye"></i>
                  </span>
               </div>
               <div class="fs-3 fw-semibold mb-1">
                  <a href="{{ route('admin.news.index') }}" class="stretched-link link-body-emphasis text-decoration-none">
                     {{ number_format($stats['news_views_total']) }}
                  </a>
               </div>
               <div class="small text-body-secondary">
                  Dari {{ number_format($stats['news_published']) }} berita terbit
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card admin-kpi-card h-100 position-relative">
            <div class="card-body">
               <div class="d-flex align-items-center justify-content-between text-body-secondary small mb-2">
                  <span>Pelanggan Buletin</span>
                  <span class="admin-icon-badge-sm bg-success-subtle text-success-emphasis" aria-hidden="true">
                     <i class="bi bi-people"></i>
                  </span>
               </div>
               <div class="fs-3 fw-semibold mb-1">
                  <a href="{{ route('admin.subscribers.index') }}" class="stretched-link link-body-emphasis text-decoration-none">
                     {{ number_format($stats['subscribers']) }}
                  </a>
               </div>
               <div class="small text-body-secondary">
                  +{{ number_format($stats['subscribers_30d']) }} dalam 30 hari terakhir
               </div>
            </div>
         </div>
      </div>

      <div class="col">
         <div class="card admin-stat-card admin-kpi-card h-100 position-relative">
            <div class="card-body">
               <div class="d-flex align-items-center justify-content-between text-body-secondary small mb-2">
                  <span>Pesan Masuk</span>
                  <span class="admin-icon-badge-sm {{ $stats['unread_messages'] > 0 ? 'bg-danger-subtle text-danger-emphasis' : 'bg-warning-subtle text-warning-emphasis' }}"
                     aria-hidden="true">
                     <i class="bi bi-envelope"></i>
                  </span>
               </div>
               <div class="fs-3 fw-semibold mb-1">
                  <a href="{{ route('admin.contact-messages.index') }}" class="stretched-link link-body-emphasis text-decoration-none">
                     {{ number_format($stats['messages_total']) }}
                  </a>
               </div>
               <div class="small text-body-secondary">
                  @if ($stats['unread_messages'] > 0)
                     <span class="admin-legend-dot admin-legend-primary me-1" aria-hidden="true"></span>
                     <span class="fw-medium text-body">{{ number_format($stats['unread_messages']) }} belum dibaca</span>
                  @else
                     0 belum dibaca
                  @endif
               </div>
            </div>
         </div>
      </div>
   </div>

   {{-- Ringkasan Katalog & Unduhan --}}
   @php
      $catalogCards = [
          [
              'label' => 'Unduhan Brosur',
              'value' => number_format($stats['downloads_total']),
              'meta' => number_format($stats['downloads']).' berkas',
              'icon' => 'bi-file-earmark-arrow-down',
              'route' => route('admin.downloads.index'),
          ],
          [
              'label' => 'Merek',
              'value' => number_format($stats['brands']),
              'meta' => 'Katalog aktif',
              'icon' => 'bi-award',
              'route' => route('admin.brands.index'),
          ],
          [
              'label' => 'Produk',
              'value' => number_format($stats['products']),
              'meta' => 'Total item',
              'icon' => 'bi-box-seam',
              'route' => route('admin.products.index'),
          ],
          [
              'label' => 'Berita & Acara',
              'value' => number_format($stats['news']),
              'meta' => 'Total artikel',
              'icon' => 'bi-newspaper',
              'route' => route('admin.news.index'),
          ],
      ];
   @endphp

   <div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
      @foreach ($catalogCards as $card)
         <div class="col">
            <div class="card admin-stat-card h-100 position-relative">
               <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
                  <div>
                     <div class="text-body-secondary small">{{ $card['label'] }}</div>
                     <div class="fs-5 fw-semibold">
                        <a href="{{ $card['route'] }}" class="stretched-link link-body-emphasis text-decoration-none">
                           {{ $card['value'] }}
                        </a>
                     </div>
                     <div class="text-body-secondary" style="font-size: 0.75rem;">{{ $card['meta'] }}</div>
                  </div>
                  <span class="admin-icon-badge bg-body-tertiary text-body-secondary border" aria-hidden="true">
                     <i class="bi {{ $card['icon'] }}"></i>
                  </span>
               </div>
            </div>
         </div>
      @endforeach
   </div>

   {{-- Tren Kunjungan 14 Hari Terakhir --}}
   <section class="card mb-4" aria-labelledby="visitTrendHeading">
      <div class="card-header bg-body d-flex flex-wrap align-items-center justify-content-between gap-2">
         <h2 id="visitTrendHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
            <i class="bi bi-graph-up text-primary" aria-hidden="true"></i>
            <span>Tren Kunjungan (14 Hari Terakhir)</span>
         </h2>
         <div class="small text-body-secondary">
            Total: <strong class="text-body">{{ number_format($trendSummary['views']) }}</strong> kunjungan
            &middot; <strong class="text-body">{{ number_format($trendSummary['unique']) }}</strong> pengunjung unik
         </div>
      </div>
      <div class="card-body">
         <div class="admin-trend-chart" role="img"
            aria-label="Grafik kunjungan 14 hari terakhir, total {{ $trendSummary['views'] }} kunjungan dan {{ $trendSummary['unique'] }} pengunjung unik.">
            @foreach ($dailyTrend as $point)
               <div class="admin-trend-col"
                  title="{{ $point['label'] }}: {{ number_format($point['views']) }} kunjungan ({{ number_format($point['unique']) }} unik)">
                  <span class="admin-trend-value text-body-secondary">{{ $point['views'] > 0 ? number_format($point['views']) : '' }}</span>
                  <div class="admin-trend-track">
                     <div class="admin-trend-bar {{ $point['is_today'] ? 'is-today' : '' }}"
                        style="height: {{ $point['views'] > 0 ? max(6, $point['pct']) : 2 }}%;"></div>
                  </div>
                  <span class="admin-trend-label {{ $point['is_today'] ? 'fw-semibold text-body' : 'text-body-secondary' }}">
                     {{ $point['date_label'] }}
                  </span>
               </div>
            @endforeach
         </div>
         @if ($trendSummary['views'] === 0)
            <p class="small text-body-secondary text-center mt-3 mb-0">Belum ada data kunjungan tercatat dalam 14 hari terakhir.</p>
         @else
            <div class="d-flex flex-wrap align-items-center justify-content-end gap-3 mt-3 small text-body-secondary">
               <span class="d-inline-flex align-items-center gap-1">
                  <span class="admin-legend-dot admin-legend-secondary" aria-hidden="true"></span> Hari sebelumnya
               </span>
               <span class="d-inline-flex align-items-center gap-1">
                  <span class="admin-legend-dot admin-legend-primary" aria-hidden="true"></span> Hari ini
               </span>
            </div>
         @endif
      </div>
   </section>

   {{-- Berita Terpopuler & Halaman Paling Dikunjungi --}}
   <div class="row g-4 mb-4">
      <div class="col-12 col-lg-6">
         <section class="card h-100" aria-labelledby="topNewsHeading">
            <div class="card-header bg-body d-flex align-items-center justify-content-between">
               <h2 id="topNewsHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
                  <i class="bi bi-newspaper text-primary" aria-hidden="true"></i>
                  <span>Berita Terpopuler</span>
               </h2>
               <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm">Kelola</a>
            </div>
            <div class="table-responsive">
               <table class="table table-hover align-middle mb-0">
                  <caption class="visually-hidden">Daftar 5 berita paling banyak dibaca</caption>
                  <thead>
                     <tr>
                        <th scope="col">Judul Berita</th>
                        <th scope="col" class="text-end">Dibaca</th>
                     </tr>
                  </thead>
                  <tbody>
                     @forelse ($topNews as $article)
                        <tr>
                           <td>
                              <a href="{{ route('admin.news.edit', $article) }}"
                                 class="link-body-emphasis text-decoration-none fw-medium d-block">
                                 {{ \Illuminate\Support\Str::limit($article->translated('title', 'id'), 60) }}
                              </a>
                              <div class="small text-body-secondary">{{ $article->published_at?->format('d/m/Y') ?? '—' }}</div>
                           </td>
                           <td class="text-end text-nowrap fw-semibold">
                              {{ number_format((int) $article->views_count) }}
                           </td>
                        </tr>
                     @empty
                        <tr>
                           <td colspan="2" class="text-center text-body-secondary py-4">Belum ada berita terbit.</td>
                        </tr>
                     @endforelse
                  </tbody>
               </table>
            </div>
         </section>
      </div>

      <div class="col-12 col-lg-6">
         <section class="card h-100" aria-labelledby="topPagesHeading">
            <div class="card-header bg-body d-flex align-items-center justify-content-between">
               <h2 id="topPagesHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
                  <i class="bi bi-compass text-primary" aria-hidden="true"></i>
                  <span>Halaman Populer (30 Hari)</span>
               </h2>
               <span class="small text-body-secondary">Berdasarkan kunjungan</span>
            </div>
            <div class="card-body">
               @forelse ($topPages as $page)
                  <div class="{{ !$loop->last ? 'mb-3' : '' }}">
                     <div class="d-flex justify-content-between align-items-baseline small mb-1">
                        <span class="fw-medium">{{ $page['label'] }}</span>
                        <span class="text-body-secondary text-nowrap">{{ number_format($page['views']) }} kunjungan</span>
                     </div>
                     <div class="admin-meter-track" aria-hidden="true">
                        <div class="admin-meter-fill" style="width: {{ max(4, $page['pct']) }}%;"></div>
                     </div>
                  </div>
               @empty
                  <p class="text-center text-body-secondary small my-4">Belum ada data kunjungan halaman.</p>
               @endforelse
            </div>
         </section>
      </div>
   </div>

   {{-- Pesan Kontak Terbaru --}}
   <section class="card" aria-labelledby="recentMessagesHeading">
      <div class="card-header bg-body d-flex align-items-center justify-content-between">
         <h2 id="recentMessagesHeading" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
            <i class="bi bi-inbox text-primary" aria-hidden="true"></i>
            <span>Pesan Kontak Terbaru</span>
         </h2>
         <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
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
                        <div class="small text-body-secondary">{{ $msg->email }}</div>
                     </td>
                     <td>{{ $msg->title }}</td>
                     <td>
                        <x-admin.badge :tone="$msg->is_read ? 'secondary' : 'danger'">
                           {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                        </x-admin.badge>
                     </td>
                     <td class="small text-body-secondary">{{ $msg->created_at?->format('d/m/Y H:i') }}</td>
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
