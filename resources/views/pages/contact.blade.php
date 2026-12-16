@extends('layouts.app')

@use('App\Support\ContactCaptcha')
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
   $captcha = ContactCaptcha::current(request());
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

      $domesticContacts = [
          ['label' => 'General Trade', 'email' => $emailGetra],
          ['label' => 'Modern Trade', 'email' => $emailMotra],
          ['label' => 'E-commerce', 'email' => $emailEcom],
          ['label' => 'Food Service', 'email' => $emailFopro],
          ['label' => 'F&B Services', 'email' => $emailFobev],
      ];
   @endphp

   <section class="py-5 mb-5">
      <div class="container">
         <h1 class="display-5 fw-bold">{!! RichText::inline($secHeader?->translated('title') ?: __('ui.contact.heading')) !!}</h1>
         <p class="lead mb-5">{!! RichText::inline($secHeader?->translated('subtitle') ?: __('ui.contact.lead')) !!}</p>

         @if (session('contact_success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
               {{ session('contact_success') }}
               <button type="button" class="btn-close" data-bs-dismiss="alert"
                  aria-label="{{ __('ui.common.close') }}"></button>
            </div>
         @endif

         <form id="contact-form" method="post" action="{{ route('contact.store') }}" class="vstack row-gap-4"
            data-captcha-refresh-url="{{ route('contact.captcha') }}"
            data-captcha-verify-url="{{ route('contact.captcha.verify') }}"
            data-captcha-hint="{{ __('ui.contact.captcha_hint') }}"
            data-captcha-invalid="{{ __('ui.validation.captcha_invalid') }}">
            @csrf

            {{-- Honeypot anti-bot tersembunyi --}}
            <div class="visually-hidden" aria-hidden="true">
               <label for="contactWebsite">Website</label>
               <input type="text" id="contactWebsite" name="website" value="" tabindex="-1" autocomplete="off">
            </div>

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

            {{-- Verifikasi Keamanan Lokal (CAPTCHA Matematika SVG) --}}
            <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 pt-2">
               <div class="flex-grow-1" style="max-width: 460px;">
                  <label for="captchaAnswer" class="form-label fw-semibold">{{ __('ui.contact.captcha_label') }}</label>
                  <div class="d-flex flex-wrap align-items-center gap-2">
                     <div id="captchaSvgBox"
                        class="contact-captcha-box d-inline-flex align-items-center justify-content-center border bg-body-tertiary px-2">
                        {!! $captcha['svg'] !!}
                     </div>
                     <button type="button" id="captchaRefreshBtn" class="btn btn-outline-secondary rounded-0"
                        aria-label="{{ __('ui.contact.captcha_refresh') }}"
                        title="{{ __('ui.contact.captcha_refresh') }}">
                        <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                     </button>
                     <input type="text" inputmode="numeric" pattern="[0-9]*" id="captchaAnswer" name="captcha_answer"
                        class="form-control rounded-0 shadow-none @error('captcha_answer') is-invalid @enderror {{ $captcha['verified'] ? 'is-valid' : '' }}"
                        style="width: 140px;" placeholder="{{ __('ui.contact.captcha_placeholder') }}" autocomplete="off"
                        @readonly($captcha['verified']) aria-describedby="captchaStatus"
                        @error('captcha_answer') aria-invalid="true" @enderror>
                     <button type="button" id="captchaVerifyBtn" class="btn btn-outline rounded-0 px-3"
                        @disabled($captcha['verified'])>
                        {{ __('ui.contact.captcha_verify') }}
                     </button>
                  </div>
                  <div id="captchaStatus" role="status" aria-live="polite"
                     class="small mt-2 @error('captcha_answer') text-danger @else {{ $captcha['verified'] ? 'text-success' : 'text-body-secondary' }} @enderror">
                     @error('captcha_answer')
                        {{ $message }}
                     @elseif ($captcha['verified'])
                        <i class="bi bi-check-circle-fill me-1"
                           aria-hidden="true"></i>{{ __('ui.contact.captcha_verified') }}
                     @else
                        {{ __('ui.contact.captcha_hint') }}
                     @enderror
                  </div>
               </div>

               <div class="text-md-end flex-shrink-0" style="min-width: 240px;">
                  <button type="submit" id="contactSubmitBtn" class="btn btn-outline rounded-0 px-5 w-100"
                     style="max-width: 400px;" @disabled(!$captcha['verified'])>
                     <i class="bi bi-send-fill me-2" aria-hidden="true"></i> {{ __('ui.contact.submit') }}
                  </button>
               </div>
            </div>
         </form>

         <hr class="opacity-100"
            style="--margin-hr: 6rem; margin-top: var(--margin-hr); margin-bottom: var(--margin-hr);">

         <div class="row row-gap-4 gx-xl-5">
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
                        <abbr title="{{ __('ui.common.phone_abbr') }}"
                           class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($phone1) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $phone1 }}
                        </a>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.phone_abbr') }}"
                           class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref($phone2) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ $phone2 }}
                        </a>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.fax_abbr') }}"
                           class="text-decoration-none"><strong>F</strong></abbr>.
                        <span>{{ SiteData::setting('fax') }}</span>
                     </li>
                     <li>
                        <abbr title="{{ __('ui.common.email_abbr') }}"
                           class="text-decoration-none"><strong>E</strong></abbr>.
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
               <address class="contact-sales-group mb-0">
                  <ul class="list-unstyled mb-0 contact-sales-list">
                     @foreach ($domesticContacts as $item)
                        <li class="contact-sales-item">
                           <span class="contact-sales-bullet" aria-hidden="true"></span>
                           <span class="contact-sales-label" lang="en">{{ $item['label'] }}</span>
                           <span class="contact-sales-sep" aria-hidden="true">:</span>
                           <a href="mailto:{{ $item['email'] }}"
                              class="contact-sales-email link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $item['email'] }}</a>
                        </li>
                     @endforeach
                  </ul>
               </address>
            </div><!-- end col -->
            <div class="col-auto d-none d-lg-block">
               <div class="vr h-100"></div>
            </div><!-- end col -->
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">{!! RichText::inline($secInternational?->translated('title') ?: __('ui.contact.international_sales')) !!}</h2>
               <address class="contact-sales-group mb-0">
                  <ul class="list-unstyled mb-0 contact-sales-list" style="--sales-label-width: auto;">
                     <li class="contact-sales-item">
                        <span class="contact-sales-bullet" aria-hidden="true"></span>
                        <span class="contact-sales-label" lang="en">International Business</span>
                        <span class="contact-sales-sep" aria-hidden="true">:</span>
                        <a href="mailto:{{ $emailInbus }}"
                           class="contact-sales-email link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ $emailInbus }}</a>
                     </li>
                  </ul>
               </address>
            </div><!-- end col -->
         </div><!-- end row -->
      </div>
   </section>
