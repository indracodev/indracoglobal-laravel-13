@extends('layouts.admin')

@section('title', 'Pengguna Admin')
@section('page-title', 'Pengguna Admin')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2"><i class="bi bi-person-gear text-primary" aria-hidden="true"></i><span>Pengguna Admin</span></h1>
         <p class="text-body-secondary small mb-0">Kelola akun pengelola (Superadmin, Admin PIC, &amp; Admin vCard) yang memiliki akses masuk ke panel admin.</p>
      </div>
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Pengguna
      </a>
   </div>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar pengguna panel admin</caption>
            <thead>
               <tr>
                  <th scope="col">Nama</th>
                  <th scope="col">Surel</th>
                  <th scope="col">Hak Akses</th>
                  <th scope="col">Terdaftar</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($users as $account)
                  @php
                     $isSelf = auth()->id() === $account->id;
                     $isLastSuperAdmin = $account->isSuperAdmin() && $superAdminCount <= 1;
                  @endphp
                  <tr>
                     <td class="fw-medium">
                        {{ $account->name }}
                        @if ($isSelf)
                           <x-admin.badge tone="info" class="ms-1">Anda</x-admin.badge>
                        @endif
                     </td>
                     <td>{{ $account->email }}</td>
                     <td>
                        <x-admin.badge :tone="$account->roleBadgeTone()">
                           {{ $account->roleLabel() }}
                        </x-admin.badge>
                     </td>
                     <td class="small text-body-secondary">
                        {{ $account->created_at?->format('d/m/Y') ?? '—' }}
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.users.edit', $account) }}"
                           class="btn btn-outline-secondary btn-sm">Ubah</a>
                        @if (! $isSelf && ! $isLastSuperAdmin)
                           <form method="post" action="{{ route('admin.users.destroy', $account) }}" class="d-inline"
                              data-confirm="Hapus pengguna ini?">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                           </form>
                        @endif
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">Belum ada data pengguna.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
   </div>
@endsection
