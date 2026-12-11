@extends('layouts.app')

@section('title', 'Produk Kami')

@push('styles')
   <style>
      #bannerProducts .carousel-caption {
         position: static;
         padding: 3.5rem 15%;

         & .banner-img-ratio {
            max-width: 360px;
         }
      }

      .olshop-list {
         a {
            height: clamp(36px, 4vw, 48px);
         }

         & img {
            max-width: 210px !important;
         }
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Produk Kami</h1>

   <div id="bannerProducts" class="carousel slide carousel-fade bg-black" data-bs-ride="carousel"
      data-bs-touch="false" data-bs-theme="light">
      <div class="carousel-indicators">
         <button type="button" data-bs-target="#bannerProducts" data-bs-slide-to="0" class="active"
            aria-current="true" aria-label="Slide 1"></button>
         <button type="button" data-bs-target="#bannerProducts" data-bs-slide-to="1" aria-label="Slide 2"></button>
         <button type="button" data-bs-target="#bannerProducts" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
         @for ($i = 0; $i < 3; $i++)
            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
               <div
                  class="carousel-caption d-flex flex-column row-gap-5 flex-lg-row column-gap-lg-5 align-items-lg-center justify-content-lg-evenly">
                  <div class="banner-img-ratio ratio ratio-1x1 w-100 order-lg-2">
                     <img alt="" class="img-slot object-fit-contain z-1">
                     <img src="{{ asset('template/assets/images/no-image-invert.png') }}" alt="" aria-hidden="true"
                        class="object-fit-contain top-50 start-50 translate-middle w-50 z-0">
                  </div>
                  <div class="text-start order-lg-1">
                     <h2 class="banner-title p-2-clamp fs-1 fw-bold">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                     </h2>
                     <hr class="opacity-50 w-50">
                     <p class="banner-text p-2-clamp lead mb-4">
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Asperiores, adipisci nobis. Saepe
                        minus quisquam exercitationem magnam, voluptatem animi, in ratione, amet eveniet itaque
                        quibusdam placeat aliquam ipsam repudiandae! Numquam, cupiditate?
                     </p>
                     <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline rounded-0 px-3">
                        <i class="bi bi-cart-fill me-2" aria-hidden="true"></i>
                        <span>Beli Sekarang</span>
                     </a>
                  </div>
               </div>
            </div>
         @endfor
      </div>
      <button class="carousel-control carousel-control-prev" type="button" data-bs-target="#bannerProducts"
         data-bs-slide="prev">
         <span class="carousel-control-prev-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Sebelumnya</span>
      </button>
      <button class="carousel-control carousel-control-next" type="button" data-bs-target="#bannerProducts"
         data-bs-slide="next">
         <span class="carousel-control-next-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Berikutnya</span>
      </button>
   </div>

   <section class="py-5" aria-labelledby="brands">
      <div class="container py-5">
         <x-our-products />
      </div><!-- end container -->
   </section>

   <section class="text-center py-5 text-light" style="background-color: var(--indraco-color-secondary);">
      <div class="container-fluid py-5">
         <h2 class="fs-3 fw-bold mb-5">
            Pesan produk kami
         </h2>
         <div>Situs Web INDRACO Store:</div>
         <a href="{{ config('company.indraco_store_url') }}" target="_blank" rel="noopener noreferrer"
            class="link-body-emphasis text-decoration-none" aria-label="Kunjungi situs web INDRACO Store">
            <img src="{{ asset('template/assets/images/logo-indracostore-invert.png') }}" alt="" loading="lazy"
               decoding="async" class="w-100 h-auto" style="max-width: 360px;">
         </a>
         <div class="mt-5 mb-3">Tersedia juga di:</div>
         <ul class="list-unstyled olshop-list justify-content-center column-gap-xl-5">
            @foreach ([
               ['label' => 'Tokopedia', 'image' => 'logo-tokopedia-invert.png'],
               ['label' => 'Shopee', 'image' => 'logo-shopee-invert.png'],
               ['label' => 'Lazada', 'image' => 'logo-lazada-invert.png'],
               ['label' => 'Blibli', 'image' => 'logo-blibli-invert.png'],
               ['label' => 'TikTok Shop', 'image' => 'logo-tiktok-shop-invert.png'],
            ] as $shop)
               <li>
                  <a href="#" target="_blank" rel="noopener noreferrer"
                     class="link-body-emphasis text-decoration-none"
                     aria-label="Kunjungi toko resmi di {{ $shop['label'] }}">
                     <img src="{{ asset('template/assets/images/'.$shop['image']) }}" alt="" loading="lazy"
                        decoding="async">
                  </a>
               </li>
            @endforeach
         </ul>
      </div><!-- end container -->
   </section>
@endsection
