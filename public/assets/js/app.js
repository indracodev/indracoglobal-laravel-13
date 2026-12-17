/**
 * ==========================================================================
 * Script Khusus Halaman Publik (layouts/app.blade.php)
 * ==========================================================================
 */
(function () {
   'use strict';

   const SCROLL_DELTA = 8;
   const MEGA_CLOSE_DELAY_MS = 120;

   let globalListenersBound = false;
   let megaCloseTimer = null;
   let lastScrollY = 0;
   let scrollTicking = false;

   function revealSlotFallback(img) {
      img.hidden = true;
      const parent = img.parentElement;
      if (!parent) return;
      const fallback = parent.querySelector('.img-slot-fallback');
      if (fallback instanceof HTMLElement) {
         fallback.hidden = false;
      }
   }

   function hideSlotFallback(img) {
      const parent = img.parentElement;
      if (!parent) return;
      const fallback = parent.querySelector('.img-slot-fallback');
      if (fallback instanceof HTMLElement) {
         fallback.hidden = true;
      }
   }

   function hideBrokenImageSlots() {
      document.querySelectorAll('img.img-slot').forEach(function (img) {
         const src = (img.getAttribute('src') || '').trim();
         if (!src || src === '#' || (img.complete && img.naturalWidth === 0)) {
            revealSlotFallback(img);
         } else if (img.complete && img.naturalWidth > 0) {
            hideSlotFallback(img);
         }
      });
   }

   function cancelMegaCloseTimer() {
      if (megaCloseTimer !== null) {
         clearTimeout(megaCloseTimer);
         megaCloseTimer = null;
      }
   }

   function getMegaMenuBackdrop() {
      if (!document.querySelector('[data-mega-dropdown]')) return null;

      let backdrop = document.querySelector('.mega-menu-backdrop');
      if (!backdrop) {
         backdrop = document.createElement('div');
         backdrop.className = 'mega-menu-backdrop';
         backdrop.setAttribute('aria-hidden', 'true');
         document.body.appendChild(backdrop);
      }
      return backdrop;
   }

   function syncMegaMenuBackdrop() {
      const backdrop = getMegaMenuBackdrop();
      if (!backdrop) return;

      const hasOpenDropdown = Boolean(document.querySelector('[data-mega-dropdown].is-open'));
      backdrop.classList.toggle('show', hasOpenDropdown);
   }

   function setMegaDropdownState(dropdown, isOpen, skipBackdropSync) {
      const toggle = dropdown.querySelector('[data-mega-toggle]');
      const menu = dropdown.querySelector(':scope > .dropdown-menu');
      if (!toggle || !menu) return;

      dropdown.classList.toggle('is-open', isOpen);
      menu.classList.toggle('show', isOpen);
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

      if (!skipBackdropSync) {
         syncMegaMenuBackdrop();
      }
   }

   function closeAllMegaDropdowns(exceptDropdown, skipBackdropSync) {
      document.querySelectorAll('[data-mega-dropdown].is-open').forEach(function (dropdown) {
         if (dropdown !== exceptDropdown) {
            setMegaDropdownState(dropdown, false, true);
         }
      });

      if (!skipBackdropSync) {
         syncMegaMenuBackdrop();
      }
   }

   function setTabPairState(tablist, activeTab) {
      const tabs = Array.from(tablist.querySelectorAll(':scope > [data-mega-tab]'));
      tabs.forEach(function (tab) {
         const isCurrent = tab === activeTab;
         tab.classList.toggle('active', isCurrent);
         tab.setAttribute('aria-selected', isCurrent ? 'true' : 'false');

         const targetSelector = tab.getAttribute('data-bs-target');
         if (!targetSelector) return;
         const pane = document.querySelector(targetSelector);
         if (pane) {
            pane.classList.toggle('show', isCurrent);
            pane.classList.toggle('active', isCurrent);
         }
      });
   }

   function syncMegaMenuTabs(dropdown) {
      if (!dropdown) return;

      const currentTab = dropdown.querySelector('[data-mega-tab][aria-current="page"]');
      const ancestorTabs = [];

      if (currentTab) {
         let cursor = currentTab;
         while (cursor) {
            ancestorTabs.unshift(cursor);
            const parentPane = cursor.closest('.tab-pane');
            if (!parentPane || !parentPane.id) break;
            cursor = dropdown.querySelector('[data-mega-tab][data-bs-target="#' + CSS.escape(parentPane.id) + '"]');
         }
      }

      dropdown.querySelectorAll('[role="tablist"]').forEach(function (tablist) {
         const tabs = Array.from(tablist.querySelectorAll(':scope > [data-mega-tab]'));
         if (tabs.length === 0) return;

         const matchedTab = tabs.find(function (tab) {
            return ancestorTabs.includes(tab);
         }) || tabs[0];

         setTabPairState(tablist, matchedTab);
      });

      const toggle = dropdown.querySelector('[data-mega-toggle]');
      if (toggle) {
         toggle.toggleAttribute('data-has-active-child', Boolean(currentTab));
      }
   }

   function syncAllMegaMenuTabs() {
      document.querySelectorAll('[data-mega-dropdown]').forEach(function (dropdown) {
         syncMegaMenuTabs(dropdown);
      });
   }

   function syncMobileSidebarActive() {
      const sidebar = document.getElementById('sidebar');
      if (!sidebar) return;

      const activeLink = sidebar.querySelector('a[data-nav][aria-current="page"]');
      if (!activeLink) return;

      let collapseEl = activeLink.closest('.collapse');
      while (collapseEl && sidebar.contains(collapseEl)) {
         collapseEl.classList.add('show');
         if (collapseEl.id) {
            const escapedId = CSS.escape(collapseEl.id);
            const trigger = sidebar.querySelector('[data-bs-toggle="collapse"][href="#' + escapedId + '"], [data-bs-toggle="collapse"][data-bs-target="#' + escapedId + '"]');
            if (trigger) {
               trigger.classList.remove('collapsed');
               trigger.setAttribute('aria-expanded', 'true');
            }
         }
         collapseEl = collapseEl.parentElement ? collapseEl.parentElement.closest('.collapse') : null;
      }
   }

   function openMegaDropdown(dropdown) {
      cancelMegaCloseTimer();
      const header = document.querySelector('.app-header');
      if (header) {
         header.classList.remove('is-hidden');
      }
      if (!dropdown.classList.contains('is-open')) {
         syncMegaMenuTabs(dropdown);
      }
      closeAllMegaDropdowns(dropdown, true);
      setMegaDropdownState(dropdown, true, false);
   }

   function showMegaTab(tabTrigger) {
      if (typeof window.bootstrap === 'undefined') return;
      window.bootstrap.Tab.getOrCreateInstance(tabTrigger).show();
   }

   function updateHeaderOnScroll() {
      scrollTicking = false;
      const header = document.querySelector('.app-header');
      if (!header) return;

      const currentScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
      const headerHeight = header.offsetHeight || 0;
      const delta = currentScrollY - lastScrollY;

      if (currentScrollY <= Math.max(headerHeight, 10)) {
         header.classList.remove('is-hidden');
         lastScrollY = currentScrollY;
         return;
      }

      if (Math.abs(delta) < SCROLL_DELTA) return;

      if (delta > 0) {
         cancelMegaCloseTimer();
         closeAllMegaDropdowns(null);
         header.classList.add('is-hidden');
      } else {
         header.classList.remove('is-hidden');
      }

      lastScrollY = currentScrollY;
   }

   function bindGlobalListeners() {
      if (globalListenersBound) return;
      globalListenersBound = true;

      const hoverDevice = window.matchMedia('(hover: hover) and (pointer: fine)');
      const desktopViewport = window.matchMedia('(min-width: 992px)');

      // Fallback otomatis saat gambar slot backend gagal dimuat (404/broken)
      document.addEventListener('error', function (event) {
         const target = event.target;
         if (target instanceof HTMLImageElement && target.classList.contains('img-slot')) {
            revealSlotFallback(target);
         }
      }, true);

      document.addEventListener('load', function (event) {
         const target = event.target;
         if (target instanceof HTMLImageElement && target.classList.contains('img-slot') && target.naturalWidth > 0) {
            hideSlotFallback(target);
         }
      }, true);

      // Slide-up header saat scroll down & slide-down saat scroll up
      window.addEventListener('scroll', function () {
         if (!scrollTicking) {
            scrollTicking = true;
            window.requestAnimationFrame(updateHeaderOnScroll);
         }
      }, { passive: true });

      // Tutup mega-menu jika viewport mengecil ke mode mobile
      desktopViewport.addEventListener('change', function (event) {
         if (!event.matches) {
            cancelMegaCloseTimer();
            closeAllMegaDropdowns(null);
         }
      });

      // Hover & mouseleave pada mega-menu desktop (sinkron dengan aria-expanded)
      document.addEventListener('pointerover', function (event) {
         if (!hoverDevice.matches || !desktopViewport.matches || !(event.target instanceof Element)) return;

         const dropdown = event.target.closest('[data-mega-dropdown]');
         if (dropdown) {
            cancelMegaCloseTimer();
            if (!dropdown.classList.contains('is-open')) {
               openMegaDropdown(dropdown);
            }
         }

         const tabTrigger = event.target.closest('header [data-mega-tab][data-bs-target]');
         if (tabTrigger && !(event.relatedTarget instanceof Node && tabTrigger.contains(event.relatedTarget))) {
            showMegaTab(tabTrigger);
         }
      });

      document.addEventListener('pointerout', function (event) {
         if (!hoverDevice.matches || !desktopViewport.matches || !(event.target instanceof Element)) return;

         const dropdown = event.target.closest('[data-mega-dropdown]');
         if (!dropdown) return;

         const nextTarget = event.relatedTarget;
         if (nextTarget instanceof Node && dropdown.contains(nextTarget)) return;

         // Jika kursor langsung pindah ke dropdown mega-menu lain, biarkan pointerover menangani tanpa kedipan backdrop
         if (nextTarget instanceof Element && nextTarget.closest('[data-mega-dropdown]')) return;

         cancelMegaCloseTimer();
         megaCloseTimer = setTimeout(function () {
            megaCloseTimer = null;
            setMegaDropdownState(dropdown, false);
         }, MEGA_CLOSE_DELAY_MS);
      });

      // Klik pada pemicu mega-menu & tab (dukung layar sentuh serta navigasi URL asli)
      document.addEventListener('click', function (event) {
         if (!(event.target instanceof Element)) return;

         const megaToggle = event.target.closest('[data-mega-toggle]');
         if (megaToggle) {
            const dropdown = megaToggle.closest('[data-mega-dropdown]');
            const rawHref = (megaToggle.getAttribute('href') || '').trim();
            const hasRealUrl = Boolean(rawHref && rawHref !== '#');
            const isCurrentPage = megaToggle.getAttribute('aria-current') === 'page';

            if (dropdown) {
               if (!hasRealUrl || isCurrentPage) {
                  event.preventDefault();
                  const nextOpen = !dropdown.classList.contains('is-open');
                  if (nextOpen) {
                     openMegaDropdown(dropdown);
                  } else {
                     setMegaDropdownState(dropdown, false);
                  }
               } else if (!hoverDevice.matches && !dropdown.classList.contains('is-open')) {
                  // Pada perangkat layar sentuh >= 992px, ketukan pertama membuka dropdown dan ketukan kedua mengikuti link
                  event.preventDefault();
                  openMegaDropdown(dropdown);
               }
            }
            return;
         }

         const tabTrigger = event.target.closest('header [data-mega-tab][data-bs-target]');
         if (tabTrigger) {
            const rawHref = (tabTrigger.getAttribute('href') || '').trim();
            const isCurrentPage = tabTrigger.getAttribute('aria-current') === 'page';
            if (isCurrentPage || !rawHref || rawHref === '#') {
               event.preventDefault();
               showMegaTab(tabTrigger);
            } else if (tabTrigger.hash && tabTrigger.pathname === window.location.pathname) {
               cancelMegaCloseTimer();
               closeAllMegaDropdowns(null);
            }
            return;
         }

         const currentPageLink = event.target.closest('a[aria-current="page"]:not([data-mega-tab]):not([data-mega-toggle])');
         if (currentPageLink) {
            event.preventDefault();
            return;
         }

         if (!event.target.closest('[data-mega-dropdown]')) {
            cancelMegaCloseTimer();
            closeAllMegaDropdowns(null);
         }
      });

      // Navigasi keyboard pada header, mega-menu & tablist
      document.addEventListener('focusin', function (event) {
         if (!(event.target instanceof Element)) return;

         if (event.target.closest('.app-header')) {
            const header = document.querySelector('.app-header');
            if (header) {
               header.classList.remove('is-hidden');
            }
         }

         const tabTrigger = event.target.closest('header [data-mega-tab][data-bs-target]');
         if (tabTrigger) {
            showMegaTab(tabTrigger);
         }

         const activeDropdown = event.target.closest('[data-mega-dropdown]');
         closeAllMegaDropdowns(activeDropdown);
      });

      document.addEventListener('keydown', function (event) {
         if (!(event.target instanceof Element)) return;

         if (event.key === 'Escape') {
            const openDropdown = event.target.closest('[data-mega-dropdown].is-open')
               || document.querySelector('[data-mega-dropdown].is-open');
            if (openDropdown) {
               const toggle = openDropdown.querySelector('[data-mega-toggle]');
               cancelMegaCloseTimer();
               setMegaDropdownState(openDropdown, false);
               if (toggle) toggle.focus();
            }
            return;
         }

         const megaToggle = event.target.closest('[data-mega-toggle]');
         if (megaToggle && (event.key === 'ArrowDown' || event.key === ' ')) {
            const dropdown = megaToggle.closest('[data-mega-dropdown]');
            if (dropdown) {
               event.preventDefault();
               openMegaDropdown(dropdown);
               const firstTab = dropdown.querySelector('[data-mega-tab]');
               if (firstTab) firstTab.focus();
            }
            return;
         }

         const tabTrigger = event.target.closest('header [data-mega-tab][data-bs-target]');
         if (tabTrigger && (event.key === 'ArrowDown' || event.key === 'ArrowUp')) {
            const tablist = tabTrigger.closest('[role="tablist"]');
            if (!tablist) return;

            const tabs = Array.from(tablist.querySelectorAll(':scope > [data-mega-tab]'));
            const currentIndex = tabs.indexOf(tabTrigger);
            if (currentIndex === -1 || tabs.length < 2) return;

            event.preventDefault();
            const delta = event.key === 'ArrowDown' ? 1 : -1;
            const nextTab = tabs[(currentIndex + delta + tabs.length) % tabs.length];
            nextTab.focus();
            showMegaTab(nextTab);
         }
      });

      // Tutup mega-menu jika modal atau offcanvas dibuka agar backdrop tidak menumpuk
      document.addEventListener('show.bs.modal', function () {
         cancelMegaCloseTimer();
         closeAllMegaDropdowns(null);
      });

      document.addEventListener('show.bs.offcanvas', function () {
         cancelMegaCloseTimer();
         closeAllMegaDropdowns(null);
      });

      // Modal pencarian produk: auto-focus & live search via JSON endpoint
      let searchDebounceTimer = null;
      let searchAbortController = null;

      function renderProductSearchResults(modal, items) {
         const list = modal.querySelector('#modal-search-results');
         const statusEl = modal.querySelector('#modal-search-status');
         if (!list) return;

         list.replaceChildren();

         if (!Array.isArray(items) || items.length === 0) {
            const emptyText = modal.getAttribute('data-empty-text') || 'Produk tidak ditemukan.';
            const emptyLi = document.createElement('li');
            emptyLi.className = 'list-group-item text-body-secondary small py-3';
            emptyLi.textContent = emptyText;
            list.appendChild(emptyLi);
            if (statusEl) {
               statusEl.textContent = emptyText;
            }
            return;
         }

         if (statusEl) {
            const tpl = modal.getAttribute('data-results-count-text') || ':count produk ditemukan.';
            statusEl.textContent = tpl.replace(':count', String(items.length));
         }

         const noImgLight = modal.getAttribute('data-no-image-light') || '';
         const noImgDark = modal.getAttribute('data-no-image-dark') || noImgLight;
         const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

         items.forEach(function (item) {
            const li = document.createElement('li');
            li.className = 'list-group-item list-group-item-action p-0 hstack position-relative';

            const thumbWrap = document.createElement('div');
            thumbWrap.className = 'w-20';
            const ratio = document.createElement('div');
            ratio.className = 'ratio ratio-1x1 w-100';

            const hasImage = typeof item.image === 'string' && item.image.trim() !== '';

            if (hasImage) {
               const prodImg = document.createElement('img');
               prodImg.src = item.image;
               prodImg.alt = '';
               prodImg.loading = 'lazy';
               prodImg.decoding = 'async';
               prodImg.className = 'img-slot object-fit-contain';
               ratio.appendChild(prodImg);
            }

            const fallbackImg = document.createElement('img');
            fallbackImg.src = isDark ? noImgDark : noImgLight;
            fallbackImg.setAttribute('data-img-theme-light', noImgLight);
            fallbackImg.setAttribute('data-img-theme-dark', noImgDark);
            fallbackImg.alt = '';
            fallbackImg.setAttribute('aria-hidden', 'true');
            fallbackImg.loading = 'lazy';
            fallbackImg.decoding = 'async';
            fallbackImg.className = 'img-slot-fallback object-fit-contain top-50 start-50 translate-middle w-50';
            if (hasImage) {
               fallbackImg.hidden = true;
            }
            ratio.appendChild(fallbackImg);

            thumbWrap.appendChild(ratio);

            const bodyWrap = document.createElement('div');
            bodyWrap.className = 'w-80 ps-3 py-2';

            const link = document.createElement('a');
            const rawUrl = typeof item.url === 'string' ? item.url.trim() : '';
            link.href = /^(https?:\/\/|\/(?!\/))/i.test(rawUrl) ? rawUrl : '#';
            link.className = 'stretched-link link-body-emphasis text-decoration-none fw-medium d-block';
            if (item.external) {
               link.target = '_blank';
               link.rel = 'noopener noreferrer';
            }
            link.textContent = item.name || '';
            bodyWrap.appendChild(link);

            const metaParts = [item.brand, item.pack].filter(Boolean);
            if (metaParts.length > 0) {
               const meta = document.createElement('small');
               meta.className = 'text-body-secondary';
               meta.textContent = metaParts.join(' · ');
               bodyWrap.appendChild(meta);
            }

            li.appendChild(thumbWrap);
            li.appendChild(bodyWrap);
            list.appendChild(li);
         });
      }

      function executeProductSearch(modal, query) {
         const endpoint = modal.getAttribute('data-search-url');
         if (!endpoint) return;

         if (searchAbortController) {
            searchAbortController.abort();
         }
         searchAbortController = new AbortController();

         const url = new URL(endpoint, window.location.href);
         if (query) {
            url.searchParams.set('q', query);
         }

         fetch(url.toString(), {
            headers: { Accept: 'application/json' },
            signal: searchAbortController.signal
         })
            .then(function (response) {
               if (!response.ok) throw new Error('Search request failed');
               return response.json();
            })
            .then(function (payload) {
               renderProductSearchResults(modal, payload.data || []);
            })
            .catch(function (err) {
               if (err && err.name === 'AbortError') return;
               renderProductSearchResults(modal, []);
            });
      }

      function syncSearchClearButton(modal) {
         const input = modal.querySelector('#search');
         const clearBtn = modal.querySelector('[data-search-clear]');
         if (!input || !clearBtn) return;

         clearBtn.classList.toggle('d-none', input.value.length === 0);
      }

      document.addEventListener('shown.bs.modal', function (event) {
         const modal = event.target;
         if (modal instanceof Element && modal.id === 'modal-search') {
            const input = modal.querySelector('#search');
            if (input) {
               syncSearchClearButton(modal);
               input.focus();
               executeProductSearch(modal, input.value.trim());
            }
         }
      });

      document.addEventListener('input', function (event) {
         const input = event.target;
         if (!(input instanceof HTMLInputElement) || input.id !== 'search') return;
         const modal = input.closest('#modal-search');
         if (!modal) return;

         syncSearchClearButton(modal);
         clearTimeout(searchDebounceTimer);
         searchDebounceTimer = setTimeout(function () {
            executeProductSearch(modal, input.value.trim());
         }, 350);
      });

      document.addEventListener('click', function (event) {
         const clearBtn = event.target instanceof Element ? event.target.closest('[data-search-clear]') : null;
         if (!clearBtn) return;
         const modal = clearBtn.closest('#modal-search');
         if (!modal) return;

         const input = modal.querySelector('#search');
         if (!(input instanceof HTMLInputElement)) return;

         clearTimeout(searchDebounceTimer);
         input.value = '';
         syncSearchClearButton(modal);
         executeProductSearch(modal, '');
         input.focus();
      });

      document.addEventListener('submit', function (event) {
         const form = event.target;
         if (!(form instanceof HTMLFormElement) || form.id !== 'modal-search-form') return;
         const modal = form.closest('#modal-search');
         if (!modal) return;
         event.preventDefault();
         const input = form.querySelector('#search');
         executeProductSearch(modal, input ? input.value.trim() : '');
      });
   }

   function initContactCaptcha() {
      const form = document.getElementById('contact-form');
      const svgBox = document.getElementById('captchaSvgBox');
      const answerInput = document.getElementById('captchaAnswer');
      const verifyBtn = document.getElementById('captchaVerifyBtn');
      const refreshBtn = document.getElementById('captchaRefreshBtn');
      const statusEl = document.getElementById('captchaStatus');
      const submitBtn = document.getElementById('contactSubmitBtn');

      if (!form || !svgBox || !answerInput || !verifyBtn || !refreshBtn || !statusEl || !submitBtn) {
         return;
      }
      if (form.dataset.captchaBound === 'true') return;
      form.dataset.captchaBound = 'true';

      const refreshUrl = form.getAttribute('data-captcha-refresh-url') || '';
      const verifyUrl = form.getAttribute('data-captcha-verify-url') || '';
      const defaultHint = form.getAttribute('data-captcha-hint') || '';
      const invalidFallback = form.getAttribute('data-captcha-invalid') || '';
      const throttleMessage = form.getAttribute('data-captcha-throttle') || invalidFallback;
      const errorMessage = form.getAttribute('data-captcha-error') || invalidFallback;
      const verifiedShortText = form.getAttribute('data-captcha-verified-short') || '';
      const csrfInput = form.querySelector('input[name="_token"]');
      const csrfToken = csrfInput ? csrfInput.value : '';

      // Progressive enhancement: nonaktifkan tombol Kirim saat JS aktif dan belum terverifikasi
      if (submitBtn.getAttribute('data-initially-verified') !== 'true') {
         submitBtn.disabled = true;
      }

      function renderSvgMarkup(svgString) {
         if (typeof svgString !== 'string' || svgString.trim() === '') return;
         try {
            const parsed = new DOMParser().parseFromString(svgString, 'image/svg+xml');
            const svgEl = parsed.documentElement;
            if (svgEl && svgEl.nodeName.toLowerCase() === 'svg') {
               svgBox.replaceChildren(document.importNode(svgEl, true));
            }
         } catch (_) {
            // Abaikan jika SVG tidak dapat diurai
         }
      }

      function setStatus(tone, text, withCheckIcon) {
         statusEl.className = 'small mt-2 ' + (
            tone === 'success' ? 'text-success' : (tone === 'error' ? 'text-danger' : 'text-body-secondary')
         );
         statusEl.replaceChildren();
         if (withCheckIcon) {
            const icon = document.createElement('i');
            icon.className = 'bi bi-check-circle-fill me-1';
            icon.setAttribute('aria-hidden', 'true');
            statusEl.appendChild(icon);
         }
         statusEl.appendChild(document.createTextNode(text));
      }

      function setVerifiedState(isVerified, message) {
         submitBtn.disabled = !isVerified;
         verifyBtn.disabled = isVerified;
         answerInput.readOnly = isVerified;
         answerInput.classList.toggle('is-valid', isVerified);
         if (isVerified) {
            if (verifiedShortText !== '') {
               answerInput.value = verifiedShortText;
            }
            answerInput.classList.remove('is-invalid');
            answerInput.removeAttribute('aria-invalid');
            setStatus('success', message, true);
         }
      }

      async function verifyCaptcha() {
         const answer = answerInput.value.trim();
         if (answer === '') {
            answerInput.classList.add('is-invalid');
            answerInput.setAttribute('aria-invalid', 'true');
            setStatus('error', invalidFallback, false);
            answerInput.focus();
            return;
         }

         verifyBtn.disabled = true;

         try {
            const response = await fetch(verifyUrl, {
               method: 'POST',
               headers: {
                  'Content-Type': 'application/json',
                  'Accept': 'application/json',
                  'X-CSRF-TOKEN': csrfToken,
                  'X-Requested-With': 'XMLHttpRequest'
               },
               body: JSON.stringify({ answer: answer }),
               credentials: 'same-origin'
            });

            if (response.status === 429) {
               submitBtn.disabled = true;
               verifyBtn.disabled = false;
               setStatus('error', throttleMessage, false);
               return;
            }

            if (response.status === 419 || response.status >= 500) {
               submitBtn.disabled = true;
               verifyBtn.disabled = false;
               setStatus('error', errorMessage, false);
               return;
            }

            let payload = null;
            try {
               payload = await response.json();
            } catch (_) {
               payload = null;
            }

            if (response.ok && payload && payload.verified === true) {
               setVerifiedState(true, payload.message || '');
               return;
            }

            // Server memutar soal baru saat salah untuk mencegah brute-force
            if (payload && typeof payload.svg === 'string') {
               renderSvgMarkup(payload.svg);
               answerInput.value = '';
            }

            submitBtn.disabled = true;
            verifyBtn.disabled = false;
            answerInput.classList.remove('is-valid');
            answerInput.classList.add('is-invalid');
            answerInput.setAttribute('aria-invalid', 'true');
            setStatus('error', (response.status === 422 && payload && payload.message) ? payload.message : invalidFallback, false);
            answerInput.focus();
         } catch (_) {
            submitBtn.disabled = true;
            verifyBtn.disabled = false;
            setStatus('error', errorMessage, false);
         }
      }

      async function refreshCaptcha() {
         refreshBtn.disabled = true;

         try {
            const response = await fetch(refreshUrl, {
               headers: { 'Accept': 'application/json' },
               credentials: 'same-origin'
            });

            if (response.status === 429) {
               setStatus('error', throttleMessage, false);
               return;
            }

            if (!response.ok) {
               setStatus('error', errorMessage, false);
               return;
            }

            const payload = await response.json();
            if (payload && typeof payload.svg === 'string') {
               renderSvgMarkup(payload.svg);
            }

            answerInput.value = '';
            answerInput.readOnly = false;
            answerInput.classList.remove('is-valid', 'is-invalid');
            answerInput.removeAttribute('aria-invalid');
            verifyBtn.disabled = false;
            submitBtn.disabled = true;
            setStatus('neutral', defaultHint, false);
            answerInput.focus();
         } catch (_) {
            setStatus('error', errorMessage, false);
         } finally {
            refreshBtn.disabled = false;
         }
      }

      verifyBtn.addEventListener('click', verifyCaptcha);
      refreshBtn.addEventListener('click', refreshCaptcha);

      answerInput.addEventListener('keydown', function (event) {
         if (event.key === 'Enter') {
            event.preventDefault();
            if (!answerInput.readOnly) {
               verifyCaptcha();
            }
         }
      });

      answerInput.addEventListener('input', function () {
         if (!answerInput.readOnly) {
            answerInput.classList.remove('is-invalid');
            answerInput.removeAttribute('aria-invalid');
         }
      });
   }

   function initAutoSubmitSelects() {
      document.querySelectorAll('select[data-auto-submit]').forEach(function (select) {
         select.addEventListener('change', function () {
            if (select.form) {
               select.form.submit();
            }
         });
      });
   }

   function initApp() {
      lastScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
      hideBrokenImageSlots();
      getMegaMenuBackdrop();
      syncAllMegaMenuTabs();
      syncMobileSidebarActive();
      bindGlobalListeners();
      initContactCaptcha();
      initAutoSubmitSelects();
   }

   initApp();
})();
