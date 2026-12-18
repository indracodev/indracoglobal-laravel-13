@extends('layouts.admin')

@section('title', 'Berita & Acara')
@section('page-title', 'Berita & Acara')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Berita &amp; Acara</h1>
         <p class="text-body-secondary small mb-0">Kelola artikel berita dan kalender acara (ID &amp; EN).</p>
      </div>
      <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Berita
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar berita dan acara</caption>
                        <thead>
               <tr>
                  <th scope="col">Tanggal</th>
                  <th scope="col">Judul (ID)</th>
                  <th scope="col" class="text-end">Dibaca</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($articles as $article)
                  <tr>
                     <td class="small text-nowrap">{{ $article->published_at?->format('d/m/Y') ?? '—' }}</td>
                     <td>
                        <div class="fw-medium">{{ $article->translated('title', 'id') }}</div>
                        <div class="small text-body-secondary"><code>{{ $article->slug }}</code></div>
                     </td>
                     <td class="text-end text-nowrap small text-body-secondary">
                        {{ number_format((int) $article->views_count) }}
                     </td>
                     <td>
                        <x-admin.badge :tone="$article->is_published ? 'success' : 'secondary'">
                           {{ $article->is_published ? 'Terbit' : 'Draf' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.news.create', ['duplicate' => $article->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.news.edit', $article) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.news.destroy', $article) }}" class="d-inline"
                           onsubmit="return confirm('Hapus berita ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada berita atau acara.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($articles->hasPages())
         <div class="card-footer bg-body">
            {{ $articles->links() }}
         </div>
      @endif
   </div>
@endsection
