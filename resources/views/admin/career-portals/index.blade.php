@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
@endphp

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
      <x-admin.sortable-header />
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
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'career-portals') }}" data-sort-draggable="1">
               @forelse ($portals as $portal)
                  @php
                     $logoLight = SiteData::mediaUrl($portal->logo_light);
                     $logoDark = SiteData::mediaUrl($portal->logo_dark) ?? $logoLight;
                     $logoInitial = $logoLight ?? $logoDark;
                  @endphp
                  <tr data-sort-id="{{ $portal->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$portal->id" :order="$portal->sort_order"
                           :label="$portal->name" :draggable="true" />
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-3 min-w-0">
                           <div class="admin-brand-thumb">
                              @if ($logoInitial)
                                 <img src="{{ $logoInitial }}"
                                    data-img-theme-light="{{ $logoLight ?? $logoDark }}"
                                    data-img-theme-dark="{{ $logoDark ?? $logoLight }}"
                                    alt="Logo {{ $portal->name }}" loading="lazy" decoding="async">
                              @else
                                 <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                                    data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                                    loading="lazy" decoding="async" class="is-fallback">
                              @endif
                           </div>
                           <div class="fw-medium min-w-0">{{ $portal->name }}</div>
                        </div>
                     </td>
                     <td class="small">
                        @if ($portal->url)
                           <a href="{{ $portal->url }}" target="_blank" rel="noopener noreferrer">{{ $portal->url }}</a>
                        @else
                           <span class="text-body-secondary">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.status-switch resource="career-portals" :id="$portal->id" :active="$portal->is_active"
                           :label="$portal->name" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.career-portals.edit', $portal) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.career-portals.destroy', $portal) }}" class="d-inline"
                           data-confirm="Hapus portal karir ini?">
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
