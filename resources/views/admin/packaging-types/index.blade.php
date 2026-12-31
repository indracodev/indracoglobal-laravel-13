@extends('layouts.admin')

@section('title', 'Jenis Kemasan')
@section('page-title', 'Jenis Kemasan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-bag text-primary" aria-hidden="true"></i><span>Jenis Kemasan</span></h1>
         <p class="text-body-secondary small mb-0">Master kemasan produk konsumen (Can, Strip Pack, Sachet, Bag, Pouch, Tupper).</p>
      </div>
      <a href="{{ route('admin.packaging-types.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Kemasan
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar jenis kemasan produk</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Nama (ID / EN)</th>
                  <th scope="col">Dipakai Produk</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'packaging-types') }}" data-sort-draggable="1">
               @forelse ($packagings as $packaging)
                  <tr data-sort-id="{{ $packaging->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$packaging->id" :order="$packaging->sort_order"
                           :label="$packaging->translated('name', 'id')" :draggable="true" />
                     </td>
                     <td>
                        <div class="fw-medium">{{ $packaging->translated('name', 'id') }}</div>
                        <div class="small text-body-secondary">{{ $packaging->rawTranslation('name', 'en') ?: '—' }} &middot; <code>{{ $packaging->slug }}</code></div>
                     </td>
                     <td>{{ $packaging->products_count }}</td>
                     <td>
                        <x-admin.status-switch resource="packaging-types" :id="$packaging->id" :active="$packaging->is_active"
                           :label="$packaging->translated('name', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.packaging-types.edit', $packaging) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.packaging-types.destroy', $packaging) }}" class="d-inline"
                           data-confirm="Hapus jenis kemasan ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada jenis kemasan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
