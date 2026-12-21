@extends('layouts.admin')

@section('title', 'Koleksi Merek')
@section('page-title', 'Koleksi Merek')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-collection text-primary" aria-hidden="true"></i><span>Koleksi Merek (Tab Supresso)</span></h1>
         <p class="text-body-secondary small mb-0">Kelola tab koleksi pada halaman merek seperti <span lang="en">Single Origin</span>, <span lang="en">Gourmet</span>, <span lang="en">World Blend</span>, <span lang="en">The Collection</span>, dan Kraton.</p>
      </div>
      <a href="{{ route('admin.brand-collections.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Koleksi</a>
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
            <caption class="visually-hidden">Daftar koleksi merek</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Merek</th>
                  <th scope="col">Nama (ID / EN)</th>
                  <th scope="col">Slug</th>
                  <th scope="col">Varian</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'brand-collections') }}" data-sort-draggable="1">
               @forelse ($collections as $collection)
                  <tr data-sort-id="{{ $collection->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$collection->id" :order="$collection->sort_order"
                           :label="$collection->rawTranslation('name', 'id')" :draggable="true" />
                     </td>
                     <td class="fw-medium">{{ $collection->brand?->name ?? '—' }}</td>
                     <td>
                        <div class="fw-medium">{{ $collection->rawTranslation('name', 'id') }}</div>
                        @if ($collection->rawTranslation('name', 'en') !== '')
                           <div class="small text-body-secondary">{{ $collection->rawTranslation('name', 'en') }}</div>
                        @endif
                     </td>
                     <td><code>{{ $collection->slug }}</code></td>
                     <td>
                        <a href="{{ route('admin.product-variants.index', ['brand_id' => $collection->brand_id, 'collection_id' => $collection->id]) }}"
                           class="badge bg-body-tertiary text-body border text-decoration-none fw-medium"
                           title="Lihat &amp; urutkan varian dalam koleksi ini">
                           {{ $collection->variants_count }} varian
                        </a>
                     </td>
                     <td>
                        <x-admin.badge :tone="$collection->is_active ? 'success' : 'secondary'">
                           {{ $collection->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.brand-collections.edit', $collection) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.brand-collections.destroy', $collection) }}"
                           class="d-inline" onsubmit="return confirm('Hapus koleksi ini? Varian terkait akan dilepas dari koleksi ini.');">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada koleksi merek.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
