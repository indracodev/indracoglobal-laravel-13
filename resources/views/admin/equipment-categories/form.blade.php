@extends('layouts.admin')

@php $isEdit = $category->exists; @endphp

@section('title', $isEdit ? 'Ubah Kategori Peralatan' : 'Tambah Kategori Peralatan')
@section('page-title', $isEdit ? 'Ubah Kategori Peralatan' : 'Tambah Kategori Peralatan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Kategori Peralatan' : 'Tambah Kategori Peralatan' }}</h1>
      <a href="{{ route('admin.equipment-categories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.equipment-categories.update', $category) : route('admin.equipment-categories.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="name_id" class="form-label">Nama Kategori (ID)*</label>
                  <input type="text" id="name_id" name="name_id" class="form-control"
                     value="{{ old('name_id', $category->rawTranslation('name', 'id')) }}" required>
               </div>
               <div class="col-md-5">
                  <label for="name_en" class="form-label">Nama Kategori (EN)</label>
                  <input type="text" id="name_en" name="name_en" class="form-control"
                     value="{{ old('name_en', $category->rawTranslation('name', 'en')) }}">
               </div>
               <div class="col-md-2">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $category->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="description_id" class="form-label">Deskripsi (ID)</label>
                  <textarea id="description_id" name="description_id" rows="3" class="form-control">{{ old('description_id', $category->rawTranslation('description', 'id')) }}</textarea>
               </div>
               <div class="col-md-6">
                  <label for="description_en" class="form-label">Deskripsi (EN)</label>
                  <textarea id="description_en" name="description_en" rows="3" class="form-control">{{ old('description_en', $category->rawTranslation('description', 'en')) }}</textarea>
               </div>
            </div>

            <div class="mb-4">
               <label for="slug" class="form-label">Slug Anchor (opsional)</label>
               <input type="text" id="slug" name="slug" class="form-control"
                  value="{{ old('slug', $category->slug) }}" placeholder="Otomatis dari nama ID">
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $category->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
