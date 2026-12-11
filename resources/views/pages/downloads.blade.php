@extends('layouts.app')

@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('downloads');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.downloads.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      #download-list article {
         display: grid;
         grid-template-columns: repeat(2, 1fr);
         gap: 1rem;
         align-items: center;
      }

      @media (min-width: 768px) {
         #download-list article {
            gap: 1.5rem;
         }
      }
   </style>
@endpush

@section('content')
   <section class="py-5 mb-5">
      <h1 class="visually-hidden">{{ __('ui.downloads.title') }}</h1>

      <div class="container">
         <ul id="download-list" class="list-unstyled row row-cols-1 row-cols-lg-2 row-gap-5 gx-xl-5">
            @forelse ($downloads as $brochure)
               <li class="col">
                  <article>
                     <div class="ratio ratio-1x1 bg-body-tertiary">
                        @if ($brochure->cover_image)
                           <img src="{{ SiteData::mediaUrl($brochure->cover_image) }}" alt="{{ $brochure->title }}"
                              loading="lazy" decoding="async" class="object-fit-contain">
                        @else
                           <img src="{{ asset('template/assets/images/no-image.png') }}"
                              data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                              data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}" alt=""
                              aria-hidden="true" loading="lazy" decoding="async" class="object-fit-contain p-5">
                        @endif
                     </div>
                     <div>
                        <h2 class="fs-4 fw-bold">{{ $brochure->title }}</h2>
                        <p>{{ $brochure->translated('subtitle') }}</p>
                        @if ($brochure->file_path)
                           <a href="{{ route('downloads.file', $brochure) }}"
                              class="btn btn-outline rounded-0 w-100 w-lg-auto px-4">
                              <i class="bi bi-download me-2" aria-hidden="true"></i> {{ __('ui.common.download') }}
                           </a>
                        @else
                           <button type="button" class="btn btn-outline rounded-0 w-100 w-lg-auto px-4" disabled>
                              <i class="bi bi-download me-2" aria-hidden="true"></i> {{ __('ui.common.coming_soon') }}
                           </button>
                        @endif
                     </div>
                  </article>
               </li><!-- end col -->
            @empty
               <li class="col-12 text-center text-body-secondary py-5">{{ __('ui.downloads.empty') }}</li>
            @endforelse
         </ul>
      </div><!-- end container -->
   </section>
@endsection
