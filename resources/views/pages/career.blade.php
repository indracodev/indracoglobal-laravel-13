@extends('layouts.app')

@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('career');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.career.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
   $secHero = SiteData::pageSection('career', 'hero');
   $hideHero = SiteData::isSectionDisabled('career', 'hero');
   $hasStages = SiteData::hasPageSectionsWithPrefix('career', 'stage_');
   $secStages = SiteData::pageSectionsByPrefix('career', 'stage_');
   $secPortalsHeader = SiteData::pageSection('career', 'portals_header');
   $hidePortalsHeader = SiteData::isSectionDisabled('career', 'portals_header');
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      #job-list>* {
         flex: 1 1 320px;
         max-width: 400px;
      }

      #recruitment-stage img {
         margin: auto;
         max-width: 80px;
         margin-bottom: 1rem;
      }
   </style>
@endpush

@section('content')
   <section>
      <div class="container">

         @unless ($hideHero)
         <div class="hero-banner text-dark mb-3" style="background-color: #f3f6f6">
            <div class="row g-0 row-cols-1 row-cols-lg-2 align-items-lg-center">
               <div class="col">
                  <div class="p-4 p-xl-5">
                     <h1 class="fw-bold display-6">{!! RichText::inline($secHero?->translated('title') ?: __('ui.career.hero_heading')) !!}</h1>
                     <p class="lead m-0">{!! RichText::inline($secHero?->translated('subtitle') ?: __('ui.career.hero_lead')) !!}</p>
                  </div>
               </div><!-- end col -->
               <div class="col">
                  <img src="{{ SiteData::mediaUrl($secHero?->image_light) ?? asset('assets/images/banner-karir.png') }}" alt="" class="img-fluid">
               </div><!-- end col -->
            </div><!-- end row -->
         </div>

         <div class="mb-5 rich-content">
            {!! RichText::block($secHero?->translated('body') ?: __('ui.career.intro')) !!}
         </div>
         @else
            <h1 class="visually-hidden">{{ $pageTitle }}</h1>
         @endunless

         @if (! $hasStages || $secStages->isNotEmpty())
         <ul id="recruitment-stage"
            class="list-unstyled mb-5 row row-gap-5 row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 text-center align-items-baseline">
            @if ($hasStages)
               @foreach ($secStages as $stage)
                  @php
                     $stageNumber = $loop->iteration;
                     $stageLight = SiteData::mediaUrl($stage->image_light) ?? asset('assets/images/career-stage-'.$stageNumber.'.png');
                     $stageDark = SiteData::mediaUrl($stage->image_dark) ?? $stageLight;
                  @endphp
                  <li class="col">
                     <figure class="figure">
                        <img src="{{ $stageLight }}"
                           data-img-theme-light="{{ $stageLight }}"
                           data-img-theme-dark="{{ $stageDark }}"
                           alt="" loading="lazy" decoding="async" class="figure-img img-fluid">
                        <figcaption class="figure-caption">{{ $stageNumber }}. <br> {!! RichText::inline($stage->translated('title')) !!}</figcaption>
                     </figure>
                  </li>
               @endforeach
            @else
               @foreach (__('ui.career.stages') as $stageNumber => $stageLabel)
                  <li class="col">
                     <figure class="figure">
                        <img src="{{ asset('assets/images/career-stage-'.$stageNumber.'.png') }}"
                           data-img-theme-light="{{ asset('assets/images/career-stage-'.$stageNumber.'.png') }}"
                           data-img-theme-dark="{{ asset('assets/images/career-stage-'.$stageNumber.'-invert.png') }}"
                           alt="" loading="lazy" decoding="async" class="figure-img img-fluid">
                        <figcaption class="figure-caption">{{ $stageNumber }}. <br> {{ $stageLabel }}</figcaption>
                     </figure>
                  </li>
               @endforeach
            @endif
         </ul>
         @endif

         @unless ($hidePortalsHeader)
         <h2 class="fs-5 fw-bold text-center mb-5">{!! RichText::inline($secPortalsHeader?->translated('title') ?: __('ui.career.find_more')) !!}</h2>
         @endunless

         <ul id="job-list" class="list-unstyled mb-5 d-flex flex-wrap justify-content-center gap-3 column-gap-lg-5">
            @foreach (($siteCareerPortals ?? collect()) as $portal)
               @php
                  $logoLight = SiteData::mediaUrl($portal->logo_light);
                  $logoDark = SiteData::mediaUrl($portal->logo_dark) ?? $logoLight;
               @endphp
               <li>
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        @if ($logoLight)
                           <img src="{{ $logoLight }}" data-img-theme-light="{{ $logoLight }}"
                              data-img-theme-dark="{{ $logoDark }}" alt="{{ $portal->url ? '' : $portal->name }}"
                              loading="lazy" decoding="async" class="object-fit-contain top-50 start-50 translate-middle w-75 h-auto">
                        @endif
                     </div>
                     @if ($portal->url)
                        <a href="{{ $portal->url }}" target="_blank" rel="noopener noreferrer"
                           class="stretched-link">
                           <span class="visually-hidden">{{ __('ui.career.find_jobs', ['name' => $portal->name]) }}</span>
                        </a>
                     @endif
                  </article>
               </li>
            @endforeach
         </ul>

      </div><!-- end container -->
   </section>
@endsection
