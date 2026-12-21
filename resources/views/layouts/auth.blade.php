@use('App\Support\SiteData')
@php
   $siteName = SiteData::setting('app_name');
   $faviconUrl = SiteData::brandingUrl('site_favicon');
   $logoLight = SiteData::brandingUrl('logo_main_light');
   $logoDark = SiteData::brandingUrl('logo_main_dark');
   $authBgUrl = SiteData::brandingIsCustom('auth_bg_image') ? SiteData::brandingUrl('auth_bg_image') : null;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="robots" content="noindex, nofollow">
   <title>@hasSection('title')@yield('title') | {{ $siteName }}@else{{ $siteName }}@endif</title>
   @include('partials.theme-init-script')
   <link rel="icon" href="{{ $faviconUrl }}" type="{{ SiteData::faviconMimeType($faviconUrl) }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/auth.css') }}">
   @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100"
   @if ($authBgUrl !== null) style="--auth-bg-image: url('{{ e($authBgUrl) }}');" @endif>
   @include('partials.page-progress')
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">Langsung ke konten
      utama</a>

   <header class="py-3">
      <div class="container d-flex align-items-center justify-content-between">
         <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center"
            aria-label="Kembali ke beranda INDRACO">
            <img src="{{ $logoLight }}"
               data-img-theme-light="{{ $logoLight }}"
               data-img-theme-dark="{{ $logoDark }}" alt="Logo {{ $siteName }}"
               class="h-auto" style="max-width: 140px;">
         </a>
         <x-theme-control />
      </div>
   </header>

   <main id="main-content" class="flex-grow-1 d-flex align-items-center justify-content-center px-3 py-4"
      tabindex="-1">
      <div class="auth-card">
         @yield('content')
      </div>
   </main>

   <footer class="py-3 text-center text-body-secondary small">
      <div class="container">
         &copy; {{ SiteData::setting('copyright_year') }} {{ $siteName }}
      </div>
   </footer>

   <script src="{{ asset('assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/theme-switcher.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/auth.js') }}"></script>
   @stack('scripts')
</body>

</html>
