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

    <nav class="p-3 flex-grow-1 overflow-y-auto" aria-label="Navigasi admin">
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
            Struktural Situs
        </div>
        <ul class="nav flex-column gap-1 mb-4">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.settings.*') }}"
                    href="{{ route('admin.settings.index') }}" {{ Nav::ariaCurrent('admin.settings.*') }}>
                    <i class="bi bi-gear" aria-hidden="true"></i>
                    <span>Pengaturan Situs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.social-links.*') }}"
                    href="{{ route('admin.social-links.index') }}" {{ Nav::ariaCurrent('admin.social-links.*') }}>
                    <i class="bi bi-share" aria-hidden="true"></i>
                    <span>Media Sosial</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.online-stores.*') }}"
                    href="{{ route('admin.online-stores.index') }}" {{ Nav::ariaCurrent('admin.online-stores.*') }}>
                    <i class="bi bi-shop" aria-hidden="true"></i>
                    <span>Toko Daring</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.career-portals.*') }}"
                    href="{{ route('admin.career-portals.index') }}" {{ Nav::ariaCurrent('admin.career-portals.*') }}>
                    <i class="bi bi-briefcase" aria-hidden="true"></i>
                    <span>Portal Karir</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.factories.*') }}"
                    href="{{ route('admin.factories.index') }}" {{ Nav::ariaCurrent('admin.factories.*') }}>
                    <i class="bi bi-building" aria-hidden="true"></i>
                    <span>Lokasi Pabrik</span>
                </a>
            </li>
        </ul>

        <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
            Konten &amp; Publikasi
        </div>
        <ul class="nav flex-column gap-1 mb-4">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.pages.*') }}"
                    href="{{ route('admin.pages.index') }}" {{ Nav::ariaCurrent('admin.pages.*') }}>
                    <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                    <span>Halaman Statis</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.news.*') }}"
                    href="{{ route('admin.news.index') }}" {{ Nav::ariaCurrent('admin.news.*') }}>
                    <i class="bi bi-newspaper" aria-hidden="true"></i>
                    <span>Berita &amp; Acara</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.downloads.*') }}"
                    href="{{ route('admin.downloads.index') }}" {{ Nav::ariaCurrent('admin.downloads.*') }}>
                    <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                    <span>Unduhan / Brosur</span>
                </a>
            </li>
        </ul>

        <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
            Interaksi
        </div>
        <ul class="nav flex-column gap-1 mb-4">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center justify-content-between {{ Nav::activeClass('admin.contact-messages.*') }}"
                    href="{{ route('admin.contact-messages.index') }}" {{ Nav::ariaCurrent('admin.contact-messages.*') }}>
                    <span class="d-inline-flex align-items-center gap-2">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <span>Pesan Kontak</span>
                    </span>
                    @if (($unreadMessagesCount ?? 0) > 0)
                        <span class="badge text-bg-danger rounded-pill">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.subscribers.*') }}"
                    href="{{ route('admin.subscribers.index') }}" {{ Nav::ariaCurrent('admin.subscribers.*') }}>
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Subscriber Buletin</span>
                </a>
            </li>
        </ul>

        <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
            Navigasi Cepat
        </div>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2" href="{{ route('home') }}" target="_blank"
                    rel="noopener noreferrer">
                    <i class="bi bi-globe" aria-hidden="true"></i>
                    <span>Halaman Publik</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
