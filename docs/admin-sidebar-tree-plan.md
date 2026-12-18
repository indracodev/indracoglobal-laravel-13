# Rencana Struktur Pohon Menu Sidebar Admin

**Tanggal:** 17–18 Desember 2026  
**Status:** Selesai diimplementasikan & terverifikasi

## 1. Keputusan Sementara
- **Perilaku buka-tutup:** **Mode Bebas** (beberapa cabang boleh terbuka bersamaan, tanpa `data-bs-parent` accordion).
- **Kedalaman pohon:** **2 tingkat** khusus pada cabang **Katalog Produk** (menggunakan Bootstrap 5.3.8 Collapse bawaan, tetap mendukung keyboard, `aria-expanded`, mode gelap/terang terbalik, offcanvas seluler, dan `prefers-reduced-motion`).
- **Auto-buka cabang aktif:** Cabang tingkat-1 (dan sub-cabang tingkat-2 bila ada) yang berisi halaman aktif otomatis terbuka (`show` + `aria-expanded="true"`).
- **Badge Interaksi:** Jumlah pesan kontak belum dibaca tetap ditampilkan pada header cabang **Interaksi** walaupun cabang dalam keadaan tertutup.

## 2. Usulan Peta Pohon Menu Sidebar (Untuk Direview)

```text
• Dasbor                       (selalu terlihat)
• Laporan Situs                (selalu terlihat)

▸ Katalog Produk               (2 tingkat)
   ├─ ▸ Produk Konsumen
   │     ├─ Merek Konsumen
   │     ├─ Koleksi / Seri Merek
   │     ├─ Varian Produk
   │     ├─ SKU / Produk
   │     └─ Spanduk Produk
   ├─ ▸ Jasa Boga & Peralatan
   │     ├─ Jasa Boga
   │     ├─ Kategori Peralatan
   │     └─ Mesin & Peralatan
   └─ ▸ Master Atribut
         ├─ Kategori Konsumen
         ├─ Jenis Produk
         ├─ Jenis Kemasan
         └─ Gramatur

▸ Konten & Publikasi
   ├─ Halaman Statis
   ├─ Berita & Acara
   └─ Unduhan / Brosur

▸ Saluran & Perusahaan
   ├─ Toko Daring
   ├─ Media Sosial
   ├─ Daftar Tautan
   ├─ Kontak Penjualan
   ├─ Lokasi Pabrik
   └─ Portal Karir

▸ Interaksi                    [badge angka pesan baru]
   ├─ Pesan Kontak             [badge angka pesan baru]
   └─ Pelanggan Buletin

▸ Pengaturan & Akun
   ├─ Pengaturan Situs
   ├─ Pengguna Admin
   └─ Profil & Kata Sandi

• Halaman Publik               (pintasan luar)
```

## 3. Catatan Berkas yang Akan Diubah Saat Disetujui
- `resources/views/admin/partials/admin-sidebar.blade.php`
- `public/assets/css/admin.css`

## 4. Ringkasan Fitur yang Sudah Selesai & Terverifikasi Hari Ini (55/55 PHPUnit Lulus, Pint Lulus)
1. Identitas Visual & Aset SEO Global di Pengaturan Situs (3 pasang logo terang/gelap, favicon, OG Image SEO, latar halaman masuk — upload + reset bawaan).
2. Profil & Ubah Kata Sandi Admin (`/admin/profile`) + CRUD Pengguna Admin (`/admin/users`) dengan proteksi akun sendiri & admin terakhir.
3. Sinkronisasi otomatis logo CTA INDRACO Store di halaman Produk dari CRUD Toko Daring.
4. SEO Default (Meta Description ID/EN) + Google Search Console Verification & GA4 Measurement ID.
5. CRUD Kontak Penjualan Dinamis Domestik & Internasional (`/admin/sales-contacts`).
6. Pengaturan Notifikasi Surel Pesan Kontak Masuk (opsional, default nonaktif & fail-safe).
7. Paginasi ikon ringkas (`« ‹ 1 2 3 … › »`) + pemilih jumlah item (`5–10`) di halaman Berita + berkas `lang/{id,en}/pagination.php`.
8. Optimasi & kompresi gambar otomatis ke WebP (resize proporsional + EXIF auto-orient) terpusat di `MediaUploader` beserta 4 pengaturannya di Pengaturan Situs (*Dimensi Standar*, *Dimensi Lebar/Latar*, *Target Ukuran KB*, *Batas File Mentah MB*).
