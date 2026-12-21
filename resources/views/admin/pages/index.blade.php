@extends('layouts.admin')

@use('App\Support\PageSectionSchema')

@section('title', 'Halaman Statis')
@section('page-title', 'Halaman Statis')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="mb-4">
      <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-file-earmark-richtext text-primary" aria-hidden="true"></i><span>Halaman Statis (Bilingual)</span></h1>
      <p class="text-body-secondary small mb-0">Kelola judul, meta deskripsi SEO, bagian konten (teks &amp; gambar), serta dokumen kustom per halaman situs.</p>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar halaman CMS statis</caption>
            <thead>
               <tr>
                  <th scope="col">Slug</th>
                  <th scope="col">Judul (ID)</th>
                  <th scope="col">Judul (EN)</th>
                  <th scope="col">Cakupan Konten</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($pages as $page)
                  @php
                     $publicUrl = PageSectionSchema::publicUrl($page->slug);
                     $hasDoc = PageSectionSchema::hasDocumentContent($page->slug);
                  @endphp
                  <tr>
                     <td><code>{{ $page->slug }}</code></td>
                     <td class="fw-medium">{{ $page->translated('title', 'id') }}</td>
                     <td class="small text-body-secondary">{{ $page->rawTranslation('title', 'en') ?: '—' }}</td>
                     <td class="small">
                        @if (($page->sections_count ?? 0) > 0)
                           <x-admin.badge tone="neutral">{{ $page->sections_count }} bagian</x-admin.badge>
                        @elseif ($hasDoc)
                           <x-admin.badge tone="info">Dokumen Kustom</x-admin.badge>
                        @else
                           <span class="text-body-secondary">SEO &amp; Judul</span>
                        @endif
                     </td>
                     <td>
                        <x-admin.badge :tone="$page->is_active ? 'success' : 'secondary'">
                           {{ $page->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        @if ($publicUrl)
                           <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer"
                              class="btn btn-outline-secondary btn-sm"
                              aria-label="Lihat halaman publik {{ $page->slug }}" title="Lihat halaman publik">
                              <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                           </a>
                        @endif
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="6" class="text-center text-body-secondary py-4">Belum ada data halaman.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
