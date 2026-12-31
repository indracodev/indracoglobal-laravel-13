@extends('layouts.admin')

@use('App\Models\Brand')
@use('App\Support\SiteData')

@php
   $isEdit = $brand->exists;
   $megaThumbs = is_array($brand->mega_menu_thumbnails) ? $brand->mega_menu_thumbnails : [null, null, null];
@endphp

@section('title', $isEdit ? 'Ubah Merek: '.$brand->name : 'Tambah Merek')
@section('page-title', $isEdit ? 'Ubah Merek' : 'Tambah Merek')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Merek: '.$brand->name : 'Tambah Merek Konsumen' }}</h1>
      <div class="d-flex align-items-center gap-2">
         @if ($isEdit && $brand->is_active)
            @php
               $brandPublicUrl = $brand->layout_type === Brand::LAYOUT_SUPRESSO
                   ? route('products.supresso', ['locale' => 'id'])
                   : route('products.non-supresso', ['locale' => 'id', 'brand' => $brand->slug]);
            @endphp
            <a href="{{ $brandPublicUrl }}" target="_blank" rel="noopener noreferrer"
               class="btn btn-outline-primary btn-sm">
               <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Lihat di Situs
            </a>
         @endif
         <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
      </div>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data" novalidate
            action="{{ $isEdit ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="name" class="form-label">Nama Merek*</label>
                  <input type="text" id="name" name="name" class="form-control"
                     value="{{ old('name', $brand->name) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="product_category_id" class="form-label">Kategori Konsumen</label>
                  <select id="product_category_id" name="product_category_id" class="form-select">
                     <option value="">— Pilih Kategori —</option>
                     @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) old('product_category_id', $brand->product_category_id) === (string) $cat->id)>
                           {{ $cat->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="layout_type" class="form-label">Tata Letak Halaman*</label>
                  <select id="layout_type" name="layout_type" class="form-select" required>
                     <option value="{{ Brand::LAYOUT_STANDARD }}" @selected(old('layout_type', $brand->layout_type) === Brand::LAYOUT_STANDARD)>Standar (Non-Supresso)</option>
                     <option value="{{ Brand::LAYOUT_SUPRESSO }}" @selected(old('layout_type', $brand->layout_type) === Brand::LAYOUT_SUPRESSO)>Supresso (Tab Koleksi &amp; Varian)</option>
                  </select>
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $brand->slug) }}">
               </div>
               <div class="col-md-5">
                  <label for="store_url" class="form-label">URL Merek di INDRACO Store (opsional)</label>
                  <input type="url" id="store_url" name="store_url" class="form-control"
                     value="{{ old('store_url', $brand->store_url) }}" placeholder="https://www.indracostore.com/produk/...">
               </div>
               <div class="col-md-3">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $brand->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-6">
                  <label for="description_id" class="form-label">Deskripsi Merek (ID)</label>
                  <textarea id="description_id" name="description_id" rows="4" class="form-control">{{ old('description_id', $brand->rawTranslation('description', 'id')) }}</textarea>
               </div>
               <div class="col-md-6">
                  <label for="description_en" class="form-label">Deskripsi Merek (EN)</label>
                  <textarea id="description_en" name="description_en" rows="4" class="form-control">{{ old('description_en', $brand->rawTranslation('description', 'en')) }}</textarea>
               </div>
            </div>

            <hr class="my-4">
            <h2 class="h6 fw-semibold mb-3">Logo Merek</h2>
            <div class="row g-3 mb-4">
               <div class="col-md-6">
                  <x-admin.image-picker name="logo_light" label="Logo Tema Terang"
                     :current-path="$brand->logo_light" alt="Logo terang {{ $brand->name }}" directory="brands/logos"
                     :remove-name="$isEdit ? 'remove_logo_light' : null" remove-label="Hapus logo terang"
                     preview-class="bg-light rounded p-1" preview-style="max-height: 56px; object-fit: contain;"
                     help="JPG/PNG/WebP, maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP — atau pilih dari Galeri." />
               </div>
               <div class="col-md-6">
                  <x-admin.image-picker name="logo_dark" label="Logo Tema Gelap / Invert (opsional)"
                     :current-path="$brand->logo_dark" alt="Logo gelap {{ $brand->name }}" directory="brands/logos"
                     :remove-name="$isEdit ? 'remove_logo_dark' : null" remove-label="Hapus logo gelap"
                     preview-class="bg-dark rounded p-1" preview-style="max-height: 56px; object-fit: contain;" />
               </div>
            </div>

            <hr class="my-4">
            <h2 class="h6 fw-semibold mb-1">Thumbnail Mega-Menu (Terpisah dari Foto Produk)</h2>
            <p class="text-body-secondary small mb-3">3 slot gambar visual khusus untuk pratinjau merek di mega-menu desktop.</p>
            <div class="row g-3 mb-4">
               @for ($slot = 0; $slot < 3; $slot++)
                  @php $thumbPath = $megaThumbs[$slot] ?? null; @endphp
                  <div class="col-md-4">
                     <x-admin.image-picker name="mega_thumb_{{ $slot }}" label="Thumbnail Mega-Menu #{{ $slot + 1 }}"
                        :current-path="$thumbPath" alt="Thumbnail #{{ $slot + 1 }}" directory="brands/mega-menu"
                        :remove-name="$thumbPath ? 'remove_mega_thumb_' . $slot : null" remove-label="Hapus"
                        preview-style="width: 64px; height: 64px; object-fit: cover;" />
                  </div>
               @endfor
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $brand->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
