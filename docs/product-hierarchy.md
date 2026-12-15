# Hirarki & Pengelompokan Produk — INDRACO Global

Dokumen ini menjadi acuan resmi struktur katalog produk INDRACO Global yang sudah disepakati dan diterapkan pada skema database, panel administrator, tampilan publik, serta pencarian produk.

---

## 1. Peta Besar 3 Pilar Produk

Katalog produk di situs publik terbagi menjadi **3 pilar terpisah**:

```mermaid
flowchart TD
    Root["Produk INDRACO"] --> P1["1. Produk Konsumen<br/>(/products, /products/supresso, /products/non-supresso)"]
    Root --> P2["2. Jasa Boga / Foodservice<br/>(/foodservice)"]
    Root --> P3["3. Mesin & Peralatan Khusus<br/>(/equipment)"]

    P1 --> B1["Spanduk Carousel Hero<br/>(product_banners)"]
    P1 --> B2["Katalog Merek & SKU<br/>(brands, brand_collections, product_variants, product_types, products)"]
    P1 --> B3["Tautan Toko Daring & Lokapasar"]

    P2 --> F1["Item Jasa Boga<br/>(foodservice_items)"]

    P3 --> E1["Kategori Peralatan<br/>(equipment_categories)"]
    E1 --> E2["Item Mesin & Peralatan<br/>(equipment_items)"]
```

---

## 2. Hirarki 7 Level Produk Konsumen

```mermaid
flowchart TD
    L1["1. Category (product_categories)<br/>Contoh: Coffee, Coconut Milk, Chocolate, Ginger, Creamer & Sugar"]
    L2["2. Brand (brands)<br/>Contoh: Supresso, BaliCafé, UCAFÉ, Rasa Sayang, Tugu Buaya,<br/>Uang Emas, BROCHOCO, Jaheku, intiRasa, Hao Cafe"]
    L3["3. Collection / Series (brand_collections — Opsional)<br/>Contoh Supresso: Single Origin, Gourmet, World Blend, The Collection, Kraton"]
    L4["4. Variant (product_variants — Opsional)<br/>Contoh Supresso: Aceh Gayo, Sumatra Mandheling, Lampung, West Java...<br/>Contoh Non-Supresso: Kopi+Susu, Arabica Gold, Jahe Madu, Original..."]
    L5["5. Product / SKU (products)<br/>Item siap jual (foto, tautan beli, komposisi nama & kemasan otomatis)"]

    T["5a. Product Type (product_types)<br/>Kopi: Biji Kopi / Coffee Beans, Kopi Bubuk / Ground Coffee,<br/>Kapsul Kopi / Coffee Capsules, Kopi Drip / Drip Coffee, Kopi Instan / Instant Coffee, Mesin Kopi<br/>Lainnya: Minuman Bubuk / Beverage Powder, Santan Bubuk / Coconut Milk Powder"]
    PK["5b. Packaging (packaging_types — Global)<br/>Can, Bag, Box, Strip Pack, Sachet, Pouch, Tupper"]
    GR["5c. Grammage (grammages — Global)<br/>200 g, 500 g, 1000 g, 10 sachets x 65 g, dll."]
    CP["Profil Khusus Kopi (opsional pada product_variants)<br/>color_hex, circle_image, map_image, description,<br/>taste_notes, acidity_label/score, body_label/score, roast_level, ingredient"]

    L1 --> L2
    L2 --> L3
    L3 --> L4
    L2 -.->|"Jika tanpa Collection"| L4
    L4 --> L5
    L4 --- CP
    T --> L5
    PK --> L5
    GR --> L5
```

### Aturan & Keputusan Resmi
1. **Pembakuan istilah 3 level di bawah Merek:**
   - **Koleksi / Seri Merek** (`brand_collections`) — opsional (dipakai Supresso; dapat dipakai merek lain jika diperlukan).
   - **Varian Produk** (`product_variants`) — opsional, menyimpan rasa/asal serta atribut profil kopi (opsional).
   - **Jenis / Tipe Produk** (`product_types`) — master bilingual bentuk olahan produk, terhubung opsional ke `product_categories`.
2. **Kategori di level SKU (`products.product_category_id`):**
   - Bersifat opsional; jika kosong otomatis mengikuti `brands.product_category_id` (`Product::resolvedCategory()`).
   - Mendukung kasus 1 merek lintas kategori (mis. *Kraton* tetap berada di tab koleksi **Supresso**).
3. **Kemasan & Gramatur bersifat global (lintas kategori):**
   - `packaging_types` (`Can`, `Bag`, `Box`, `Strip Pack`, `Sachet`, `Pouch`, `Tupper`) dan `grammages` (`200 g`, `500 g`, `1000 g`, `10 sachets x 65 g`) dapat digunakan ulang lintas kategori tanpa duplikasi.
