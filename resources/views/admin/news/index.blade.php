@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
@endphp

@section('title', 'Berita & Acara')
@section('page-title', 'Berita & Acara')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-newspaper text-primary" aria-hidden="true"></i>
            <span>Berita &amp; Acara</span>
         </h1>
         <p class="text-body-secondary small mb-0">Kelola artikel berita dan kalender acara (ID &amp; EN).</p>
      </div>
      <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Berita
      </a>
   </div>

   <form method="get" action="{{ route('admin.news.index') }}" class="row g-2 align-items-end mb-3"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-4">
         <label for="news_filter_q" class="form-label small text-body-secondary mb-1">Cari Judul / Slug</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="news_filter_q" name="q" class="form-control"
               value="{{ $search ?? '' }}" placeholder="Ketik judul atau slug berita...">
         </div>
      </div>
      <div class="col-6 col-sm-4 col-lg-2">
         <label for="news_filter_status" class="form-label small text-body-secondary mb-1">Status</label>
         <select id="news_filter_status" name="status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <option value="published" @selected(($selectedStatus ?? '') === 'published')>Terbit</option>
            <option value="draft" @selected(($selectedStatus ?? '') === 'draft')>Draf</option>
         </select>
      </div>
      <div class="col-6 col-sm-4 col-lg-auto">
         <label for="news_filter_per_page" class="form-label small text-body-secondary mb-1">Tampil</label>
         <select id="news_filter_per_page" name="per_page" class="form-select form-select-sm">
            @foreach (($perPageOptions ?? [15, 25, 50, 100]) as $opt)
               <option value="{{ $opt }}" @selected((int) ($perPage ?? 15) === $opt)>{{ $opt }} baris</option>
            @endforeach
         </select>
      </div>
      <div class="col-auto d-flex align-items-center gap-1" data-live-filter-actions>
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if (($search ?? '') !== '' || ($selectedStatus ?? '') !== '' || (int) ($perPage ?? 15) !== (int) ($defaultPerPage ?? 15))
            <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm" data-live-filter-results>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar berita dan acara</caption>
                        <thead>
               <tr>
                  <th scope="col">Tanggal</th>
                  <th scope="col">Judul (ID)</th>
                  <th scope="col" class="text-end">Dibaca</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($articles as $article)
                  @php
                     $newsThumb = SiteData::mediaUrl($article->image);
                  @endphp
                  <tr>
                     <td class="small text-nowrap">{{ $article->published_at?->format('d/m/Y') ?? '—' }}</td>
                     <td>
                        <div class="d-flex align-items-center gap-3 min-w-0">
                           <div class="admin-news-thumb">
                              @if ($newsThumb)
                                 <img src="{{ $newsThumb }}" alt="{{ $article->translated('title', 'id') }}"
                                    loading="lazy" decoding="async">
                              @else
                                 <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                                    data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                                    loading="lazy" decoding="async" class="is-fallback">
                              @endif
                           </div>
                           <div class="min-w-0">
                              <div class="fw-medium">{{ $article->translated('title', 'id') }}</div>
                              <div class="small text-body-secondary"><code>{{ $article->slug }}</code></div>
                           </div>
                        </div>
                     </td>
                     <td class="text-end text-nowrap small text-body-secondary">
                        {{ number_format((int) $article->views_count) }}
                     </td>
                     <td>
                        <x-admin.badge :tone="$article->is_published ? 'success' : 'secondary'">
                           {{ $article->is_published ? 'Terbit' : 'Draf' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        @if ($article->is_published)
                           <a href="{{ route('news', ['locale' => 'id', 'slug' => $article->slug]) }}"
                              target="_blank" rel="noopener noreferrer"
                              class="btn btn-outline-secondary btn-sm"
                              title="Lihat berita di situs publik"
                              aria-label="Lihat berita {{ $article->translated('title', 'id') }} di situs publik">
                              <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                           </a>
                        @endif
                        <a href="{{ route('admin.news.create', ['duplicate' => $article->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.news.edit', $article) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.news.destroy', $article) }}" class="d-inline"
                           onsubmit="return confirm('Hapus berita ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada berita atau acara.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($articles->hasPages())
         <div class="card-footer bg-body">
            {{ $articles->links() }}
         </div>
      @endif
   </div>
@endsection
