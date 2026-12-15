@extends('layouts.admin')

@php $isEdit = $socialLink->exists; @endphp

@section('title', $isEdit ? 'Ubah Media Sosial' : 'Tambah Media Sosial')
@section('page-title', $isEdit ? 'Ubah Media Sosial' : 'Tambah Media Sosial')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Media Sosial' : 'Tambah Media Sosial' }}</h1>
      <a href="{{ route('admin.social-links.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.social-links.update', $socialLink) : route('admin.social-links.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="platform" class="form-label">Kode Platform*</label>
                  <input type="text" id="platform" name="platform" class="form-control"
                     value="{{ old('platform', $socialLink->platform) }}" placeholder="facebook, instagram, youtube..."
                     required>
               </div>
               <div class="col-md-4">
                  <label for="name" class="form-label">Nama Tampilan*</label>
                  <input type="text" id="name" name="name" class="form-control"
                     value="{{ old('name', $socialLink->name) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $socialLink->sort_order) }}">
               </div>
            </div>

            <div class="mb-3">
               <label for="url" class="form-label">URL Profil</label>
               <input type="url" id="url" name="url" class="form-control"
                  value="{{ old('url', $socialLink->url) }}" placeholder="https://...">
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $socialLink->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