4. **Komposisi Otomatis Nama & Label Kemasan SKU (dengan Override Manual):**
   - `Product::displayName($locale, $includeBrand, $includeVariant)`:
     - Jika kolom `products.name` diisi manual, sistem menampilkan nilai manual tersebut.
     - Jika dikosongkan (`null`), sistem otomatis menyusun `[Brand] [Variant] [ProductType]` sesuai bahasa aktif (`id`/`en`).
     - Di halaman Supresso (di dalam blok varian), ditampilkan tanpa mengulang nama merek (`Aceh Gayo Biji Kopi` / `Aceh Gayo Coffee Beans`).
     - Di hasil pencarian & halaman non-Supresso, ditampilkan lengkap (`Supresso Aceh Gayo Coffee Beans`).
   - `Product::displayPackLabel($locale)`:
     - Jika kolom `products.pack_label` diisi manual, sistem menampilkan nilai manual tersebut.
     - Jika dikosongkan (`null`), sistem otomatis menyusun `[PackagingType] [Grammage]` (mis. `Can 200 g`, `Bag 10 sachets x 65 g`).

---

## 3. Contoh Format Deklarasi Produk

| Level | Contoh 1 (Supresso) | Contoh 2 (Non-Supresso Kopi) | Contoh 3 (Non-Kopi) |
|---|---|---|---|
| **Category** | Coffee *(Kopi)* | Coffee *(Kopi)* | Coconut Milk *(Santan)* |
| **Brand** | Supresso | Rasa Sayang | intiRasa |
| **Collection / Series** | Single Origin | *(kosong)* | *(kosong)* |
| **Variant** | Aceh Gayo *(+ profil kopi)* | Kopi+Susu | Original |
| **Type** | Coffee Beans *(Biji Kopi)* | Instant Coffee *(Kopi Instan)* | Coconut Milk Powder *(Santan Bubuk)* |
| **Packaging** | Can | Bag | Box / Sachet |
| **Grammage** | 200 g | 10 sachets x 65 g | 10 sachets x 65 g |
| **Hasil Tampilan** | **Supresso Aceh Gayo Coffee Beans** — `Can 200 g` | **Rasa Sayang Kopi+Susu Kopi Instan** — `Bag 10 sachets x 65 g` | **intiRasa Original Santan Bubuk** — `Box 10 sachets x 65 g` |

---

## 4. Pemetaan Tabel, Model & Menu Panel Admin

| Tabel | Model | Route Panel Admin | Menu Sidebar |
|---|---|---|---|
| `product_categories` | `App\Models\ProductCategory` | `/admin/product-categories` | Kategori Konsumen |
| `brands` | `App\Models\Brand` | `/admin/brands` | Merek Konsumen |
| `brand_collections` | `App\Models\BrandCollection` | `/admin/brand-collections` | Koleksi / Seri Merek |
| `product_variants` | `App\Models\ProductVariant` | `/admin/product-variants` | Varian Produk |
| `product_types` | `App\Models\ProductType` | `/admin/product-types` | Jenis Produk |
| `packaging_types` | `App\Models\PackagingType` | `/admin/packaging-types` | Jenis Kemasan |
| `grammages` | `App\Models\Grammage` | `/admin/grammages` | Gramatur |
| `products` | `App\Models\Product` | `/admin/products` | SKU / Produk |
| `product_banners` | `App\Models\ProductBanner` | `/admin/product-banners` | Spanduk Produk |

### Atribut Profil Khusus Kopi (`product_variants`)
Digunakan pada tampilan banner profil varian Supresso (`resources/views/pages/products-supresso.blade.php`):
- `color_hex` — warna aksen latar banner & lingkaran navigasi varian.
- `circle_image` — foto lingkaran pada navigasi sticky varian.
- `map_image` — peta asal kopi (`map-aceh.png`, `map-sumatra.png`, `map-lampung.png`, `map-manglayang.png`, `map-west-java.png`, `map-java.png`, `map-bali.png`, `map-flores.png`, `map-toraja.png`).
- `description` (ID/EN) & `taste_notes` (ID/EN).
- `acidity_label` (ID/EN) & `acidity_score` (`0.0`–`5.0`, dirender menjadi 5 titik `● ● ● ◐ ○` lewat `SiteData::ratingDots()`).
- `body_label` (ID/EN) & `body_score` (`0.0`–`5.0`).
- `roast_level` (mis. `FULL CITY ROAST`) & `ingredient` (ID/EN, mis. `100% Kopi Arabica`).

### Cakupan Pencarian Produk (`/id/search/products` & `/en/search/products`)
`App\Http\Controllers\ProductSearchController` mencari lintas kolom aktif (case-insensitive, aman wildcard `LIKE ... ESCAPE` di MariaDB/MySQL & SQLite):
- `products.name` (ID/EN) & `products.pack_label` (ID/EN)
- `brands.name`
- `product_variants.name` (ID/EN) — hanya varian & koleksi aktif
- `product_types.name` (ID/EN) — hanya tipe aktif
- `packaging_types.name` (ID/EN) — hanya kemasan aktif
- `grammages.label` — hanya gramatur aktif
