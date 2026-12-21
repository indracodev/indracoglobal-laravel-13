@extends('layouts.admin')

@section('title', 'Unduhan / Brosur')
@section('page-title', 'Unduhan / Brosur')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-file-earmark-arrow-down text-primary" aria-hidden="true"></i><span>Unduhan / Brosur</span></h1>
         <p class="text-body-secondary small mb-0">Kelola brosur profil perusahaan dan spesifikasi produk (PDF).</p>
      </div>
      <a href="{{ route('admin.downloads.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Brosur
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar brosur unduhan</caption>
                        <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Judul</th>
                  <th scope="col">Subjudul (ID)</th>
                  <th scope="col">Berkas PDF</th>
                  <th scope="col" class="text-end">Unduhan</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($downloads as $download)
                  <tr>
                     <td>{{ $download->sort_order }}</td>
                     <td class="fw-medium">{{ $download->title }}</td>
                     <td class="small">{{ $download->translated('subtitle', 'id') }}</td>
                     <td class="small">
                        @if ($download->file_path)
                           <x-admin.badge tone="info">PDF Tersedia</x-admin.badge>
                        @else
                           <span class="text-body-secondary">Belum diunggah</span>
                        @endif
                     </td>
                     <td class="text-end text-nowrap small text-body-secondary">
                        {{ number_format((int) $download->downloads_count) }}
                     </td>
                     <td>
                        <x-admin.badge :tone="$download->is_active ? 'success' : 'secondary'">
                           {{ $download->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.downloads.edit', $download) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.downloads.destroy', $download) }}" class="d-inline"
                           onsubmit="return confirm('Hapus brosur ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada brosur unduhan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
