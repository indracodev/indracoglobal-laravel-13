@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
@endphp

@section('title', 'Toko Daring')
@section('page-title', 'Toko Daring')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-shop text-primary" aria-hidden="true"></i><span>Toko Daring</span></h1>
         <p class="text-body-secondary small mb-0">Kelola Gerai Resmi dan Lokapasar untuk navbar, halaman Toko Daring, Produk, dan Bisnis.</p>
      </div>
      <a href="{{ route('admin.online-stores.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Toko Daring
      </a>
   </div>

   <div class="card shadow-sm">
      <x-admin.sortable-header :draggable="false" />
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar toko daring dan lokapasar</caption>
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
            <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'online-stores') }}" data-sort-draggable="0">
               @forelse ($stores as $store)
                  @php
                     $logoLight = SiteData::mediaUrl($store->logo_light);
                     $logoDark = SiteData::mediaUrl($store->logo_dark) ?? $logoLight;
                     $logoInitial = $logoLight ?? $logoDark;
                  @endphp
                  <tr data-sort-id="{{ $store->id }}">
                     <td class="text-nowrap">
                        <x-admin.sort-cell :id="$store->id" :order="$store->sort_order"
                           :label="$store->name" :draggable="false" />
                     </td>
                     <td>
                        <x-admin.badge :tone="$store->type === 'official' ? 'primary' : 'info'">
                           {{ $store->type === 'official' ? 'Gerai Resmi' : 'Lokapasar' }}
                        </x-admin.badge>
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-3 min-w-0">
                           <div class="admin-brand-thumb">
                              @if ($logoInitial)
                                 <img src="{{ $logoInitial }}"
                                    data-img-theme-light="{{ $logoLight ?? $logoDark }}"
                                    data-img-theme-dark="{{ $logoDark ?? $logoLight }}"
                                    alt="Logo {{ $store->name }}" loading="lazy" decoding="async">
                              @else
                                 <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                                    data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                                    loading="lazy" decoding="async" class="is-fallback">
                              @endif
                           </div>
                           <div class="fw-medium min-w-0">{{ $store->name }}</div>
                        </div>
                     </td>
                     <td class="small">
                        @if ($store->url)
                           <a href="{{ $store->url }}" target="_blank" rel="noopener noreferrer">{{ $store->url }}</a>
                        @else
                           <span class="text-body-secondary">Belum diisi</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.status-switch resource="online-stores" :id="$store->id" :active="$store->is_active"
                           :label="$store->name" />
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.online-stores.edit', $store) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.online-stores.destroy', $store) }}" class="d-inline"
                           data-confirm="Hapus toko daring ini?">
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
