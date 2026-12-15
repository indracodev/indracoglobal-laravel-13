@extends('layouts.admin')

@section('title', 'Pelanggan Buletin')
@section('page-title', 'Pelanggan Buletin')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Pelanggan Buletin</h1>
         <p class="text-body-secondary small mb-0">Daftar alamat surel pelanggan buletin dari halaman Beranda.</p>
      </div>
      <a href="{{ route('admin.subscribers.export') }}" class="btn btn-outline-primary btn-sm">
         <i class="bi bi-download me-1" aria-hidden="true"></i> Ekspor CSV
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar pelanggan buletin</caption>
                        <thead>
               <tr>
                  <th scope="col">Surel</th>
                  <th scope="col">Bahasa</th>
                  <th scope="col">Tanggal Berlangganan</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($subscribers as $subscriber)
                  <tr>
                     <td class="fw-medium">{{ $subscriber->email }}</td>
                     <td><x-admin.badge tone="neutral" class="text-uppercase">{{ $subscriber->locale }}</x-admin.badge></td>
                     <td class="small text-body-secondary">{{ $subscriber->subscribed_at?->format('d/m/Y H:i') }}</td>
                     <td class="text-end">
                        <form method="post" action="{{ route('admin.subscribers.destroy', $subscriber) }}" class="d-inline"
                           onsubmit="return confirm('Hapus pelanggan buletin ini?')">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="4" class="text-center text-body-secondary py-4">Belum ada pelanggan buletin.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($subscribers->hasPages())
         <div class="card-footer bg-body">
            {{ $subscribers->links() }}
         </div>
      @endif
   </div>
@endsection
