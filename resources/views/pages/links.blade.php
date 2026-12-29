@use('App\Support\Nav')
@use('App\Support\SiteData')

@php
   $siteName = SiteData::setting('app_name');
   $cmsPage = SiteData::page('links');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.links.title');
   $fullTitle = $pageTitle !== '' ? $pageTitle . ' | ' . $siteName : $siteName;
   $metaDescription =
       $cmsPage?->translated('meta_description') ?:
       __('ui.links.meta_description') ?:
       SiteData::setting('seo_default_description') ?:
       __('ui.seo.default_description');
   $canonicalUrl = Nav::canonicalUrl();
   $ogImage = SiteData::brandingUrl('seo_og_image');
   $faviconUrl = SiteData::brandingUrl('site_favicon');
   $logoLight = SiteData::brandingUrl('logo_main_light');
   $logoDark = SiteData::brandingUrl('logo_main_dark');
   $googleSiteVerification = SiteData::googleSiteVerification();
   $googleAnalyticsId = SiteData::googleAnalyticsId();
   $ogLocale = app()->getLocale() === 'en' ? 'en_US' : 'id_ID';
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
   <meta property="og:type" content="website">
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
   @include('partials.theme-init-script')
   <link rel="icon" href="{{ $faviconUrl }}" type="{{ SiteData::faviconMimeType($faviconUrl) }}">
   @if ($googleAnalyticsId !== null)
      <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleAnalyticsId }}"></script>
      <script>
         window.dataLayer = window.dataLayer || [];

         function gtag() {
            dataLayer.push(arguments);
         }
         gtag('js', new Date());
         gtag('config', @json($googleAnalyticsId));
      </script>
   @endif
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/indraco.css') }}">
   <style>
      body.links-page {
         height: 100dvh;
         min-height: 100dvh;
      }

      .container {
         width: 100%;
         max-width: 480px;
      }

      .links-list {
         & .nav-item {
            transition: background-color .3s ease;
            background-color: transparent;

            &:hover {
               background-color: var(--bs-tertiary-bg);
            }
         }

         & svg {
            width: 1.75em !important;
            height: 1.75em !important;
         }

         & i.bi {
            font-size: 1.75em;
            line-height: 1;
         }
      }

      .sosmed svg {
         width: 1.5em !important;
         height: 1.5em !important;
      }

      @media (prefers-reduced-motion: reduce) {
         .links-list .nav-item {
            transition: none;
         }
      }
   </style>
</head>

<body class="links-page d-flex flex-column overflow-hidden bg-body">
   @include('partials.page-progress')
   <a href="#main-content"
      class="skip-link visually-hidden-focusable btn btn-primary btn-sm">{{ __('ui.skip_to_content') }}</a>

   <header class="py-3 py-md-5">
      <div class="container d-flex align-items-center justify-content-center">
         <a href="{{ route('links', ['locale' => app()->getLocale()]) }}" class="text-decoration-none d-inline-flex align-items-center"
            aria-label="{{ __('ui.links.heading') }}">
            <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
               data-img-theme-dark="{{ $logoDark }}" alt="Logo {{ $siteName }}" class="h-auto"
               style="max-width: 140px;">
         </a>
      </div>
   </header>

   <main id="main-content" class="flex-grow-1 overflow-y-auto" tabindex="-1">
      <h1 class="visually-hidden">{{ __('ui.links.heading') }}</h1>

      <nav aria-label="{{ __('ui.links.nav_label') }}">
         <ul class="nav flex-column links-list">
            @forelse ($links as $link)
               <li class="nav-item">
                  <div class="container">
                     <a href="{{ route('links.redirect', ['locale' => app()->getLocale(), 'siteLink' => $link]) }}"
                        @if ($link->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover py-3 d-flex align-items-center gap-3">
                        <div class="flex-grow-1">{{ $link->title }}</div>
                        <div class="d-inline-flex align-items-center">
                           <x-link-icon :icon="$link->icon" />
                        </div>
                     </a>
                  </div>
               </li>
            @empty
               <li class="py-5 text-center text-body-secondary">
                  <div class="container">{{ __('ui.links.empty') }}</div>
               </li>
            @endforelse
         </ul>
      </nav>
   </main>

   <footer class="py-3 text-center text-body-secondary border-top">
      <div class="container">
         <div class="row row-gap-4 align-items-center">
            <div class="col">
               <div class="sosmed">
                  <x-sosmed />
               </div>
            </div>
            <div class="col-auto">
               <div class="small">
                  <span aria-hidden="true">&#x1F1EE;&#x1F1E9;</span> INDONESIA
               </div>
            </div>
            <div class="col-12">
               <div class="small">
                  &copy; {{ SiteData::setting('copyright_year') }} {{ $siteName }}
               </div>
            </div>
         </div>
      </div>
   </footer>

   <script src="{{ asset('assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/theme-switcher.js') }}"></script>
</body>

</html>
