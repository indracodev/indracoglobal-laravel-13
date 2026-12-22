@use('App\Support\SiteData')
@php
   $pathInfo = ltrim((string) request()->getPathInfo(), '/');
   $isEn = $pathInfo === 'en' || str_starts_with($pathInfo, 'en/') || app()->getLocale() === 'en';
   $errLocale = $isEn ? 'en' : 'id';

   $siteName = (string) config('company.name', 'INDRACO');
   $copyrightYear = (string) config('company.year', date('Y'));
   $faviconUrl = asset('assets/images/icon-indraco.ico');
   $faviconMime = 'image/x-icon';
   $logoLight = asset('assets/images/logo-indraco.png');
   $logoDark = asset('assets/images/logo-indraco-invert.png');
   $authBgUrl = null;
   $homeUrl = url('/'.$errLocale);

   try {
      $siteName = SiteData::setting('app_name') ?: $siteName;
      $copyrightYear = SiteData::setting('copyright_year') ?: $copyrightYear;
      $faviconUrl = SiteData::brandingUrl('site_favicon') ?: $faviconUrl;
      $faviconMime = SiteData::faviconMimeType($faviconUrl);
      $logoLight = SiteData::brandingUrl('logo_main_light') ?: $logoLight;
      $logoDark = SiteData::brandingUrl('logo_main_dark') ?: $logoDark;
      $authBgUrl = SiteData::brandingIsCustom('auth_bg_image') ? SiteData::brandingUrl('auth_bg_image') : null;
      $homeUrl = route('home', ['locale' => $errLocale]);
   } catch (\Throwable) {
      // Fallback statis tetap dipakai bila terjadi gangguan basis data (mis. error 500/503)
   }

   $statusCode = trim($__env->yieldContent('code')) ?: '500';
   $heading = trim($__env->yieldContent('heading')) ?: ($isEn ? 'Something Went Wrong' : 'Terjadi Kesalahan');
   $description = trim($__env->yieldContent('description')) ?: ($isEn ? 'Please try again in a moment.' : 'Silakan coba kembali beberapa saat lagi.');
   $icon = trim($__env->yieldContent('icon')) ?: 'bi-exclamation-triangle';
   $tone = trim($__env->yieldContent('tone')) ?: 'warning';
   $showReload = trim($__env->yieldContent('show_reload')) === '1';

   $badgeClass = match ($tone) {
      'danger' => 'bg-danger-subtle text-danger-emphasis border-danger-subtle',
      'info' => 'bg-info-subtle text-info-emphasis border-info-subtle',
      'secondary' => 'bg-secondary-subtle text-secondary-emphasis border-secondary-subtle',
      default => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
   };
@endphp
<!DOCTYPE html>
<html lang="{{ $errLocale }}">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="robots" content="noindex, nofollow">
   <title>{{ $statusCode }} — {{ $heading }} | {{ $siteName }}</title>
   @include('partials.theme-init-script')
   <link rel="icon" href="{{ $faviconUrl }}" type="{{ $faviconMime }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/indraco.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/auth.css') }}">
</head>

<body class="d-flex flex-column min-vh-100"
   @if ($authBgUrl !== null) style="--auth-bg-image: url('{{ e($authBgUrl) }}');" @endif>
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">
      {{ $isEn ? 'Skip to main content' : 'Langsung ke konten utama' }}
   </a>

   <header class="py-3">
      <div class="container d-flex align-items-center justify-content-between">
         <a href="{{ $homeUrl }}" class="text-decoration-none d-inline-flex align-items-center"
            aria-label="{{ $isEn ? 'Back to INDRACO homepage' : 'Kembali ke beranda INDRACO' }}">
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
         <div class="card auth-login-card">
            <div class="card-body p-4 text-center">
               <div class="mb-3">
                  <span class="auth-icon-badge border {{ $badgeClass }} mx-auto"
                     style="width: 3.25rem; height: 3.25rem; font-size: 1.45rem;" aria-hidden="true">
                     <i class="bi {{ $icon }}"></i>
                  </span>
               </div>

               <div class="display-5 fw-bold lh-1 mb-2">{{ $statusCode }}</div>
               <h1 class="h5 fw-semibold mb-2">{{ $heading }}</h1>
               <p class="text-body-secondary small mb-4">{{ $description }}</p>

               <div class="d-grid gap-2">
                  @if ($showReload)
                     <a href="{{ url()->full() }}" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>{{ $isEn ? 'Try Again' : 'Muat Ulang Halaman' }}
                     </a>
                     <a href="{{ $homeUrl }}" class="btn btn-outline-secondary">
                        <i class="bi bi-house me-1" aria-hidden="true"></i>{{ $isEn ? 'Back to Home' : 'Kembali ke Beranda' }}
                     </a>
                  @else
                     <a href="{{ $homeUrl }}" class="btn btn-primary">
                        <i class="bi bi-house me-1" aria-hidden="true"></i>{{ $isEn ? 'Back to Home' : 'Kembali ke Beranda' }}
                     </a>
                  @endif
               </div>
            </div>
         </div>
      </div>
   </main>

   <footer class="py-3 text-center text-body-secondary small">
      <div class="container">
         &copy; {{ $copyrightYear }} {{ $siteName }}
      </div>
   </footer>

   <script src="{{ asset('assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
   <script src="{{ SiteData::assetUrl('assets/js/theme-switcher.js') }}"></script>
</body>

</html>
