@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $isEdit = $section->exists;
   $extra = is_array($section->extra) ? $section->extra : [];
   $sectionLabel = $extra['label'] ?? '';
   $sectionYear = $extra['year'] ?? '';
   $lightUrl = SiteData::mediaUrl($section->image_light);
   $darkUrl = SiteData::mediaUrl($section->image_dark);
@endphp

@section('title', ($isEdit ? 'Ubah Bagian' : 'Tambah Bagian') . ' — ' . $page->slug)
@section('page-title', $isEdit ? 'Ubah Bagian Halaman' : 'Tambah Bagian Halaman')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">
            {{ $isEdit ? 'Ubah Bagian' : 'Tambah Bagian' }}: <code>{{ $page->slug }}</code>
         </h1>
         <p class="text-body-secondary small mb-0">
            Gunakan tombol <strong>Tipis</strong>, <strong>Tebal</strong>, dan <strong>Enter</strong> pada editor Judul untuk membuat efek judul 2 baris tanpa CSS khusus.
         </p>
      </div>
      <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.pages.sections.update', [$page, $section]) : route('admin.pages.sections.store', $page) }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-4">
               <div class="col-md-4">
                  <label for="section_key" class="form-label">Kunci Bagian (section_key)*</label>
                  <input type="text" id="section_key" name="section_key"
                     class="form-control @error('section_key') is-invalid @enderror"
                     value="{{ old('section_key', $section->section_key) }}"
                     placeholder="Contoh: intro, timeline_2025, value_quality" maxlength="100" required>
                  <div class="form-text">Huruf kecil, angka, garis bawah, atau tanda hubung.</div>
                  @error('section_key')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-md-4">
                  <label for="label" class="form-label">Nama Bagian (Label Admin)</label>
                  <input type="text" id="label" name="label" class="form-control"
                     value="{{ old('label', $sectionLabel) }}" placeholder="Contoh: Pengantar Perusahaan" maxlength="120">
               </div>
               <div class="col-md-2">
                  <label for="year" class="form-label">Tahun (Linimasa)</label>
                  <input type="text" id="year" name="year" class="form-control"
                     value="{{ old('year', $sectionYear) }}" placeholder="Opsional" maxlength="20">
               </div>
               <div class="col-md-2">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0" max="9999"
                     value="{{ old('sort_order', $section->sort_order) }}">
               </div>
            </div>

            <ul class="nav nav-tabs mb-3" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="sec-tab-id-btn" data-bs-toggle="tab" data-bs-target="#sec-tab-id"
                     type="button" role="tab" aria-controls="sec-tab-id" aria-selected="true">Bahasa Indonesia (ID)</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="sec-tab-en-btn" data-bs-toggle="tab" data-bs-target="#sec-tab-en"
                     type="button" role="tab" aria-controls="sec-tab-en" aria-selected="false">English (EN)</button>
               </li>
            </ul>

            <div class="tab-content mb-4">
               <div class="tab-pane fade show active" id="sec-tab-id" role="tabpanel" aria-labelledby="sec-tab-id-btn">
                  <div class="mb-3">
                     <label id="title_id_label" for="title_id" class="form-label">Judul Bagian (ID)</label>
                     <x-admin.rich-editor id="title_id" name="title_id" mode="inline"
                        :value="old('title_id', $section->rawTranslation('title', 'id'))"
                        placeholder="Ketik judul bagian (tekan Enter untuk baris baru, pilih teks lalu klik Tipis/Tebal)" />
                  </div>
                  <div class="mb-3">
                     <label id="subtitle_id_label" for="subtitle_id" class="form-label">Subjudul / Pengantar Singkat (ID)</label>
                     <x-admin.rich-editor id="subtitle_id" name="subtitle_id" mode="inline" min-height="64px"
                        :value="old('subtitle_id', $section->rawTranslation('subtitle', 'id'))"
                        placeholder="Opsional — digunakan untuk subjudul linimasa atau paragraf pembuka (lead)" />
                  </div>
                  <div class="mb-3">
                     <label id="body_id_label" for="body_id" class="form-label">Isi Konten / Paragraf (ID)</label>
                     <x-admin.rich-editor id="body_id" name="body_id" mode="block"
                        :value="old('body_id', $section->rawTranslation('body', 'id'))"
                        placeholder="Ketik paragraf atau daftar poin di sini..." />
                  </div>
               </div>

               <div class="tab-pane fade" id="sec-tab-en" role="tabpanel" aria-labelledby="sec-tab-en-btn">
                  <div class="mb-3">
                     <label id="title_en_label" for="title_en" class="form-label">Judul Bagian (EN)</label>
                     <x-admin.rich-editor id="title_en" name="title_en" mode="inline"
                        :value="old('title_en', $section->rawTranslation('title', 'en'))"
                        placeholder="Section heading (press Enter for a line break, select text for Thin/Bold)" />
                  </div>
                  <div class="mb-3">
                     <label id="subtitle_en_label" for="subtitle_en" class="form-label">Subjudul / Pengantar Singkat (EN)</label>
                     <x-admin.rich-editor id="subtitle_en" name="subtitle_en" mode="inline" min-height="64px"
                        :value="old('subtitle_en', $section->rawTranslation('subtitle', 'en'))"
                        placeholder="Optional — used for timeline subtitle or lead paragraph" />
                  </div>
                  <div class="mb-3">
                     <label id="body_en_label" for="body_en" class="form-label">Isi Konten / Paragraf (EN)</label>
                     <x-admin.rich-editor id="body_en" name="body_en" mode="block"
                        :value="old('body_en', $section->rawTranslation('body', 'en'))"
                        placeholder="Write paragraphs or bullet points here..." />
                  </div>
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-6">
                  <label for="image_light" class="form-label">Gambar Mode Terang / Utama (JPG/PNG/WebP, maks 4MB)</label>
                  <input type="file" id="image_light" name="image_light" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  @if ($lightUrl)
                     <div class="mt-2 d-flex align-items-center gap-3">
                        <img src="{{ $lightUrl }}" alt="Pratinjau gambar terang" class="rounded border p-1 bg-white"
                           style="max-height: 72px;">
                        <div class="form-check">
                           <input type="checkbox" class="form-check-input" id="remove_image_light" name="remove_image_light" value="1">
                           <label for="remove_image_light" class="form-check-label small text-danger">Hapus gambar ini</label>
                        </div>
                     </div>
                  @endif
               </div>
               <div class="col-md-6">
                  <label for="image_dark" class="form-label">Gambar Mode Gelap (Opsional, JPG/PNG/WebP, maks 4MB)</label>
                  <input type="file" id="image_dark" name="image_dark" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  @if ($darkUrl)
                     <div class="mt-2 d-flex align-items-center gap-3">
                        <img src="{{ $darkUrl }}" alt="Pratinjau gambar gelap" class="rounded border p-1 bg-dark"
                           style="max-height: 72px;">
                        <div class="form-check">
                           <input type="checkbox" class="form-check-input" id="remove_image_dark" name="remove_image_dark" value="1">
                           <label for="remove_image_dark" class="form-check-label small text-danger">Hapus gambar ini</label>
                        </div>
                     </div>
                  @endif
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $section->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bagian' }}</button>
         </form>
      </div>
   </div>
@endsection
