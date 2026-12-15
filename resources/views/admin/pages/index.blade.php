@extends('layouts.admin')

@section('title', 'Halaman Statis')
@section('page-title', 'Halaman Statis')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="mb-4">
      <h1 class="h4 fw-semibold mb-1">Halaman Statis (Bilingual)</h1>
      <p class="text-body-secondary small mb-0">Kelola judul, meta deskripsi SEO, dan konten kustom (ID &amp; EN) per halaman situs.</p>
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
                  <th scope="col">Bagian</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($pages as $page)
                  <tr>
                     <td><code>{{ $page->slug }}</code></td>
                     <td class="fw-medium">{{ $page->translated('title', 'id') }}</td>
                     <td class="small text-body-secondary">{{ $page->rawTranslation('title', 'en') ?: '—' }}</td>
                     <td class="small">
                        @if (($page->sections_count ?? 0) > 0)
                           <span class="badge text-bg-light border text-body">{{ $page->sections_count }} bagian</span>
                        @else
                           <span class="text-body-secondary">—</span>
                        @endif
                     </td>
                     <td>
                        <span class="badge {{ $page->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                           {{ $page->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                     </td>
                     <td class="text-end">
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
