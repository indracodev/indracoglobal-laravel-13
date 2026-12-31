@extends('layouts.admin')

@php $isEdit = $user->exists; @endphp

@section('title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page-title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1>
      <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="name" class="form-label">Nama Lengkap*</label>
                  <input type="text" id="name" name="name"
                     class="form-control @error('name') is-invalid @enderror"
                     value="{{ old('name', $user->name) }}" required maxlength="120"
                     @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                  @error('name')
                     <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-md-6">
                  <label for="email" class="form-label">Surel*</label>
                  <input type="email" id="email" name="email"
                     class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email', $user->email) }}" required maxlength="255"
                     @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                  @error('email')
                     <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="password" class="form-label">
                     Kata Sandi{{ $isEdit ? ' (Opsional)' : '*' }}
                  </label>
                  <input type="password" id="password" name="password"
                     class="form-control @error('password') is-invalid @enderror"
                     autocomplete="new-password" @if (! $isEdit) required @endif minlength="8"
                     aria-describedby="password-help @error('password') password-error @enderror"
                     @error('password') aria-invalid="true" @enderror>
                  @error('password')
                     <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <div id="password-help" class="form-text">
                     {{ $isEdit ? 'Kosongkan bila tidak ingin mengubah kata sandi pengguna ini.' : 'Minimal 8 karakter.' }}
                  </div>
               </div>
               <div class="col-md-6">
                  <label for="password_confirmation" class="form-label">
                     Konfirmasi Kata Sandi{{ $isEdit ? ' (Opsional)' : '*' }}
                  </label>
                  <input type="password" id="password_confirmation" name="password_confirmation"
                     class="form-control" autocomplete="new-password" @if (! $isEdit) required @endif minlength="8">
               </div>
            </div>

            @php
               $selectedRole = old('role', $user->resolvedRole());
            @endphp
            <div class="row g-3 mb-4">
               <div class="col-md-6">
                  <label for="role" class="form-label">Peran Akses*</label>
                  @if ($isSelf)
                     <input type="hidden" name="role" value="{{ \App\Models\User::ROLE_SUPERADMIN }}">
                     <select id="role" class="form-select" disabled aria-describedby="role-help">
                        <option selected>Superadmin — Akses penuh seluruh sistem</option>
                     </select>
                     <div id="role-help" class="form-text">
                        Peran Superadmin pada akun Anda sendiri tidak dapat diturunkan.
                     </div>
                  @else
                     <select id="role" name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required aria-describedby="role-help @error('role') role-error @enderror"
                        @error('role') aria-invalid="true" @enderror>
                        <option value="{{ \App\Models\User::ROLE_SUPERADMIN }}"
                           @selected($selectedRole === \App\Models\User::ROLE_SUPERADMIN)>
                           Superadmin — Seluruh fitur, akun, pengaturan situs &amp; log
                        </option>
                        <option value="{{ \App\Models\User::ROLE_ADMIN }}"
                           @selected($selectedRole === \App\Models\User::ROLE_ADMIN)>
                           Admin PIC — Seluruh konten &amp; aplikasi (tanpa akun/pengaturan/log)
                        </option>
                        <option value="{{ \App\Models\User::ROLE_VCARD_ADMIN }}"
                           @selected($selectedRole === \App\Models\User::ROLE_VCARD_ADMIN)>
                           Admin vCard — Khusus kelola vCard &amp; profil sendiri
                        </option>
                        <option value="{{ \App\Models\User::ROLE_NONE }}"
                           @selected($selectedRole === \App\Models\User::ROLE_NONE)>
                           Nonaktif — Tidak dapat masuk panel admin
                        </option>
                     </select>
                     @error('role')
                        <div id="role-error" class="invalid-feedback">{{ $message }}</div>
                     @enderror
                     <div id="role-help" class="form-text">
                        Pilih <strong>Admin PIC</strong> untuk pengelola konten (MARKOM/Owner) atau <strong>Admin vCard</strong> untuk PIC kartu nama karyawan (HCS).
                     </div>
                  @endif
               </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
