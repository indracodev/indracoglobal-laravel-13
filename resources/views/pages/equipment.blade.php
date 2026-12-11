@extends('layouts.app')

@section('title', 'Mesin-mesin & Peralatan Khusus')

@push('styles')
   <style>
      .title-2-line {
         max-width: 10ch;
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Mesin-mesin &amp; Peralatan Khusus</h1>
   <div class="container">

      <section id="mesin-kopi" class="py-5" aria-labelledby="equipment-coffee-title">
         <h2 id="equipment-coffee-title" class="display-5 title-2-line">
            Mesin Kopi
         </h2>
         <p class="lead mb-5">
            Menjaga kualitas kopi tetap prima lewat proses cermat yang dilakukan dengan mesin kopi terbaik.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-coffee-machine-full-auto.png') }}" alt=""
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Mesin Kopi Full-Otomatis</h3>
                  <p>
                     Mesin kopi full-otomatis - Siapkan kopi dalam hitungan menit, dengan hanya tap pada mesin yang
                     mudah penggunaannya. Bentuknya ergonomis dan bisa diandalkan setiap hari.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-coffee-machine-semi-auto.png') }}" alt=""
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Mesin Kopi Semi-Otomatis</h3>
                  <p>
                     Sajikan kopi dengan mudah, memanfaatkan mesin semi-otomatis yang terpercaya. Mudah digunakan,
                     siap dalam hitungan menit.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-seduh-kopi.png') }}" alt="" decoding="async"
                        class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Sistem Seduh Kopi</h3>
                  <p>
                     Dengan pengetahuan pakar kopi, kami mempersembahkan sistem penyeduhan kopi yang sesuai untuk
                     berbagai keperluan dan metode penyajian. Semua demi kualitas dan rasa kopi terbaik.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-capsules-machine.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Mesin Kapsul Kopi</h3>
                  <p>
                     Menyajikan kopi dengan lebih mudah. Mesin kapsul kopi yang mudah digunakan, hemat energi demi
                     pengalaman kopi terbaik.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-grinder.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Alat Penggiling</h3>
                  <p>
                     Untuk penggunaan pribadi dan profesional, dapatkan manfaat terbaik dari mesin giling kopi kami,
                     cara lebih baik dalam menyajikan aslinya rasa kopi.
                  </p>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section id="dispenser-minuman" class="py-5" aria-labelledby="equipment-beverage-title">
         <h2 id="equipment-beverage-title" class="display-5 title-2-line">
            Dispenser Minuman
         </h2>
         <p class="lead mb-5">
            Set dispenser minuman dengan teknologi terbaru untuk berbagai acara.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-instant-drink-machine.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Mesin Minuman Instan</h3>
                  <p>
                     Jaga kualitas minuman tetap paling baik, dan sajikan lebih baik menggunakan mesin minuman instan
                     kami.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-dispenser-cold.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Mesin Minuman Dingin</h3>
                  <p>
                     Untuk berbagai jenis minuman segar! Dispenser minuman dingin kami telah siap untuk berbagai
                     kegunaan, semua untuk kelancaran aktivitas Anda.
                  </p>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section id="aksesoris" class="py-5 mb-5" aria-labelledby="equipment-accessories-title">
         <h2 id="equipment-accessories-title" class="display-5 title-2-line">
            Aksesoris
         </h2>
         <p class="lead mb-5">
            Dari mesin pengaduk susu sampai gelas berlapis dua, nikmati alat-alat tradisi kami.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-acc-milk-shake.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Pembuih Susu</h3>
                  <p>
                     Menjaga kualitas produk susu Anda pada tingkat kesegaran paling tinggi. Koleksi alat pengaduk
                     susu kami memudahkan Anda menikmati susu segar setiap hari.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-acc-electric-ketel.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Ketel Elektrik</h3>
                  <p>
                     Menjaga kopi dan teh pada suhu optimum memerlukan dedikasi khusus. Ketel elektrik membuat suhu
                     terjaga dalam waktu yang lebih lama, memastikan hasil seduhan tetap prima.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-acc-french-press.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3" lang="en">French Press</h3>
                  <p>
                     Sentuhan artistik dari alat <span lang="en">French Press</span> kini lebih dekat dengan
                     keseharian Anda.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-acc-moka-pot.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Moka Pot</h3>
                  <p>
                     Menggunakan sistem aliran moka pot yang legendaris, metode seduh favorit kami menghasilkan
                     produk dan pengalaman kopi yang nyata.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/eq-acc-2glass.png') }}" alt="" loading="lazy"
                        decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Gelas Dua Lapis</h3>
                  <p>
                     Sentuhan artistik dalam penyajian kopi, semua dalam bentuk gelas unik ini.
                  </p>
               </article>
            </li>
         </ul>
      </section>

   </div><!-- end container -->
@endsection
