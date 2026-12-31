@extends('layouts.admin')

@use('App\Support\PageSectionSchema')
@use('App\Support\RichText')
@use('App\Support\SiteData')

@section('title', 'Ubah Halaman: ' . $page->slug)
@section('page-title', 'Ubah Halaman Statis')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      @php
         $subtitleParts = ['metadata SEO'];
         if ($hasDocumentContent) {
             $subtitleParts[] = 'konten dokumen';
         }
         if ($supportsSections) {
             $subtitleParts[] = 'setiap bagian (teks & gambar)';
         }
         $subtitleSummary = count($subtitleParts) > 1
             ? implode(', ', array_slice($subtitleParts, 0, -1)) . ' dan ' . end($subtitleParts)
             : $subtitleParts[0];
      @endphp
      <div>
         <h1 class="h4 fw-semibold mb-1">Ubah Halaman: <code>{{ $page->slug }}</code></h1>
         <p class="text-body-secondary small mb-0">Kelola {{ $subtitleSummary }} pada halaman ini.</p>
      </div>
      <div class="d-flex align-items-center gap-2">
         @if ($publicUrl)
            <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer"
               class="btn btn-outline-secondary btn-sm">
               <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Lihat Halaman Publik
            </a>
         @endif
         <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
      </div>
   </div>

   @if ($managedNote)
      <div class="bg-body-tertiary text-body border rounded p-3 small d-flex align-items-start gap-2 mb-4" role="note">
         <i class="bi bi-info-circle text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
         <span>{{ $managedNote }}</span>
      </div>
   @endif

   @if ($supportsSections)
      <div class="card shadow-sm mb-4">
         <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
               <h2 class="h6 fw-semibold mb-0">Bagian (Section) Halaman</h2>
               <p class="text-body-secondary small mb-0">
                  Klik <strong>Ubah</strong> untuk mengedit teks/gambar sesuai kolom yang aktif pada tata letak publik.
                  @if ($dynamicPrefixes !== [])
                     Bagian dinamis yang bisa ditambah:
                     @foreach ($dynamicPrefixes as $prefix => $meta)
                        <code>{{ $prefix }}*</code> ({{ $meta['label'] }})@if (! $loop->last), @endif
                     @endforeach.
                  @endif
               </p>
            </div>
            @if ($canAddSection)
               <a href="{{ route('admin.pages.sections.create', $page) }}" class="btn btn-primary btn-sm">
                  <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Bagian
               </a>
            @endif
         </div>
         <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
               <caption class="visually-hidden">Daftar bagian konten halaman {{ $page->slug }}</caption>
               <thead>
                  <tr>
                     <th scope="col">Urutan</th>
                     <th scope="col">Bagian &amp; Lokasi</th>
                     <th scope="col">Judul / Ringkasan (ID)</th>
                     <th scope="col">Gambar</th>
                     <th scope="col">Status</th>
                     <th scope="col" class="text-end">Aksi</th>
                  </tr>
               </thead>
               <tbody data-sort-table data-sort-url="{{ route('admin.catalog-sort.update', 'page-sections') }}" data-sort-draggable="1">
                  @forelse ($sections as $section)
                     @php
                        $sectionLabel = is_array($section->extra) && ! empty($section->extra['label'])
                            ? $section->extra['label']
                            : $section->section_key;
                        $secMeta = PageSectionSchema::describeSection($page->slug, $section->section_key);
                        $fieldLabels = PageSectionSchema::fieldBadges($secMeta['fields']);
                        $titlePreview = RichText::plainText($section->rawTranslation('title', 'id'));
                        $bodyPreview = \Illuminate\Support\Str::limit(
                            RichText::plainText($section->rawTranslation('body', 'id') ?: $section->rawTranslation('subtitle', 'id')),
                            90,
                        );
                        $thumbUrl = SiteData::mediaUrl($section->image_light ?: $section->image_dark);
                     @endphp
                     <tr data-sort-id="{{ $section->id }}">
                        <td class="text-nowrap">
                           <x-admin.sort-cell :id="$section->id" :order="$section->sort_order"
                              :label="$sectionLabel" :draggable="true" />
                        </td>
                        <td>
                           <div class="d-flex flex-wrap align-items-center gap-1">
                              <span class="fw-medium">{{ $sectionLabel }}</span>
                              <x-admin.badge :tone="$secMeta['kind'] === 'dynamic' ? 'info' : 'neutral'">
                                 {{ $secMeta['kind'] === 'dynamic' ? 'Dinamis' : 'Tetap' }}
                              </x-admin.badge>
                           </div>
                           <div class="small text-body-secondary">
                              <code>{{ $section->section_key }}</code> &middot; {{ $secMeta['location'] }}
                           </div>
                           @if ($fieldLabels !== [])
                              <div class="small text-body-secondary mt-1">
                                 Kolom aktif: {{ implode(', ', $fieldLabels) }}
                              </div>
                           @endif
                        </td>
                        <td>
                           @if ($titlePreview !== '')
                              <div class="fw-medium">{{ $titlePreview }}</div>
                           @endif
                           @if ($bodyPreview !== '')
                              <div class="small text-body-secondary">{{ $bodyPreview }}</div>
                           @endif
                           @if ($titlePreview === '' && $bodyPreview === '')
                              <span class="small text-body-secondary">—</span>
                           @endif
                        </td>
                        <td>
                           @if ($thumbUrl)
                              <img src="{{ $thumbUrl }}" alt="{{ $sectionLabel }}" class="rounded border bg-body-tertiary"
                                 style="width: 48px; height: 48px; object-fit: contain;">
                           @else
                              <span class="small text-body-secondary">—</span>
                           @endif
                        </td>
                        <td>
                           <x-admin.status-switch resource="page-sections" :id="$section->id" :active="$section->is_active"
                              :label="$sectionLabel" />
                        </td>
                        <td class="text-end text-nowrap">
                           <a href="{{ route('admin.pages.sections.edit', [$page, $section]) }}"
                              class="btn btn-outline-secondary btn-sm">Ubah</a>
                           @if ($secMeta['deletable'])
                              <form method="post" action="{{ route('admin.pages.sections.destroy', [$page, $section]) }}"
                                 class="d-inline" data-confirm="Hapus bagian ini?">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                              </form>
                           @endif
                        </td>
                     </tr>
                  @empty
                     <tr>
                        <td colspan="6" class="text-center text-body-secondary py-4">
                           Belum ada bagian pada halaman ini.
                        </td>
                     </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   @endif

   <div class="card shadow-sm">
      <div class="card-header bg-body">
         <h2 class="h6 fw-semibold mb-0">
            {{ $hasDocumentContent ? 'Pengaturan SEO & Konten Dokumen' : 'Pengaturan Judul & SEO Halaman' }}
         </h2>
      </div>
      <div class="card-body">
         <form method="post" action="{{ route('admin.pages.update', $page) }}">
            @csrf
            @method('PUT')

            <ul class="nav nav-tabs mb-3" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="tab-id-btn" data-bs-toggle="tab" data-bs-target="#tab-id"
                     type="button" role="tab" aria-controls="tab-id" aria-selected="true">Bahasa Indonesia (ID)</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="tab-en-btn" data-bs-toggle="tab" data-bs-target="#tab-en"
                     type="button" role="tab" aria-controls="tab-en" aria-selected="false">English (EN)</button>
               </li>
            </ul>

            <div class="tab-content mb-3">
               <div class="tab-pane fade show active" id="tab-id" role="tabpanel" aria-labelledby="tab-id-btn">
                  <div class="mb-3">
                     <label for="title_id" class="form-label">Judul Halaman (ID)*</label>
                     <input type="text" id="title_id" name="title_id"
                        class="form-control @error('title_id') is-invalid @enderror"
                        value="{{ old('title_id', $page->rawTranslation('title', 'id')) }}" required maxlength="255"
                        @error('title_id') aria-invalid="true" aria-describedby="title_id_error" @enderror>
                     @error('title_id')
                        <div id="title_id_error" class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
                  <div class="mb-3">
                     <label for="meta_description_id" class="form-label">Meta Deskripsi SEO (ID)</label>
                     <textarea id="meta_description_id" name="meta_description_id" rows="2"
                        class="form-control @error('meta_description_id') is-invalid @enderror" maxlength="500"
                        @error('meta_description_id') aria-invalid="true" aria-describedby="meta_description_id_error" @enderror>{{ old('meta_description_id', $page->rawTranslation('meta_description', 'id')) }}</textarea>
                     @error('meta_description_id')
                        <div id="meta_description_id_error" class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
                  @if ($hasDocumentContent)
                     <div class="mb-3">
                        <label id="content_id_label" for="content_id" class="form-label">Konten Dokumen Kustom (ID)</label>
                        <x-admin.rich-editor id="content_id" name="content_id" mode="document"
                           :value="old('content_id', $page->rawTranslation('content', 'id'))"
                           placeholder="Kosongkan untuk memakai teks dokumen bawaan." />
                        @error('content_id')
                           <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                     </div>
                  @endif
               </div>

               <div class="tab-pane fade" id="tab-en" role="tabpanel" aria-labelledby="tab-en-btn">
                  <div class="mb-3">
                     <label for="title_en" class="form-label">Judul Halaman (EN)</label>
                     <input type="text" id="title_en" name="title_en"
                        class="form-control @error('title_en') is-invalid @enderror"
                        value="{{ old('title_en', $page->rawTranslation('title', 'en')) }}" maxlength="255"
                        @error('title_en') aria-invalid="true" aria-describedby="title_en_error" @enderror>
                     @error('title_en')
                        <div id="title_en_error" class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
                  <div class="mb-3">
                     <label for="meta_description_en" class="form-label">Meta Deskripsi SEO (EN)</label>
                     <textarea id="meta_description_en" name="meta_description_en" rows="2"
                        class="form-control @error('meta_description_en') is-invalid @enderror" maxlength="500"
                        @error('meta_description_en') aria-invalid="true" aria-describedby="meta_description_en_error" @enderror>{{ old('meta_description_en', $page->rawTranslation('meta_description', 'en')) }}</textarea>
                     @error('meta_description_en')
                        <div id="meta_description_en_error" class="invalid-feedback">{{ $message }}</div>
                     @enderror
                  </div>
                  @if ($hasDocumentContent)
                     <div class="mb-3">
                        <label id="content_en_label" for="content_en" class="form-label">Konten Dokumen Kustom (EN)</label>
                        <x-admin.rich-editor id="content_en" name="content_en" mode="document"
                           :value="old('content_en', $page->rawTranslation('content', 'en'))"
                           placeholder="Leave empty to use default document text." />
                        @error('content_en')
                           <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                     </div>
                  @endif
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $page->is_active))>
               <label for="is_active" class="form-check-label">Aktif (terapkan judul &amp; meta SEO kustom ini di halaman publik)</label>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan Halaman</button>
         </form>
      </div>
   </div>
@endsection
