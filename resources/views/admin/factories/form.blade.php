@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $factory->exists; @endphp

@section('title', $isEdit ? 'Ubah Lokasi Pabrik' : 'Tambah Lokasi Pabrik')
@section('page-title', $isEdit ? 'Ubah Lokasi Pabrik' : 'Tambah Lokasi Pabrik')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Lokasi Pabrik' : 'Tambah Lokasi Pabrik' }}</h1>
      <a href="{{ route('admin.factories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.factories.update', $factory) : route('admin.factories.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="company_name" class="form-label">Nama Perusahaan*</label>
                  <input type="text" id="company_name" name="company_name" class="form-control"
                     value="{{ old('company_name', $factory->company_name) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $factory->slug) }}">
               </div>
               <div class="col-md-3">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $factory->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="subtitle_id" class="form-label">Nama Fasilitas (ID)*</label>
                  <input type="text" id="subtitle_id" name="subtitle_id" class="form-control"
                     value="{{ old('subtitle_id', $factory->rawTranslation('subtitle', 'id')) }}" required>
               </div>
               <div class="col-md-6">
                  <label for="subtitle_en" class="form-label">Nama Fasilitas (EN)</label>
                  <input type="text" id="subtitle_en" name="subtitle_en" class="form-control"
                     value="{{ old('subtitle_en', $factory->rawTranslation('subtitle', 'en')) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="address_id" class="form-label">Alamat (ID)*</label>
                  <textarea id="address_id" name="address_id" rows="3" class="form-control" required>{{ old('address_id', $factory->rawTranslation('address', 'id')) }}</textarea>
               </div>
               <div class="col-md-6">
                  <label for="address_en" class="form-label">Alamat (EN)</label>
                  <textarea id="address_en" name="address_en" rows="3" class="form-control">{{ old('address_en', $factory->rawTranslation('address', 'en')) }}</textarea>
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="maps_url" class="form-label">Tautan Google Maps</label>
                  <input type="url" id="maps_url" name="maps_url" class="form-control"
                     value="{{ old('maps_url', $factory->maps_url) }}" placeholder="https://maps.app.goo.gl/...">
               </div>
               <div class="col-md-6">
                  <label for="image" class="form-label">Foto Pabrik (JPG/PNG/WebP, maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP)</label>
                  <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  @if ($factory->image)
                     <div class="mt-2">
                        <img src="{{ SiteData::mediaUrl($factory->image) }}" alt="{{ $factory->translated('subtitle', 'id') }}"
                           class="rounded border" style="max-height: 90px;">
                     </div>
                  @endif
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $factory->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
