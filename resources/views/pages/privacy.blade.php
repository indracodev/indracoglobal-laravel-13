@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $pageMetaDescription = $page?->translated('meta_description') ?: '';
@endphp

@section('title', $page?->translated('title') ?: __('ui.nav.privacy'))
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@section('content')
   @php
      $customContent = $page?->translated('content') ?? '';
   @endphp
   <section class="py-5 mb-5">
      <div class="container">
         @if ($customContent !== '')
            <h1 class="display-5 fw-bold mb-4">{{ $page->translated('title') }}</h1>
            <div style="white-space: pre-line;">{{ $customContent }}</div>
         @else
         <h1 class="display-5 fw-bold mb-2">Kebijakan Privasi</h1>
         <p class="text-body-secondary mb-4">Terakhir diperbaharui: 23 Februari 2022.</p>
         <p>Kebijakan Privasi ini menjelaskan kebijakan dan prosedur Kami dalam mengumpulkan, menggunakan, dan
            mengungkapkan informasi tentang Anda saat Anda menggunakan layanan kami, juga menjelaskan hak-hak
            privasi Anda dan bagaimana hukum melindungi Anda.</p>
         <p>Kami menggunakan data pribadi Anda untuk menyediakan dan meningkatkan Layanan kami. Dengan menggunakan
            Layanan kami, Anda setuju pada ketentuan pengumpulan dan penggunaan informasi tersebut sesuai dengan
            Kebijakan Privasi ini. Kebijakan Privasi ini dibuat dengan bantuan format Kebijakan Privasi.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pemahaman dan Definisi</h2>
         <h3 class="fs-5 fw-bold mt-4 mb-2">Pemahaman</h3>
         <p>Kata-kata yang huruf pertamanya menggunakan huruf kapital mempunyai arti khusus yang ditentukan dengan
            ketentuan-ketentuan berikut. Definisi-definisi berikut seharusnya memiliki pengertian yang sama,
            terlepas dari penulisannya yang tunggal atau ganda.</p>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Definisi</h3>
         <p>Untuk tujuan Kebijakan Privasi ini:</p>
         <ul>
            <li>
               <p><strong>Akun</strong> berarti sebuah akun unik yang dibuat untuk Anda guna mengakses Layanan kami
                  atau bagian dari Layanan kami.</p>
            </li>
            <li>
               <p><strong>Perusahaan</strong> (ditulis sebagai “Perusahaan” atau “Kami” dalam Perjanjian ini)
                  merujuk pada {{ SiteData::setting('company_name') }}, {{ SiteData::setting('address') }}.</p>
            </li>
            <li>
               <p><strong lang="en">Cookies</strong> adalah sekumpulan berkas kecil yang tersimpan ke dalam komputer,
                  perangkat seluler atau perangkat apa saja oleh situs web, mengandung rincian riwayat
                  penelusuran Anda pada situs web ini oleh banyak penggunanya.</p>
            </li>
            <li>
               <p><strong>Negara</strong> merujuk pada: Indonesia.</p>
            </li>
            <li>
               <p><strong>Perangkat</strong> berarti setiap perangkat yang dapat mengakses Layanan ini, seperti
                  komputer, telepon seluler atau tablet digital.</p>
            </li>
            <li>
               <p><strong>Data Pribadi</strong> adalah setiap informasi yang berkaitan dengan seorang individu yang
                  dapat diidentifikasi.</p>
            </li>
            <li>
               <p><strong>Layanan</strong> merujuk pada Situs Web.</p>
            </li>
            <li>
               <p><strong>Penyedia Layanan</strong> berarti setiap orang yang secara alamiah ataupun berkekuatan
                  hukum yang memproses data atas nama Perusahaan. Ini merujuk pada perusahaan-perusahaan pihak
                  ketiga atau individu-individu yang dipekerjakan oleh Perusahaan guna memfasilitasi Layanan,
                  menyediakan Layanan atas nama Perusahaan, melaksanakan kegiatan-kegiatan yang ada berkaitan
                  dengan Layanan, atau membantu Perusahaan menganalisis bagaimana Layanan digunakan.</p>
            </li>
            <li>
               <p><strong>Data Penggunaan</strong> merujuk pada data yang dikumpulkan secara otomatis, baik itu
                  dipicu dari penggunaan Layanan atau dari infrastruktur Layanan itu sendiri (sebagai contoh,
                  durasi kunjungan pada suatu laman).</p>
            </li>
            <li>
               <p><strong>Situs Web</strong> merujuk pada INDRACO, bisa diakses dari
                  <a class="text-break" href="{{ SiteData::setting('url') }}" rel="external nofollow noopener noreferrer"
                     target="_blank">{{ SiteData::setting('domain') }}</a>.
               </p>
            </li>
            <li>
               <p><strong>Anda</strong> berarti individu yang mengakses atau menggunakan Layanan, atau perusahaan,
                  atau bentuk entitas legal lainnya atas nama seseorang yang dimaksud sedang mengakses atau
                  menggunakan Layanan, sebagaimana tersedia.</p>
            </li>
         </ul>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pengumpulan dan Penggunaan Data Pribadi</h2>
         <h3 class="fs-5 fw-bold mt-4 mb-2">Jenis-jenis Data yang Dikumpulkan</h3>

         <h4 class="h6 fw-bold mt-3 mb-2">Data Pribadi</h4>
         <p>Selama menggunakan Layanan Kami, Kami bisa saja meminta Anda menyediakan informasi pribadi yang dapat
            digunakan untuk menghubungi atau mengidentifikasi Anda. Informasi pribadi yang dapat diidentifikasi
            dapat mencakup, tapi tidak terbatas pada:</p>
         <ul>
            <li>
               <p>Alamat surel</p>
            </li>
            <li>
               <p>Data Penggunaan</p>
            </li>
         </ul>

         <h4 class="h6 fw-bold mt-3 mb-2">Data Penggunaan</h4>
         <p>Data Penggunaan dikumpulkan secara otomatis saat menggunakan Layanan.</p>
         <p>Data Penggunaan dapat meliputi informasi seperti alamat Protokol Internet Perangkat Anda, jenis peramban,
            versi peramban, halaman-halaman dari Layanan kami yang Anda kunjungi, waktu dan tanggal kunjungan Anda,
            durasi waktu yang dihabiskan pada halaman-halaman tersebut, penanda unik Perangkat dan data diagnostik
            lainnya.</p>
         <p>Ketika Anda mengakses Layanan dengan atau melalui Perangkat seluler, Kami dapat mengumpulkan informasi
            tertentu secara otomatis, termasuk tapi tidak terbatas pada: jenis Perangkat seluler yang Anda gunakan,
            identitas unik Perangkat Anda, alamat Protokol Internet dari Perangkat Anda, sistem operasi Perangkat
            seluler Anda, jenis peramban yang Anda gunakan, identitas unik perangkat dan data diagnostik lainnya.</p>
         <p>Kami juga dapat mengumpulkan informasi yang peramban Anda kirimkan setiap kali Anda menggunakan Layanan
            Kami atau ketika Anda mengakses Layanan dengan atau melalui perangkat seluler.</p>

         <h4 class="h6 fw-bold mt-3 mb-2">Teknologi Pelacakan dan <span lang="en">Cookies</span></h4>
         <p>Kami menggunakan <span lang="en">Cookies</span> dan teknologi pelacakan sejenis untuk melacak aktivitas
            pada Layanan kami dan menyimpan informasi tertentu. Teknologi-teknologi pelacakan yang digunakan adalah
            penanda-penanda, tag, dan skrip untuk mengumpulkan dan melacak informasi serta untuk meningkatkan dan
            menganalisis Layanan Kami. Teknologi-teknologi yang Kami gunakan dapat mencakup:</p>
         <ul>
            <li><strong><span lang="en">Cookies</span> atau <span lang="en">Cookies</span> Peramban.</strong>
               <span lang="en">Cookies</span> adalah sebuah arsip kecil yang diletakkan ke dalam Perangkat Anda. Anda
               dapat memerintahkan peramban Anda untuk menolak semua <span lang="en">Cookies</span> atau menentukan
               kapan sebuah <span lang="en">Cookies</span> dikirim. Hanya saja, jika Anda tidak menerima
               <span lang="en">Cookies</span>, Anda mungkin tidak dapat mendapatkan sebagian dari Layanan Kami.
               Kecuali Anda telah menyesuaikan pengaturan peramban Anda untuk menolak <span lang="en">Cookies</span>,
               Layanan Kami dapat menggunakan <span lang="en">Cookies</span>.
            </li>
            <li><strong><span lang="en">Cookies</span> Kilat.</strong> Fitur-fitur tertentu dari Layanan Kami dapat
               menggunakan objek-objek yang disimpan secara lokal (<span lang="en">Cookies</span> Kilat) untuk
               mengumpulkan dan menyimpan informasi tentang pilihan pengaturan Anda atau tentang aktivitas Anda pada
               Layanan kami. <span lang="en">Cookies</span> Kilat tidak diatur oleh pengaturan peramban yang sama
               seperti <span lang="en">Cookies</span> peramban. Untuk informasi lebih lanjut mengenai cara Anda
               menghapus <span lang="en">Cookies</span> Kilat, mohon baca “Di mana saya dapat mengganti pengaturan
               untuk menghilangkan, atau menghapus objek-objek yang disimpan secara lokal.”</li>
            <li><strong>Penanda Web.</strong> Bagian-bagian tertentu dari Layanan kami dan Surel kami mungkin
               mengandung arsip-arsip elektronik kecil yang dikenal sebagai penanda web (atau gif bersih, tag
               piksel, dan gif piksel-tunggal) yang mengizinkan Perusahaan, misalnya, untuk menghitung jumlah
               pengunjung pada setiap halaman atau membuka surel dan untuk kebutuhan statistik laman web lainnya
               (misalnya, merekam popularitas dari bagian tertentu dan memverifikasi integritas sistem dan
               server).</li>
         </ul>
         <p><span lang="en">Cookies</span> dapat berupa <span lang="en">Cookies</span> yang “Bertahan” atau
            <span lang="en">Cookies</span> “Sesi”. <span lang="en">Cookies</span> Bertahan tetap berada pada
            komputer
            pribadi atau perangkat seluler Anda ketika Anda menonaktifkannya, sementara <span lang="en">Cookies</span>
            Sesi akan dihapus begitu Anda menutup peramban web Anda.
         </p>
         <p>Kami menggunakan kedua <span lang="en">Cookies</span> “Bertahan” dan “Sesi” untuk keperluan-keperluan
            berikut:</p>
         <ul>
            <li>
               <p><strong><span lang="en">Cookies</span> Wajib/Esensial</strong></p>
               <p>Jenis: <span lang="en">Cookies</span> Sesi</p>
               <p>Diatur oleh: Kami</p>
               <p>Tujuan: <span lang="en">Cookies</span> esensial ini memberikan Anda Layanan yang tersedia pada
                  Laman Web dan untuk memungkinkan Anda menggunakan beberapa fiturnya. Fungsi ini juga membantu
                  mengenali keaslian jati diri pengguna dan mencegah penggunaan palsu pada Akun pengguna. Tanpa
                  <span lang="en">Cookies</span> ini, Layanan yang Anda minta tidak dapat tersedia, dan Kami hanya
                  menggunakan <span lang="en">Cookies</span> ini untuk menyediakan layanan-layanan tersebut untuk
                  Anda.
               </p>
            </li>
            <li>
               <p><strong><span lang="en">Cookies</span> Kebijakan/Pemberitahuan Persetujuan</strong></p>
               <p>Jenis: <span lang="en">Cookies</span> Bertahan</p>
               <p>Diatur oleh: Kami</p>
               <p>Tujuan: <span lang="en">Cookies</span> ini mengidentifikasi apakah Pengguna telah menyetujui
                  penggunaan <span lang="en">cookies</span> pada Laman Web.</p>
            </li>
            <li>
               <p><strong><span lang="en">Cookies</span> Fungsionalitas</strong></p>
               <p>Jenis: <span lang="en">Cookies</span> Bertahan</p>
               <p>Diatur oleh: Kami</p>
               <p>Tujuan: <span lang="en">Cookies</span> ini memungkinkan Kami mengingat pilihan-pilihan yang Anda
                  masukkan ke dalam Laman Web, seperti mengingat rincian pendaftaran dan gabung Anda atau pilihan
                  bahasa. Tujuan dari <span lang="en">Cookies</span> ini adalah menyediakan pengalaman yang lebih
                  personal bagi Anda dan untuk menghindari kejadian Anda harus memasukkan pilihan secara berulang
                  setiap kali mengakses Laman Web.</p>
            </li>
         </ul>
         <p>Untuk informasi lebih lanjut mengenai <span lang="en">Cookies</span> yang Kami gunakan dan pilihan-pilihan
            penggunaan <span lang="en">Cookies</span>, silakan kunjungi Kebijakan <span lang="en">Cookies</span>
            Kami
            atau bagian <span lang="en">Cookies</span> dari Kebijakan Privasi Kami.</p>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Penggunaan Data Pribadi</h3>
         <p>Perusahaan dapat menggunakan Data Pribadi untuk tujuan-tujuan berikut:</p>
         <ul>
            <li>
               <p><strong>Menyediakan dan memelihara Layanan Kami</strong>, termasuk memonitor penggunaan dari
                  Layanan Kami.</p>
            </li>
            <li>
               <p><strong>Mengatur Akun Anda:</strong> mengatur pendaftaran Anda sebagai pengguna Layanan. Data
                  Pribadi yang Anda berikan dapat menyediakan akses kepada Anda pada fungsi-fungsi yang berbeda
                  dari Layanan yang tersedia bagi Anda sebagai Pengguna terdaftar.</p>
            </li>
            <li>
               <p><strong>Untuk performa sebuah kontrak:</strong> pengembangan, kepatuhan dan pemrosesan sebuah
                  kontrak pembayaran atas produk-produk, barang-barang atau layanan-layanan yang Anda beli atau
                  atas kontrak-kontrak lain bersama Kami melalui Layanan Kami.</p>
            </li>
            <li>
               <p><strong>Untuk menghubungi Anda:</strong> Untuk menghubungi Anda melalui surel, panggilan telepon,
                  SMS, atau bentuk kontak komunikasi elektronik lainnya, seperti pemberitahuan aplikasi perangkat
                  seluler yang mengandung pembaruan-pembaruan atau komunike informasi yang berkaitan dengan
                  fungsionalitas, produk-produk atau layanan-layanan yang termasuk kontrak, termasuk
                  pembaruan-pembaruan keamanan, ketika diperlukan atau layak untuk diterapkan.</p>
            </li>
            <li>
               <p><strong>Untuk menyediakan kepada Anda:</strong> informasi berupa berita, penawaran-penawaran
                  khusus dan informasi umum terkait barang, Layanan, dan acara-acara yang kami tawarkan yang mirip
                  dengan yang telah Anda beli atau telusuri, terkecuali Anda memilih untuk tidak mendapatkan
                  informasi semacam itu.</p>
            </li>
            <li>
               <p><strong>Untuk mengelola permintaan Anda:</strong> Untuk merespons dan mengelola permintaan Anda
                  pada Kami.</p>
            </li>
            <li>
               <p><strong>Untuk pengalihan usaha:</strong> Kami dapat menggunakan Informasi Anda untuk mengevaluasi
                  atau melakukan merger, diversifikasi usaha, restrukturisasi, re-organisasi, pembubaran, atau
                  tujuan perdagangan dan pemindahan hak dagang lain dari sebagian atau seluruh aset Kami, baik
                  dalam hal penyelesaian masalah atau bagian dari pengajuan pailit, likuidasi, atau proses serupa,
                  yang di mana Data Pribadi yang kami simpan dalam Layanan mungkin saja termasuk sebagai aset yang
                  dialihkan.</p>
            </li>
            <li>
               <p><strong>Untuk tujuan lain-lain:</strong> Kami dapat menggunakan informasi Anda untuk tujuan
                  lain-lain, seperti analisis data, mengidentifikasi tren penggunaan, menentukan efektivitas
                  kampanye promosi Kami dan mengevaluasi serta meningkatkan Layanan, produk, pelayanan, pemasaran
                  dan pengalaman Anda.</p>
            </li>
         </ul>
         <p>Kami dapat membagikan Data Pribadi Anda dalam situasi-situasi berikut:</p>
         <ul>
            <li><strong>Dengan Penyedia Layanan:</strong> Kami dapat memberikan informasi pribadi Anda kepada pihak
               Penyedia Layanan untuk memonitor dan menganalisis penggunaan Layanan Kami, termasuk untuk
               menghubungi Anda.</li>
            <li><strong>Untuk pengalihan usaha:</strong> Kami dapat membagikan atau memindahkan informasi pribadi
               Anda dalam hubungannya dengan, atau selama proses negosiasi, merger, penjualan aset-aset Perusahaan,
               pendanaan, atau akuisisi seluruh atau sebagian dari usaha Kami oleh atau kepada Perusahaan lain.</li>
            <li><strong>Dengan rekanan terafiliasi:</strong> Kami dapat membagikan informasi Anda kepada rekanan
               terafiliasi kami, dalam hal ini mewajibkan mereka mematuhi Kebijakan Privasi ini. Rekanan terafiliasi
               termasuk Perusahaan induk kami dan semua cabang usaha lain, rekanan kerja sama atau
               Perusahaan-perusahaan lain yang Kami kelola atau di bawah kelolaan bersama Kami.</li>
            <li><strong>Dengan rekanan usaha:</strong> Kami dapat membagikan informasi Anda kepada rekanan usaha
               Kami guna menawarkan kepada Anda produk-produk, layanan atau promosi-promosi tertentu.</li>
            <li><strong>Dengan pengguna lain:</strong> saat Anda memberikan informasi pribadi atau berinteraksi di
               ruang publik dengan Pengguna-pengguna lain, informasi tersebut dapat dilihat oleh semua Pengguna dan
               mungkin dapat disebarkan ke tempat lain.</li>
            <li><strong>Atas persetujuan Anda:</strong> Kami dapat mengungkapkan informasi pribadi Anda untuk
               tujuan-tujuan lain, dengan persetujuan Anda.</li>
         </ul>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Penahanan Data Pribadi Anda</h3>
         <p>Perusahaan akan menahan Data Pribadi Anda hanya selama diperlukan untuk tujuan yang ditetapkan dalam
            Kebijakan Privasi ini. Kami akan menahan dan menggunakan Data Pribadi Anda untuk keperluan lanjutan guna
            mematuhi ketentuan hukum Kami (sebagai contoh, jika Kami diharuskan menahan Data Anda untuk keperluan
            penegakan hukum), menyelesaikan sengketa, dan menaati ketentuan-ketentuan serta kebijakan-kebijakan
            hukum lainnya.</p>
         <p>Perusahaan juga akan menahan Data Pribadi untuk keperluan analisis internal. Data Penggunaan pada umumnya
            ditahan untuk periode waktu singkat, kecuali jika digunakan untuk memperkuat keamanan atau meningkatkan
            fungsionalitas Layanan Kami, atau Kami diwajibkan secara hukum untuk menahan Data tersebut untuk periode
            waktu yang lebih lama.</p>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Pengalihan Data Pribadi Anda</h3>
         <p>Informasi Anda, termasuk Data Pribadi, diproses di kantor-kantor operasional Perusahaan dan tempat-tempat
            lain yang dikelola oleh pihak-pihak terkait yang terlibat dalam pemrosesan. Ini berarti informasi Anda
            dapat dialihkan &ndash;dan disimpan pada&ndash; komputer-komputer yang terletak di luar kabupaten, provinsi
            atau negara tempat Anda tinggal atau di luar wilayah pemerintahan yang hukum perlindungan datanya bisa
            saja berbeda dengan tempat tinggal Anda.</p>
         <p>Persetujuan Anda atas Kebijakan Privasi ini dilengkapi dengan penyerahan Data yang mewakili persetujuan
            pengalihan Data tersebut.</p>
         <p>Perusahaan akan mengambil semua langkah yang dianggap perlu untuk memastikan Data Pribadi Anda
            diperlakukan dengan aman sesuai dengan ketentuan Kebijakan Privasi ini dan tidak ada pengalihan Data
            Pribadi yang akan terjadi kepada organisasi atau negara tertentu kecuali terdapat
            pengendalian-pengendalian yang cukup, termasuk dalam hal keamanan Data Pribadi dan informasi pribadi
            Anda lainnya.</p>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Pengungkapan Data Pribadi Anda</h3>
         <h4 class="h6 fw-bold mt-3 mb-2">Transaksi-transaksi Usaha</h4>
         <p>Jika perusahaan terlibat dalam merger, akuisisi atau penjualan aset, Data Pribadi Anda mungkin saja akan
            ikut pindah. Kami akan mengirimkan pemberitahuan sebelum Data Pribadi Anda dialihkan dan menjadi subjek
            dari Kebijakan Privasi lain.</p>

         <h4 class="h6 fw-bold mt-3 mb-2">Penegakan Hukum</h4>
         <p>Dalam situasi-situasi tertentu, Perusahaan mungkin diharuskan mengungkapkan Data Pribadi Anda jika
            diminta oleh hukum atau untuk merespons permintaan resmi dari otoritas publik (misalnya pengadilan atau
            instansi pemerintah).</p>

         <h4 class="h6 fw-bold mt-3 mb-2">Ketentuan-ketentuan Hukum Lain</h4>
         <p>Perusahaan dapat mengungkapkan Data Pribadi Anda dengan itikad baik untuk tujuan dalam hal:</p>
         <ul>
            <li>Mematuhi kewajiban hukum</li>
            <li>Melindungi dan membela hak-hak cipta atau aset Perusahaan</li>
            <li>Mencegah atau menyelidiki kemungkinan penyalahgunaan Layanan</li>
            <li>Melindungi keamanan Penggunaan Layanan atau publik secara keseluruhan</li>
            <li>Melindungi dari kesalahan-kesalahan penerapan hukum</li>
         </ul>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Keamanan Data Pribadi Anda</h3>
         <p>Keamanan Data Pribadi Anda sangat penting bagi Kami, tetapi perlu diingat bahwa tidak ada metode
            transaksi internet, atau metode penyimpanan elektronik yang 100% aman. Bahkan saat Kami terus
            mengupayakan semua hal secara komersial untuk melindungi Data Pribadi Anda, kami tidak dapat menjamin
            keamanannya secara mutlak.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Privasi Anak-anak</h2>
         <p>Layanan kami tidak ditujukan untuk siapapun yang berusia di bawah 13 tahun. Kami tidak akan secara sadar
            mengumpulkan Data Pribadi dari seseorang yang berusia di bawah 13 tahun. Jika Anda adalah orang tua atau
            wali dan merasa Anak Anda telah mengirimkan Data Pribadinya, silakan hubungi Kami. Jika Kami menyadari
            telah mengumpulkan Data dari siapapun yang berusia di bawah 13 tahun tanpa pengetahuan dan izin orang
            tua, Kami mengambil langkah-langkah yang perlu untuk menghapus Data tersebut dari server Kami.</p>
         <p>Jika Kami memerlukan persetujuan sebagai dasar hukum dalam pemrosesan informasi Anda dan negara Anda
            mengharuskan izin orang tua untuk kegiatan internet anak-anak, maka Kami akan meminta persetujuan orang
            tua Anda sebelum Kami mengoleksi dan menggunakan informasi dari Anda.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Tautan-tautan ke Situs Web Lain</h2>
         <p>Layanan Kami dapat mengandung tautan-tautan ke situs-situs web lain yang bukan bagian dari usaha Kami.
            Jika Anda mengakses tautan dari pihak ketiga, Anda akan diarahkan ke situs web pihak ketiga tersebut.
            Kami sangat menyarankan Anda berhati-hati dan mempelajari Kebijakan Privasi milik situs web yang Anda
            kunjungi.</p>
         <p>Kami tidak punya kendali dan tidak bertanggung jawab atas kandungan, kebijakan privasi atau kegiatan
            pengelolaan situs web yang di luar Layanan atau unit usaha kami.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Perubahan-perubahan dalam Kebijakan Privasi Ini</h2>
         <p>Kami bisa saja melakukan perubahan-perubahan pada Kebijakan Privasi ini dari waktu ke waktu. Kami akan
            memberitahukan Anda terkait perubahan-perubahan dengan menayangkan Kebijakan Privasi yang baru pada
            laman ini.</p>
         <p>Kami akan memberitahu Anda melalui surel dan/atau kanal-kanal pemberitahuan lainnya dari Layanan kami,
            sebelum melakukan perubahan atau sebelum perubahan tersebut berlaku efektif, serta sebelum bagian
            “Terakhir diperbaharui:” pada bagian awal laman ini diperbaharui.</p>
         <p>Anda disarankan mempelajari Kebijakan Privasi ini secara berkala untuk memahami setiap perubahannya.
            Perubahan-perubahan pada Kebijakan Privasi ini berlaku efektif saat ditayangkan pada laman ini.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Hubungi Kami</h2>
         <p>Jika Anda punya pertanyaan apapun terkait Kebijakan Privasi ini, Anda dapat menghubungi kami:</p>
         <ul>
            <li>Melalui surel:
               <a href="mailto:{{ SiteData::setting('email') }}">{{ SiteData::setting('email') }}</a>
            </li>
         </ul>
         @endif
      </div>
   </section>
@endsection
