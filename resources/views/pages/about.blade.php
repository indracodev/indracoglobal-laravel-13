@extends('layouts.app')

@section('title', 'Tentang Kami')

@push('styles')
   <style>
      .section-content {
         padding: calc(3rem + 2vw) 0;
         z-index: 10;
      }

      @media (min-width: 992px) {
         .section-content {
            padding: 0;
         }
      }

      .section-header .container {
         max-width: 1600px;
      }

      .section-body {
         margin-top: -20%;
         position: relative;
         z-index: 20;
      }

      @media (min-width: 992px) {
         .section-body {
            margin-top: -26%;
         }

         section[aria-labelledby="value-title"] .section-body {
            margin-top: -40%;
         }

         section[aria-labelledby="factory-title"] .section-body {
            margin-top: -46%;
         }
      }

      .section-caption {
         max-width: 640px;
      }

      @media (min-width: 768px) {
         .factory-item {
            max-width: 910px;
         }

         .factory-header {
            width: 60%;
         }

         .factory-body {
            width: 40%;
         }
      }

      @keyframes bounce {

         0%,
         20%,
         50%,
         80%,
         100% {
            transform: translateY(0);
         }

         40% {
            transform: translateY(-10px);
         }

         60% {
            transform: translateY(-5px);
         }
      }

      .scroll-indicator {
         animation: bounce 2s infinite;
      }

      @media (prefers-reduced-motion: reduce) {
         .scroll-indicator {
            animation: none;
         }
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Tentang INDRACO</h1>

   <!-- Scroll indicator desktop -->
   <div id="scroll-indicator"
      class="position-fixed d-none d-lg-flex flex-column align-items-center justify-content-center text-center"
      aria-hidden="true"
      style="bottom: 3rem; right: 3rem; z-index: 1010; opacity: 1; pointer-events: none; transition: opacity 0.3s ease;">
      <span class="text-uppercase small fw-medium mb-2"
         style="letter-spacing: 1px; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">gulir <br> kebawah</span>
      <div class="scroll-indicator" style="text-shadow: 0 1px 3px rgba(0,0,0,0.5);">
         <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
            <path d="M12 5V19M12 19L19 12M12 19L5 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
               stroke-linejoin="round" />
         </svg>
      </div>
   </div>

   <section class="section-content" aria-labelledby="about-title">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-us-sketch.png') }}"
               alt="Ilustrasi tentang perjalanan dan perkembangan INDRACO" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h2 id="about-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">tentang kami</h2>
               </header>
               <p>
                  KAMI INDRACO - Berdiri sejak 1971, memproduksi dan mendistribusikan kopi, INDRACO terus bergerak
                  maju dengan berekspansi ke beberapa fasilitas manufaktur yang canggih dan juga jalur-jalur
                  distribusi di seluruh Indonesia dan Singapura.
                  <br><br>
                  Berpengalaman dalam dunia kopi selama lebih dari setengah abad, INDRACO bertekad menghadirkan
                  sebuah pengalaman dan kesan yang kuat untuk setiap langkah perjalanan konsumen kami. Lewat produk,
                  jaringan retail hingga layanan F&amp;B, kreativitas dan inovasi tetap menjadi inti perjalanan kami.
                  <br><br>
                  Dengan lebih dari 11 brand dan 600 SKU dalam berbagai produk kopi, jahe, dan cokelat, kami terus
                  tumbuh, berinovasi, dan tetap pada jalur tradisi yang diajarkan oleh para pendiri kami, para
                  pelopor industri FMCG dan F&amp;B yang kini maju.
               </p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="journey-1971-title" data-timeline="true" data-year="1971">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-1971-sketch.png') }}" alt="Ilustrasi perjalanan INDRACO 1971"
               loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 id="journey-1971-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">1971 <span
                        class="visually-hidden">awal berdirinya INDRACO</span></h3>
                  <p class="caption-text mb-0">
                     <span class="fs-4 fw-semibold">Didirikan</span>
                     <br>
                     Dari gudang kecil, mimpi besar itu
                     dimulai.
                  </p>
               </header>
               <p>Segalanya berawal dari sebuah gudang sederhana di Riau. Di sana, UD. Intisari
                  berdiri, didorong oleh keyakinan bahwa kerja keras, kualitas, dan ketulusan dapat membawa
                  perubahan. Dari tempat kecil itu, sebuah mimpi besar mulai tumbuh.</p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="journey-1977-title" data-timeline="true" data-year="1977">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-1977-sketch.png') }}" alt="Ilustrasi perjalanan INDRACO 1977"
               loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 id="journey-1977-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">1977 <span
                        class="visually-hidden">ekspansi ke Surabaya</span></h3>
                  <p class="caption-text mb-0">
                     <span class="fs-4 fw-semibold">Ekspansi ke Surabaya</span>
                     <br>
                     Menjejakkan kaki di kota baru.
                  </p>
               </header>
               <p>Enam tahun kemudian, mimpi itu membawa kami ke Surabaya. Dengan membangun
                  pabrik baru dan menyandang nama INDRACO, kami melangkah memasuki babak baru yang penuh semangat dan
                  tantangan. Di kota inilah, identitas kami mulai terbentuk.</p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="journey-1996-title" data-timeline="true" data-year="1996">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-1996-sketch.png') }}" alt="Ilustrasi perjalanan INDRACO 1996"
               loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 id="journey-1996-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">1996 <span
                        class="visually-hidden">pindah ke Gresik</span></h3>
                  <p class="caption-text mb-0">
                     <span class="fs-4 fw-semibold">Pindah ke Gresik</span>
                     <br>
                     Ruang baru untuk bertumbuh.
                  </p>
               </header>
               <p>Seiring meningkatnya kepercayaan dan permintaan, kami membutuhkan rumah yang
                  lebih besar. Perjalanan ini pun berlanjut ke Gresik, ke Pabrik Indraco Driyorejo--tempat di mana
                  inovasi semakin berkembang dan produk kami naik level demi menjawab kebutuhan pasar.</p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="journey-2000-title" data-timeline="true" data-year="2000">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-2000-sketch.png') }}" alt="Ilustrasi perjalanan INDRACO 2000"
               loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 id="journey-2000-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">2000 <span
                        class="visually-hidden">integrasi dengan ASIATERRA</span></h3>
                  <p class="caption-text mb-0">
                     <span class="fs-4 fw-semibold">Integrasi</span>
                     <br>
                     Mendistribusikan produk ke seluruh Indonesia.
                  </p>
               </header>
               <p>Memahami pentingnya koneksi dengan konsumen di seluruh Indonesia, kami
                  mendirikan Asiaterra. Disinilah perjalanan distribusi kami diperkuat, memastikan setiap produk
                  INDRACO hadir dengan mutu terbaik di berbagai daerah.</p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="journey-2018-title" data-timeline="true" data-year="2018">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-2018-sketch.png') }}" alt="Ilustrasi perjalanan INDRACO 2018"
               loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 id="journey-2018-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">2018 <span
                        class="visually-hidden">merambah ke pasar internasional</span></h3>
                  <p class="caption-text mb-0">
                     <span class="fs-4 fw-semibold">Ke pasar internasional</span>
                     <br>
                     Membawa Indonesia ke dunia.
                  </p>
               </header>
               <p>Dengan keyakinan yang sama sejak awal, kami melangkah ke kancah internasional
                  melalui Supresso International di Singapura dan Malaysia. Bukan hanya untuk memperkenalkan produk,
                  tetapi untuk membawa cita rasa, kualitas, dan nilai yang kami bangun selama puluhan tahun kepada
                  dunia.</p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="vision-mission-title">
      <h2 id="vision-mission-title" class="visually-hidden">Visi dan Misi INDRACO</h2>
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-vision-mission-sketch.png') }}"
               alt="background visi misi INDRACO" loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="section-caption mb-5">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 class="caption-title mb-0 display-2 fw-bold text-capitalize">visi</h3>
               </header>
               <p>Dengan keyakinan yang sama sejak awal, kami melangkah ke kancah internasional
                  melalui Supresso International di Singapura dan Malaysia. Bukan hanya untuk memperkenalkan produk,
                  tetapi untuk membawa cita rasa, kualitas, dan nilai yang kami bangun selama puluhan tahun kepada
                  dunia.</p>
            </div>
            <div class="section-caption">
               <header class="d-flex gap-3 align-items-center mb-3">
                  <h3 class="caption-title mb-0 display-2 fw-bold text-capitalize">misi</h3>
               </header>
               <p>Menyediakan produk-produk berkelas, berkualitas top dengan harga yang
                  kompetitif, yang sesuai bahkan melebihi apa yang dibutuhkan konsumen.</p>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content" aria-labelledby="value-title">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-value-sketch.png') }}"
               alt="background nilai-nilai INDRACO" loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="row row-cols-1 row-gap-5">
               <div class="col order-lg-2">
                  <div class="section-caption">
                     <header class="d-flex gap-3 align-items-center mb-3">
                        <h2 id="value-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">nilai kami
                        </h2>
                     </header>
                     <p>Menyediakan produk-produk berkelas, berkualitas top dengan harga yang
                        kompetitif, yang sesuai bahkan melebihi apa yang dibutuhkan konsumen.</p>
                  </div>
               </div>
               <div class="col order-lg-1">
                  <ul class="list-unstyled row row-cols-1 row-gap-5 row-cols-md-2 gx-md-5 row-cols-xl-3">
                     @foreach ([
                        [
                           'image' => 'about-customer-focus',
                           'title' => 'fokus pada konsumen',
                           'text' => 'Kami bekerja lebih untuk memuaskan konsumen-konsumen kami, sekaligus membangun hubungan baik dalam jangka panjang. Kami mengedepankan rasa percaya, kredibilitas dan loyalitas.',
                        ],
                        [
                           'image' => 'about-teamwork',
                           'title' => 'kerja sama',
                           'text' => 'Kami bersemangat untuk bekerja sama, menciptakan harmoni dan menyamakan visi. Kami saling mendorong potensi, menyebarkan empati dan menciptakan budaya kerja yang dicintai.',
                        ],
                        [
                           'image' => 'about-innovation',
                           'title' => 'inovasi',
                           'text' => 'Kami menanamkan mindset tumbuhnya ide-ide baru, bekerja sekuat tenaga dan menjadi lebih baik. Kami proaktif terhadap perubahan-perubahan dan senantiasa menanamkan semangat untuk maju.',
                        ],
                        [
                           'image' => 'about-integrity',
                           'title' => 'integritas',
                           'text' => 'Kami menjunjung tinggi nilai-nilai moral dan etika yang berlaku. Kami menanamkan rasa saling percaya dan menghormati dengan pelanggan dan rekan kerja, bersikap transparan, jujur dan menghargai martabat sesama.',
                        ],
                        [
                           'image' => 'about-resources',
                           'title' => 'sumber daya',
                           'text' => 'Kami mengembangkan kapasitas sebaik mungkin dengan mengoptimalkan sumber daya yang ada, teguh karya demi pencapaian cita-cita. Kami menghadapi setiap tantangan dengan rasa saling percaya.',
                        ],
                     ] as $value)
                        <li class="col">
                           <article class="d-flex gap-4 align-items-start">
                              <div class="ratio ratio-1x1 w-25">
                                 <img src="{{ asset('template/assets/images/'.$value['image'].'.png') }}"
                                    data-img-theme-light="{{ asset('template/assets/images/'.$value['image'].'.png') }}"
                                    data-img-theme-dark="{{ asset('template/assets/images/'.$value['image'].'-invert.png') }}"
                                    alt="" class="object-fit-contain" aria-hidden="true">
                              </div>
                              <div class="w-75">
                                 <h3 class="fs-5 fw-bold text-uppercase">{{ $value['title'] }}</h3>
                                 <p class="small">{{ $value['text'] }}</p>
                              </div>
                           </article>
                        </li>
                     @endforeach
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </section>

   <section class="section-content mb-5" aria-labelledby="factory-title">
      <div class="section-header">
         <div class="container">
            <img src="{{ asset('template/assets/images/about-factory-sketch.png') }}" alt="background pabrik INDRACO"
               loading="lazy" class="w-100 h-auto">
         </div>
      </div>
      <div class="section-body">
         <div class="container py-lg-5">
            <div class="row row-cols-1 row-gap-5">
               <div class="col order-lg-2">
                  <div class="section-caption">
                     <header class="d-flex gap-3 align-items-center mb-3">
                        <h2 id="factory-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">pabrik
                           kami</h2>
                     </header>
                     <p>Menyediakan produk-produk berkelas, berkualitas top dengan harga yang
                        kompetitif, yang sesuai bahkan melebihi apa yang dibutuhkan konsumen.</p>
                  </div>
               </div>
               <div class="col order-lg-1">
                  <ul class="list-unstyled factory-list row row-cols-1 row-gap-5">
                     <li class="col factory-item">
                        <article class="d-flex flex-column gap-3 flex-md-row align-items-md-center column-gap-md-5">
                           <div class="factory-header ratio ratio-16x9 order-md-2">
                              <img src="{{ asset('template/assets/images/factory-bambe.jpg') }}"
                                 alt="Pabrik INDRACO Bambe, Gresik" loading="lazy" class="object-fit-cover">
                           </div>
                           <div class="factory-body order-md-1">
                              <h3 class="fs-5 fw-bold text-uppercase mb-2">{{ config('company.company') }}</h3>
                              <p class="small mb-2">Fasilitas Produksi Driyorejo, Gresik</p>
                              <p>{{ config('company.address') }}</p>
                              <a href="{{ config('company.maps_url') }}" target="_blank" rel="noopener noreferrer"
                                 class="text-capitalize link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover"
                                 aria-label="Lihat lokasi Pabrik Bambe di peta">
                                 <i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>
                                 <span>antar saya kesana</span>
                              </a>
                           </div>
                        </article>
                     </li>
                     <li class="col factory-item ms-md-auto">
                        <article class="d-flex flex-column gap-3 flex-md-row align-items-md-center column-gap-md-5">
                           <div class="factory-header ratio ratio-16x9 order-md-2">
                              <img src="{{ asset('template/assets/images/factory-dumai.jpg') }}"
                                 alt="Pabrik INDRACO Dumai" loading="lazy" class="object-fit-cover">
                           </div>
                           <div class="factory-body order-md-1">
                              <h3 class="fs-5 fw-bold text-uppercase mb-2">{{ config('company.company') }}</h3>
                              <p class="small mb-2">Fasilitas Produksi Dumai</p>
                              <p>Jl. Pemuda Darat No. 11, Kel. Pangkalan Sesai, Dumai Barat 28824 - Riau</p>
                              <a href="https://maps.app.goo.gl/tmydyGwYoZvcbBVv5" target="_blank"
                                 rel="noopener noreferrer"
                                 class="text-capitalize link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover"
                                 aria-label="Lihat lokasi Pabrik Dumai di peta">
                                 <i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>
                                 <span>antar saya kesana</span>
                              </a>
                           </div>
                        </article>
                     </li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </section>
@endsection

@push('scripts')
   <script src="{{ asset('template/assets/js/gsap.min.js') }}"></script>
   <script src="{{ asset('template/assets/js/ScrollTrigger.min.js') }}"></script>
   <script>
      (function () {
         'use strict';

         if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;

         gsap.registerPlugin(ScrollTrigger);

         const brushPathData = "M149.3,385.3c80.9-72.6,141.6-121.7,150.3-113.5c16.7,15.7-169,235.8-155.9,247.5 c25.7,22.9,414.8-344.3,430.4-328.3c13.7,14-277.5,307.8-258.5,328.3c22.8,24.6,469.3-364.7,492.5-339.7 c20,21.6-297.9,331.5-274.4,357.8c28.3,31.6,519.3-382.7,549.4-349.5C1109,216.3,777.9,552.3,791,565.4 c14.3,14.2,413.1-378.2,434.8-357.9c24.2,22.7-445.4,536.6-416.6,564.8c32.4,31.7,668.6-576.2,685-559.2 c16.6,17.1-617.2,645.4-595.6,668.3c21.3,22.5,662.5-556.6,680.9-536.9c16.6,17.9-497.3,507.6-471.1,536.9 c24.3,27.2,492.6-366.2,517.3-338.3c21.4,24.3-310.2,347.9-299.2,359.3c11.1,11.4,355.7-310,370.5-295 c11.6,11.8-193.5,218-174.8,239.1c12.1,13.5,113-54.4,255.8-162.2";

         let refreshQueued = false;
         function scheduleRefresh() {
            if (refreshQueued) return;
            refreshQueued = true;
            window.requestAnimationFrame(function () {
               refreshQueued = false;
               ScrollTrigger.refresh();
            });
         }

         // Segarkan posisi ScrollTrigger setelah gambar selesai dimuat
         document.querySelectorAll('#main-content img').forEach(function (img) {
            if (!img.complete) {
               img.addEventListener('load', scheduleRefresh, { once: true });
            }
         });
         window.addEventListener('load', scheduleRefresh, { once: true });

         const mm = gsap.matchMedia();

         // Indikator scroll (desktop)
         mm.add("(min-width: 992px)", function () {
            const scrollIndicator = document.getElementById('scroll-indicator');
            if (!scrollIndicator) return;

            ScrollTrigger.create({
               trigger: 'section[aria-labelledby="journey-1971-title"]',
               start: "top center",
               onEnter: function () { scrollIndicator.style.opacity = '0'; },
               onLeaveBack: function () { scrollIndicator.style.opacity = '1'; }
            });
         });

         // Animasi brush mask, parallax teks, dan stagger nilai kami (desktop & tanpa reduced motion)
         mm.add("(min-width: 992px) and (prefers-reduced-motion: no-preference)", function () {
            const headers = document.querySelectorAll('section:not([aria-labelledby="about-title"]) .section-header .container');
            const cleanupItems = [];

            headers.forEach(function (container, index) {
               const img = container.querySelector('img');
               if (!img) return;

               const imgSrc = img.currentSrc || img.getAttribute('src') || img.src;
               const originalDisplay = img.style.display;
               img.style.display = 'none';

               const svgNS = "http://www.w3.org/2000/svg";
               const svg = document.createElementNS(svgNS, "svg");
               svg.setAttribute("viewBox", "0 0 1920 1080");
               svg.setAttribute("class", "w-100 h-auto brush-svg");
               svg.setAttribute("preserveAspectRatio", "xMidYMid slice");

               if (img.alt) {
                  const titleId = "svg-title-" + index;
                  const title = document.createElementNS(svgNS, "title");
                  title.setAttribute("id", titleId);
                  title.textContent = img.alt;
                  svg.appendChild(title);
                  svg.setAttribute("aria-labelledby", titleId);
                  svg.setAttribute("role", "img");
               } else {
                  svg.setAttribute("aria-hidden", "true");
               }

               const defs = document.createElementNS(svgNS, "defs");
               const maskId = "brushMask-dynamic-" + index;
               const mask = document.createElementNS(svgNS, "mask");
               mask.setAttribute("id", maskId);

               const path = document.createElementNS(svgNS, "path");
               path.setAttribute("d", brushPathData);
               path.setAttribute("fill", "none");
               path.setAttribute("stroke", "white");
               path.setAttribute("stroke-width", "150");
               path.setAttribute("stroke-linecap", "round");
               path.setAttribute("stroke-linejoin", "round");
               path.classList.add("drawPath");

               mask.appendChild(path);
               defs.appendChild(mask);
               svg.appendChild(defs);

               const svgImage = document.createElementNS(svgNS, "image");
               svgImage.setAttribute("href", imgSrc);
               svgImage.setAttributeNS("http://www.w3.org/1999/xlink", "xlink:href", imgSrc);
               svgImage.setAttribute("width", "1920");
               svgImage.setAttribute("height", "1080");
               svgImage.setAttribute("preserveAspectRatio", "xMidYMid slice");
               svgImage.setAttribute("mask", "url(#" + maskId + ")");

               svg.appendChild(svgImage);
               container.appendChild(svg);

               cleanupItems.push({
                  img: img,
                  svg: svg,
                  originalDisplay: originalDisplay
               });

               const length = path.getTotalLength();
               gsap.set(path, {
                  strokeDasharray: length,
                  strokeDashoffset: length
               });

               container.style.position = 'relative';
               container.style.zIndex = '1';

               const section = container.closest('.section-content');
               const sectionBody = section ? section.querySelector('.section-body') : null;
               if (sectionBody) {
                  sectionBody.style.position = 'relative';
                  sectionBody.style.zIndex = '20';
               }

               gsap.to(path, {
                  strokeDashoffset: 0,
                  ease: "none",
                  scrollTrigger: {
                     trigger: container,
                     start: "top top",
                     end: "+=100%",
                     pin: true,
                     pinSpacing: true,
                     scrub: 1,
                     onEnter: function () { gsap.set(container, { zIndex: 1 }); },
                     onLeave: function () { gsap.set(container, { zIndex: 0 }); }
                  }
               });
            });

            // 2. Parallax teks caption
            gsap.utils.toArray('.section-caption').forEach(function (caption) {
               gsap.fromTo(caption,
                  { y: 50 },
                  {
                     y: -50,
                     ease: "none",
                     scrollTrigger: {
                        trigger: caption,
                        start: "top bottom",
                        end: "bottom top",
                        scrub: 1
                     }
                  }
               );
            });

            // 3. Stagger animasi untuk "Nilai Kami"
            const valueSection = document.querySelector('section[aria-labelledby="value-title"]');
            if (valueSection) {
               const listItems = valueSection.querySelectorAll('li');
               gsap.set(listItems, { opacity: 0, y: 50 });

               ScrollTrigger.batch(listItems, {
                  start: "top 85%",
                  onEnter: function (batch) { gsap.to(batch, { opacity: 1, y: 0, stagger: 0.15, overwrite: true }); },
                  onLeave: function (batch) { gsap.set(batch, { opacity: 0, y: -50, overwrite: true }); },
                  onEnterBack: function (batch) { gsap.to(batch, { opacity: 1, y: 0, stagger: 0.15, overwrite: true }); },
                  onLeaveBack: function (batch) { gsap.set(batch, { opacity: 0, y: 50, overwrite: true }); }
               });
            }

            scheduleRefresh();

            return function () {
               cleanupItems.forEach(function (item) {
                  item.img.style.display = item.originalDisplay;
                  item.svg.remove();
               });
            };
         });
      })();
   </script>
@endpush
