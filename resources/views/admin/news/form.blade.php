@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $article->exists; @endphp

@section('title', $isEdit ? 'Ubah Berita' : 'Tambah Berita')
@section('page-title', $isEdit ? 'Ubah Berita' : 'Tambah Berita')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Berita & Acara' : 'Tambah Berita & Acara' }}</h1>
      <div class="d-flex align-items-center gap-2">
         @if ($isEdit && $article->is_published)
            <a href="{{ route('news', ['locale' => 'id', 'slug' => $article->slug]) }}"
               target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
               <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Lihat di Situs
            </a>
         @endif
         <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
      </div>
   </div>

   @include('admin.partials.duplicate-banner')

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data" novalidate
            action="{{ $isEdit ? route('admin.news.update', $article) : route('admin.news.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="published_at" class="form-label">Tanggal Acara / Terbit*</label>
                  <input type="date" id="published_at" name="published_at" class="form-control"
                     value="{{ old('published_at', $article->published_at?->format('Y-m-d')) }}" required>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $article->slug) }}" placeholder="otomatis dari judul ID">
               </div>
               <div class="col-md-4">
                  <x-admin.image-picker name="image" label="Gambar Utama"
                     :current-path="$article->image" :alt="$article->translated('title', 'id')" directory="news"
                     :remove-name="$isEdit ? 'remove_image' : null" remove-label="Hapus gambar utama"
                     preview-style="max-height: 80px; object-fit: contain;"
                     help="Maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP — atau pilih dari Galeri." />
               </div>
            </div>

            <ul class="nav nav-tabs mb-3" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="news-tab-id" data-bs-toggle="tab" data-bs-target="#news-pane-id"
                     type="button" role="tab" aria-controls="news-pane-id" aria-selected="true">Bahasa Indonesia (ID)</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="news-tab-en" data-bs-toggle="tab" data-bs-target="#news-pane-en"
                     type="button" role="tab" aria-controls="news-pane-en" aria-selected="false" lang="en">English (EN)</button>
               </li>
            </ul>

            <div class="tab-content mb-3">
               <div class="tab-pane fade show active" id="news-pane-id" role="tabpanel" aria-labelledby="news-tab-id">
                  <div class="mb-3">
                     <label for="title_id" class="form-label">Judul (ID)*</label>
                     <input type="text" id="title_id" name="title_id" class="form-control"
                        value="{{ old('title_id', $article->rawTranslation('title', 'id')) }}" required>
                  </div>
                  <div class="mb-3">
                     <label for="excerpt_id" class="form-label">Ringkasan (ID)</label>
                     <textarea id="excerpt_id" name="excerpt_id" rows="2" class="form-control">{{ old('excerpt_id', $article->rawTranslation('excerpt', 'id')) }}</textarea>
                  </div>
                  <div class="mb-3">
                     <label for="body_id" class="form-label">Isi Berita (ID)*</label>
                     <textarea id="body_id" name="body_id" rows="8" class="form-control" required>{{ old('body_id', $article->rawTranslation('body', 'id')) }}</textarea>
                  </div>
               </div>

               <div class="tab-pane fade" id="news-pane-en" role="tabpanel" aria-labelledby="news-tab-en">
                  <div class="mb-3">
                     <label for="title_en" class="form-label">Judul (EN)</label>
                     <input type="text" id="title_en" name="title_en" class="form-control"
                        value="{{ old('title_en', $article->rawTranslation('title', 'en')) }}">
                  </div>
                  <div class="mb-3">
                     <label for="excerpt_en" class="form-label">Ringkasan (EN)</label>
                     <textarea id="excerpt_en" name="excerpt_en" rows="2" class="form-control">{{ old('excerpt_en', $article->rawTranslation('excerpt', 'en')) }}</textarea>
                  </div>
                  <div class="mb-3">
                     <label for="body_en" class="form-label">Isi Berita (EN)</label>
                     <textarea id="body_en" name="body_en" rows="8" class="form-control">{{ old('body_en', $article->rawTranslation('body', 'en')) }}</textarea>
                  </div>
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_published" value="0">
               <input type="checkbox" class="form-check-input" id="is_published" name="is_published" value="1"
                  @checked(old('is_published', $article->is_published))>
               <label for="is_published" class="form-check-label">Terbitkan</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
