@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $pageMetaDescription = $page?->translated('meta_description') ?: '';
@endphp

@section('title', $page?->translated('title') ?: __('ui.nav.terms'))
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
         <h1 class="display-5 fw-bold mb-2">Syarat dan Ketentuan</h1>
         <p class="text-body-secondary mb-4">Terakhir diperbaharui: 23 Februari 2022.</p>
         <p>Mohon baca baik-baik Syarat dan Ketentuan ini sebelum menggunakan Layanan Kami.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pemahaman dan Definisi</h2>
         <h3 class="fs-5 fw-bold mt-4 mb-2">Pemahaman</h3>
         <p>Kata-kata yang huruf pertamanya kapital memiliki arti yang diatur dalam ketentuan-ketentuan berikut ini.
            Pengertian-pengertian berikut ini memiliki arti yang sama terlepas dari penulisannya dalam bentuk tunggal
            atau jamak.</p>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Definisi</h3>
         <p>Untuk keperluan Syarat dan Ketentuan ini:</p>
         <ul>
            <li>
               <p><strong>Afiliasi</strong> berarti suatu entitas yang mengendalikan, dikendalikan atau berada di
                  bawah kendali suatu pihak, di mana “mengendalikan” berarti memiliki 50% atau lebih saham dan
                  ekuitas, atau aset lainnya dan memegang hak pilih dalam rapat pemegang saham atau yang memegang
                  kuasa pengelolaan.</p>
            </li>
            <li>
               <p><strong>Negara</strong> dalam hal ini merujuk Indonesia.</p>
            </li>
            <li>
               <p><strong>Perusahaan</strong> (ditulis sebagai “Perusahaan” atau “Kami” dalam Perjanjian ini) merujuk
                  pada {{ SiteData::setting('company_name') }}, {{ SiteData::setting('address') }}.</p>
            </li>
            <li>
               <p><strong>Perangkat</strong> berarti perangkat apa saja yang dapat mengakses Layanan ini, seperti
                  komputer, telepon seluler atau tablet digital.</p>
            </li>
            <li>
               <p><strong>Layanan</strong> merujuk pada Situs Web.</p>
            </li>
            <li>
               <p><strong>Syarat dan Ketentuan</strong> (juga ditulis “Ketentuan”) berarti Syarat dan Ketentuan ini
                  yang membentuk kesepakatan antara Anda dan Perusahaan mengenai penggunaan Layanan.</p>
            </li>
            <li>
               <p><strong>Layanan Media Sosial Pihak Ketiga</strong> berarti layanan atau konten apapun (termasuk
                  data, informasi, produk dan pelayanan) yang disediakan oleh pihak ketiga dan mungkin ditayangkan,
                  termasuk disediakan oleh Layanan.</p>
            </li>
            <li>
               <p><strong>Situs Web</strong> merujuk pada INDRACO, bisa diakses lewat
                  <a class="text-break" href="{{ SiteData::setting('url') }}" rel="external nofollow noopener noreferrer"
                     target="_blank">{{ SiteData::setting('domain') }}</a>.
               </p>
            </li>
            <li>
               <p><strong>Anda</strong> berarti individu yang mengakses atau menggunakan Layanan, atau perusahaan atau
                  entitas hukum lain yang bekerja atas nama individu tertentu dan menggunakan Layanan ini.</p>
            </li>
         </ul>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pengakuan</h2>
         <p>Ini adalah Syarat dan Ketentuan pengelolaan penggunaan Layanan ini dan kesepakatan yang berlaku antara Anda
            dan Perusahaan. Syarat dan Ketentuan ini menjelaskan hak-hak dan kewajiban semua Pengguna mengenai
            penggunaan Layanan ini.</p>
         <p>Akses atau penggunaan Anda pada Layanan ini berdasarkan persetujuan dan kepatuhan Anda atas Syarat dan
            Ketentuan ini. Syarat dan Ketentuan ini berlaku untuk semua pengunjung, pengguna atau siapapun yang
            mengakses laman Layanan ini.</p>
         <p>Dengan menerima atau menggunakan Layanan ini, Anda setuju untuk mematuhi kandungan Syarat dan Ketentuan
            ini. Jika Anda tidak setuju atas sebagian atau seluruh Syarat dan Ketentuan ini, maka Anda tidak dapat
            mengakses Layanan ini.</p>
         <p>Anda mengakui bahwa Anda telah berusia di atas 18 tahun. Perusahaan tidak mengizinkan siapapun di bawah usia
            18 tahun untuk menggunakan Layanan ini.</p>
         <p>Akses dan penggunaan Anda atas Layanan ini juga menjadi subjek persetujuan dan kepatuhan Anda terhadap
            Kebijakan Privasi Perusahaan. Kebijakan Privasi Kami menjelaskan kebijakan-kebijakan dan prosedur
            pengumpulan, penggunaan dan pengungkapan Informasi Pribadi Anda saat Anda menggunakan Layanan ini melalui
            aplikasi atau situs web dan memberitahukan hak-hak Anda dan ketentuan bagaimana hukum melindungi Anda.
            Mohon baca dengan seksama <a href="{{ route('privacy') }}">Kebijakan Privasi</a> sebelum menggunakan
            Layanan Kami.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Merek Dagang, Merek Layanan, Hak Cipta dan Hak Kekayaan Intelektual</h2>
         <p>Keseluruhan konten Situs Web ini, termasuk tapi tidak terbatas pada hak cipta dan/atau hak kekayaan
            intelektual lain dalam setiap logo, foto, gambar, rancangan, ikon, teks, suara, peranti lunak, grafis, data
            atau material lain yang disediakan dalam Situs Web ini adalah milik Perusahaan dan/atau afiliasinya atau
            cabang-cabang atau kelolaannya. HAK CIPTA DILINDUNGI.</p>
         <p>Merek adalah semua merek dagang dan/atau merek layanan yang keduanya ditayangkan pada Situs Web atau tidak
            ditayangkan pada Situs Web ini telah atau sedang dalam proses terdaftar atas nama Perusahaan atau pemilik
            merek dagang lain yang diberi hak penggunaan atau secara hukum diakui oleh Perusahaan.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Tautan-tautan ke Situs Web Lain</h2>
         <p>Layanan kami dapat mengandung tautan-tautan ke situs-situs web atau layanan pihak ketiga yang tidak
            dimiliki atau dikendalikan oleh Perusahaan.</p>
         <p>Perusahaan tidak memiliki kendali, ataupun bertanggung jawab atas isi, Kebijakan Privasi atau praktik
            pengelolaan situs web atau layanan dari pihak ketiga. Selanjutnya Anda mengakui dan menyetujui bahwa
            Perusahaan tidak bertanggung jawab atau dimintai pertanggungjawaban, secara langsung atau tidak langsung,
            untuk setiap kerusakan, kehilangan atau kerugian yang disebabkan oleh konten seperti itu, barang dan
            layanan yang tersedia atau melalui situs web dan layanan tersebut.</p>
         <p>Kami menyarankan secara tegas untuk Anda membaca dan memahami syarat dan ketentuan serta kebijakan privasi
            dari pihak-pihak ketiga yang layanannya Anda kunjungi atau gunakan.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pemutusan Layanan</h2>
         <p>Kami dapat menghentikan segera atau menutup akses Anda sementara waktu, tanpa pengetahuan ataupun
            persetujuan Anda, untuk alasan apapun, termasuk tanpa batasan apakah Anda melanggar Syarat dan Ketentuan
            ini.</p>
         <p>Setelah pemutusan layanan, hak-hak Anda dalam menggunakan Layanan ini akan terhenti.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pembatasan Risiko</h2>
         <p>Perlu dicatat bahwa setiap kerusakan yang mungkin Anda alami, atau bentuk risiko-risiko lain dari
            Perusahaan dan pihak penyedianya di bawah Syarat dan Ketentuan ini, semua tanggungan eksklusif dari semua
            potensi risiko dapat dibatasi pada kadar tertentu yang harus ditanggung oleh Anda melalui Layanan ini, atau
            setara 100 dolar Amerika Serikat jika Anda belum membeli apapun dari Layanan ini.</p>
         <p>Pada batas maksimum yang diizinkan oleh hukum, dalam hal apapun Perusahaan dan pihak penyedianya tidak
            dapat dimintai pertanggungjawaban untuk setiap konsekuensi kerusakan yang disengaja, tidak disengaja,
            setiap kerusakan atau kehilangan keuntungan, kehilangan data atau informasi lain, gangguan usaha, cedera
            pribadi, kebocoran privasi yang menyangkut penggunaan atau tidak digunakannya Layanan, peranti lunak pihak
            ketiga dan/atau peranti keras pihak ketiga yang digunakan Layanan ini, atau setiap penyedia yang telah
            diinformasikan terkait kemungkinan kerusakan-kerusakan tersebut dan bahkan proses ganti rugi tidak mencapai
            tujuan utamanya.</p>
         <p>Beberapa daerah tidak membolehkan pembatasan atau pengecualian risiko dalam kasus insidental atau kerusakan
            tidak disengaja, yang artinya beberapa pembatasan di atas mungkin tidak berlaku. Pada daerah-daerah yang
            dimaksud, kerugian tiap-tiap pihak dapat dibatasi pada takaran tertentu yang diizinkan oleh hukum.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Sanggahan “Sebagaimana Adanya” dan “Sebagaimana Tersedia”</h2>
         <p>Layanan disediakan untuk Anda “Sebagaimana Adanya” dan “Sebagaimana Tersedia” dan disertai
            kekurangan-kekurangan atau cacat yang tidak dijamin ganti-ruginya dalam keadaan apapun. Pada batasan
            maksimum yang diizinkan oleh hukum, Perusahaan, atas nama sendiri atau diatas-namakan oleh pihak-pihak
            afiliasinya dan pemegang hak yang terpilih dan penyedia layanannya, dengan tegas menyanggah setiap bentuk
            ganti rugi, baik itu yang disadari penuh, diisyaratkan, diwajibkan atau tidak, dengan mengikuti Ketentuan
            Layanan, termasuk semua bentuk ganti rugi dalam hal perdagangan, kesesuaian tujuan tertentu, predikat dan
            pelanggaran, atau bentuk ganti rugi lain yang mungkin timbul dari sebuah kesepakatan, pengukuran kinerja,
            atau praktik-praktik penggunaan dan perdagangan. Tanpa batasan tertentu, Perusahaan tidak memberikan atau
            mewakilkan pemberian garansi bahwa Layanan ini memenuhi ketentuan atau keinginan pribadi Anda, mencapai
            hasil tertentu sebagaimana Anda inginkan, atau sesuai dengan cara kerja peranti lunak, aplikasi, sistem
            atau layanan, dan yang bekerja tanpa interupsi, dapat memenuhi kinerja atau standar keandalan yang Anda
            terapkan atau setiap cacat atau keganjilan yang terjadi dapat diperbaiki.</p>
         <p>Tidak terbatas pada masa setelah perjanjian ini, Perusahaan atau penyedia Layanan Perusahaan ini tidak
            membuat garansi, yang dijelaskan atau diisyaratkan: (i) berkaitan dengan operasi atau ketersediaan Layanan,
            atau informasi, konten dan material produk yang termasuk di sini; (ii) bahwa Layanan tidak akan terhenti
            sementara atau terganggu; (iii) berkaitan dengan akurasi, kebenaran informasi, atau pertukaran informasi
            atau konten yang disediakan melalui Layanan ini; atau (iv) bahwa layanan, server-servernya, konten dan
            surel yang dikirim dari atau atas nama Perusahaan bebas dari virus, data jahat, <span lang="en">trojan
               horses</span>, <span lang="en">worm</span>, <span lang="en">malware</span>, <span
               lang="en">timebomb</span> atau komponen perusak data digital lainnya.</p>
         <p>Beberapa daerah hukum tidak membolehkan pengecualian jenis garansi atau pembatasan garansi sebagaimana
            dituliskan di atas, atau dipakai dalam hak-hak dasar seorang konsumen, jadi sebagian atau semua
            pengecualian dan pembatasan di atas bisa saja tidak berlaku untuk Anda. Tapi dalam hal terjadi pengecualian
            dan pembatasan yang tersebut dalam bagian ini, dapat tidak berlaku sejauh masih berada dalam ketentuan
            hukum yang ada.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Hukum Pemerintah</h2>
         <p>Hukum-hukum Negara, terkecuali pertentangan hukum atau Undang-undangnya, secara sah menaungi dan mengatur
            Syarat dan Ketentuan dari Layanan ini. Penggunaan Anda atas Layanan ini, sebagian atau seluruhnya,
            mengikuti aturan daerah atau pemerintah nasional, atau hukum-hukum internasional yang berlaku dan diakui
            secara hukum.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Penyelesaian Sengketa</h2>
         <p>Jika Anda memiliki kekhawatiran atau fakta berbeda mengenai Layanan ini, Anda utamanya mencoba menyelesaikan
            setiap sengketa secara kekeluargaan dengan menghubungi Perusahaan.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Untuk Pengguna di Negara-negara Uni Eropa</h2>
         <p>Jika Anda pengguna yang berada di negara-negara Uni Eropa, Anda mendapatkan keuntungan hukum tambahan yang
            diberlakukan oleh negara di mana Anda tinggal.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Kepatuhan Hukum di Amerika Serikat</h2>
         <p>Anda menyetujui dan menjamin bahwa (i) Anda tidak berada atau bertempat tinggal di negara yang berada dalam
            lingkup embargo Amerika Serikat, atau telah ditentukan oleh Amerika Serikat sebagai negara “pendukung
            teroris”, dan (ii) Anda tidak terdaftar dalam daftar pihak-pihak yang dibatasi atau dicekal oleh pemerintah
            Amerika Serikat.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Tingkat Keparahan dan Pemakluman</h2>
         <h3 class="fs-5 fw-bold mt-4 mb-2">Tingkat Keparahan</h3>
         <p>Jika terdapat kesalahan dalam Syarat dan Ketentuan ini, maka hal-hal tersebut dapat diganti atau dianggap
            akan diperbaiki dengan cara sebaik mungkin mengikuti ketentuan Undang-undang dan semua bentuk kesalahan dan
            kekurangan lainnya akan diupayakan dengan maksimum.</p>

         <h3 class="fs-5 fw-bold mt-4 mb-2">Pemakluman</h3>
         <p>Kecuali disebutkan dalam Ketentuan ini, tidak dilakukannya pemenuhan hak-hak atau kewajiban dalam Ketentuan
            ini tidak dapat memengaruhi kepemilikan suatu pihak atas hak-hak tersebut atau memerlukan pembetulan dalam
            waktu kapanpun setelahnya, tidak pula pemakluman dibolehkan untuk pelanggaran konstitusional atau
            pelanggaran yang dilakukan berulang-ulang.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Pemahaman Terjemahan</h2>
         <p>Syarat dan Ketentuan ini dapat diterjemahkan hanya jika Kami telah menyediakan terjemahannya untuk Anda
            pada Layanan ini. Anda setuju bahwa teks asli berbahasa Inggris diutamakan dalam penyelesaian sebuah
            sengketa.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Perubahan-perubahan pada Syarat dan Ketentuan</h2>
         <p>Kami mempunyai hak, pada ketentuan dan kerahasiaan yang kami tentukan, untuk mengubah dan mengganti
            Ketentuan ini kapanpun. Jika sebuah material revisi telah tersedia, maka Kami akan segera mengupayakan
            ketersediaannya untuk Anda dalam kurun waktu setidaknya 30 hari sebelum pemberlakuannya. Hal-hal apa saja
            yang akan diubah menjadi bagian dari statuta kerahasiaan Kami.</p>
         <p>Dengan melanjutkan penggunaan Layanan Kami setelah revisi berlaku efektif, Anda setuju untuk mengikuti dan
            terikat oleh Ketentuan baru yang berlaku. Jika Anda memilih untuk tidak setuju atas Ketentuan baru
            tersebut, sebagian atau seluruhnya, maka Anda dapat berhenti menggunakan Situs Web dan Layanan ini.</p>

         <h2 class="fs-3 fw-bold mt-5 mb-3">Hubungi Kami</h2>
         <p>Jika Anda punya pertanyaan terkait Syarat dan Ketentuan ini, maka Anda dapat menghubungi kami:</p>
         <ul>
            <li>Dengan surel:
               <a href="mailto:{{ SiteData::setting('email') }}">{{ SiteData::setting('email') }}</a>
            </li>
         </ul>
         @endif
      </div>
   </section>
@endsection
