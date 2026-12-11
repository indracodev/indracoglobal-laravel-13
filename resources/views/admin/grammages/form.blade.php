@extends('layouts.admin')

@php $isEdit = $grammage->exists; @endphp

@section('title', $isEdit ? 'Ubah Gramatur' : 'Tambah Gramatur')
@section('page-title', $isEdit ? 'Ubah Gramatur' : 'Tambah Gramatur')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Gramatur' : 'Tambah Gramatur' }}</h1>
      <a href="{{ route('admin.grammages.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.grammages.update', $grammage) : route('admin.grammages.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="label" class="form-label">Label*</label>
                  <input type="text" id="label" name="label" class="form-control"
                     value="{{ old('label', $grammage->label) }}" placeholder="200 g" required>
               </div>
               <div class="col-md-4">
                  <label for="grams" class="form-label">Nilai Gram (opsional)</label>
                  <input type="number" id="grams" name="grams" class="form-control" min="0"
                     value="{{ old('grams', $grammage->grams) }}" placeholder="200">
               </div>
               <div class="col-md-4">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $grammage->sort_order) }}">
               </div>
            </div>

            <div class="mb-3">
               <label for="slug" class="form-label">Slug (opsional)</label>
               <input type="text" id="slug" name="slug" class="form-control"
                  value="{{ old('slug', $grammage->slug) }}">
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $grammage->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
