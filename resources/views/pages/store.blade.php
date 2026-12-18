@extends('layouts.app')

@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('store');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.store.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
   $secOfficial = SiteData::pageSection('store', 'official_stores');
   $hideOfficial = SiteData::isSectionDisabled('store', 'official_stores');
   $secMarketplace = SiteData::pageSection('store', 'marketplaces');
   $hideMarketplace = SiteData::isSectionDisabled('store', 'marketplaces');
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      .store-item article img {
         width: auto;
         height: auto;
         top: 50%;
         left: 50%;
         transform: translate(-50%, -50%);
         max-height: 50px;
         max-width: 300px;
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">{{ __('ui.store.title') }}</h1>
   <div class="container">

      @unless ($hideOfficial)
      <section class="py-5">
         <h2 class="fs-2 fw-bold mb-3">{!! RichText::inline($secOfficial?->translated('title') ?: __('ui.nav.official_store')) !!}</h2>
         <ul id="official-store-list" class="store-list list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            @foreach ($siteOfficialStores ?? collect() as $store)
               @php
                  $logoLight = SiteData::mediaUrl($store->logo_light);
                  $logoDark = SiteData::mediaUrl($store->logo_dark) ?? $logoLight;
               @endphp
               <li class="col store-item">
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        @if ($logoLight)
                           <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                              data-img-theme-dark="{{ $logoDark }}" alt="{{ $store->url ? '' : $store->name }}"
                              loading="lazy" decoding="async" class="object-fit-contain">
                        @endif
                     </div>
                     @if ($store->url)
                        <a href="{{ $store->url }}" class="stretched-link" target="_blank" rel="noopener noreferrer">
                           <span
                              class="visually-hidden">{{ __('ui.store.visit_official', ['name' => $store->name]) }}</span>
                        </a>
                     @endif
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul><!-- end row -->
      </section>
      @endunless

      @if (! $hideOfficial && ! $hideMarketplace)
      <hr class="my-5">
      @endif

      @unless ($hideMarketplace)
      <section class="py-5 mb-5">
         <h2 class="fs-2 fw-bold mb-3">{!! RichText::inline($secMarketplace?->translated('title') ?: __('ui.nav.marketplace')) !!}</h2>
         <ul id="marketplace-list" class="store-list list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            @foreach ($siteMarketplaces ?? collect() as $shop)
               @php
                  $logoLight = SiteData::mediaUrl($shop->logo_light);
                  $logoDark = SiteData::mediaUrl($shop->logo_dark) ?? $logoLight;
               @endphp
               <li class="col store-item">
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        @if ($logoLight)
                           <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                              data-img-theme-dark="{{ $logoDark }}" alt="{{ $shop->url ? '' : $shop->name }}"
                              loading="lazy" decoding="async" class="object-fit-contain">
                        @endif
                     </div>
                     @if ($shop->url)
                        <a href="{{ $shop->url }}" class="stretched-link" target="_blank" rel="noopener noreferrer">
                           <span
                              class="visually-hidden">{{ __('ui.store.visit_marketplace', ['name' => $shop->name]) }}</span>
                        </a>
                     @endif
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul><!-- end row -->
      </section>
      @endunless

   </div><!-- end container -->
@endsection
