@extends('layouts.app')

@section('title', 'Merek Supresso')

@push('styles')
   <style>
      body>header {
         position: relative !important;
         transform: none !important;
         transition: none !important;
      }

      .nav-tabs .nav-item.show .nav-link,
      .nav-tabs .nav-link.active {
         background-color: var(--bs-secondary-bg) !important;
      }

      .menu-variant-item .figure {
         width: 5.5em;
      }

      .menu-variant-item .figure-img img {
         top: 50%;
         left: 50%;
         transform: translate(-50%, -50%) scale(1);
         transition: transform .3s ease;
      }

      .menu-variant-item>a:hover img,
      .menu-variant-item>a:focus img,
      .menu-variant-item>a.active img {
         transform: translate(-50%, -65%) scale(1.5);
      }

      @media (prefers-reduced-motion: reduce) {
         .menu-variant-item .figure-img img {
            transition: none;
         }
      }

      .variant-header {
         padding-top: 3rem;
         padding-bottom: 3rem;
      }

      .map-img {
         margin-bottom: 1.5rem;
      }

      @media (min-width: 992px) {
         .map-img {
            max-width: 60vw;
            position: absolute;
            top: 2rem;
            right: 0;
            margin-bottom: 0;
            filter: blur(1px) opacity(.5);
         }

         .variant-header {
            padding: 12rem 0;
         }

         .variant-body {
            margin-top: -12rem;
         }
      }

      .variant-item {
         padding-top: 168px;
      }

      .variant-item:first-child,
      .variant-item:first-of-type {
         padding-top: 0;
      }

      @media (min-width: 992px) {
         .variant-item {
            padding-top: calc(192px - 2vw);
         }
      }
   </style>
@endpush

