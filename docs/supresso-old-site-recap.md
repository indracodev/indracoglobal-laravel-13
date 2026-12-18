# Rekap Konten Produk Supresso (Situs Lama `indracoglobal.com`)

> [!NOTE]
> Data diekstrak langsung dari 5 halaman produk Supresso versi lama (`col=1` s.d. `col=5`) pada **18 Desember 2026** tanpa gambar.
> - Pada situs lama, hanya **deskripsi pengantar merek Supresso** di bagian atas yang dibedakan antara Bahasa Indonesia dan Bahasa Inggris; seluruh deskripsi varian, *taste notes*, *roast level*, *ingredients*, dan nama SKU berbahasa Inggris pada kedua versi bahasa.
> - Kolom **Gramasi (dari URL)** diturunkan dari segmen tautan produk `indracostore.com`, karena kartu produk di situs lama hanya menampilkan jenis kemasan (`Can`, `Box`, `Bag`, `Unit`).

## Ringkasan Jumlah Data

| Koleksi | Nama Koleksi | Jumlah Varian | Jumlah Produk / SKU |
| :--- | :--- | :---: | :---: |
| `col=1` | **Single Origin** | 9 | 24 |
| `col=2` | **Gourmet** | 7 | 28 |
| `col=3` | **World Blend** | 3 | 3 |
| `col=4` | **The Collection** | 4 | 7 |
| `col=5` | **Kraton** | 1 | 3 |
| **Total** | **5 Koleksi** | **24** | **65** |

## Catatan Anomali Data pada Situs Lama

> [!WARNING]
> Saat meninjau atau menginput data ke CMS baru, perhatikan beberapa temuan ketidakkonsistenan berikut yang memang ada di situs lama `indracoglobal.com`:
> 1. **Karakter Sirilik tak terlihat (sudah dibersihkan):** Nama `Аceh Gayo` dan `Java Arabicа Organic` di situs lama mengandung huruf Sirilik (`А`, `с`, `е`, `а`). Di rekap ini sudah dinormalkan ke huruf Latin standar agar aman untuk slug dan pencarian.
> 2. **Deskripsi salah salin pada `Flores Bajawa` (`col=1`):** Deskripsinya di situs lama tertukar dengan deskripsi `Aceh Gayo` (*"Aceh Gayo coffee is often used in most coffee shops..."*), padahal *taste notes*-nya sudah benar untuk Flores Bajawa.
> 3. **Ketidaksesuaian Arabika vs Robusta pada `Lampung` & `Java` (`col=1`):** Deskripsi menyebut kopi **Robusta**, namun kolom *Ingredients* tertulis `100% Arabica Coffee`.
> 4. **Salah ketik pada `West Java` (`col=1`):** *Taste Notes* tertulis `Sweet Hone` (kurang huruf `y` dari `Sweet Honey`).
> 5. **Kolom kosong pada `World Blend` (`col=3`):** Deskripsi dan *Taste Notes* pada ketiga varian (`Costa Rica Blend`, `Brazilia Blend`, `Nanyang Coffee`) memang kosong di situs lama (`—`).
> 6. **Selisih jumlah varian `Gourmet` (`col=2`):** Situs lama memiliki **7 varian** (termasuk **Ombre Blend**), sedangkan di database lokal saat ini koleksi Gourmet memiliki 6 varian.

## Deskripsi Pengantar Merek Supresso

- **Bahasa Indonesia (ID):** Dengan biji-biji kopi yang berasal dari timur hingga barat Indonesia, koleksi kopi single-origin Supresso menghasilkan profil rasa yang premium, mewah sekaligus unik. Dengan sepenuh hati, kami fokus menyajikan kopi kualitas tinggi untuk penikmat kopi di seluruh dunia dalam bentuk biji, bubuk, drip, dan kapsul. Nikmati pengalaman kopi Indonesia dalam kualitas dan kemurniannya, bersama Supresso.
- **English (EN):** With coffee beans sourced from east to west Indonesia, Supresso's single-origin coffee collection delivers premium, luxurious, and unique flavor profiles. We wholeheartedly focus on serving high-quality coffee to coffee lovers worldwide in bean, ground, drip, and capsule forms. Experience Indonesian coffee in its purest form with Supresso.

