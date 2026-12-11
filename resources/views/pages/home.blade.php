@extends('layouts.app')

@use('App\Support\Nav')
@use('App\Support\SiteData')

@section('title', 'Perusahaan FMCG Terkemuka di Indonesia Sejak 1971')

@push('styles')
   <style>
      .hero-banner {
         aspect-ratio: 3/5;
      }

      @media (min-width: 648px) {
         .hero-banner {
            aspect-ratio: 4/3;
         }
      }

      @media (min-width: 992px) {
         .hero-banner {
            aspect-ratio: 21/9;
         }
      }

      .videotron {
         width: auto;
         height: 135%;
      }

      @media (min-width: 992px) {
         .videotron {
            width: 110%;
            height: auto;
         }
      }
   </style>
@endpush

@section('content')
   <section aria-labelledby="hero-banner-title">
      <div class="hero-banner position-relative overflow-hidden bg-secondary">
         <div class="videotron position-absolute top-50 start-50 translate-middle" style="aspect-ratio: 16/9;">
            <div class="ratio ratio-16x9 overflow-hidden pe-none">
               @php $heroVideoId = SiteData::setting('youtube_hero_id', null, '3hBq81Sz_Vk'); @endphp
               <iframe class="position-absolute top-50 start-50 translate-middle w-100 h-100 border-0"
                  src="https://www.youtube.com/embed/{{ rawurlencode($heroVideoId) }}?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist={{ rawurlencode($heroVideoId) }}&amp;controls=0&amp;modestbranding=1&amp;rel=0&amp;playsinline=1"
                  loading="eager" aria-hidden="true" tabindex="-1" title="Video profil INDRACO"
                  allow="autoplay; fullscreen"></iframe>
            </div>
         </div>
         <div class="z-1 video-overlay position-absolute bg-black opacity-50"
            style="inset: 0; pointer-events: none;"></div>
         <div class="banner-caption z-2 position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center p-4">
            <div class="container">
               <div class="text-white" style="max-width: 660px;">
                  <h1 id="hero-banner-title" class="visually-hidden">Mendekatkan Rasa dengan Kopi Berkualitas Sejak
                     1971</h1>
                  <h2 class="display-5 fw-bold">Mendekatkan Rasa, Menghubungkan
                     Kehidupan.</h2>
                  <p class="lead mb-4">Dari secangkir kopi hingga berbagai produk
                     sehari-hari, INDRACO hadir untuk membuat hidup lebih hangat, praktis, dan bermakna.</p>
                  <a href="{{ route('about') }}" class="btn btn-outline rounded-0">
                     Pelajari Lanjut <i class="bi bi-chevron-right" aria-hidden="true"></i>
                  </a>
               </div>
            </div>
         </div>
      </div>
   </section>

   <div class="container">
      <section class="py-5">
         <div class="py-lg-5">
            <div class="row row-gap-5 gx-md-5 justify-content-md-between align-items-md-center">
               <div class="col-12 col-md col-xl-7">
                  <h2 class="fs-3 fw-bold mb-4">{{ SiteData::setting('company_name') }}</h2>
                  <p>
                     Kami INDRACO &ndash; Dimulai pada tahun 1971 dengan gudang di Sumatera oleh pendiri kami, kami
                     telah terus tumbuh dan berkembang menjadi beberapa fasilitas manufaktur canggih di seluruh
                     Indonesia dan Singapura.
                     <br><br>
                     Di INDRACO, kami berusaha untuk berinovasi dalam industri yang selalu berubah dan dapat
                     beroperasi dengan kecerdasan dan kreativitas yang dengan bangga kami bawa dan tanamkan dalam
                     semua usaha kami, sejak momen pendirian kami.
                  </p>
               </div>
               <div class="col-12 col-md-auto">
                  <div class="card p-4 bg-body-tertiary rounded-4 border-0 d-flex flex-column"
                     style="aspect-ratio: 1/1; min-width: 240px; max-width: 300px;">
                     <div class="flex-grow-1">
                        <h3 class="title-2-line" style="font-size: 2.25rem; max-width: 9ch;">
                           Buletin Kami
                        </h3>
                     </div>
                     <form id="newsletter-form" method="post" action="{{ route('newsletter.store') }}">
                        @csrf
                        @if (session('newsletter_success'))
                           <div class="alert alert-success py-2 px-3 small mb-2" role="alert">
                              {{ session('newsletter_success') }}
                           </div>
                        @endif
                        @error('email')
                           <div class="text-danger small mb-2" role="alert">{{ $message }}</div>
                        @enderror
                        <label for="newsletter-email" class="visually-hidden">Alamat surel untuk buletin</label>
                        <div class="input-group border-bottom">
                           <input type="email" id="newsletter-email" name="email" value="{{ old('email') }}" required
                              class="form-control rounded-0 px-0 border-0 shadow-none bg-transparent @error('email') is-invalid @enderror"
                              placeholder="Surel Anda" autocomplete="email">
                           <button class="btn px-0" type="submit" aria-label="Berlangganan buletin">
                              <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                           </button>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <hr class="m-0">

      <section class="py-5 text-center" aria-labelledby="brands">
         <div class="py-lg-5">
            <x-our-products />
         </div>
      </section>

      <hr class="m-0">

      <section class="py-5">
         <div class="py-lg-5">
            <h2 class="fs-3 fw-bold mb-4 text-capitalize">fokus usaha kami</h2>
            <ul aria-label="bidang bisnis yang kami jalani"
               class="list-unstyled d-grid gap-3 flex-lg-grow-1 gap-md-4 gap-xl-5"
               style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
               <li>
                  <article class="card bg-body-tertiary rounded-4 border-0 h-100">
                     <div class="card-body p-5">
                        <img src="{{ asset('template/assets/images/landing-icon-distribution.png') }}" alt=""
                           aria-hidden="true" loading="lazy"
                           style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                        <h3 class="card-title fs-5 fw-bold text-capitalize my-3">jalur distribusi</h3>
                        <p class="card-text">
                           Kami mengandalkan sistem distribusi dengan beberapa jalur pendukung, membawa misi dan
                           layanan kami ke seluruh penjuru negeri.
                        </p>
                     </div>
                  </article>
               </li>
               <li>
                  <article class="card bg-body-tertiary rounded-4 border-0 h-100">
                     <div class="card-body p-5">
                        <img src="{{ asset('template/assets/images/landing-icon-market.png') }}" alt=""
                           aria-hidden="true" loading="lazy"
                           style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                        <h3 class="card-title fs-5 fw-bold text-capitalize my-3">belanja online</h3>
                        <p class="card-text">
                           Portal belanja yang terintegrasi dengan antarmuka pengguna yang memudahkan konsumen
                           mencari, memilih, dan menikmati produk serta layanan kami.
                        </p>
                     </div>
                  </article>
               </li>
               <li>
                  <article class="card bg-body-tertiary rounded-4 border-0 h-100">
                     <div class="card-body p-5">
                        <img src="{{ asset('template/assets/images/landing-icon-F&B.png') }}" alt="" aria-hidden="true"
                           loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                        <h3 class="card-title fs-5 fw-bold text-capitalize my-3">layanan F&amp;B</h3>
                        <p class="card-text">
                           Layanan F&amp;B yang kami jalankan menggunakan keahlian tim kami, berfokus pada pengalaman
                           konsumen dalam menikmati makanan dan minuman.
                        </p>
                     </div>
                  </article>
               </li>
            </ul>
         </div>
      </section>

      <hr class="m-0">

      <section class="py-5">
         <div class="py-lg-5">
            <div class="row row-gap-5 gx-md-5 align-items-md-center justify-content-md-between">
               <div class="col-12 col-md-auto">
                  <div class="position-relative py-4 pe-5 d-inline-block">
                     <div class="bg-body-tertiary rounded-4 position-absolute top-0 end-0 h-100 z-0"
                        style="aspect-ratio: 1/1;"></div>
                     <h2 class="display-1 lh-1 fw-thin text-uppercase text-nowrap z-1 position-relative">
                        <span>lebih dari</span> <br> <span class="fw-medium small">1.000.000 +</span>
                     </h2>
                  </div>
                  <p class="fs-3 mb-0">pelanggan mempercayai kami</p>
               </div>
               <div class="col-12 col-md col-xl-6">
                  <p>Kami terus mengembangkan relasi bisnis dan terbuka untuk hubungan potensial
                     yang saling menguntungkan di dalam lingkup lokal maupun internasional. Jika Anda memiliki tujuan
                     dan misi yang sama, silakan hubungi kami. Setiap ide dan masukan dalam pengembangan bisnis akan
                     sangat bernilai, dan kami harap dapat bekerjasama dengan Anda segera.</p>
                  <a href="{{ route('contact') }}" class="btn btn-outline rounded-0">Hubungi Kami</a>
               </div>
            </div>
         </div>
      </section>

      <hr class="m-0">

      <section class="py-5">
         <div class="py-lg-5">
            <div class="row row-gap-5 gx-lg-5 align-items-lg-center justify-content-lg-between">
               <div class="col-12 col-lg-auto order-lg-2">
                  <img src="{{ asset('template/assets/images/cart-indracostore.png') }}" alt="" aria-hidden="true"
                     loading="lazy" class="w-100 h-auto" style="max-width: 450px;">
               </div>
               <div class="col-12 col-lg col-xl-6 order-lg-1">
                  <p>
                     INDRACO Store memberikan layanan yang memudahkan bagi para konsumen Indraco
                     untuk mendapatkan berbagai produk mulai dari produk kopi, coklat, jahe dan semua yang diproduksi
                     oleh Indraco. Semuanya bisa didapatkan hanya dengan beberapa langkah mudah dan sederhana, maka
                     produk pesanan Anda akan kami kirimkan langsung ke rumah Anda.
                  </p>
                  <a href="{{ config('company.indraco_store_url') }}" target="_blank" rel="noopener noreferrer"
                     class="btn btn-outline rounded-0">Beli Sekarang</a>
               </div>
            </div>
         </div>
      </section>

      <hr class="m-0">

      <section class="py-5" aria-labelledby="contact-title">
         <div class="py-lg-5 text-md-center">
            <h2 id="contact-title" class="fw-bold fs-3 mb-5 text-capitalize">hubungi kami</h2>
            <div class="d-grid gap-3 gap-sm-4 column-gap-xl-5 flex-lg-grow-1 mx-auto"
               style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
               <article class="card bg-body-tertiary rounded-4 border-0">
                  <div class="card-body p-5">
                     <img src="{{ asset('template/assets/images/landing-icon-office.png') }}" alt="" aria-hidden="true"
                        loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                     <h3 class="card-title fs-5 fw-bold text-capitalize my-3">kantor kami</h3>
                     <address class="card-text mb-0">
                        <a href="{{ SiteData::setting('maps_url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ SiteData::setting('address') }}
                        </a>
                     </address>
                  </div>
               </article>
               <article class="card bg-body-tertiary rounded-4 border-0">
                  <div class="card-body p-5">
                     <img src="{{ asset('template/assets/images/landing-icon-phone.png') }}" alt="" aria-hidden="true"
                        loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                     <h3 class="card-title fs-5 fw-bold text-capitalize my-3">telepon</h3>
                     @php
                        $homePhone1 = SiteData::setting('phone');
                        $homePhone2 = SiteData::setting('phone_2');
                     @endphp
                     <address class="card-text text-start d-inline-block mb-0">
                        <abbr title="Telepon" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($homePhone1) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $homePhone1 }}
                        </a>
                        <br>
                        <abbr title="Telepon" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($homePhone2) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $homePhone2 }}
                        </a>
                        <br>
                        <abbr title="Faksimile" class="text-decoration-none"><strong>F</strong></abbr>.
                        <span>{{ SiteData::setting('fax') }}</span>
                     </address>
                  </div>
               </article>
               <article class="card bg-body-tertiary rounded-4 border-0">
                  <div class="card-body p-5">
                     <img src="{{ asset('template/assets/images/landing-icon-email.png') }}" alt="" aria-hidden="true"
                        loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                     <h3 class="card-title fs-5 fw-bold text-capitalize my-3">surel</h3>
                     <address class="card-text mb-0">
                        <a href="{{ route('contact') }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ SiteData::setting('email') }}
                        </a>
                     </address>
                  </div>
               </article>
            </div>
         </div>
      </section>
   </div>
@endsection
