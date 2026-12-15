/**
 * Script utama area admin (pengelolaan sidebar collapse desktop & skala ukuran teks)
 */
(function () {
   'use strict';

   const SIDEBAR_STATE_KEY = 'admin-sidebar-collapsed';
   const FONT_SCALE_KEY = 'admin-font-scale';

   function getSidebarCollapsed() {
      try {
         return localStorage.getItem(SIDEBAR_STATE_KEY) === 'true';
      } catch (_) {
         return false;
      }
   }

   function setSidebarCollapsed(collapsed) {
      try {
         localStorage.setItem(SIDEBAR_STATE_KEY, collapsed ? 'true' : 'false');
      } catch (_) {
         // Abaikan jika penyimpanan browser dibatasi
      }
   }

   function getFontScale() {
      try {
         const raw = localStorage.getItem(FONT_SCALE_KEY) || 'md';
         return (raw === 'sm' || raw === 'md' || raw === 'lg') ? raw : 'md';
      } catch (_) {
         return 'md';
      }
   }

   function setFontScale(scale) {
      try {
         localStorage.setItem(FONT_SCALE_KEY, scale);
      } catch (_) {
         // Abaikan jika penyimpanan browser dibatasi
      }
   }

   function applyFontScale(scale) {
      document.documentElement.setAttribute('data-admin-font', scale);

      document.querySelectorAll('[data-admin-font-value]').forEach(function (btn) {
         const isActive = btn.getAttribute('data-admin-font-value') === scale;
         btn.classList.toggle('btn-secondary', isActive);
         btn.classList.toggle('btn-outline-secondary', !isActive);
         btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });
   }

   function syncToggleButton(toggleBtn, collapsed) {
      const label = collapsed ? 'Tampilkan menu samping' : 'Sembunyikan menu samping';

      toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      toggleBtn.setAttribute('aria-label', label);
      toggleBtn.setAttribute('title', label);

      const openIcon = toggleBtn.querySelector('[data-sidebar-icon-open]');
      const collapsedIcon = toggleBtn.querySelector('[data-sidebar-icon-collapsed]');

      if (openIcon) {
         openIcon.classList.toggle('d-none', collapsed);
      }
      if (collapsedIcon) {
         collapsedIcon.classList.toggle('d-none', !collapsed);
      }
   }

   function initAdmin() {
      const isCollapsed = getSidebarCollapsed();
      document.body.classList.toggle('sidebar-collapsed', isCollapsed);

      const toggleBtn = document.querySelector('[data-sidebar-toggle]');
      if (toggleBtn && toggleBtn.dataset.bound !== 'true') {
         toggleBtn.dataset.bound = 'true';
         syncToggleButton(toggleBtn, isCollapsed);

         toggleBtn.addEventListener('click', function () {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            setSidebarCollapsed(collapsed);
            syncToggleButton(toggleBtn, collapsed);
         });
      }

      const currentScale = getFontScale();
      applyFontScale(currentScale);

      document.querySelectorAll('[data-admin-font-switcher]').forEach(function (container) {
         if (container.dataset.bound === 'true') return;
         container.dataset.bound = 'true';

         container.addEventListener('click', function (event) {
            event.stopPropagation();
         });

         container.querySelectorAll('[data-admin-font-value]').forEach(function (btn) {
            btn.addEventListener('click', function () {
               const selected = btn.getAttribute('data-admin-font-value');
               if (selected !== 'sm' && selected !== 'md' && selected !== 'lg') return;
               setFontScale(selected);
               applyFontScale(selected);
            });
         });
      });
   }

   initAdmin();
})();
