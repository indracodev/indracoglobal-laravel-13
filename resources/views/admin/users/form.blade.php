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

            <div class="form-check mb-4">
               @if ($isSelf)
                  <input type="hidden" name="is_admin" value="1">
                  <input type="checkbox" class="form-check-input" id="is_admin" checked disabled>
                  <label for="is_admin" class="form-check-label">Hak Akses Panel Admin (akun Anda sendiri tidak dapat dinonaktifkan)</label>
               @else
                  <input type="hidden" name="is_admin" value="0">
                  <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="1"
                     @checked(old('is_admin', $user->is_admin))>
                  <label for="is_admin" class="form-check-label">Berikan Hak Akses Panel Admin</label>
               @endif
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
