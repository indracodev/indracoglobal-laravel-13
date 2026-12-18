@extends('layouts.app')

@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('products');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.products.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
   $secOrderCta = SiteData::pageSection('products', 'order_cta');
   $hideOrderCta = SiteData::isSectionDisabled('products', 'order_cta');
   $indracoStore = SiteData::indracoStore();
   $indracoStoreUrl = SiteData::indracoStoreUrl();
   $indracoStoreName = $indracoStore?->name ?: 'INDRACO Store';
   $indracoStoreLogo =
       SiteData::mediaUrl($indracoStore?->logo_dark) ??
       (SiteData::mediaUrl($indracoStore?->logo_light) ?? asset('assets/images/logo-indracostore-invert.png'));
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      #bannerProducts .carousel-item {
         background-color: #000000;
         background-image: radial-gradient(#323232, #000000);
         background-repeat: no-repeat;
         background-position: center;
         background-size: cover;
      }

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
   <h1 class="visually-hidden">{{ __('ui.products.title') }}</h1>

   @if ($banners->isNotEmpty())
      <div id="bannerProducts" class="carousel slide carousel-fade bg-black" data-bs-ride="carousel" data-bs-touch="false"
         data-bs-theme="light">
         @if ($banners->count() > 1)
            <div class="carousel-indicators">
               @foreach ($banners as $banner)
                  <button type="button" data-bs-target="#bannerProducts" data-bs-slide-to="{{ $loop->index }}"
                     class="{{ $loop->first ? 'active' : '' }}"
                     @if ($loop->first) aria-current="true" @endif
                     aria-label="{{ __('ui.a11y.banner_slide', ['number' => $loop->iteration]) }}"></button>
               @endforeach
            </div>
         @endif
         <div class="carousel-inner">
            @foreach ($banners as $banner)
               @php $bannerImage = SiteData::mediaUrl($banner->image); @endphp
               <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                  <div
                     class="carousel-caption d-flex flex-column row-gap-5 flex-lg-row column-gap-lg-5 align-items-lg-center justify-content-lg-evenly">
                     <div class="banner-img-ratio ratio ratio-1x1 w-100 order-lg-2">
                        <x-image-slot :src="$bannerImage" :alt="$banner->translated('title')" img-class="object-fit-contain"
                           fallback-class="object-fit-contain top-50 start-50 translate-middle w-50" :lazy="false"
                           :invert-only="true" />
                     </div>
                     <div class="text-start order-lg-1">
                        <h2 class="banner-title p-2-clamp fs-1 fw-bold">
                           {{ $banner->translated('title') }}
                        </h2>
                        <hr class="opacity-50 w-50">
                        @if ($banner->translated('description') !== '')
                           <p class="banner-text p-2-clamp lead mb-4">
                              {{ $banner->translated('description') }}
                           </p>
                        @endif
                        @if ($banner->buy_url)
                           <a href="{{ $banner->buy_url }}" target="_blank" rel="noopener noreferrer"
                              class="btn btn-outline rounded-0 px-3">
                              <i class="bi bi-cart-fill me-2" aria-hidden="true"></i>
                              <span>{{ __('ui.common.buy_now') }}</span>
                           </a>
                        @endif
                     </div>
                  </div>
               </div>
            @endforeach
         </div>
         @if ($banners->count() > 1)
            <button class="carousel-control carousel-control-prev" type="button" data-bs-target="#bannerProducts"
               data-bs-slide="prev">
               <span class="carousel-control-prev-icon" aria-hidden="true"></span>
               <span class="visually-hidden">{{ __('ui.common.previous') }}</span>
            </button>
            <button class="carousel-control carousel-control-next" type="button" data-bs-target="#bannerProducts"
               data-bs-slide="next">
               <span class="carousel-control-next-icon" aria-hidden="true"></span>
               <span class="visually-hidden">{{ __('ui.common.next') }}</span>
            </button>
         @endif
      </div>
   @endif

   <section class="py-5" aria-labelledby="brands">
      <div class="container py-5">
         <x-our-products />
      </div><!-- end container -->
   </section>

   @unless ($hideOrderCta)
   <section class="text-center py-5 text-light" style="background-color: var(--indraco-color-secondary);">
      <div class="container-fluid py-5">
         <h2 class="fs-3 fw-bold mb-5">
            {!! RichText::inline($secOrderCta?->translated('title') ?: __('ui.products.order_heading')) !!}
         </h2>
         <div>{!! RichText::inline($secOrderCta?->translated('subtitle') ?: __('ui.products.indraco_store_label')) !!}</div>
         @if ($indracoStoreUrl)
            <a href="{{ $indracoStoreUrl }}" target="_blank" rel="noopener noreferrer"
               class="link-body-emphasis text-decoration-none"
               aria-label="{{ __('ui.store.visit_official', ['name' => $indracoStoreName]) }}">
               <img src="{{ $indracoStoreLogo }}" alt="" loading="lazy" decoding="async" class="w-100 h-auto"
                  style="max-width: 360px;">
            </a>
         @else
            <img src="{{ $indracoStoreLogo }}" alt="Logo {{ $indracoStoreName }}" loading="lazy" decoding="async"
               class="w-100 h-auto" style="max-width: 360px;">
         @endif
         <div class="mt-5 mb-3">
            {!! RichText::inline($secOrderCta?->translated('body') ? RichText::plainText($secOrderCta->translated('body')) : __('ui.products.also_available')) !!}
         </div>
         <ul class="list-unstyled olshop-list justify-content-center column-gap-xl-5">
            @foreach ($siteMarketplaces ?? collect() as $shop)
               @php $logoInvert = SiteData::mediaUrl($shop->logo_dark) ?? SiteData::mediaUrl($shop->logo_light); @endphp
               <li>
                  @if ($shop->url)
                     <a href="{{ $shop->url }}" target="_blank" rel="noopener noreferrer"
                        class="link-body-emphasis text-decoration-none"
                        aria-label="{{ __('ui.store.visit_marketplace', ['name' => $shop->name]) }}">
                        @if ($logoInvert)
                           <img src="{{ $logoInvert }}" alt="" loading="lazy" decoding="async">
                        @endif
                     </a>
                  @elseif ($logoInvert)
                     <span class="d-inline-flex align-items-center">
                        <img src="{{ $logoInvert }}" alt="Logo {{ $shop->name }}" loading="lazy" decoding="async">
                     </span>
                  @endif
               </li>
            @endforeach
         </ul>
      </div><!-- end container -->
   </section>
   @endunless
@endsection
