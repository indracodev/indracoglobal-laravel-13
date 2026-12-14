@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $logoLight = SiteData::mediaUrl($brand->logo_light);
   $logoDark = SiteData::mediaUrl($brand->logo_dark);
   $categoryLabel = $brand->category?->translated('name') ?: __('ui.nav.consumer_products');
   $brandDescription = $brand->translated('description');
@endphp

@section('title', __('ui.products.product_prefix') . ' ' . $brand->name)
@php
   $nonSupressoMetaDesc =
       $brandDescription !== ''
           ? $brandDescription
           : $brand->name . ' — ' . $categoryLabel . ' | ' . SiteData::setting('app_name');
@endphp
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($nonSupressoMetaDesc), 160))

@section('content')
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

   <section class="py-5">
      <div class="container">
         <div
            class="d-flex flex-column row-gap-3 align-items-center flex-md-row justify-content-md-between column-gap-md-5 mb-4">
            @if ($logoLight)
               @if ($brand->store_url)
                  <a href="{{ $brand->store_url }}" target="_blank" rel="noopener noreferrer"
                     aria-label="{{ __('ui.a11y.visit_brand_store', ['name' => $brand->name]) }}"
                     class="d-block order-md-2">
                     <img src="{{ $logoLight }}"
                        @if ($logoDark) data-img-theme-light="{{ $logoLight }}"
                           data-img-theme-dark="{{ $logoDark }}" @endif
                        alt="" class="object-fit-contain" style="max-height: 210px; max-width: 320px;">
                  </a>
               @else
                  <div class="d-block order-md-2">
                     <img src="{{ $logoLight }}"
                        @if ($logoDark) data-img-theme-light="{{ $logoLight }}"
                           data-img-theme-dark="{{ $logoDark }}" @endif
                        alt="Logo {{ $brand->name }}" class="object-fit-contain"
                        style="max-height: 210px; max-width: 320px;">
                  </div>
               @endif
            @endif
            <h1 class="display-5 order-md-1 text-center text-md-start">
               <span class="fw-thin small">{{ $categoryLabel }}</span>
               <br>
               <span class="fw-bold">{{ $brand->name }}</span>
            </h1>
         </div>

         @if ($brandDescription !== '')
            <p class="lead text-body-secondary mb-5 text-center text-md-start" style="max-width: 72ch;">
               {{ $brandDescription }}</p>
         @endif

         @if ($brand->products->isNotEmpty())
            <ul class="list-unstyled product-list text-center d-grid gap-5 mb-5"
               style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
               @foreach ($brand->products as $product)
                  @php
                     $productImg = SiteData::mediaUrl($product->image);
                     $packText = $product->translated('pack_label');
                     if ($packText === '') {
                         $packText = collect([$product->packagingType?->translated('name'), $product->grammage?->label])
                             ->filter()
                             ->implode(' ');
                     }
                  @endphp
                  <li class="product-item">
                     <article class="product-card position-relative">
                        <div class="ratio ratio-1x1">
                           @if ($productImg)
                              <img src="{{ $productImg }}" alt="" loading="lazy" decoding="async"
                                 class="img-slot object-fit-contain bg-body z-1">
                           @endif
                           <img src="{{ asset('assets/images/no-image.png') }}"
                              data-img-theme-light="{{ asset('assets/images/no-image.png') }}"
                              data-img-theme-dark="{{ asset('assets/images/no-image-invert.png') }}" alt=""
                              aria-hidden="true" loading="lazy" decoding="async"
                              class="object-fit-contain top-50 start-50 translate-middle w-50 z-0">
                        </div>
                        <h2 class="fw-bold fs-5 mt-3">{{ $product->translated('name') }}</h2>
                        @if ($packText !== '')
                           <p>{{ $packText }}</p>
                        @endif
                        @if ($product->buy_url)
                           <a href="{{ $product->buy_url }}" target="_blank" rel="noopener noreferrer"
                              class="stretched-link">
                              <span
                                 class="visually-hidden">{{ __('ui.products.buy_item', ['name' => $product->translated('name')]) }}</span>
                           </a>
                        @endif
                     </article>
                  </li>
               @endforeach
            </ul>
         @else
            <div class="text-center text-body-secondary py-5">
               <p class="mb-0">{{ __('ui.products.empty_products', ['brand' => $brand->name]) }}</p>
            </div>
         @endif
      </div><!-- end container -->
   </section>
@endsection
