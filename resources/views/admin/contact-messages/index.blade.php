@extends('layouts.admin')

@section('title', 'Pesan Kontak')
@section('page-title', 'Pesan Kontak')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="mb-4">
      <h1 class="h4 fw-semibold mb-1">Pesan Kontak Masuk</h1>
      <p class="text-body-secondary small mb-0">Daftar pesan yang dikirim pengunjung melalui halaman Kontak.</p>
   </div>

   <div class="card shadow-sm">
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
                        <span class="badge {{ $msg->is_read ? 'text-bg-secondary' : 'text-bg-danger' }}">
                           {{ $msg->is_read ? 'Dibaca' : 'Baru' }}
                        </span>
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
