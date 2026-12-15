# Dokumentasi Proyek — INDRACO Global (Laravel 13)

Direktori ini menyimpan dokumentasi teknis, arsitektur data, serta rekap audit & perubahan sebagai acuan review dan pengembangan lanjutan aplikasi web **PT. INDRACO GLOBAL INDONESIA**.

## Daftar Dokumen

| Dokumen | Isi & Tujuan |
|---|---|
| [product-hierarchy.md](product-hierarchy.md) | Bagan dan standar resmi pengelompokan produk (3 pilar produk, hirarki 7 level Produk Konsumen, profil kopi, komposisi otomatis SKU, dan pemetaan tabel/CRUD). |
| [static-pages-cms.md](static-pages-cms.md) | Panduan arsitektur CMS Halaman Statis per-section (`page_sections`), Rich Text Editor Vanilla JS (`inline`/`block`/`document`), sanitizer server-side, dan daftar 48 section bawaan. |
| [audit-and-changelog.md](audit-and-changelog.md) | Rekap hasil audit proyek, daftar perbaikan yang telah diterapkan (termasuk halaman Tautan/Linktree), serta checklist konten & operasional yang perlu ditindaklanjuti. |
| `template-reference/` | Template statis HTML/CSS/JS acuan awal desain. |

## Ringkasan Teknis Singkat
- **Stack:** Laravel 13, PHP 8.4, Blade, MariaDB/MySQL, Bootstrap 5.3.8, Bootstrap Icons 1.13.1, Vanilla JS (tanpa jQuery), GSAP + ScrollTrigger (khusus halaman `about`).
- **Multi-Bahasa:** URL publik berprefix `/{locale}` (`id` default, `en`) dengan `hreflang`, canonical URL, dan `sitemap.xml` otomatis.
- **Panel Administrator:** `/admin/*` (terproteksi middleware `auth` & `admin`, dengan cache `App\Support\SiteData` yang di-invalidasi otomatis saat data berubah).
- **Standar Proyek:** Lihat [AGENTS.md](../AGENTS.md) di root repositori.
