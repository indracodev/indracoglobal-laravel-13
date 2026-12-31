@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Jasa Boga')
@section('page-title', 'Jasa Boga')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-cup-hot text-primary" aria-hidden="true"></i><span>Produk Jasa Boga (<span lang="en">Foodservice</span>)</span></h1>
         <p class="text-body-secondary small mb-0">Kelola kategori dan deskripsi produk untuk halaman Jasa Boga serta mega-menu.</p>
      </div>
      <a href="{{ route('admin.foodservices.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Item</a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar produk jasa boga</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Item</th>
                  <th scope="col">Slug</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'foodservices') }}" data-sort-draggable="1">
               @forelse ($items as $item)
                  <tr data-sort-id="{{ $item->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$item->id" :order="$item->sort_order"
                           :label="$item->rawTranslation('name', 'id')" :draggable="true" />
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-2">
                           @if ($item->image)
                              <img src="{{ SiteData::mediaUrl($item->image) }}"
                                 alt="{{ $item->translated('name', 'id') }}"
                                 class="rounded border" style="width: 44px; height: 44px; object-fit: cover;">
                           @endif
                           <div>
                              <div class="fw-medium">{{ $item->rawTranslation('name', 'id') }}</div>
                              @if ($item->rawTranslation('name', 'en') !== '')
                                 <div class="small text-body-secondary">{{ $item->rawTranslation('name', 'en') }}</div>
                              @endif
                           </div>
                        </div>
                     </td>
                     <td><code>{{ $item->slug }}</code></td>
                     <td>
                        <x-admin.status-switch resource="foodservices" :id="$item->id" :active="$item->is_active"
                           :label="$item->rawTranslation('name', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.foodservices.edit', $item) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.foodservices.destroy', $item) }}"
                           class="d-inline" data-confirm="Hapus item jasa boga ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada item jasa boga.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
