@use('App\Support\Nav')
@use('App\Support\SiteData')
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>
      @hasSection('title')
         @yield('title') | {{ SiteData::setting('app_name') }}@else{{ SiteData::setting('app_name') }}
      @endif
   </title>
   @hasSection('meta_description')
      <meta name="description" content="@yield('meta_description')">
   @endif
   <link rel="alternate" hreflang="id" href="{{ Nav::localeUrl('id') }}">
   <link rel="alternate" hreflang="en" href="{{ Nav::localeUrl('en') }}">
   <link rel="alternate" hreflang="x-default" href="{{ Nav::localeUrl('id') }}">
   @include('partials.theme-init-script')
   <link rel="shortcut icon" href="{{ asset('template/assets/images/icon-indraco.ico') }}" type="image/x-icon">
   <link rel="stylesheet" href="{{ asset('template/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ asset('template/assets/css/app.css') }}">
   @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100 bg-body">
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">{{ __('ui.skip_to_content') }}</a>

   @include('partials.app-header')
   <main id="main-content" class="flex-grow-1" tabindex="-1">
      @yield('content')
   </main>
   @include('partials.app-footer')
   @include('partials.app-sidebar-mobile')
   @include('partials.app-modal-search')

   <script src="{{ asset('template/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ asset('template/assets/js/theme-switcher.js') }}"></script>
   <script src="{{ asset('assets/js/app.js') }}"></script>
   @stack('scripts')
</body>

</html>
