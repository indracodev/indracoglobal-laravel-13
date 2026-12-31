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

## 6. Pemisahan Berkas Aset CSS & JS per Layout
Agar gaya dan skrip tidak saling tercampur antar-area, wajib mematuhi pembagian berkas di `public/assets/css/` dan `public/assets/js/`:

### CSS (`public/assets/css/`)
- **`indraco.css` (Global — semua layout & halaman mandiri: `app`, `admin`, `auth`, `pages/links`, `pages/vcard`):**
  - Hanya untuk token tema terang/gelap (`--indraco-color`, `--indraco-color-secondary`, override `--bs-*`), aturan dasar `body`, utilitas aksesibilitas global (`.skip-link`), override `.pagination`, dan utilitas ekstensi framework generik (`.w-20`, `.w-80`, `.w-lg-auto`, `.bg-color`, `.last-vr-none`, `.btn-outline`, `.p-2-clamp`).
  - **Dilarang** menaruh selector spesifik halaman (seperti `#modal-search`, `.contact-*`, `.admin-*`, `.auth-*`) di `indraco.css`.
- **`app.css` (Khusus halaman publik — `layouts/app.blade.php`):**
  - Menampung seluruh CSS khusus area publik (header sticky, mega menu, footer, katalog, `<x-image-slot>`, `.rich-content`/`.rich-bullet-list`, halaman kontak & CAPTCHA, modal pencarian).
- **`admin.css` (Khusus panel admin — `layouts/admin.blade.php`):**
  - Menampung seluruh CSS khusus panel admin (skala font admin, sidebar/header/breadcrumb, kartu/tabel datar, rich text editor, grafik analitik).
- **`auth.css` (Khusus halaman autentikasi — `layouts/auth.blade.php`):**
  - Menampung seluruh CSS khusus halaman masuk (latar, overlay, `.auth-card`).

### JavaScript (`public/assets/js/`)
- **`theme-switcher.js` & `page-progress.js` (Global — semua layout & halaman mandiri: `app`, `admin`, `auth`, `pages/links`, `pages/vcard`):**
  - `theme-switcher.js`: pengalih tema global (`data-default-theme`, `[data-theme-invert]`, `[data-theme-toggle]`, `[data-theme-switcher]`, dan gambar adaptif `data-img-theme-*`).
  - `page-progress.js`: indikator progres pemuatan halaman global (`#page-load-progress`, `fixed-bottom`).
- **`app.js` (Khusus halaman publik — `layouts/app.blade.php`):**
  - Seluruh interaksi area publik (header scroll, mega menu, sidebar seluler, fallback `<x-image-slot>`, modal pencarian, CAPTCHA kontak). Skrip berat khusus satu halaman (seperti GSAP di `pages/about.blade.php` atau scrollspy tab di `pages/products-supresso.blade.php`) tetap dimuat khusus pada halaman terkait.
- **`admin.js` (Khusus panel admin — `layouts/admin.blade.php`):**
  - Seluruh interaksi area admin (sidebar collapse, skala teks, auto-logout idle, salin surel pelanggan, pemilih warna, dan filter dinamis form).
  - **`rich-editor.js`** hanya dimuat *on-demand* melalui `@pushOnce('scripts')` pada komponen `<x-admin.rich-editor />`, bukan dimuat global di layout admin.
- **`auth.js` (Khusus halaman autentikasi — `layouts/auth.blade.php`):**
  - Interaksi khusus halaman masuk (toggle lihat/sembunyikan kata sandi & validasi form).
- **Skrip inline di Blade:** hanya diperbolehkan untuk skrip mikro anti-kedip (*no-FOUC*) di `<head>` / sinkronisasi awal tema-logo, data JSON-LD SEO (`application/ld+json`), atau inisialisasi khusus satu halaman dengan pustaka opsional (GSAP).

## 7. Standar Operasional Panel Admin, Media, & Kesiapan Produksi
- **Pustaka Media Terpusat & Anti-Duplikat:**
  - Seluruh unggahan gambar publik (`disk => 'public'`) wajib masuk satu folder tunggal `storage/app/public/media/` melalui `MediaUploader::store()` / `storeDetailed()` / `commit()` dengan deteksi duplikat otomatis (ukuran + SHA-1) agar tidak menimbulkan berkas ganda.
  - Berkas privat (seperti PDF brosur unduhan) tetap disimpan terpisah pada `disk => 'local'` (`storage/app/private/downloads/files/`).
  - Pengaturan kompresi & batas media dikelola langsung dari halaman **Pustaka Media** (`/admin/media`), bukan menumpuk di Pengaturan Situs.
  - Semua komponen pemilih gambar admin memakai `<x-admin.image-picker />` (selalu membuka modal Pilih Media terlebih dahulu) dan penghapusan berkas wajib melalui pengecekan referensi lintas tabel (`MediaLibrary::isReferenced()`).
