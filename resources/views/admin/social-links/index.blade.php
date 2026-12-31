@extends('layouts.admin')

@section('title', 'Media Sosial')
@section('page-title', 'Media Sosial')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-share text-primary" aria-hidden="true"></i><span>Media Sosial</span></h1>
         <p class="text-body-secondary small mb-0">Kelola tautan media sosial yang tampil di footer situs.</p>
      </div>
      <a href="{{ route('admin.social-links.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Media Sosial
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar tautan media sosial</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Platform</th>
                  <th scope="col">Nama</th>
                  <th scope="col">URL</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'social-links') }}" data-sort-draggable="1">
               @forelse ($socialLinks as $social)
                  <tr data-sort-id="{{ $social->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$social->id" :order="$social->sort_order"
                           :label="$social->name" :draggable="true" />
                     </td>
                     <td><code>{{ $social->platform }}</code></td>
                     <td class="fw-medium">{{ $social->name }}</td>
                     <td class="small">
                        @if ($social->url)
                           <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer">{{ $social->url }}</a>
                        @else
                           <span class="text-body-secondary">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.status-switch resource="social-links" :id="$social->id" :active="$social->is_active"
                           :label="$social->name" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.social-links.edit', $social) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.social-links.destroy', $social) }}" class="d-inline"
                           data-confirm="Hapus media sosial ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada data media sosial.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
