# CMS Halaman Statis Per-Section & Rich Text Editor

Dokumen ini menjelaskan cara kerja pengelolaan konten dan gambar per-section pada halaman statis (`/admin/pages`) beserta Rich Text Editor Vanilla JS dan sanitizer keamanan server-side.

---

## 1. Arsitektur Data & Caching

- **Tabel `pages`** (`App\Models\Page`): menyimpan metadata SEO (`title`, `meta_description`), status aktif, dan konten dokumen penuh (`content`) untuk halaman dokumen panjang (`privacy`, `terms`).
- **Tabel `page_sections`** (`App\Models\PageSection`): menyimpan konten granular per bagian pada suatu halaman:
  - `section_key` (unik per halaman, mis. `intro`, `timeline_1971`, `export`)
  - `title`, `subtitle`, `body` (JSON bilingual `id` & `en`)
  - `image_light` & `image_dark` (dukung gambar adaptif mode terang/gelap, dikelola atomik via `MediaUploader::commit()`)
  - `extra` (JSON metadata tambahan seperti `label` untuk tampilan admin dan `year` untuk linimasa `about`)
  - `sort_order` & `is_active`
- **Caching & Fallback (`App\Support\SiteData`):**
  - `SiteData::pageSections($pageSlug)` — seluruh section aktif suatu halaman (di-cache 1 jam & di-memoize per request).
  - `SiteData::pageSection($pageSlug, $sectionKey)` — mengambil satu section spesifik.
  - `SiteData::pageSectionsByPrefix($pageSlug, $prefix)` — mengambil daftar section berulang terurut (mis. `timeline_*`, `value_*`, `stage_*`).
  - Setiap halaman Blade publik memiliki *fallback* otomatis ke `lang/*/ui.php` dan aset bawaan jika suatu field dikosongkan.

---

## 2. Rich Text Editor & Sanitizer (`App\Support\RichText`)

Editor teks dibangun menggunakan **Vanilla JS murni** ([rich-editor.js](../public/assets/js/rich-editor.js)) dan komponen Blade [`<x-admin.rich-editor />`](../resources/views/components/admin/rich-editor.blade.php) tanpa jQuery maupun CDN eksternal, serta selalu disanitasi di sisi server menggunakan `DOMDocument` allowlist ([RichText.php](../app/Support/RichText.php)).

### 3 Profil Format
| Mode | Penggunaan | Tag & Atribut yang Diizinkan | Perilaku Khusus |
|---|---|---|---|
| `inline` | Judul & subjudul section (`<h1>`, `<h2>`, `<h3>`, `<figcaption>`) | `<strong>`, `<em>`, `<br>`, `<span class="fw-thin\|fw-light\|fw-normal\|fw-medium\|fw-semibold\|fw-bold\|small\|text-uppercase">` | Menekan `Enter` menyisipkan `<br>`; tag blok (`<p>`/`<div>`) dikonversi ke `<br>` agar markup heading tetap valid secara semantik HTML. |
| `block` | Isi paragraf & daftar poin section (`body`) | Semua tag `inline` + `<p>`, `<ul>`, `<ol>`, `<li>`, `<a>` (`http://`, `https://`, `mailto:`, `tel:`, `/`) | Tautan eksternal otomatis diberi `target="_blank" rel="noopener noreferrer"`. |
| `document` | Dokumen panjang (`privacy`, `terms`) | Semua tag `block` + `<h2>`, `<h3>`, `<h4>` | Cocok untuk dokumen legal berjenjang. |

### Cara Membuat Efek Judul 2 Baris (Pengganti `.title-2-line` + `max-width`)
Pada editor **Judul Bagian** (`mode="inline"`):
1. Ketik teks baris pertama, sorot lalu klik tombol **Tipis** (`<span class="fw-thin">...</span>`).
2. Tekan **Enter** (atau tombol *Baris baru* `<br>`).
3. Ketik teks baris kedua, sorot lalu klik tombol **Tebal** (`<strong>...</strong>`).

Hasilnya otomatis tipis di atas (`Roboto Thin 100`) dan tebal di bawah (`Roboto Bold 700`) secara konsisten untuk Bahasa Indonesia maupun Inggris tanpa perlu mengatur CSS `max-width: ...ch` satu per satu.

### Keamanan Sanitasi
- Seluruh `<script>`, `<style>`, `<iframe>`, `<object>`, `<embed>`, `<svg>`, atribut `on*`, atribut `style`, class liar, dan tautan `javascript:` dibuang total oleh `RichText::sanitize()` saat **disimpan** maupun saat **dirender** (*defense-in-depth*).
- Event *paste* pada editor otomatis membersihkan gaya liar dari MS Word / Google Docs.
- Konten lama berbentuk teks biasa (tanpa tag HTML) tetap didukung penuh (baris kosong otomatis menjadi `<p>`, baris baru menjadi `<br>`).

---

## 3. Daftar 48 Section Bawaan (`PageSectionSeeder`)

Di-seed melalui [PageSectionSeeder.php](../database/seeders/PageSectionSeeder.php) (terhubung di `PublicationsAndPagesSeeder`):

| Halaman (`slug`) | Jumlah | Daftar `section_key` |
|---|---:|---|
| `home` | 13 | `hero`, `intro`, `newsletter`, `focus_header`, `focus_distribution`, `focus_ecommerce`, `focus_fnb`, `trust`, `store_promo`, `contact_header`, `contact_office`, `contact_phone`, `contact_email` |
| `about` | 15 | `intro`, `timeline_1971`, `timeline_1977`, `timeline_1996`, `timeline_2000`, `timeline_2018`, `vision`, `mission`, `values_header`, `value_customer_focus`, `value_teamwork`, `value_innovation`, `value_integrity`, `value_resources`, `factories_header` |
| `businesses` | 8 | `export`, `oem`, `distribution`, `distribution_domestic`, `distribution_international`, `online`, `online_ecommerce`, `online_marketplace` |
| `career` | 7 | `hero`, `stage_1`, `stage_2`, `stage_3`, `stage_4`, `stage_5`, `portals_header` |
| `store` | 2 | `official_stores`, `marketplaces` |
| `contact` | 3 | `header`, `domestic_sales`, `international_sales` |
| `privacy`, `terms` | — | Menggunakan editor dokumen penuh (`pages.content`, mode `document`) dengan fallback konten legal bawaan. |

### Route Panel Administrator
- `GET /admin/pages` — Daftar halaman statis beserta jumlah bagiannya.
- `GET /admin/pages/{page}/edit` — Pengaturan SEO/dokumen halaman + daftar bagian (section).
- `GET /admin/pages/{page}/sections/create` & `POST` — Tambah bagian baru.
- `GET /admin/pages/{page}/sections/{section}/edit` & `PUT` — Ubah teks rich text & gambar terang/gelap (terikat *scoped route binding*).
- `DELETE /admin/pages/{page}/sections/{section}` — Hapus bagian beserta gambar terkelola.
