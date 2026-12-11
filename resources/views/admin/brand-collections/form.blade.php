@extends('layouts.admin')

@php $isEdit = $collection->exists; @endphp

@section('title', $isEdit ? 'Ubah Koleksi Merek' : 'Tambah Koleksi Merek')
@section('page-title', $isEdit ? 'Ubah Koleksi Merek' : 'Tambah Koleksi Merek')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Koleksi Merek' : 'Tambah Koleksi Merek' }}</h1>
      <a href="{{ route('admin.brand-collections.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.brand-collections.update', $collection) : route('admin.brand-collections.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="brand_id" class="form-label">Merek*</label>
                  <select id="brand_id" name="brand_id" class="form-select" required>
                     <option value="">— Pilih Merek —</option>
                     @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) old('brand_id', $collection->brand_id) === (string) $brand->id)>
                           {{ $brand->name }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $collection->slug) }}" placeholder="Otomatis dari nama ID">
               </div>
               <div class="col-md-3">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $collection->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-6">
                  <label for="name_id" class="form-label">Nama Koleksi (ID)*</label>
                  <input type="text" id="name_id" name="name_id" class="form-control"
                     value="{{ old('name_id', $collection->rawTranslation('name', 'id')) }}" required>
               </div>
               <div class="col-md-6">
                  <label for="name_en" class="form-label">Nama Koleksi (EN)</label>
                  <input type="text" id="name_en" name="name_en" class="form-control"
                     value="{{ old('name_en', $collection->rawTranslation('name', 'en')) }}">
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $collection->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