---

## 1. Single Origin (`col=1`)
**Sumber:** https://www.indracoglobal.com/products/supresso?col=1

### 1.1. Aceh Gayo
- **Warna Tema:** `#00a5cd`
- **Deskripsi:** Aceh Gayo coffee is often used in most coffee shops commonly for cafe latte. It has light earthy notes with a mild body and bittersweet spicy chocolate taste. Soft in acidity, this coffee reveals some elegant caramel-fruity flavours, marrying a perfect combination of spicy and sweet. Its unique taste will make you crave for more.
- **Taste Notes:** Spicy - Caramel & Chocolaty - Fruity - Slightly Earthy Note
- **Acidity:** 3 / 5 | **Body:** 2.5 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Aceh Gayo Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Aceh-Gayo-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Aceh Gayo Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Aceh-Gayo-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Aceh Gayo Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Aceh-Gayo-Drip-Coffee-5-Sachets-x-10g |

### 1.2. Sumatra Mandheling
- **Warna Tema:** `#d2441e`
- **Deskripsi:** These Arabica coffee beans are not only rare and rich in history but also one of the highly recognised by gourmet coffee producers in the world. The syrupy, full body of Sumatra Mandheling, combined with its muted acidity, makes an elegant, smooth cup of coffee. A blend of sweet and spicy, exuding an exotic flavour.
- **Taste Notes:** Floral & Fruity - Sweet & Spicy - Slightly Earthy Undertones
- **Acidity:** 4 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Sumatra Mandheling Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Sumatra-Mandheling-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Sumatra Mandheling Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Sumatra-Mandheling-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Sumatra Mandheling Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Sumatra-Mandheling-Drip-Coffee-5-Sachets-x-10g |

### 1.3. Lampung
- **Warna Tema:** `#e54078`
- **Deskripsi:** Well-sought after by the worlds coffee industry, this Robusta coffee gives off an immense strong-bodied bitter taste with the essence of chocolate, slightly earthy aroma and tobacco undertones. The absence of acidity is Lampungs trademark.
- **Taste Notes:** Chocolaty - Slightly Earthy - Tobacco Notes
- **Acidity:** 0 / 5 | **Body:** 5 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee *(catatan: deskripsi menyebut Robusta)*

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Lampung Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Lampung-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Lampung Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Lampung-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Lampung Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Lampung-Drip-Coffee-5-Sachets-x-10g |

### 1.4. Manglayang
- **Warna Tema:** `#ff595b`
- **Deskripsi:** Famous for its traditional coffee cultivation that retains its original character and distinctive flavours, our Manglayang Arabica coffee provides a smooth, medium body. The gentle plum acidity flavour it exudes, complements its sweet maple syrup notes, leaving a fruity lingering mouthfeel.
- **Taste Notes:** Sweet Maple Syrup - Fruity - Acidic Plum
- **Acidity:** 2.5 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Manglayang Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Manglayang-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Manglayang Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Manglayang-Drip-Coffee-5-Sachets-x-10g |

### 1.5. West Java
- **Warna Tema:** `#046240`
- **Deskripsi:** West Java coffees sour flavour is not too dominant yet not too earthy. They have a berry-like, wine taste with a sweet honey aroma that taste great on their own or paired well with dark chocolate desserts that accentuates its flavour. To bring out its earthiness, enjoy it with a hearty brunch made with cheese, mushrooms or bacon.
- **Taste Notes:** Wine Taste - Berry Like - Sweet Hone *(typo di situs lama, seharusnya Sweet Honey)*
- **Acidity:** 0 / 5 | **Body:** 4 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso West Java Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-West-Java-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso West Java Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-West-Java-Drip-Coffee-5-Sachets-x-10g |

