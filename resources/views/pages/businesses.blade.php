@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('businesses');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.businesses.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      .section-list {
         gap: 3rem 8rem;
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">{{ __('ui.businesses.title') }}</h1>
   <div class="container">

      <section class="py-5">
         <h2 class="display-5 title-2-line">
            {{ __('ui.businesses.export_title') }}
         </h2>
         <p class="lead mb-5">
            {{ __('ui.businesses.export_lead') }}
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article class="d-flex align-items-baseline gap-3 gap-sm-4">
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/exim.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/exim.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/exim-invert.png') }}" alt=""
                        class="object-fit-contain">
                  </div>
                  <ul class="list-unstyled mb-0 vstack row-gap-1">
                     @foreach (__('ui.businesses.export_points') as $point)
                        <li class="d-flex align-items-baseline gap-2">
                           <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                           <span>{{ $point }}</span>
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section class="py-5">
         <h2 class="display-5 title-2-line">
            {{ __('ui.businesses.oem_title') }}
         </h2>
         <p class="lead mb-5">
            {{ __('ui.businesses.oem_lead') }}
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article class="d-flex align-items-baseline gap-3 gap-sm-4">
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/layanan-pengemasan.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/layanan-pengemasan.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/layanan-pengemasan-invert.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <ul class="list-unstyled mb-0 vstack row-gap-1">
                     @foreach (__('ui.businesses.oem_points') as $point)
                        <li class="d-flex align-items-baseline gap-2">
                           <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                           <span>{{ $point }}</span>
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section class="py-5">
         <h2 class="display-5 title-2-line" style="max-width: 12ch">
            {{ __('ui.businesses.distribution_title') }}
         </h2>
         <p class="lead mb-5">
            {{ __('ui.businesses.distribution_lead') }}
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-domestic.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-domestic.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-domestic-invert.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{{ __('ui.businesses.domestic_title') }}</h3>
                  <p>{{ __('ui.businesses.domestic_text') }}</p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-global.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-global.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-global-invert.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{{ __('ui.businesses.international_title') }}</h3>
                  <p>{{ __('ui.businesses.international_text') }}</p>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section class="py-5 mb-5">
         <h2 class="display-5 title-2-line" style="max-width: 10ch">
            {{ __('ui.businesses.online_title') }}
         </h2>
         <p class="lead mb-5">
            {{ __('ui.businesses.online_lead') }}
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-ecommerce.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-ecommerce.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-ecommerce-invert.png') }}"
                        alt="" loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{{ __('ui.businesses.ecommerce_title') }}</h3>
                  <p class="mb-4">{{ __('ui.businesses.ecommerce_text') }}</p>
                  <ul class="olshop-list list-unstyled">
                     @foreach (($siteOfficialStores ?? collect()) as $store)
                        @php
                           $logoLight = SiteData::mediaUrl($store->logo_light);
                           $logoDark = SiteData::mediaUrl($store->logo_dark) ?? $logoLight;
                        @endphp
                        <li>
                           @if ($store->url)
                              <a href="{{ $store->url }}" target="_blank" rel="noopener noreferrer"
                                 class="link-body-emphasis text-decoration-none"
                                 aria-label="{{ __('ui.store.visit_official', ['name' => $store->name]) }}">
                                 @if ($logoLight)
                                    <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                                       data-img-theme-dark="{{ $logoDark }}" alt="" loading="lazy" decoding="async">
                                 @endif
                              </a>
                           @elseif ($logoLight)
                              <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                                 data-img-theme-dark="{{ $logoDark }}" alt="{{ $store->name }}" loading="lazy" decoding="async">
                           @endif
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-marketplace.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-marketplace.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-marketplace-invert.png') }}"
                        alt="" loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{{ __('ui.businesses.marketplace_title') }}</h3>
                  <p class="mb-4">{{ __('ui.businesses.marketplace_text') }}</p>
                  <ul class="olshop-list list-unstyled">
                     @foreach (($siteMarketplaces ?? collect()) as $shop)
                        @php
                           $logoLight = SiteData::mediaUrl($shop->logo_light);
                           $logoDark = SiteData::mediaUrl($shop->logo_dark) ?? $logoLight;
                        @endphp
                        <li>
                           @if ($shop->url)
                              <a href="{{ $shop->url }}" target="_blank" rel="noopener noreferrer"
                                 class="link-body-emphasis text-decoration-none"
                                 aria-label="{{ __('ui.store.visit_marketplace', ['name' => $shop->name]) }}">
                                 @if ($logoLight)
                                    <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                                       data-img-theme-dark="{{ $logoDark }}" alt="" loading="lazy" decoding="async">
                                 @endif
                              </a>
                           @elseif ($logoLight)
                              <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                                 data-img-theme-dark="{{ $logoDark }}" alt="{{ $shop->name }}" loading="lazy" decoding="async">
                           @endif
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
         </ul>
      </section>

   </div><!-- end container -->
@endsection
