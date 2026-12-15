# Rekap Audit & Perubahan Proyek (14–15 Desember 2026)

Dokumen ini merekam fitur baru, temuan audit menyeluruh, perbaikan yang telah diselesaikan, serta catatan tindak lanjut operasional/konten untuk proyek **INDRACO Global (Laravel 13)**.

---

## 1. Fitur Baru yang Ditambahkan

### A. Halaman Tautan (INDRACO Linktree) & CRUD Admin
- **Publik:** Layout [link.blade.php](../resources/views/layouts/link.blade.php), halaman [links.blade.php](../resources/views/pages/links.blade.php), controller [LinkPageController.php](../app/Http/Controllers/LinkPageController.php).
  - Rute publik: `/{locale}/links` (`/id/links`, `/en/links`), pintasan `/links` (redirect sesuai locale), terdaftar di `/sitemap.xml`, dan terpasang di navigasi footer ([app-footer.blade.php](../resources/views/partials/app-footer.blade.php)) tepat setelah tautan Dasbor.
- **Database & Ikon:** Tabel `site_links`, model [SiteLink.php](../app/Models/SiteLink.php), helper ikon aman [LinkIcon.php](../app/Support/LinkIcon.php) + komponen [`<x-link-icon />`](../resources/views/components/link-icon.blade.php) (7 ikon SVG bawaan template + Bootstrap Icons tervalidasi anti-XSS), serta seeder [SiteLinkSeeder.php](../database/seeders/SiteLinkSeeder.php).
- **Admin CRUD:** `/admin/links` ([SiteLinkController.php](../app/Http/Controllers/Admin/SiteLinkController.php)) dengan menu sidebar **Daftar Tautan**, pratinjau ikon, urutan, opsi tab baru, dan invalidasi cache otomatis.

### B. CMS Halaman Statis Per-Section & Rich Text Editor
- Lihat rincian lengkap di [static-pages-cms.md](static-pages-cms.md).

### C. Penyempurnaan Hirarki Produk Konsumen (7 Level)
- Lihat rincian lengkap di [product-hierarchy.md](product-hierarchy.md).

---

## 2. Rekap Temuan Audit & Perbaikan yang Sudah Diselesaikan