### 1.6. Java
- **Warna Tema:** `#80bc04`
- **Deskripsi:** Supresso Java Robusta coffee beans are thoroughly wet-processed, kicking off the acidity, drops the body and reduces the earthiness of the cup to a unique sweetness. Its strong malty taste with hints of tobacco notes will give a perfect combination when added with cocoa - great for brewing your delicious mocha.
- **Taste Notes:** Sweetness - Strong Malty - Tobacco Notes
- **Acidity:** 0 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee *(catatan: deskripsi menyebut Robusta)*

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Java Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Java-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Java Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Java-Drip-Coffee-5-Sachets-x-10g |

### 1.7. Bali Kintamani
- **Warna Tema:** `#e90b2a`
- **Deskripsi:** Grown in the highlands of Kintamani, this coffee has unique characteristics derived from wet processing method, making them slightly sweeter. The mild body of the coffee exudes a clean light and refreshing taste exhibiting a citrusy, fruity finish. It is a must-try for those who do not like the bitter taste.
- **Taste Notes:** Good Balance - Herbal & Nutty - Lively Acidity - Sweet Citrus Notes
- **Acidity:** 3 / 5 | **Body:** 2.5 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Bali Kintamani Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Bali-Kintamani-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Bali Kintamani Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Bali-Kintamani-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Bali Kintamani Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Bali-Kintamani-Drip-Coffee-5-Sachets-x-10g |

### 1.8. Flores Bajawa
- **Warna Tema:** `#d939b3`
- **Deskripsi:** Aceh Gayo coffee is often used in most coffee shops commonly for cafe latte. It has light earthy notes with a mild body and bittersweet spicy chocolate taste. Soft in acidity, this coffee reveals some elegant caramel-fruity flavours, marrying a perfect combination of spicy and sweet. Its unique taste will make you crave for more. *(catatan: salah salin dari Aceh Gayo di situs lama)*
- **Taste Notes:** Chocolate Fudges - Floral Nectareous Sweetness - Vanilla Hints - Caramel Undertones
- **Acidity:** 2 / 5 | **Body:** 4 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Flores Bajawa Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Flores-Bajawa-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Flores Bajawa Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Flores-Bajawa-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Flores Bajawa Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Flores-Bajawa-Drip-Coffee-5-Sachets-x-10g |

### 1.9. Toraja Kalosi
- **Warna Tema:** `#facd00`
- **Deskripsi:** Our Supresso Toraja Kalosi is highly valued among Japans coffee drinkers because of its quality traditional processing, offering multiple layers of flavours that reveal something upon each sip. The heavy-bodied coffee is low in acidity, and its delicate aroma denotes warm spices with a sweet and smooth aftertaste.
- **Taste Notes:** Warm Spices - Sweet & Smooth Aftertastes
- **Acidity:** 2 / 5 | **Body:** 3.5 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Toraja Kalosi Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Toraja-Kalosi-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Toraja Kalosi Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Toraja-Kalosi-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Toraja Kalosi Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Toraja-Kalosi-Drip-Coffee-5-Sachets-x-10g |

---

## 2. Gourmet (`col=2`)
**Sumber:** https://www.indracoglobal.com/products/supresso?col=2

### 2.1. Ombre Blend
- **Warna Tema:** `#483749`
- **Deskripsi:** 100% Robusta. A robusta blend consisting of only Indonesian beans roasted to Full City roast. Characterised with no acidity and a strong body, rich choco caramel aftertastes and woody nuttiness in its undertones complete this blend.
- **Taste Notes:** Rich Choco Caramel - Nutty - Spicy - Sweet Chocolaty
- **Acidity:** 0 / 5 | **Body:** 5 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Robusta Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Ombre Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Ombre-Blend-Coffee-Beans-1-Bag-x-500g |
| 2 | Supresso Ombre Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Ombre-Blend-Coffee-Beans-1-Bag-x-1000g |
| 3 | Supresso Ombre Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Ombre-Blend-Coffee-Beans-1-Can-x-200g |
| 4 | Supresso Ombre Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-ombre-blend-coffee-capsules-1-box-x-60g |