@endsection

@push('scripts')
   <script>
      (function() {
         'use strict';

         const form = document.getElementById('contact-form');
         const svgBox = document.getElementById('captchaSvgBox');
         const answerInput = document.getElementById('captchaAnswer');
         const verifyBtn = document.getElementById('captchaVerifyBtn');
         const refreshBtn = document.getElementById('captchaRefreshBtn');
         const statusEl = document.getElementById('captchaStatus');
         const submitBtn = document.getElementById('contactSubmitBtn');

         if (!form || !svgBox || !answerInput || !verifyBtn || !refreshBtn || !statusEl || !submitBtn) {
            return;
         }

         const refreshUrl = form.getAttribute('data-captcha-refresh-url') || '';
         const verifyUrl = form.getAttribute('data-captcha-verify-url') || '';
         const defaultHint = form.getAttribute('data-captcha-hint') || '';
         const invalidFallback = form.getAttribute('data-captcha-invalid') || '';
         const csrfInput = form.querySelector('input[name="_token"]');
         const csrfToken = csrfInput ? csrfInput.value : '';

         function setStatus(tone, text, withCheckIcon) {
            statusEl.className = 'small mt-2 ' + (
               tone === 'success' ? 'text-success' : (tone === 'error' ? 'text-danger' : 'text-body-secondary')
            );
            statusEl.replaceChildren();
            if (withCheckIcon) {
               const icon = document.createElement('i');
               icon.className = 'bi bi-check-circle-fill me-1';
               icon.setAttribute('aria-hidden', 'true');
               statusEl.appendChild(icon);
            }
            statusEl.appendChild(document.createTextNode(text));
         }

         function setVerifiedState(isVerified, message) {
            submitBtn.disabled = !isVerified;
            verifyBtn.disabled = isVerified;
            answerInput.readOnly = isVerified;
            answerInput.classList.toggle('is-valid', isVerified);
            if (isVerified) {
               answerInput.classList.remove('is-invalid');
               answerInput.removeAttribute('aria-invalid');
               setStatus('success', message, true);
            }
         }

         async function verifyCaptcha() {
            const answer = answerInput.value.trim();
            if (answer === '') {
               answerInput.classList.add('is-invalid');
               answerInput.setAttribute('aria-invalid', 'true');
               setStatus('error', invalidFallback, false);
               answerInput.focus();
               return;
            }

            verifyBtn.disabled = true;

            try {
               const response = await fetch(verifyUrl, {
                  method: 'POST',
                  headers: {
                     'Content-Type': 'application/json',
                     'Accept': 'application/json',
                     'X-CSRF-TOKEN': csrfToken,
                     'X-Requested-With': 'XMLHttpRequest'
                  },
                  body: JSON.stringify({
                     answer: answer
                  }),
                  credentials: 'same-origin'
               });

               const payload = await response.json();

               if (response.ok && payload && payload.verified === true) {
                  setVerifiedState(true, payload.message || '');
                  return;
               }

               submitBtn.disabled = true;
               verifyBtn.disabled = false;
               answerInput.classList.remove('is-valid');
               answerInput.classList.add('is-invalid');
               answerInput.setAttribute('aria-invalid', 'true');
               setStatus('error', (payload && payload.message) ? payload.message : invalidFallback, false);
               answerInput.select();
            } catch (_) {
               submitBtn.disabled = true;
               verifyBtn.disabled = false;
               setStatus('error', invalidFallback, false);
            }
         }

         async function refreshCaptcha() {
            refreshBtn.disabled = true;

            try {
               const response = await fetch(refreshUrl, {
                  headers: {
                     'Accept': 'application/json'
                  },
                  credentials: 'same-origin'
               });

               if (!response.ok) return;
               const payload = await response.json();
               if (payload && typeof payload.svg === 'string') {
                  svgBox.innerHTML = payload.svg;
               }

               answerInput.value = '';
               answerInput.readOnly = false;
               answerInput.classList.remove('is-valid', 'is-invalid');
               answerInput.removeAttribute('aria-invalid');
               verifyBtn.disabled = false;
               submitBtn.disabled = true;
               setStatus('neutral', defaultHint, false);
               answerInput.focus();
            } finally {
               refreshBtn.disabled = false;
            }
         }

         verifyBtn.addEventListener('click', verifyCaptcha);
         refreshBtn.addEventListener('click', refreshCaptcha);

         answerInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
               event.preventDefault();
               if (!answerInput.readOnly) {
                  verifyCaptcha();
               }
            }
         });

         answerInput.addEventListener('input', function() {
            if (!answerInput.readOnly) {
               answerInput.classList.remove('is-invalid');
               answerInput.removeAttribute('aria-invalid');
            }
         });
      })();
   </script>
@endpush
