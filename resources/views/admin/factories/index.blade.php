@extends('layouts.admin')

@section('title', 'Lokasi Pabrik')
@section('page-title', 'Lokasi Pabrik')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-building text-primary" aria-hidden="true"></i><span>Lokasi Pabrik</span></h1>
         <p class="text-body-secondary small mb-0">Kelola fasilitas produksi yang ditampilkan di halaman Tentang Kami.</p>
      </div>
      <a href="{{ route('admin.factories.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Pabrik
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar lokasi pabrik</caption>
                        <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Fasilitas (ID)</th>
                  <th scope="col">Alamat</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($factories as $factory)
                  <tr>
                     <td>{{ $factory->sort_order }}</td>
                     <td>
                        <div class="fw-medium">{{ $factory->translated('subtitle', 'id') }}</div>
                        <div class="small text-body-secondary">{{ $factory->company_name }}</div>
                     </td>
                     <td class="small">{{ $factory->translated('address', 'id') }}</td>
                     <td>
                        <x-admin.badge :tone="$factory->is_active ? 'success' : 'secondary'">
                           {{ $factory->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.factories.edit', $factory) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.factories.destroy', $factory) }}" class="d-inline"
                           onsubmit="return confirm('Hapus lokasi pabrik ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada data lokasi pabrik.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
