/**
 * ==========================================================================
 * Script Khusus Panel Admin (layouts/admin.blade.php)
 * Mencakup: sidebar collapse, skala teks, auto-logout idle, salin surel
 * pelanggan, pemilih warna varian, dan filter dinamis merek → varian/koleksi.
 * ==========================================================================
 */
(function () {
   'use strict';

   const SIDEBAR_STATE_KEY = 'admin-sidebar-collapsed';
   const FONT_SCALE_KEY = 'admin-font-scale';
   const IDLE_ACTIVITY_KEY = 'admin-last-activity-at';
   const IDLE_LOGOUT_KEY = 'admin-idle-logged-out-at';

   function getSidebarCollapsed() {
      try {
         return localStorage.getItem(SIDEBAR_STATE_KEY) === 'true';
      } catch (_) {
         return false;
      }
   }

   function setSidebarCollapsed(collapsed) {
      document.documentElement.toggleAttribute('data-admin-sidebar', collapsed);
      if (collapsed) {
         document.documentElement.setAttribute('data-admin-sidebar', 'collapsed');
      }
      document.body.classList.toggle('sidebar-collapsed', collapsed);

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

   function initIdleTimeout() {
      const rawMinutes = document.body.getAttribute('data-idle-timeout-minutes');
      const timeoutMinutes = rawMinutes ? parseInt(rawMinutes, 10) : 0;
      if (!Number.isFinite(timeoutMinutes) || timeoutMinutes <= 0) {
         return;
      }

      const timeoutMs = timeoutMinutes * 60 * 1000;
      const warningMs = Math.min(60 * 1000, Math.floor(timeoutMs / 2));
      const pingIntervalMs = Math.min(3 * 60 * 1000, Math.max(45 * 1000, Math.floor(timeoutMs / 4)));
      const pingUrl = document.body.getAttribute('data-idle-ping-url') || '';
      const logoutUrl = document.body.getAttribute('data-idle-logout-url') || '/logout';
      const loginUrl = document.body.getAttribute('data-idle-login-url') || '/login';
      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

      const modalEl = document.getElementById('adminIdleWarningModal');
      const countdownEl = document.getElementById('adminIdleCountdown');
      const stayBtn = document.getElementById('adminIdleStayBtn');
      const logoutNowBtn = document.getElementById('adminIdleLogoutNowBtn');

      let lastActivity = Date.now();
      let lastPingAt = lastActivity;
      let pingInFlight = false;
      let warningVisible = false;
      let loggingOut = false;
      let modalInstance = null;

      function readStoredActivity() {
         try {
            const parsed = parseInt(localStorage.getItem(IDLE_ACTIVITY_KEY) || '', 10);
            return Number.isFinite(parsed) ? parsed : 0;
         } catch (_) {
            return 0;
         }
      }

      function writeStoredActivity(timestamp) {
         try {
            localStorage.setItem(IDLE_ACTIVITY_KEY, String(timestamp));
         } catch (_) {
            // Abaikan jika penyimpanan browser dibatasi
         }
      }

      function signalCrossTabLogout() {
         try {
            localStorage.setItem(IDLE_LOGOUT_KEY, String(Date.now()));
         } catch (_) {
            // Abaikan jika penyimpanan browser dibatasi
         }
      }

      function hideWarningModal() {
         warningVisible = false;
         if (modalInstance) {
            modalInstance.hide();
         }
      }

      function showWarningModal(remainingSeconds) {
         if (countdownEl) {
            countdownEl.textContent = String(Math.max(0, remainingSeconds));
         }

         if (!warningVisible && modalEl && window.bootstrap && window.bootstrap.Modal) {
            warningVisible = true;
            modalInstance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
            modalInstance.show();
         }
      }

      function triggerIdleLogout() {
         if (loggingOut) return;
         loggingOut = true;

         const body = new URLSearchParams();
         body.set('reason', 'idle');

         fetch(logoutUrl, {
            method: 'POST',
            headers: {
               'X-CSRF-TOKEN': csrfToken,
               'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
               'Accept': 'text/html,application/xhtml+xml,application/json',
               'X-Requested-With': 'XMLHttpRequest'
            },
            body: body.toString(),
            credentials: 'same-origin'
         })
            .catch(function () {
               // Tetap arahkan ke halaman login meski sesi sudah kadaluarsa (419/401) atau offline
            })
            .finally(function () {
               signalCrossTabLogout();
               window.location.href = loginUrl;
            });
      }

      function pingServer() {
         if (!pingUrl || !csrfToken || loggingOut || pingInFlight) return;
         pingInFlight = true;
         const sentAt = Date.now();

         fetch(pingUrl, {
            method: 'POST',
            headers: {
               'X-CSRF-TOKEN': csrfToken,
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
         })
            .then(function (response) {
               if (response.status === 401 || response.status === 419) {
                  loggingOut = true;
                  signalCrossTabLogout();
                  window.location.href = loginUrl;
                  return;
               }
               if (response.ok) {
                  lastPingAt = sentAt;
               }
            })
            .catch(function () {
               // Biarkan pengecekan berikutnya menangani jika jaringan sementara terputus
            })
            .finally(function () {
               pingInFlight = false;
            });
      }

      function recordActivity(forcePing) {
         if (loggingOut) return;
         if (warningVisible && !forcePing) return;

         const now = Date.now();
         if (!forcePing && now - lastActivity < 5000) {
            return;
         }

         lastActivity = now;
         writeStoredActivity(now);

         if (warningVisible) {
            hideWarningModal();
         }

         if (forcePing || now - lastPingAt >= pingIntervalMs) {
            pingServer();
         }
      }

      writeStoredActivity(lastActivity);

      ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (evtName) {
         document.addEventListener(evtName, function () {
            recordActivity(false);
         }, { passive: true });
      });

      if (stayBtn) {
         stayBtn.addEventListener('click', function () {
            recordActivity(true);
         });
      }

      if (logoutNowBtn) {
         logoutNowBtn.addEventListener('click', function () {
            triggerIdleLogout();
         });
      }

      window.addEventListener('storage', function (event) {
         if (event.key === IDLE_ACTIVITY_KEY && event.newValue) {
            const synced = parseInt(event.newValue, 10);
            if (Number.isFinite(synced) && synced > lastActivity) {
               lastActivity = synced;
               if (warningVisible) {
                  hideWarningModal();
               }
            }
         } else if (event.key === IDLE_LOGOUT_KEY && event.newValue) {
            loggingOut = true;
            window.location.href = loginUrl;
         }
      });

      window.setInterval(function () {
         if (loggingOut) return;

         const now = Date.now();
         const stored = readStoredActivity();
         if (stored > lastActivity) {
            lastActivity = stored;
         }

         // Trailing ping: sinkronkan aktivitas terbaru ke server agar server tidak kadaluarsa lebih cepat
         if (lastActivity > lastPingAt && now - lastPingAt >= pingIntervalMs) {
            pingServer();
         }

         const elapsed = now - lastActivity;
         const remaining = timeoutMs - elapsed;

         if (remaining <= 0) {
            triggerIdleLogout();
            return;
         }

         if (remaining <= warningMs) {
            showWarningModal(Math.ceil(remaining / 1000));
         } else if (warningVisible) {
            hideWarningModal();
         }
      }, 1000);
   }

   function initSubscriberEmailCopy() {
      const copyBtn = document.getElementById('copyEmailsBtn');
      const statusEl = document.getElementById('copyEmailsStatus');
      if (!copyBtn || !statusEl || copyBtn.dataset.bound === 'true') return;
      copyBtn.dataset.bound = 'true';

      async function copyText(text) {
         if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
         }

         const textarea = document.createElement('textarea');
         textarea.value = text;
         textarea.setAttribute('readonly', '');
         textarea.style.position = 'fixed';
         textarea.style.opacity = '0';
         document.body.appendChild(textarea);
         textarea.select();
         document.execCommand('copy');
         document.body.removeChild(textarea);
      }

      copyBtn.addEventListener('click', async function () {
         const url = copyBtn.getAttribute('data-emails-url');
         if (!url) return;

         copyBtn.disabled = true;
         statusEl.textContent = 'Menyiapkan daftar surel...';

         try {
            const response = await fetch(url, {
               headers: { 'Accept': 'application/json' },
               credentials: 'same-origin',
            });

            if (!response.ok) {
               throw new Error('Gagal memuat daftar surel.');
            }

            const data = await response.json();
            const emails = Array.isArray(data.emails) ? data.emails : [];

            if (emails.length === 0) {
               statusEl.textContent = 'Tidak ada alamat surel untuk disalin.';
               return;
            }

            await copyText(emails.join('\n'));
            statusEl.textContent = data.truncated
               ? emails.length + ' alamat surel pertama disalin. Gunakan Ekspor CSV untuk seluruh daftar.'
               : emails.length + ' alamat surel berhasil disalin ke papan klip.';
         } catch (_) {
            statusEl.textContent = 'Gagal menyalin surel. Silakan gunakan tombol Ekspor CSV.';
         } finally {
            copyBtn.disabled = false;
         }
      });
   }

   function initColorPickerSync() {
      const picker = document.getElementById('color_picker');
      const hexInput = document.getElementById('color_hex');
      if (!picker || !hexInput || picker.dataset.bound === 'true') return;
      picker.dataset.bound = 'true';

      picker.addEventListener('input', function () {
         hexInput.value = picker.value;
      });
      hexInput.addEventListener('input', function () {
         if (/^#[0-9a-fA-F]{6}$/.test(hexInput.value.trim())) {
            picker.value = hexInput.value.trim();
         }
      });
   }

   function initBrandFilteredSelects() {
      const brandSelect = document.getElementById('brand_id');
      if (!brandSelect) return;

      ['product_variant_id', 'brand_collection_id'].forEach(function (targetId) {
         const targetSelect = document.getElementById(targetId);
         if (!targetSelect || targetSelect.dataset.brandFilterBound === 'true') return;
         targetSelect.dataset.brandFilterBound = 'true';

         function syncOptions() {
            const brandId = brandSelect.value;
            Array.from(targetSelect.options).forEach(function (option) {
               if (!option.value) return;
               const matches = !brandId || option.dataset.brandId === brandId;
               option.hidden = !matches;
               option.disabled = !matches;
            });
            const selected = targetSelect.options[targetSelect.selectedIndex];
            if (selected && selected.disabled) {
               targetSelect.value = '';
            }
         }

         brandSelect.addEventListener('change', syncOptions);
         syncOptions();
      });
   }

   function initAdmin() {
      const isCollapsed = getSidebarCollapsed();
      setSidebarCollapsed(isCollapsed);

      const toggleBtn = document.querySelector('[data-sidebar-toggle]');
      if (toggleBtn && toggleBtn.dataset.bound !== 'true') {
         toggleBtn.dataset.bound = 'true';
         syncToggleButton(toggleBtn, isCollapsed);

         toggleBtn.addEventListener('click', function () {
            const collapsed = !document.body.classList.contains('sidebar-collapsed');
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

      initIdleTimeout();
      initSubscriberEmailCopy();
      initColorPickerSync();
      initBrandFilteredSelects();
   }

   initAdmin();
})();
