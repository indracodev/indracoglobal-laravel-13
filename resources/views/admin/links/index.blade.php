@extends('layouts.admin')

@section('title', 'Daftar Tautan')
@section('page-title', 'Daftar Tautan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-link-45deg text-primary" aria-hidden="true"></i><span>Daftar Tautan</span></h1>
         <p class="text-body-secondary small mb-0">Kelola daftar tautan resmi yang tampil di halaman Tautan (<span lang="en">Linktree</span>) INDRACO.</p>
      </div>
      <div class="d-flex gap-2">
         <a href="{{ route('links') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Lihat Halaman
         </a>
         <a href="{{ route('admin.links.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Tautan
         </a>
      </div>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar tautan resmi halaman Tautan INDRACO</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Ikon</th>
                  <th scope="col">Judul</th>
                  <th scope="col">URL</th>
                  <th scope="col" class="text-end">Klik</th>
                  <th scope="col">Target</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'links') }}" data-sort-draggable="1">
               @forelse ($links as $link)
                  <tr data-sort-id="{{ $link->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$link->id" :order="$link->sort_order"
                           :label="$link->title" :draggable="true" />
                     </td>
                     <td>
                        <span class="d-inline-flex align-items-center gap-2">
                           <x-link-icon :icon="$link->icon" size="1.25rem" />
                           @if ($link->icon)
                              <code class="small">{{ $link->icon }}</code>
                           @endif
                        </span>
                     </td>
                     <td class="fw-medium">{{ $link->title }}</td>
                     <td class="small">
                        <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer">{{ $link->url }}</a>
                     </td>
                     <td class="text-end text-nowrap small text-body-secondary">
                        {{ number_format((int) $link->clicks_count) }}
                     </td>
                     <td class="small text-body-secondary">
                        {{ $link->open_in_new_tab ? 'Tab baru' : 'Tab sama' }}
                     </td>
                     <td>
                        <x-admin.status-switch resource="links" :id="$link->id" :active="$link->is_active"
                           :label="$link->title" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.links.edit', $link) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.links.destroy', $link) }}" class="d-inline"
                           data-confirm="Hapus tautan ini?">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="8" class="text-center text-body-secondary py-4">Belum ada data tautan.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
