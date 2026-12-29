@extends('layouts.admin')

@section('title', 'Profil & Kata Sandi')
@section('page-title', 'Profil & Kata Sandi')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex align-items-center gap-3 mb-4">
      <span class="admin-hero-badge" aria-hidden="true">
         <i class="bi bi-shield-lock"></i>
      </span>
      <div>
         <h1 class="h4 fw-bold mb-0">Profil &amp; Keamanan Akun</h1>
         <p class="text-body-secondary small mb-0">Perbarui nama tampilan, alamat surel masuk, dan kata sandi akun Anda.</p>
      </div>
   </div>

   <div class="row g-4">
      <div class="col-12 col-lg-6">
         <section class="card shadow-sm h-100" aria-labelledby="profile-info-heading">
            <div class="card-header bg-body">
               <h2 id="profile-info-heading" class="h6 fw-semibold mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-person-badge text-primary" aria-hidden="true"></i>
                  <span>Informasi Akun</span>
               </h2>
            </div>
            <div class="card-body">
               <form method="post" action="{{ route('admin.profile.update') }}">
                  @csrf
                  @method('PUT')

                  <div class="mb-3">
                     <label for="profile-name" class="form-label">Nama Lengkap*</label>
                     <div class="input-group @error('name') has-validation @enderror">
                        <span class="input-group-text text-body-secondary" aria-hidden="true">
                           <i class="bi bi-person"></i>
                        </span>
                        <input type="text" id="profile-name" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required maxlength="120"
                           @error('name') aria-invalid="true" aria-describedby="profile-name-error" @enderror>
                        @error('name')
                           <div id="profile-name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>
                  </div>

                  <div class="mb-4">
                     <label for="profile-email" class="form-label">Surel*</label>
                     <div class="input-group @error('email') has-validation @enderror">
                        <span class="input-group-text text-body-secondary" aria-hidden="true">
                           <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" id="profile-email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required maxlength="255"
                           @error('email') aria-invalid="true" aria-describedby="profile-email-error" @enderror>
                        @error('email')
                           <div id="profile-email-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>
                  </div>

                  <button type="submit" class="btn btn-primary">
                     <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan Profil
                  </button>
               </form>
            </div>
         </section>
      </div>

      <div class="col-12 col-lg-6">
         <section class="card shadow-sm h-100" aria-labelledby="profile-password-heading">
            <div class="card-header bg-body">
               <h2 id="profile-password-heading" class="h6 fw-semibold mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-key text-primary" aria-hidden="true"></i>
                  <span>Ubah Kata Sandi</span>
               </h2>
            </div>
            <div class="card-body">
               <form method="post" action="{{ route('admin.profile.password') }}">
                  @csrf
                  @method('PUT')

                  <div class="mb-3">
                     <label for="current-password" class="form-label">Kata Sandi Saat Ini*</label>
                     <div class="input-group @error('current_password', 'passwordUpdate') has-validation @enderror">
                        <span class="input-group-text text-body-secondary" aria-hidden="true">
                           <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="current-password" name="current_password"
                           class="form-control @error('current_password', 'passwordUpdate') is-invalid @enderror"
                           autocomplete="current-password" required
                           @error('current_password', 'passwordUpdate') aria-invalid="true" aria-describedby="current-password-error" @enderror>
                        @error('current_password', 'passwordUpdate')
                           <div id="current-password-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>
                  </div>

                  <div class="mb-3">
                     <label for="new-password" class="form-label">Kata Sandi Baru*</label>
                     <div class="input-group @error('password', 'passwordUpdate') has-validation @enderror">
                        <span class="input-group-text text-body-secondary" aria-hidden="true">
                           <i class="bi bi-key"></i>
                        </span>
                        <input type="password" id="new-password" name="password"
                           class="form-control @error('password', 'passwordUpdate') is-invalid @enderror"
                           autocomplete="new-password" required minlength="8"
                           aria-describedby="new-password-help @error('password', 'passwordUpdate') new-password-error @enderror"
                           @error('password', 'passwordUpdate') aria-invalid="true" @enderror>
                        @error('password', 'passwordUpdate')
                           <div id="new-password-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>
                     <div id="new-password-help" class="form-text">Minimal 8 karakter. Gunakan kombinasi huruf dan angka.</div>
                  </div>

                  <div class="mb-4">
                     <label for="new-password-confirmation" class="form-label">Konfirmasi Kata Sandi Baru*</label>
                     <div class="input-group">
                        <span class="input-group-text text-body-secondary" aria-hidden="true">
                           <i class="bi bi-shield-check"></i>
                        </span>
                        <input type="password" id="new-password-confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password" required minlength="8">
                     </div>
                  </div>

                  <button type="submit" class="btn btn-primary">
                     <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Perbarui Kata Sandi
                  </button>
               </form>
            </div>
         </section>
      </div>
   </div>
@endsection
