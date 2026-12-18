@extends('layouts.admin')

@use('App\Support\PageSectionSchema')
@use('App\Support\SiteData')

@php
   $isEdit = $section->exists;
   $extra = is_array($section->extra) ? $section->extra : [];
   $sectionLabel = $extra['label'] ?? '';
   $sectionYear = $extra['year'] ?? '';
   $lightUrl = SiteData::mediaUrl($section->image_light);
   $darkUrl = SiteData::mediaUrl($section->image_dark);
   $meta = $sectionMeta ?? PageSectionSchema::describeSection($page->slug, $isEdit ? $section->section_key : null);
   $fields = $meta['fields'];
   $showTitle = in_array('title', $fields, true);
   $showSubtitle = in_array('subtitle', $fields, true);
   $showBody = in_array('body', $fields, true);
   $showYear = in_array('year', $fields, true);
   $showImageLight = in_array('image_light', $fields, true);
   $showImageDark = in_array('image_dark', $fields, true);
   $keyLocked = $isEdit && $meta['key_locked'];
   $maxUploadMb = SiteData::mediaUploadMaxMb();
   $prefixes = $dynamicPrefixes ?? [];
@endphp

@section('title', ($isEdit ? 'Ubah Bagian' : 'Tambah Bagian') . ' — ' . $page->slug)
@section('page-title', $isEdit ? 'Ubah Bagian Halaman' : 'Tambah Bagian Halaman')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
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

   <div class="bg-body-tertiary text-body border rounded p-3 small d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="note">
      <div class="d-flex align-items-start gap-2">
         <i class="bi bi-pin-map text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
         <div>
            <strong>Lokasi di halaman publik:</strong> {{ $meta['location'] }}
            @if (! $isEdit && $prefixes !== [])
               <div class="text-body-secondary mt-1">
                  Prefiks yang didukung:
                  @foreach ($prefixes as $prefix => $pMeta)
                     <code>{{ $prefix }}*</code> ({{ $pMeta['label'] }}, contoh: <code>{{ $pMeta['example'] }}</code>)@if (! $loop->last); @endif
                  @endforeach
               </div>
            @endif
         </div>
      </div>
      <x-admin.badge :tone="$meta['kind'] === 'dynamic' ? 'info' : 'neutral'">
         {{ $meta['kind'] === 'dynamic' ? 'Bagian Dinamis' : 'Bagian Tetap' }}
      </x-admin.badge>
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
               <div class="{{ $showYear ? 'col-md-4' : 'col-md-5' }}">
                  <label for="section_key" class="form-label">Kunci Bagian (section_key)*</label>
                  <input type="text" id="section_key" name="section_key"
                     class="form-control @error('section_key') is-invalid @enderror"
                     value="{{ old('section_key', $section->section_key) }}"
                     placeholder="Contoh: {{ $prefixes !== [] ? (array_values($prefixes)[0]['example'] ?? 'item_1') : 'intro' }}"
                     maxlength="100" required @readonly($keyLocked)
                     @error('section_key') aria-invalid="true" aria-describedby="section_key_error" @enderror>
                  <div class="form-text">
                     {{ $keyLocked ? 'Kunci bagian tetap dikunci otomatis agar koneksi ke halaman publik tidak terputus.' : 'Huruf kecil, angka, garis bawah, atau tanda hubung.' }}
                  </div>
                  @error('section_key')
                     <div id="section_key_error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="{{ $showYear ? 'col-md-4' : 'col-md-5' }}">
                  <label for="label" class="form-label">Nama Bagian (Label Admin)</label>
                  <input type="text" id="label" name="label"
                     class="form-control @error('label') is-invalid @enderror"
                     value="{{ old('label', $sectionLabel) }}" placeholder="Contoh: Pengantar Perusahaan" maxlength="120"
                     @error('label') aria-invalid="true" aria-describedby="label_error" @enderror>
                  @error('label')
                     <div id="label_error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               @if ($showYear)
                  <div class="col-md-2">
                     <label for="year" class="form-label">Tahun (Linimasa)</label>
                     <input type="text" id="year" name="year"
                        class="form-control @error('year') is-invalid @enderror"
                        value="{{ old('year', $sectionYear) }}" placeholder="2025" maxlength="20"
                        @error('year') aria-invalid="true" aria-describedby="year_error" @enderror>
                     @error('year')
                        <div id="year_error" class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
               @endif
               <div class="col-md-2">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order"
                     class="form-control @error('sort_order') is-invalid @enderror" min="0" max="9999"
                     value="{{ old('sort_order', $section->sort_order) }}"
                     @error('sort_order') aria-invalid="true" aria-describedby="sort_order_error" @enderror>
                  @error('sort_order')
                     <div id="sort_order_error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>

            @if ($showTitle || $showSubtitle || $showBody)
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
                     @if ($showTitle)
                        <div class="mb-3">
                           <label id="title_id_label" for="title_id" class="form-label">Judul Bagian (ID)</label>
                           <x-admin.rich-editor id="title_id" name="title_id" mode="inline"
                              :value="old('title_id', $section->rawTranslation('title', 'id'))"
                              placeholder="Ketik judul bagian (tekan Enter untuk baris baru, pilih teks lalu klik Tipis/Tebal)" />
                           @error('title_id')
                              <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror
                        </div>
                     @endif
                     @if ($showSubtitle)
                        <div class="mb-3">
                           <label id="subtitle_id_label" for="subtitle_id" class="form-label">Subjudul / Pengantar Singkat (ID)</label>
                           <x-admin.rich-editor id="subtitle_id" name="subtitle_id" mode="inline" min-height="64px"
                              :value="old('subtitle_id', $section->rawTranslation('subtitle', 'id'))"
                              placeholder="Subjudul linimasa atau paragraf pembuka singkat" />
                           @error('subtitle_id')
                              <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror
                        </div>
                     @endif
                     @if ($showBody)
                        <div class="mb-3">
                           <label id="body_id_label" for="body_id" class="form-label">Isi Konten / Paragraf (ID)</label>
                           <x-admin.rich-editor id="body_id" name="body_id" mode="block"
                              :value="old('body_id', $section->rawTranslation('body', 'id'))"
                              placeholder="Ketik paragraf atau daftar poin di sini..." />
                           @error('body_id')
                              <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror
                        </div>
                     @endif
                  </div>

                  <div class="tab-pane fade" id="sec-tab-en" role="tabpanel" aria-labelledby="sec-tab-en-btn">
                     @if ($showTitle)
                        <div class="mb-3">
                           <label id="title_en_label" for="title_en" class="form-label">Judul Bagian (EN)</label>
                           <x-admin.rich-editor id="title_en" name="title_en" mode="inline"
                              :value="old('title_en', $section->rawTranslation('title', 'en'))"
                              placeholder="Section heading (press Enter for a line break, select text for Thin/Bold)" />
                           @error('title_en')
                              <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror
                        </div>
                     @endif
                     @if ($showSubtitle)
                        <div class="mb-3">
                           <label id="subtitle_en_label" for="subtitle_en" class="form-label">Subjudul / Pengantar Singkat (EN)</label>
                           <x-admin.rich-editor id="subtitle_en" name="subtitle_en" mode="inline" min-height="64px"
                              :value="old('subtitle_en', $section->rawTranslation('subtitle', 'en'))"
                              placeholder="Timeline subtitle or short lead text" />
                           @error('subtitle_en')
                              <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror
                        </div>
                     @endif
                     @if ($showBody)
                        <div class="mb-3">
                           <label id="body_en_label" for="body_en" class="form-label">Isi Konten / Paragraf (EN)</label>
                           <x-admin.rich-editor id="body_en" name="body_en" mode="block"
                              :value="old('body_en', $section->rawTranslation('body', 'en'))"
                              placeholder="Write paragraphs or bullet points here..." />
                           @error('body_en')
                              <div class="text-danger small mt-1">{{ $message }}</div>
                           @enderror
                        </div>
                     @endif
                  </div>
               </div>
            @endif

            @if ($showImageLight || $showImageDark)
               <div class="row g-3 mb-4">
                  @if ($showImageLight)
                     <div class="{{ $showImageDark ? 'col-md-6' : 'col-md-8' }}">
                        <label for="image_light" class="form-label">
                           {{ $showImageDark ? 'Gambar Mode Terang / Utama' : 'Gambar Bagian' }} (JPG/PNG/WebP, maks. {{ $maxUploadMb }} MB, otomatis WebP)
                        </label>
                        <input type="file" id="image_light" name="image_light"
                           class="form-control @error('image_light') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp"
                           @error('image_light') aria-invalid="true" aria-describedby="image_light_error" @enderror>
                        @error('image_light')
                           <div id="image_light_error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if ($lightUrl)
                           <div class="mt-2 d-flex align-items-center gap-3">
                              <img src="{{ $lightUrl }}" alt="Pratinjau gambar terang" class="rounded border p-1 bg-light"
                                 style="max-height: 72px;">
                              <div class="form-check">
                                 <input type="checkbox" class="form-check-input" id="remove_image_light" name="remove_image_light" value="1">
                                 <label for="remove_image_light" class="form-check-label small text-danger">Hapus gambar ini</label>
                              </div>
                           </div>
                        @endif
                     </div>
                  @endif
                  @if ($showImageDark)
                     <div class="col-md-6">
                        <label for="image_dark" class="form-label">
                           Gambar Mode Gelap (Opsional, JPG/PNG/WebP, maks. {{ $maxUploadMb }} MB, otomatis WebP)
                        </label>
                        <input type="file" id="image_dark" name="image_dark"
                           class="form-control @error('image_dark') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp"
                           @error('image_dark') aria-invalid="true" aria-describedby="image_dark_error" @enderror>
                        @error('image_dark')
                           <div id="image_dark_error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                  @endif
               </div>
            @endif

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $section->is_active))>
               <label for="is_active" class="form-check-label">Aktif (tampilkan bagian ini di halaman publik)</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Bagian' }}</button>
         </form>
      </div>
   </div>
@endsection
