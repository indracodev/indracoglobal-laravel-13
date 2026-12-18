@extends('layouts.admin')

@use('App\Models\OnlineStore')
@use('App\Support\SiteData')

@php $isEdit = $store->exists; @endphp

@section('title', $isEdit ? 'Ubah Toko Daring' : 'Tambah Toko Daring')
@section('page-title', $isEdit ? 'Ubah Toko Daring' : 'Tambah Toko Daring')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Toko Daring' : 'Tambah Toko Daring' }}</h1>
      <a href="{{ route('admin.online-stores.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.online-stores.update', $store) : route('admin.online-stores.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="type" class="form-label">Tipe*</label>
                  <select id="type" name="type" class="form-select" required>
                     <option value="{{ OnlineStore::TYPE_OFFICIAL }}" @selected(old('type', $store->type) === OnlineStore::TYPE_OFFICIAL)>Gerai Resmi</option>
                     <option value="{{ OnlineStore::TYPE_MARKETPLACE }}" @selected(old('type', $store->type) === OnlineStore::TYPE_MARKETPLACE)>Lokapasar</option>
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="name" class="form-label">Nama*</label>
                  <input type="text" id="name" name="name" class="form-control"
                     value="{{ old('name', $store->name) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $store->slug) }}" placeholder="otomatis dari nama">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-8">
                  <label for="url" class="form-label">URL Toko</label>
                  <input type="url" id="url" name="url" class="form-control"
                     value="{{ old('url', $store->url) }}" placeholder="https://...">
               </div>
               <div class="col-md-4">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $store->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <x-admin.image-picker name="logo_light" label="Logo Tema Terang"
                     :current-path="$store->logo_light" alt="Logo terang {{ $store->name }}" directory="stores"
                     :remove-name="$isEdit ? 'remove_logo_light' : null" remove-label="Hapus logo terang"
                     preview-class="bg-light rounded p-1" preview-style="max-height: 48px; object-fit: contain;"
                     help="Maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP — atau pilih dari Galeri." />
               </div>
               <div class="col-md-6">
                  <x-admin.image-picker name="logo_dark" label="Logo Tema Gelap / Invert (opsional)"
                     :current-path="$store->logo_dark" alt="Logo gelap {{ $store->name }}" directory="stores"
                     :remove-name="$isEdit ? 'remove_logo_dark' : null" remove-label="Hapus logo gelap"
                     preview-class="bg-dark rounded p-1" preview-style="max-height: 48px; object-fit: contain;" />
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $store->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
