/* ==========================================================================
   INDRACO Global — Indikator Progres Pemuatan Halaman (Semua Layout)
   ========================================================================== */
(function () {
   'use strict';

   const container = document.getElementById('page-load-progress');
   if (!container) return;

   const bar = container.querySelector('.page-load-progress-bar');
   if (!bar) return;

   let progress = 0;
   let active = false;
   let trickleTimer = null;
   let hideTimer = null;
   let safetyTimer = null;

   function clearTimers() {
      if (trickleTimer !== null) {
         window.clearInterval(trickleTimer);
         trickleTimer = null;
      }
      if (hideTimer !== null) {
         window.clearTimeout(hideTimer);
         hideTimer = null;
      }
      if (safetyTimer !== null) {
         window.clearTimeout(safetyTimer);
         safetyTimer = null;
      }
   }

   function setWidth(percent) {
      progress = Math.max(0, Math.min(100, percent));
      bar.style.width = progress + '%';
   }

   function start(initialPercent) {
      clearTimers();
      active = true;
      container.classList.add('is-active');
      setWidth(typeof initialPercent === 'number' ? initialPercent : 18);

      trickleTimer = window.setInterval(function () {
         if (!active || progress >= 88) return;
         const step = progress < 45 ? 8 : progress < 70 ? 4 : 1.5;
         setWidth(Math.min(88, progress + step));
      }, 220);

      // Pengaman agar bar tidak macet bila aset eksternal (mis. iframe) gagal/lambat
      safetyTimer = window.setTimeout(function () {
         finish();
      }, 12000);
   }

   function finish() {
      if (!active) return;
      clearTimers();
      active = false;
      setWidth(100);

      hideTimer = window.setTimeout(function () {
         container.classList.remove('is-active');
         hideTimer = window.setTimeout(function () {
            if (!active) {
               setWidth(0);
            }
         }, 260);
      }, 180);
   }

   function resetImmediate() {
      clearTimers();
      active = false;
      container.classList.remove('is-active');
      setWidth(0);
   }

   function isDownloadOrExportPath(pathname) {
      return /\/(file|pdf|csv|export|emails)$/i.test(pathname);
   }

   // Mulai progres segera saat halaman masih dimuat
   if (document.readyState !== 'complete') {
      start(document.readyState === 'interactive' ? 60 : 20);

      document.addEventListener('DOMContentLoaded', function () {
         if (active && progress < 65) {
            setWidth(65);
         }
      }, { once: true });

      window.addEventListener('load', finish, { once: true });
   }

   // Bersihkan status saat kembali dari bfcache (tombol Back/Forward browser)
   window.addEventListener('pageshow', function (event) {
      if (event.persisted || document.readyState === 'complete') {
         resetImmediate();
      }
   });

   // Mulai progres saat mengklik tautan navigasi internal
   document.addEventListener('click', function (event) {
      if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
         return;
      }

      const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
      if (!link) return;

      if (
         link.hasAttribute('download')
         || link.hasAttribute('data-no-progress')
         || link.hasAttribute('data-bs-toggle')
         || link.hasAttribute('data-mega-toggle')
         || link.hasAttribute('data-mega-tab')
      ) {
         return;
      }

      const targetAttr = (link.getAttribute('target') || '').trim().toLowerCase();
      if (targetAttr !== '' && targetAttr !== '_self') return;

      const rawHref = (link.getAttribute('href') || '').trim();
      if (rawHref === '' || rawHref.startsWith('#') || /^(mailto:|tel:|javascript:)/i.test(rawHref)) {
         return;
      }

      let url;
      try {
         url = new URL(link.href, window.location.href);
      } catch (_) {
         return;
      }

      if (url.origin !== window.location.origin) return;
      if (isDownloadOrExportPath(url.pathname)) return;
      if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash !== '') {
         return;
      }

      start(22);
   });

   // Mulai progres saat mengirim formulir navigasi (bukan AJAX/unduhan)
   document.addEventListener('submit', function (event) {
      if (event.defaultPrevented) return;
      const form = event.target;
      if (!(form instanceof HTMLFormElement)) return;
      if (form.id === 'modal-search-form' || form.hasAttribute('data-no-progress')) return;

      const targetAttr = (form.getAttribute('target') || '').trim().toLowerCase();
      if (targetAttr !== '' && targetAttr !== '_self') return;

      try {
         const actionUrl = new URL(form.getAttribute('action') || window.location.href, window.location.href);
         if (isDownloadOrExportPath(actionUrl.pathname)) return;
      } catch (_) {
         // Lanjutkan dengan default
      }

      start(25);
   });
})();
