@use('App\Support\Nav')
@use('App\Support\SiteData')
@php
   $sidebarLogoLight = SiteData::brandingUrl('logo_main_light');
   $sidebarLogoDark = SiteData::brandingUrl('logo_main_dark');
   $isFullAdmin = (bool) auth()->user()?->isFullAdmin();
   $unreadCount = $isFullAdmin ? (int) ($unreadMessagesCount ?? 0) : 0;
   $sidebarHomeRoute = auth()->user()?->defaultAdminRoute() ?? 'admin.dashboard';

   $catalogGroups = [];
   $isCatalogOpen = false;
   $treeBranches = [];

   if ($isFullAdmin) {
   $catalogGroups = [
       [
           'id' => 'navTreeConsumerProducts',
           'label' => 'Produk Konsumen',
           'icon' => 'bi-box-seam',
           'items' => [
               ['label' => 'Merek Konsumen', 'icon' => 'bi-award', 'route' => 'admin.brands.index', 'pattern' => 'admin.brands.*'],
               ['label' => 'Koleksi / Seri Merek', 'icon' => 'bi-collection', 'route' => 'admin.brand-collections.index', 'pattern' => 'admin.brand-collections.*'],
               ['label' => 'Varian Produk', 'icon' => 'bi-palette', 'route' => 'admin.product-variants.index', 'pattern' => 'admin.product-variants.*'],
               ['label' => 'SKU / Produk', 'icon' => 'bi-box-seam', 'route' => 'admin.products.index', 'pattern' => 'admin.products.*'],
               ['label' => 'Spanduk Produk', 'icon' => 'bi-images', 'route' => 'admin.product-banners.index', 'pattern' => 'admin.product-banners.*'],
           ],
       ],
       [
           'id' => 'navTreeFoodEquipment',
           'label' => 'Jasa Boga & Peralatan',
           'icon' => 'bi-cup-hot',
           'items' => [
               ['label' => 'Jasa Boga', 'icon' => 'bi-cup-hot', 'route' => 'admin.foodservices.index', 'pattern' => 'admin.foodservices.*'],
               ['label' => 'Kategori Peralatan', 'icon' => 'bi-diagram-3', 'route' => 'admin.equipment-categories.index', 'pattern' => 'admin.equipment-categories.*'],
               ['label' => 'Mesin & Peralatan', 'icon' => 'bi-cpu', 'route' => 'admin.equipment-items.index', 'pattern' => 'admin.equipment-items.*'],
           ],
       ],
       [
           'id' => 'navTreeMasterAttributes',
           'label' => 'Master Atribut',
           'icon' => 'bi-tags',
           'items' => [
               ['label' => 'Kategori Konsumen', 'icon' => 'bi-tags', 'route' => 'admin.product-categories.index', 'pattern' => 'admin.product-categories.*'],
               ['label' => 'Jenis Produk', 'icon' => 'bi-layers', 'route' => 'admin.product-types.index', 'pattern' => 'admin.product-types.*'],
               ['label' => 'Jenis Kemasan', 'icon' => 'bi-bag', 'route' => 'admin.packaging-types.index', 'pattern' => 'admin.packaging-types.*'],
               ['label' => 'Gramatur', 'icon' => 'bi-rulers', 'route' => 'admin.grammages.index', 'pattern' => 'admin.grammages.*'],
           ],
       ],
   ];

   $isCatalogOpen = false;
   foreach ($catalogGroups as &$subGroup) {
       $subPatterns = array_column($subGroup['items'], 'pattern');
       $subGroup['open'] = request()->routeIs(...$subPatterns);
       if ($subGroup['open']) {
           $isCatalogOpen = true;
       }
   }
   unset($subGroup);

   $treeBranches = [
       [
           'id' => 'navTreeContent',
           'label' => 'Konten & Publikasi',
           'icon' => 'bi-file-earmark-richtext',
           'badge' => 0,
           'items' => [
               ['label' => 'Halaman Statis', 'icon' => 'bi-file-earmark-text', 'route' => 'admin.pages.index', 'pattern' => 'admin.pages.*'],
               ['label' => 'Berita & Acara', 'icon' => 'bi-newspaper', 'route' => 'admin.news.index', 'pattern' => 'admin.news.*'],
               ['label' => 'Unduhan / Brosur', 'icon' => 'bi-file-earmark-pdf', 'route' => 'admin.downloads.index', 'pattern' => 'admin.downloads.*'],
               ['label' => 'Pustaka Media', 'icon' => 'bi-images', 'route' => 'admin.media.index', 'pattern' => 'admin.media.*'],
           ],
       ],
       [
           'id' => 'navTreeChannels',
           'label' => 'Saluran & Perusahaan',
           'icon' => 'bi-buildings',
           'badge' => 0,
           'items' => [
               ['label' => 'Toko Daring', 'icon' => 'bi-shop', 'route' => 'admin.online-stores.index', 'pattern' => 'admin.online-stores.*'],
               ['label' => 'Media Sosial', 'icon' => 'bi-share', 'route' => 'admin.social-links.index', 'pattern' => 'admin.social-links.*'],
               ['label' => 'Daftar Tautan', 'icon' => 'bi-link-45deg', 'route' => 'admin.links.index', 'pattern' => 'admin.links.*'],
               ['label' => 'vCard Karyawan', 'icon' => 'bi-person-vcard', 'route' => 'admin.vcards.index', 'pattern' => 'admin.vcards.*'],
               ['label' => 'Kontak Penjualan', 'icon' => 'bi-headset', 'route' => 'admin.sales-contacts.index', 'pattern' => 'admin.sales-contacts.*'],
               ['label' => 'Lokasi Pabrik', 'icon' => 'bi-building', 'route' => 'admin.factories.index', 'pattern' => 'admin.factories.*'],
               ['label' => 'Portal Karir', 'icon' => 'bi-briefcase', 'route' => 'admin.career-portals.index', 'pattern' => 'admin.career-portals.*'],
           ],
       ],
       [
           'id' => 'navTreeInteractions',
           'label' => 'Interaksi',
           'icon' => 'bi-chat-left-text',
           'badge' => $unreadCount,
           'items' => [
               ['label' => 'Pesan Kontak', 'icon' => 'bi-envelope', 'route' => 'admin.contact-messages.index', 'pattern' => 'admin.contact-messages.*', 'badge' => $unreadCount],
               ['label' => 'Pelanggan Buletin', 'icon' => 'bi-people', 'route' => 'admin.subscribers.index', 'pattern' => 'admin.subscribers.*'],
           ],
       ],
       [
           'id' => 'navTreeSettings',
           'label' => 'Pengaturan & Akun',
           'icon' => 'bi-sliders',
           'badge' => 0,
           'items' => [
               ['label' => 'Pengaturan Situs', 'icon' => 'bi-gear', 'route' => 'admin.settings.index', 'pattern' => 'admin.settings.*'],
               ['label' => 'Pengguna Admin', 'icon' => 'bi-person-badge', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*'],
               ['label' => 'Profil & Kata Sandi', 'icon' => 'bi-shield-lock', 'route' => 'admin.profile.edit', 'pattern' => 'admin.profile.*'],
           ],
       ],
   ];

   foreach ($treeBranches as &$branch) {
       $patterns = array_column($branch['items'], 'pattern');
       $branch['open'] = request()->routeIs(...$patterns);
   }
   unset($branch);
   }
@endphp

<aside class="admin-sidebar offcanvas-lg offcanvas-start bg-body border-end d-flex flex-column" tabindex="-1"
   id="adminSidebar" data-theme-invert data-bs-theme="dark" aria-labelledby="adminSidebarLabel">
   <div class="admin-header d-flex align-items-center justify-content-between px-3 justify-content-lg-center">
      <a href="{{ route($sidebarHomeRoute) }}" id="adminSidebarLabel"
         class="text-decoration-none d-inline-flex align-items-center gap-2">
         <img src="{{ $sidebarLogoDark }}" data-img-theme-light="{{ $sidebarLogoLight }}"
            data-img-theme-dark="{{ $sidebarLogoDark }}" alt="Logo INDRACO" class="h-auto" style="max-width: 120px;">
         <span class="visually-hidden">{{ SiteData::setting('admin_title') }}</span>
      </a>
      <button type="button" class="btn-close rounded-0 border-0 shadow-none d-lg-none" data-bs-dismiss="offcanvas"
         data-bs-target="#adminSidebar" aria-label="Tutup menu samping"></button>
   </div>

   <nav class="p-3 flex-grow-1 overflow-y-auto" aria-label="Navigasi admin">
      @if (! $isFullAdmin)
         {{-- Navigasi Ringkas Khusus Peran Admin vCard --}}
         <ul class="nav flex-column gap-1 mb-3">
            <li class="nav-item">
               <a class="nav-link d-flex align-items-center gap-2 {{ Nav::activeClass('admin.vcards.*') }}"
                  href="{{ route('admin.vcards.index') }}" {{ Nav::ariaCurrent('admin.vcards.*') }}>
                  <i class="bi bi-person-vcard" aria-hidden="true"></i>
                  <span>vCard Karyawan</span>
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

         <hr class="my-2 opacity-25">

         <ul class="nav flex-column gap-1 mt-2">
            <li class="nav-item">
               <a class="nav-link d-flex align-items-center gap-2" href="{{ route('home') }}" target="_blank"
                  rel="noopener noreferrer">
                  <i class="bi bi-globe" aria-hidden="true"></i>
                  <span>Halaman Publik</span>
               </a>
            </li>
         </ul>
      @else
      {{-- Utama (Selalu Terlihat) --}}
      <ul class="nav flex-column gap-1 mb-3">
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

      <hr class="my-2 opacity-25">

      {{-- Struktur Pohon Menu (Mode Bebas) --}}
      <ul class="nav flex-column gap-1 my-2">
         {{-- Cabang 2 Tingkat: Katalog Produk --}}
         <li class="nav-item">
            <button type="button"
               class="nav-link admin-tree-toggle d-flex align-items-center justify-content-between gap-2 w-100 {{ $isCatalogOpen ? 'is-branch-active' : 'collapsed' }}"
               data-bs-toggle="collapse" data-bs-target="#navTreeCatalog"
               aria-expanded="{{ $isCatalogOpen ? 'true' : 'false' }}" aria-controls="navTreeCatalog">
               <span class="d-inline-flex align-items-center gap-2 text-truncate">
                  <i class="bi bi-grid" aria-hidden="true"></i>
                  <span class="text-truncate">Katalog Produk</span>
               </span>
               <i class="bi bi-chevron-right admin-tree-chevron flex-shrink-0" aria-hidden="true"></i>
            </button>

            <div class="collapse {{ $isCatalogOpen ? 'show' : '' }}" id="navTreeCatalog">
               <ul class="nav flex-column gap-1 admin-tree-branch mt-1">
                  @foreach ($catalogGroups as $subGroup)
                     <li class="nav-item">
                        <button type="button"
                           class="nav-link admin-tree-toggle admin-tree-subtoggle d-flex align-items-center justify-content-between gap-2 w-100 {{ $subGroup['open'] ? 'is-branch-active' : 'collapsed' }}"
                           data-bs-toggle="collapse" data-bs-target="#{{ $subGroup['id'] }}"
                           aria-expanded="{{ $subGroup['open'] ? 'true' : 'false' }}"
                           aria-controls="{{ $subGroup['id'] }}">
                           <span class="d-inline-flex align-items-center gap-2 text-truncate">
                              <i class="bi {{ $subGroup['icon'] }}" aria-hidden="true"></i>
                              <span class="text-truncate">{{ $subGroup['label'] }}</span>
                           </span>
                           <i class="bi bi-chevron-right admin-tree-chevron flex-shrink-0" aria-hidden="true"></i>
                        </button>

                        <div class="collapse {{ $subGroup['open'] ? 'show' : '' }}" id="{{ $subGroup['id'] }}">
                           <ul class="nav flex-column gap-1 admin-tree-branch mt-1">
                              @foreach ($subGroup['items'] as $item)
                                 <li class="nav-item">
                                    <a class="nav-link admin-tree-leaf d-flex align-items-center gap-2 {{ Nav::activeClass($item['pattern']) }}"
                                       href="{{ route($item['route']) }}" {{ Nav::ariaCurrent($item['pattern']) }}>
                                       <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                       <span class="text-truncate">{{ $item['label'] }}</span>
                                    </a>
                                 </li>
                              @endforeach
                           </ul>
                        </div>
                     </li>
                  @endforeach
               </ul>
            </div>
         </li>

         {{-- Cabang 1 Tingkat Lainnya --}}
         @foreach ($treeBranches as $branch)
            <li class="nav-item">
               <button type="button"
                  class="nav-link admin-tree-toggle d-flex align-items-center justify-content-between gap-2 w-100 {{ $branch['open'] ? 'is-branch-active' : 'collapsed' }}"
                  data-bs-toggle="collapse" data-bs-target="#{{ $branch['id'] }}"
                  aria-expanded="{{ $branch['open'] ? 'true' : 'false' }}" aria-controls="{{ $branch['id'] }}">
                  <span class="d-inline-flex align-items-center gap-2 text-truncate">
                     <i class="bi {{ $branch['icon'] }}" aria-hidden="true"></i>
                     <span class="text-truncate">{{ $branch['label'] }}</span>
                  </span>
                  <span class="d-inline-flex align-items-center gap-2 flex-shrink-0">
                     @if ($branch['badge'] > 0)
                        <span class="badge text-bg-danger rounded-pill">{{ $branch['badge'] }}</span>
                     @endif
                     <i class="bi bi-chevron-right admin-tree-chevron" aria-hidden="true"></i>
                  </span>
               </button>

               <div class="collapse {{ $branch['open'] ? 'show' : '' }}" id="{{ $branch['id'] }}">
                  <ul class="nav flex-column gap-1 admin-tree-branch mt-1">
                     @foreach ($branch['items'] as $item)
                        @php $itemBadge = (int) ($item['badge'] ?? 0); @endphp
                        <li class="nav-item">
                           <a class="nav-link admin-tree-leaf d-flex align-items-center justify-content-between gap-2 {{ Nav::activeClass($item['pattern']) }}"
                              href="{{ route($item['route']) }}" {{ Nav::ariaCurrent($item['pattern']) }}>
                              <span class="d-inline-flex align-items-center gap-2 text-truncate">
                                 <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                 <span class="text-truncate">{{ $item['label'] }}</span>
                              </span>
                              @if ($itemBadge > 0)
                                 <span class="badge text-bg-danger rounded-pill flex-shrink-0">{{ $itemBadge }}</span>
                              @endif
                           </a>
                        </li>
                     @endforeach
                  </ul>
               </div>
            </li>
         @endforeach
      </ul>

      <hr class="my-2 opacity-25">

      {{-- Pintasan Luar --}}
      <ul class="nav flex-column gap-1 mt-2">
         <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-2" href="{{ route('home') }}" target="_blank"
               rel="noopener noreferrer">
               <i class="bi bi-globe" aria-hidden="true"></i>
               <span>Halaman Publik</span>
            </a>
         </li>
      </ul>
      @endif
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
