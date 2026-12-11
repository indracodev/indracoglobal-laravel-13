@use('App\Support\Nav')

<a href="{{ Nav::localeUrl('en') }}"
   class="nav-link link-body-emphasis link-opacity-50-hover {{ app()->getLocale() === 'en' ? 'active fw-semibold' : '' }}"
   lang="en" hreflang="en" @if (app()->getLocale() === 'en') aria-current="true" @endif>
   <span aria-hidden="true">&#x1f1fa;&#x1f1f8;</span> English
</a>
