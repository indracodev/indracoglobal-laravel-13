@extends('layouts.app')

@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('about');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.about.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
   $secIntro = SiteData::pageSection('about', 'intro');
   $hideIntro = SiteData::isSectionDisabled('about', 'intro');
   $hasTimelines = SiteData::hasPageSectionsWithPrefix('about', 'timeline_');
   $secTimelines = SiteData::pageSectionsByPrefix('about', 'timeline_');
   $secVision = SiteData::pageSection('about', 'vision');
   $hideVision = SiteData::isSectionDisabled('about', 'vision');
   $secMission = SiteData::pageSection('about', 'mission');
   $hideMission = SiteData::isSectionDisabled('about', 'mission');
   $secValuesHeader = SiteData::pageSection('about', 'values_header');
   $hideValuesHeader = SiteData::isSectionDisabled('about', 'values_header');
   $hasValues = SiteData::hasPageSectionsWithPrefix('about', 'value_');
   $secValues = SiteData::pageSectionsByPrefix('about', 'value_');
   $secFactoriesHeader = SiteData::pageSection('about', 'factories_header');
   $hideFactoriesHeader = SiteData::isSectionDisabled('about', 'factories_header');
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@push('styles')
   <style>
      /* Nonaktifkan smooth-scroll bawaan Bootstrap 5 & scroll-anchoring di halaman ini
         agar ScrollTrigger.refresh() saat pinning tidak memicu lonjakan scroll ke atas. */
      :root,
      html {
         scroll-behavior: auto !important;
         overflow-anchor: none;
      }

      .section-content {
         padding: calc(3rem + 2vw) 0;
         z-index: 10;
      }

      @media (min-width: 992px) {
         .section-content {
            padding: 0;
         }
      }

      .section-header .container {
         max-width: 1600px;
      }

      .section-header .container>img,
      .section-header .container>svg {
         display: block;
      }

      .section-body {
         margin-top: -20%;
         position: relative;
         z-index: 20;
      }

      @media (min-width: 992px) {
         .section-body {
            margin-top: -26%;
         }

         section[aria-labelledby="value-title"] .section-body {
            margin-top: -40%;
         }

         section[aria-labelledby="factory-title"] .section-body {
            margin-top: -46%;
         }
      }

      .section-caption {
         max-width: 640px;
      }

      @media (min-width: 768px) {
         .factory-item {
            max-width: 910px;
         }

         .factory-header {
            width: 60%;
         }

         .factory-body {
            width: 40%;
         }
      }

      @keyframes bounce {

         0%,
         20%,
         50%,
         80%,
         100% {
            transform: translateY(0);
         }

         40% {
            transform: translateY(-10px);
         }

         60% {
            transform: translateY(-5px);
         }
      }

      .scroll-indicator {
         animation: bounce 2s infinite;
      }

      @media (prefers-reduced-motion: reduce) {
         .scroll-indicator {
            animation: none;
         }
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">{{ __('ui.about.sr_heading') }}</h1>

   <!-- Scroll indicator desktop -->
   <div id="scroll-indicator"
      class="position-fixed d-none d-lg-flex flex-column align-items-center justify-content-center text-center"
      aria-hidden="true"
      style="bottom: 3rem; right: 3rem; z-index: 1010; opacity: 1; pointer-events: none; transition: opacity 0.3s ease;">
      <span class="text-uppercase small fw-medium mb-2"
         style="letter-spacing: 1px; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">{{ __('ui.about.scroll_down_1') }} <br>
         {{ __('ui.about.scroll_down_2') }}</span>
      <div class="scroll-indicator" style="text-shadow: 0 1px 3px rgba(0,0,0,0.5);">
         <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
            <path d="M12 5V19M12 19L19 12M12 19L5 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"
               stroke-linejoin="round" />
         </svg>
      </div>
   </div>

   @unless ($hideIntro)
      <section class="section-content" aria-labelledby="about-title">
         <div class="section-header">
            <div class="container">
               <img src="{{ SiteData::mediaUrl($secIntro?->image_light) ?? asset('assets/images/about-us-sketch.png') }}"
                  alt="{{ __('ui.a11y.about_illustration') }}" width="1280" height="703" fetchpriority="high"
                  class="w-100 h-auto">
            </div>
         </div>
         <div class="section-body">
            <div class="container py-lg-5">
               <div class="section-caption">
                  <header class="d-flex gap-3 align-items-center mb-3">
                     <h2 id="about-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">{!! RichText::inline($secIntro?->translated('title') ?: __('ui.about.title')) !!}
                     </h2>
                  </header>
                  <div class="rich-content">
                     {!! RichText::block(
                         $secIntro?->translated('body') ?:
                         __('ui.about.intro_p1') . "\n\n" . __('ui.about.intro_p2') . "\n\n" . __('ui.about.intro_p3'),
                     ) !!}
                  </div>
               </div>
            </div>
         </div>
      </section>
   @endunless

   @if ($hasTimelines)
      @foreach ($secTimelines as $timeline)
         @php
            $year =
                is_array($timeline->extra) && !empty($timeline->extra['year'])
                    ? (string) $timeline->extra['year']
                    : preg_replace('/^timeline_/', '', $timeline->section_key);
            $timelineImg =
                SiteData::mediaUrl($timeline->image_light) ?? asset('assets/images/about-' . $year . '-sketch.png');
         @endphp
         <section class="section-content" aria-labelledby="journey-{{ $timeline->section_key }}-title" data-timeline="true"
            data-year="{{ $year }}">
            <div class="section-header">
               <div class="container">
                  <img src="{{ $timelineImg }}" alt="INDRACO {{ $year }}" width="1280" height="748"
                     loading="lazy" class="w-100 h-auto">
               </div>
            </div>
            <div class="section-body">
               <div class="container py-lg-5">
                  <div class="section-caption">
                     <header class="d-flex gap-3 align-items-center mb-3">
                        <h3 id="journey-{{ $timeline->section_key }}-title"
                           class="caption-title mb-0 display-2 fw-bold text-capitalize">
                           {{ $year }}
                        </h3>
                        <p class="caption-text mb-0">
                           <span class="fs-4 fw-semibold">{!! RichText::inline($timeline->translated('title')) !!}</span>
                           @if ($timeline->translated('subtitle') !== '')
                              <br>
                              {!! RichText::inline($timeline->translated('subtitle')) !!}
                           @endif
                        </p>
                     </header>
                     <div class="rich-content">{!! RichText::block($timeline->translated('body')) !!}</div>
                  </div>
               </div>
            </div>
         </section>
      @endforeach
   @else
      @foreach (['1971', '1977', '1996', '2000', '2018'] as $year)
         <section class="section-content" aria-labelledby="journey-{{ $year }}-title" data-timeline="true"
            data-year="{{ $year }}">
            <div class="section-header">
               <div class="container">
                  <img src="{{ asset('assets/images/about-' . $year . '-sketch.png') }}"
                     alt="INDRACO {{ $year }}" width="1280" height="748" loading="lazy" class="w-100 h-auto">
               </div>
            </div>
            <div class="section-body">
               <div class="container py-lg-5">
                  <div class="section-caption">
                     <header class="d-flex gap-3 align-items-center mb-3">
                        <h3 id="journey-{{ $year }}-title"
                           class="caption-title mb-0 display-2 fw-bold text-capitalize">
                           {{ $year }} <span
                              class="visually-hidden">{{ __('ui.about.timeline.' . $year . '.sr') }}</span>
                        </h3>
                        <p class="caption-text mb-0">
                           <span class="fs-4 fw-semibold">{{ __('ui.about.timeline.' . $year . '.heading') }}</span>
                           <br>
                           {{ __('ui.about.timeline.' . $year . '.sub') }}
                        </p>
                     </header>
                     <p>{{ __('ui.about.timeline.' . $year . '.text') }}</p>
                  </div>
               </div>
            </div>
         </section>
      @endforeach
   @endif

   @if (!$hideVision || !$hideMission)
      <section class="section-content" aria-labelledby="vision-mission-title">
         <h2 id="vision-mission-title" class="visually-hidden">{{ __('ui.about.vision_mission_sr') }}</h2>
         <div class="section-header">
            <div class="container">
               <img
                  src="{{ SiteData::mediaUrl($secVision?->image_light) ?? asset('assets/images/about-vision-mission-sketch.png') }}"
                  alt="" aria-hidden="true" width="1275" height="744" loading="lazy" class="w-100 h-auto">
            </div>
         </div>
         <div class="section-body">
            <div class="container py-lg-5">
               @unless ($hideVision)
                  <div class="section-caption mb-5">
                     <header class="d-flex gap-3 align-items-center mb-3">
                        <h3 class="caption-title mb-0 display-2 fw-bold text-capitalize">{!! RichText::inline($secVision?->translated('title') ?: __('ui.about.vision_title')) !!}</h3>
                     </header>
                     <div class="rich-content">{!! RichText::block($secVision?->translated('body') ?: __('ui.about.vision_text')) !!}</div>
                  </div>
               @endunless
               @unless ($hideMission)
                  <div class="section-caption">
                     <header class="d-flex gap-3 align-items-center mb-3">
                        <h3 class="caption-title mb-0 display-2 fw-bold text-capitalize">{!! RichText::inline($secMission?->translated('title') ?: __('ui.about.mission_title')) !!}</h3>
                     </header>
                     <div class="rich-content">{!! RichText::block($secMission?->translated('body') ?: __('ui.about.mission_text')) !!}</div>
                  </div>
               @endunless
            </div>
         </div>
      </section>
   @endif

   @unless ($hideValuesHeader)
      <section class="section-content" aria-labelledby="value-title">
         <div class="section-header">
            <div class="container">
               <img
                  src="{{ SiteData::mediaUrl($secValuesHeader?->image_light) ?? asset('assets/images/about-value-sketch.png') }}"
                  alt="" aria-hidden="true" width="1280" height="623" loading="lazy" class="w-100 h-auto">
            </div>
         </div>
         <div class="section-body">
            <div class="container py-lg-5">
               <div class="row row-cols-1 row-gap-5">
                  <div class="col">
                     <div class="section-caption">
                        <header class="d-flex gap-3 align-items-center mb-3">
                           <h2 id="value-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">
                              {!! RichText::inline($secValuesHeader?->translated('title') ?: __('ui.about.values_title')) !!}</h2>
                        </header>
                        <div class="rich-content">{!! RichText::block($secValuesHeader?->translated('body') ?: __('ui.about.values_intro')) !!}</div>
                     </div>
                  </div>
                  <div class="col">
                     <ul class="list-unstyled row row-cols-1 row-gap-5 row-cols-md-2 gx-md-5 row-cols-xl-3">
                        @if ($hasValues)
                           @foreach ($secValues as $valSec)
                              @php
                                 $valLight = SiteData::mediaUrl($valSec->image_light);
                                 $valDark = SiteData::mediaUrl($valSec->image_dark) ?? $valLight;
                              @endphp
                              <li class="col">
                                 <article class="d-flex gap-4 align-items-start">
                                    @if ($valLight)
                                       <div class="ratio ratio-1x1 w-25">
                                          <img src="{{ $valLight }}" data-img-theme-light="{{ $valLight }}"
                                             data-img-theme-dark="{{ $valDark }}" alt="" loading="lazy"
                                             decoding="async" class="object-fit-contain" aria-hidden="true">
                                       </div>
                                    @endif
                                    <div class="{{ $valLight ? 'w-75' : 'w-100' }}">
                                       <h3 class="fs-5 fw-bold text-uppercase">{!! RichText::inline($valSec->translated('title')) !!}</h3>
                                       <div class="small rich-content">{!! RichText::block($valSec->translated('body')) !!}</div>
                                    </div>
                                 </article>
                              </li>
                           @endforeach
                        @else
                           @foreach (__('ui.about.values') as $value)
                              <li class="col">
                                 <article class="d-flex gap-4 align-items-start">
                                    <div class="ratio ratio-1x1 w-25">
                                       <img src="{{ asset('assets/images/' . $value['image'] . '.png') }}"
                                          data-img-theme-light="{{ asset('assets/images/' . $value['image'] . '.png') }}"
                                          data-img-theme-dark="{{ asset('assets/images/' . $value['image'] . '-invert.png') }}"
                                          alt="" loading="lazy" decoding="async" class="object-fit-contain"
                                          aria-hidden="true">
                                    </div>
                                    <div class="w-75">
                                       <h3 class="fs-5 fw-bold text-uppercase">{{ $value['title'] }}</h3>
                                       <p class="small">{{ $value['text'] }}</p>
                                    </div>
                                 </article>
                              </li>
                           @endforeach
                        @endif
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </section>
   @endunless

   @unless ($hideFactoriesHeader)
      <section class="section-content mb-5" aria-labelledby="factory-title">
         <div class="section-header">
            <div class="container">
               <img
                  src="{{ SiteData::mediaUrl($secFactoriesHeader?->image_light) ?? asset('assets/images/about-factory-sketch.png') }}"
                  alt="" aria-hidden="true" width="1280" height="749" loading="lazy" class="w-100 h-auto">
            </div>
         </div>
         <div class="section-body">
            <div class="container py-lg-5">
               <div class="row row-cols-1 row-gap-5">
                  <div class="col">
                     <div class="section-caption">
                        <header class="d-flex gap-3 align-items-center mb-3">
                           <h2 id="factory-title" class="caption-title mb-0 display-2 fw-bold text-capitalize">
                              {!! RichText::inline($secFactoriesHeader?->translated('title') ?: __('ui.about.factories_title')) !!}</h2>
                        </header>
                        <div class="rich-content">{!! RichText::block($secFactoriesHeader?->translated('body') ?: __('ui.about.factories_intro')) !!}</div>
                     </div>
                  </div>
                  <div class="col">
                     <ul class="list-unstyled factory-list row row-cols-1 row-gap-5">
                        @foreach ($siteFactories ?? collect() as $factory)
                           <li class="col factory-item {{ $loop->even ? 'ms-md-auto' : '' }}">
                              <article class="d-flex flex-column gap-3 flex-md-row align-items-md-center column-gap-md-5">
                                 <div class="factory-header ratio ratio-16x9 order-md-2">
                                    @if ($factory->image)
                                       <img src="{{ SiteData::mediaUrl($factory->image) }}"
                                          alt="{{ $factory->translated('subtitle') }}" loading="lazy"
                                          class="object-fit-cover">
                                    @endif
                                 </div>
                                 <div class="factory-body order-md-1">
                                    <h3 class="fs-5 fw-bold text-uppercase mb-2">{{ $factory->company_name }}</h3>
                                    <p class="small mb-2">{{ $factory->translated('subtitle') }}</p>
                                    <p>{{ $factory->translated('address') }}</p>
                                    @if ($factory->maps_url)
                                       <a href="{{ $factory->maps_url }}" target="_blank" rel="noopener noreferrer"
                                          class="text-capitalize link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover"
                                          aria-label="{{ __('ui.about.take_me_there') }} — {{ $factory->translated('subtitle') }}">
                                          <i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>
                                          <span>{{ __('ui.about.take_me_there') }}</span>
                                       </a>
                                    @endif
                                 </div>
                              </article>
                           </li>
                        @endforeach
                     </ul>
                  </div>
               </div>
            </div>
         </div>
      </section>
   @endunless
@endsection

@push('scripts')
   <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
   <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
   <script>
      (function() {
         'use strict';

         if (typeof window.gsap === 'undefined' || typeof window.ScrollTrigger === 'undefined') return;

         gsap.registerPlugin(ScrollTrigger);
         ScrollTrigger.config({
            ignoreMobileResize: true
         });

         const brushPathData =
            "M149.3,385.3c80.9-72.6,141.6-121.7,150.3-113.5c16.7,15.7-169,235.8-155.9,247.5 c25.7,22.9,414.8-344.3,430.4-328.3c13.7,14-277.5,307.8-258.5,328.3c22.8,24.6,469.3-364.7,492.5-339.7 c20,21.6-297.9,331.5-274.4,357.8c28.3,31.6,519.3-382.7,549.4-349.5C1109,216.3,777.9,552.3,791,565.4 c14.3,14.2,413.1-378.2,434.8-357.9c24.2,22.7-445.4,536.6-416.6,564.8c32.4,31.7,668.6-576.2,685-559.2 c16.6,17.1-617.2,645.4-595.6,668.3c21.3,22.5,662.5-556.6,680.9-536.9c16.6,17.9-497.3,507.6-471.1,536.9 c24.3,27.2,492.6-366.2,517.3-338.3c21.4,24.3-310.2,347.9-299.2,359.3c11.1,11.4,355.7-310,370.5-295 c11.6,11.8-193.5,218-174.8,239.1c12.1,13.5,113-54.4,255.8-162.2";

         let refreshQueued = false;

         function scheduleRefresh() {
            if (refreshQueued) return;
            refreshQueued = true;
            window.requestAnimationFrame(function() {
               refreshQueued = false;
               ScrollTrigger.refresh(true);
            });
         }

         // Segarkan posisi ScrollTrigger hanya untuk gambar eager di atas lipatan & font web;
         // gambar loading="lazy" berada di dalam wadah rasio tetap (ratio-1x1 / ratio-16x9)
         // sehingga tidak perlu memicu refresh di tengah proses gulir halaman.
         document.querySelectorAll('#main-content img:not([loading="lazy"])').forEach(function(img) {
            if (!img.complete) {
               img.addEventListener('load', scheduleRefresh, {
                  once: true
               });
            }
         });
         window.addEventListener('load', scheduleRefresh, {
            once: true
         });
         if (document.fonts && typeof document.fonts.ready === 'object' && typeof document.fonts.ready.then ===
            'function') {
            document.fonts.ready.then(scheduleRefresh);
         }

         const mm = gsap.matchMedia();

         // Indikator scroll (desktop)
         mm.add("(min-width: 992px)", function() {
            const scrollIndicator = document.getElementById('scroll-indicator');
            if (!scrollIndicator) return;

            ScrollTrigger.create({
               trigger: 'section[data-timeline="true"]',
               start: "top center",
               onEnter: function() {
                  scrollIndicator.style.opacity = '0';
               },
               onLeaveBack: function() {
                  scrollIndicator.style.opacity = '1';
               }
            });
         });

         // Animasi brush mask, parallax teks, dan stagger nilai kami (desktop & tanpa reduced motion)
         mm.add("(min-width: 992px) and (prefers-reduced-motion: no-preference)", function() {
            const headers = document.querySelectorAll(
               'section:not([aria-labelledby="about-title"]) .section-header .container');
            const cleanupItems = [];

            headers.forEach(function(container, index) {
               const img = container.querySelector('img');
               if (!img) return;

               const imgSrc = img.currentSrc || img.getAttribute('src') || img.src;
               const originalDisplay = img.style.display;
               img.style.display = 'none';

               const svgNS = "http://www.w3.org/2000/svg";
               const svg = document.createElementNS(svgNS, "svg");
               svg.setAttribute("viewBox", "0 0 1920 1080");
               svg.setAttribute("class", "w-100 h-auto brush-svg");
               svg.setAttribute("preserveAspectRatio", "xMidYMid slice");

               if (img.alt) {
                  const titleId = "svg-title-" + index;
                  const title = document.createElementNS(svgNS, "title");
                  title.setAttribute("id", titleId);
                  title.textContent = img.alt;
                  svg.appendChild(title);
                  svg.setAttribute("aria-labelledby", titleId);
                  svg.setAttribute("role", "img");
               } else {
                  svg.setAttribute("aria-hidden", "true");
               }

               const defs = document.createElementNS(svgNS, "defs");
               const maskId = "brushMask-dynamic-" + index;
               const mask = document.createElementNS(svgNS, "mask");
               mask.setAttribute("id", maskId);

               const path = document.createElementNS(svgNS, "path");
               path.setAttribute("d", brushPathData);
               path.setAttribute("fill", "none");
               path.setAttribute("stroke", "white");
               path.setAttribute("stroke-width", "150");
               path.setAttribute("stroke-linecap", "round");
               path.setAttribute("stroke-linejoin", "round");
               path.classList.add("drawPath");

               mask.appendChild(path);
               defs.appendChild(mask);
               svg.appendChild(defs);

               const svgImage = document.createElementNS(svgNS, "image");
               svgImage.setAttribute("href", imgSrc);
               svgImage.setAttributeNS("http://www.w3.org/1999/xlink", "xlink:href", imgSrc);
               svgImage.setAttribute("width", "1920");
               svgImage.setAttribute("height", "1080");
               svgImage.setAttribute("preserveAspectRatio", "xMidYMid slice");
               svgImage.setAttribute("mask", "url(#" + maskId + ")");

               svg.appendChild(svgImage);
               container.appendChild(svg);

               cleanupItems.push({
                  img: img,
                  svg: svg,
                  originalDisplay: originalDisplay
               });

               const length = path.getTotalLength();
               gsap.set(path, {
                  strokeDasharray: length,
                  strokeDashoffset: length
               });

               container.style.position = 'relative';
               container.style.zIndex = '1';

               const section = container.closest('.section-content');
               const sectionBody = section ? section.querySelector('.section-body') : null;
               if (sectionBody) {
                  sectionBody.style.position = 'relative';
                  sectionBody.style.zIndex = '20';
               }

               gsap.to(path, {
                  strokeDashoffset: 0,
                  ease: "none",
                  scrollTrigger: {
                     trigger: container,
                     start: "top top",
                     end: "+=100%",
                     pin: true,
                     pinSpacing: true,
                     scrub: 1,
                     onEnter: function() {
                        gsap.set(container, {
                           zIndex: 1
                        });
                     },
                     onLeave: function() {
                        gsap.set(container, {
                           zIndex: 0
                        });
                     }
                  }
               });
            });

            // 2. Parallax teks caption
            gsap.utils.toArray('.section-caption').forEach(function(caption) {
               gsap.fromTo(caption, {
                  y: 50
               }, {
                  y: -50,
                  ease: "none",
                  scrollTrigger: {
                     trigger: caption,
                     start: "top bottom",
                     end: "bottom top",
                     scrub: 1
                  }
               });
            });

            // 3. Stagger animasi untuk "Nilai Kami"
            const valueSection = document.querySelector('section[aria-labelledby="value-title"]');
            if (valueSection) {
               const listItems = valueSection.querySelectorAll('li');
               gsap.set(listItems, {
                  opacity: 0,
                  y: 50
               });

               ScrollTrigger.batch(listItems, {
                  start: "top 85%",
                  onEnter: function(batch) {
                     gsap.to(batch, {
                        opacity: 1,
                        y: 0,
                        stagger: 0.15,
                        overwrite: true
                     });
                  },
                  onLeave: function(batch) {
                     gsap.set(batch, {
                        opacity: 0,
                        y: -50,
                        overwrite: true
                     });
                  },
                  onEnterBack: function(batch) {
                     gsap.to(batch, {
                        opacity: 1,
                        y: 0,
                        stagger: 0.15,
                        overwrite: true
                     });
                  },
                  onLeaveBack: function(batch) {
                     gsap.set(batch, {
                        opacity: 0,
                        y: 50,
                        overwrite: true
                     });
                  }
               });
            }

            scheduleRefresh();

            return function() {
               cleanupItems.forEach(function(item) {
                  item.img.style.display = item.originalDisplay;
                  item.svg.remove();
               });
            };
         });
      })();
   </script>
@endpush
