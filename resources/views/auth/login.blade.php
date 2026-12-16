@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
   <div class="card shadow-sm">
      <div class="card-body p-4">
         <h1 class="h4 fw-semibold mb-1">Masuk</h1>
         <p class="text-body-secondary small mb-4">Gunakan akun Anda untuk mengakses dasbor.</p>

         @if (session('status'))
            <div class="alert alert-warning small py-2 mb-3" role="status">
               {{ session('status') }}
            </div>
         @endif

         <form id="loginForm" method="post" action="{{ route('login.store') }}" class="needs-validation" novalidate>
            @csrf
            <div class="mb-3">
               <label for="loginEmail" class="form-label">Surel</label>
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

            <div class="mb-3">
               <label for="loginPassword" class="form-label">Kata Sandi</label>
               <div class="input-group has-validation">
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

            <button type="submit" class="btn btn-primary w-100">Masuk</button>
         </form>
      </div>
   </div>

   <p class="text-center small text-body-secondary mt-3 mb-0">
      Kembali ke <a href="{{ route('home') }}" class="text-decoration-none">Beranda</a>
   </p>
@endsection

@push('scripts')
   <script>
      (function () {
         'use strict';

         const form = document.getElementById('loginForm');
         const passwordInput = document.getElementById('loginPassword');
         const toggleBtn = document.getElementById('togglePasswordBtn');

         if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function () {
               const isHidden = passwordInput.type === 'password';
               passwordInput.type = isHidden ? 'text' : 'password';
               toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
               toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

               const icon = toggleBtn.querySelector('i');
               if (icon) {
                  icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
               }
            });
         }

         if (form) {
            form.addEventListener('submit', function (event) {
               if (!form.checkValidity()) {
                  event.preventDefault();
                  event.stopPropagation();
               }
               form.classList.add('was-validated');
            });
         }
      })();
   </script>
@endpush
