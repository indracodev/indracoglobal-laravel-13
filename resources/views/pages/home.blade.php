@extends('layouts.app')

@use('App\Support\Nav')
@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('home');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.home.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
   $secHero = SiteData::pageSection('home', 'hero');
   $hideHero = SiteData::isSectionDisabled('home', 'hero');
   $secIntro = SiteData::pageSection('home', 'intro');
   $hideIntro = SiteData::isSectionDisabled('home', 'intro');
   $secNewsletter = SiteData::pageSection('home', 'newsletter');
   $hideNewsletter = SiteData::isSectionDisabled('home', 'newsletter');
   $secFocusHeader = SiteData::pageSection('home', 'focus_header');
   $hideFocusHeader = SiteData::isSectionDisabled('home', 'focus_header');

   $hasDynamicFocus = SiteData::allPageSections('home')
       ->contains(static fn ($s): bool => str_starts_with($s->section_key, 'focus_') && $s->section_key !== 'focus_header');

   $dynamicFocusCards = SiteData::pageSectionsByPrefix('home', 'focus_')
       ->reject(static fn ($s): bool => $s->section_key === 'focus_header')
       ->values();

   $fallbackFocusCards = [
       [
           'fallback_title' => __('ui.home.focus_distribution_title'),
           'fallback_body' => __('ui.home.focus_distribution_text'),
           'fallback_img' => 'assets/images/landing-icon-distribution.png',
       ],
       [
           'fallback_title' => __('ui.home.focus_ecommerce_title'),
           'fallback_body' => __('ui.home.focus_ecommerce_text'),
           'fallback_img' => 'assets/images/landing-icon-market.png',
       ],
       [
           'fallback_title' => __('ui.home.focus_fnb_title'),
           'fallback_body' => __('ui.home.focus_fnb_text'),
           'fallback_img' => 'assets/images/landing-icon-F&B.png',
       ],
   ];

   $secTrust = SiteData::pageSection('home', 'trust');
   $hideTrust = SiteData::isSectionDisabled('home', 'trust');
   $secStorePromo = SiteData::pageSection('home', 'store_promo');
   $hideStorePromo = SiteData::isSectionDisabled('home', 'store_promo');
   $secContactHeader = SiteData::pageSection('home', 'contact_header');
   $hideContactHeader = SiteData::isSectionDisabled('home', 'contact_header');
   $secContactOffice = SiteData::pageSection('home', 'contact_office');
   $hideContactOffice = SiteData::isSectionDisabled('home', 'contact_office');
   $secContactPhone = SiteData::pageSection('home', 'contact_phone');
   $hideContactPhone = SiteData::isSectionDisabled('home', 'contact_phone');
   $secContactEmail = SiteData::pageSection('home', 'contact_email');
   $hideContactEmail = SiteData::isSectionDisabled('home', 'contact_email');
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      .hero-banner {
         aspect-ratio: 3/5;
      }

      @media (min-width: 648px) {
         .hero-banner {
            aspect-ratio: 4/3;
         }
      }

      @media (min-width: 992px) {
         .hero-banner {
            aspect-ratio: 21/9;
         }
      }

      .videotron {
         width: auto;
         height: 135%;
      }

      @media (min-width: 992px) {
         .videotron {
            width: 110%;
            height: auto;
         }
      }
   </style>
@endpush

