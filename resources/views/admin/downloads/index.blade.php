@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
@endphp

@section('title', 'Unduhan / Brosur')
@section('page-title', 'Unduhan / Brosur')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-file-earmark-arrow-down text-primary" aria-hidden="true"></i><span>Unduhan / Brosur</span></h1>
         <p class="text-body-secondary small mb-0">Kelola brosur profil perusahaan dan spesifikasi produk (PDF).</p>
      </div>
      <a href="{{ route('admin.downloads.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Brosur
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar brosur unduhan</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Judul</th>
                  <th scope="col">Subjudul (ID)</th>
                  <th scope="col">Berkas PDF</th>
                  <th scope="col" class="text-end">Unduhan</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'downloads') }}" data-sort-draggable="1">
               @forelse ($downloads as $download)
                  @php
                     $coverUrl = SiteData::mediaUrl($download->cover_image);
                  @endphp
                  <tr data-sort-id="{{ $download->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$download->id" :order="$download->sort_order"
                           :label="$download->title" :draggable="true" />
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-3 min-w-0">
                           <div class="admin-download-thumb">
                              @if ($coverUrl)
                                 <img src="{{ $coverUrl }}" alt="Sampul {{ $download->title }}" loading="lazy" decoding="async">
                              @else
                                 <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                                    data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                                    loading="lazy" decoding="async" class="is-fallback">
                              @endif
                           </div>
                           <div class="fw-medium min-w-0">{{ $download->title }}</div>
                        </div>
                     </td>
                     <td class="small">{{ $download->translated('subtitle', 'id') }}</td>
                     <td class="small">
                        @if ($download->file_path)
                           <x-admin.badge tone="info">PDF Tersedia</x-admin.badge>
                        @else
                           <span class="text-body-secondary">Belum diunggah</span>
                        @endif
                     </td>
                     <td class="text-end text-nowrap small text-body-secondary">
                        {{ number_format((int) $download->downloads_count) }}
                     </td>
                     <td>
                        <x-admin.status-switch resource="downloads" :id="$download->id" :active="$download->is_active"
                           :label="$download->title" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.downloads.edit', $download) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.downloads.destroy', $download) }}" class="d-inline"
                           data-confirm="Hapus brosur ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada brosur unduhan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
