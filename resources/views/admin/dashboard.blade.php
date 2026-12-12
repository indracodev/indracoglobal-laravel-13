@extends('layouts.admin')

@section('title', 'Dasbor')
@section('page-title', 'Dasbor')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="mb-4">
      <h1 class="h4 fw-semibold mb-1">Dasbor</h1>
      <p class="text-body-secondary mb-0 small">Ringkasan data situs dan pesan terbaru INDRACO Global.</p>
   </div>

   <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3 mb-4">
      <div class="col">
         <div class="card shadow-sm h-100">
            <div class="card-body">
               <div class="text-body-secondary small">Merek</div>
               <div class="fs-4 fw-semibold">{{ $stats['brands'] }}</div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card shadow-sm h-100">
            <div class="card-body">
               <div class="text-body-secondary small">Produk</div>
               <div class="fs-4 fw-semibold">{{ $stats['products'] }}</div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card shadow-sm h-100">
            <div class="card-body">
               <div class="text-body-secondary small">Berita</div>
               <div class="fs-4 fw-semibold">{{ $stats['news'] }}</div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card shadow-sm h-100">
            <div class="card-body">
               <div class="text-body-secondary small">Brosur</div>
               <div class="fs-4 fw-semibold">{{ $stats['downloads'] }}</div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card shadow-sm h-100">
            <div class="card-body">
               <div class="text-body-secondary small">Pesan Baru</div>
               <div class="fs-4 fw-semibold">{{ $stats['unread_messages'] }}</div>
            </div>
         </div>
      </div>
      <div class="col">
         <div class="card shadow-sm h-100">
            <div class="card-body">
               <div class="text-body-secondary small">Pelanggan Buletin</div>
               <div class="fs-4 fw-semibold">{{ $stats['subscribers'] }}</div>
            </div>
         </div>
      </div>
   </div>

   <section class="card shadow-sm" aria-labelledby="recentMessagesHeading">
      <div class="card-header bg-body d-flex align-items-center justify-content-between">
         <h2 id="recentMessagesHeading" class="h6 mb-0 fw-semibold">Pesan Kontak Terbaru</h2>
         <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
      </div>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar pesan kontak terbaru</caption>
                        <thead>
               <tr>
                  <th scope="col">Pengirim</th>
                  <th scope="col">Judul</th>
                  <th scope="col">Status</th>
                  <th scope="col">Tanggal</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($recentMessages as $msg)
                  <tr>
                     <td>
                        <div class="fw-medium">{{ $msg->name }}</div>
                        <div class="small text-body-secondary">{{ $msg->email }}</div>
                     </td>
                     <td>{{ $msg->title }}</td>
                     <td>
                        @if ($msg->is_read)
                           <span class="badge text-bg-secondary">Dibaca</span>
                        @else
                           <span class="badge text-bg-danger">Baru</span>
                        @endif
                     </td>
                     <td class="small text-body-secondary">{{ $msg->created_at?->format('d/m/Y H:i') }}</td>
                     <td class="text-end">
                        <a href="{{ route('admin.contact-messages.show', $msg) }}"
                           class="btn btn-outline-secondary btn-sm">Baca</a>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada pesan kontak masuk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </section>
@endsection
