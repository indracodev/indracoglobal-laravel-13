@extends('layouts.admin')

@section('title', 'Portal Karir')
@section('page-title', 'Portal Karir')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-briefcase text-primary" aria-hidden="true"></i><span>Portal Karir</span></h1>
         <p class="text-body-secondary small mb-0">Kelola tautan portal lowongan pekerjaan (JobStreet, LinkedIn, dll.).</p>
      </div>
      <a href="{{ route('admin.career-portals.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Portal
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar portal karir</caption>
                        <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Nama</th>
                  <th scope="col">URL</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($portals as $portal)
                  <tr>
                     <td>{{ $portal->sort_order }}</td>
                     <td class="fw-medium">{{ $portal->name }}</td>
                     <td class="small">
                        @if ($portal->url)
                           <a href="{{ $portal->url }}" target="_blank" rel="noopener noreferrer">{{ $portal->url }}</a>
                        @else
                           <span class="text-body-secondary">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.badge :tone="$portal->is_active ? 'success' : 'secondary'">
                           {{ $portal->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.career-portals.edit', $portal) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.career-portals.destroy', $portal) }}" class="d-inline"
                           onsubmit="return confirm('Hapus portal karir ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada data portal karir.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
