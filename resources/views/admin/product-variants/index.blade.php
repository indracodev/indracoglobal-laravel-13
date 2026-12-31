@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Varian Produk')
@section('page-title', 'Varian Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-palette text-primary" aria-hidden="true"></i>
            <span>Varian Produk &amp; Profil Rasa</span>
         </h1>
         <p class="text-body-secondary small mb-0">Kelola varian produk beserta warna tema, ikon lingkaran, peta asal, serta tingkat keasaman &amp; kekentalan (Supresso).</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         <a href="{{ route('admin.catalog-spreadsheet.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i> Ekspor / Impor Excel
         </a>
         <a href="{{ route('admin.product-variants.create', array_filter(['brand_id' => $selectedBrandId])) }}"
            class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Varian</a>
      </div>
   </div>

   <form method="get" action="{{ route('admin.product-variants.index') }}" class="row g-2 align-items-end mb-3"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-3">
         <label for="filter_q" class="form-label small text-body-secondary mb-1">Cari Varian / Slug</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="filter_q" name="q" class="form-control"
               value="{{ $search ?? '' }}" placeholder="Nama varian atau slug...">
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
         <label for="filter_collection_id" class="form-label small text-body-secondary mb-1">Filter Koleksi / Seri</label>
         <select id="filter_collection_id" name="collection_id" class="form-select form-select-sm">
            <option value="">Semua Koleksi</option>
            @foreach ($collections as $collection)
               <option value="{{ $collection->id }}" @selected((string) ($selectedCollectionId ?? '') === (string) $collection->id)>
                  @if (! $selectedBrandId)
                     {{ $collection->brand?->name }} —
                  @endif
                  {{ $collection->translated('name', 'id') }}
               </option>
            @endforeach
         </select>
      </div>
      <div class="col-6 col-lg-2">
         <label for="filter_image_status" class="form-label small text-body-secondary mb-1">Status Media</label>
         <select id="filter_image_status" name="image_status" class="form-select form-select-sm">
            <option value="">Semua</option>
            <option value="missing" @selected(($selectedImageStatus ?? '') === 'missing')>Ikon / Latar Belum Lengkap</option>
            <option value="present" @selected(($selectedImageStatus ?? '') === 'present')>Sudah Ada Ikon</option>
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
         @if ($selectedBrandId || ($selectedCollectionId ?? null) || ($selectedImageStatus ?? '') !== '' || ($selectedStatus ?? '') !== '' || ($search ?? '') !== '' || (int) ($perPage ?? 25) !== (int) ($defaultPerPage ?? 25))
            <a href="{{ route('admin.product-variants.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm" data-live-filter-results>
      <div class="card-header bg-body py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
         <span class="small text-body-secondary">
            @if ($canDragReorder ?? false)
               <i class="bi bi-grip-vertical me-1" aria-hidden="true"></i>Mode seret &amp; lepas aktif &mdash; seret baris, gunakan panah, atau ubah angka urutan (tersimpan otomatis).
            @else
               <i class="bi bi-arrow-down-up me-1" aria-hidden="true"></i>Ubah angka urutan langsung pada kolom Urutan (tersimpan otomatis). Filter 1 <strong>Merek</strong> (non-Supresso) atau <strong>Koleksi / Seri</strong> (Supresso) untuk mengaktifkan seret &amp; lepas.
            @endif
         </span>
         <span data-sort-status class="small text-body-secondary" role="status" aria-live="polite"></span>
      </div>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar varian produk</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Merek / Koleksi</th>
                  <th scope="col">Varian</th>
                  <th scope="col">Warna Tema</th>
                  <th scope="col">Produk</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'product-variants') }}"
               data-sort-draggable="{{ ($canDragReorder ?? false) ? '1' : '0' }}">
               @forelse ($variants as $variant)
                  <tr data-sort-id="{{ $variant->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$variant->id" :order="$variant->sort_order"
                           :label="$variant->rawTranslation('name', 'id')" :draggable="(bool) ($canDragReorder ?? false)" />
                     </td>
                     <td>
                        <div class="fw-medium">{{ $variant->brand?->name ?? '—' }}</div>
                        @if ($variant->collection)
                           <div class="small text-body-secondary">{{ $variant->collection->translated('name', 'id') }}</div>
                        @endif
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-2">
                           @if ($variant->circle_image)
                              <img src="{{ SiteData::mediaUrl($variant->circle_image) }}"
                                 alt="{{ $variant->translated('name', 'id') }}"
                                 class="rounded-circle border flex-shrink-0" style="width: 32px; height: 32px; object-fit: cover;">
                           @else
                              <span class="rounded-circle border bg-body-tertiary text-body-secondary d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 32px; height: 32px;" title="Belum ada ikon lingkaran" aria-label="Belum ada ikon lingkaran">
                                 <i class="bi bi-image small" aria-hidden="true"></i>
                              </span>
                           @endif
                           <div>
                              <div class="fw-medium">{{ $variant->rawTranslation('name', 'id') }}</div>
                              <div class="small text-body-secondary">
                                 <code>{{ $variant->slug }}</code>
                                 @if ($variant->brand?->layout_type === \App\Models\Brand::LAYOUT_SUPRESSO)
                                    &middot; Latar: {{ $variant->map_image ? 'Ada' : 'Belum' }}
                                 @endif
                              </div>
                           </div>
                        </div>
                     </td>
                     <td>
                        @php $safeHex = $variant->safeColorHex(''); @endphp
                        @if ($safeHex !== '')
                           <span class="d-inline-flex align-items-center gap-2">
                              <span class="rounded-circle border d-inline-block"
                                 style="width: 18px; height: 18px; background-color: {{ $safeHex }};"
                                 aria-hidden="true"></span>
                              <code class="small">{{ $safeHex }}</code>
                           </span>
                        @else
                           <span class="text-body-secondary small">—</span>
                        @endif
                     </td>
                     <td>
                        <a href="{{ route('admin.products.index', ['brand_id' => $variant->brand_id, 'variant_id' => $variant->id]) }}"
                           class="badge bg-body-tertiary text-body border text-decoration-none fw-medium"
                           title="Lihat SKU produk untuk varian ini">
                           {{ $variant->products_count }} SKU
                        </a>
                     </td>
                     <td>
                        <x-admin.status-switch resource="product-variants" :id="$variant->id" :active="$variant->is_active"
                           :label="$variant->rawTranslation('name', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.product-variants.create', ['duplicate' => $variant->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.product-variants.edit', array_merge(['product_variant' => $variant], $returnFilters ?? [])) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.product-variants.destroy', $variant) }}"
                           class="d-inline" onsubmit="return confirm('Hapus varian ini? Produk di bawahnya akan dilepas dari varian ini.');">
                           @csrf
                           @method('DELETE')
                           @if (! empty($returnFilters))
                              <input type="hidden" name="return_brand_id" value="{{ $returnFilters['brand_id'] ?? '' }}">
                              <input type="hidden" name="return_collection_id" value="{{ $returnFilters['collection_id'] ?? '' }}">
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
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada varian produk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($variants->hasPages())
         <div class="card-footer bg-body">
            {{ $variants->links() }}
         </div>
      @endif
   </div>
@endsection
