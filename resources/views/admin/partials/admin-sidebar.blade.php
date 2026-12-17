@use('App\Support\Nav')
@use('App\Support\SiteData')
@php
   $sidebarLogoLight = SiteData::brandingUrl('logo_main_light');
   $sidebarLogoDark = SiteData::brandingUrl('logo_main_dark');
@endphp

<aside class="admin-sidebar offcanvas-lg offcanvas-start bg-body border-end d-flex flex-column" tabindex="-1"
   id="adminSidebar" data-theme-invert data-bs-theme="dark" aria-labelledby="adminSidebarLabel">
   <div class="admin-header d-flex align-items-center justify-content-between px-3 justify-content-lg-center">
      <a href="{{ route('admin.dashboard') }}" id="adminSidebarLabel"
         class="text-decoration-none d-inline-flex align-items-center gap-2">
         <img src="{{ $sidebarLogoDark }}"
            data-img-theme-light="{{ $sidebarLogoLight }}"
            data-img-theme-dark="{{ $sidebarLogoDark }}" alt="Logo INDRACO" class="h-auto"
            style="max-width: 120px;">
         <span class="visually-hidden">{{ SiteData::setting('admin_title') }}</span>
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
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.reports.*') }}"
               href="{{ route('admin.reports.index') }}" {{ Nav::ariaCurrent('admin.reports.*') }}>
               <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i>
               <span>Laporan Situs</span>
            </a>
         </li>
      </ul>

      <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
         Katalog Produk
      </div>
      <ul class="nav flex-column gap-1 mb-4">
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.brands.*') }}"
               href="{{ route('admin.brands.index') }}" {{ Nav::ariaCurrent('admin.brands.*') }}>
               <i class="bi bi-award" aria-hidden="true"></i>
               <span>Merek Konsumen</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.brand-collections.*') }}"
               href="{{ route('admin.brand-collections.index') }}"
               {{ Nav::ariaCurrent('admin.brand-collections.*') }}>
               <i class="bi bi-collection" aria-hidden="true"></i>
               <span>Koleksi / Seri Merek</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.product-variants.*') }}"
               href="{{ route('admin.product-variants.index') }}" {{ Nav::ariaCurrent('admin.product-variants.*') }}>
               <i class="bi bi-palette" aria-hidden="true"></i>
               <span>Varian Produk</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.products.*') }}"
               href="{{ route('admin.products.index') }}" {{ Nav::ariaCurrent('admin.products.*') }}>
               <i class="bi bi-box-seam" aria-hidden="true"></i>
               <span>SKU / Produk</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.product-banners.*') }}"
               href="{{ route('admin.product-banners.index') }}" {{ Nav::ariaCurrent('admin.product-banners.*') }}>
               <i class="bi bi-images" aria-hidden="true"></i>
               <span>Spanduk Produk</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.foodservices.*') }}"
               href="{{ route('admin.foodservices.index') }}" {{ Nav::ariaCurrent('admin.foodservices.*') }}>
               <i class="bi bi-cup-hot" aria-hidden="true"></i>
               <span>Jasa Boga</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.equipment-categories.*') }}"
               href="{{ route('admin.equipment-categories.index') }}"
               {{ Nav::ariaCurrent('admin.equipment-categories.*') }}>
               <i class="bi bi-diagram-3" aria-hidden="true"></i>
               <span>Kategori Peralatan</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.equipment-items.*') }}"
               href="{{ route('admin.equipment-items.index') }}" {{ Nav::ariaCurrent('admin.equipment-items.*') }}>
               <i class="bi bi-cpu" aria-hidden="true"></i>
               <span>Mesin &amp; Peralatan</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.product-categories.*') }}"
               href="{{ route('admin.product-categories.index') }}"
               {{ Nav::ariaCurrent('admin.product-categories.*') }}>
               <i class="bi bi-tags" aria-hidden="true"></i>
               <span>Kategori Konsumen</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.product-types.*') }}"
               href="{{ route('admin.product-types.index') }}" {{ Nav::ariaCurrent('admin.product-types.*') }}>
               <i class="bi bi-layers" aria-hidden="true"></i>
               <span>Jenis Produk</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.packaging-types.*') }}"
               href="{{ route('admin.packaging-types.index') }}" {{ Nav::ariaCurrent('admin.packaging-types.*') }}>
               <i class="bi bi-bag" aria-hidden="true"></i>
               <span>Jenis Kemasan</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.grammages.*') }}"
               href="{{ route('admin.grammages.index') }}" {{ Nav::ariaCurrent('admin.grammages.*') }}>
               <i class="bi bi-rulers" aria-hidden="true"></i>
               <span>Gramatur</span>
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
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.links.*') }}"
               href="{{ route('admin.links.index') }}" {{ Nav::ariaCurrent('admin.links.*') }}>
               <i class="bi bi-link-45deg" aria-hidden="true"></i>
               <span>Daftar Tautan</span>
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
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.sales-contacts.*') }}"
               href="{{ route('admin.sales-contacts.index') }}" {{ Nav::ariaCurrent('admin.sales-contacts.*') }}>
               <i class="bi bi-headset" aria-hidden="true"></i>
               <span>Kontak Penjualan</span>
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
               <span>Pelanggan Buletin</span>
            </a>
         </li>
      </ul>

      <div class="admin-sidebar-section text-uppercase text-body-secondary fw-semibold px-2 mb-2">
         Akun &amp; Sistem
      </div>
      <ul class="nav flex-column gap-1 mb-4">
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.users.*') }}"
               href="{{ route('admin.users.index') }}" {{ Nav::ariaCurrent('admin.users.*') }}>
               <i class="bi bi-person-badge" aria-hidden="true"></i>
               <span>Pengguna Admin</span>
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.profile.*') }}"
               href="{{ route('admin.profile.edit') }}" {{ Nav::ariaCurrent('admin.profile.*') }}>
               <i class="bi bi-shield-lock" aria-hidden="true"></i>
               <span>Profil &amp; Kata Sandi</span>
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
<script>
   (function() {
      'use strict';
      const sidebar = document.getElementById('adminSidebar');
      if (!sidebar) return;
      const rootTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
      const sidebarTheme = rootTheme === 'dark' ? 'light' : 'dark';
      sidebar.setAttribute('data-bs-theme', sidebarTheme);

      const attr = sidebarTheme === 'dark' ? 'data-img-theme-dark' : 'data-img-theme-light';
      sidebar.querySelectorAll('img[' + attr + ']').forEach(function(img) {
         const target = img.getAttribute(attr);
         if (target) img.setAttribute('src', target);
      });
   })();
</script>
