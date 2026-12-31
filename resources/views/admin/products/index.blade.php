@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Produk Konsumen')
@section('page-title', 'Produk Konsumen')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-box-seam text-primary" aria-hidden="true"></i>
            <span>Daftar Produk Konsumen</span>
         </h1>
         <p class="text-body-secondary small mb-0">Kelola SKU produk konsumen, jenis produk, kemasan, gramatur, foto produk, serta tautan beli (opsional).</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         <a href="{{ route('admin.catalog-spreadsheet.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i> Ekspor / Impor Excel
         </a>
         <a href="{{ route('admin.products.create', array_filter(['brand_id' => $selectedBrandId])) }}"
            class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Produk</a>
      </div>
   </div>

   <form method="get" action="{{ route('admin.products.index') }}" class="row g-2 align-items-end mb-3"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-3">
         <label for="filter_q" class="form-label small text-body-secondary mb-1">Cari Produk / Slug</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="filter_q" name="q" class="form-control"
               value="{{ $search ?? '' }}" placeholder="Nama, varian, kemasan, atau slug...">
         </div>
      </div>
      <div class="col-sm-6 col-lg-2">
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
      <div class="col-sm-6 col-lg-2">
         <label for="filter_variant_id" class="form-label small text-body-secondary mb-1">Filter Varian</label>
         <select id="filter_variant_id" name="variant_id" class="form-select form-select-sm">
            <option value="">Semua Varian</option>
            @foreach ($variants as $variant)
               <option value="{{ $variant->id }}" @selected((string) ($selectedVariantId ?? '') === (string) $variant->id)>
                  @if (! $selectedBrandId)
                     {{ $variant->brand?->name }} —
                  @endif
                  {{ $variant->translated('name', 'id') }}
               </option>
            @endforeach
         </select>
      </div>
      <div class="col-6 col-lg-2">
         <label for="filter_image_status" class="form-label small text-body-secondary mb-1">Status Foto</label>
         <select id="filter_image_status" name="image_status" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="missing" @selected(($selectedImageStatus ?? '') === 'missing')>Belum Ada Foto</option>
            <option value="present" @selected(($selectedImageStatus ?? '') === 'present')>Sudah Ada Foto</option>
         </select>
      </div>
      <div class="col-6 col-sm-4 col-lg-1">
         <label for="filter_status" class="form-label small text-body-secondary mb-1">Status</label>
         <select id="filter_status" name="status" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="active" @selected(($selectedStatus ?? '') === 'active')>Aktif</option>
            <option value="inactive" @selected(($selectedStatus ?? '') === 'inactive')>Nonaktif</option>
         </select>
      </div>
      <div class="col-6 col-sm-4 col-lg-auto">
         <label for="filter_per_page" class="form-label small text-body-secondary mb-1">Tampil</label>
         <select id="filter_per_page" name="per_page" class="form-select form-select-sm">
            @foreach (($perPageOptions ?? [15, 25, 50, 100]) as $opt)
               <option value="{{ $opt }}" @selected((int) ($perPage ?? 25) === $opt)>{{ $opt }} baris</option>
            @endforeach
         </select>
      </div>
      <div class="col-auto d-flex align-items-center gap-1" data-live-filter-actions>
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if ($selectedBrandId || ($selectedVariantId ?? null) || ($selectedImageStatus ?? '') !== '' || ($selectedStatus ?? '') !== '' || ($search ?? '') !== '' || (int) ($perPage ?? 25) !== (int) ($defaultPerPage ?? 25))
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm" data-live-filter-results>
      <div class="card-header bg-body py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
         <span class="small text-body-secondary">
            @if ($canDragReorder ?? false)
               <i class="bi bi-grip-vertical me-1" aria-hidden="true"></i>Mode seret &amp; lepas aktif &mdash; seret baris, gunakan panah, atau ubah angka urutan (tersimpan otomatis).
            @else
               <i class="bi bi-arrow-down-up me-1" aria-hidden="true"></i>Ubah angka urutan langsung pada kolom Urutan (tersimpan otomatis). Filter 1 <strong>Merek</strong> (non-Supresso) atau <strong>Merek + Varian</strong> (Supresso) untuk mengaktifkan seret &amp; lepas.
            @endif
         </span>
         <span data-sort-status class="small text-body-secondary" role="status" aria-live="polite"></span>
      </div>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar katalog produk</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Produk</th>
                  <th scope="col">Merek / Varian / Jenis</th>
                  <th scope="col">Kemasan &amp; Gramatur</th>
                  <th scope="col">Tautan Beli</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'products') }}"
               data-sort-draggable="{{ ($canDragReorder ?? false) ? '1' : '0' }}">
               @forelse ($products as $product)
                  @php
                     $displayTitle = $product->displayName('id');
                     $displayPack = $product->displayPackLabel('id');
                     $resolvedCategory = $product->resolvedCategory();
                  @endphp
                  <tr data-sort-id="{{ $product->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$product->id" :order="$product->sort_order"
                           :label="$displayTitle" :draggable="(bool) ($canDragReorder ?? false)" />
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-2">
                           @if ($product->image)
                              <img src="{{ SiteData::mediaUrl($product->image) }}"
                                 alt="{{ $displayTitle }}"
                                 class="rounded border bg-body-tertiary flex-shrink-0" style="width: 44px; height: 44px; object-fit: contain;">
                           @else
                              <span class="rounded border bg-body-tertiary text-body-secondary d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 44px; height: 44px;" title="Belum ada foto" aria-label="Belum ada foto">
                                 <i class="bi bi-image" aria-hidden="true"></i>
                              </span>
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
                        <x-admin.status-switch resource="products" :id="$product->id" :active="$product->is_active" :label="$displayTitle" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.products.create', ['duplicate' => $product->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.products.edit', array_merge(['product' => $product], $returnFilters ?? [])) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}"
                           class="d-inline" onsubmit="return confirm('Hapus produk ini?');">
                           @csrf
                           @method('DELETE')
                           @if (! empty($returnFilters))
                              <input type="hidden" name="return_brand_id" value="{{ $returnFilters['brand_id'] ?? '' }}">
                              <input type="hidden" name="return_variant_id" value="{{ $returnFilters['variant_id'] ?? '' }}">
                              <input type="hidden" name="return_image_status" value="{{ $returnFilters['image_status'] ?? '' }}">
                              <input type="hidden" name="return_status" value="{{ $returnFilters['status'] ?? '' }}">
                              <input type="hidden" name="return_q" value="{{ $returnFilters['q'] ?? '' }}">
                              <input type="hidden" name="return_per_page" value="{{ $returnFilters['per_page'] ?? '' }}">
                              <input type="hidden" name="return_page" value="{{ $returnFilters['page'] ?? '' }}">
                           @endif
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada produk konsumen.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($products->hasPages())
         <div class="card-footer bg-body">
            {{ $products->links() }}
         </div>
      @endif
   </div>
@endsection
