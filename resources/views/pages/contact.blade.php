@extends('layouts.app')

@use('App\Support\Nav')
@use('App\Support\RichText')
@use('App\Support\SiteData')

@php
   $cmsPage = SiteData::page('contact');
   $pageTitle = $cmsPage?->translated('title') ?: __('ui.contact.title');
   $pageMetaDescription = $cmsPage?->translated('meta_description') ?: '';
   $secHeader = SiteData::pageSection('contact', 'header');
   $secDomestic = SiteData::pageSection('contact', 'domestic_sales');
   $secInternational = SiteData::pageSection('contact', 'international_sales');
@endphp

@section('title', $pageTitle)
@if ($pageMetaDescription !== '')
   @section('meta_description', $pageMetaDescription)
@endif

@section('content')
   @php
      $phone1 = SiteData::setting('phone');
      $phone2 = SiteData::setting('phone_2');
      $emailMain = SiteData::setting('email');
      $emailGetra = SiteData::setting('email_getra');
      $emailMotra = SiteData::setting('email_motra');
      $emailEcom = SiteData::setting('email_ecom');
      $emailFopro = SiteData::setting('email_fopro');
      $emailFobev = SiteData::setting('email_fobev');
      $emailInbus = SiteData::setting('email_inbus');
   @endphp

   <section class="py-5 mb-5">
      <div class="container">
         <h1 class="display-5 fw-bold">{!! RichText::inline($secHeader?->translated('title') ?: __('ui.contact.heading')) !!}</h1>
         <p class="lead mb-5">{!! RichText::inline($secHeader?->translated('subtitle') ?: __('ui.contact.lead')) !!}</p>

         @if (session('contact_success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
               {{ session('contact_success') }}
               <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('ui.common.close') }}"></button>
            </div>
         @endif

         <form id="contact-form" method="post" action="{{ route('contact.store') }}" class="vstack row-gap-4">
            @csrf
            <div>
               <label for="name" class="form-label fw-semibold">{{ __('ui.contact.name') }}</label>
               <input type="text"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none @error('name') is-invalid @enderror"
                  id="name" name="name" value="{{ old('name') }}" required
                  placeholder="{{ __('ui.contact.name_placeholder') }}"
                  @error('name') aria-invalid="true" aria-describedby="nameError" @enderror>
               @error('name')
                  <div id="nameError" class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>
            <div>
               <label for="email" class="form-label fw-semibold">{{ __('ui.contact.email') }}</label>
               <input type="email"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none @error('email') is-invalid @enderror"
                  id="email" name="email" value="{{ old('email') }}" required
                  placeholder="{{ __('ui.contact.email_placeholder') }}"
                  @error('email') aria-invalid="true" aria-describedby="emailError" @enderror>
               @error('email')
                  <div id="emailError" class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>
            <div>
               <label for="phone" class="form-label fw-semibold">{{ __('ui.contact.phone') }}</label>
               <input type="tel"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none @error('phone') is-invalid @enderror"
                  id="phone" name="phone" value="{{ old('phone') }}"
                  placeholder="{{ __('ui.contact.phone_placeholder') }}"
                  @error('phone') aria-invalid="true" aria-describedby="phoneError" @enderror>
               @error('phone')
                  <div id="phoneError" class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>
            <div>
               <label for="title" class="form-label fw-semibold">{{ __('ui.contact.subject') }}</label>
               <input type="text"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none @error('title') is-invalid @enderror"
                  id="title" name="title" value="{{ old('title') }}" required
                  placeholder="{{ __('ui.contact.subject_placeholder') }}"
                  @error('title') aria-invalid="true" aria-describedby="titleError" @enderror>
               @error('title')
                  <div id="titleError" class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>
            <div>
               <label for="message" class="form-label fw-semibold">{{ __('ui.contact.message') }}</label>
               <textarea
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none @error('message') is-invalid @enderror"
                  id="message" name="message" rows="3" required
                  @error('message') aria-invalid="true" aria-describedby="messageError" @enderror>{{ old('message') }}</textarea>
               @error('message')
                  <div id="messageError" class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>
            <div class="text-end">
               <button type="submit" class="btn btn-outline rounded-0 px-5 w-100" style="max-width: 400px;">
                  <i class="bi bi-send-fill me-2" aria-hidden="true"></i> {{ __('ui.contact.submit') }}
               </button>
            </div>
         </form>

         <hr class="opacity-100"
            style="--margin-hr: 6rem; margin-top: var(--margin-hr); margin-bottom: var(--margin-hr);">

         <div class="row row-gap-4 gx-xxl-5">
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">{{ SiteData::setting('company_name') }}</h2>
               <address class="mb-0">
                  <ul class="list-unstyled mb-0">
                     <li class="mb-4">
                        <a href="{{ SiteData::setting('maps_url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ SiteData::setting('address') }}
                        </a>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.phone_abbr') }}" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($phone1) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $phone1 }}
                        </a>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.phone_abbr') }}" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($phone2) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $phone2 }}
                        </a>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.fax_abbr') }}" class="text-decoration-none"><strong>F</strong></abbr>.
                        <span>{{ SiteData::setting('fax') }}</span>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.email_abbr') }}" class="text-decoration-none"><strong>E</strong></abbr>.
                        <a href="mailto:{{ $emailMain }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $emailMain }}
                        </a>
                     </li>
                     <li class="mt-4">
                        <a href="{{ SiteData::setting('url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ SiteData::setting('domain') }}
                        </a>
                     </li>
                  </ul>
               </address>
            </div><!-- end col -->
            <div class="col-auto d-none d-lg-block">
               <div class="vr h-100"></div>
            </div><!-- end col -->
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">{!! RichText::inline($secDomestic?->translated('title') ?: __('ui.contact.domestic_sales')) !!}</h2>
               <address class="mb-0">
                  <ul class="list-unstyled mb-0 vstack row-gap-2">
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">General Trade</span>: <a href="mailto:{{ $emailGetra }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailGetra }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">Modern Trade</span>: <a href="mailto:{{ $emailMotra }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailMotra }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">E-commerce</span>: <a href="mailto:{{ $emailEcom }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailEcom }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">Food Service</span>: <a href="mailto:{{ $emailFopro }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailFopro }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">F&amp;B Services</span>: <a href="mailto:{{ $emailFobev }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailFobev }}</a></span>
                     </li>
                  </ul>
               </address>
            </div><!-- end col -->
            <div class="col-auto d-none d-lg-block">
               <div class="vr h-100"></div>
            </div><!-- end col -->
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">{!! RichText::inline($secInternational?->translated('title') ?: __('ui.contact.international_sales')) !!}</h2>
               <address class="mb-0">
                  <ul class="list-unstyled mb-0 vstack row-gap-2">
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">International Business</span>: <a href="mailto:{{ $emailInbus }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailInbus }}</a></span>
                     </li>
                  </ul>
               </address>
            </div><!-- end col -->
         </div><!-- end row -->
      </div>
   </section>
@endsection
