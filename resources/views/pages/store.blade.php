@extends('layouts.app')

@use('App\Support\SiteData')

@section('title', 'Toko Daring')

@push('styles')
   <style>
      @media (min-width: 1200px) {
         .marketplace-item article img {
            padding: 4.5rem 3rem !important;
         }
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Toko Daring</h1>
   <div class="container">

      <section class="py-5">
         <h2 class="fs-2 fw-bold mb-3">Gerai Resmi</h2>
         <ul id="official-store-list" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            @foreach (($siteOfficialStores ?? collect()) as $store)
               @php
                  $logoLight = SiteData::mediaUrl($store->logo_light);
                  $logoDark = SiteData::mediaUrl($store->logo_dark) ?? $logoLight;
               @endphp
               <li class="col">
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        @if ($logoLight)
                           <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                              data-img-theme-dark="{{ $logoDark }}" alt=""
                              class="w-100 h-100 object-fit-contain p-5">
                        @endif
                     </div>
                     <a href="{{ $store->url ?: '#' }}" class="stretched-link" target="_blank"
                        rel="noopener noreferrer">
                        <span class="visually-hidden">Tautan ke gerai resmi {{ $store->name }}</span>
                     </a>
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul><!-- end row -->
      </section>

      <hr class="my-5">

      <section class="py-5 mb-5">
         <h2 class="fs-2 fw-bold mb-3">Lokapasar</h2>
         <ul id="marketplace-list" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            @foreach (($siteMarketplaces ?? collect()) as $shop)
               @php
                  $logoLight = SiteData::mediaUrl($shop->logo_light);
                  $logoDark = SiteData::mediaUrl($shop->logo_dark) ?? $logoLight;
               @endphp
               <li class="col marketplace-item">
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        @if ($logoLight)
                           <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                              data-img-theme-dark="{{ $logoDark }}" alt="" loading="lazy" decoding="async"
                              class="w-100 h-100 object-fit-contain p-5">
                        @endif
                     </div>
                     <a href="{{ $shop->url ?: '#' }}" class="stretched-link" target="_blank"
                        rel="noopener noreferrer">
                        <span class="visually-hidden">Tautan ke lokapasar {{ $shop->name }}</span>
                     </a>
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul><!-- end row -->
      </section>

   </div><!-- end container -->
@endsection
