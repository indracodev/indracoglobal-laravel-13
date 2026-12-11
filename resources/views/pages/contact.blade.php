@extends('layouts.app')

@use('App\Support\Nav')

@section('title', 'Kontak')

@section('content')
   <section class="py-5 mb-5">
      <div class="container">
         <h1 class="display-5 fw-bold">Hubungi Kami</h1>
         <p class="lead mb-5">Kami mudah dijangkau dan akan senang mendengar kabar atau informasi dari Anda.</p>

         <form id="contact-form" method="post" class="vstack row-gap-4">
            @csrf
            <div>
               <label for="name" class="form-label fw-semibold">Nama*</label>
               <input type="text"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none" id="name"
                  name="name" required placeholder="Masukkan nama lengkap Anda (wajib)">
            </div>
            <div>
               <label for="email" class="form-label fw-semibold">Surel*</label>
               <input type="email"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none" id="email"
                  name="email" required placeholder="Masukkan alamat surel Anda (wajib)">
            </div>
            <div>
               <label for="phone" class="form-label fw-semibold">Telepon</label>
               <input type="tel"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none" id="phone"
                  name="phone" placeholder="Masukkan nomor telepon Anda yang bisa dihubungi">
            </div>
            <div>
               <label for="title" class="form-label fw-semibold">Judul*</label>
               <input type="text"
                  class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none" id="title"
                  name="title" required placeholder="Masukkan judul pesan Anda (wajib)">
            </div>
            <div>
               <label for="message" class="form-label fw-semibold">Pesan*</label>
               <textarea class="form-control rounded-0 border-start-0 border-top-0 border-end-0 px-0 shadow-none"
                  id="message" name="message" rows="3" required></textarea>
            </div>
            <div class="text-end">
               <button type="submit" class="btn btn-outline rounded-0 px-5 w-100" style="max-width: 400px;">
                  <i class="bi bi-send-fill me-2" aria-hidden="true"></i> Kirim
               </button>
            </div>
         </form>

         <hr class="opacity-100"
            style="--margin-hr: 6rem; margin-top: var(--margin-hr); margin-bottom: var(--margin-hr);">

         <div class="row row-gap-4 gx-xxl-5">
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">{{ config('company.company') }}</h2>
               <address class="mb-0">
                  <ul class="list-unstyled mb-0">
                     <li class="mb-4">
                        <a href="{{ config('company.maps_url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ config('company.address') }}
                        </a>
                     </li>
                     <li>
                        <abbr title="Telepon" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref(config('company.phone')) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ config('company.phone') }}
                        </a>
                     </li>
                     <li>
                        <abbr title="Telepon" class="text-decoration-none"><strong>T</strong></abbr>.
                        <a href="{{ Nav::telHref(config('company.phone_2')) }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ config('company.phone_2') }}
                        </a>
                     </li>
                     <li>
                        <abbr title="Faksimile" class="text-decoration-none"><strong>F</strong></abbr>.
                        <span>{{ config('company.fax') }}</span>
                     </li>
                     <li>
                        <abbr title="Surel" class="text-decoration-none"><strong>E</strong></abbr>.
                        <a href="mailto:{{ config('company.email') }}"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ config('company.email') }}
                        </a>
                     </li>
                     <li class="mt-4">
                        <a href="{{ config('company.url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                           {{ config('company.domain') }}
                        </a>
                     </li>
                  </ul>
               </address>
            </div><!-- end col -->
            <div class="col-auto d-none d-lg-block">
               <div class="vr h-100"></div>
            </div><!-- end col -->
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">Kontak Penjualan Domestik</h2>
               <address class="mb-0">
                  <ul class="list-unstyled mb-0 vstack row-gap-2">
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">General Trade</span>: <a href="mailto:{{ config('company.emails.getra') }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ config('company.emails.getra') }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">Modern Trade</span>: <a href="mailto:{{ config('company.emails.motra') }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ config('company.emails.motra') }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">E-commerce</span>: <a href="mailto:{{ config('company.emails.ecom') }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ config('company.emails.ecom') }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">Food Service</span>: <a href="mailto:{{ config('company.emails.fopro') }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ config('company.emails.fopro') }}</a></span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">F&amp;B Services</span>: <a href="mailto:{{ config('company.emails.fobev') }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ config('company.emails.fobev') }}</a></span>
                     </li>
                  </ul>
               </address>
            </div><!-- end col -->
            <div class="col-auto d-none d-lg-block">
               <div class="vr h-100"></div>
            </div><!-- end col -->
            <div class="col-12 col-lg">
               <h2 class="fs-5 fw-bold mb-4">Kontak Penjualan Internasional</h2>
               <address class="mb-0">
                  <ul class="list-unstyled mb-0 vstack row-gap-2">
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span><span lang="en">International Business</span>: <a href="mailto:{{ config('company.emails.inbus') }}"
                              class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">{{ config('company.emails.inbus') }}</a></span>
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
      (function () {
         'use strict';

         const contactForm = document.getElementById('contact-form');
         if (!contactForm) return;

         contactForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (contactForm.reportValidity()) {
               contactForm.reset();
            }
         });
      })();
   </script>
@endpush
