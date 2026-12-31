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
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
            },
            body: body.toString(),
            credentials: 'same-origin',
            redirect: 'manual'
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

   function initMediaLibraryModal() {
      const modalEl = document.getElementById('adminMediaLibraryModal');
      if (!modalEl || modalEl.dataset.bound === 'true') return;
      modalEl.dataset.bound = 'true';

      const listUrl = modalEl.getAttribute('data-list-url') || '';
      const uploadUrl = modalEl.getAttribute('data-upload-url') || '';
      const searchInput = document.getElementById('adminMediaSearch');
      const folderSelect = document.getElementById('adminMediaFolder');
      const sortSelect = document.getElementById('adminMediaSort');
      const viewButtons = Array.from(modalEl.querySelectorAll('[data-media-view]'));
      const dropzone = document.getElementById('adminMediaDropzone');
      const dropInput = document.getElementById('adminMediaDropInput');
      const uploadBtn = document.getElementById('adminMediaUploadBtn');
      const uploadStatus = document.getElementById('adminMediaUploadStatus');
      const loadingEl = document.getElementById('adminMediaLoading');
      const emptyEl = document.getElementById('adminMediaEmpty');
      const gridEl = document.getElementById('adminMediaGrid');
      const footerInfo = document.getElementById('adminMediaFooterInfo');
      const confirmBtn = document.getElementById('adminMediaConfirmBtn');

      let activeField = null;
      let activeDirectory = 'media';
      let activeProfile = 'standard';
      let activeAllowIco = false;
      let currentViewMode = 'grid';
      let currentItems = [];
      let selectedItem = null;
      let searchTimer = null;
      let fetchAbort = null;

      function getCsrfToken() {
         const meta = document.querySelector('meta[name="csrf-token"]');
         return meta ? (meta.getAttribute('content') || '') : '';
      }

      function setUploadStatus(message, isError) {
         if (!uploadStatus) return;
         if (!message) {
            uploadStatus.classList.add('d-none');
            uploadStatus.textContent = '';
            return;
         }
         uploadStatus.textContent = message;
         uploadStatus.classList.remove('d-none', 'text-danger', 'text-success', 'text-body-secondary');
         uploadStatus.classList.add(isError ? 'text-danger' : 'text-success');
      }

      function updateFooter() {
         if (!confirmBtn || !footerInfo) return;
         if (selectedItem) {
            confirmBtn.disabled = false;
            footerInfo.textContent = 'Dipilih: ' + selectedItem.name + ' (' + selectedItem.size_label + ')';
         } else {
            confirmBtn.disabled = true;
            footerInfo.textContent = currentItems.length > 0
               ? currentItems.length + ' berkas tersedia. Pilih satu gambar atau unggah gambar baru.'
               : 'Pilih satu gambar atau unggah gambar baru.';
         }
      }

      function applySelectionToField(item) {
         if (!activeField || !item) return;

         const selectedInput = activeField.querySelector('[data-media-selected-input]');
         const displayInput = activeField.querySelector('[data-media-display-input]');
         const fileInput = activeField.querySelector('[data-media-file-input]');
         const previewWrap = activeField.querySelector('[data-media-preview-wrap]');
         const previewImg = activeField.querySelector('[data-media-preview-img]');
         const selectedMeta = activeField.querySelector('[data-media-selected-meta]');
         const selectedName = activeField.querySelector('[data-media-selected-name]');
         const clearBtn = activeField.querySelector('[data-media-clear-selection]');
         const removeCheckbox = activeField.querySelector('[data-media-remove-checkbox]');

         if (selectedInput) {
            selectedInput.value = item.path;
            selectedInput.dispatchEvent(new Event('change', { bubbles: true }));
         }
         if (displayInput) {
            displayInput.value = item.name;
         }
         if (fileInput) {
            fileInput.value = '';
         }
         if (removeCheckbox) {
            removeCheckbox.checked = false;
         }
         if (previewImg && item.url) {
            previewImg.src = item.url;
            previewImg.classList.remove('d-none');
         }
         if (previewWrap) {
            previewWrap.classList.remove('d-none');
         }
         if (selectedName) {
            selectedName.textContent = item.name;
         }
         if (selectedMeta) {
            selectedMeta.classList.remove('d-none');
         }
         if (clearBtn) {
            clearBtn.classList.remove('d-none');
         }
      }

      function syncFolderOptions(folders, activeFolder, modules) {
         if (!folderSelect) return;
         const target = activeFolder || folderSelect.value || 'all';
         folderSelect.textContent = '';

         const baseOptions = [
            { value: 'all', label: 'Semua Media' },
            { value: 'uploaded', label: 'Unggahan Admin' },
            { value: 'assets', label: 'Aset Bawaan' },
         ];
         baseOptions.forEach(function (opt) {
            const el = document.createElement('option');
            el.value = opt.value;
            el.textContent = opt.label;
            folderSelect.appendChild(el);
         });

         (modules || []).forEach(function (m) {
            const el = document.createElement('option');
            el.value = 'module:' + m.label;
            el.textContent = 'Dipakai di: ' + m.label + ' (' + m.count + ')';
            folderSelect.appendChild(el);
         });

         (folders || []).forEach(function (f) {
            if (f.key === 'assets' || f.key === 'media') return;
            const el = document.createElement('option');
            el.value = f.key;
            el.textContent = 'Folder: ' + f.label + ' (' + f.count + ')';
            folderSelect.appendChild(el);
         });

         const stillExists = Array.from(folderSelect.options).some(function (o) {
            return o.value === target;
         });
         folderSelect.value = stillExists ? target : 'all';
      }

      function renderItems() {
         if (!gridEl) return;
         gridEl.textContent = '';

         if (currentItems.length === 0) {
            if (emptyEl) emptyEl.classList.remove('d-none');
            updateFooter();
            return;
         }

         if (emptyEl) emptyEl.classList.add('d-none');

         if (currentViewMode === 'list') {
            gridEl.className = 'd-flex flex-column gap-2';
         } else {
            gridEl.className = 'row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3';
         }

         currentItems.forEach(function (item) {
            const isSelected = Boolean(selectedItem && selectedItem.path === item.path);

            if (currentViewMode === 'list') {
               const rowBtn = document.createElement('button');
               rowBtn.type = 'button';
               rowBtn.className = 'admin-media-list-row' + (isSelected ? ' is-selected' : '');
               rowBtn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');

               const check = document.createElement('span');
               check.className = 'admin-media-check';
               check.setAttribute('aria-hidden', 'true');
               const checkIcon = document.createElement('i');
               checkIcon.className = 'bi bi-check-lg';
               check.appendChild(checkIcon);

               const thumb = document.createElement('span');
               thumb.className = 'admin-media-list-thumb';
               const img = document.createElement('img');
               img.src = item.url || '';
               img.alt = item.name;
               img.loading = 'lazy';
               thumb.appendChild(img);

               const textWrap = document.createElement('span');
               textWrap.className = 'flex-grow-1 min-w-0';
               const nameEl = document.createElement('span');
               nameEl.className = 'd-block small fw-medium text-truncate';
               nameEl.textContent = item.name;
               nameEl.title = item.path;
               const subEl = document.createElement('span');
               subEl.className = 'd-block text-body-secondary';
               subEl.style.fontSize = '0.75rem';
               subEl.textContent = item.folder_label + ' · ' + item.size_label;
               textWrap.appendChild(nameEl);
               textWrap.appendChild(subEl);

               rowBtn.appendChild(check);
               rowBtn.appendChild(thumb);
               rowBtn.appendChild(textWrap);

               rowBtn.addEventListener('click', function () {
                  selectedItem = item;
                  renderItems();
               });
               rowBtn.addEventListener('dblclick', function () {
                  selectedItem = item;
                  applySelectionToField(item);
                  if (typeof window.bootstrap !== 'undefined') {
                     window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                  }
               });

               gridEl.appendChild(rowBtn);
               return;
            }

            const col = document.createElement('div');
            col.className = 'col';

            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'admin-media-card' + (isSelected ? ' is-selected' : '');
            card.setAttribute('aria-pressed', isSelected ? 'true' : 'false');

            const check = document.createElement('span');
            check.className = 'admin-media-check';
            check.setAttribute('aria-hidden', 'true');
            const checkIcon = document.createElement('i');
            checkIcon.className = 'bi bi-check-lg';
            check.appendChild(checkIcon);

            const thumb = document.createElement('span');
            thumb.className = 'admin-media-card-thumb mb-2';
            const img = document.createElement('img');
            img.src = item.url || '';
            img.alt = item.name;
            img.loading = 'lazy';
            thumb.appendChild(img);

            const nameEl = document.createElement('span');
            nameEl.className = 'd-block small fw-medium text-truncate w-100';
            nameEl.textContent = item.name;
            nameEl.title = item.path;

            const metaEl = document.createElement('span');
            metaEl.className = 'd-block text-body-secondary text-truncate w-100';
            metaEl.style.fontSize = '0.72rem';
            metaEl.textContent = item.folder_label + ' · ' + item.size_label;

            card.appendChild(check);
            card.appendChild(thumb);
            card.appendChild(nameEl);
            card.appendChild(metaEl);

            card.addEventListener('click', function () {
               selectedItem = item;
               renderItems();
            });
            card.addEventListener('dblclick', function () {
               selectedItem = item;
               applySelectionToField(item);
               if (typeof window.bootstrap !== 'undefined') {
                  window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
               }
            });

            col.appendChild(card);
            gridEl.appendChild(col);
         });

         updateFooter();
      }

      async function loadMediaList(preserveSelectionPath, options) {
         if (!listUrl) return;
         if (fetchAbort) {
            fetchAbort.abort();
         }
         fetchAbort = typeof AbortController !== 'undefined' ? new AbortController() : null;

         if (loadingEl) loadingEl.classList.remove('d-none');
         if (emptyEl) emptyEl.classList.add('d-none');
         if (gridEl) gridEl.textContent = '';

         const opts = options || {};
         const params = new URLSearchParams();
         if (opts.folderOverride) {
            params.set('folder', opts.folderOverride);
            if (opts.preferredFolder) {
               params.set('preferred_folder', opts.preferredFolder);
            }
         } else if (folderSelect && folderSelect.value) {
            params.set('folder', folderSelect.value);
         }
         if (searchInput && searchInput.value.trim() !== '') params.set('q', searchInput.value.trim());
         if (sortSelect && sortSelect.value) params.set('sort', sortSelect.value);
         if (activeAllowIco) params.set('allow_ico', '1');

         try {
            const response = await fetch(listUrl + '?' + params.toString(), {
               headers: { 'Accept': 'application/json' },
               credentials: 'same-origin',
               signal: fetchAbort ? fetchAbort.signal : undefined,
            });
            if (!response.ok) {
               throw new Error('Gagal memuat galeri media.');
            }
            const data = await response.json();
            syncFolderOptions(data.folders || [], data.active_folder || null, data.modules || []);
            currentItems = Array.isArray(data.items) ? data.items : [];

            const targetPath = preserveSelectionPath || (selectedItem ? selectedItem.path : '');
            selectedItem = targetPath
               ? (currentItems.find(function (it) { return it.path === targetPath; }) || null)
               : null;

            renderItems();
         } catch (err) {
            if (err && err.name === 'AbortError') return;
            currentItems = [];
            selectedItem = null;
            renderItems();
            setUploadStatus('Gagal memuat daftar media. Silakan coba lagi.', true);
         } finally {
            if (loadingEl) loadingEl.classList.add('d-none');
         }
      }

      async function handleUploadFile(file) {
         if (!file || !uploadUrl) return;
         setUploadStatus('Mengunggah dan mengoptimalkan gambar...', false);
         if (uploadBtn) uploadBtn.disabled = true;

         const formData = new FormData();
         formData.append('file', file);
         formData.append('directory', activeDirectory);
         formData.append('profile', activeProfile);
         if (activeAllowIco) {
            formData.append('allow_ico', '1');
         }

         try {
            const response = await fetch(uploadUrl, {
               method: 'POST',
               headers: {
                  'X-CSRF-TOKEN': getCsrfToken(),
                  'Accept': 'application/json',
               },
               credentials: 'same-origin',
               body: formData,
            });

            const payload = await response.json().catch(function () { return {}; });
            if (!response.ok) {
               const errMsg = (payload.errors && payload.errors.file && payload.errors.file[0])
                  || payload.message
                  || 'Gagal mengunggah gambar.';
               throw new Error(errMsg);
            }

            const newItem = payload.item || null;
            setUploadStatus(payload.message || 'Gambar berhasil diunggah dan dipilih.', false);
            const currentFolder = folderSelect ? folderSelect.value : 'uploaded';
            const nextFolder = (currentFolder === 'all' || currentFolder === 'uploaded')
               ? currentFolder
               : 'uploaded';
            await loadMediaList(newItem ? newItem.path : '', { folderOverride: nextFolder });
         } catch (err) {
            setUploadStatus(err && err.message ? err.message : 'Gagal mengunggah gambar.', true);
         } finally {
            if (uploadBtn) uploadBtn.disabled = false;
            if (dropInput) dropInput.value = '';
         }
      }

      if (searchInput) {
         searchInput.addEventListener('input', function () {
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(function () {
               loadMediaList();
            }, 220);
         });
      }

      if (folderSelect) {
         folderSelect.addEventListener('change', function () {
            loadMediaList();
         });
      }

      if (sortSelect) {
         sortSelect.addEventListener('change', function () {
            loadMediaList();
         });
      }

      viewButtons.forEach(function (btn) {
         btn.addEventListener('click', function () {
            const mode = btn.getAttribute('data-media-view') === 'list' ? 'list' : 'grid';
            currentViewMode = mode;
            viewButtons.forEach(function (b) {
               b.classList.toggle('active', b === btn);
            });
            renderItems();
         });
      });

      if (uploadBtn && dropInput) {
         uploadBtn.addEventListener('click', function () {
            dropInput.click();
         });
         dropInput.addEventListener('change', function () {
            if (dropInput.files && dropInput.files[0]) {
               handleUploadFile(dropInput.files[0]);
            }
         });
      }

      if (dropzone) {
         ['dragenter', 'dragover'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (event) {
               event.preventDefault();
               dropzone.classList.add('is-dragover');
            });
         });
         ['dragleave', 'drop'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (event) {
               event.preventDefault();
               dropzone.classList.remove('is-dragover');
            });
         });
         dropzone.addEventListener('drop', function (event) {
            const files = event.dataTransfer ? event.dataTransfer.files : null;
            if (files && files[0]) {
               handleUploadFile(files[0]);
            }
         });
      }

      if (confirmBtn) {
         confirmBtn.addEventListener('click', function () {
            if (!selectedItem) return;
            applySelectionToField(selectedItem);
            if (typeof window.bootstrap !== 'undefined') {
               window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            }
         });
      }

      // Ikat seluruh komponen <x-admin.image-picker /> pada halaman aktif
      document.querySelectorAll('[data-media-picker]').forEach(function (field) {
         if (field.dataset.pickerBound === 'true') return;
         field.dataset.pickerBound = 'true';

         const openTriggers = Array.from(field.querySelectorAll('[data-media-picker-open]'));
         const displayInput = field.querySelector('[data-media-display-input]');
         const fileInput = field.querySelector('[data-media-file-input]');
         const selectedInput = field.querySelector('[data-media-selected-input]');
         const previewWrap = field.querySelector('[data-media-preview-wrap]');
         const previewImg = field.querySelector('[data-media-preview-img]');
         const selectedMeta = field.querySelector('[data-media-selected-meta]');
         const clearBtn = field.querySelector('[data-media-clear-selection]');
         const removeCheckbox = field.querySelector('[data-media-remove-checkbox]');

         const originalPreviewSrc = previewImg ? (previewImg.getAttribute('src') || '') : '';
         const originalDisplayValue = displayInput ? (displayInput.value || '') : '';
         const hadOriginalPreview = originalPreviewSrc !== '';

         function openMediaModal() {
            activeField = field;
            activeDirectory = field.getAttribute('data-directory') || 'media';
            activeProfile = field.getAttribute('data-profile') || 'standard';
            activeAllowIco = field.getAttribute('data-allow-ico') === '1';

            if (dropInput) {
               dropInput.accept = activeAllowIco ? '.ico,.jpg,.jpeg,.png,.webp' : '.jpg,.jpeg,.png,.webp';
            }
            if (searchInput) searchInput.value = '';
            if (folderSelect) folderSelect.value = 'all';
            setUploadStatus('', false);

            const currentPath = (selectedInput && selectedInput.value)
               || field.getAttribute('data-initial-path')
               || '';
            selectedItem = null;

            let preferredFolder = activeDirectory;
            if (currentPath !== '') {
               const normalized = currentPath.replace(/^\/+/, '');
               if (normalized.startsWith('assets/')) {
                  preferredFolder = 'assets';
               } else {
                  const slashIdx = normalized.lastIndexOf('/');
                  if (slashIdx > 0) {
                     preferredFolder = normalized.slice(0, slashIdx);
                  }
               }
            }

            if (typeof window.bootstrap !== 'undefined') {
               window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            }
            loadMediaList(currentPath, { folderOverride: 'auto', preferredFolder: preferredFolder });
         }

         openTriggers.forEach(function (trigger) {
            trigger.addEventListener('click', openMediaModal);
         });

         if (fileInput) {
            fileInput.addEventListener('change', function () {
               if (!fileInput.files || !fileInput.files[0]) return;
               if (selectedInput) selectedInput.value = '';
               if (selectedMeta) selectedMeta.classList.add('d-none');
               if (clearBtn) clearBtn.classList.add('d-none');
               if (removeCheckbox) removeCheckbox.checked = false;

               if (previewImg && window.URL && typeof window.URL.createObjectURL === 'function') {
                  previewImg.src = window.URL.createObjectURL(fileInput.files[0]);
                  previewImg.classList.remove('d-none');
                  if (previewWrap) previewWrap.classList.remove('d-none');
               }
            });
         }

         if (clearBtn) {
            clearBtn.addEventListener('click', function () {
               if (selectedInput) {
                  selectedInput.value = '';
                  selectedInput.dispatchEvent(new Event('change', { bubbles: true }));
               }
               if (displayInput) displayInput.value = originalDisplayValue;
               if (selectedMeta) selectedMeta.classList.add('d-none');
               clearBtn.classList.add('d-none');
               if (previewImg) {
                  if (hadOriginalPreview) {
                     previewImg.src = originalPreviewSrc;
                  } else {
                     previewImg.removeAttribute('src');
                     if (previewWrap) previewWrap.classList.add('d-none');
                  }
               }
            });
         }
      });
   }

   function initLiveAdminFilters() {
      document.querySelectorAll('form[data-live-filter-form]').forEach(function (form) {
         if (form.dataset.liveFilterBound === 'true') return;
         form.dataset.liveFilterBound = 'true';

         const resultsEl = document.querySelector('[data-live-filter-results]');
         if (!resultsEl) return;

         let debounceTimer = null;
         let activeAbort = null;

         function buildFilterUrl() {
            const url = new URL(form.action, window.location.origin);
            const formData = new FormData(form);
            formData.forEach(function (value, key) {
               const str = typeof value === 'string' ? value.trim() : '';
               if (str !== '') {
                  url.searchParams.set(key, str);
               }
            });
            return url.toString();
         }

         async function runLiveFilter(targetUrl, syncVariants) {
            if (activeAbort) {
               activeAbort.abort();
            }
            activeAbort = typeof AbortController !== 'undefined' ? new AbortController() : null;
            resultsEl.style.opacity = '0.6';

            try {
               const response = await fetch(targetUrl, {
                  headers: { 'X-Requested-With': 'XMLHttpRequest' },
                  credentials: 'same-origin',
                  signal: activeAbort ? activeAbort.signal : undefined,
               });
               if (response.redirected && response.url && response.url.indexOf('/login') !== -1) {
                  window.location.href = response.url;
                  return;
               }
               if (!response.ok) return;

               const html = await response.text();
               const doc = new DOMParser().parseFromString(html, 'text/html');

               const nextResults = doc.querySelector('[data-live-filter-results]');
               if (!nextResults) {
                  if (doc.querySelector('form[action*="/login"]')) {
                     window.location.href = response.url || '/login';
                  }
                  return;
               }
               resultsEl.replaceChildren(...Array.from(nextResults.childNodes).map(function (node) {
                  return document.importNode(node, true);
               }));

               const currentActions = form.querySelector('[data-live-filter-actions]');
               const nextActions = doc.querySelector('form[data-live-filter-form] [data-live-filter-actions]');
               if (currentActions && nextActions) {
                  currentActions.replaceChildren(...Array.from(nextActions.childNodes).map(function (node) {
                     return document.importNode(node, true);
                  }));
               }

               const currentExport = document.querySelector('[data-live-filter-export]');
               const nextExport = doc.querySelector('[data-live-filter-export]');
               if (currentExport && nextExport && nextExport.getAttribute('href')) {
                  currentExport.setAttribute('href', nextExport.getAttribute('href'));
               }

               if (syncVariants) {
                  ['variant_id', 'collection_id'].forEach(function (selectName) {
                     const currentSelect = form.querySelector('select[name="' + selectName + '"]');
                     const nextSelect = doc.querySelector('form[data-live-filter-form] select[name="' + selectName + '"]');
                     if (currentSelect && nextSelect) {
                        currentSelect.replaceChildren(...Array.from(nextSelect.childNodes).map(function (node) {
                           return document.importNode(node, true);
                        }));
                     }
                  });
               }

               initCatalogReorder();
               initCatalogStatusSwitches();
               syncThemeImagesIn(resultsEl);

               if (window.history && typeof window.history.replaceState === 'function') {
                  window.history.replaceState(null, '', targetUrl);
               }
            } catch (err) {
               if (err && err.name === 'AbortError') return;
            } finally {
               resultsEl.style.opacity = '';
            }
         }

         form.querySelectorAll('input[type="search"], input[type="text"]').forEach(function (input) {
            input.addEventListener('input', function () {
               window.clearTimeout(debounceTimer);
               debounceTimer = window.setTimeout(function () {
                  runLiveFilter(buildFilterUrl(), false);
               }, 320);
            });
         });

         form.querySelectorAll('select').forEach(function (select) {
            select.addEventListener('change', function () {
               const isBrandSelect = select.name === 'brand_id';
               if (isBrandSelect) {
                  const variantSelect = form.querySelector('select[name="variant_id"]');
                  if (variantSelect) {
                     variantSelect.value = '';
                  }
                  const collectionSelect = form.querySelector('select[name="collection_id"]');
                  if (collectionSelect) {
                     collectionSelect.value = '';
                  }
               }
               window.clearTimeout(debounceTimer);
               runLiveFilter(buildFilterUrl(), isBrandSelect);
            });
         });

         form.addEventListener('submit', function (event) {
            event.preventDefault();
            window.clearTimeout(debounceTimer);
            runLiveFilter(buildFilterUrl(), true);
         });
      });
   }

   function showAdminToast(message, tone) {
      const container = document.getElementById('adminToastContainer');
      if (!container || !message) return;

      // Batasi maksimal 3 toast aktif bersamaan agar layar tetap bersih
      while (container.children.length >= 3) {
         container.firstElementChild.remove();
      }

      const resolvedTone = tone === 'danger' ? 'danger' : tone === 'info' ? 'info' : 'success';
      const iconClass = resolvedTone === 'danger'
         ? 'bi-exclamation-octagon-fill text-danger'
         : resolvedTone === 'info'
            ? 'bi-info-circle-fill text-primary'
            : 'bi-check-circle-fill text-success';

      const toastEl = document.createElement('div');
      toastEl.className = 'toast admin-toast align-items-center';
      toastEl.setAttribute('role', resolvedTone === 'danger' ? 'alert' : 'status');
      toastEl.setAttribute('aria-live', resolvedTone === 'danger' ? 'assertive' : 'polite');
      toastEl.setAttribute('aria-atomic', 'true');

      const bodyWrap = document.createElement('div');
      bodyWrap.className = 'd-flex align-items-center';

      const body = document.createElement('div');
      body.className = 'toast-body d-flex align-items-center gap-2 py-2 px-3 flex-grow-1';

      const icon = document.createElement('i');
      icon.className = 'bi ' + iconClass + ' flex-shrink-0';
      icon.setAttribute('aria-hidden', 'true');

      const textSpan = document.createElement('span');
      textSpan.textContent = message;

      body.appendChild(icon);
      body.appendChild(textSpan);

      const closeBtn = document.createElement('button');
      closeBtn.type = 'button';
      closeBtn.className = 'btn-close shadow-none me-2 m-auto';
      closeBtn.setAttribute('data-bs-dismiss', 'toast');
      closeBtn.setAttribute('aria-label', 'Tutup notifikasi');

      bodyWrap.appendChild(body);
      bodyWrap.appendChild(closeBtn);
      toastEl.appendChild(bodyWrap);
      container.appendChild(toastEl);

      const delayMs = resolvedTone === 'danger' ? 4500 : 2600;
      if (typeof window.bootstrap !== 'undefined' && window.bootstrap.Toast) {
         const toast = window.bootstrap.Toast.getOrCreateInstance(toastEl, { delay: delayMs });
         toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.remove();
         }, { once: true });
         toast.show();
      } else {
         toastEl.classList.add('show');
         window.setTimeout(function () {
            toastEl.remove();
         }, delayMs);
      }
   }

   function initCatalogReorder() {
      document.querySelectorAll('tbody[data-sort-table]').forEach(function (tbody) {
         if (tbody.dataset.sortBound === 'true') return;
         tbody.dataset.sortBound = 'true';

         const sortUrl = tbody.getAttribute('data-sort-url') || '';
         if (!sortUrl) return;

         const isDraggable = tbody.getAttribute('data-sort-draggable') === '1';
         const card = tbody.closest('.card');
         const statusEl = card ? card.querySelector('[data-sort-status]') : null;
         const csrfMeta = document.querySelector('meta[name="csrf-token"]');
         const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

         let statusTimer = null;
         let draggedRow = null;

         function setSortStatus(text, tone) {
            if (!statusEl) return;
            window.clearTimeout(statusTimer);
            statusEl.textContent = text || '';
            statusEl.className = 'small ' + (
               tone === 'success' ? 'text-success fw-medium'
                  : tone === 'danger' ? 'text-danger fw-medium'
                     : 'text-body-secondary'
            );
            if (tone === 'success') {
               statusTimer = window.setTimeout(function () {
                  statusEl.textContent = '';
               }, 2500);
            }
         }

         function syncStepButtons() {
            if (!isDraggable) return;
            const rows = Array.from(tbody.querySelectorAll('tr[data-sort-id]'));
            rows.forEach(function (row, idx) {
               const upBtn = row.querySelector('[data-sort-move="up"]');
               const downBtn = row.querySelector('[data-sort-move="down"]');
               if (upBtn) upBtn.disabled = idx === 0;
               if (downBtn) downBtn.disabled = idx === rows.length - 1;
            });
         }

         async function persistOrder(items) {
            if (!items || items.length === 0) return;
            setSortStatus('Menyimpan urutan...', 'muted');

            try {
               const response = await fetch(sortUrl, {
                  method: 'PATCH',
                  headers: {
                     'Content-Type': 'application/json',
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': csrfToken,
                  },
                  credentials: 'same-origin',
                  body: JSON.stringify({ items: items }),
               });
               if (!response.ok) {
                  throw new Error('Gagal menyimpan urutan.');
               }
               setSortStatus('Urutan tersimpan.', 'success');
               if (!statusEl) {
                  showAdminToast('Urutan tampilan tersimpan.', 'success');
               }
            } catch (_) {
               setSortStatus('Gagal menyimpan urutan. Silakan coba lagi.', 'danger');
               if (!statusEl) {
                  showAdminToast('Gagal menyimpan urutan. Silakan coba lagi.', 'danger');
               }
            }
         }

         function renumberAndSave() {
            const rows = Array.from(tbody.querySelectorAll('tr[data-sort-id]'));
            const payload = [];
            rows.forEach(function (row, idx) {
               const id = parseInt(row.getAttribute('data-sort-id') || '0', 10);
               const nextOrder = idx + 1;
               const input = row.querySelector('[data-sort-input]');
               if (input) {
                  input.value = String(nextOrder);
               }
               if (id > 0) {
                  payload.push({ id: id, sort_order: nextOrder });
               }
            });
            syncStepButtons();
            persistOrder(payload);
         }

         function clearDropIndicators() {
            tbody.querySelectorAll('tr.is-drag-over-top, tr.is-drag-over-bottom').forEach(function (row) {
               row.classList.remove('is-drag-over-top', 'is-drag-over-bottom');
            });
         }

         // Input angka inline selalu aktif pada setiap baris
         tbody.addEventListener('change', function (event) {
            const input = event.target.closest('[data-sort-input]');
            if (!input) return;
            const id = parseInt(input.getAttribute('data-sort-item-id') || '0', 10);
            let value = parseInt(input.value, 10);
            if (Number.isNaN(value) || value < 0) value = 0;
            if (value > 9999) value = 9999;
            input.value = String(value);
            if (id > 0) {
               persistOrder([{ id: id, sort_order: value }]);
            }
         });

         tbody.addEventListener('keydown', function (event) {
            const input = event.target.closest('[data-sort-input]');
            if (!input || event.key !== 'Enter') return;
            event.preventDefault();
            input.blur();
         });

         if (!isDraggable) {
            return;
         }

         // Tombol naik/turun untuk keyboard & layar sentuh
         tbody.addEventListener('click', function (event) {
            const btn = event.target.closest('[data-sort-move]');
            if (!btn) return;
            const row = btn.closest('tr[data-sort-id]');
            if (!row) return;
            const dir = btn.getAttribute('data-sort-move');
            if (dir === 'up' && row.previousElementSibling) {
               tbody.insertBefore(row, row.previousElementSibling);
               renumberAndSave();
            } else if (dir === 'down' && row.nextElementSibling) {
               tbody.insertBefore(row.nextElementSibling, row);
               renumberAndSave();
            }
         });

         // Seret & lepas baris HTML5
         tbody.querySelectorAll('tr[data-sort-id]').forEach(function (row) {
            row.setAttribute('draggable', 'true');

            row.addEventListener('dragstart', function (event) {
               const targetTag = event.target && event.target.tagName ? event.target.tagName.toLowerCase() : '';
               if (targetTag === 'input' || targetTag === 'button' || targetTag === 'a' || targetTag === 'select' || targetTag === 'label') {
                  event.preventDefault();
                  return;
               }
               draggedRow = row;
               row.classList.add('is-dragging');
               if (event.dataTransfer) {
                  event.dataTransfer.effectAllowed = 'move';
                  event.dataTransfer.setData('text/plain', row.getAttribute('data-sort-id') || '');
               }
            });

            row.addEventListener('dragover', function (event) {
               if (!draggedRow || draggedRow === row) return;
               event.preventDefault();
               if (event.dataTransfer) {
                  event.dataTransfer.dropEffect = 'move';
               }
               clearDropIndicators();
               const rect = row.getBoundingClientRect();
               const after = (event.clientY - rect.top) > (rect.height / 2);
               row.classList.add(after ? 'is-drag-over-bottom' : 'is-drag-over-top');
            });

            row.addEventListener('drop', function (event) {
               if (!draggedRow || draggedRow === row) return;
               event.preventDefault();
               const rect = row.getBoundingClientRect();
               const after = (event.clientY - rect.top) > (rect.height / 2);
               if (after) {
                  tbody.insertBefore(draggedRow, row.nextElementSibling);
               } else {
                  tbody.insertBefore(draggedRow, row);
               }
               clearDropIndicators();
               renumberAndSave();
            });

            row.addEventListener('dragend', function () {
               if (draggedRow) {
                  draggedRow.classList.remove('is-dragging');
                  draggedRow = null;
               }
               clearDropIndicators();
            });
         });

         syncStepButtons();
      });
   }

   function initCatalogStatusSwitches() {
      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') || '' : '';

      document.querySelectorAll('input[data-status-toggle]').forEach(function (checkbox) {
         if (checkbox.dataset.statusBound === 'true') return;
         checkbox.dataset.statusBound = 'true';

         checkbox.addEventListener('change', async function () {
            const url = checkbox.getAttribute('data-status-url') || '';
            if (!url) return;

            const nextState = checkbox.checked;
            const onLabel = checkbox.getAttribute('data-status-on-label') || 'Aktif';
            const offLabel = checkbox.getAttribute('data-status-off-label') || 'Nonaktif';
            const wrapper = checkbox.closest('.form-switch');
            const labelEl = wrapper ? wrapper.querySelector('[data-status-label]') : null;
            const row = checkbox.closest('tr');
            const previewLink = row ? row.querySelector('[data-public-preview-link]') : null;
            const card = checkbox.closest('.card');
            const resultsContainer = checkbox.closest('[data-live-filter-results]');
            const statusEl = (card ? card.querySelector('[data-sort-status]') : null)
               || (resultsContainer ? resultsContainer.querySelector('[data-sort-status]') : null);

            function syncLabel(isActive) {
               if (labelEl) {
                  labelEl.textContent = isActive ? onLabel : offLabel;
                  labelEl.classList.toggle('text-success', isActive);
                  labelEl.classList.toggle('text-body-secondary', !isActive);
               }
               if (previewLink) {
                  previewLink.classList.toggle('d-none', !isActive);
               }
            }

            checkbox.disabled = true;
            syncLabel(nextState);
            if (statusEl) {
               statusEl.textContent = 'Menyimpan status...';
               statusEl.className = 'small text-body-secondary';
            }

            try {
               const response = await fetch(url, {
                  method: 'PATCH',
                  headers: {
                     'Content-Type': 'application/json',
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': csrfToken,
                  },
                  credentials: 'same-origin',
                  body: JSON.stringify({ is_active: nextState }),
               });
               const payload = await response.json().catch(function () { return {}; });
               if (!response.ok) {
                  throw new Error(payload.message || 'Gagal memperbarui status.');
               }
               const confirmed = Boolean(payload.is_active);
               checkbox.checked = confirmed;
               syncLabel(confirmed);
               const successMessage = payload.message || 'Status tersimpan.';
               if (statusEl) {
                  statusEl.textContent = successMessage;
                  statusEl.className = 'small text-success fw-medium';
                  window.setTimeout(function () {
                     if (statusEl.textContent === successMessage) {
                        statusEl.textContent = '';
                     }
                  }, 2500);
               } else {
                  showAdminToast(successMessage, 'success');
               }
            } catch (_) {
               checkbox.checked = !nextState;
               syncLabel(!nextState);
               const errorMessage = 'Gagal memperbarui status. Silakan coba lagi.';
               if (statusEl) {
                  statusEl.textContent = errorMessage;
                  statusEl.className = 'small text-danger fw-medium';
               } else {
                  showAdminToast(errorMessage, 'danger');
               }
            } finally {
               checkbox.disabled = false;
            }
         });
      });
   }

   function syncThemeImagesIn(root) {
      if (!root) return;
      const theme = document.documentElement.getAttribute('data-bs-theme') || 'light';
      const attr = theme === 'dark' ? 'data-img-theme-dark' : 'data-img-theme-light';
      root.querySelectorAll('img[' + attr + ']').forEach(function (img) {
         const target = img.getAttribute(attr);
         if (target) img.setAttribute('src', target);
      });
   }

   function initConfirmForms() {
      if (document.body.dataset.confirmFormsBound === 'true') return;
      document.body.dataset.confirmFormsBound = 'true';

      const modalEl = document.getElementById('adminConfirmModal');
      const titleEl = modalEl ? modalEl.querySelector('[data-confirm-title]') : null;
      const msgEl = modalEl ? modalEl.querySelector('[data-confirm-message]') : null;
      const badgeEl = modalEl ? modalEl.querySelector('[data-confirm-badge]') : null;
      const iconEl = modalEl ? modalEl.querySelector('[data-confirm-icon]') : null;
      const acceptBtn = modalEl ? modalEl.querySelector('[data-confirm-accept]') : null;

      let pendingForm = null;

      if (modalEl) {
         modalEl.addEventListener('hidden.bs.modal', function () {
            pendingForm = null;
         });
      }

      if (acceptBtn && modalEl) {
         acceptBtn.addEventListener('click', function () {
            const targetForm = pendingForm;
            pendingForm = null;

            if (typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal) {
               window.bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            }

            if (targetForm) {
               targetForm.dataset.confirmApproved = 'true';
               if (typeof targetForm.requestSubmit === 'function') {
                  targetForm.requestSubmit();
               } else {
                  targetForm.submit();
               }
            }
         });
      }

      document.addEventListener('submit', function (event) {
         const form = event.target;
         if (!(form instanceof HTMLFormElement)) return;

         if (form.dataset.confirmApproved === 'true') {
            delete form.dataset.confirmApproved;
            return;
         }

         const message = form.getAttribute('data-confirm');
         if (!message) return;

         if (!modalEl || typeof window.bootstrap === 'undefined' || !window.bootstrap.Modal) {
            if (!window.confirm(message)) {
               event.preventDefault();
            }
            return;
         }

         event.preventDefault();
         pendingForm = form;

         const methodOverride = form.querySelector('input[name="_method"]');
         const isDelete = (methodOverride && (methodOverride.value || '').toUpperCase() === 'DELETE')
            || form.getAttribute('data-confirm-tone') === 'danger';

         if (titleEl) {
            titleEl.textContent = form.getAttribute('data-confirm-title') || (isDelete ? 'Konfirmasi Hapus' : 'Konfirmasi Aksi');
         }
         if (msgEl) {
            msgEl.textContent = message;
         }
         if (badgeEl) {
            badgeEl.className = 'admin-icon-badge mx-auto mb-3 ' + (isDelete ? 'admin-tone-rose' : 'admin-tone-blue');
         }
         if (iconEl) {
            iconEl.className = isDelete ? 'bi bi-exclamation-triangle' : 'bi bi-question-circle';
         }
         if (acceptBtn) {
            acceptBtn.className = 'btn btn-sm px-3 ' + (isDelete ? 'btn-danger' : 'btn-primary');
            acceptBtn.textContent = form.getAttribute('data-confirm-label') || (isDelete ? 'Ya, Hapus' : 'Ya, Lanjutkan');
         }

         window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
      });
   }

   function initCopyButtons() {
      if (document.body.dataset.copyButtonsBound === 'true') return;
      document.body.dataset.copyButtonsBound = 'true';

      async function copyToClipboard(text) {
         if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
         }
         const ta = document.createElement('textarea');
         ta.value = text;
         ta.setAttribute('readonly', '');
         ta.style.position = 'fixed';
         ta.style.opacity = '0';
         document.body.appendChild(ta);
         ta.select();
         document.execCommand('copy');
         document.body.removeChild(ta);
      }

      document.addEventListener('click', async function (event) {
         const btn = event.target instanceof Element ? event.target.closest('[data-copy-text]') : null;
         if (!btn) return;

         const text = btn.getAttribute('data-copy-text') || '';
         if (!text) return;

         const icon = btn.querySelector('i');
         const originalIconClass = icon ? icon.className : '';
         const originalTitle = btn.getAttribute('title') || '';

         try {
            await copyToClipboard(text);
            if (icon) icon.className = 'bi bi-check-lg text-success';
            btn.setAttribute('title', 'Tautan disalin!');
            showAdminToast('Tautan berhasil disalin.', 'success');
            window.setTimeout(function () {
               if (icon && originalIconClass) icon.className = originalIconClass;
               btn.setAttribute('title', originalTitle);
            }, 1800);
         } catch (_) {
            showAdminToast('Gagal menyalin tautan.', 'danger');
         }
      });
   }

   function initVcardForm() {
      const form = document.querySelector('form[data-vcard-form]');
      if (!form || form.dataset.vcardFormBound === 'true') return;
      form.dataset.vcardFormBound = 'true';

      const isEdit = form.getAttribute('data-vcard-is-edit') === '1';
      const shortNameInput = form.querySelector('[data-vcard-short-name]');
      const slugInput = form.querySelector('[data-vcard-slug]');
      const photoInput = form.querySelector('[data-vcard-photo-input]');
      const photoPreview = form.querySelector('[data-vcard-photo-preview]');
      const removePhotoCheckbox = form.querySelector('#remove_photo');

      let slugTouched = isEdit || (slugInput && slugInput.value.trim() !== '');

      function slugify(value) {
         return value
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '')
            .slice(0, 80);
      }

      if (slugInput) {
         slugInput.addEventListener('input', function () {
            slugTouched = slugInput.value.trim() !== '';
         });
      }

      if (shortNameInput && slugInput) {
         shortNameInput.addEventListener('input', function () {
            if (!slugTouched) {
               slugInput.value = slugify(shortNameInput.value);
            }
         });
      }

      if (photoInput && photoPreview) {
         let objectUrl = null;
         photoInput.addEventListener('change', function () {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;
            if (objectUrl) {
               URL.revokeObjectURL(objectUrl);
            }
            objectUrl = URL.createObjectURL(file);
            photoPreview.removeAttribute('data-img-theme-light');
            photoPreview.removeAttribute('data-img-theme-dark');
            photoPreview.className = 'w-100 h-100 object-fit-cover';
            photoPreview.src = objectUrl;
            if (removePhotoCheckbox) {
               removePhotoCheckbox.checked = false;
            }
         });
      }

      if (removePhotoCheckbox && photoPreview) {
         const originalSrc = photoPreview.getAttribute('src') || '';
         const originalClass = photoPreview.className;

         function syncRemovePreview() {
            if (removePhotoCheckbox.checked) {
               const light = photoPreview.getAttribute('data-fallback-light') || '';
               const dark = photoPreview.getAttribute('data-fallback-dark') || light;
               const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
               photoPreview.setAttribute('data-img-theme-light', light);
               photoPreview.setAttribute('data-img-theme-dark', dark);
               photoPreview.className = 'admin-vcard-avatar-fallback object-fit-contain';
               photoPreview.src = isDark ? dark : light;
               if (photoInput) photoInput.value = '';
            } else {
               photoPreview.removeAttribute('data-img-theme-light');
               photoPreview.removeAttribute('data-img-theme-dark');
               photoPreview.className = originalClass;
               photoPreview.src = originalSrc;
            }
         }

         removePhotoCheckbox.addEventListener('change', syncRemovePreview);
         if (removePhotoCheckbox.checked) {
            syncRemovePreview();
         }
      }
   }

   function initSettingsTabs() {
      const tabList = document.querySelector('[data-admin-settings-tabs]');
      if (!tabList || tabList.dataset.tabsBound === 'true') return;
      tabList.dataset.tabsBound = 'true';

      const hiddenInput = document.getElementById('settingsActiveTabInput');
      tabList.querySelectorAll('button[data-settings-tab-key]').forEach(function (btn) {
         btn.addEventListener('shown.bs.tab', function () {
            const key = btn.getAttribute('data-settings-tab-key') || '';
            if (hiddenInput && key) {
               hiddenInput.value = key;
            }
            if (key && window.history && typeof window.history.replaceState === 'function') {
               const url = new URL(window.location.href);
               url.searchParams.set('tab', key);
               window.history.replaceState(null, '', url.toString());
            }
         });
      });
   }

   function initSidebarNavSearch() {
      const sidebar = document.getElementById('adminSidebar');
      const input = sidebar ? sidebar.querySelector('[data-sidebar-search]') : null;
      const nav = sidebar ? sidebar.querySelector('[data-sidebar-nav]') : null;
      if (!sidebar || !input || !nav || input.dataset.bound === 'true') {
         return;
      }
      input.dataset.bound = 'true';

      const clearBtn = sidebar.querySelector('[data-sidebar-search-clear]');
      const kbdBadge = sidebar.querySelector('[data-sidebar-search-kbd]');
      const emptyState = nav.querySelector('[data-sidebar-search-empty]');
      const leaves = Array.from(nav.querySelectorAll('li[data-sidebar-leaf]'));
      const branches = Array.from(nav.querySelectorAll('li[data-sidebar-branch]'));
      const groups = Array.from(nav.querySelectorAll('ul[data-sidebar-group]'));
      const dividers = Array.from(nav.querySelectorAll('[data-sidebar-divider]'));

      // Proses cabang dari terdalam ke terluar agar pohon 2 tingkat akurat
      const branchesBottomUp = branches.slice().reverse();

      let savedBranchState = null;
      let selectedIndex = -1;

      function normalizeText(value) {
         return (value || '').toLowerCase().replace(/\s+/g, ' ').trim();
      }

      function buildLeafIndex(leafLi) {
         const link = leafLi.querySelector('a.nav-link');
         const parts = [];
         if (link) {
            parts.push(link.textContent || '');
            parts.push(link.getAttribute('data-nav-keywords') || '');
         }
         let parentBranch = leafLi.parentElement ? leafLi.parentElement.closest('li[data-sidebar-branch]') : null;
         while (parentBranch) {
            const toggle = parentBranch.querySelector(':scope > button.admin-tree-toggle');
            if (toggle) {
               parts.push(toggle.textContent || '');
            }
            parentBranch = parentBranch.parentElement ? parentBranch.parentElement.closest('li[data-sidebar-branch]') : null;
         }
         return normalizeText(parts.join(' '));
      }

      const leafEntries = leaves.map(function (leafLi, idx) {
         const link = leafLi.querySelector('a.nav-link');
         if (link && !link.id) {
            link.id = 'adminSidebarNavItem' + idx;
         }
         return {
            li: leafLi,
            link: link,
            haystack: buildLeafIndex(leafLi),
         };
      });

      function getVisibleLinks() {
         return leafEntries
            .filter(function (entry) {
               if (!entry.link || entry.li.classList.contains('d-none')) {
                  return false;
               }
               // Pastikan tidak berada di dalam cabang collapse yang sedang tertutup
               let collapse = entry.li.closest('.collapse');
               while (collapse && nav.contains(collapse)) {
                  if (!collapse.classList.contains('show')) {
                     return false;
                  }
                  const parentLi = collapse.parentElement;
                  collapse = parentLi && parentLi.parentElement ? parentLi.parentElement.closest('.collapse') : null;
               }
               return true;
            })
            .map(function (entry) {
               return entry.link;
            });
      }

      function clearSelection() {
         leafEntries.forEach(function (entry) {
            if (entry.link) {
               entry.link.classList.remove('is-search-selected');
            }
         });
         selectedIndex = -1;
      }

      function setSelection(nextIndex, shouldScroll) {
         const visibleLinks = getVisibleLinks();
         leafEntries.forEach(function (entry) {
            if (entry.link) {
               entry.link.classList.remove('is-search-selected');
            }
         });

         if (visibleLinks.length === 0 || nextIndex < 0) {
            selectedIndex = -1;
            return;
         }

         const clamped = ((nextIndex % visibleLinks.length) + visibleLinks.length) % visibleLinks.length;
         selectedIndex = clamped;
         const activeLink = visibleLinks[clamped];
         activeLink.classList.add('is-search-selected');
         if (shouldScroll && typeof activeLink.scrollIntoView === 'function') {
            activeLink.scrollIntoView({ block: 'nearest' });
         }
      }

      function snapshotBranches() {
         savedBranchState = branches.map(function (branchLi) {
            const toggle = branchLi.querySelector(':scope > button.admin-tree-toggle');
            const collapse = branchLi.querySelector(':scope > .collapse');
            return {
               toggle: toggle,
               collapse: collapse,
               isOpen: collapse ? collapse.classList.contains('show') : false,
            };
         });
      }

      function restoreBranches() {
         if (!savedBranchState) return;
         savedBranchState.forEach(function (entry) {
            if (entry.collapse) {
               entry.collapse.classList.toggle('show', entry.isOpen);
            }
            if (entry.toggle) {
               entry.toggle.classList.toggle('collapsed', !entry.isOpen);
               entry.toggle.setAttribute('aria-expanded', entry.isOpen ? 'true' : 'false');
            }
         });
         savedBranchState = null;
      }

      function applyFilter() {
         const query = normalizeText(input.value);
         const hasQuery = query !== '';

         if (clearBtn) {
            clearBtn.classList.toggle('d-none', !hasQuery);
         }
         if (kbdBadge) {
            kbdBadge.classList.toggle('d-none', hasQuery);
         }

         if (!hasQuery) {
            leaves.forEach(function (li) {
               li.classList.remove('d-none');
            });
            branches.forEach(function (li) {
               li.classList.remove('d-none');
            });
            groups.forEach(function (ul) {
               ul.classList.remove('d-none');
            });
            dividers.forEach(function (hr) {
               hr.classList.remove('d-none');
            });
            if (emptyState) {
               emptyState.classList.add('d-none');
            }
            restoreBranches();
            clearSelection();
            return;
         }

         if (!savedBranchState) {
            snapshotBranches();
         }

         const tokens = query.split(' ').filter(Boolean);
         let visibleCount = 0;

         leafEntries.forEach(function (entry) {
            const matched = tokens.every(function (token) {
               return entry.haystack.indexOf(token) !== -1;
            });
            entry.li.classList.toggle('d-none', !matched);
            if (matched) {
               visibleCount += 1;
            }
         });

         branchesBottomUp.forEach(function (branchLi) {
            const collapse = branchLi.querySelector(':scope > .collapse');
            const toggle = branchLi.querySelector(':scope > button.admin-tree-toggle');
            const hasVisibleLeaf = branchLi.querySelector('li[data-sidebar-leaf]:not(.d-none)') !== null;

            branchLi.classList.toggle('d-none', !hasVisibleLeaf);
            if (hasVisibleLeaf) {
               if (collapse) {
                  collapse.classList.add('show');
               }
               if (toggle) {
                  toggle.classList.remove('collapsed');
                  toggle.setAttribute('aria-expanded', 'true');
               }
            }
         });

         groups.forEach(function (ul) {
            const hasVisibleItem = ul.querySelector(':scope > li:not(.d-none)') !== null;
            ul.classList.toggle('d-none', !hasVisibleItem);
         });

         dividers.forEach(function (hr) {
            hr.classList.add('d-none');
         });

         if (emptyState) {
            emptyState.classList.toggle('d-none', visibleCount > 0);
         }

         if (visibleCount > 0) {
            setSelection(0, false);
         } else {
            clearSelection();
         }
      }

      input.addEventListener('input', applyFilter);

      input.addEventListener('blur', function () {
         if (normalizeText(input.value) === '') {
            clearSelection();
         }
      });

      input.addEventListener('keydown', function (event) {
         if (event.key === 'ArrowDown') {
            const visibleLinks = getVisibleLinks();
            if (visibleLinks.length > 0) {
               event.preventDefault();
               setSelection(selectedIndex < 0 ? 0 : selectedIndex + 1, true);
            }
            return;
         }

         if (event.key === 'ArrowUp') {
            const visibleLinks = getVisibleLinks();
            if (visibleLinks.length > 0) {
               event.preventDefault();
               setSelection(selectedIndex <= 0 ? visibleLinks.length - 1 : selectedIndex - 1, true);
            }
            return;
         }

         if (event.key === 'Escape') {
            if (input.value !== '') {
               event.preventDefault();
               input.value = '';
               applyFilter();
            } else {
               clearSelection();
               input.blur();
            }
            return;
         }

         if (event.key === 'Enter') {
            const visibleLinks = getVisibleLinks();
            if (visibleLinks.length === 0) {
               return;
            }
            if (selectedIndex >= 0 && visibleLinks[selectedIndex]) {
               event.preventDefault();
               visibleLinks[selectedIndex].click();
               return;
            }
            if (normalizeText(input.value) !== '') {
               event.preventDefault();
               visibleLinks[0].click();
            }
         }
      });

      if (clearBtn) {
         clearBtn.addEventListener('click', function () {
            input.value = '';
            applyFilter();
            input.focus();
         });
      }

      // Pintasan keyboard Ctrl+K / Cmd+K untuk langsung mencari menu
      document.addEventListener('keydown', function (event) {
         if ((event.ctrlKey || event.metaKey) && !event.altKey && event.key.toLowerCase() === 'k') {
            event.preventDefault();

            const isDesktop = window.matchMedia && window.matchMedia('(min-width: 992px)').matches;
            if (isDesktop) {
               if (document.body.classList.contains('sidebar-collapsed')) {
                  setSidebarCollapsed(false);
                  const toggleBtn = document.querySelector('[data-sidebar-toggle]');
                  if (toggleBtn) {
                     syncToggleButton(toggleBtn, false);
                  }
               }
               input.focus();
               input.select();
               return;
            }

            if (typeof window.bootstrap !== 'undefined' && window.bootstrap.Offcanvas) {
               const offcanvas = window.bootstrap.Offcanvas.getOrCreateInstance(sidebar);
               if (sidebar.classList.contains('show')) {
                  input.focus();
                  input.select();
               } else {
                  sidebar.addEventListener('shown.bs.offcanvas', function onShown() {
                     input.focus();
                     input.select();
                  }, { once: true });
                  offcanvas.show();
               }
            }
         }
      });
   }

   function initVcardQrModal() {
      const modalEl = document.getElementById('adminVcardQrModal');
      if (!modalEl || modalEl.dataset.bound === 'true') {
         return;
      }
      modalEl.dataset.bound = 'true';

      const nameEl = modalEl.querySelector('[data-qr-name]');
      const urlLabelEl = modalEl.querySelector('[data-qr-url-label]');
      const imgEl = modalEl.querySelector('[data-qr-image]');
      const downloadSvgEl = modalEl.querySelector('[data-qr-download-svg]');
      const downloadPngBtn = modalEl.querySelector('[data-qr-download-png]');
      const copyBtn = modalEl.querySelector('[data-qr-copy]');

      let currentSvgUrl = '';
      let currentSlug = 'vcard';
      const qrPlaceholderSrc = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'/%3E";

      modalEl.addEventListener('hidden.bs.modal', function () {
         if (imgEl) {
            imgEl.src = qrPlaceholderSrc;
         }
         currentSvgUrl = '';
      });

      document.addEventListener('click', function (event) {
         const trigger = event.target instanceof Element ? event.target.closest('[data-vcard-qr-trigger]') : null;
         if (!trigger) return;

         const fullName = trigger.getAttribute('data-qr-name') || 'vCard';
         const slug = trigger.getAttribute('data-qr-slug') || 'vcard';
         const publicUrl = trigger.getAttribute('data-qr-public-url') || '';
         const svgUrl = trigger.getAttribute('data-qr-svg-url') || '';
         const downloadUrl = trigger.getAttribute('data-qr-download-url') || svgUrl;

         currentSvgUrl = svgUrl;
         currentSlug = slug.replace(/[^a-z0-9\-]/gi, '').toLowerCase() || 'vcard';

         if (nameEl) nameEl.textContent = fullName;
         if (urlLabelEl) urlLabelEl.textContent = publicUrl;
         if (imgEl) {
            imgEl.src = qrPlaceholderSrc;
            imgEl.alt = 'QR Code vCard ' + fullName;
            imgEl.src = svgUrl;
         }
         if (downloadSvgEl) {
            downloadSvgEl.setAttribute('href', downloadUrl);
         }
         if (copyBtn) {
            copyBtn.setAttribute('data-copy-text', publicUrl);
         }

         if (typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
         }
      });

      if (downloadPngBtn) {
         downloadPngBtn.addEventListener('click', async function () {
            if (!currentSvgUrl) return;
            downloadPngBtn.disabled = true;

            try {
               const response = await fetch(currentSvgUrl, { credentials: 'same-origin' });
               const contentType = (response.headers.get('content-type') || '').toLowerCase();
               if (!response.ok || contentType.indexOf('image/svg+xml') === -1) {
                  throw new Error('Gagal memuat berkas SVG QR Code.');
               }
               const svgText = await response.text();
               const svgBlob = new Blob([svgText], { type: 'image/svg+xml;charset=utf-8' });
               const objectUrl = URL.createObjectURL(svgBlob);

               try {
                  await new Promise(function (resolve, reject) {
                     const img = new Image();
                     img.onload = function () {
                        const size = 1024;
                        const canvas = document.createElement('canvas');
                        canvas.width = size;
                        canvas.height = size;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) {
                           reject(new Error('Canvas unavailable'));
                           return;
                        }
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, size, size);
                        ctx.imageSmoothingEnabled = false;
                        ctx.drawImage(img, 0, 0, size, size);

                        const pngUrl = canvas.toDataURL('image/png');
                        const link = document.createElement('a');
                        link.href = pngUrl;
                        link.download = 'qr-vcard-' + currentSlug + '.png';
                        document.body.appendChild(link);
                        link.click();
                        link.remove();
                        resolve();
                     };
                     img.onerror = reject;
                     img.src = objectUrl;
                  });
               } finally {
                  URL.revokeObjectURL(objectUrl);
               }
            } catch (_) {
               // Fallback: arahkan ke unduhan SVG jika browser membatasi canvas
               if (downloadSvgEl && downloadSvgEl.href) {
                  window.location.href = downloadSvgEl.href;
               }
            } finally {
               downloadPngBtn.disabled = false;
            }
         });
      }
   }

   function initAdminFormSafety() {
      const mainEl = document.querySelector('.admin-main');
      if (!mainEl || mainEl.dataset.formSafetyBound === 'true') {
         return;
      }
      mainEl.dataset.formSafetyBound = 'true';

      const guardedForms = Array.from(mainEl.querySelectorAll('form')).filter(function (form) {
         if (form.closest('.modal')) return false;
         if (form.hasAttribute('data-no-dirty-guard') || form.hasAttribute('data-live-filter-form')) return false;
         if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return false;

         const methodOverride = form.querySelector('input[name="_method"]');
         const overrideVal = methodOverride ? (methodOverride.value || '').toUpperCase() : '';
         if (overrideVal === 'DELETE' || overrideVal === 'PATCH') return false;

         return form.querySelector('input:not([type="hidden"]):not([type="submit"]):not([type="button"]), textarea, select, [contenteditable="true"]') !== null;
      });

      if (guardedForms.length === 0) {
         return;
      }

      let isSubmitting = false;

      guardedForms.forEach(function (form) {
         function markDirty() {
            form.dataset.isDirty = 'true';
         }

         form.addEventListener('input', markDirty);
         form.addEventListener('change', markDirty);
      });

      // Tandai sedang menyimpan hanya jika submit tidak dibatalkan (mis. oleh konfirmasi data-confirm)
      document.addEventListener('submit', function (event) {
         if (event.defaultPrevented) return;
         const form = event.target instanceof HTMLFormElement ? event.target : null;
         if (!form || guardedForms.indexOf(form) === -1) return;
         isSubmitting = true;
         form.dataset.isDirty = 'false';
      });

      window.addEventListener('beforeunload', function (event) {
         if (isSubmitting) return;
         const hasDirty = guardedForms.some(function (form) {
            return form.dataset.isDirty === 'true';
         });
         if (!hasDirty) return;
         event.preventDefault();
         event.returnValue = '';
      });

      // Pintasan Ctrl+S / Cmd+S untuk menyimpan form aktif di halaman admin
      document.addEventListener('keydown', function (event) {
         if ((event.ctrlKey || event.metaKey) && !event.altKey && !event.shiftKey && event.key.toLowerCase() === 's') {
            if (document.querySelector('.modal.show')) return;
            const activeEl = document.activeElement;
            let targetForm = activeEl instanceof Element ? activeEl.closest('form') : null;
            if (!targetForm || guardedForms.indexOf(targetForm) === -1) {
               targetForm = guardedForms.length === 1 ? guardedForms[0] : guardedForms.find(function (f) {
                  return f.dataset.isDirty === 'true';
               }) || null;
            }
            if (!targetForm) return;

            event.preventDefault();
            if (typeof targetForm.requestSubmit === 'function') {
               targetForm.requestSubmit();
            } else {
               const submitBtn = targetForm.querySelector('button[type="submit"], input[type="submit"]');
               if (submitBtn) {
                  submitBtn.click();
               } else {
                  targetForm.submit();
               }
            }
         }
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
      initLiveAdminFilters();
      initMediaLibraryModal();
      initCatalogReorder();
      initCatalogStatusSwitches();
      initConfirmForms();
      initCopyButtons();
      initVcardForm();
      initVcardQrModal();
      initSettingsTabs();
      initSidebarNavSearch();
      initAdminFormSafety();
   }

   initAdmin();
})();
