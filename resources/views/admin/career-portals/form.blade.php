@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $portal->exists; @endphp

@section('title', $isEdit ? 'Ubah Portal Karir' : 'Tambah Portal Karir')
@section('page-title', $isEdit ? 'Ubah Portal Karir' : 'Tambah Portal Karir')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Portal Karir' : 'Tambah Portal Karir' }}</h1>
      <a href="{{ route('admin.career-portals.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.career-portals.update', $portal) : route('admin.career-portals.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="name" class="form-label">Nama Portal*</label>
                  <input type="text" id="name" name="name" class="form-control"
                     value="{{ old('name', $portal->name) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $portal->slug) }}">
               </div>
               <div class="col-md-3">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $portal->sort_order) }}">
               </div>
            </div>

            <div class="mb-3">
               <label for="url" class="form-label">URL Portal Lowongan</label>
               <input type="url" id="url" name="url" class="form-control"
                  value="{{ old('url', $portal->url) }}" placeholder="https://...">
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <x-admin.image-picker name="logo_light" label="Logo Tema Terang"
                     :current-path="$portal->logo_light" alt="Logo terang {{ $portal->name }}" directory="career-portals"
                     :remove-name="$isEdit ? 'remove_logo_light' : null" remove-label="Hapus logo terang"
                     preview-class="bg-light rounded p-1" preview-style="max-height: 48px; object-fit: contain;" />
               </div>
               <div class="col-md-6">
                  <x-admin.image-picker name="logo_dark" label="Logo Tema Gelap / Invert"
                     :current-path="$portal->logo_dark" alt="Logo gelap {{ $portal->name }}" directory="career-portals"
                     :remove-name="$isEdit ? 'remove_logo_dark' : null" remove-label="Hapus logo gelap"
                     preview-class="bg-dark rounded p-1" preview-style="max-height: 48px; object-fit: contain;" />
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $portal->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
