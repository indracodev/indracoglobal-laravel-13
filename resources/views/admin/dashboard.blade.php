@extends('layouts.admin')

@section('title', 'Dasbor')
@section('page-title', 'Dasbor')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="mb-4">
      <h1 class="h4 fw-semibold mb-1">Dasbor</h1>
      <p class="text-body-secondary mb-0 small">Ringkasan data situs dan pesan terbaru INDRACO Global.</p>
   </div>

   @php
      $statCards = [
          ['label' => 'Merek', 'value' => $stats['brands'], 'icon' => 'bi-award', 'route' => route('admin.brands.index')],
          ['label' => 'Produk', 'value' => $stats['products'], 'icon' => 'bi-box-seam', 'route' => route('admin.products.index')],
          ['label' => 'Berita', 'value' => $stats['news'], 'icon' => 'bi-newspaper', 'route' => route('admin.news.index')],
          ['label' => 'Brosur', 'value' => $stats['downloads'], 'icon' => 'bi-file-earmark-pdf', 'route' => route('admin.downloads.index')],
          ['label' => 'Pesan Baru', 'value' => $stats['unread_messages'], 'icon' => 'bi-envelope', 'route' => route('admin.contact-messages.index')],
          ['label' => 'Pelanggan Buletin', 'value' => $stats['subscribers'], 'icon' => 'bi-people', 'route' => route('admin.subscribers.index')],
      ];
   @endphp

   <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-3 mb-4">
      @foreach ($statCards as $card)
         <div class="col">
            <div class="card admin-stat-card shadow-sm h-100 position-relative">
               <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between text-body-secondary small mb-1">
                     <span>{{ $card['label'] }}</span>
                     <i class="bi {{ $card['icon'] }}" aria-hidden="true"></i>
                  </div>
                  <div class="fs-4 fw-semibold">
                     <a href="{{ $card['route'] }}" class="stretched-link link-body-emphasis text-decoration-none">
                        {{ $card['value'] }}
                     </a>
                  </div>
               </div>
            </div>
         </div>
      @endforeach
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
                        <x-admin.badge :tone="$msg->is_read ? 'secondary' : 'danger'">
                           {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                        </x-admin.badge>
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
