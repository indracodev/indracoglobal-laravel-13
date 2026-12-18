@extends('layouts.app')

@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('businesses');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.businesses.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';

   $secExport = SiteData::pageSection('businesses', 'export');
   $hideExport = SiteData::isSectionDisabled('businesses', 'export');
   $secOem = SiteData::pageSection('businesses', 'oem');
   $hideOem = SiteData::isSectionDisabled('businesses', 'oem');
   $secDistribution = SiteData::pageSection('businesses', 'distribution');
   $hideDistribution = SiteData::isSectionDisabled('businesses', 'distribution');
   $secDomestic = SiteData::pageSection('businesses', 'distribution_domestic');
   $hideDomestic = SiteData::isSectionDisabled('businesses', 'distribution_domestic');
   $secInternational = SiteData::pageSection('businesses', 'distribution_international');
   $hideInternational = SiteData::isSectionDisabled('businesses', 'distribution_international');
   $secOnline = SiteData::pageSection('businesses', 'online');
   $hideOnline = SiteData::isSectionDisabled('businesses', 'online');
   $secEcommerce = SiteData::pageSection('businesses', 'online_ecommerce');
   $hideEcommerce = SiteData::isSectionDisabled('businesses', 'online_ecommerce');
   $secMarketplace = SiteData::pageSection('businesses', 'online_marketplace');
   $hideMarketplace = SiteData::isSectionDisabled('businesses', 'online_marketplace');

   $exportLight = SiteData::mediaUrl($secExport?->image_light) ?? asset('assets/images/exim.png');
   $exportDark = SiteData::mediaUrl($secExport?->image_dark) ?? asset('assets/images/exim-invert.png');
   $oemLight = SiteData::mediaUrl($secOem?->image_light) ?? asset('assets/images/layanan-pengemasan.png');
   $oemDark = SiteData::mediaUrl($secOem?->image_dark) ?? asset('assets/images/layanan-pengemasan-invert.png');
   $domesticLight = SiteData::mediaUrl($secDomestic?->image_light) ?? asset('assets/images/businesses-domestic.png');
   $domesticDark =
       SiteData::mediaUrl($secDomestic?->image_dark) ?? asset('assets/images/businesses-domestic-invert.png');
   $intlLight = SiteData::mediaUrl($secInternational?->image_light) ?? asset('assets/images/businesses-global.png');
   $intlDark =
       SiteData::mediaUrl($secInternational?->image_dark) ?? asset('assets/images/businesses-global-invert.png');
   $ecomLight = SiteData::mediaUrl($secEcommerce?->image_light) ?? asset('assets/images/businesses-ecommerce.png');
   $ecomDark = SiteData::mediaUrl($secEcommerce?->image_dark) ?? asset('assets/images/businesses-ecommerce-invert.png');
   $marketLight =
       SiteData::mediaUrl($secMarketplace?->image_light) ?? asset('assets/images/businesses-marketplace.png');
   $marketDark =
       SiteData::mediaUrl($secMarketplace?->image_dark) ?? asset('assets/images/businesses-marketplace-invert.png');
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
   <h1 class="visually-hidden">{{ $pageTitle }}</h1>
   <div class="container">

      @unless ($hideExport)
      <section class="py-5">
         <h2 class="display-5 fw-bold lh-sm">
            {!! RichText::inline($secExport?->translated('title') ?: __('ui.businesses.export_title')) !!}
         </h2>
         <p class="lead mb-5">
            {!! RichText::inline($secExport?->translated('subtitle') ?: __('ui.businesses.export_lead')) !!}
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article class="d-flex align-items-start gap-3 gap-sm-4">
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ $exportLight }}" data-img-theme-light="{{ $exportLight }}"
                        data-img-theme-dark="{{ $exportDark }}" alt="" class="object-fit-contain">
                  </div>
                  @if ($secExport?->translated('body'))
                     <div class="rich-content rich-bullet-list">
                        {!! RichText::block($secExport->translated('body')) !!}
                     </div>
                  @else
                     <ul class="list-unstyled mb-0 vstack row-gap-1">
                        @foreach (__('ui.businesses.export_points') as $point)
                           <li class="d-flex align-items-baseline gap-2">
                              <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                              <span>{{ $point }}</span>
                           </li>
                        @endforeach
                     </ul>
                  @endif
               </article>
            </li>
         </ul>
      </section>
      @endunless

      @unless ($hideOem)
      @unless ($hideExport)
      <hr class="my-5">
      @endunless

      <section class="py-5">
         <h2 class="display-5 fw-bold lh-sm">
            {!! RichText::inline($secOem?->translated('title') ?: __('ui.businesses.oem_title')) !!}
         </h2>
         <p class="lead mb-5">
            {!! RichText::inline($secOem?->translated('subtitle') ?: __('ui.businesses.oem_lead')) !!}
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article class="d-flex align-items-start gap-3 gap-sm-4">
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ $oemLight }}" data-img-theme-light="{{ $oemLight }}"
                        data-img-theme-dark="{{ $oemDark }}" alt="" loading="lazy" decoding="async"
                        class="object-fit-contain">
                  </div>
                  @if ($secOem?->translated('body'))
                     <div class="rich-content rich-bullet-list">
                        {!! RichText::block($secOem->translated('body')) !!}
                     </div>
                  @else
                     <ul class="list-unstyled mb-0 vstack row-gap-1">
                        @foreach (__('ui.businesses.oem_points') as $point)
                           <li class="d-flex align-items-baseline gap-2">
                              <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                              <span>{{ $point }}</span>
                           </li>
                        @endforeach
                     </ul>
                  @endif
               </article>
            </li>
         </ul>
      </section>
      @endunless

      @if (! $hideDistribution && (! $hideDomestic || ! $hideInternational))
      <hr class="my-5">

      <section class="py-5">
         <h2 class="display-5 fw-bold lh-sm">
            {!! RichText::inline($secDistribution?->translated('title') ?: __('ui.businesses.distribution_title')) !!}
         </h2>
         <p class="lead mb-5">
            {!! RichText::inline($secDistribution?->translated('subtitle') ?: __('ui.businesses.distribution_lead')) !!}
         </p>
         <ul class="list-unstyled section-list">
            @unless ($hideDomestic)
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ $domesticLight }}" data-img-theme-light="{{ $domesticLight }}"
                        data-img-theme-dark="{{ $domesticDark }}" alt="" loading="lazy" decoding="async"
                        class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{!! RichText::inline($secDomestic?->translated('title') ?: __('ui.businesses.domestic_title')) !!}</h3>
                  <div class="rich-content">{!! RichText::block($secDomestic?->translated('body') ?: __('ui.businesses.domestic_text')) !!}</div>
               </article>
            </li>
            @endunless
            @unless ($hideInternational)
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ $intlLight }}" data-img-theme-light="{{ $intlLight }}"
                        data-img-theme-dark="{{ $intlDark }}" alt="" loading="lazy" decoding="async"
                        class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{!! RichText::inline($secInternational?->translated('title') ?: __('ui.businesses.international_title')) !!}</h3>
                  <div class="rich-content">{!! RichText::block($secInternational?->translated('body') ?: __('ui.businesses.international_text')) !!}</div>
               </article>
            </li>
            @endunless
         </ul>
      </section>
      @endif

      @if (! $hideOnline && (! $hideEcommerce || ! $hideMarketplace))
      <hr class="my-5">

      <section class="py-5 mb-5">
         <h2 class="display-5 fw-bold lh-sm">
            {!! RichText::inline($secOnline?->translated('title') ?: __('ui.businesses.online_title')) !!}
         </h2>
         <p class="lead mb-5">
            {!! RichText::inline($secOnline?->translated('subtitle') ?: __('ui.businesses.online_lead')) !!}
         </p>
         <ul class="list-unstyled section-list">
            @unless ($hideEcommerce)
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ $ecomLight }}" data-img-theme-light="{{ $ecomLight }}"
                        data-img-theme-dark="{{ $ecomDark }}" alt="" loading="lazy" decoding="async"
                        class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{!! RichText::inline($secEcommerce?->translated('title') ?: __('ui.businesses.ecommerce_title')) !!}</h3>
                  <div class="mb-4 rich-content">{!! RichText::block($secEcommerce?->translated('body') ?: __('ui.businesses.ecommerce_text')) !!}</div>
                  <ul class="olshop-list list-unstyled">
                     @foreach ($siteOfficialStores ?? collect() as $store)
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
                                       data-img-theme-dark="{{ $logoDark }}" alt="" loading="lazy"
                                       decoding="async">
                                 @endif
                              </a>
                           @elseif ($logoLight)
                              <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                                 data-img-theme-dark="{{ $logoDark }}" alt="{{ $store->name }}" loading="lazy"
                                 decoding="async">
                           @endif
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
            @endunless
            @unless ($hideMarketplace)
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ $marketLight }}" data-img-theme-light="{{ $marketLight }}"
                        data-img-theme-dark="{{ $marketDark }}" alt="" loading="lazy" decoding="async"
                        class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">{!! RichText::inline($secMarketplace?->translated('title') ?: __('ui.businesses.marketplace_title')) !!}</h3>
                  <div class="mb-4 rich-content">{!! RichText::block($secMarketplace?->translated('body') ?: __('ui.businesses.marketplace_text')) !!}</div>
                  <ul class="olshop-list list-unstyled">
                     @foreach ($siteMarketplaces ?? collect() as $shop)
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
                                       data-img-theme-dark="{{ $logoDark }}" alt="" loading="lazy"
                                       decoding="async">
                                 @endif
                              </a>
                           @elseif ($logoLight)
                              <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                                 data-img-theme-dark="{{ $logoDark }}" alt="{{ $shop->name }}" loading="lazy"
                                 decoding="async">
                           @endif
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
            @endunless
         </ul>
      </section>
      @endif

   </div><!-- end container -->
@endsection
