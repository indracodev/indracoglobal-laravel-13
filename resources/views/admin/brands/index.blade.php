@extends('layouts.admin')

@section('title', 'Merek Konsumen')
@section('page-title', 'Merek Konsumen')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Merek Konsumen</h1>
         <p class="text-body-secondary small mb-0">Kelola merek, deskripsi bilingual, logo terang/gelap, dan 3 thumbnail mega-menu terpisah.</p>
      </div>
      <a href="{{ route('admin.brands.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Merek
      </a>
   </div>

   <div class="card shadow-sm">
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
            <tbody>
               @forelse ($brands as $brand)
                  <tr>
                     <td>{{ $brand->sort_order }}</td>
                     <td>
                        <div class="fw-medium">{{ $brand->name }}</div>
                        <div class="small text-body-secondary"><code>{{ $brand->slug }}</code></div>
                     </td>
                     <td class="small">{{ $brand->category?->translated('name', 'id') ?? '—' }}</td>
                     <td>
                        <span class="badge {{ $brand->layout_type === 'supresso' ? 'text-bg-primary' : 'text-bg-secondary' }}">
                           {{ $brand->layout_type === 'supresso' ? 'Supresso (Koleksi)' : 'Standar' }}
                        </span>
                     </td>
                     <td class="small">{{ $brand->variants_count }} varian &middot; {{ $brand->products_count }} SKU</td>
                     <td>
                        <span class="badge {{ $brand->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                           {{ $brand->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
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
