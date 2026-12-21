@extends('layouts.admin')

@section('title', 'Kategori Produk Konsumen')
@section('page-title', 'Kategori Produk Konsumen')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-tags text-primary" aria-hidden="true"></i><span>Kategori Produk Konsumen</span></h1>
         <p class="text-body-secondary small mb-0">Master kategori seperti Kopi, Jahe, Santan, Cokelat, dan Krimer &amp; Gula.</p>
      </div>
      <a href="{{ route('admin.product-categories.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Kategori
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar kategori produk</caption>
                        <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Nama (ID / EN)</th>
                  <th scope="col">Grup Tampilan</th>
                  <th scope="col">Merek</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($categories as $category)
                  <tr>
                     <td>{{ $category->sort_order }}</td>
                     <td>
                        <div class="fw-medium">{{ $category->translated('name', 'id') }}</div>
                        <div class="small text-body-secondary">{{ $category->rawTranslation('name', 'en') ?: '—' }} &middot; <code>{{ $category->slug }}</code></div>
                     </td>
                     <td>
                        <x-admin.badge :tone="$category->display_group === 'coffee' ? 'primary' : 'info'">
                           {{ $category->display_group === 'coffee' ? 'Grup Kopi' : 'Grup Lainnya' }}
                        </x-admin.badge>
                     </td>
                     <td>{{ $category->brands_count }}</td>
                     <td>
                        <x-admin.badge :tone="$category->is_active ? 'success' : 'secondary'">
                           {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.product-categories.edit', $category) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.product-categories.destroy', $category) }}" class="d-inline"
                           onsubmit="return confirm('Hapus kategori ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada kategori.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
