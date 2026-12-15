@use('App\Support\SiteData')
@php
   $adminTitle = SiteData::setting('admin_title');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="robots" content="noindex, nofollow">
   <title>
      @hasSection('title')
         @yield('title') | {{ $adminTitle }}@else{{ $adminTitle }}
      @endif
   </title>
   @include('partials.theme-init-script')
   <script>
      (function () {
         'use strict';
         try {
            const raw = localStorage.getItem('admin-font-scale') || 'md';
            const scale = (raw === 'sm' || raw === 'md' || raw === 'lg') ? raw : 'md';
            document.documentElement.setAttribute('data-admin-font', scale);
         } catch (_) {
            document.documentElement.setAttribute('data-admin-font', 'md');
         }
      })();
   </script>
   <link rel="shortcut icon" href="{{ asset('assets/images/icon-indraco.ico') }}" type="image/x-icon">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
   @stack('styles')
</head>

<body class="bg-body-tertiary">
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">Langsung ke konten
      utama</a>

   <div class="admin-wrapper d-flex">
      @include('admin.partials.admin-sidebar')

      <div class="admin-main d-flex flex-column min-vh-100">
         @include('admin.partials.admin-header')
         @include('admin.partials.admin-breadcrumb')

         <main id="main-content" class="flex-grow-1 px-3 px-lg-4 pt-2 pt-lg-3 pb-4" tabindex="-1">
            @yield('content')
         </main>

         @include('admin.partials.admin-footer')
      </div>
   </div>

   <script src="{{ asset('assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ asset('assets/js/theme-switcher.js') }}"></script>
   <script src="{{ asset('assets/js/admin.js') }}"></script>
   <script src="{{ asset('assets/js/rich-editor.js') }}"></script>
   @stack('scripts')
</body>

</html>