@section('content')
   @php
      $singleOriginVariants = [
         ['id' => 'variant-aceh-gayo', 'name' => 'aceh gayo', 'color' => '#0c86ad'],
         ['id' => 'variant-sumatra-mandheling', 'name' => 'sumatra mandheling', 'color' => '#b64935'],
         ['id' => 'variant-lampung', 'name' => 'lampung', 'color' => '#d23666'],
         ['id' => 'variant-manglayang', 'name' => 'manglayang', 'color' => '#fe7678'],
         ['id' => 'variant-west-java', 'name' => 'west java', 'color' => '#308158'],
         ['id' => 'variant-java', 'name' => 'java', 'color' => '#8cc43d'],
         ['id' => 'variant-bali-kintamani', 'name' => 'bali kintamani', 'color' => '#d8303f'],
         ['id' => 'variant-flores-bajawa', 'name' => 'flores bajawa', 'color' => '#d949bb'],
         ['id' => 'variant-toraja-kalosi', 'name' => 'toraja kalosi', 'color' => '#f5c644'],
      ];

      $placeholderCategories = [
         ['id' => 'brand-category-gourmet', 'tab' => 'tab-gourmet', 'heading' => 'Kategori Gourmet'],
         ['id' => 'brand-category-world-blend', 'tab' => 'tab-world-blend', 'heading' => 'Kategori World Blend'],
         ['id' => 'brand-category-the-collection', 'tab' => 'tab-the-collection', 'heading' => 'Kategori The Collection'],
         ['id' => 'brand-category-kraton', 'tab' => 'tab-kraton', 'heading' => 'Kategori Kraton'],
         ['id' => 'brand-category-accessories', 'tab' => 'tab-accessories', 'heading' => 'Kategori Aksesoris'],
      ];
   @endphp

   <h1 class="visually-hidden">Produk Merek Supresso</h1>

   <!-- breadcrumb halaman -->
   <nav aria-label="Jejak halaman" class="container py-3 mb-5 small">
      <ol class="breadcrumb mb-0">
         <li class="breadcrumb-item">
            <a href="{{ route('products.index') }}"
               class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
               Produk Kami
            </a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">
            Merek Supresso
         </li>
      </ol>
   </nav>

   <div class="text-center container mb-5">
      <a href="https://indracostore.com/produk/supresso" target="_blank" rel="noopener noreferrer"
         class="text-decoration-none">
         <img src="{{ asset('template/assets/images/logo-supresso.png') }}"
            alt="Logo SUPRESSO — Kunjungi toko resmi Supresso" loading="lazy" class="img-fluid mb-3"
            style="max-width: 210px;">
      </a>
      <p class="lead">
         Dengan biji-biji kopi yang berasal dari timur hingga barat Indonesia, koleksi kopi single-origin Supresso
         menghasilkan profil rasa yang premium, mewah sekaligus unik. Dengan sepenuh hati, kami fokus menyajikan
         kopi kualitas tinggi untuk penikmat kopi di seluruh dunia dalam bentuk biji, bubuk, drip, dan kapsul. Nikmati
         pengalaman kopi Indonesia dalam kualitas dan kemurniannya, bersama Supresso.
      </p>
   </div>

   <div class="overflow-auto">
      <div class="d-flex">
         <div class="menu-category nav nav-tabs flex-nowrap text-nowrap mx-auto border-0" role="tablist"
            aria-label="Kategori produk Supresso">
            <button type="button" id="tab-single-origin" role="tab" lang="en"
               class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0 active"
               data-bs-toggle="tab" data-bs-target="#brand-category-single-origin"
               aria-controls="brand-category-single-origin" aria-selected="true">single origin</button>
            <button type="button" id="tab-gourmet" role="tab" lang="en"
               class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0"
               data-bs-toggle="tab" data-bs-target="#brand-category-gourmet"
               aria-controls="brand-category-gourmet" aria-selected="false">gourmet</button>
            <button type="button" id="tab-world-blend" role="tab" lang="en"
               class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0"
               data-bs-toggle="tab" data-bs-target="#brand-category-world-blend"
               aria-controls="brand-category-world-blend" aria-selected="false">world blend</button>
            <button type="button" id="tab-the-collection" role="tab" lang="en"
               class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0"
               data-bs-toggle="tab" data-bs-target="#brand-category-the-collection"
               aria-controls="brand-category-the-collection" aria-selected="false">the collection</button>
            <button type="button" id="tab-kraton" role="tab"
               class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0"
               data-bs-toggle="tab" data-bs-target="#brand-category-kraton"
               aria-controls="brand-category-kraton" aria-selected="false">kraton</button>
            <button type="button" id="tab-accessories" role="tab"
               class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0"
               data-bs-toggle="tab" data-bs-target="#brand-category-accessories"
               aria-controls="brand-category-accessories" aria-selected="false">aksesoris</button>
         </div>
      </div>
   </div>

   <div class="category tab-content">

      <div class="category-item tab-pane fade show active" id="brand-category-single-origin" role="tabpanel"
         aria-labelledby="tab-single-origin" tabindex="0">
         <h2 class="visually-hidden">Kategori Single Origin</h2>

         <header id="nav-variant-single-origin" class="header-tab-pane sticky-top overflow-auto bg-body-secondary">
            <ol class="menu-variant list-unstyled d-flex gap-4 p-4 mb-0 justify-content-lg-center column-gap-xxl-5">
               @foreach ($singleOriginVariants as $variant)
                  <li class="menu-variant-item">
                     <a href="#{{ $variant['id'] }}" class="text-decoration-none">
                        <figure class="figure mb-0">
                           <div class="figure-img ratio ratio-1x1 rounded-circle mx-auto"
                              style="background-color: {{ $variant['color'] }};">
                              <img src="{{ asset('template/assets/images/contoh-produk.webp') }}" alt=""
                                 class="img-slot z-1">
                              <img src="{{ asset('template/assets/images/no-image.png') }}"
                                 data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                                 data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}" alt=""
                                 aria-hidden="true" class="object-fit-contain p-3 z-0">
                           </div>
                           <figcaption class="figure-caption text-capitalize text-center">
                              <small class="small">{{ $variant['name'] }}</small>
                           </figcaption>
                        </figure>
                     </a>
                  </li>
               @endforeach
            </ol>
         </header>

         <ul class="variant-list list-unstyled pb-5">
            @foreach ($singleOriginVariants as $variant)
               <li class="variant-item" id="{{ $variant['id'] }}">
                  <header class="variant-header overflow-hidden text-white position-relative"
                     style="background-color: {{ $variant['color'] }};">
                     <div class="container">
                        <div class="row align-items-lg-end">
                           <div class="col-12">
                              <img src="{{ asset('template/assets/images/map-aceh.png') }}" alt="" loading="lazy"
                                 aria-hidden="true" class="map-img w-100 h-auto">
                           </div>
                           <div class="col-12 col-lg-5">
                              <h3 class="product-title display-5 fw-bold text-capitalize">{{ $variant['name'] }}</h3>
                              <p class="product-description">Kopi Aceh Gayo sering dipakai sebagai bahan utama café
                                 latté. Rasa naturalnya yang khas dengan tekstur yang halus sangat pas dengan nuansa
                                 cokelat dan rempah di dalamnya. Keasamannya yang sedang juga menghasilkan sentuhan
                                 karamel, menjadi kombinasi rasa rempah dan manis. Rasa unik yang selalu dinantikan.
                              </p>
                              <p class="product-taste text-capitalize">Nuansa rempah - Karamel &amp; Cokelat - Buah
                                 segar - Natural</p>
                           </div>
                           <div class="col-12 col-lg-auto ms-lg-auto">
                              <p class="product-acidity text-capitalize"><span lang="en">medium acidity</span> <br>
                                 <span aria-label="3,5 dari 5">● ● ● ◐ ○</span></p>
                              <p class="product-viscosity text-capitalize"><span lang="en">mild body</span> <br> <span
                                    aria-label="3,5 dari 5">● ● ● ◐ ○</span></p>
                              <p class="product-process text-uppercase" lang="en">FULL CITY ROAST</p>
                              <p class="product-ingredient text-capitalize">100% Kopi Arabica</p>
                           </div>
                        </div>
                     </div>
                  </header>
                  <div class="variant-body container">
                     <ul
                        class="product-list list-unstyled row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 py-4 g-3">
                        @for ($i = 0; $i < 4; $i++)
                           <li class="product-item col">
                              <a href="https://indracostore.com/product/Supresso-Aceh-Gayo-Coffee-Beans-1-Can-x-200g"
                                 target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                                 <article class="card border-0 bg-body-tertiary">
                                    <div class="card-header p-0 bg-transparent border-0 rounded-0">
                                       <div class="card-img ratio ratio-1x1">
                                          <img src="{{ asset('template/assets/images/contoh-produk.webp') }}" alt=""
                                             loading="lazy" decoding="async" class="img-slot z-1">
                                          <img src="{{ asset('template/assets/images/no-image.png') }}"
                                             data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                                             data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}"
                                             alt="" aria-hidden="true" loading="lazy" decoding="async"
                                             class="object-fit-contain p-5 z-0">
                                       </div>
                                    </div>
                                    <div class="card-body text-center">
                                       <h4 class="card-title fs-6 fw-bold text-capitalize mb-0">aceh gayo coffee beans
                                       </h4>
                                       <p class="card-text small">200g</p>
                                    </div>
                                 </article>
                              </a>
                           </li>
                        @endfor
                     </ul>
                  </div>
               </li>
            @endforeach
         </ul>
      </div>

      @foreach ($placeholderCategories as $category)
         <div class="category-item tab-pane fade" id="{{ $category['id'] }}" role="tabpanel"
            aria-labelledby="{{ $category['tab'] }}" tabindex="0">
            <h2 class="visually-hidden">{{ $category['heading'] }}</h2>

            <header class="header-tab-pane sticky-top overflow-auto bg-body-secondary">
               <ol class="menu-variant list-unstyled d-flex gap-4 p-4 mb-0 justify-content-lg-center column-gap-xxl-5">
                  @for ($i = 0; $i < 5; $i++)
                     <li class="menu-variant-item">
                        <a href="#" class="text-decoration-none">
                           <figure class="figure mb-0">
                              <div class="figure-img ratio ratio-1x1 rounded-circle mx-auto"
                                 style="background-color: #0c86ad;">
                                 <img src="{{ asset('template/assets/images/contoh-produk.webp') }}" alt=""
                                    loading="lazy" decoding="async" class="img-slot z-1">
                                 <img src="{{ asset('template/assets/images/no-image.png') }}"
                                    data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                                    data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}"
                                    alt="" aria-hidden="true" loading="lazy" decoding="async"
                                    class="object-fit-contain p-3 z-0">
                              </div>
                              <figcaption class="figure-caption text-capitalize text-center">
                                 <small class="small">aceh gayo</small>
                              </figcaption>
                           </figure>
                        </a>
                     </li>
                  @endfor
               </ol>
            </header>

            <div class="variant-list">
               <div class="variant-item"></div>
            </div>
         </div>
      @endforeach

   </div>
