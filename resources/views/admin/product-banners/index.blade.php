@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Spanduk Produk')
@section('page-title', 'Spanduk Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-card-image text-primary" aria-hidden="true"></i><span>Spanduk Halaman Produk</span></h1>
         <p class="text-body-secondary small mb-0">Kelola slide spanduk yang tampil di bagian atas halaman Produk.</p>
      </div>
      <a href="{{ route('admin.product-banners.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Spanduk</a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar spanduk produk</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Pratinjau</th>
                  <th scope="col">Judul (ID / EN)</th>
                  <th scope="col">Tautan Beli</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'product-banners') }}" data-sort-draggable="1">
               @forelse ($banners as $banner)
                  <tr data-sort-id="{{ $banner->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$banner->id" :order="$banner->sort_order"
                           :label="$banner->rawTranslation('title', 'id')" :draggable="true" />
                     </td>
                     <td style="width: 112px;">
                        @if ($banner->image)
                           <img src="{{ SiteData::mediaUrl($banner->image) }}"
                              alt="{{ $banner->translated('title', 'id') }}"
                              class="rounded border bg-body-tertiary" style="width: 96px; height: 54px; object-fit: cover;">
                        @else
                           <span class="text-body-secondary small">—</span>
                        @endif
                     </td>
                     <td>
                        <div class="fw-medium">{{ $banner->rawTranslation('title', 'id') }}</div>
                        @if ($banner->rawTranslation('title', 'en') !== '')
                           <div class="small text-body-secondary">{{ $banner->rawTranslation('title', 'en') }}</div>
                        @endif
                     </td>
                     <td>
                        @if ($banner->buy_url)
                           <a href="{{ $banner->buy_url }}" target="_blank" rel="noopener noreferrer"
                              class="badge fw-medium bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none">Tersedia</a>
                        @else
                           <span class="text-body-secondary small">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.status-switch resource="product-banners" :id="$banner->id" :active="$banner->is_active"
                           :label="$banner->rawTranslation('title', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.product-banners.edit', $banner) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.product-banners.destroy', $banner) }}"
                           class="d-inline" data-confirm="Hapus spanduk produk ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada spanduk produk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
