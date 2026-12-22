@extends('layouts.admin')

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
                  <tr data-sort-id="{{ $brand->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$brand->id" :order="$brand->sort_order" :label="$brand->name" :draggable="true" />
                     </td>
                     <td>
                        <div class="fw-medium">{{ $brand->name }}</div>
                        <div class="small text-body-secondary"><code>{{ $brand->slug }}</code></div>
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