| # | Kategori | Temuan Awal | Perbaikan yang Diterapkan | Status |
|---|---|---|---|---|
| 1 | Fungsionalitas | Anchor pencarian produk Supresso (`#variant-*`) tidak membuka tab koleksi non-default (`Gourmet`, `World Blend`, `The Collection`, `Kraton`). | Menambahkan handler `activateHashTarget()` (load & `hashchange`, menghormati `prefers-reduced-motion`) pada `products-supresso.blade.php`. | Selesai |
| 2 | Fungsionalitas | Pencarian produk (`/search/products`) belum menyaring produk milik varian atau koleksi yang nonaktif. | Menambahkan filter `variant.is_active` dan `variant.collection.is_active` pada `ProductSearchController`. | Selesai |
| 3 | Konfigurasi | `.env.example` memakai `APP_LOCALE=en` dan `config/app.php` memakai `timezone=UTC`. | Menyelaraskan `.env.example`, `config/app.php` (`APP_TIMEZONE` default `Asia/Jakarta`), dan `phpunit.xml` (`APP_LOCALE=id`). | Selesai |
| 4 | Keamanan / WCAG | Link `Tautan` (`target="_blank"`) di `app-footer.blade.php` belum memiliki `rel="noopener noreferrer"`. | Menambahkan `rel="noopener noreferrer"` dan menambahkan tes regresi otomatis. | Selesai |
| 5 | Aksesibilitas | Logo header di `layouts/link.blade.php` mengarah ke `route('links')` tetapi `aria-label` berbunyi "Kembali ke beranda". | Menyelaraskan `aria-label` ke `__('ui.links.heading')`. | Selesai |
| 6 | Reliabilitas | Penggantian gambar di 10 controller admin menghapus berkas lama sebelum DB `update()` selesai. | Menambahkan `MediaUploader::commit()` atomik (rollback berkas baru saat gagal, hapus berkas lama setelah DB sukses) dan diterapkan ke seluruh 10 controller. | Selesai |
| 7 | Performa | View Composer monolitik di `AppServiceProvider` memuat seluruh 9 dataset `SiteData` ke semua partial/halaman. | Memecah `View::composer` per view/partial sesuai dataset yang benar-benar dipakai. | Selesai |
| 8 | Kompatibilitas DB | Klausa `LIKE` di `ProductSearchController` belum menyertakan `ESCAPE` eksplisit untuk SQLite. | Menambahkan klausa `ESCAPE` adaptif driver (`sqlite` & `mariadb`/`mysql`). | Selesai |
| 9 | Seeder | Berita seeder memakai tanggal hardcode `2026-09-10` dan peta Single Origin semuanya memakai `map-aceh.png`. | Mengubah tanggal seeder ke tanggal relatif `now()->subDays(7)` dan melengkapi 9 file `map-*.png` sesuai daerahnya. | Selesai |
| 10 | Konsistensi Admin | Layout admin & login membaca `config('company.*')` bukan `SiteData::setting(...)`. | Memperbarui `layouts/admin.blade.php`, `admin-footer.blade.php`, dan `layouts/auth.blade.php` ke `SiteData::setting(...)`. | Selesai |
| 11 | UX Form Admin | 8 form admin tidak memiliki `<input type="hidden" value="0">` sebelum checkbox boolean. | Menambahkan hidden input `0` pada seluruh form terkait (`social-links`, `links`, `online-stores`, `career-portals`, `factories`, `pages`, `news`, `downloads`). | Selesai |
| 12 | Integritas Data | Lebih dari 1 merek bisa diset `layout_type = supresso`, padahal route Supresso hanya memuat satu merek. | Menambahkan validasi unik `layout_type = supresso` di `Admin\BrandController`. | Selesai |
| 13 | Konsistensi Istilah | Istilah `"Hero Banner"`, `"marketplace"`, dan header CSV `"Email"` belum seragam dengan `AGENTS.md`. | Diseragamkan ke `"Spanduk Produk"`, `"lokapasar"`, dan `"Surel"`. | Selesai |
| 14 | Kebersihan Kode | Sisa `SocialLink::$fillable['icon_svg']`, `OnlineStore::ofType()`, `config('company.supresso_url')`, dan guard `TemplateEngine` di JS. | Dibersihkan. | Selesai |

---

## 3. Verifikasi Terakhir (15 Desember 2026)
- **Migrasi:** Seluruh 13 migrasi berstatus `Ran`.
- **Formatter (`./vendor/bin/pint --test`):** Lolos tanpa peringatan.
- **Automated Test (`php artisan test --compact`):** **37 tests passed (361 assertions)**.
- **Keamanan & Aset:** 0 celah XSS/SQLi/CSRF terdeteksi, 0 tautan `target="_blank"` tanpa `rel="noopener noreferrer"`, 0 aset media hilang, 100% key parity `lang/id/ui.php` & `lang/en/ui.php`.

---

## 4. Checklist Tindak Lanjut Lokal & Konten (Manual)

Hal-hal berikut berada di luar kode sumber (konfigurasi server/lokal atau konten resmi perusahaan) dan dapat ditindaklanjuti sesuai kesiapan tim:

- [ ] **Penyelarasan `.env` lokal / produksi:** Pastikan variabel berikut sudah sesuai:
  ```env
  APP_TIMEZONE=Asia/Jakarta
  APP_LOCALE=id
  APP_FALLBACK_LOCALE=id
  APP_FAKER_LOCALE=id_ID
  ```
- [ ] **Izin direktori cache & storage (LAMP / Apache `www-data`):** Agar perintah CLI (`php artisan cache:clear`) lancar bersama web server:
  ```bash
  sudo chmod -R g+rwX storage bootstrap/cache
  ```
- [ ] **Unggah berkas PDF Brosur (`/admin/downloads`):** 5 data brosur awal masih berstatus *Segera Tersedia* (`file_path = NULL`).
- [ ] **Teks resmi halaman `Tentang Kami` (`/admin/pages` → `about`):** Bagian `vision`, `values_header`, dan `factories_header` masih berisi teks dummy salinan dan kini sudah dapat langsung diubah melalui editor per-section di panel admin.
- [ ] **Lengkapi data SKU nyata (`/admin/products`):** Ganti foto placeholder (`contoh-produk.webp`) dan tautan beli (`buy_url`) serta tambahkan varian kemasan/gramatur lengkap per merek.
