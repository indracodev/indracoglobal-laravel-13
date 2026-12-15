@extends('layouts.admin')

@php $isEdit = $productType->exists; @endphp

@section('title', $isEdit ? 'Ubah Jenis Produk' : 'Tambah Jenis Produk')
@section('page-title', $isEdit ? 'Ubah Jenis Produk' : 'Tambah Jenis Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Jenis Produk' : 'Tambah Jenis Produk' }}</h1>
      <a href="{{ route('admin.product-types.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.product-types.update', $productType) : route('admin.product-types.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="name_id" class="form-label">Nama Jenis Produk (ID)*</label>
                  <input type="text" id="name_id" name="name_id" class="form-control"
                     value="{{ old('name_id', $productType->rawTranslation('name', 'id')) }}"
                     placeholder="Contoh: Biji Kopi, Kopi Bubuk, Kapsul Kopi" required>
               </div>
               <div class="col-md-6">
                  <label for="name_en" class="form-label">Nama Jenis Produk (EN)</label>
                  <input type="text" id="name_en" name="name_en" class="form-control"
                     value="{{ old('name_en', $productType->rawTranslation('name', 'en')) }}"
                     placeholder="Contoh: Coffee Beans, Ground Coffee, Coffee Capsules">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="product_category_id" class="form-label">Kategori Produk (opsional)</label>
                  <select id="product_category_id" name="product_category_id" class="form-select">
                     <option value="">— Semua Kategori —</option>
                     @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('product_category_id', $productType->product_category_id) === (string) $category->id)>
                           {{ $category->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $productType->slug) }}" placeholder="Otomatis dari nama ID">
               </div>
               <div class="col-md-4">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $productType->sort_order) }}">
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $productType->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
