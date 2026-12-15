@use('App\Support\AdminBreadcrumb')

@php
   $breadcrumbs = AdminBreadcrumb::items();
@endphp

<header
   class="admin-header sticky-top bg-body border-bottom px-3 px-lg-4 d-flex align-items-center justify-content-between gap-3">
   <div class="d-flex align-items-center gap-2 min-w-0">
      <!-- Toggle offcanvas untuk layar kecil -->
      <button class="btn btn-outline-secondary btn-sm d-lg-none flex-shrink-0" type="button" data-bs-toggle="offcanvas"
         data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu samping">
         <i class="bi bi-list" aria-hidden="true"></i>
      </button>

      <!-- Toggle collapse untuk layar desktop -->
      <button class="btn btn-outline-secondary btn-sm d-none d-lg-inline-flex align-items-center flex-shrink-0"
         type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true"
         aria-label="Sembunyikan atau tampilkan sidebar">
         <i class="bi bi-layout-sidebar" aria-hidden="true"></i>
      </button>

      <nav aria-label="Jejak halaman" class="min-w-0">
         <ol class="breadcrumb admin-breadcrumb mb-0 small flex-nowrap">
            @foreach ($breadcrumbs as $crumb)
               @if ($loop->last || $crumb['url'] === null)
                  <li class="breadcrumb-item active fw-semibold text-truncate" aria-current="page">
                     {{ $crumb['label'] }}
                  </li>
               @else
                  <li class="breadcrumb-item text-nowrap {{ $loop->count > 3 && $loop->index === 1 ? 'd-none d-md-block' : '' }}">
                     <a href="{{ $crumb['url'] }}"
                        class="link-body-emphasis text-decoration-none link-opacity-75-hover">
                        {{ $crumb['label'] }}
                     </a>
                  </li>
               @endif
            @endforeach
         </ol>
      </nav>
   </div>

   <div class="d-flex align-items-center gap-2 flex-shrink-0">
      <x-theme-switcher />

      <div class="dropdown">
         <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-inline-flex align-items-center gap-1"
            type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun admin">
            <i class="bi bi-person-circle" aria-hidden="true"></i>
            <span class="d-none d-sm-inline">{{ auth()->user()?->name ?? 'Admin' }}</span>
         </button>
         <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li>
               <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('home') }}" target="_blank"
                  rel="noopener noreferrer">
                  <i class="bi bi-globe" aria-hidden="true"></i>
                  Halaman Publik
               </a>
            </li>
            <li>
               <hr class="dropdown-divider">
            </li>
            <li>
               <form method="post" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                     <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                     Keluar
                  </button>
               </form>
            </li>
         </ul>
      </div>
   </div>
</header>