### 2.2. Décaféiné Blend
- **Warna Tema:** `#345461`
- **Deskripsi:** Teeming with exceptional fragrances alongside hints of caramel and spices, this dark roast coffee is smooth and medium-bodied with delicate acidity, all wrapped in a decaffeinated package.
- **Taste Notes:** Boldly Roasted - Notes of Caramel & Spices - Delicate Acidity
- **Acidity:** 0.5 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Dark Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Decafeine Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Decafeine-Blend-Coffee-Beans-1-Bag-x-500g |
| 2 | Supresso Decafeine Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Decafeine-Blend-Coffee-Beans-1-Bag-x-1000g |
| 3 | Supresso Decafeine Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Decafeine-Blend-Coffee-Beans-1-Can-x-200g |
| 4 | Supresso Decafeine Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-decafeine-blend-coffee-capsules-1-box-x-60g |

### 2.3. Signature Blend
- **Warna Tema:** `#797a7d`
- **Deskripsi:** 100% Arabica. Pure 100% Arabica coffee beans originating from various regions in Indonesia, and roasted with the Full City Roast mode. Relish in unmatched acidity along with hints of warm spices, tropical fruits and chocolaty caramel nuances.
- **Taste Notes:** Tropical Fruity - Warm Spices - Choco Caramel Nuances
- **Acidity:** 3 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Signature Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Signature-Blend-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Signature Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Signature-Blend-Coffee-Beans-1-Bag-x-1000g |
| 3 | Supresso Signature Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Signature-Blend-Coffee-Beans-1-Bag-x-500g |
| 4 | Supresso Signature Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-signature-blend-coffee-capsules-1-box-x-60g |

### 2.4. Espresso Blend
- **Warna Tema:** `#24a8a3`
- **Deskripsi:** 70% Arabica - 30% Robusta. A 70/30 blend of Arabica and Robusta beans originating from the vast regions of Indonesia and roasted with the Full City Roast mode. Experience the dark chocolate hints alongside caramel and romantic florals of this one of a kind blend with medium acidity and heavy body.
- **Taste Notes:** Dark Chocolate - Caramel - Romantic Florals
- **Acidity:** 3 / 5 | **Body:** 4 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 70% Arabica & 30% Robusta Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Espresso Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Espresso-Blend-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Espresso Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Espresso-Blend-Coffee-Beans-1-Bag-x-1000g |
| 3 | Supresso Espresso Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Espresso-Blend-Coffee-Beans-1-Bag-x-500g |
| 4 | Supresso Espresso Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-espresso-blend-coffee-capsules-1-box-x-60g |

### 2.5. Equilibre Blend
- **Warna Tema:** `#7b7727`
- **Deskripsi:** 50% Arabica - 50% Robusta. A 50/50 blend of Arabica and Robusta beans made with coffee grown and farmed in Indonesia and roasted with the City+ Roast mode. With a lower acidity compared to our Signature and Espresso blends, Equilibre is a balanced blend which possesses good body alongside sweet fruity and floral aftertastes with nutty and warm spice nuances.
- **Taste Notes:** Sweet Fruity Floral Aftertaste - Nutty Warm Spice Nuances
- **Acidity:** 2 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** City+ Roast
- **Komposisi / Ingredients:** 50% Arabica & 50% Robusta Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Equilibre Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Equilibre-Blend-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Equilibre Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Equilibre-Blend-Coffee-Beans-1-Bag-x-1000g |
| 3 | Supresso Equilibre Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Equilibre-Blend-Coffee-Beans-1-Bag-x-500g |
| 4 | Supresso Equilibre Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-equilibre-blend-coffee-capsules-1-box-x-60g |

### 2.6. Lumiere Blend
- **Warna Tema:** `#837bfa`
- **Deskripsi:** 30% Arabica - 70% Robusta. A 30/70 blend of Arabica and Robusta beans originating from the different regions of Indonesia and roasted with the City+ Roast mode. Taste the complementary sweet chocolaty hints, warm spices and slight earthiness amongst the caramel chocolaty undertones, with lower acidity and strong body.
- **Taste Notes:** Sweet Chocolaty & Warm Spices - Slight Earthy - Caramel Chocolaty Undertones
- **Acidity:** 1 / 5 | **Body:** 4.5 / 5
- **Roast Level / Proses:** City+ Roast
- **Komposisi / Ingredients:** 30% Arabica Coffee & 70% Robusta

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Lumiere Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Lumiere-Blend-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Lumiere Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Lumiere-Blend-Coffee-Beans-1-Bag-x-1000g |
| 3 | Supresso Lumiere Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Lumiere-Blend-Coffee-Beans-1-Bag-x-500g |
| 4 | Supresso Lumiere Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-lumiere-blend-coffee-capsules-1-box-x-60g |

