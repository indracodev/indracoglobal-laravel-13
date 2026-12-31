@extends('layouts.admin')

@section('title', 'Gramatur')
@section('page-title', 'Gramatur')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-rulers text-primary" aria-hidden="true"></i><span>Gramatur Produk</span></h1>
         <p class="text-body-secondary small mb-0">Master ukuran berat bersih (200 g, 500 g, 1000 g, dll.).</p>
      </div>
      <a href="{{ route('admin.grammages.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Gramatur
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar satuan gramasi produk</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Label (ID / EN)</th>
                  <th scope="col">Berat (gram)</th>
                  <th scope="col">Dipakai Produk</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'grammages') }}" data-sort-draggable="1">
               @forelse ($grammages as $grammage)
                  <tr data-sort-id="{{ $grammage->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$grammage->id" :order="$grammage->sort_order"
                           :label="$grammage->label" :draggable="true" />
                     </td>
                     <td>
                        <div class="fw-medium">{{ $grammage->label }}</div>
                        @if ($grammage->label_en)
                           <div class="small text-body-secondary" lang="en">{{ $grammage->label_en }}</div>
                        @endif
                     </td>
                     <td>{{ $grammage->grams ?? '—' }}</td>
                     <td>{{ $grammage->products_count }}</td>
                     <td>
                        <x-admin.status-switch resource="grammages" :id="$grammage->id" :active="$grammage->is_active"
                           :label="$grammage->label" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.grammages.edit', $grammage) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.grammages.destroy', $grammage) }}" class="d-inline"
                           data-confirm="Hapus gramatur ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada data gramatur.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
