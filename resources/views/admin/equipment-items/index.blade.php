@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Item Peralatan')
@section('page-title', 'Item Peralatan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-tools text-primary" aria-hidden="true"></i><span>Item Mesin &amp; Peralatan Khusus</span></h1>
         <p class="text-body-secondary small mb-0">Kelola daftar mesin kopi, dispenser minuman, serta aksesoris penyeduhan.</p>
      </div>
      <a href="{{ route('admin.equipment-items.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Item</a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header :draggable="false" />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar mesin dan peralatan khusus</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Kategori</th>
                  <th scope="col">Item (ID / EN)</th>
                  <th scope="col">Slug</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'equipment-items') }}" data-sort-draggable="0">
               @forelse ($items as $item)
                  <tr data-sort-id="{{ $item->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$item->id" :order="$item->sort_order"
                           :label="$item->rawTranslation('name', 'id')" :draggable="false" />
                     </td>
                     <td class="fw-medium">{{ $item->category?->translated('name', 'id') ?? '—' }}</td>
                     <td>
                        <div class="d-flex align-items-center gap-2">
                           @if ($item->image)
                              <img src="{{ SiteData::mediaUrl($item->image) }}"
                                 alt="{{ $item->translated('name', 'id') }}"
                                 class="rounded border" style="width: 40px; height: 40px; object-fit: cover;">
                           @endif
                           <div>
                              <div class="fw-medium">
                                 {{ $item->rawTranslation('name', 'id') }}
                                 @if ($item->is_foreign_term)
                                    <x-admin.badge tone="neutral" class="ms-1">EN</x-admin.badge>
                                 @endif
                              </div>
                              @if ($item->rawTranslation('name', 'en') !== '')
                                 <div class="small text-body-secondary">{{ $item->rawTranslation('name', 'en') }}</div>
                              @endif
                           </div>
                        </div>
                     </td>
                     <td><code>{{ $item->slug }}</code></td>
                     <td>
                        <x-admin.status-switch resource="equipment-items" :id="$item->id" :active="$item->is_active"
                           :label="$item->rawTranslation('name', 'id')" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.equipment-items.create', ['duplicate' => $item->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.equipment-items.edit', $item) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.equipment-items.destroy', $item) }}"
                           class="d-inline" data-confirm="Hapus item peralatan ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada item peralatan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