@endsection

@push('scripts')
   <script>
      (function () {
         'use strict';

         let activeObserver = null;

         function setActiveVariantLink(pane, activeId) {
            pane.querySelectorAll('.menu-variant-item > a').forEach(function (link) {
               const isMatch = activeId && link.getAttribute('href') === '#' + activeId;
               link.classList.toggle('active', Boolean(isMatch));
               if (isMatch) {
                  link.setAttribute('aria-current', 'true');
               } else {
                  link.removeAttribute('aria-current');
               }
            });
         }

         function bindVariantScrollSpy(pane) {
            if (activeObserver) {
               activeObserver.disconnect();
               activeObserver = null;
            }
            if (!pane || typeof window.IntersectionObserver === 'undefined') return;

            const items = Array.from(pane.querySelectorAll('.variant-item[id]'));
            if (items.length === 0) return;

            activeObserver = new IntersectionObserver(function (entries) {
               const visible = entries
                  .filter(function (entry) { return entry.isIntersecting; })
                  .sort(function (a, b) { return a.boundingClientRect.top - b.boundingClientRect.top; });

               if (visible.length > 0) {
                  setActiveVariantLink(pane, visible[0].target.id);
               }
            }, {
               rootMargin: '-20% 0px -60% 0px',
               threshold: 0
            });

            items.forEach(function (item) { activeObserver.observe(item); });
         }

         const initialPane = document.querySelector('.category.tab-content > .tab-pane.active');
         bindVariantScrollSpy(initialPane);

         document.querySelectorAll('.menu-category [data-bs-toggle="tab"]').forEach(function (tabBtn) {
            tabBtn.addEventListener('shown.bs.tab', function (event) {
               const targetSelector = event.target.getAttribute('data-bs-target');
               const nextPane = targetSelector ? document.querySelector(targetSelector) : null;
               bindVariantScrollSpy(nextPane);
            });
         });
      })();
   </script>
@endpush
