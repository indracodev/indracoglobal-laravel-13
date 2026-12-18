<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $pagesBySlug = Page::query()->get()->keyBy('slug');

        $definitions = [
            'home' => [
                [
                    'section_key' => 'hero',
                    'title' => [
                        'id' => 'Mendekatkan Rasa, Menghubungkan Kehidupan.',
                        'en' => 'Bringing Flavors Closer, Connecting Lives.',
                    ],
                    'subtitle' => [
                        'id' => 'Mendekatkan Rasa dengan Kopi Berkualitas Sejak 1971',
                        'en' => 'Bringing Flavors Closer with Quality Coffee Since 1971',
                    ],
                    'body' => [
                        'id' => '<p>Dari secangkir kopi hingga berbagai produk sehari-hari, INDRACO hadir untuk membuat hidup lebih hangat, praktis, dan bermakna.</p>',
                        'en' => '<p>From a warm cup of coffee to everyday essentials, INDRACO is here to make life warmer, easier, and more meaningful.</p>',
                    ],
                    'extra' => ['label' => 'Hero Banner Beranda'],
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'intro',
                    'title' => [
                        'id' => 'PT INDRACO GLOBAL INDONESIA',
                        'en' => 'PT INDRACO GLOBAL INDONESIA',
                    ],
                    'body' => [
                        'id' => '<p>Kami INDRACO – Dimulai pada tahun 1971 dengan gudang di Sumatera oleh pendiri kami, kami telah terus tumbuh dan berkembang menjadi beberapa fasilitas manufaktur canggih di seluruh Indonesia dan Singapura.</p><p>Di INDRACO, kami berusaha untuk berinovasi dalam industri yang selalu berubah dan dapat beroperasi dengan kecerdasan dan kreativitas yang dengan bangga kami bawa dan tanamkan dalam semua usaha kami, sejak momen pendirian kami.</p>',
                        'en' => '<p>We are INDRACO – Started in 1971 with a warehouse in Sumatra by our founder, we have continuously grown and expanded into advanced manufacturing facilities across Indonesia and Singapore.</p><p>At INDRACO, we strive to innovate in an ever-changing industry and operate with intelligence and creativity that we proudly embed in every endeavor since the day we were founded.</p>',
                    ],
                    'extra' => ['label' => 'Pengantar Perusahaan'],
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'newsletter',
                    'title' => [
                        'id' => '<span class="fw-thin">Buletin</span><br><strong>Kami</strong>',
                        'en' => '<span class="fw-thin">Our</span><br><strong>Newsletter</strong>',
                    ],
                    'extra' => ['label' => 'Kartu Buletin'],
                    'sort_order' => 3,
                ],
                [
                    'section_key' => 'focus_header',
                    'title' => [
                        'id' => 'Fokus Usaha Kami',
                        'en' => 'Our Business Focus',
                    ],
                    'extra' => ['label' => 'Judul Fokus Usaha'],
                    'sort_order' => 4,
                ],
                [
                    'section_key' => 'focus_distribution',
                    'title' => [
                        'id' => 'Jalur Distribusi',
                        'en' => 'Distribution Channels',
                    ],
                    'body' => [
                        'id' => '<p>Kami mengandalkan sistem distribusi dengan beberapa jalur pendukung, membawa misi dan layanan kami ke seluruh penjuru negeri.</p>',
                        'en' => '<p>We rely on a multi-channel distribution network, delivering our mission and services to every corner of the nation.</p>',
                    ],
                    'image_light' => 'assets/images/landing-icon-distribution.png',
                    'extra' => ['label' => 'Fokus Usaha — Jalur Distribusi'],
                    'sort_order' => 5,
                ],
                [
                    'section_key' => 'focus_ecommerce',
                    'title' => [
                        'id' => 'Belanja Online',
                        'en' => 'Online Shopping',
                    ],
                    'body' => [
                        'id' => '<p>Portal belanja yang terintegrasi dengan antarmuka pengguna yang memudahkan konsumen mencari, memilih, dan menikmati produk serta layanan kami.</p>',
                        'en' => '<p>An integrated shopping portal designed with an intuitive interface so consumers can easily discover, choose, and enjoy our products and services.</p>',
                    ],
                    'image_light' => 'assets/images/landing-icon-market.png',
                    'extra' => ['label' => 'Fokus Usaha — Belanja Online'],
                    'sort_order' => 6,
                ],
                [
                    'section_key' => 'focus_fnb',
                    'title' => [
                        'id' => 'Layanan F&amp;B',
                        'en' => 'F&amp;B Services',
                    ],
                    'body' => [
                        'id' => '<p>Layanan F&amp;B yang kami jalankan menggunakan keahlian tim kami, berfokus pada pengalaman konsumen dalam menikmati makanan dan minuman.</p>',
                        'en' => '<p>Our F&amp;B services leverage our team’s expertise, focusing on memorable consumer experiences in enjoying food and beverages.</p>',
                    ],
                    'image_light' => 'assets/images/landing-icon-F&B.png',
                    'extra' => ['label' => 'Fokus Usaha — Layanan F&B'],
                    'sort_order' => 7,
                ],
                [
                    'section_key' => 'trust',
                    'title' => [
                        'id' => '<span class="fw-thin">lebih dari</span><br><span class="fw-medium small">1.000.000 +</span>',
                        'en' => '<span class="fw-thin">more than</span><br><span class="fw-medium small">1.000.000 +</span>',
                    ],
                    'subtitle' => [
                        'id' => 'pelanggan mempercayai kami',
                        'en' => 'customers trust us',
                    ],
                    'body' => [
                        'id' => '<p>Kami terus mengembangkan relasi bisnis dan terbuka untuk hubungan potensial yang saling menguntungkan di dalam lingkup lokal maupun internasional. Jika Anda memiliki tujuan dan misi yang sama, silakan hubungi kami. Setiap ide dan masukan dalam pengembangan bisnis akan sangat bernilai, dan kami harap dapat bekerjasama dengan Anda segera.</p>',
                        'en' => '<p>We continually grow our business relationships and welcome mutually beneficial partnerships locally and internationally. If you share our vision and mission, please get in touch. Every idea and input is valuable, and we look forward to collaborating with you soon.</p>',
                    ],
                    'extra' => ['label' => 'Kepercayaan Pelanggan'],
                    'sort_order' => 8,
                ],
                [
                    'section_key' => 'store_promo',
                    'body' => [
                        'id' => '<p>INDRACO Store memberikan layanan yang memudahkan bagi para konsumen Indraco untuk mendapatkan berbagai produk mulai dari produk kopi, cokelat, jahe dan semua yang diproduksi oleh Indraco. Semuanya bisa didapatkan hanya dengan beberapa langkah mudah dan sederhana, maka produk pesanan Anda akan kami kirimkan langsung ke rumah Anda.</p>',
                        'en' => '<p>INDRACO Store provides a convenient way for Indraco consumers to order coffee, chocolate, ginger, and all products crafted by Indraco. In just a few simple steps, your order will be delivered straight to your doorstep.</p>',
                    ],
                    'image_light' => 'assets/images/cart-indracostore.png',
                    'extra' => ['label' => 'Promo INDRACO Store'],
                    'sort_order' => 9,
                ],
                [
                    'section_key' => 'contact_header',
                    'title' => [
                        'id' => 'Hubungi Kami',
                        'en' => 'Contact Us',
                    ],
                    'extra' => ['label' => 'Judul Hubungi Kami'],
                    'sort_order' => 10,
                ],
                [
                    'section_key' => 'contact_office',
                    'title' => ['id' => 'Kantor Kami', 'en' => 'Our Office'],
                    'image_light' => 'assets/images/landing-icon-office.png',
                    'extra' => ['label' => 'Kartu Kontak — Kantor'],
                    'sort_order' => 11,
                ],
                [
                    'section_key' => 'contact_phone',
                    'title' => ['id' => 'Telepon', 'en' => 'Telephone'],
                    'image_light' => 'assets/images/landing-icon-phone.png',
                    'extra' => ['label' => 'Kartu Kontak — Telepon'],
                    'sort_order' => 12,
                ],
                [
                    'section_key' => 'contact_email',
                    'title' => ['id' => 'Surel', 'en' => 'Email'],
                    'image_light' => 'assets/images/landing-icon-email.png',
                    'extra' => ['label' => 'Kartu Kontak — Surel'],
                    'sort_order' => 13,
                ],
            ],

            'about' => [
                [
                    'section_key' => 'intro',
                    'title' => ['id' => 'Tentang Kami', 'en' => 'About Us'],
                    'body' => [
                        'id' => '<p>KAMI INDRACO - Berdiri sejak 1971, memproduksi dan mendistribusikan kopi, INDRACO terus bergerak maju dengan berekspansi ke beberapa fasilitas manufaktur yang canggih dan juga jalur-jalur distribusi di seluruh Indonesia dan Singapura.</p><p>Berpengalaman dalam dunia kopi selama lebih dari setengah abad, INDRACO bertekad menghadirkan sebuah pengalaman dan kesan yang kuat untuk setiap langkah perjalanan konsumen kami. Lewat produk, jaringan retail hingga layanan F&amp;B, kreativitas dan inovasi tetap menjadi inti perjalanan kami.</p><p>Dengan lebih dari 11 merek dan 600 SKU dalam berbagai produk kopi, jahe, dan cokelat, kami terus tumbuh, berinovasi, dan tetap pada jalur tradisi yang diajarkan oleh para pendiri kami, para pelopor industri FMCG dan F&amp;B yang kini maju.</p>',
                        'en' => '<p>WE ARE INDRACO – Founded in 1971, roasting and distributing coffee, INDRACO has continually moved forward by expanding into modern manufacturing facilities and distribution channels across Indonesia and Singapore.</p><p>With more than half a century of coffee expertise, INDRACO is committed to delivering lasting impressions at every step of our consumers’ journey. Across products, retail networks, and F&amp;B services, creativity and innovation remain at our core.</p><p>With over 11 brands and 600 SKUs spanning coffee, ginger, and chocolate, we continue to grow, innovate, and honor the heritage pioneered by our founders in the FMCG and F&amp;B industry.</p>',
                    ],
                    'image_light' => 'assets/images/about-us-sketch.png',
                    'extra' => ['label' => 'Pengantar Tentang Kami'],
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'timeline_1971',
                    'title' => ['id' => 'Didirikan', 'en' => 'Founded'],
                    'subtitle' => ['id' => 'Dari gudang kecil, mimpi besar itu dimulai.', 'en' => 'From a humble warehouse, a great dream began.'],
                    'body' => [
                        'id' => '<p>Segalanya berawal dari sebuah gudang sederhana di Riau. Di sana, UD. Intisari berdiri, didorong oleh keyakinan bahwa kerja keras, kualitas, dan ketulusan dapat membawa perubahan. Dari tempat kecil itu, sebuah mimpi besar mulai tumbuh.</p>',
                        'en' => '<p>Everything began in a modest warehouse in Riau where UD. Intisari was established—driven by the belief that hard work, quality, and sincerity create lasting change. From that small place, a big dream began to grow.</p>',
                    ],
                    'image_light' => 'assets/images/about-1971-sketch.png',
                    'extra' => ['label' => 'Linimasa 1971', 'year' => '1971'],
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'timeline_1977',
                    'title' => ['id' => 'Ekspansi ke Surabaya', 'en' => 'Expansion to Surabaya'],
                    'subtitle' => ['id' => 'Menjejakkan kaki di kota baru.', 'en' => 'Stepping into a new city.'],
                    'body' => [
                        'id' => '<p>Enam tahun kemudian, mimpi itu membawa kami ke Surabaya. Dengan membangun pabrik baru dan menyandang nama INDRACO, kami melangkah memasuki babak baru yang penuh semangat dan tantangan. Di kota inilah, identitas kami mulai terbentuk.</p>',
                        'en' => '<p>Six years later, that dream led us to Surabaya. Building a new factory under the name INDRACO, we entered a new chapter full of energy and ambition where our identity took shape.</p>',
                    ],
                    'image_light' => 'assets/images/about-1977-sketch.png',
                    'extra' => ['label' => 'Linimasa 1977', 'year' => '1977'],
                    'sort_order' => 3,
                ],
                [
                    'section_key' => 'timeline_1996',
                    'title' => ['id' => 'Pindah ke Gresik', 'en' => 'Relocation to Gresik'],
                    'subtitle' => ['id' => 'Ruang baru untuk bertumbuh.', 'en' => 'A bigger home to grow.'],
                    'body' => [
                        'id' => '<p>Seiring meningkatnya kepercayaan dan permintaan, kami membutuhkan rumah yang lebih besar. Perjalanan ini pun berlanjut ke Gresik, ke Pabrik Indraco Driyorejo—tempat di mana inovasi semakin berkembang dan produk kami naik level demi menjawab kebutuhan pasar.</p>',
                        'en' => '<p>As trust and demand expanded, we needed a larger home. Our journey continued to Gresik at the Indraco Driyorejo Factory—where innovation thrived and our products reached new heights to meet market needs.</p>',
                    ],
                    'image_light' => 'assets/images/about-1996-sketch.png',
                    'extra' => ['label' => 'Linimasa 1996', 'year' => '1996'],
                    'sort_order' => 4,
                ],
                [
                    'section_key' => 'timeline_2000',
                    'title' => ['id' => 'Integrasi', 'en' => 'Integration'],
                    'subtitle' => ['id' => 'Mendistribusikan produk ke seluruh Indonesia.', 'en' => 'Distributing products across Indonesia.'],
                    'body' => [
                        'id' => '<p>Memahami pentingnya koneksi dengan konsumen di seluruh Indonesia, kami mendirikan Asiaterra. Di sinilah perjalanan distribusi kami diperkuat, memastikan setiap produk INDRACO hadir dengan mutu terbaik di berbagai daerah.</p>',
                        'en' => '<p>Recognizing the importance of reaching consumers nationwide, we founded Asiaterra. This strengthened our distribution backbone, ensuring every INDRACO product arrives with top quality across regions.</p>',
                    ],
                    'image_light' => 'assets/images/about-2000-sketch.png',
                    'extra' => ['label' => 'Linimasa 2000', 'year' => '2000'],
                    'sort_order' => 5,
                ],
                [
                    'section_key' => 'timeline_2018',
                    'title' => ['id' => 'Ke Pasar Internasional', 'en' => 'Going International'],
                    'subtitle' => ['id' => 'Membawa Indonesia ke dunia.', 'en' => 'Bringing Indonesia to the world.'],
                    'body' => [
                        'id' => '<p>Dengan keyakinan yang sama sejak awal, kami melangkah ke kancah internasional melalui Supresso International di Singapura dan Malaysia. Bukan hanya untuk memperkenalkan produk, tetapi untuk membawa cita rasa, kualitas, dan nilai yang kami bangun selama puluhan tahun kepada dunia.</p>',
                        'en' => '<p>Guided by the same conviction from the start, we stepped onto the global stage through Supresso International in Singapore and Malaysia—sharing the flavors, quality, and values built over decades with the world.</p>',
                    ],
                    'image_light' => 'assets/images/about-2018-sketch.png',
                    'extra' => ['label' => 'Linimasa 2018', 'year' => '2018'],
                    'sort_order' => 6,
                ],
                [
                    'section_key' => 'vision',
                    'title' => ['id' => 'Visi', 'en' => 'Vision'],
                    'body' => [
                        'id' => '<p>Dengan keyakinan yang sama sejak awal, kami melangkah ke kancah internasional melalui Supresso International di Singapura dan Malaysia. Bukan hanya untuk memperkenalkan produk, tetapi untuk membawa cita rasa, kualitas, dan nilai yang kami bangun selama puluhan tahun kepada dunia.</p>',
                        'en' => '<p>Guided by the same conviction from the start, we step onto the global stage through Supresso International in Singapore and Malaysia—sharing the flavors, quality, and values built over decades with the world.</p>',
                    ],
                    'image_light' => 'assets/images/about-vision-mission-sketch.png',
                    'extra' => ['label' => 'Visi (dan Ilustrasi Visi & Misi)'],
                    'sort_order' => 7,
                ],
                [
                    'section_key' => 'mission',
                    'title' => ['id' => 'Misi', 'en' => 'Mission'],
                    'body' => [
                        'id' => '<p>Menyediakan produk-produk berkelas, berkualitas tinggi dengan harga yang kompetitif, yang sesuai bahkan melebihi apa yang dibutuhkan konsumen.</p>',
                        'en' => '<p>To provide world-class, top-quality products at competitive prices that meet and exceed consumer expectations.</p>',
                    ],
                    'extra' => ['label' => 'Misi'],
                    'sort_order' => 8,
                ],
                [
                    'section_key' => 'values_header',
                    'title' => ['id' => 'Nilai Kami', 'en' => 'Our Values'],
                    'body' => [
                        'id' => '<p>Menyediakan produk-produk berkelas, berkualitas tinggi dengan harga yang kompetitif, yang sesuai bahkan melebihi apa yang dibutuhkan konsumen.</p>',
                        'en' => '<p>To provide world-class, top-quality products at competitive prices that meet and exceed consumer expectations.</p>',
                    ],
                    'image_light' => 'assets/images/about-value-sketch.png',
                    'extra' => ['label' => 'Judul & Pengantar Nilai Kami'],
                    'sort_order' => 9,
                ],
                [
                    'section_key' => 'value_customer_focus',
                    'title' => ['id' => 'Fokus Pada Konsumen', 'en' => 'Customer Focus'],
                    'body' => [
                        'id' => '<p>Kami bekerja lebih untuk memuaskan konsumen-konsumen kami, sekaligus membangun hubungan baik dalam jangka panjang. Kami mengedepankan rasa percaya, kredibilitas dan loyalitas.</p>',
                        'en' => '<p>We go the extra mile to delight our consumers while building lasting relationships grounded in trust, credibility, and loyalty.</p>',
                    ],
                    'image_light' => 'assets/images/about-customer-focus.png',
                    'image_dark' => 'assets/images/about-customer-focus-invert.png',
                    'extra' => ['label' => 'Nilai — Fokus Pada Konsumen'],
                    'sort_order' => 10,
                ],
                [
                    'section_key' => 'value_teamwork',
                    'title' => ['id' => 'Kerja Sama', 'en' => 'Teamwork'],
                    'body' => [
                        'id' => '<p>Kami bersemangat untuk bekerja sama, menciptakan harmoni dan menyamakan visi. Kami saling mendorong potensi, menyebarkan empati dan menciptakan budaya kerja yang dicintai.</p>',
                        'en' => '<p>We collaborate enthusiastically to create harmony and shared vision, empowering one another with empathy and building a workplace people love.</p>',
                    ],
                    'image_light' => 'assets/images/about-teamwork.png',
                    'image_dark' => 'assets/images/about-teamwork-invert.png',
                    'extra' => ['label' => 'Nilai — Kerja Sama'],
                    'sort_order' => 11,
                ],
                [
                    'section_key' => 'value_innovation',
                    'title' => ['id' => 'Inovasi', 'en' => 'Innovation'],
                    'body' => [
                        'id' => '<p>Kami menanamkan pola pikir tumbuhnya ide-ide baru, bekerja sekuat tenaga dan menjadi lebih baik. Kami proaktif terhadap perubahan-perubahan dan senantiasa menanamkan semangat untuk maju.</p>',
                        'en' => '<p>We cultivate a mindset for fresh ideas, working wholeheartedly to keep improving. We embrace change proactively with a relentless drive forward.</p>',
                    ],
                    'image_light' => 'assets/images/about-innovation.png',
                    'image_dark' => 'assets/images/about-innovation-invert.png',
                    'extra' => ['label' => 'Nilai — Inovasi'],
                    'sort_order' => 12,
                ],
                [
                    'section_key' => 'value_integrity',
                    'title' => ['id' => 'Integritas', 'en' => 'Integrity'],
                    'body' => [
                        'id' => '<p>Kami menjunjung tinggi nilai-nilai moral dan etika yang berlaku. Kami menanamkan rasa saling percaya dan menghormati dengan pelanggan dan rekan kerja, bersikap transparan, jujur dan menghargai martabat sesama.</p>',
                        'en' => '<p>We uphold strong moral and ethical standards, fostering mutual trust and respect with customers and colleagues through transparency and honesty.</p>',
                    ],
                    'image_light' => 'assets/images/about-integrity.png',
                    'image_dark' => 'assets/images/about-integrity-invert.png',
                    'extra' => ['label' => 'Nilai — Integritas'],
                    'sort_order' => 13,
                ],
                [
                    'section_key' => 'value_resources',
                    'title' => ['id' => 'Sumber Daya', 'en' => 'Resources'],
                    'body' => [
                        'id' => '<p>Kami mengembangkan kapasitas sebaik mungkin dengan mengoptimalkan sumber daya yang ada, teguh karya demi pencapaian cita-cita. Kami menghadapi setiap tantangan dengan rasa saling percaya.</p>',
                        'en' => '<p>We maximize our capabilities by optimizing available resources with dedication to achieve our goals, facing every challenge with mutual trust.</p>',
                    ],
                    'image_light' => 'assets/images/about-resources.png',
                    'image_dark' => 'assets/images/about-resources-invert.png',
                    'extra' => ['label' => 'Nilai — Sumber Daya'],
                    'sort_order' => 14,
                ],
                [
                    'section_key' => 'factories_header',
                    'title' => ['id' => 'Pabrik Kami', 'en' => 'Our Factories'],
                    'body' => [
                        'id' => '<p>Menyediakan produk-produk berkelas, berkualitas tinggi dengan harga yang kompetitif, yang sesuai bahkan melebihi apa yang dibutuhkan konsumen.</p>',
                        'en' => '<p>To provide world-class, top-quality products at competitive prices that meet and exceed consumer expectations.</p>',
                    ],
                    'image_light' => 'assets/images/about-factory-sketch.png',
                    'extra' => ['label' => 'Judul & Pengantar Pabrik Kami'],
                    'sort_order' => 15,
                ],
            ],

            'products' => [
                [
                    'section_key' => 'order_cta',
                    'title' => ['id' => 'Pesan produk kami melalui', 'en' => 'Order our products through'],
                    'subtitle' => ['id' => 'Toko resmi kami', 'en' => 'Our official store'],
                    'body' => [
                        'id' => '<p>Juga tersedia di</p>',
                        'en' => '<p>Also available on</p>',
                    ],
                    'extra' => ['label' => 'Ajakan Pemesanan Produk (CTA)'],
                    'sort_order' => 1,
                ],
            ],

            'businesses' => [
                [
                    'section_key' => 'export',
                    'title' => [
                        'id' => '<span class="fw-thin">Ekspor Produk</span><br><strong>Makanan &amp; Minuman</strong>',
                        'en' => '<span class="fw-thin">Food &amp; Beverage</span><br><strong>Export</strong>',
                    ],
                    'subtitle' => [
                        'id' => 'Membawa cita rasa terbaik Indonesia ke panggung dunia. Kami aktif mengekspor berbagai produk F&amp;B berkualitas ke mancanegara, memenuhi standar internasional dan permintaan pasar global yang beragam.',
                        'en' => 'Bringing Indonesia’s finest flavors to the world stage. We actively export quality F&amp;B products overseas, meeting international standards and diverse global market demands.',
                    ],
                    'body' => [
                        'id' => '<ul><li>Formulasi Kustom &amp; Eksklusif</li><li>Ekspor ke Berbagai Benua</li><li>Logistik Ekspor Terpercaya</li></ul>',
                        'en' => '<ul><li>Custom &amp; Exclusive Formulations</li><li>Exports Across Continents</li><li>Reliable Export Logistics</li></ul>',
                    ],
                    'image_light' => 'assets/images/exim.png',
                    'image_dark' => 'assets/images/exim-invert.png',
                    'extra' => ['label' => 'Ekspor Produk F&B'],
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'oem',
                    'title' => [
                        'id' => '<span class="fw-thin">Layanan Pengemasan</span><br><strong>Label Privat</strong>',
                        'en' => '<span class="fw-thin">Private Label</span><br><strong>Packaging Services</strong>',
                    ],
                    'subtitle' => [
                        'id' => 'Kami menyediakan layanan manufaktur kontrak (OEM) yang memungkinkan mitra bisnis untuk meluncurkan merek kopi mereka sendiri dengan menggunakan fasilitas produksi modern dan kontrol kualitas tinggi dari Indraco.',
                        'en' => 'We provide contract manufacturing (OEM) services enabling business partners to launch their own coffee brands backed by Indraco’s modern production facilities and strict quality control.',
                    ],
                    'body' => [
                        'id' => '<ul><li>Formulasi Kustom &amp; Eksklusif</li><li>Desain Kemasan Profesional</li><li>Sertifikasi Lengkap (Halal, BPOM, dsb.)</li></ul>',
                        'en' => '<ul><li>Custom &amp; Exclusive Formulations</li><li>Professional Packaging Design</li><li>Complete Certifications (Halal, BPOM, etc.)</li></ul>',
                    ],
                    'image_light' => 'assets/images/layanan-pengemasan.png',
                    'image_dark' => 'assets/images/layanan-pengemasan-invert.png',
                    'extra' => ['label' => 'Layanan Pengemasan Label Privat (OEM)'],
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'distribution',
                    'title' => [
                        'id' => '<span class="fw-thin">Jalur-jalur</span><br><strong>Distribusi</strong>',
                        'en' => '<span class="fw-thin">Distribution</span><br><strong>Channels</strong>',
                    ],
                    'subtitle' => [
                        'id' => 'Kami mengandalkan sistem distribusi dengan beberapa jalur pendukung membawa misi dan layanan kami ke seluruh penjuru negeri.',
                        'en' => 'We rely on a multi-channel distribution system to deliver our mission and services across the nation.',
                    ],
                    'extra' => ['label' => 'Judul Jalur Distribusi'],
                    'sort_order' => 3,
                ],
                [
                    'section_key' => 'distribution_domestic',
                    'title' => ['id' => 'Peta Distribusi Domestik', 'en' => 'Domestic Distribution Map'],
                    'body' => [
                        'id' => '<p>Tim distributor kami bekerja sepenuh hati untuk mengantarkan pelayanan terbaik ke penjuru negeri.</p>',
                        'en' => '<p>Our distributor team works wholeheartedly to deliver the best service across the country.</p>',
                    ],
                    'image_light' => 'assets/images/businesses-domestic.png',
                    'image_dark' => 'assets/images/businesses-domestic-invert.png',
                    'extra' => ['label' => 'Distribusi Domestik'],
                    'sort_order' => 4,
                ],
                [
                    'section_key' => 'distribution_international',
                    'title' => ['id' => 'Peta Distribusi Internasional', 'en' => 'International Distribution Map'],
                    'body' => [
                        'id' => '<p>Kami sedang membangun jaringan distribusi internasional yang akan menjangkau lebih banyak negara, dimulai dari Asia.</p>',
                        'en' => '<p>We are expanding an international distribution network to reach more countries, starting across Asia.</p>',
                    ],
                    'image_light' => 'assets/images/businesses-global.png',
                    'image_dark' => 'assets/images/businesses-global-invert.png',
                    'extra' => ['label' => 'Distribusi Internasional'],
                    'sort_order' => 5,
                ],
                [
                    'section_key' => 'online',
                    'title' => [
                        'id' => '<span class="fw-thin">Belanja</span><br><strong>Online</strong>',
                        'en' => '<span class="fw-thin">Online</span><br><strong>Shopping</strong>',
                    ],
                    'subtitle' => [
                        'id' => 'Platform online canggih kami kini telah aktif dan tersedia bagi para pelanggan untuk mencari, menjelajahi, dan menikmati produk kami dengan cara yang paling mudah.',
                        'en' => 'Our modern online platforms make it effortless for customers to discover, explore, and enjoy our products anytime.',
                    ],
                    'extra' => ['label' => 'Judul Belanja Online'],
                    'sort_order' => 6,
                ],
                [
                    'section_key' => 'online_ecommerce',
                    'title' => ['id' => 'Perdagangan Elektronik', 'en' => 'E-Commerce'],
                    'body' => [
                        'id' => '<p>Katalog produk online kami hadir dengan harga terbaik, voucher, dan berbagai promo khusus untuk semua pengguna maupun komunitas pecinta kopi pada umumnya.</p>',
                        'en' => '<p>Our online catalog offers competitive prices, vouchers, and special promotions for all customers and coffee lovers alike.</p>',
                    ],
                    'image_light' => 'assets/images/businesses-ecommerce.png',
                    'image_dark' => 'assets/images/businesses-ecommerce-invert.png',
                    'extra' => ['label' => 'Perdagangan Elektronik'],
                    'sort_order' => 7,
                ],
                [
                    'section_key' => 'online_marketplace',
                    'title' => ['id' => 'Lokapasar', 'en' => 'Marketplaces'],
                    'body' => [
                        'id' => '<p>Temukan produk unggulan kami yang tersedia sekarang di pasar terkemuka di dekat Anda.</p>',
                        'en' => '<p>Find our flagship products available today on leading marketplaces near you.</p>',
                    ],
                    'image_light' => 'assets/images/businesses-marketplace.png',
                    'image_dark' => 'assets/images/businesses-marketplace-invert.png',
                    'extra' => ['label' => 'Lokapasar'],
                    'sort_order' => 8,
                ],
            ],

            'career' => [
                [
                    'section_key' => 'hero',
                    'title' => ['id' => 'Berkarir di INDRACO', 'en' => 'Careers at INDRACO'],
                    'subtitle' => [
                        'id' => 'Ketahui alur proses rekrutmen di INDRACO mulai dari mengirimkan lamaran sampai tahap penerimaan karyawan. Ayo bergabung dan jadilah bagian dari kami!',
                        'en' => 'Explore our recruitment process at INDRACO from application submission through onboarding. Join us and become part of our team!',
                    ],
                    'body' => [
                        'id' => '<p>Kami mencari talenta-talenta untuk pekerjaan yang sesuai dalam berbagai tingkatan organisasi. Proses rekrutmen dilakukan secara selektif agar mendapat calon karyawan terbaik. Berikut alur proses rekrutmen di INDRACO GLOBAL INDONESIA mulai dari mengirimkan lamaran sampai ke tahap penerimaan karyawan.</p>',
                        'en' => '<p>We seek talented individuals across all organizational levels through a selective recruitment process to bring in the best people. Here is the recruitment flow at INDRACO GLOBAL INDONESIA from submitting your application to joining our team.</p>',
                    ],
                    'image_light' => 'assets/images/banner-karir.png',
                    'extra' => ['label' => 'Hero Banner & Pengantar Karir'],
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'stage_1',
                    'title' => ['id' => 'Lamaran Diterima', 'en' => 'Application Received'],
                    'image_light' => 'assets/images/career-stage-1.png',
                    'image_dark' => 'assets/images/career-stage-1-invert.png',
                    'extra' => ['label' => 'Tahap Rekrutmen 1'],
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'stage_2',
                    'title' => ['id' => 'Tes Tulis &amp; Tes Keahlian', 'en' => 'Written &amp; Skill Test'],
                    'image_light' => 'assets/images/career-stage-2.png',
                    'image_dark' => 'assets/images/career-stage-2-invert.png',
                    'extra' => ['label' => 'Tahap Rekrutmen 2'],
                    'sort_order' => 3,
                ],
                [
                    'section_key' => 'stage_3',
                    'title' => ['id' => 'Wawancara', 'en' => 'Interview'],
                    'image_light' => 'assets/images/career-stage-3.png',
                    'image_dark' => 'assets/images/career-stage-3-invert.png',
                    'extra' => ['label' => 'Tahap Rekrutmen 3'],
                    'sort_order' => 4,
                ],
                [
                    'section_key' => 'stage_4',
                    'title' => ['id' => 'Pemeriksaan Kesehatan', 'en' => 'Medical Check-Up'],
                    'image_light' => 'assets/images/career-stage-4.png',
                    'image_dark' => 'assets/images/career-stage-4-invert.png',
                    'extra' => ['label' => 'Tahap Rekrutmen 4'],
                    'sort_order' => 5,
                ],
                [
                    'section_key' => 'stage_5',
                    'title' => ['id' => 'Selamat Bergabung', 'en' => 'Welcome Aboard'],
                    'image_light' => 'assets/images/career-stage-5.png',
                    'image_dark' => 'assets/images/career-stage-5-invert.png',
                    'extra' => ['label' => 'Tahap Rekrutmen 5'],
                    'sort_order' => 6,
                ],
                [
                    'section_key' => 'portals_header',
                    'title' => ['id' => 'Cari tahu lebih lanjut di:', 'en' => 'Find out more on:'],
                    'extra' => ['label' => 'Judul Portal Lowongan'],
                    'sort_order' => 7,
                ],
            ],

            'store' => [
                [
                    'section_key' => 'official_stores',
                    'title' => ['id' => 'Gerai Resmi', 'en' => 'Official Stores'],
                    'extra' => ['label' => 'Judul Bagian Gerai Resmi'],
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'marketplaces',
                    'title' => ['id' => 'Lokapasar', 'en' => 'Marketplaces'],
                    'extra' => ['label' => 'Judul Bagian Lokapasar'],
                    'sort_order' => 2,
                ],
            ],

            'contact' => [
                [
                    'section_key' => 'header',
                    'title' => ['id' => 'Hubungi Kami', 'en' => 'Contact Us'],
                    'subtitle' => [
                        'id' => 'Kami mudah dijangkau dan akan senang mendengar kabar atau informasi dari Anda.',
                        'en' => 'We are easy to reach and would love to hear from you.',
                    ],
                    'extra' => ['label' => 'Header Halaman Kontak'],
                    'sort_order' => 1,
                ],
                [
                    'section_key' => 'domestic_sales',
                    'title' => ['id' => 'Kontak Penjualan Domestik', 'en' => 'Domestic Sales Contacts'],
                    'extra' => ['label' => 'Judul Penjualan Domestik'],
                    'sort_order' => 2,
                ],
                [
                    'section_key' => 'international_sales',
                    'title' => ['id' => 'Kontak Penjualan Internasional', 'en' => 'International Sales Contacts'],
                    'extra' => ['label' => 'Judul Penjualan Internasional'],
                    'sort_order' => 3,
                ],
            ],
        ];

        foreach ($definitions as $slug => $sections) {
            $page = $pagesBySlug->get($slug);
            if (! $page instanceof Page) {
                continue;
            }

            foreach ($sections as $section) {
                PageSection::query()->updateOrCreate(
                    [
                        'page_id' => $page->id,
                        'section_key' => $section['section_key'],
                    ],
                    [
                        'title' => $section['title'] ?? null,
                        'subtitle' => $section['subtitle'] ?? null,
                        'body' => $section['body'] ?? null,
                        'image_light' => $section['image_light'] ?? null,
                        'image_dark' => $section['image_dark'] ?? null,
                        'extra' => $section['extra'] ?? null,
                        'sort_order' => $section['sort_order'],
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
