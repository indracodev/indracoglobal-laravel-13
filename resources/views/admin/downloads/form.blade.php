@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $download->exists; @endphp

@section('title', $isEdit ? 'Ubah Brosur' : 'Tambah Brosur')
@section('page-title', $isEdit ? 'Ubah Brosur' : 'Tambah Brosur')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Brosur Unduhan' : 'Tambah Brosur Unduhan' }}</h1>
      <a href="{{ route('admin.downloads.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.downloads.update', $download) : route('admin.downloads.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="title" class="form-label">Judul*</label>
                  <input type="text" id="title" name="title" class="form-control"
                     value="{{ old('title', $download->title) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $download->slug) }}">
               </div>
               <div class="col-md-3">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $download->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="subtitle_id" class="form-label">Subjudul (ID)</label>
                  <input type="text" id="subtitle_id" name="subtitle_id" class="form-control"
                     value="{{ old('subtitle_id', $download->rawTranslation('subtitle', 'id')) }}"
                     placeholder="Profil Perusahaan / Spesifikasi Produk">
               </div>
               <div class="col-md-6">
                  <label for="subtitle_en" class="form-label">Subjudul (EN)</label>
                  <input type="text" id="subtitle_en" name="subtitle_en" class="form-control"
                     value="{{ old('subtitle_en', $download->rawTranslation('subtitle', 'en')) }}"
                     placeholder="Company Profile / Product Specifications">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="cover_image" class="form-label">Gambar Sampul (JPG/PNG/WebP, maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP)</label>
                  <input type="file" id="cover_image" name="cover_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  @if ($download->cover_image)
                     <div class="mt-2">
                        <img src="{{ SiteData::mediaUrl($download->cover_image) }}" alt="{{ $download->title }}"
                           class="rounded border" style="max-height: 90px;">
                     </div>
                  @endif
               </div>
               <div class="col-md-6">
                  <label for="file" class="form-label">Berkas Unduhan (PDF, maks 20MB)</label>
                  <input type="file" id="file" name="file" class="form-control" accept=".pdf,application/pdf">
                  @if ($download->file_path)
                     <div class="small text-body-secondary mt-2">
                        Berkas saat ini: <code>{{ basename($download->file_path) }}</code>
                     </div>
                  @endif
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $download->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
