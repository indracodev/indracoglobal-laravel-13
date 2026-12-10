# Aturan Proyek — INDRACO Global (Laravel 13)

## 1. Tech Stack Resmi
Aplikasi ini dibangun menggunakan:
- **Backend & Framework:**
  - **Laravel 13** (`laravel/framework ^13.x`) dengan **Blade** sebagai template engine utama aplikasi
  - **PHP 8.4** (wajib kompatibel dengan PHP 8.4, gunakan *type hint* dan *return type* eksplisit)
- **Frontend & Template Acuan (`public/template/`):**
  - **HTML5** semantik
  - **CSS3** (mengutamakan utility & CSS variables Bootstrap; custom CSS hanya untuk kebutuhan yang tidak tersedia di Bootstrap)
  - **Vanilla JavaScript (Native JS)** — **tanpa jQuery**
  - **Bootstrap 5.3.8** (`assets/vendor/bootstrap-5.3.8-dist/`)
  - **Bootstrap Icons 1.13.1** (`assets/vendor/bootstrap-icons-1.13.1/`)
  - **GSAP 3.14.2 + ScrollTrigger** (`assets/js/gsap.min.js`, `assets/js/ScrollTrigger.min.js`) opsional khusus untuk halaman yang membutuhkan animasi scroll (mis. `pages/about.html`)

### Kebijakan Tanpa jQuery
- **Dilarang** menggunakan jQuery (`$`, `jQuery`, `$(document).ready`, dll.).
- Jika ditemukan kode lama/snippet yang mensyaratkan jQuery:
  - **Konversi ke Vanilla JS** (DOM API standar atau Bootstrap 5 JS API seperti `bootstrap.Modal`, `bootstrap.Tab`, `bootstrap.Carousel`) apabila fungsinya masih dibutuhkan oleh template.
  - **Hapus** kode dan style terkait apabila elemen/fitur targetnya sudah tidak digunakan.

## 2. Konvensi Mini-Blade Template Engine (`assets/js/template-engine.js`)
- Gunakan prefix `@/` untuk path tautan (`<a href>`), atribut `data-img-theme-*`, serta di dalam file layout, partial, dan komponen (`layouts/`, `components/`, `pages/partials/`, `admin/partials/`).
- Khusus atribut `src` (`<img>`, `<script>`) dan `<link href>` yang ditulis langsung di dalam halaman entri (`pages/*.html`, `auth/*.html`, `admin/*.html`), gunakan path relatif (`../assets/...`) agar *speculative preload scanner* browser (seperti Firefox) tidak memicu error 404 `/pages/@/assets/...` sebelum `template-engine.js` selesai berjalan.
- Script yang disisipkan lewat `<template data-push="scripts">` dijalankan **setelah** `DOMContentLoaded` selesai. Jangan membungkus inisialisasi script halaman di dalam `document.addEventListener('DOMContentLoaded', ...)`; jalankan langsung di dalam IIFE `(function () { 'use strict'; ... })();`.
- Jangan menggunakan atribut `data-section` pada elemen konten biasa karena merupakan direktif reserved milik `template-engine.js`.
- Pusat data perusahaan berada di `<meta name="app-*">` pada `index.html`. Gunakan `data-config`, `data-config-href`, `data-config-tel`, dan `data-config-mailto` lengkap dengan nilai *fallback*.
- Gambar adaptif tema terang/gelap wajib menggunakan `data-img-theme-light` dan `data-img-theme-dark` (dikelola otomatis oleh `assets/js/theme-switcher.js`).

## 3. Standar Bootstrap 5.3.8 & CSS
- Gunakan class valid Bootstrap 5.3.8 (hindari class usang Bootstrap 4 atau non-standar seperti `form-group`, `pointer-event-none`, `opacity-75-hover`, `tracking-wider`, `text-shadow`, `col col-12` redundan).
- Jangan meninggalkan aturan CSS debug seperti `* { outline: solid 1px transparent; }` atau `* { outline: solid 1px green; }` karena dapat mengganggu indikator fokus keyboard (`:focus-visible`).
- Selalu perhatikan urutan `z-index` lapisan template:
  - Konten sticky halaman (`.sticky-lg-top`): `1020`
  - `.mega-menu-backdrop`: `1022`
  - `.app-header` (atau `body > header` dengan `position: relative` bila tidak sticky): `1025`
  - Bootstrap Offcanvas (`1040`/`1045`) & Modal (`1050`/`1055`)
- Hormati `@media (prefers-reduced-motion: reduce)` untuk transisi dan animasi.

## 4. Semantik HTML, Aksesibilitas (WCAG AA), & Keamanan
- Setiap halaman wajib memiliki tepat satu `<h1>` dan urutan heading berjenjang (`h1` → `h2` → `h3` → `h4`) tanpa melompati level.
- Setiap `id` harus unik dalam satu dokumen.
- Elemen `<address>` hanya membungkus informasi kontak (tidak boleh berisi `<article>` atau heading `<h1>`–`<h6>`).
- Breadcrumb item halaman aktif menggunakan `<li class="breadcrumb-item active" aria-current="page">...</li>` (bukan tautan `<a>`).
- Komponen tab (`role="tablist"`) wajib melengkapi `type="button"`, `role="tab"`, `id`, `aria-controls`, `aria-selected` pada tombol, serta `role="tabpanel"` dan `aria-labelledby` pada tiap `.tab-pane`.
- Setiap tautan, tombol ikon, dan input form wajib memiliki nama aksesibel (`<label>`, `aria-label`, atau teks `.visually-hidden`). Ikon/gambar dekoratif wajib diberi `aria-hidden="true"` dan/atau `alt=""`.
- Seluruh tautan eksternal dengan `target="_blank"` wajib menyertakan `rel="noopener noreferrer"`.
- Gunakan entitas HTML `&amp;` untuk karakter `&` di dalam teks HTML, dan hindari protokol usang seperti `fax:`.

## 5. Standar Bahasa Default (`lang="id"`) & Konsistensi Istilah
- Seluruh layout dan halaman wajib menggunakan `<html lang="id">` sebagai bahasa default.
- Seluruh teks antarmuka, `<label>`, `aria-label`, `title`, `.visually-hidden`, pesan validasi, judul halaman, dan konten utama wajib menggunakan **Bahasa Indonesia** yang baku dan konsisten antar-halaman:
  - Gunakan istilah seragam seperti: `Surel` (bukan campur `Email`), `Dasbor` (bukan campur `Dashboard`), `Masuk` (bukan `Login`), `Jejak halaman` untuk `aria-label` breadcrumb, `Merek` (bukan `Brand`), `Profil Perusahaan` (bukan `Company Profile`), dan `Situs Web` (bukan `Website`).
  - Penamaan menu di navbar desktop, sidebar seluler, footer, dan judul halaman tujuan wajib konsisten (mis. `Mesin Kapsul Kopi`, `Alat Penggiling`, `Pembuih Susu`, `Moka Pot`).
- Istilah, nama divisi bisnis, tagline resmi, atau terminologi produk/kopi berbahasa asing yang sengaja dipertahankan dalam bahasa Inggris (mis. `Single Origin`, `Full City Roast`, `General Trade`, `French Press`, tombol `English`, tagline resmi) wajib diberi atribut `lang="en"` (atau kode bahasa terkait) sesuai standar WCAG 3.1.2.
