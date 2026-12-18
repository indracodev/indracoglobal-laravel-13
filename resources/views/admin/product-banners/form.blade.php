@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $banner->exists; @endphp

@section('title', $isEdit ? 'Ubah Spanduk Produk' : 'Tambah Spanduk Produk')
@section('page-title', $isEdit ? 'Ubah Spanduk Produk' : 'Tambah Spanduk Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Spanduk Produk' : 'Tambah Spanduk Produk' }}</h1>
      <a href="{{ route('admin.product-banners.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.product-banners.update', $banner) : route('admin.product-banners.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="title_id" class="form-label">Judul Spanduk (ID)*</label>
                  <input type="text" id="title_id" name="title_id" class="form-control"
                     value="{{ old('title_id', $banner->rawTranslation('title', 'id')) }}" required>
               </div>
               <div class="col-md-6">
                  <label for="title_en" class="form-label">Judul Spanduk (EN)</label>
                  <input type="text" id="title_en" name="title_en" class="form-control"
                     value="{{ old('title_en', $banner->rawTranslation('title', 'en')) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="description_id" class="form-label">Deskripsi (ID)</label>
                  <textarea id="description_id" name="description_id" rows="3" class="form-control">{{ old('description_id', $banner->rawTranslation('description', 'id')) }}</textarea>
               </div>
               <div class="col-md-6">
                  <label for="description_en" class="form-label">Deskripsi (EN)</label>
                  <textarea id="description_en" name="description_en" rows="3" class="form-control">{{ old('description_en', $banner->rawTranslation('description', 'en')) }}</textarea>
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-5">
                  <label for="image" class="form-label">Gambar Spanduk (JPG/PNG/WebP, maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP)</label>
                  <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  @if ($banner->image)
                     <div class="mt-2">
                        <img src="{{ SiteData::mediaUrl($banner->image) }}" alt="{{ $banner->translated('title', 'id') }}"
                           class="rounded border" style="max-height: 96px;">
                     </div>
                  @endif
               </div>
               <div class="col-md-5">
                  <label for="buy_url" class="form-label">URL Tautan Beli / Tujuan (opsional)</label>
                  <input type="url" id="buy_url" name="buy_url" class="form-control"
                     value="{{ old('buy_url', $banner->buy_url) }}" placeholder="https://www.indracostore.com/...">
               </div>
               <div class="col-md-2">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $banner->sort_order) }}">
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $banner->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
