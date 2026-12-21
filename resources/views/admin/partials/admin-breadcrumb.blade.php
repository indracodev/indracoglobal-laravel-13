@use('App\Support\AdminBreadcrumb')

@php
   $breadcrumbs = AdminBreadcrumb::items();
@endphp

@if (count($breadcrumbs) > 1)
   <nav aria-label="Jejak halaman" class="admin-breadcrumb-bar small px-3 px-lg-4 pt-2 pb-1">
      <ol class="breadcrumb admin-breadcrumb mb-0">
         @foreach ($breadcrumbs as $crumb)
            @if ($loop->last || $crumb['url'] === null)
               <li class="breadcrumb-item active fw-medium" aria-current="page">
                  {{ $crumb['label'] }}
               </li>
            @else
               <li class="breadcrumb-item">
                  <a href="{{ $crumb['url'] }}" class="link-opacity-50-hover d-inline-flex align-items-center gap-1">
                     @if ($loop->first)
                        <i class="bi bi-house" aria-hidden="true"></i>
                     @endif
                     <span>{{ $crumb['label'] }}</span>
                  </a>
               </li>
            @endif
         @endforeach
      </ol>
   </nav>
@endif
