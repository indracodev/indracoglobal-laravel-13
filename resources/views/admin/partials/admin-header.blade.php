<header
   class="admin-header bg-body border-bottom px-3 px-lg-4 d-flex align-items-center justify-content-between gap-2 sticky-top">
   <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1 overflow-hidden">
      <!-- Toggle offcanvas untuk layar kecil -->
      <button class="btn p-1 rounded-0 border-0 shadow-none lh-1 d-lg-none flex-shrink-0" type="button"
         data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar"
         aria-label="Buka menu samping">
         <i class="bi bi-list fs-2 d-grid" aria-hidden="true"></i>
      </button>

      <!-- Toggle collapse untuk layar desktop -->
      <button class="btn rounded-0 border-0 shadow-none btn-sm d-none d-lg-inline-flex align-items-center flex-shrink-0"
         type="button" data-sidebar-toggle aria-controls="adminSidebar" aria-expanded="true"
         aria-label="Sembunyikan menu samping" title="Sembunyikan menu samping">
         <i class="bi bi-layout-sidebar-inset" data-sidebar-icon-open aria-hidden="true"></i>
         <i class="bi bi-layout-sidebar d-none" data-sidebar-icon-collapsed aria-hidden="true"></i>
      </button>

      <span class="fw-semibold text-truncate">@yield('page-title', 'Dasbor')</span>
   </div>

   <div class="d-flex align-items-center gap-2 flex-shrink-0">
      <x-theme-control variant="admin" />

      <div class="vr"></div>

      <div class="dropdown">
         <button
            class="btn rounded-0 border-0 shadow-none btn-sm dropdown-toggle d-inline-flex align-items-center gap-1"
            type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun admin">
            <i class="bi bi-person-circle" aria-hidden="true"></i>
            <span class="d-none d-sm-inline">{{ auth()->user()?->name ?? 'Admin' }}</span>
         </button>
         <ul class="dropdown-menu dropdown-menu-end shadow-sm admin-account-menu">
            <li class="px-3 py-2" data-admin-font-switcher>
               <div class="small text-body-secondary mb-1">Ukuran Teks</div>
               <div class="btn-group btn-group-sm w-100" role="group" aria-label="Pengaturan ukuran teks panel admin">
                  <button type="button" class="btn btn-outline-secondary" data-admin-font-value="sm"
                     aria-pressed="false">Ringkas</button>
                  <button type="button" class="btn btn-secondary" data-admin-font-value="md"
                     aria-pressed="true">Normal</button>
                  <button type="button" class="btn btn-outline-secondary" data-admin-font-value="lg"
                     aria-pressed="false">Besar</button>
               </div>
            </li>
            <li>
               <hr class="dropdown-divider">
            </li>
            <li>
               <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.profile.edit') }}">
                  <i class="bi bi-shield-lock" aria-hidden="true"></i>
                  Profil &amp; Kata Sandi
               </a>
            </li>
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
