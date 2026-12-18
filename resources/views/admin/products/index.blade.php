@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Produk Konsumen')
@section('page-title', 'Produk Konsumen')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Daftar Produk Konsumen</h1>
         <p class="text-body-secondary small mb-0">Kelola SKU produk konsumen, jenis produk, kemasan, gramatur, foto produk, serta tautan beli (opsional).</p>
      </div>
      <a href="{{ route('admin.products.create', array_filter(['brand_id' => $selectedBrandId])) }}"
         class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Produk</a>
   </div>

   <form method="get" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end mb-3">
      <div class="col-sm-6 col-md-4">
         <label for="filter_brand_id" class="form-label small text-body-secondary mb-1">Filter Merek</label>
         <select id="filter_brand_id" name="brand_id" class="form-select form-select-sm">
            <option value="">Semua Merek</option>
            @foreach ($brands as $brand)
               <option value="{{ $brand->id }}" @selected((string) $selectedBrandId === (string) $brand->id)>
                  {{ $brand->name }}
               </option>
            @endforeach
         </select>
      </div>
      <div class="col-auto">
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if ($selectedBrandId)
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar katalog produk</caption>
            <thead>
               <tr>
                  <th scope="col">Produk</th>
                  <th scope="col">Merek / Varian / Jenis</th>
                  <th scope="col">Kemasan &amp; Gramatur</th>
                  <th scope="col">Tautan Beli</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($products as $product)
                  @php
                     $displayTitle = $product->displayName('id');
                     $displayPack = $product->displayPackLabel('id');
                     $resolvedCategory = $product->resolvedCategory();
                  @endphp
                  <tr>
                     <td>
                        <div class="d-flex align-items-center gap-2">
                           @if ($product->image)
                              <img src="{{ SiteData::mediaUrl($product->image) }}"
                                 alt="{{ $displayTitle }}"
                                 class="rounded border bg-body-tertiary" style="width: 44px; height: 44px; object-fit: contain;">
                           @endif
                           <div>
                              <div class="fw-medium">{{ $displayTitle }}</div>
                              <div class="small text-body-secondary">
                                 <code>{{ $product->slug }}</code>
                                 @if ($resolvedCategory)
                                    &middot; {{ $resolvedCategory->translated('name', 'id') }}
                                 @endif
                              </div>
                           </div>
                        </div>
                     </td>
                     <td>
                        <div class="fw-medium">{{ $product->brand?->name ?? '—' }}</div>
                        <div class="small text-body-secondary">
                           {{ collect([$product->variant?->translated('name', 'id'), $product->productType?->translated('name', 'id')])->filter()->implode(' · ') ?: '—' }}
                        </div>
                     </td>
                     <td class="small">
                        @if ($displayPack !== '')
                           <div class="fw-medium">{{ $displayPack }}</div>
                        @else
                           <span class="text-body-secondary">—</span>
                        @endif
                     </td>
                     <td>
                        @if ($product->buy_url)
                           <a href="{{ $product->buy_url }}" target="_blank" rel="noopener noreferrer"
                              class="badge fw-medium bg-info-subtle text-info-emphasis border border-info-subtle text-decoration-none">Tersedia</a>
                        @else
                           <span class="text-body-secondary small">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.badge :tone="$product->is_active ? 'success' : 'secondary'">
                           {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.products.create', ['duplicate' => $product->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}"
                           class="d-inline" onsubmit="return confirm('Hapus produk ini?');">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada produk konsumen.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($products->hasPages())
         <div class="card-footer">
            {{ $products->links('pagination::bootstrap-5') }}
         </div>
      @endif
   </div>
@endsection
