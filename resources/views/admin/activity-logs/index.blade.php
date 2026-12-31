@extends('layouts.admin')

@use('App\Models\User')

@php
   $hasActiveFilter = $filters['q'] !== ''
       || $filters['user_id'] !== null
       || $filters['role'] !== ''
       || $filters['action'] !== ''
       || (int) $perPage !== (int) $defaultPerPage;

   $exportParams = array_filter([
       'q' => $filters['q'] !== '' ? $filters['q'] : null,
       'user_id' => $filters['user_id'],
       'role' => $filters['role'] !== '' ? $filters['role'] : null,
       'action' => $filters['action'] !== '' ? $filters['action'] : null,
   ], static fn (mixed $v): bool => $v !== null);
@endphp

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-clock-history"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">Log Aktivitas Pengguna</h1>
            <p class="text-body-secondary small mb-0">
               Rekaman audit otomatis seluruh aktivitas masuk, keluar, dan perubahan data oleh seluruh akun admin.
            </p>
         </div>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         @if ($stats['prunable'] > 0)
            <form method="post" action="{{ route('admin.activity-logs.prune') }}" class="d-inline"
               data-confirm="Hapus permanen {{ number_format($stats['prunable']) }} catatan log yang lebih lama dari {{ $retentionDays }} hari?">
               @csrf
               @method('DELETE')
               <button type="submit" class="btn btn-outline-danger btn-sm">
                  <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Bersihkan &gt; {{ $retentionDays }} Hari ({{ number_format($stats['prunable']) }})
               </button>
            </form>
         @endif
         <a href="{{ route('admin.activity-logs.export', $exportParams) }}" class="btn btn-outline-secondary btn-sm"
            data-live-filter-export>
            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i> Ekspor CSV
         </a>
      </div>
   </div>

   {{-- Ringkasan Singkat --}}
   <div class="row g-3 mb-4">
      <div class="col-sm-4">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Total Catatan Log</div>
                  <div class="admin-quick-number">{{ number_format($stats['total']) }}</div>
               </div>
               <span class="admin-icon-badge admin-tone-blue" aria-hidden="true">
                  <i class="bi bi-journal-text"></i>
               </span>
            </div>
         </div>
      </div>
      <div class="col-sm-4">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Aktivitas Hari Ini</div>
                  <div class="admin-quick-number text-success">{{ number_format($stats['today']) }}</div>
               </div>
               <span class="admin-icon-badge admin-tone-green" aria-hidden="true">
                  <i class="bi bi-activity"></i>
               </span>
            </div>
         </div>
      </div>
      <div class="col-sm-4">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Gagal Masuk (7 Hari)</div>
                  <div class="admin-quick-number {{ $stats['failed_logins_7d'] > 0 ? 'text-danger' : '' }}">
                     {{ number_format($stats['failed_logins_7d']) }}
                  </div>
               </div>
               <span class="admin-icon-badge {{ $stats['failed_logins_7d'] > 0 ? 'admin-tone-rose' : 'admin-tone-amber' }}" aria-hidden="true">
                  <i class="bi bi-shield-exclamation"></i>
               </span>
            </div>
         </div>
      </div>
   </div>

   {{-- Filter Instan --}}
   <form method="get" action="{{ route('admin.activity-logs.index') }}" class="row g-2 align-items-end mb-3"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-3">
         <label for="log_filter_q" class="form-label small text-body-secondary mb-1">Cari Keterangan / IP</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="log_filter_q" name="q" class="form-control"
               value="{{ $filters['q'] }}" placeholder="Nama, modul, keterangan, atau IP...">
         </div>
      </div>
      <div class="col-6 col-lg-2">
         <label for="log_filter_user" class="form-label small text-body-secondary mb-1">Pengguna</label>
         <select id="log_filter_user" name="user_id" class="form-select form-select-sm">
            <option value="">Semua Pengguna</option>
            @foreach ($users as $u)
               <option value="{{ $u->id }}" @selected($filters['user_id'] === $u->id)>{{ $u->name }}</option>
            @endforeach
         </select>
      </div>
      <div class="col-6 col-lg-2">
         <label for="log_filter_role" class="form-label small text-body-secondary mb-1">Peran</label>
         <select id="log_filter_role" name="role" class="form-select form-select-sm">
            <option value="">Semua Peran</option>
            <option value="{{ User::ROLE_SUPERADMIN }}" @selected($filters['role'] === User::ROLE_SUPERADMIN)>Superadmin</option>
            <option value="{{ User::ROLE_ADMIN }}" @selected($filters['role'] === User::ROLE_ADMIN)>Admin PIC</option>
            <option value="{{ User::ROLE_VCARD_ADMIN }}" @selected($filters['role'] === User::ROLE_VCARD_ADMIN)>Admin vCard</option>
            <option value="{{ User::ROLE_NONE }}" @selected($filters['role'] === User::ROLE_NONE)>Tamu / Nonaktif</option>
         </select>
      </div>
      <div class="col-6 col-lg-2">
         <label for="log_filter_action" class="form-label small text-body-secondary mb-1">Aksi</label>
         <select id="log_filter_action" name="action" class="form-select form-select-sm">
            <option value="">Semua Aksi</option>
            @foreach ($actionLabels as $key => $label)
               <option value="{{ $key }}" @selected($filters['action'] === $key)>{{ $label }}</option>
            @endforeach
         </select>
      </div>
      <div class="col-6 col-lg-auto">
         <label for="log_filter_per_page" class="form-label small text-body-secondary mb-1">Tampil</label>
         <select id="log_filter_per_page" name="per_page" class="form-select form-select-sm">
            @foreach ($perPageOptions as $opt)
               <option value="{{ $opt }}" @selected((int) $perPage === $opt)>{{ $opt }} baris</option>
            @endforeach
         </select>
      </div>
      <div class="col-auto d-flex align-items-center gap-1" data-live-filter-actions>
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if ($hasActiveFilter)
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm" data-live-filter-results>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar log aktivitas pengguna panel admin</caption>
            <thead>
               <tr>
                  <th scope="col">Waktu</th>
                  <th scope="col">Pengguna</th>
                  <th scope="col">Aksi</th>
                  <th scope="col">Modul &amp; Keterangan</th>
                  <th scope="col" class="text-end">IP / Metode</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($logs as $log)
                  <tr>
                     <td class="small text-nowrap text-body-secondary">
                        <div class="fw-medium text-body">{{ $log->created_at?->format('d/m/Y') ?? '—' }}</div>
                        <div>{{ $log->created_at?->format('H:i:s') ?? '' }}</div>
                     </td>
                     <td>
                        <div class="fw-medium d-flex flex-wrap align-items-center gap-1">
                           <span>{{ $log->user_name }}</span>
                           <x-admin.badge :tone="$log->roleBadgeTone()">{{ $log->roleLabel() }}</x-admin.badge>
                        </div>
                        @if ($log->user_email)
                           <div class="small text-body-secondary">{{ $log->user_email }}</div>
                        @endif
                     </td>
                     <td class="text-nowrap">
                        <x-admin.badge :tone="$log->actionBadgeTone()">{{ $log->actionLabel() }}</x-admin.badge>
                     </td>
                     <td>
                        <div class="fw-medium">{{ $log->module }}</div>
                        <div class="small text-body-secondary">{{ $log->description }}</div>
                     </td>
                     <td class="text-end small text-nowrap text-body-secondary">
                        <div><code>{{ $log->method }}</code></div>
                        <div>{{ $log->ip_address ?: '—' }}</div>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="5" class="text-center text-body-secondary py-4">
                        Belum ada catatan log aktivitas yang cocok dengan filter ini.
                     </td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($logs->hasPages())
         <div class="card-footer bg-body">
            {{ $logs->links() }}
         </div>
      @endif
   </div>
@endsection
