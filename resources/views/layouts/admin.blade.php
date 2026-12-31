@use('App\Support\SiteData')
@php
   $adminTitle = SiteData::setting('admin_title');
   $idleTimeoutMinutes = SiteData::adminIdleTimeoutMinutes();
   $faviconUrl = SiteData::brandingUrl('site_favicon');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="robots" content="noindex, nofollow">
   <meta name="csrf-token" content="{{ csrf_token() }}">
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

            if (localStorage.getItem('admin-sidebar-collapsed') === 'true') {
               document.documentElement.setAttribute('data-admin-sidebar', 'collapsed');
            }
         } catch (_) {
            document.documentElement.setAttribute('data-admin-font', 'md');
         }
      })();
   </script>
   <link rel="icon" href="{{ $faviconUrl }}" type="{{ SiteData::faviconMimeType($faviconUrl) }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/admin.css') }}">
   @stack('styles')
</head>

<body class="admin-body"
   @if ($idleTimeoutMinutes > 0)
      data-idle-timeout-minutes="{{ $idleTimeoutMinutes }}"
      data-idle-ping-url="{{ route('admin.session.ping') }}"
      data-idle-logout-url="{{ route('logout') }}"
      data-idle-login-url="{{ route('login') }}"
   @endif>
   @include('partials.page-progress')
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">Langsung ke konten
      utama</a>

   <div class="admin-wrapper d-flex">
      @include('admin.partials.admin-sidebar')

      <div class="admin-main d-flex flex-column min-vh-100">
         @include('admin.partials.admin-header')
         @include('admin.partials.admin-breadcrumb')

         <main id="main-content" class="flex-grow-1 px-3 px-lg-4 pt-3 pb-4" tabindex="-1">
            @yield('content')
         </main>

         @include('admin.partials.admin-footer')
      </div>
   </div>

   @if ($idleTimeoutMinutes > 0)
      <div class="modal fade" id="adminIdleWarningModal" tabindex="-1" data-bs-backdrop="static"
         data-bs-keyboard="false" aria-labelledby="adminIdleWarningTitle" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
               <div class="modal-header py-2">
                  <h2 class="modal-title h6 fw-semibold mb-0" id="adminIdleWarningTitle">Sesi Hampir Berakhir</h2>
               </div>
               <div class="modal-body small">
                  <p class="mb-0">
                     Tidak ada aktivitas terdeteksi. Demi keamanan, sesi admin akan ditutup otomatis dalam
                     <strong id="adminIdleCountdown">60</strong> detik.
                  </p>
               </div>
               <div class="modal-footer py-2">
                  <button type="button" id="adminIdleLogoutNowBtn" class="btn btn-outline-danger btn-sm">Keluar</button>
                  <button type="button" id="adminIdleStayBtn" class="btn btn-primary btn-sm">Lanjutkan Sesi</button>
               </div>
            </div>
         </div>
      </div>
   @endif

   @if (auth()->user()?->isFullAdmin())
      @include('admin.partials.media-library-modal')
   @endif

   @include('admin.partials.confirm-modal')

   <div class="toast-container position-fixed bottom-0 end-0 p-3 admin-toast-container"
      id="adminToastContainer" aria-live="polite" aria-atomic="true"></div>

   <script src="{{ asset('assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/theme-switcher.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/admin.js') }}"></script>
   @stack('scripts')
</body>

</html>
