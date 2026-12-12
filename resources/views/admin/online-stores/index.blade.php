@extends('layouts.admin')

@section('title', 'Toko Daring')
@section('page-title', 'Toko Daring')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Toko Daring</h1>
         <p class="text-body-secondary small mb-0">Kelola Gerai Resmi dan Lokapasar untuk navbar, halaman Toko Daring, Produk, dan Bisnis.</p>
      </div>
      <a href="{{ route('admin.online-stores.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Toko Daring
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar toko daring dan marketplace</caption>
                        <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Tipe</th>
                  <th scope="col">Nama</th>
                  <th scope="col">URL</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($stores as $store)
                  <tr>
                     <td>{{ $store->sort_order }}</td>
                     <td>
                        <span class="badge {{ $store->type === 'official' ? 'text-bg-primary' : 'text-bg-info' }}">
                           {{ $store->type === 'official' ? 'Gerai Resmi' : 'Lokapasar' }}
                        </span>
                     </td>
                     <td class="fw-medium">{{ $store->name }}</td>
                     <td class="small">
                        @if ($store->url)
                           <a href="{{ $store->url }}" target="_blank" rel="noopener noreferrer">{{ $store->url }}</a>
                        @else
                           <span class="text-body-secondary">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <span class="badge {{ $store->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                           {{ $store->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.online-stores.edit', $store) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.online-stores.destroy', $store) }}" class="d-inline"
                           onsubmit="return confirm('Hapus toko daring ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada data toko daring.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
