@extends('layouts.admin')

@use('App\Models\SalesContact')

@section('title', 'Kontak Penjualan')
@section('page-title', 'Kontak Penjualan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-headset text-primary" aria-hidden="true"></i><span>Kontak Penjualan</span></h1>
         <p class="text-body-secondary small mb-0">Kelola daftar divisi dan surel kontak penjualan domestik maupun internasional di halaman Kontak.</p>
      </div>
      <a href="{{ route('admin.sales-contacts.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Kontak Penjualan
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header :draggable="false" />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar kontak penjualan domestik dan internasional</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Kelompok</th>
                  <th scope="col">Nama Divisi</th>
                  <th scope="col">Surel</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'sales-contacts') }}" data-sort-draggable="0">
               @forelse ($contacts as $contact)
                  <tr data-sort-id="{{ $contact->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$contact->id" :order="$contact->sort_order"
                           :label="$contact->label" :draggable="false" />
                     </td>
                     <td>
                        <x-admin.badge :tone="$contact->group === SalesContact::GROUP_DOMESTIC ? 'primary' : 'info'">
                           {{ SalesContact::GROUP_LABELS[$contact->group] ?? $contact->group }}
                        </x-admin.badge>
                     </td>
                     <td class="fw-medium">{{ $contact->label }}</td>
                     <td class="small">
                        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                     </td>
                     <td>
                        <x-admin.status-switch resource="sales-contacts" :id="$contact->id" :active="$contact->is_active"
                           :label="$contact->label" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.sales-contacts.edit', $contact) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.sales-contacts.destroy', $contact) }}" class="d-inline"
                           data-confirm="Hapus kontak penjualan ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada data kontak penjualan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
