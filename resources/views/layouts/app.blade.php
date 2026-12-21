@use('App\Support\Nav')
@use('App\Support\SiteData')
@php
   $siteName = SiteData::setting('app_name');
   $rawTitle = trim($__env->yieldContent('title'));
   $fullTitle = $rawTitle !== '' ? $rawTitle . ' | ' . $siteName : $siteName;
   $metaDescription = trim($__env->yieldContent('meta_description'))
       ?: SiteData::setting('seo_default_description')
       ?: __('ui.seo.default_description');
   $canonicalUrl = Nav::canonicalUrl();
   $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
   $ogImage = trim($__env->yieldContent('og_image')) ?: SiteData::brandingUrl('seo_og_image');
   $faviconUrl = SiteData::brandingUrl('site_favicon');
   $googleSiteVerification = SiteData::googleSiteVerification();
   $googleAnalyticsId = SiteData::googleAnalyticsId();
   $ogLocale = app()->getLocale() === 'en' ? 'en_US' : 'id_ID';
   $organizationJsonLd = json_encode(
       [
           '@context' => 'https://schema.org',
           '@type' => 'Organization',
           'name' => SiteData::setting('company_name') ?: $siteName,
           'url' => rtrim((string) config('app.url'), '/'),
           'logo' => SiteData::brandingUrl('logo_main_light'),
           'email' => SiteData::setting('email') ?: null,
           'telephone' => SiteData::setting('phone') ?: null,
       ],
       JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT,
   );
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $fullTitle }}</title>
   <meta name="description" content="{{ $metaDescription }}">
   <link rel="canonical" href="{{ $canonicalUrl }}">
   <link rel="alternate" hreflang="id" href="{{ Nav::localeUrl('id') }}">
   <link rel="alternate" hreflang="en" href="{{ Nav::localeUrl('en') }}">
   <link rel="alternate" hreflang="x-default" href="{{ Nav::localeUrl('id') }}">
   <meta property="og:type" content="{{ $ogType }}">
   <meta property="og:site_name" content="{{ $siteName }}">
   <meta property="og:locale" content="{{ $ogLocale }}">
   <meta property="og:title" content="{{ $fullTitle }}">
   <meta property="og:description" content="{{ $metaDescription }}">
   <meta property="og:url" content="{{ $canonicalUrl }}">
   <meta property="og:image" content="{{ $ogImage }}">
   <meta name="twitter:card" content="summary_large_image">
   <meta name="twitter:title" content="{{ $fullTitle }}">
   <meta name="twitter:description" content="{{ $metaDescription }}">
   <meta name="twitter:image" content="{{ $ogImage }}">
   @if ($googleSiteVerification !== null)
      <meta name="google-site-verification" content="{{ $googleSiteVerification }}">
   @endif
   @if ($organizationJsonLd !== false)
      <script type="application/ld+json">{!! $organizationJsonLd !!}</script>
   @endif
   @stack('structured_data')
   @include('partials.theme-init-script')
   <link rel="icon" href="{{ $faviconUrl }}" type="{{ SiteData::faviconMimeType($faviconUrl) }}">
   @if ($googleAnalyticsId !== null)
      <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleAnalyticsId }}"></script>
      <script>
         window.dataLayer = window.dataLayer || [];
         function gtag(){dataLayer.push(arguments);}
         gtag('js', new Date());
         gtag('config', @json($googleAnalyticsId));
      </script>
   @endif
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/app.css') }}">
   @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100 bg-body">
   @include('partials.page-progress')
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">{{ __('ui.skip_to_content') }}</a>

   @include('partials.app-header')
   <main id="main-content" class="flex-grow-1" tabindex="-1">
      @yield('content')
   </main>
   @include('partials.app-footer')
   @include('partials.app-sidebar-mobile')
   @include('partials.app-modal-search')

   <script src="{{ asset('assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/theme-switcher.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/app.js') }}"></script>
   @stack('scripts')
</body>

</html>