- **Navigasi & Pengalaman Admin Ringkas:**
  - **Pengaturan Situs** (`/admin/settings`) ditata dalam tab ber-ARIA lengkap (`Perusahaan`, `Logo & Visual`, `SEO`, `Tampilan & Global`, `Notifikasi Surel`) dan mempertahankan tab aktif saat disimpan.
  - **Pusat Notifikasi** (ikon lonceng) ditempatkan di navbar admin antara pengalih tema dan menu akun, memanfaatkan data ter-cache (`SiteData::unreadMessagesCount()` & `SiteData::contactNotificationEmail()`) tanpa query tambahan.
  - Kolom angka relasi pada tabel master (mis. jumlah varian/SKU di Merek & Varian) dijadikan tautan *drill-down* 1 klik menuju daftar tujuan yang sudah terfilter.
  - Daftar admin yang bertumbuh memakai pola *live filter* (`data-live-filter-form` / `data-live-filter-results`) dan mempertahankan filter aktif saat ubah/hapus.
- **Kesiapan Rilis Produksi (LAMP / Apache2):**
  - **Dilarang** menaruh rute berbasis *Closure* di `routes/web.php` agar `php artisan route:cache` dan `php artisan optimize` selalu berhasil.
  - Seluruh aset CSS/JS kustom dimuat via `SiteData::assetUrl(...)` agar otomatis mendapat *cache-busting* `?v=<filemtime>`.
  - Gunakan `CACHE_STORE=database` dan izin *group-writable* (`0664`/`0775`) pada `config/filesystems.php` disk `public` agar tidak terjadi bentrok izin antara Apache (`www-data`) dan user CLI.

## 8. Standar Desain Modern Corporate SaaS Panel Admin (`public/assets/css/admin.css`)
- **Identitas Visual & Token Warna:** Sidebar korporat *deep teal-slate* (`--admin-sidebar-bg: #0f2423`) dengan warna aksen utama perusahaan INDRACO Teal (`--admin-accent: #01645b`) dan aksen sorotan INDRACO Orange (`--admin-accent-secondary: #fd4f00`), kanvas lembut (`--admin-canvas-bg`), skala radius 3 tingkat proporsional berbasis variabel master Bootstrap 5.3 (`--admin-radius` / `--auth-radius`: `0.375rem` desktop, `0.3125rem` mobile → `0.75×` kecil, `1×` standar, `1.35×` wadah) dengan *shadow* halus dan minim border kasar, serta ikon badge pastel adaptif mode terang & gelap.
- **Tipografi Berbasis `rem` Penuh:** Dilarang menulis ukuran font tetap (`px`) pada CSS/Blade admin; wajib pakai `rem`/`em` dan `tabular-nums` untuk angka statistik agar pengaturan ukuran teks (`sm`/`md`/`lg`) berjalan proporsional di semua komponen.
- **Micro-Interactions Terukur & Aksesibel:** Efek *hover lift*, skala ikon badge, geser chevron, serta animasi masuk grafik halus tanpa library JS tambahan, dan wajib nonaktif pada `@media (prefers-reduced-motion: reduce)`.
- **Isolasi Media vCard, Hierarki 3 Peran, & Log Aktivitas:** Foto vCard tersimpan terpisah di `storage/app/public/vcards/` (tidak muncul di Pustaka Media CMS) dan halaman publik `/vcard/{slug}` wajib `noindex, nofollow` & terblokir di `robots.txt`. Panel admin menerapkan 3 peran aktif: **`superadmin`** (seluruh fitur termasuk `/admin/users*`, `/admin/settings*`, `PUT /admin/media/settings`, dan `/admin/activity-logs*`), **`admin` (Admin PIC)** (seluruh fitur CMS, katalog, media, laporan, dan vCard — diblokir `403` pada modul khusus Superadmin), serta **`vcard_admin` (Admin vCard)** (khusus `/admin/vcards*`, `/admin/profile*`, dan `/admin/session/ping`). Seluruh aktivitas masuk/keluar dan perubahan data terekam otomatis di `admin_activity_logs` tanpa menyimpan kata sandi atau token sensitif.


