@extends('layouts.admin')

@use('App\Support\RichText')
@use('App\Support\SiteData')

@section('title', 'Ubah Halaman: ' . $page->slug)
@section('page-title', 'Ubah Halaman Statis')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Ubah Halaman: <code>{{ $page->slug }}</code></h1>
         <p class="text-body-secondary small mb-0">Kelola metadata SEO, konten dokumen, serta setiap bagian (teks &amp; gambar) pada halaman ini.</p>
      </div>
      <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm mb-4">
      <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2">
         <div>
            <h2 class="h6 fw-semibold mb-0">Bagian (Section) Halaman</h2>
            <p class="text-body-secondary small mb-0">Ubah judul (mendukung format Tipis/Tebal 2 baris), isi paragraf/daftar, serta gambar terang &amp; gelap per bagian.</p>
         </div>
         <a href="{{ route('admin.pages.sections.create', $page) }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Bagian
         </a>
      </div>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar bagian konten halaman {{ $page->slug }}</caption>
            <thead>
               <tr>
                  <th scope="col">Urutan</th>
                  <th scope="col">Bagian</th>
                  <th scope="col">Judul / Ringkasan (ID)</th>
                  <th scope="col">Gambar</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($sections as $section)
                  @php
                     $sectionLabel = is_array($section->extra) && ! empty($section->extra['label'])
                         ? $section->extra['label']
                         : $section->section_key;
                     $titlePreview = RichText::plainText($section->rawTranslation('title', 'id'));
                     $bodyPreview = \Illuminate\Support\Str::limit(
                         RichText::plainText($section->rawTranslation('body', 'id') ?: $section->rawTranslation('subtitle', 'id')),
                         90,
                     );
                     $thumbUrl = SiteData::mediaUrl($section->image_light ?: $section->image_dark);
                  @endphp
                  <tr>
                     <td>{{ $section->sort_order }}</td>
                     <td>
                        <div class="fw-medium">{{ $sectionLabel }}</div>
                        <code class="small text-body-secondary">{{ $section->section_key }}</code>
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
                        <span class="badge {{ $section->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                           {{ $section->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.pages.sections.edit', [$page, $section]) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.pages.sections.destroy', [$page, $section]) }}"
                           class="d-inline" onsubmit="return confirm('Hapus bagian ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">
                        Belum ada bagian khusus untuk halaman ini. Anda dapat mengedit konten halaman di formulir bawah atau menambahkan bagian baru.
                     </td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>

   <div class="card shadow-sm">
      <div class="card-header bg-body">
         <h2 class="h6 fw-semibold mb-0">Pengaturan SEO &amp; Konten Halaman</h2>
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
                     <input type="text" id="title_id" name="title_id" class="form-control"
                        value="{{ old('title_id', $page->rawTranslation('title', 'id')) }}" required>
                  </div>
                  <div class="mb-3">
                     <label for="meta_description_id" class="form-label">Meta Deskripsi SEO (ID)</label>
                     <textarea id="meta_description_id" name="meta_description_id" rows="2" class="form-control">{{ old('meta_description_id', $page->rawTranslation('meta_description', 'id')) }}</textarea>
                  </div>
                  <div class="mb-3">
                     <label id="content_id_label" for="content_id" class="form-label">Konten Dokumen Kustom (ID)</label>
                     <x-admin.rich-editor id="content_id" name="content_id" mode="document"
                        :value="old('content_id', $page->rawTranslation('content', 'id'))"
                        placeholder="Kosongkan untuk memakai konten bawaan (dipakai pada halaman Kebijakan Privasi & Syarat Ketentuan)." />
                  </div>
               </div>

               <div class="tab-pane fade" id="tab-en" role="tabpanel" aria-labelledby="tab-en-btn">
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
                     <label id="content_en_label" for="content_en" class="form-label">Konten Dokumen Kustom (EN)</label>
                     <x-admin.rich-editor id="content_en" name="content_en" mode="document"
                        :value="old('content_en', $page->rawTranslation('content', 'en'))"
                        placeholder="Leave empty to use default template content (used on Privacy Policy & Terms pages)." />
                  </div>
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $page->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan Halaman</button>
         </form>
      </div>
   </div>
@endsection
