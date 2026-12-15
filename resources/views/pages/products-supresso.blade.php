@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $brandLogoLight = SiteData::mediaUrl($brand->logo_light) ?? asset('assets/images/logo-supresso.png');
   $brandLogoDark = SiteData::mediaUrl($brand->logo_dark);
   $isIndonesian = app()->getLocale() === 'id';
   $englishCollectionSlugs = ['single-origin', 'gourmet', 'world-blend', 'the-collection'];
@endphp

@section('title', __('ui.products.brand_prefix') . ' ' . $brand->name)
@php
   $supressoMetaDesc = $brand->translated('description') ?: ($brand->name . ' — ' . __('ui.seo.default_description'));
@endphp
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($supressoMetaDesc), 160))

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
   <h1 class="visually-hidden">{{ __('ui.products.product_prefix') }} {{ $brand->name }}</h1>

   <!-- breadcrumb halaman -->
   <nav aria-label="{{ __('ui.common.breadcrumb_label') }}" class="container py-3 mb-5 small">
      <ol class="breadcrumb mb-0">
         <li class="breadcrumb-item">
            <a href="{{ route('products.index') }}"
               class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
               {{ __('ui.products.title') }}
            </a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">
            {{ $brand->name }}
         </li>
      </ol>
   </nav>

   <div class="text-center container mb-5">
      @if ($brand->store_url)
         <a href="{{ $brand->store_url }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
            <img src="{{ $brandLogoLight }}"
               @if ($brandLogoDark)
                  data-img-theme-light="{{ $brandLogoLight }}"
                  data-img-theme-dark="{{ $brandLogoDark }}"
               @endif
               alt="{{ __('ui.a11y.brand_logo_visit', ['name' => $brand->name]) }}" decoding="async"
               class="img-fluid mb-3" style="max-width: 210px;">
         </a>
      @else
         <img src="{{ $brandLogoLight }}"
            @if ($brandLogoDark)
               data-img-theme-light="{{ $brandLogoLight }}"
               data-img-theme-dark="{{ $brandLogoDark }}"
            @endif
            alt="Logo {{ $brand->name }}" decoding="async" class="img-fluid mb-3" style="max-width: 210px;">
      @endif
      @if ($brand->translated('description') !== '')
         <p class="lead">{{ $brand->translated('description') }}</p>
      @endif
   </div>

   @if ($brand->collections->isNotEmpty())
      <div class="overflow-auto">
         <div class="d-flex">
            <div class="menu-category nav nav-tabs flex-nowrap text-nowrap mx-auto border-0" role="tablist"
               aria-label="{{ __('ui.a11y.brand_categories', ['name' => $brand->name]) }}">
               @foreach ($brand->collections as $collection)
                  <button type="button" id="tab-{{ $collection->slug }}" role="tab"
                     @if ($isIndonesian && in_array($collection->slug, $englishCollectionSlugs, true)) lang="en" @endif
                     class="menu-category-item nav-link link-body-emphasis link-opacity-50-hover text-capitalize border-0 {{ $loop->first ? 'active' : '' }}"
                     data-bs-toggle="tab" data-bs-target="#brand-category-{{ $collection->slug }}"
                     aria-controls="brand-category-{{ $collection->slug }}"
                     aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                     {{ $collection->translated('name') }}
                  </button>
               @endforeach
            </div>
         </div>
      </div>

      <div class="category tab-content">
         @foreach ($brand->collections as $collection)
            <div class="category-item tab-pane fade {{ $loop->first ? 'show active' : '' }}"
               id="brand-category-{{ $collection->slug }}" role="tabpanel"
               aria-labelledby="tab-{{ $collection->slug }}" tabindex="0">
               <h2 class="visually-hidden">{{ __('ui.products.category_prefix') }} {{ $collection->translated('name') }}</h2>

               @if ($collection->variants->isNotEmpty())
                  <header id="nav-variant-{{ $collection->slug }}"
                     class="header-tab-pane sticky-top overflow-auto bg-body-secondary">
                     <ol class="menu-variant list-unstyled d-flex gap-4 p-4 mb-0 justify-content-lg-center column-gap-xxl-5">
                        @foreach ($collection->variants as $variant)
                           @php
                              $variantAnchor = 'variant-' . $collection->slug . '-' . $variant->slug;
                              $variantColor = $variant->safeColorHex();
                              $circleImg = SiteData::mediaUrl($variant->circle_image)
                                 ?? SiteData::mediaUrl($variant->products->first()?->image);
                           @endphp
                           <li class="menu-variant-item">
                              <a href="#{{ $variantAnchor }}" class="text-decoration-none">
                                 <figure class="figure mb-0">
                                    <div class="figure-img ratio ratio-1x1 rounded-circle mx-auto"
                                       style="background-color: {{ $variantColor }};">
                                       @if ($circleImg)
                                          <img src="{{ $circleImg }}" alt="" loading="lazy" decoding="async"
                                             class="img-slot z-1">
                                       @endif
                                       <img src="{{ asset('assets/images/no-image.png') }}"
                                          data-img-theme-light="{{ asset('assets/images/no-image.png') }}"
                                          data-img-theme-dark="{{ asset('assets/images/no-image-invert.png') }}"
                                          alt="" aria-hidden="true" loading="lazy" decoding="async"
                                          class="object-fit-contain p-3 z-0">
                                    </div>
                                    <figcaption class="figure-caption text-capitalize text-center">
                                       <small class="small">{{ $variant->translated('name') }}</small>
                                    </figcaption>
                                 </figure>
                              </a>
                           </li>
                        @endforeach
                     </ol>
                  </header>

                  <ul class="variant-list list-unstyled pb-5">
                     @foreach ($collection->variants as $variant)
                        @php
                           $variantAnchor = 'variant-' . $collection->slug . '-' . $variant->slug;
                           $variantColor = $variant->safeColorHex();
                           $mapImage = SiteData::mediaUrl($variant->map_image);
                           $description = $variant->translated('description');
                           $tasteNotes = $variant->translated('taste_notes');
                           $acidityLabel = $variant->translated('acidity_label');
                           $bodyLabel = $variant->translated('body_label');
                           $ingredient = $variant->translated('ingredient');
                           $hasProfileMeta = $acidityLabel !== ''
                              || $variant->acidity_score !== null
                              || $bodyLabel !== ''
                              || $variant->body_score !== null
                              || ! empty($variant->roast_level)
                              || $ingredient !== '';
                        @endphp
                        <li class="variant-item" id="{{ $variantAnchor }}">
                           <header class="variant-header overflow-hidden text-white position-relative"
                              style="background-color: {{ $variantColor }};">
                              <div class="container">
                                 <div class="row align-items-lg-end">
                                    @if ($mapImage)
                                       <div class="col-12">
                                          <img src="{{ $mapImage }}" alt="" loading="lazy" aria-hidden="true"
                                             class="map-img w-100 h-auto">
                                       </div>
                                    @endif
                                    <div class="col-12 col-lg-5">
                                       <h3 class="product-title display-5 fw-bold text-capitalize">
                                          {{ $variant->translated('name') }}
                                       </h3>
                                       @if ($description !== '')
                                          <p class="product-description">{{ $description }}</p>
                                       @endif
                                       @if ($tasteNotes !== '')
                                          <p class="product-taste text-capitalize">{{ $tasteNotes }}</p>
                                       @endif
                                    </div>
                                    @if ($hasProfileMeta)
                                       <div class="col-12 col-lg-auto ms-lg-auto">
                                          @if ($acidityLabel !== '' || $variant->acidity_score !== null)
                                             <p class="product-acidity text-capitalize">
                                                @if ($acidityLabel !== '')
                                                   <span>{{ $acidityLabel }}</span>
                                                @endif
                                                @if ($variant->acidity_score !== null)
                                                   <br>
                                                   <span aria-label="{{ __('ui.products.out_of_five', ['score' => $variant->acidity_score]) }}">
                                                      {{ SiteData::ratingDots((float) $variant->acidity_score) }}
                                                   </span>
                                                @endif
                                             </p>
                                          @endif
                                          @if ($bodyLabel !== '' || $variant->body_score !== null)
                                             <p class="product-viscosity text-capitalize">
                                                @if ($bodyLabel !== '')
                                                   <span>{{ $bodyLabel }}</span>
                                                @endif
                                                @if ($variant->body_score !== null)
                                                   <br>
                                                   <span aria-label="{{ __('ui.products.out_of_five', ['score' => $variant->body_score]) }}">
                                                      {{ SiteData::ratingDots((float) $variant->body_score) }}
                                                   </span>
                                                @endif
                                             </p>
                                          @endif
                                          @if (! empty($variant->roast_level))
                                             <p class="product-process text-uppercase" lang="en">{{ $variant->roast_level }}</p>
                                          @endif
                                          @if ($ingredient !== '')
                                             <p class="product-ingredient text-capitalize">{{ $ingredient }}</p>
                                          @endif
                                       </div>
                                    @endif
                                 </div>
                              </div>
                           </header>

                           @if ($variant->products->isNotEmpty())
                              <div class="variant-body container">
                                 <ul
                                    class="product-list list-unstyled row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 py-4 g-3">
                                    @foreach ($variant->products as $product)
                                       @php
                                          $productImg = SiteData::mediaUrl($product->image);
                                          $packText = $product->translated('pack_label');
                                          if ($packText === '') {
                                             $packText = collect([
                                                $product->packagingType?->translated('name'),
                                                $product->grammage?->label,
                                             ])->filter()->implode(' ');
                                          }
                                       @endphp
                                       <li class="product-item col">
                                          <article class="card border-0 bg-body-tertiary h-100 position-relative">
                                             <div class="card-header p-0 bg-transparent border-0 rounded-0">
                                                <div class="card-img ratio ratio-1x1">
                                                   @if ($productImg)
                                                      <img src="{{ $productImg }}" alt="" loading="lazy"
                                                         decoding="async" class="img-slot z-1">
                                                   @endif
                                                   <img src="{{ asset('assets/images/no-image.png') }}"
                                                      data-img-theme-light="{{ asset('assets/images/no-image.png') }}"
                                                      data-img-theme-dark="{{ asset('assets/images/no-image-invert.png') }}"
                                                      alt="" aria-hidden="true" loading="lazy" decoding="async"
                                                      class="object-fit-contain p-5 z-0">
                                                </div>
                                             </div>
                                             <div class="card-body text-center">
                                                <h4 class="card-title fs-6 fw-bold text-capitalize mb-0">
                                                   {{ $product->translated('name') }}
                                                </h4>
                                                @if ($packText !== '')
                                                   <p class="card-text small mb-0">{{ $packText }}</p>
                                                @endif
                                             </div>
                                             @if ($product->buy_url)
                                                <a href="{{ $product->buy_url }}" target="_blank" rel="noopener noreferrer"
                                                   class="stretched-link">
                                                   <span class="visually-hidden">{{ __('ui.products.buy_item', ['name' => $product->translated('name')]) }}</span>
                                                </a>
                                             @endif
                                          </article>
                                       </li>
                                    @endforeach
                                 </ul>
                              </div>
                           @endif
                        </li>
                     @endforeach
                  </ul>
               @else
                  <div class="container py-5 text-center text-body-secondary">
                     <p class="mb-0">{{ __('ui.products.empty_variants', ['collection' => $collection->translated('name')]) }}</p>
                  </div>
               @endif
            </div>
         @endforeach
      </div>
   @endif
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

         function scrollToTarget(target, pane) {
            if (!target) return;
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
            if (pane && target.id) {
               setActiveVariantLink(pane, target.id);
            }
         }

         function activateHashTarget() {
            const rawHash = window.location.hash ? window.location.hash.slice(1) : '';
            if (!rawHash) return;

            let targetId = rawHash;
            try {
               targetId = decodeURIComponent(rawHash);
            } catch (_) {
               // Gunakan hash mentah bila encoding tidak valid
            }

            const target = document.getElementById(targetId);
            if (!target) return;

            const pane = target.closest('.category.tab-content > .tab-pane');
            if (!pane) {
               scrollToTarget(target, null);
               return;
            }

            if (pane.classList.contains('active')) {
               scrollToTarget(target, pane);
               return;
            }

            const tabBtn = pane.id
               ? document.querySelector('.menu-category [data-bs-toggle="tab"][data-bs-target="#' + CSS.escape(pane.id) + '"]')
               : null;

            if (tabBtn && typeof window.bootstrap !== 'undefined') {
               tabBtn.addEventListener('shown.bs.tab', function () {
                  window.requestAnimationFrame(function () {
                     scrollToTarget(target, pane);
                  });
               }, { once: true });
               window.bootstrap.Tab.getOrCreateInstance(tabBtn).show();
            } else {
               scrollToTarget(target, pane);
            }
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

         activateHashTarget();
         window.addEventListener('hashchange', activateHashTarget);
      })();
   </script>
@endpush
