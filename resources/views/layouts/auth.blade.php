<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>@hasSection('title')@yield('title') | {{ config('company.name') }}@else{{ config('company.name') }}@endif</title>
   @include('partials.theme-init-script')
   <link rel="shortcut icon" href="{{ asset('template/assets/images/icon-indraco.ico') }}" type="image/x-icon">
   <link rel="stylesheet" href="{{ asset('template/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/css/auth.css') }}">
   @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">Langsung ke konten
      utama</a>

   <header class="py-3">
      <div class="container d-flex align-items-center justify-content-between">
         <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center"
            aria-label="Kembali ke beranda INDRACO">
            <img src="{{ asset('template/assets/images/logo-indraco.png') }}"
               data-img-theme-light="{{ asset('template/assets/images/logo-indraco.png') }}"
               data-img-theme-dark="{{ asset('template/assets/images/logo-indraco-invert.png') }}" alt="Logo INDRACO"
               class="h-auto" style="max-width: 140px;">
         </a>
         <x-theme-toggle />
      </div>
   </header>

   <main id="main-content" class="flex-grow-1 d-flex align-items-center justify-content-center px-3 py-4" tabindex="-1">
      <div class="auth-card">
         @yield('content')
      </div>
   </main>

   <footer class="py-3 text-center text-body-secondary small">
      <div class="container">
         &copy; {{ config('company.year') }} {{ config('company.name') }}
      </div>
   </footer>

   <script src="{{ asset('template/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ asset('template/assets/js/theme-switcher.js') }}"></script>
   @stack('scripts')
</body>

</html>
