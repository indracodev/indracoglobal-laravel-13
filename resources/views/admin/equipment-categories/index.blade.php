@extends('layouts.admin')

@section('title', 'Kategori Peralatan')
@section('page-title', 'Kategori Peralatan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-grid text-primary" aria-hidden="true"></i><span>Kategori Mesin &amp; Peralatan</span></h1>
         <p class="text-body-secondary small mb-0">Kelola kelompok peralatan seperti Mesin Kopi, Dispenser Minuman, dan Aksesoris.</p>
      </div>
      <a href="{{ route('admin.equipment-categories.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Kategori</a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar kategori mesin dan peralatan</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Nama (ID / EN)</th>
                  <th scope="col">Slug</th>
                  <th scope="col">Jumlah Item</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'equipment-categories') }}" data-sort-draggable="1">
               @forelse ($categories as $category)
                  <tr data-sort-id="{{ $category->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$category->id" :order="$category->sort_order"
                           :label="$category->rawTranslation('name', 'id')" :draggable="true" />
                     </td>
                     <td>
                        <div class="fw-medium">{{ $category->rawTranslation('name', 'id') }}</div>
                        @if ($category->rawTranslation('name', 'en') !== '')
                           <div class="small text-body-secondary">{{ $category->rawTranslation('name', 'en') }}</div>
                        @endif
                     </td>
                     <td><code>{{ $category->slug }}</code></td>
                     <td>{{ $category->items_count }}</td>
                     <td>
                        <x-admin.status-switch resource="equipment-categories" :id="$category->id" :active="$category->is_active"
                           :label="$category->rawTranslation('name', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.equipment-categories.edit', $category) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.equipment-categories.destroy', $category) }}"
                           class="d-inline" data-confirm="Hapus kategori ini? Semua item peralatan di dalamnya juga akan terhapus.">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada kategori peralatan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
