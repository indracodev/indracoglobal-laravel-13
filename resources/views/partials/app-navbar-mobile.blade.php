<nav class="navbar py-3 d-lg-none" aria-label="Navigasi seluler">
   <div class="container d-sm-grid align-items-center gap-3" style="grid-template-columns: 1fr minmax(0, auto) 1fr;">
      <div>
         <button type="button" class="navbar-toggler rounded-0 p-0 border-0 shadow-none" data-bs-toggle="offcanvas"
            data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
         </button>
      </div>
      <div>
         <a href="{{ route('home') }}" class="navbar-brand d-flex m-0">
            <img src="{{ asset('template/assets/images/logo-indraco-est.png') }}"
               data-img-theme-light="{{ asset('template/assets/images/logo-indraco-est.png') }}"
               data-img-theme-dark="{{ asset('template/assets/images/logo-indraco-est-invert.png') }}" alt="Logo INDRACO"
               class="w-100 h-auto" style="max-width: 210px;">
         </a>
      </div>
      <div class="d-flex gap-3 fs-5 align-items-center justify-content-end gap-md-4">
         <x-theme-toggle />
         <x-modal-search-toggle />
      </div>
   </div>
</nav>