### 2.7. Exotic Blend
- **Warna Tema:** `#ac1239`
- **Deskripsi:** 20% Arabica - 80% Robusta. An 20/80 blend of Arabica and Robusta roasted with the City+ Roast mode and consisting of only Indonesian beans. Its lowest acidity amongst our Gourmet Collection and high bitterness characterise this blend, with sweet chocolaty aftertastes and woody, nuttiness in its undertones.
- **Taste Notes:** Sweet Chocolaty Aftertaste - Woody - Nutty - Chocolaty Undertones
- **Acidity:** 1 / 5 | **Body:** 4 / 5
- **Roast Level / Proses:** City+ Roast
- **Komposisi / Ingredients:** 20% Arabica Coffee & 80% Robusta

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Exotic Blend Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Exotic-Blend-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Exotic Blend Coffee Beans | Bag | 1 Bag × 500 g | https://indracostore.com/product/Supresso-Exotic-Blend-Coffee-Beans-1-Bag-x-500g |
| 3 | Supresso Exotic Blend Coffee Beans | Bag | 1 Bag × 1000 g | https://indracostore.com/product/Supresso-Exotic-Blend-Coffee-Beans-1-Bag-x-1000g |
| 4 | Supresso Exotic Blend Coffee Capsules | Box | 1 Box × 60 g | https://indracostore.com/product/supresso-exotic-blend-coffee-capsules-1-box-x-60g |

---

## 3. World Blend (`col=3`)
**Sumber:** https://www.indracoglobal.com/products/supresso?col=3

### 3.1. Costa Rica Blend
- **Warna Tema:** `#6E3629`
- **Deskripsi:** —
- **Taste Notes:** —
- **Acidity:** 3 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 60% Costa Rican Coffee & 40% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Costa Rica Blend Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Costa-Rica-Blend-Drip-Coffee-5-Sachets-x-10g |

### 3.2. Brazilia Blend
- **Warna Tema:** `#250187`
- **Deskripsi:** —
- **Taste Notes:** —
- **Acidity:** 2 / 5 | **Body:** 4 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 60% Brazilian Coffee & 40% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Brazilia Blend Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Brazilia-Blend-Drip-Coffee-5-Sachets-x-10g |

### 3.3. Nanyang Coffee
- **Warna Tema:** `#ECC6A1`
- **Deskripsi:** —
- **Taste Notes:** —
- **Acidity:** 0 / 5 | **Body:** 0 / 5
- **Roast Level / Proses:** Rich & Strong
- **Komposisi / Ingredients:** 100% Pure Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Nanyang Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Nanyang-Drip-Coffee-5-Sachets-x-10g |

---

## 4. The Collection (`col=4`)
**Sumber:** https://www.indracoglobal.com/products/supresso?col=4

### 4.1. Luwak Prestige
- **Warna Tema:** `#85754e`
- **Deskripsi:** Characterised by its velvety and sweet chocolaty-caramel taste profile, Luwak is a rare and exotic coffee that leaves every coffee lover intrigued and typically found on bucket lists around the world. A perfect cup for you if you like your coffee smooth with a clean aftertaste.
- **Taste Notes:** Chocolaty Caramel - Velvety Sweetness - Clean Aftertastes
- **Acidity:** 1.5 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Civet Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Luwak Prestige Arabica Coffee Beans | Can | 1 Can × 100 g | https://indracostore.com/product/Supresso-Luwak-Prestige-Arabica-Coffee-Beans-1-Can-x-100g |
| 2 | Supresso Luwak Prestige Arabica Coffee Capsules | Box | 10 Capsules × 6 g | https://indracostore.com/product/Supresso-Luwak-Prestige-Arabica-Coffee-Capsules-10-Capsules-x-6g |
| 3 | Supresso Luwak Prestige Arabica Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Luwak-Prestige-Arabica-Drip-Coffee-5-Sachets-x-10g |

