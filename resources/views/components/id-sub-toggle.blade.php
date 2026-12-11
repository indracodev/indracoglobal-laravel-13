@use('App\Support\Nav')

<a href="{{ Nav::localeUrl('id') }}"
   class="nav-link link-body-emphasis link-opacity-50-hover {{ app()->getLocale() === 'id' ? 'active fw-semibold' : '' }}"
   lang="id" hreflang="id" @if (app()->getLocale() === 'id') aria-current="true" @endif>
   <span aria-hidden="true">&#x1F1EE;&#x1F1E9;</span> Indonesia
</a>
