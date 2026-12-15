@extends('layouts.app')

@use('App\Support\RichText')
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
            <div class="rich-content">{!! RichText::document($customContent) !!}</div>
         @elseif (app()->getLocale() === 'en')
            <h1 class="display-5 fw-bold mb-2">Terms and Conditions</h1>
            <p class="text-body-secondary mb-4">Last updated: February 23, 2022.</p>
            <p>Please read these Terms and Conditions carefully before using Our Service.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Interpretation and Definitions</h2>
            <h3 class="fs-5 fw-bold mt-4 mb-2">Interpretation</h3>
            <p>The words of which the initial letter is capitalized have meanings defined under the following
               conditions. The following definitions shall have the same meaning regardless of whether they appear in
               singular or in plural.</p>

            <h3 class="fs-5 fw-bold mt-4 mb-2">Definitions</h3>
            <p>For the purposes of these Terms and Conditions:</p>
            <ul>
               <li>
                  <p><strong>Affiliate</strong> means an entity that controls, is controlled by, or is under common
                     control with a party, where “control” means ownership of 50% or more of the shares, equity
                     interest, or other securities entitled to vote for election of directors or other managing
                     authority.</p>
               </li>
               <li>
                  <p><strong>Country</strong> refers to: Indonesia.</p>
               </li>
               <li>
                  <p><strong>Company</strong> (referred to as either “the Company”, “We”, “Us” or “Our” in this
                     Agreement) refers to {{ SiteData::setting('company_name') }}, {{ SiteData::setting('address') }}.
                  </p>
               </li>
               <li>
                  <p><strong>Device</strong> means any device that can access the Service, such as a computer, a
                     cellphone, or a digital tablet.</p>
               </li>
               <li>
                  <p><strong>Service</strong> refers to the Website.</p>
               </li>
               <li>
                  <p><strong>Terms and Conditions</strong> (also referred as “Terms”) mean these Terms and Conditions
                     that form the entire agreement between You and the Company regarding the use of the Service.</p>
               </li>
               <li>
                  <p><strong>Third-party Social Media Service</strong> means any services or content (including data,
                     information, products, or services) provided by a third party that may be displayed, included, or
                     made available by the Service.</p>
               </li>
               <li>
                  <p><strong>Website</strong> refers to INDRACO, accessible from
                     <a class="text-break" href="{{ SiteData::setting('url') }}" rel="external nofollow noopener noreferrer"
                        target="_blank">{{ SiteData::setting('domain') }}</a>.
                  </p>
               </li>
               <li>
                  <p><strong>You</strong> means the individual accessing or using the Service, or the company, or other
                     legal entity on behalf of which such individual is accessing or using the Service, as applicable.
                  </p>
               </li>
            </ul>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Acknowledgment</h2>
            <p>These are the Terms and Conditions governing the use of this Service and the agreement that operates
               between You and the Company. These Terms and Conditions set out the rights and obligations of all users
               regarding the use of the Service.</p>
            <p>Your access to and use of the Service is conditioned on Your acceptance of and compliance with these
               Terms and Conditions. These Terms and Conditions apply to all visitors, users, and others who access or
               use the Service.</p>
            <p>By accessing or using the Service You agree to be bound by these Terms and Conditions. If You disagree
               with any part of these Terms and Conditions then You may not access the Service.</p>
            <p>You represent that you are over the age of 18. The Company does not permit those under 18 to use the
               Service.</p>
            <p>Your access to and use of the Service is also conditioned on Your acceptance of and compliance with the
               Privacy Policy of the Company. Please read Our <a href="{{ route('privacy') }}">Privacy Policy</a>
               carefully before using Our Service.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Trademarks, Service Marks, Copyright, and Intellectual Property</h2>
            <p>All content of this Website, including but not limited to copyright and/or other intellectual property
               rights in every logo, photograph, image, design, icon, text, audio, software, graphic, data, or other
               material provided on this Website is owned by the Company and/or its affiliates or subsidiaries. ALL
               RIGHTS RESERVED.</p>
            <p>Marks are all trademarks and/or service marks, whether displayed on this Website or not, that are
               registered or pending registration in the name of the Company or other trademark owners authorized or
               legally recognized by the Company.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Links to Other Websites</h2>
            <p>Our Service may contain links to third-party web sites or services that are not owned or controlled by
               the Company.</p>
            <p>The Company has no control over, and assumes no responsibility for, the content, privacy policies, or
               practices of any third-party web sites or services. You further acknowledge and agree that the Company
               shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to
               be caused by or in connection with the use of or reliance on any such content, goods, or services
               available on or through any such web sites or services.</p>
            <p>We strongly advise You to read the terms and conditions and privacy policies of any third-party web
               sites or services that You visit.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Termination</h2>
            <p>We may terminate or suspend Your access immediately, without prior notice or liability, for any reason
               whatsoever, including without limitation if You breach these Terms and Conditions.</p>
            <p>Upon termination, Your right to use the Service will cease immediately.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Limitation of Liability</h2>
            <p>Notwithstanding any damages that You might incur, the entire liability of the Company and any of its
               suppliers under any provision of these Terms and Your exclusive remedy for all of the foregoing shall be
               limited to the amount actually paid by You through the Service or 100 USD if You haven't purchased
               anything through the Service.</p>
            <p>To the maximum extent permitted by applicable law, in no event shall the Company or its suppliers be
               liable for any special, incidental, indirect, or consequential damages whatsoever (including, but not
               limited to, damages for loss of profits, loss of data or other information, for business interruption,
               for personal injury, loss of privacy arising out of or in any way related to the use of or inability to
               use the Service, third-party software and/or third-party hardware used with the Service), even if the
               Company or any supplier has been advised of the possibility of such damages and even if the remedy fails
               of its essential purpose.</p>
            <p>Some jurisdictions do not allow the exclusion of implied warranties or limitation of liability for
               incidental or consequential damages, which means that some of the above limitations may not apply. In
               these jurisdictions, each party's liability will be limited to the greatest extent permitted by law.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">“AS IS” and “AS AVAILABLE” Disclaimer</h2>
            <p>The Service is provided to You “AS IS” and “AS AVAILABLE” and with all faults and defects without
               warranty of any kind. To the maximum extent permitted under applicable law, the Company, on its own
               behalf and on behalf of its Affiliates and its and their respective licensors and service providers,
               expressly disclaims all warranties, whether express, implied, statutory, or otherwise, with respect to the
               Service, including all implied warranties of merchantability, fitness for a particular purpose, title,
               and non-infringement.</p>
            <p>Without limiting the foregoing, neither the Company nor any of the company's providers makes any
               representation or warranty of any kind, express or implied: (i) as to the operation or availability of
               the Service, or the information, content, and materials or products included thereon; (ii) that the
               Service will be uninterrupted or error-free; (iii) as to the accuracy, reliability, or currency of any
               information or content provided through the Service; or (iv) that the Service, its servers, the content,
               or emails sent from or on behalf of the Company are free of viruses, scripts, trojan horses, worms,
               malware, timebombs, or other harmful components.</p>
            <p>Some jurisdictions do not allow the exclusion of certain types of warranties or limitations on
               applicable statutory rights of a consumer, so some or all of the above exclusions and limitations may
               not apply to You. In such a case the exclusions and limitations set forth in this section shall be
               applied to the greatest extent enforceable under applicable law.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Governing Law</h2>
            <p>The laws of the Country, excluding its conflicts of law rules, shall govern these Terms and Your use of
               the Service. Your use of the Application may also be subject to other local, state, national, or
               international laws.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Disputes Resolution</h2>
            <p>If You have any concern or dispute about the Service, You agree to first try to resolve the dispute
               informally by contacting the Company.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">For European Union (EU) Users</h2>
            <p>If You are a European Union consumer, you will benefit from any mandatory provisions of the law of the
               country in which you are resident in.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">United States Legal Compliance</h2>
            <p>You represent and warrant that (i) You are not located in a country that is subject to the United States
               government embargo, or that has been designated by the United States government as a “terrorist
               supporting” country, and (ii) You are not listed on any United States government list of prohibited or
               restricted parties.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Severability and Waiver</h2>
            <h3 class="fs-5 fw-bold mt-4 mb-2">Severability</h3>
            <p>If any provision of these Terms is held to be unenforceable or invalid, such provision will be changed
               and interpreted to accomplish the objectives of such provision to the greatest extent possible under
               applicable law and the remaining provisions will continue in full force and effect.</p>

            <h3 class="fs-5 fw-bold mt-4 mb-2">Waiver</h3>
            <p>Except as provided herein, the failure to exercise a right or to require performance of an obligation
               under these Terms shall not affect a party's ability to exercise such right or require such performance
               at any time thereafter nor shall the waiver of a breach constitute a waiver of any subsequent breach.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Translation Interpretation</h2>
            <p>These Terms and Conditions may have been translated if We have made them available to You on our
               Service. You agree that the original English text shall prevail in the case of a dispute.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Changes to These Terms and Conditions</h2>
            <p>We reserve the right, at Our sole discretion, to modify or replace these Terms at any time. If a
               revision is material We will make reasonable efforts to provide at least 30 days' notice prior to any
               new terms taking effect. What constitutes a material change will be determined at Our sole discretion.
            </p>
            <p>By continuing to access or use Our Service after those revisions become effective, You agree to be bound
               by the revised terms. If You do not agree to the new terms, in whole or in part, please stop using the
               Website and the Service.</p>

            <h2 class="fs-3 fw-bold mt-5 mb-3">Contact Us</h2>
            <p>If you have any questions about these Terms and Conditions, You can contact us:</p>
            <ul>
               <li>By email:
                  <a href="mailto:{{ SiteData::setting('email') }}">{{ SiteData::setting('email') }}</a>
               </li>
            </ul>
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
