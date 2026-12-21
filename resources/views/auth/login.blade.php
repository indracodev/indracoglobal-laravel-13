@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
   <div class="card auth-login-card">
      <div class="card-body p-4">
         <div class="d-flex align-items-center gap-3 mb-4">
            <span class="auth-icon-badge bg-primary-subtle text-primary-emphasis border border-primary-subtle"
               aria-hidden="true">
               <i class="bi bi-shield-lock"></i>
            </span>
            <div>
               <h1 class="h4 fw-semibold mb-0">Masuk</h1>
               <p class="text-body-secondary small mb-0">Gunakan akun Anda untuk mengakses dasbor.</p>
            </div>
         </div>

         @if (session('status'))
            <div class="alert alert-warning small py-2 mb-3 d-flex align-items-center gap-2" role="status">
               <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
               <span>{{ session('status') }}</span>
            </div>
         @endif

         <form id="loginForm" method="post" action="{{ route('login.store') }}" class="needs-validation" novalidate>
            @csrf
            <div class="mb-3">
               <label for="loginEmail" class="form-label">Surel</label>
               <div class="input-group has-validation">
                  <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
                     <i class="bi bi-envelope"></i>
                  </span>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" id="loginEmail"
                     name="email" value="{{ old('email') }}" placeholder="nama@contoh.com" autocomplete="email"
                     @error('email') aria-invalid="true" aria-describedby="loginEmailError" @enderror required autofocus>
                  <div id="loginEmailError" class="invalid-feedback">
                     @error('email')
                        {{ $message }}
                     @else
                        Masukkan alamat surel yang valid.
                     @enderror
                  </div>
               </div>
            </div>

            <div class="mb-3">
               <label for="loginPassword" class="form-label">Kata Sandi</label>
               <div class="input-group has-validation">
                  <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
                     <i class="bi bi-lock"></i>
                  </span>
                  <input type="password" class="form-control @error('password') is-invalid @enderror"
                     id="loginPassword" name="password" placeholder="Masukkan kata sandi"
                     autocomplete="current-password"
                     @error('password') aria-invalid="true" aria-describedby="loginPasswordError" @enderror required>
                  <button class="btn border rounded-end border-start-0" type="button" id="togglePasswordBtn"
                     aria-label="Tampilkan kata sandi" aria-pressed="false">
                     <i class="bi bi-eye" aria-hidden="true"></i>
                  </button>
                  <div id="loginPasswordError" class="invalid-feedback">
                     @error('password')
                        {{ $message }}
                     @else
                        Kata sandi wajib diisi.
                     @enderror
                  </div>
               </div>
            </div>

            <div class="form-check mb-4">
               <input class="form-check-input" type="checkbox" id="rememberMe" name="remember" value="1"
                  @checked(old('remember'))>
               <label class="form-check-label small" for="rememberMe">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
               <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Masuk
            </button>
         </form>
      </div>
   </div>

   <p class="text-center small text-body-secondary mt-3 mb-0">
      <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-1">
         <i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke Beranda
      </a>
   </p>
@endsection
