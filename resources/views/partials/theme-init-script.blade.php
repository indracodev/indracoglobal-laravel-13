<script>
   (function () {
      'use strict';
      try {
         const raw = localStorage.getItem('app-theme') || 'auto';
         const saved = (raw === 'light' || raw === 'dark' || raw === 'auto') ? raw : 'auto';
         const resolved = saved === 'auto'
            ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
            : saved;
         document.documentElement.setAttribute('data-bs-theme', resolved);
      } catch (_) {
         document.documentElement.setAttribute('data-bs-theme', 'light');
      }
   })();
</script>
