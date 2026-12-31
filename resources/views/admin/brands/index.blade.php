@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
@endphp

@section('title', 'Merek Konsumen')
@section('page-title', 'Merek Konsumen')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-award text-primary" aria-hidden="true"></i><span>Merek Konsumen</span></h1>
         <p class="text-body-secondary small mb-0">Kelola merek, deskripsi bilingual, logo terang/gelap, dan 3 thumbnail mega-menu terpisah.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         <a href="{{ route('admin.catalog-spreadsheet.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i> Ekspor / Impor Excel
         </a>
         <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Merek
         </a>
      </div>
   </div>

   <div class="card shadow-sm">
      <div class="card-header bg-body py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
         <span class="small text-body-secondary">
            <i class="bi bi-grip-vertical me-1" aria-hidden="true"></i>Seret baris, gunakan panah, atau ubah angka urutan — tersimpan otomatis.
         </span>
         <span data-sort-status class="small text-body-secondary" role="status" aria-live="polite"></span>
      </div>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar merek produk</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Merek</th>
                  <th scope="col">Kategori</th>
                  <th scope="col">Tata Letak</th>
                  <th scope="col">Varian / SKU</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'brands') }}" data-sort-draggable="1">
               @forelse ($brands as $brand)
                  @php
                     $logoLight = SiteData::mediaUrl($brand->logo_light);
                     $logoDark = SiteData::mediaUrl($brand->logo_dark) ?? $logoLight;
                     $logoInitial = $logoLight ?? $logoDark;
                  @endphp
                  <tr data-sort-id="{{ $brand->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$brand->id" :order="$brand->sort_order" :label="$brand->name" :draggable="true" />
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-3 min-w-0">
                           <div class="admin-brand-thumb">
                              @if ($logoInitial)
                                 <img src="{{ $logoInitial }}"
                                    data-img-theme-light="{{ $logoLight ?? $logoDark }}"
                                    data-img-theme-dark="{{ $logoDark ?? $logoLight }}"
                                    alt="Logo {{ $brand->name }}" loading="lazy" decoding="async">
                              @else
                                 <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                                    data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                                    loading="lazy" decoding="async" class="is-fallback">
                              @endif
                           </div>
                           <div class="min-w-0">
                              <div class="fw-medium">{{ $brand->name }}</div>
                              <div class="small text-body-secondary"><code>{{ $brand->slug }}</code></div>
                           </div>
                        </div>
                     </td>
                     <td class="small">{{ $brand->category?->translated('name', 'id') ?? '—' }}</td>
                     <td>
                        <x-admin.badge :tone="$brand->layout_type === 'supresso' ? 'primary' : 'secondary'">
                           {{ $brand->layout_type === 'supresso' ? 'Supresso (Koleksi)' : 'Standar' }}
                        </x-admin.badge>
                     </td>
                     <td class="small text-nowrap">
                        <a href="{{ route('admin.product-variants.index', ['brand_id' => $brand->id]) }}"
                           class="link-body-emphasis text-decoration-none link-opacity-75-hover fw-medium"
                           title="Lihat daftar varian {{ $brand->name }}">
                           {{ $brand->variants_count }} varian
                        </a>
                        <span class="text-body-secondary mx-1">&middot;</span>
                        <a href="{{ route('admin.products.index', ['brand_id' => $brand->id]) }}"
                           class="link-body-emphasis text-decoration-none link-opacity-75-hover fw-medium"
                           title="Lihat daftar SKU {{ $brand->name }}">
                           {{ $brand->products_count }} SKU
                        </a>
                     </td>
                     <td>
                        <x-admin.status-switch resource="brands" :id="$brand->id" :active="$brand->is_active" :label="$brand->name" />
                     </td>
                     <td class="text-end text-nowrap">
                        @if ($brand->is_active)
                           @php
                              $brandPublicUrl = $brand->layout_type === \App\Models\Brand::LAYOUT_SUPRESSO
                                  ? route('products.supresso', ['locale' => 'id'])
                                  : route('products.non-supresso', ['locale' => 'id', 'brand' => $brand->slug]);
                           @endphp
                           <a href="{{ $brandPublicUrl }}" target="_blank" rel="noopener noreferrer"
                              class="btn btn-outline-secondary btn-sm"
                              title="Lihat merek {{ $brand->name }} di situs publik"
                              aria-label="Lihat merek {{ $brand->name }} di situs publik">
                              <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                           </a>
                        @endif
                        <a href="{{ route('admin.brands.edit', $brand) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.brands.destroy', $brand) }}" class="d-inline"
                           onsubmit="return confirm('Hapus merek beserta seluruh varian dan produknya?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada merek.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