@section('content')
   @unless ($hideHero)
   <section aria-labelledby="hero-banner-title">
      <div class="hero-banner position-relative overflow-hidden bg-secondary">
         <div class="videotron position-absolute top-50 start-50 translate-middle" style="aspect-ratio: 16/9;">
            <div class="ratio ratio-16x9 overflow-hidden pe-none">
               @php $heroVideoId = SiteData::setting('youtube_hero_id', null, '3hBq81Sz_Vk'); @endphp
               <iframe class="position-absolute top-50 start-50 translate-middle w-100 h-100 border-0"
                  src="https://www.youtube.com/embed/{{ rawurlencode($heroVideoId) }}?autoplay=1&amp;mute=1&amp;loop=1&amp;playlist={{ rawurlencode($heroVideoId) }}&amp;controls=0&amp;modestbranding=1&amp;rel=0&amp;playsinline=1"
                  loading="eager" aria-hidden="true" tabindex="-1" title="{{ __('ui.a11y.profile_video_title') }}"
                  allow="autoplay; fullscreen"></iframe>
            </div>
         </div>
         <div class="z-1 video-overlay position-absolute bg-black opacity-50"
            style="inset: 0; pointer-events: none;"></div>
         <div class="banner-caption z-2 position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center p-4">
            <div class="container">
               <div class="text-white" style="max-width: 660px;">
                  <h1 id="hero-banner-title" class="visually-hidden">{{ RichText::plainText($secHero?->translated('subtitle')) ?: __('ui.home.hero_sr') }}</h1>
                  <h2 class="display-5 fw-bold">{!! RichText::inline($secHero?->translated('title') ?: __('ui.home.hero_heading')) !!}</h2>
                  <div class="lead mb-4 rich-content">{!! RichText::block($secHero?->translated('body') ?: __('ui.home.hero_lead')) !!}</div>
                  <a href="{{ route('about') }}" class="btn btn-outline rounded-0">
                     {{ __('ui.common.learn_more') }} <i class="bi bi-chevron-right" aria-hidden="true"></i>
                  </a>
               </div>
            </div>
         </div>
      </div>
   </section>
   @else
      <h1 class="visually-hidden">{{ $pageTitle }}</h1>
   @endunless

   <div class="container">
      @if (! $hideIntro || ! $hideNewsletter)
      <section class="py-5">
         <div class="py-lg-5">
            <div class="row row-gap-5 gx-md-5 justify-content-md-between align-items-md-center">
               @unless ($hideIntro)
               <div class="col-12 col-md col-xl-7">
                  <h2 class="fs-3 fw-bold mb-4">{!! RichText::inline($secIntro?->translated('title') ?: SiteData::setting('company_name')) !!}</h2>
                  <div class="rich-content">
                     {!! RichText::block($secIntro?->translated('body') ?: (__('ui.home.intro_p1') . "\n\n" . __('ui.home.intro_p2'))) !!}
                  </div>
               </div>
               @endunless
               @unless ($hideNewsletter)
               <div class="col-12 col-md-auto">
                  <div class="card p-4 bg-body-tertiary rounded-4 border-0 d-flex flex-column"
                     style="aspect-ratio: 1/1; min-width: 240px; max-width: 300px;">
                     <div class="flex-grow-1">
                        <h3 class="fw-bold lh-sm" style="font-size: 2.25rem;">
                           {!! RichText::inline($secNewsletter?->translated('title') ?: __('ui.home.newsletter_title')) !!}
                        </h3>
                     </div>
                     <form id="newsletter-form" method="post" action="{{ route('newsletter.store') }}">
                        @csrf
                        @if (session('newsletter_success'))
                           <div class="alert alert-success py-2 px-3 small mb-2" role="alert">
                              {{ session('newsletter_success') }}
                           </div>
                        @endif
                        @error('email')
                           <div id="newsletter-email-error" class="text-danger small mb-2" role="alert">{{ $message }}</div>
                        @enderror
                        <label for="newsletter-email" class="visually-hidden">{{ __('ui.home.newsletter_label') }}</label>
                        <div class="input-group border-bottom">
                           <input type="email" id="newsletter-email" name="email" value="{{ old('email') }}" required
                              class="form-control rounded-0 px-0 border-0 shadow-none bg-transparent @error('email') is-invalid @enderror"
                              @error('email') aria-invalid="true" aria-describedby="newsletter-email-error" @enderror
                              placeholder="{{ __('ui.home.newsletter_placeholder') }}" autocomplete="email">
                           <button class="btn px-0" type="submit" aria-label="{{ __('ui.home.newsletter_submit') }}">
                              <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                           </button>
                        </div>
                     </form>
                  </div>
               </div>
               @endunless
            </div>
         </div>
      </section>

      <hr class="m-0">
      @endif

      <section class="py-5 text-center" aria-labelledby="brands">
         <div class="py-lg-5">
            <x-our-products />
         </div>
      </section>

      @if (! $hideFocusHeader && (! $hasDynamicFocus || $dynamicFocusCards->isNotEmpty()))
      <hr class="m-0">

      <section class="py-5">
         <div class="py-lg-5">
            <h2 class="fs-3 fw-bold mb-4 text-capitalize">{!! RichText::inline($secFocusHeader?->translated('title') ?: __('ui.home.focus_title')) !!}</h2>
            <ul aria-label="{{ __('ui.home.focus_aria') }}"
               class="list-unstyled d-grid gap-3 flex-lg-grow-1 gap-md-4 gap-xl-5"
               style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
               @if ($hasDynamicFocus)
                  @foreach ($dynamicFocusCards as $focusSec)
                     @php $focusImg = SiteData::mediaUrl($focusSec->image_light); @endphp
                     <li>
                        <article class="card bg-body-tertiary rounded-4 border-0 h-100">
                           <div class="card-body p-5">
                              @if ($focusImg)
                                 <img src="{{ $focusImg }}" alt=""
                                    aria-hidden="true" loading="lazy"
                                    style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                              @endif
                              <h3 class="card-title fs-5 fw-bold text-capitalize my-3">{!! RichText::inline($focusSec->translated('title')) !!}</h3>
                              <div class="card-text rich-content">
                                 {!! RichText::block($focusSec->translated('body')) !!}
                              </div>
                           </div>
                        </article>
                     </li>
                  @endforeach
               @else
                  @foreach ($fallbackFocusCards as $card)
                     <li>
                        <article class="card bg-body-tertiary rounded-4 border-0 h-100">
                           <div class="card-body p-5">
                              <img src="{{ asset($card['fallback_img']) }}" alt=""
                                 aria-hidden="true" loading="lazy"
                                 style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                              <h3 class="card-title fs-5 fw-bold text-capitalize my-3">{!! RichText::inline($card['fallback_title']) !!}</h3>
                              <div class="card-text rich-content">
                                 {!! RichText::block($card['fallback_body']) !!}
                              </div>
                           </div>
                        </article>
                     </li>
                  @endforeach
               @endif
            </ul>
         </div>
      </section>
      @endif

      @unless ($hideTrust)
      <hr class="m-0">

      <section class="py-5">
         <div class="py-lg-5">
            <div class="row row-gap-5 gx-md-5 align-items-md-center justify-content-md-between">
               <div class="col-12 col-md-auto">
                  <div class="position-relative py-4 pe-5 d-inline-block">
                     <div class="bg-body-tertiary rounded-4 position-absolute top-0 end-0 h-100 z-0"
                        style="aspect-ratio: 1/1;"></div>
                     <h2 class="display-1 lh-1 fw-thin text-uppercase text-nowrap z-1 position-relative">
                        @if ($secTrust?->translated('title'))
                           {!! RichText::inline($secTrust->translated('title')) !!}
                        @else
                           <span>{{ __('ui.home.trust_prefix') }}</span> <br> <span class="fw-medium small">1.000.000 +</span>
                        @endif
                     </h2>
                  </div>
                  <p class="fs-3 mb-0">{!! RichText::inline($secTrust?->translated('subtitle') ?: __('ui.home.trust_subtitle')) !!}</p>
               </div>
               <div class="col-12 col-md col-xl-6">
                  <div class="mb-3 rich-content">{!! RichText::block($secTrust?->translated('body') ?: __('ui.home.trust_text')) !!}</div>
                  <a href="{{ route('contact') }}" class="btn btn-outline rounded-0">{{ __('ui.common.contact_us') }}</a>
               </div>
            </div>
         </div>
      </section>
      @endunless

      @unless ($hideStorePromo)
      <hr class="m-0">

      <section class="py-5">
         <div class="py-lg-5">
            <div class="row row-gap-5 gx-lg-5 align-items-lg-center justify-content-lg-between">
               <div class="col-12 col-lg-auto order-lg-2">
                  <img src="{{ SiteData::mediaUrl($secStorePromo?->image_light) ?? asset('assets/images/cart-indracostore.png') }}" alt="" aria-hidden="true"
                     loading="lazy" class="w-100 h-auto" style="max-width: 450px;">
               </div>
               <div class="col-12 col-lg col-xl-6 order-lg-1">
                  <div class="mb-3 rich-content">
                     {!! RichText::block($secStorePromo?->translated('body') ?: __('ui.home.store_text')) !!}
                  </div>
                  <a href="{{ SiteData::indracoStoreUrl() }}" target="_blank" rel="noopener noreferrer"
                     class="btn btn-outline rounded-0">{{ __('ui.common.buy_now') }}</a>
               </div>
            </div>
         </div>
      </section>
      @endunless

      @if (! $hideContactHeader && (! $hideContactOffice || ! $hideContactPhone || ! $hideContactEmail))
      <hr class="m-0">

      <section class="py-5" aria-labelledby="contact-title">
         <div class="py-lg-5 text-md-center">
            <h2 id="contact-title" class="fw-bold fs-3 mb-5 text-capitalize">{!! RichText::inline($secContactHeader?->translated('title') ?: __('ui.home.contact_title')) !!}</h2>
            <div class="d-grid gap-3 gap-sm-4 column-gap-xl-5 flex-lg-grow-1 mx-auto"
               style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
               @unless ($hideContactOffice)
               <article class="card bg-body-tertiary rounded-4 border-0">
                  <div class="card-body p-5">
                     <img src="{{ SiteData::mediaUrl($secContactOffice?->image_light) ?? asset('assets/images/landing-icon-office.png') }}" alt="" aria-hidden="true"
                        loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                     <h3 class="card-title fs-5 fw-bold text-capitalize my-3">{!! RichText::inline($secContactOffice?->translated('title') ?: __('ui.home.office_title')) !!}</h3>
                     <address class="card-text mb-0">
                        <a href="{{ SiteData::setting('maps_url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ SiteData::setting('address') }}
                        </a>
                     </address>
                  </div>
               </article>
               @endunless
               @unless ($hideContactPhone)
               <article class="card bg-body-tertiary rounded-4 border-0">
                  <div class="card-body p-5">
                     <img src="{{ SiteData::mediaUrl($secContactPhone?->image_light) ?? asset('assets/images/landing-icon-phone.png') }}" alt="" aria-hidden="true"
                        loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                     <h3 class="card-title fs-5 fw-bold text-capitalize my-3">{!! RichText::inline($secContactPhone?->translated('title') ?: __('ui.home.phone_title')) !!}</h3>
                     @php
                        $homePhone1 = SiteData::setting('phone');
                        $homePhone2 = SiteData::setting('phone_2');
                     @endphp
                     <address class="card-text text-start d-inline-block mb-0">
                        <abbr title="{{ __('ui.common.phone_abbr') }}" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($homePhone1) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $homePhone1 }}
                        </a>
                        <br>
                        <abbr title="{{ __('ui.common.phone_abbr') }}" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($homePhone2) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $homePhone2 }}
                        </a>
                        <br>
                        <abbr title="{{ __('ui.common.fax_abbr') }}" class="text-decoration-none"><strong>F</strong></abbr>.
                        <span>{{ SiteData::setting('fax') }}</span>
                     </address>
                  </div>
               </article>
               @endunless
               @unless ($hideContactEmail)
               <article class="card bg-body-tertiary rounded-4 border-0">
                  <div class="card-body p-5">
                     <img src="{{ SiteData::mediaUrl($secContactEmail?->image_light) ?? asset('assets/images/landing-icon-email.png') }}" alt="" aria-hidden="true"
                        loading="lazy" style="aspect-ratio: 1/1; width: 30%; object-fit: contain;">
                     <h3 class="card-title fs-5 fw-bold text-capitalize my-3">{!! RichText::inline($secContactEmail?->translated('title') ?: __('ui.home.email_title')) !!}</h3>
                     <address class="card-text mb-0">
                        <a href="{{ route('contact') }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ SiteData::setting('email') }}
                        </a>
                     </address>
                  </div>
               </article>
               @endunless
            </div>
         </div>
      </section>
      @endif
   </div>
@endsection
