@extends('layouts.admin')

@section('title', 'Pesan Kontak')
@section('page-title', 'Pesan Kontak')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-envelope text-primary" aria-hidden="true"></i>
            <span>Pesan Kontak Masuk</span>
         </h1>
         <p class="text-body-secondary small mb-0">Daftar pesan yang dikirim pengunjung melalui halaman Kontak.</p>
      </div>
      @if (($unreadTotal ?? 0) > 0)
         <form method="post" action="{{ route('admin.contact-messages.mark-all-read') }}"
            data-confirm="Tandai semua {{ number_format($unreadTotal) }} pesan belum dibaca sebagai sudah dibaca?">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-outline-primary btn-sm">
               <i class="bi bi-check2-all me-1" aria-hidden="true"></i>
               Tandai Semua Dibaca ({{ number_format($unreadTotal) }})
            </button>
         </form>
      @endif
   </div>

   <form method="get" action="{{ route('admin.contact-messages.index') }}" class="row g-2 align-items-end mb-3"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-4">
         <label for="msg_filter_q" class="form-label small text-body-secondary mb-1">Cari Pengirim / Judul</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="msg_filter_q" name="q" class="form-control"
               value="{{ $search ?? '' }}" placeholder="Nama, surel, atau subjek pesan...">
         </div>
      </div>
      <div class="col-6 col-sm-4 col-lg-2">
         <label for="msg_filter_status" class="form-label small text-body-secondary mb-1">Status</label>
         <select id="msg_filter_status" name="status" class="form-select form-select-sm">
            <option value="">Semua Pesan</option>
            <option value="unread" @selected(($selectedStatus ?? '') === 'unread')>Belum Dibaca</option>
            <option value="read" @selected(($selectedStatus ?? '') === 'read')>Sudah Dibaca</option>
         </select>
      </div>
      <div class="col-6 col-sm-4 col-lg-auto">
         <label for="msg_filter_per_page" class="form-label small text-body-secondary mb-1">Tampil</label>
         <select id="msg_filter_per_page" name="per_page" class="form-select form-select-sm">
            @foreach (($perPageOptions ?? [15, 25, 50, 100]) as $opt)
               <option value="{{ $opt }}" @selected((int) ($perPage ?? 25) === $opt)>{{ $opt }} baris</option>
            @endforeach
         </select>
      </div>
      <div class="col-auto d-flex align-items-center gap-1" data-live-filter-actions>
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if (($search ?? '') !== '' || ($selectedStatus ?? '') !== '' || (int) ($perPage ?? 25) !== (int) ($defaultPerPage ?? 25))
            <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm" data-live-filter-results>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar pesan kontak pengunjung</caption>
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
               @forelse ($messages as $msg)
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
                     <td class="small text-body-secondary text-nowrap">{{ $msg->created_at?->format('d/m/Y H:i') }}</td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.contact-messages.show', $msg) }}"
                           class="btn btn-outline-secondary btn-sm">Baca</a>
                        <form method="post" action="{{ route('admin.contact-messages.destroy', $msg) }}" class="d-inline"
                           onsubmit="return confirm('Hapus pesan ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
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
      @if ($messages->hasPages())
         <div class="card-footer bg-body">
            {{ $messages->links() }}
         </div>
      @endif
   </div>
@endsection
