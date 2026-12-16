@use('App\Support\SiteData')

@props([
    'variant' => 'public',
])

@php
   $controlStyle = SiteData::themeControlStyle();
@endphp

@if ($controlStyle === 'dropdown')
   @if ($variant === 'admin')
      <x-theme-switcher :show-label="true"
         button-class="btn rounded-0 border-0 shadow-none btn-sm dropdown-toggle d-inline-flex align-items-center gap-1" />
   @else
      <x-theme-switcher :show-label="false"
         button-class="nav-link border-0 bg-transparent p-0 dropdown-toggle d-inline-flex align-items-center gap-1" />
   @endif
@else
   @if ($variant === 'admin')
      <x-theme-toggle button-class="btn rounded-0 border-0 shadow-none btn-sm d-inline-flex align-items-center gap-1" />
   @else
      <x-theme-toggle />
   @endif
@endif
