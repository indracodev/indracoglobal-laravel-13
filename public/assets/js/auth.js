/**
 * ==========================================================================
 * Script Khusus Halaman Autentikasi / Masuk (layouts/auth.blade.php)
 * ==========================================================================
 */
(function () {
   'use strict';

   function initLoginForm() {
      const form = document.getElementById('loginForm');
      const passwordInput = document.getElementById('loginPassword');
      const toggleBtn = document.getElementById('togglePasswordBtn');

      if (toggleBtn && passwordInput && toggleBtn.dataset.bound !== 'true') {
         toggleBtn.dataset.bound = 'true';
         toggleBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

            const icon = toggleBtn.querySelector('i');
            if (icon) {
               icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
         });
      }

      if (form && form.dataset.bound !== 'true') {
         form.dataset.bound = 'true';
         form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
               event.preventDefault();
               event.stopPropagation();
            }
            form.classList.add('was-validated');
         });

         // Tutup popup autofill browser bila lebar layar berubah agar tidak mengambang di posisi lama
         let lastWidth = window.innerWidth;
         window.addEventListener('resize', function () {
            if (window.innerWidth === lastWidth) return;
            lastWidth = window.innerWidth;
            const active = document.activeElement;
            if (active instanceof HTMLInputElement && form.contains(active)) {
               active.blur();
            }
         });
      }
   }

   initLoginForm();
})();