### 4.2. Sumatra Peaberry
- **Warna Tema:** `#0c86ad`
- **Deskripsi:** Peaberry is known to be significantly sweeter than other beans because of its exclusive access to the fruit. With delicate fruity fragrance, as well as subtle nutty and herbal character, the medium acidity enveloped in sweetness carries through into the long finish.
- **Taste Notes:** Fresh Herbal - Fruity Cereal - Sweet & Long Aftertastes
- **Acidity:** 3 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Peaberry Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Peaberry-Coffee-Beans-1-Can-x-200g |
| 2 | Supresso Peaberry Drip Coffee | Box | 5 Sachets × 10 g | https://indracostore.com/product/Supresso-Peaberry-Drip-Coffee-5-Sachets-x-10g |

### 4.3. Sumatra Mandheling Rainforest
- **Warna Tema:** `#1c8000`
- **Deskripsi:** Considered by many to be the best coffee beans that Sumatra produces, our Rainforest Alliance Certified Sumatra Mandheling Rainforest coffee is packed with sweet floral and fruity flavours, and a spicy aroma that finishes off with a slightly earthy undertone. You can try pairing our Sumatran coffee with sweet and creamy desserts.
- **Taste Notes:** Floral & Fruity - Sweet - Spicy - Slightly Earthy Undertones
- **Acidity:** 4 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Sumatra Mandheling Rainforest Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Sumatra-Mandheling-Rainforest-Coffee-Beans-1-Can-x-200g |

### 4.4. Java Arabica Organic
- **Warna Tema:** `#7f0099`
- **Deskripsi:** One of the best farm-to-cup Indonesian coffee comes from Java. These USDA organic approved beans are grown in high altitude without the use of pesticides, herbicides, or other chemicals. With mild acidity and heavy-body, its flavour is elegantly sweet with a subtle earthiness that lingers on.
- **Taste Notes:** Delicate Sweetness - Slightly Earthy - Woody & Herbal - Long Aftertastes
- **Acidity:** 1.5 / 5 | **Body:** 3 / 5
- **Roast Level / Proses:** Full City Roast
- **Komposisi / Ingredients:** 100% Arabica Coffee

| # | Nama Produk / SKU | Kemasan | Gramasi (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso Java Arabica Organic Coffee Beans | Can | 1 Can × 200 g | https://indracostore.com/product/Supresso-Java-Arabica-Organic-Coffee-Beans-1-Can-x-200g |

---

## 5. Kraton (`col=5`)
**Sumber:** https://www.indracoglobal.com/products/supresso?col=5

### 5.1. Kraton
- **Warna Tema:** `#ff7a33`
- **Deskripsi:** New Normal, New Changes. Specification Dimensions : 102mm x 337mm x 220mm Weight : 2.6kg Water container capacity : 550ml
- **Taste Notes:** —
- **Acidity:** — | **Body:** —
- **Roast Level / Proses:** —
- **Komposisi / Ingredients:** —

| # | Nama Produk / SKU | Kemasan | Gramasi / Berat (dari URL) | Tautan Beli (`indracostore.com`) |
| :-: | :--- | :--- | :--- | :--- |
| 1 | Supresso KRATON Coffee Capsule Machine (Black) | Unit | 1 Unit × 5000 g | https://indracostore.com/product/Supresso-KRATON-Coffee-Capsule-Machine-(Black)-1-Unit-x-5000g |
| 2 | Supresso KRATON Coffee Capsule Machine (White) | Unit | 1 Unit × 5000 g | https://indracostore.com/product/Supresso-KRATON-Coffee-Capsule-Machine-(White)-1-Unit-x-5000g |
| 3 | Supresso KRATON Coffee Capsule Machine (Orange) | Unit | 1 Unit × 5000 g | https://indracostore.com/product/Supresso-KRATON-Coffee-Capsule-Machine-(Orange)-1-Unit-x-5000g |
