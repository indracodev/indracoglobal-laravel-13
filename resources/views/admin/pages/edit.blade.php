@extends('layouts.admin')

@section('title', 'Ubah Halaman: '.$page->slug)
@section('page-title', 'Ubah Halaman')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Ubah Halaman: <code>{{ $page->slug }}</code></h1>
         <p class="text-body-secondary small mb-0">Kosongkan kolom Konten untuk tetap menggunakan teks bawaan template (mis. Kebijakan Privasi / Syarat &amp; Ketentuan).</p>
      </div>
      <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" action="{{ route('admin.pages.update', $page) }}" novalidate>
            @csrf
            @method('PUT')

            <ul class="nav nav-tabs mb-3" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="page-tab-id" data-bs-toggle="tab" data-bs-target="#page-pane-id"
                     type="button" role="tab" aria-controls="page-pane-id" aria-selected="true">Bahasa Indonesia (ID)</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="page-tab-en" data-bs-toggle="tab" data-bs-target="#page-pane-en"
                     type="button" role="tab" aria-controls="page-pane-en" aria-selected="false" lang="en">English (EN)</button>
               </li>
            </ul>

            <div class="tab-content mb-3">
               <div class="tab-pane fade show active" id="page-pane-id" role="tabpanel" aria-labelledby="page-tab-id">
                  <div class="mb-3">
                     <label for="title_id" class="form-label">Judul Halaman (ID)*</label>
                     <input type="text" id="title_id" name="title_id" class="form-control"
                        value="{{ old('title_id', $page->rawTranslation('title', 'id')) }}" required>
                  </div>
                  <div class="mb-3">
                     <label for="meta_description_id" class="form-label">Meta Deskripsi SEO (ID)</label>
                     <textarea id="meta_description_id" name="meta_description_id" rows="2" class="form-control">{{ old('meta_description_id', $page->rawTranslation('meta_description', 'id')) }}</textarea>
                  </div>
                  <div class="mb-3">
                     <label for="content_id" class="form-label">Konten Halaman (ID — teks biasa / paragraf)</label>
                     <textarea id="content_id" name="content_id" rows="10" class="form-control">{{ old('content_id', $page->rawTranslation('content', 'id')) }}</textarea>
                  </div>
               </div>

               <div class="tab-pane fade" id="page-pane-en" role="tabpanel" aria-labelledby="page-tab-en">
                  <div class="mb-3">
                     <label for="title_en" class="form-label">Judul Halaman (EN)</label>
                     <input type="text" id="title_en" name="title_en" class="form-control"
                        value="{{ old('title_en', $page->rawTranslation('title', 'en')) }}">
                  </div>
                  <div class="mb-3">
                     <label for="meta_description_en" class="form-label">Meta Deskripsi SEO (EN)</label>
                     <textarea id="meta_description_en" name="meta_description_en" rows="2" class="form-control">{{ old('meta_description_en', $page->rawTranslation('meta_description', 'en')) }}</textarea>
                  </div>
                  <div class="mb-3">
                     <label for="content_en" class="form-label">Konten Halaman (EN — teks biasa / paragraf)</label>
                     <textarea id="content_en" name="content_en" rows="10" class="form-control">{{ old('content_en', $page->rawTranslation('content', 'en')) }}</textarea>
                  </div>
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $page->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
         </form>
      </div>
   </div>
@endsection
