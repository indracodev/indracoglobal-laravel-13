@use('App\Support\SiteData')
@php
   $navbarLogoLight = SiteData::brandingUrl('logo_navbar_light');
   $navbarLogoDark = SiteData::brandingUrl('logo_navbar_dark');
@endphp
<nav class="navbar py-3 d-lg-none" aria-label="{{ __('ui.a11y.mobile_nav') }}">
   <div class="container d-sm-grid align-items-center gap-3" style="grid-template-columns: 1fr minmax(0, auto) 1fr;">
      <div>
         <button type="button" class="navbar-toggler rounded-0 p-0 border-0 shadow-none" data-bs-toggle="offcanvas"
            data-bs-target="#sidebar" aria-controls="sidebar" aria-label="{{ __('ui.a11y.open_nav') }}">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
         </button>
      </div>
      <div>
         <a href="{{ route('home') }}" class="navbar-brand d-flex m-0">
            <img src="{{ $navbarLogoLight }}"
               data-img-theme-light="{{ $navbarLogoLight }}"
               data-img-theme-dark="{{ $navbarLogoDark }}" alt="Logo INDRACO"
               class="w-100 h-auto" style="max-width: 210px;">
         </a>
      </div>
      <div class="d-flex gap-3 fs-5 align-items-center justify-content-end gap-md-4">
         <x-theme-control />
         <x-modal-search-toggle />
      </div>
   </div>
</nav>
