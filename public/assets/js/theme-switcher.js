/**
 * ==========================================================================
 * Script Global Pengalih Tema Bootstrap 5.3 (Layout: app, admin, auth & halaman mandiri)
 * Tema awal mengikuti pengaturan admin (data-default-theme pada <html>),
 * tersinkron dengan localStorage, elemen tema terbalik ([data-theme-invert]),
 * tombol toggle, dropdown tema, serta gambar adaptif tema.
 * ==========================================================================
 */
(function () {
   'use strict';

   const STORAGE_KEY = 'app-theme';
   const ICON_MAP = {
      light: 'bi-sun-fill',
      dark: 'bi-moon-stars-fill',
      auto: 'bi-circle-half'
   };

   function getDefaultTheme() {
      const attr = (document.documentElement.getAttribute('data-default-theme') || '').trim();
      return (attr === 'light' || attr === 'dark' || attr === 'auto') ? attr : 'light';
   }

   function getPreferredTheme() {
      try {
         const saved = localStorage.getItem(STORAGE_KEY);
         if (saved === 'light' || saved === 'dark' || saved === 'auto') {
            return saved;
         }
         return getDefaultTheme();
      } catch (_) {
         return getDefaultTheme();
      }
   }

   function savePreferredTheme(theme) {
      if (theme !== 'light' && theme !== 'dark' && theme !== 'auto') return;
      try {
         localStorage.setItem(STORAGE_KEY, theme);
      } catch (_) {
         // Abaikan jika penyimpanan browser dibatasi
      }
   }

   function resolveTheme(theme) {
      if (theme === 'auto') {
         return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
      }
      return theme === 'dark' ? 'dark' : 'light';
   }

   function applyTheme(theme) {
      const resolved = resolveTheme(theme);
      const inverted = resolved === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-bs-theme', resolved);
      document.querySelectorAll('[data-theme-invert]').forEach(function (el) {
         el.setAttribute('data-bs-theme', inverted);
      });
      updateSwitchers(theme);
      updateToggleButtons(resolved);
      updateThemeImages(resolved);
   }

   function updateToggleButtons(resolvedTheme) {
      const isDark = resolvedTheme === 'dark';
      const isEnglish = (document.documentElement.lang || '').toLowerCase().startsWith('en');
      const nextLabel = isDark
         ? (isEnglish ? 'Switch to light mode' : 'Ubah ke mode terang')
         : (isEnglish ? 'Switch to dark mode' : 'Ubah ke mode gelap');
      const iconClass = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';

      document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
         btn.setAttribute('aria-label', nextLabel);
         btn.setAttribute('title', nextLabel);
         btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');

         const iconEl = btn.querySelector('[data-theme-toggle-icon]');
         if (iconEl) {
            iconEl.className = iconClass;
         }
      });
   }

   function updateThemeImages(resolvedTheme) {
      document.querySelectorAll('img[data-img-theme-light], img[data-img-theme-dark]').forEach(function (img) {
         const scopedHost = img.closest('[data-bs-theme]');
         const effectiveTheme = scopedHost ? (scopedHost.getAttribute('data-bs-theme') || resolvedTheme) : resolvedTheme;
         const activeAttr = effectiveTheme === 'dark' ? 'data-img-theme-dark' : 'data-img-theme-light';

         if (!('imgThemeOriginalSrc' in img.dataset)) {
            img.dataset.imgThemeOriginalSrc = img.getAttribute('src') || '';
         }

         const hasActiveAttr = img.hasAttribute(activeAttr);
         const activeVal = hasActiveAttr ? (img.getAttribute(activeAttr) || '').trim() : '';

         if (hasActiveAttr && (activeVal === '' || activeVal.toLowerCase() === 'invert')) {
            if (img.dataset.imgThemeOriginalSrc && img.getAttribute('src') !== img.dataset.imgThemeOriginalSrc) {
               img.setAttribute('src', img.dataset.imgThemeOriginalSrc);
            }
            img.style.filter = 'invert(1)';
            img.dataset.imgThemeInverted = 'true';
            return;
         }

         if (img.dataset.imgThemeInverted === 'true') {
            img.style.filter = '';
            delete img.dataset.imgThemeInverted;
         }

         const targetSrc = hasActiveAttr && activeVal ? activeVal : img.dataset.imgThemeOriginalSrc;
         if (!targetSrc) return;
         let resolvedTarget = targetSrc;
         try {
            resolvedTarget = new URL(targetSrc, window.location.href).href;
         } catch (_) {
            // Biarkan nilai asli jika URL tidak valid
         }
         if (img.src !== resolvedTarget) {
            img.setAttribute('src', targetSrc);
         }
      });
   }

   function updateSwitchers(activeTheme) {
      document.querySelectorAll('[data-theme-switcher]').forEach(function (container) {
         const iconEl = container.querySelector('[data-theme-icon]');
         if (iconEl) {
            iconEl.className = 'bi ' + (ICON_MAP[activeTheme] || ICON_MAP.light);
         }

         container.querySelectorAll('[data-theme-value]').forEach(function (btn) {
            const isActive = btn.getAttribute('data-theme-value') === activeTheme;
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');

            const checkIcon = btn.querySelector('[data-theme-check]');
            if (checkIcon) {
               checkIcon.classList.toggle('d-none', !isActive);
            }
         });
      });
   }

   function bindSwitchers() {
      applyTheme(getPreferredTheme());

      document.querySelectorAll('[data-theme-switcher] [data-theme-value]').forEach(function (btn) {
         if (btn.dataset.themeBound === 'true') return;
         btn.dataset.themeBound = 'true';

         btn.addEventListener('click', function () {
            const selected = btn.getAttribute('data-theme-value');
            if (selected !== 'light' && selected !== 'dark' && selected !== 'auto') return;
            savePreferredTheme(selected);
            applyTheme(selected);
         });
      });

      document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
         if (btn.dataset.themeBound === 'true') return;
         btn.dataset.themeBound = 'true';

         btn.addEventListener('click', function () {
            const currentResolved = resolveTheme(getPreferredTheme());
            const nextTheme = currentResolved === 'dark' ? 'light' : 'dark';
            savePreferredTheme(nextTheme);
            applyTheme(nextTheme);
         });
      });
   }

   window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
      if (getPreferredTheme() === 'auto') {
         applyTheme('auto');
      }
   });

   bindSwitchers();
})();
