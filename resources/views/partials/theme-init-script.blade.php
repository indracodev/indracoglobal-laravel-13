@use('App\Support\SiteData')
@php
   $defaultSiteTheme = SiteData::defaultTheme();
@endphp
<script>
   (function () {
      'use strict';
      const defaultTheme = @json($defaultSiteTheme);
      document.documentElement.setAttribute('data-default-theme', defaultTheme);
      try {
         const raw = localStorage.getItem('app-theme');
         const active = (raw === 'light' || raw === 'dark' || raw === 'auto') ? raw : defaultTheme;
         const resolved = active === 'auto'
            ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : active;
         document.documentElement.setAttribute('data-bs-theme', resolved);
      } catch (_) {
         const resolved = defaultTheme === 'auto'
            ? (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : (defaultTheme === 'dark' ? 'dark' : 'light');
         document.documentElement.setAttribute('data-bs-theme', resolved);
      }
   })();
</script>
