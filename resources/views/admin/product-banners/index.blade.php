@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Hero Banner Produk')
@section('page-title', 'Hero Banner Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Hero Banner Halaman Produk</h1>
         <p class="text-body-secondary small mb-0">Kelola slide carousel yang tampil di bagian atas halaman Produk.</p>
      </div>
      <a href="{{ route('admin.product-banners.create') }}" class="btn btn-primary btn-sm">+ Tambah Banner</a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar spanduk produk</caption>
                        <thead>
               <tr>
                  <th scope="col">Pratinjau</th>
                  <th scope="col">Judul (ID / EN)</th>
                  <th scope="col">Tautan Beli</th>
                  <th scope="col">Urutan</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($banners as $banner)
                  <tr>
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
                              class="badge text-bg-info text-decoration-none">Tersedia</a>
                        @else
                           <span class="text-body-secondary small">Belum diisi</span>
                        @endif
                     </td>
                     <td>{{ $banner->sort_order }}</td>
                     <td>
                        <span class="badge text-bg-{{ $banner->is_active ? 'success' : 'secondary' }}">
                           {{ $banner->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.product-banners.edit', $banner) }}" class="btn btn-outline-primary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.product-banners.destroy', $banner) }}"
                           class="d-inline" onsubmit="return confirm('Hapus hero banner ini?');">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada hero banner produk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
