@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('foodservice');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.nav.foodservice');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@section('content')
   <h1 class="visually-hidden">{{ __('ui.nav.foodservice') }}</h1>
   <div class="container">

      @forelse ($items as $item)
         @php $itemImage = SiteData::mediaUrl($item->image); @endphp
         <section id="{{ $item->slug }}" class="py-5 {{ $loop->last ? 'mb-5' : '' }}"
            aria-labelledby="foodservice-{{ $item->slug }}-title">
            @if ($itemImage)
               <div class="row g-4 align-items-center">
                  <div class="col-12 col-md-4 col-lg-3">
                     <div class="ratio ratio-4x3 rounded-3 overflow-hidden bg-body-tertiary">
                        <x-image-slot :src="$itemImage" :alt="$item->translated('name')" img-class="w-100 h-100 object-fit-cover"
                           fallback-class="object-fit-contain top-50 start-50 translate-middle w-50" />
                     </div>
                  </div>
                  <div class="col-12 col-md-8 col-lg-9">
                     <h2 id="foodservice-{{ $item->slug }}-title" class="display-5 fw-bold">
                        {{ $item->translated('name') }}
                     </h2>
                     @if ($item->translated('description') !== '')
                        <p class="lead mb-0">
                           {{ $item->translated('description') }}
                        </p>
                     @endif
                  </div>
               </div>
            @else
               <h2 id="foodservice-{{ $item->slug }}-title" class="display-5 fw-bold">
                  {{ $item->translated('name') }}
               </h2>
               @if ($item->translated('description') !== '')
                  <p class="lead mb-0">
                     {{ $item->translated('description') }}
                  </p>
               @endif
            @endif
         </section>

         @if (! $loop->last)
            <hr class="my-5">
         @endif
      @empty
         <div class="py-5 text-center text-body-secondary">
            <p class="mb-0">{{ __('ui.products.empty_foodservice') }}</p>
         </div>
      @endforelse

   </div><!-- end container -->
@endsection
