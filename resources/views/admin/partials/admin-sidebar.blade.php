@use('App\Support\Nav')

<aside class="admin-sidebar offcanvas-lg offcanvas-start bg-body border-end d-flex flex-column" tabindex="-1"
    id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="admin-header d-flex align-items-center justify-content-between px-3 justify-content-lg-center">
        <a href="{{ route('admin.dashboard') }}" id="adminSidebarLabel"
            class="text-decoration-none d-inline-flex align-items-center gap-2">
            <img src="{{ asset('template/assets/images/logo-indraco.png') }}"
                data-img-theme-light="{{ asset('template/assets/images/logo-indraco.png') }}"
                data-img-theme-dark="{{ asset('template/assets/images/logo-indraco-invert.png') }}" alt="Logo INDRACO"
                class="h-auto" style="max-width: 120px;">
            <span class="visually-hidden">{{ config('company.admin_title') }}</span>
        </a>
        <button type="button" class="btn-close rounded-0 border-0 shadow-none d-lg-none" data-bs-dismiss="offcanvas"
            data-bs-target="#adminSidebar" aria-label="Tutup menu samping"></button>
    </div>

    <nav class="p-3 flex-grow-1" aria-label="Navigasi admin">
        <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
            Utama
        </div>
        <ul class="nav flex-column gap-1 mb-4">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.dashboard') }}"
                    href="{{ route('admin.dashboard') }}" {{ Nav::ariaCurrent('admin.dashboard') }}>
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Dasbor</span>
                </a>
            </li>
        </ul>

        <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
            Navigasi Cepat
        </div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2" href="{{ route('home') }}">
                    <i class="bi bi-house" aria-hidden="true"></i>
                    <span>Halaman Publik</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2" href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    <span>Halaman Masuk</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
