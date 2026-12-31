@extends('layouts.admin')

@section('title', 'Jenis Produk')
@section('page-title', 'Jenis Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-layers text-primary" aria-hidden="true"></i><span>Jenis / Tipe Produk</span></h1>
         <p class="text-body-secondary small mb-0">Master bentuk olahan produk konsumen (mis. Biji Kopi / Coffee Beans, Kopi Bubuk, Kapsul Kopi, Kopi Drip, Bubuk).</p>
      </div>
      <a href="{{ route('admin.product-types.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Jenis Produk
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar jenis produk konsumen</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Nama (ID / EN)</th>
                  <th scope="col">Kategori</th>
                  <th scope="col">Dipakai Produk</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'product-types') }}" data-sort-draggable="1">
               @forelse ($productTypes as $type)
                  <tr data-sort-id="{{ $type->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$type->id" :order="$type->sort_order"
                           :label="$type->translated('name', 'id')" :draggable="true" />
                     </td>
                     <td>
                        <div class="fw-medium">{{ $type->translated('name', 'id') }}</div>
                        <div class="small text-body-secondary">{{ $type->rawTranslation('name', 'en') ?: '—' }} &middot; <code>{{ $type->slug }}</code></div>
                     </td>
                     <td class="small">
                        {{ $type->category?->translated('name', 'id') ?? 'Semua Kategori' }}
                     </td>
                     <td>{{ $type->products_count }}</td>
                     <td>
                        <x-admin.status-switch resource="product-types" :id="$type->id" :active="$type->is_active"
                           :label="$type->translated('name', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.product-types.edit', $type) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.product-types.destroy', $type) }}" class="d-inline"
                           data-confirm="Hapus jenis produk ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada jenis produk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
