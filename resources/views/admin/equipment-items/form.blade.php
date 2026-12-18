@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $item->exists; @endphp

@section('title', $isEdit ? 'Ubah Item Peralatan' : 'Tambah Item Peralatan')
@section('page-title', $isEdit ? 'Ubah Item Peralatan' : 'Tambah Item Peralatan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Item Peralatan' : 'Tambah Item Peralatan' }}</h1>
      <a href="{{ route('admin.equipment-items.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   @include('admin.partials.duplicate-banner')

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.equipment-items.update', $item) : route('admin.equipment-items.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="equipment_category_id" class="form-label">Kategori Peralatan*</label>
                  <select id="equipment_category_id" name="equipment_category_id" class="form-select" required>
                     <option value="">— Pilih Kategori —</option>
                     @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('equipment_category_id', $item->equipment_category_id) === (string) $category->id)>
                           {{ $category->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug Anchor (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $item->slug) }}" placeholder="Otomatis dari nama ID">
               </div>
               <div class="col-md-3">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $item->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="name_id" class="form-label">Nama Item (ID)*</label>
                  <input type="text" id="name_id" name="name_id" class="form-control"
                     value="{{ old('name_id', $item->rawTranslation('name', 'id')) }}" required>
               </div>
               <div class="col-md-6">
                  <label for="name_en" class="form-label">Nama Item (EN)</label>
                  <input type="text" id="name_en" name="name_en" class="form-control"
                     value="{{ old('name_en', $item->rawTranslation('name', 'en')) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="description_id" class="form-label">Deskripsi (ID)</label>
                  <textarea id="description_id" name="description_id" rows="4" class="form-control">{{ old('description_id', $item->rawTranslation('description', 'id')) }}</textarea>
               </div>
               <div class="col-md-6">
                  <label for="description_en" class="form-label">Deskripsi (EN)</label>
                  <textarea id="description_en" name="description_en" rows="4" class="form-control">{{ old('description_en', $item->rawTranslation('description', 'en')) }}</textarea>
               </div>
            </div>

            <div class="mb-4">
               <label for="image" class="form-label">Gambar Item (opsional, maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP)</label>
               <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
               @if ($item->image)
                  <div class="mt-2">
                     <img src="{{ SiteData::mediaUrl($item->image) }}" alt="{{ $item->translated('name', 'id') }}"
                        class="rounded border" style="max-height: 72px;">
                  </div>
               @endif
            </div>

            <div class="form-check mb-2">
               <input type="hidden" name="is_foreign_term" value="0">
               <input type="checkbox" class="form-check-input" id="is_foreign_term" name="is_foreign_term" value="1"
                  @checked(old('is_foreign_term', $item->is_foreign_term))>
               <label for="is_foreign_term" class="form-check-label">Istilah bahasa Inggris (tambahkan atribut <code>lang="en"</code> saat tampil di mode Bahasa Indonesia, mis. <span lang="en">French Press</span>)</label>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $item->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
