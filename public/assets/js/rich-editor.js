/**
 * Lightweight Vanilla JS Rich Text Editor for Admin CMS (no jQuery, no CDN).
 * Supports 3 profiles:
 * - inline:   headings/titles (Tipis, Tebal, Miring, Baris Baru, Hapus Format)
 * - block:    section bodies  (+ Paragraf, Daftar Poin, Daftar Bernomor, Tautan)
 * - document: long CMS pages  (+ Subjudul H2/H3)
 */
(function () {
   'use strict';

   function syncTextarea(wrapper) {
      const surface = wrapper.querySelector('[data-rich-surface]');
      const textarea = wrapper.querySelector('[data-rich-input]');
      if (!surface || !textarea) return;

      const mode = wrapper.dataset.richMode || 'block';
      let html = surface.innerHTML;

      // Normalize empty editor artifacts (<br>, <p><br></p>) to empty string
      const stripped = html
         .replace(/<br\s*\/?>/gi, '')
         .replace(/<\/?(p|div)[^>]*>/gi, '')
         .replace(/&nbsp;/gi, '')
         .trim();

      if (stripped === '') {
         textarea.value = '';
         return;
      }

      if (mode === 'inline') {
         html = html
            .replace(/<div><br><\/div>/gi, '<br>')
            .replace(/<div[^>]*>/gi, '<br>')
            .replace(/<\/div>/gi, '')
            .replace(/<p[^>]*>/gi, '')
            .replace(/<\/p>/gi, '<br>')
            .replace(/^(?:<br\s*\/?>)+|(?:<br\s*\/?>)+$/gi, '');
      }

      textarea.value = html.trim();
   }

   function insertBreakAtSelection(surface) {
      const sel = window.getSelection();
      if (!sel || sel.rangeCount === 0) return;
      const range = sel.getRangeAt(0);
      if (!surface.contains(range.commonAncestorContainer)) return;

      range.deleteContents();
      const br = document.createElement('br');
      range.insertNode(br);

      // Ensure caret moves after the <br> and remains visible at end of line
      const nextRange = document.createRange();
      nextRange.setStartAfter(br);
      nextRange.collapse(true);
      sel.removeAllRanges();
      sel.addRange(nextRange);
   }

   function toggleThinWeight(surface) {
      const sel = window.getSelection();
      if (!sel || sel.rangeCount === 0 || sel.isCollapsed) return;

      const range = sel.getRangeAt(0);
      if (!surface.contains(range.commonAncestorContainer)) return;

      const existingSpan = range.commonAncestorContainer.nodeType === Node.ELEMENT_NODE
         ? range.commonAncestorContainer.closest('span.fw-thin')
         : range.commonAncestorContainer.parentElement?.closest('span.fw-thin');

      if (existingSpan && surface.contains(existingSpan)) {
         const parent = existingSpan.parentNode;
         while (existingSpan.firstChild) {
            parent.insertBefore(existingSpan.firstChild, existingSpan);
         }
         parent.removeChild(existingSpan);
         return;
      }

      const span = document.createElement('span');
      span.className = 'fw-thin';
      const fragment = range.extractContents();

      // Remove nested <strong>/<b> inside thin span so thin weight is immediately visible
      fragment.querySelectorAll('strong, b').forEach(function (el) {
         const parent = el.parentNode;
         while (el.firstChild) {
            parent.insertBefore(el.firstChild, el);
         }
         parent.removeChild(el);
      });

      span.appendChild(fragment);
      range.insertNode(span);

      const nextRange = document.createRange();
      nextRange.selectNodeContents(span);
      sel.removeAllRanges();
      sel.addRange(nextRange);
   }

   function insertCleanLink(surface) {
      const sel = window.getSelection();
      if (!sel || sel.rangeCount === 0) return;
      const range = sel.getRangeAt(0);
      if (!surface.contains(range.commonAncestorContainer)) return;

      const url = window.prompt('Masukkan URL tautan (contoh: https://... atau mailto:...):', 'https://');
      if (!url) return;

      const trimmed = url.trim();
      if (!/^(https?:\/\/|mailto:|tel:|\/(?!\/))/i.test(trimmed)) {
         window.alert('URL harus diawali https://, http://, mailto:, tel:, atau /.');
         return;
      }

      document.execCommand('createLink', false, trimmed);
      surface.querySelectorAll('a[href^="http"]').forEach(function (anchor) {
         anchor.setAttribute('target', '_blank');
         anchor.setAttribute('rel', 'noopener noreferrer');
      });
   }

   function stripFormattingInSelection(surface) {
      document.execCommand('removeFormat', false);
      const sel = window.getSelection();
      if (!sel || sel.rangeCount === 0) return;

      surface.querySelectorAll('span.fw-thin').forEach(function (span) {
         if (sel.containsNode(span, true)) {
            const parent = span.parentNode;
            while (span.firstChild) {
               parent.insertBefore(span.firstChild, span);
            }
            parent.removeChild(span);
         }
      });
   }

   function handleCommand(wrapper, command) {
      const surface = wrapper.querySelector('[data-rich-surface]');
      if (!surface) return;
      surface.focus();

      switch (command) {
         case 'thin':
            toggleThinWeight(surface);
            break;
         case 'bold':
            document.execCommand('bold', false);
            break;
         case 'italic':
            document.execCommand('italic', false);
            break;
         case 'br':
            insertBreakAtSelection(surface);
            break;
         case 'p':
            document.execCommand('formatBlock', false, 'P');
            break;
         case 'h2':
            document.execCommand('formatBlock', false, 'H2');
            break;
         case 'h3':
            document.execCommand('formatBlock', false, 'H3');
            break;
         case 'ul':
            document.execCommand('insertUnorderedList', false);
            break;
         case 'ol':
            document.execCommand('insertOrderedList', false);
            break;
         case 'link':
            insertCleanLink(surface);
            break;
         case 'clear':
            stripFormattingInSelection(surface);
            break;
         default:
            break;
      }

      syncTextarea(wrapper);
   }

   function sanitizeHtmlForEditor(rawHtml, mode) {
      const allowedInline = { BR: true, STRONG: true, B: true, EM: true, I: true, SPAN: true };
      const allowedBlock = Object.assign({}, allowedInline, { P: true, UL: true, OL: true, LI: true, A: true });
      const allowedDoc = Object.assign({}, allowedBlock, { H2: true, H3: true, H4: true });
      const allowed = mode === 'inline' ? allowedInline : (mode === 'document' ? allowedDoc : allowedBlock);
      const allowedSpanClasses = {
         'fw-thin': true,
         'fw-light': true,
         'fw-normal': true,
         'fw-medium': true,
         'fw-semibold': true,
         'fw-bold': true,
         'small': true,
         'text-uppercase': true
      };
      const dropSubtree = { SCRIPT: true, STYLE: true, IFRAME: true, OBJECT: true, EMBED: true, SVG: true, MATH: true, TEMPLATE: true };

      const parser = new DOMParser();
      const doc = parser.parseFromString('<div>' + rawHtml + '</div>', 'text/html');
      const root = doc.body.firstElementChild;
      if (!root) return '';

      function cleanNode(node) {
         if (node.nodeType === Node.TEXT_NODE) {
            return document.createTextNode(node.nodeValue || '');
         }
         if (node.nodeType !== Node.ELEMENT_NODE) {
            return null;
         }

         const tag = node.tagName.toUpperCase();
         if (dropSubtree[tag]) {
            return null;
         }

         if (!allowed[tag]) {
            const frag = document.createDocumentFragment();
            Array.from(node.childNodes).forEach(function (child) {
               const cleaned = cleanNode(child);
               if (cleaned) frag.appendChild(cleaned);
            });
            return frag;
         }

         const el = document.createElement(tag.toLowerCase());
         if (tag === 'SPAN') {
            const classes = (node.getAttribute('class') || '').split(/\s+/).filter(function (c) {
               return Boolean(allowedSpanClasses[c]);
            });
            if (classes.length > 0) {
               el.setAttribute('class', classes.join(' '));
            }
         } else if (tag === 'A') {
            const href = (node.getAttribute('href') || '').trim();
            if (/^(https?:\/\/|mailto:|tel:|\/(?!\/))/i.test(href)) {
               el.setAttribute('href', href);
               if (/^https?:\/\//i.test(href)) {
                  el.setAttribute('target', '_blank');
                  el.setAttribute('rel', 'noopener noreferrer');
               }
            }
         }

         Array.from(node.childNodes).forEach(function (child) {
            const cleaned = cleanNode(child);
            if (cleaned) el.appendChild(cleaned);
         });
         return el;
      }

      const container = document.createElement('div');
      Array.from(root.childNodes).forEach(function (child) {
         const cleaned = cleanNode(child);
         if (cleaned) container.appendChild(cleaned);
      });
      return container.innerHTML;
   }

   function initEditor(wrapper) {
      if (wrapper.dataset.richBound === 'true') return;
      wrapper.dataset.richBound = 'true';

      const surface = wrapper.querySelector('[data-rich-surface]');
      const textarea = wrapper.querySelector('[data-rich-input]');
      if (!surface || !textarea) return;

      const mode = wrapper.dataset.richMode || 'block';

      // Initial hydration from textarea value (sanitized against allowlist)
      const initial = textarea.value || '';
      if (initial.trim() !== '') {
         if (initial.indexOf('<') === -1) {
            if (mode === 'inline') {
               surface.innerHTML = initial.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>');
            } else {
               const paragraphs = initial.split(/\n{2,}/).filter(function (p) { return p.trim() !== ''; });
               surface.innerHTML = paragraphs.map(function (p) {
                  return '<p>' + p.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/\n/g, '<br>') + '</p>';
               }).join('');
            }
         } else {
            surface.innerHTML = sanitizeHtmlForEditor(initial, mode);
         }
      }

      wrapper.querySelectorAll('[data-rich-cmd]').forEach(function (btn) {
         btn.addEventListener('mousedown', function (event) {
            // Prevent losing text selection in contenteditable when clicking toolbar buttons
            event.preventDefault();
         });
         btn.addEventListener('click', function () {
            handleCommand(wrapper, btn.getAttribute('data-rich-cmd'));
         });
      });

      surface.addEventListener('keydown', function (event) {
         if (event.key === 'Enter' && mode === 'inline') {
            event.preventDefault();
            insertBreakAtSelection(surface);
            syncTextarea(wrapper);
         }
      });

      // Paste as clean text (preserving paragraphs in block/document mode) to prevent Word/Docs junk
      surface.addEventListener('paste', function (event) {
         event.preventDefault();
         const plain = (event.clipboardData || window.clipboardData)?.getData('text/plain') || '';
         if (!plain) return;

         const normalized = plain.replace(/\r\n?/g, '\n');
         const escaped = normalized.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

         if (mode === 'inline') {
            document.execCommand('insertHTML', false, escaped.replace(/\n/g, '<br>'));
         } else {
            const parts = escaped.split(/\n{2,}/);
            if (parts.length > 1) {
               const html = parts.map(function (part) {
                  return '<p>' + part.replace(/\n/g, '<br>') + '</p>';
               }).join('');
               document.execCommand('insertHTML', false, html);
            } else {
               document.execCommand('insertHTML', false, escaped.replace(/\n/g, '<br>'));
            }
         }
         syncTextarea(wrapper);
      });

      surface.addEventListener('input', function () {
         syncTextarea(wrapper);
      });

      surface.addEventListener('blur', function () {
         syncTextarea(wrapper);
      });

      const form = wrapper.closest('form');
      if (form && form.dataset.richSyncBound !== 'true') {
         form.dataset.richSyncBound = 'true';
         form.addEventListener('submit', function () {
            form.querySelectorAll('[data-rich-editor]').forEach(syncTextarea);
         });
      }
   }

   document.querySelectorAll('[data-rich-editor]').forEach(initEditor);
})();
