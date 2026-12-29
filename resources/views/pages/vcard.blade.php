@use('App\Models\Brand')
@use('App\Support\Nav')
@use('App\Support\SiteData')

@php
   $siteName = SiteData::setting('app_name', 'id', 'INDRACO');
   $companyName = SiteData::setting('company_name', 'id', 'PT INDRACO GLOBAL INDONESIA');
   $officePhone = SiteData::setting('phone', 'id', '');
   $officePhone2 = SiteData::setting('phone_2', 'id', '');
   $officeEmail = SiteData::setting('email', 'id', '');
   $address = SiteData::setting('address', 'id', '');
   $mapsUrl = SiteData::setting('maps_url', 'id', '');
   $domainLabel = SiteData::setting('domain', 'id', 'www.indracoglobal.com');
   $websiteUrl = SiteData::setting('url', 'id', route('home', ['locale' => 'id']));
   $tagline = SiteData::setting('footer_tagline', 'id', 'Roasting Fine Exquisite Coffee Since 1971.');
   $copyrightYear = SiteData::setting('copyright_year', 'id', date('Y'));
   $faviconUrl = SiteData::brandingUrl('site_favicon');
   $logoLight = SiteData::brandingUrl('logo_main_light');
   $photoUrl = $vcard->photoUrl();
   $noImgLight = asset('assets/images/no-image.png');
@endphp
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="robots" content="noindex, nofollow">
   <title>{{ strtoupper($vcard->full_name) }} | {{ $siteName }}</title>
   <link rel="icon" href="{{ $faviconUrl }}" type="{{ SiteData::faviconMimeType($faviconUrl) }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons-1.13.1/bootstrap-icons.min.css') }}">
   <link rel="stylesheet" href="{{ asset('assets/fonts/myFont.css') }}">
   <link rel="stylesheet" href="{{ SiteData::assetUrl('assets/css/indraco.css') }}">
   <style>
      body.vcard-page {
         background-color: #5b5b5b;
         color: #2c2c2c;
         min-height: 100vh;
      }

      .vcard-sheet {
         max-width: 460px;
         width: 100%;
         margin: 0 auto;
         background-color: #ffffff;
         box-shadow: 0 12px 32px rgba(0, 0, 0, 0.22);
      }

      .vcard-avatar {
         width: 168px;
         height: 168px;
         border-radius: 50%;
         overflow: hidden;
         display: flex;
         align-items: center;
         justify-content: center;
         background-color: #f3f3f3;
         border: 1px solid rgba(0, 0, 0, 0.08);
      }

      .vcard-avatar-fallback {
         width: 52%;
         height: 52%;
         opacity: 0.6;
      }

      .vcard-actions {
         background-color: #3a3a3a;
         color: #ffffff;
      }

      .vcard-action-link {
         color: #ffffff;
         text-decoration: none;
         transition: background-color 0.2s ease, opacity 0.2s ease;
      }

      .vcard-action-link:hover,
      .vcard-action-link:focus-visible {
         background-color: rgba(255, 255, 255, 0.08);
         color: #ffffff;
      }

      .vcard-contacts {
         background-color: #464646;
         color: #f4f4f4;
      }

      .vcard-contact-icon {
         width: 1.5rem;
         text-align: center;
         font-size: 1.15rem;
         color: #d6d6d6;
         flex-shrink: 0;
      }

      .vcard-contact-sub {
         color: #b5b5b5;
         font-size: 0.82rem;
      }

      .vcard-contact-link {
         color: #ffffff;
         text-decoration: none;
      }

      .vcard-contact-link:hover,
      .vcard-contact-link:focus-visible {
         text-decoration: underline;
         color: #ffffff;
      }

      .vcard-map-link {
         color: #c8c8c8;
         text-decoration: none;
         font-size: 0.82rem;
      }

      .vcard-map-link:hover,
      .vcard-map-link:focus-visible {
         color: #ffffff;
         text-decoration: underline;
      }

      .vcard-brand-grid {
         display: grid;
         grid-template-columns: repeat(2, minmax(0, 1fr));
         gap: 0.5rem 1.5rem;
      }

      .vcard-brand-link {
         color: #3f3f3f;
         text-decoration: none;
         display: inline-flex;
         align-items: center;
         gap: 0.35rem;
      }

      .vcard-brand-link:hover,
      .vcard-brand-link:focus-visible {
         color: var(--indraco-color);
      }

      @media (prefers-reduced-motion: reduce) {
         .vcard-action-link {
            transition: none;
         }
      }
   </style>
</head>

<body class="vcard-page d-flex flex-column py-0 py-sm-4 px-0 px-sm-3">
   @include('partials.page-progress')
   <a href="#main-content" class="skip-link visually-hidden-focusable btn btn-primary btn-sm">
      Langsung ke konten utama
   </a>

   <main id="main-content" class="vcard-sheet my-auto" tabindex="-1">
      {{-- Bagian Atas: Logo & Profil Karyawan --}}
      <header class="text-center p-4 p-sm-5">
         <div class="mb-4">
            <a href="{{ route('home', ['locale' => 'id']) }}" target="_blank" rel="noopener noreferrer"
               class="d-inline-block text-decoration-none" aria-label="Beranda {{ $siteName }}">
               <img src="{{ $logoLight }}" alt="Logo INDRACO" class="h-auto" style="max-width: 170px;">
            </a>
         </div>

         <div class="vcard-avatar mx-auto mb-3">
            @if ($photoUrl)
               <img src="{{ $photoUrl }}" alt="Foto {{ $vcard->full_name }}" class="w-100 h-100 object-fit-cover">
            @else
               <img src="{{ $noImgLight }}" alt="" aria-hidden="true"
                  class="vcard-avatar-fallback object-fit-contain">
            @endif
         </div>

         <h1 class="h3 fw-bold mb-1 text-dark">{{ $vcard->full_name }}</h1>
         <p class="small text-secondary mb-0">{{ $companyName }}</p>
         <p class="small text-secondary mb-0">{{ $vcard->job_title }}</p>
      </header>

      {{-- Bar Aksi Cepat: Brosur, Situs Web, Simpan Kontak (.vcf) --}}
      <nav aria-label="Aksi cepat kartu nama" class="vcard-actions">
         <div class="row g-0 text-center">
            <div class="col-4">
               <a href="{{ route('downloads', ['locale' => 'id']) }}" target="_blank" rel="noopener noreferrer"
                  class="vcard-action-link d-flex flex-column align-items-center justify-content-center py-3 px-2 h-100">
                  <i class="bi bi-book fs-5 mb-1" aria-hidden="true"></i>
                  <span class="text-uppercase fw-medium" style="font-size: 0.72rem; letter-spacing: 0.04em;"
                     lang="en">
                     Brochures
                  </span>
               </a>
            </div>
            <div class="col-4 border-start border-end border-light border-opacity-10">
               <a href="{{ route('home', ['locale' => 'id']) }}" target="_blank" rel="noopener noreferrer"
                  class="vcard-action-link d-flex flex-column align-items-center justify-content-center py-3 px-2 h-100">
                  <i class="bi bi-globe fs-5 mb-1" aria-hidden="true"></i>
                  <span class="text-uppercase fw-medium" style="font-size: 0.72rem; letter-spacing: 0.04em;"
                     lang="en">
                     Website
                  </span>
               </a>
            </div>
            <div class="col-4">
               <a href="{{ $vcard->vcfUrl() }}" data-no-progress
                  class="vcard-action-link d-flex flex-column align-items-center justify-content-center py-3 px-2 h-100">
                  <i class="bi bi-person-plus fs-5 mb-1" aria-hidden="true"></i>
                  <span class="text-uppercase fw-medium" style="font-size: 0.72rem; letter-spacing: 0.04em;"
                     lang="en">
                     Save Contact
                  </span>
               </a>
            </div>
         </div>
      </nav>

      {{-- Detail Kontak --}}
      <section aria-labelledby="vcard-contact-heading" class="vcard-contacts p-4 p-sm-5">
         <h2 id="vcard-contact-heading" class="visually-hidden">Informasi Kontak</h2>
         <address class="mb-0 d-flex flex-column gap-4">
            <div class="d-flex align-items-start gap-3">
               <span class="vcard-contact-icon mt-1" aria-hidden="true">
                  <i class="bi bi-phone"></i>
               </span>
               <div class="min-w-0">
                  <div>
                     <a href="{{ $vcard->telHref() }}" class="vcard-contact-link fw-medium">
                        {{ $vcard->phone }}
                     </a>
                  </div>
                  <div class="vcard-contact-sub" lang="en">Mobile</div>
               </div>
            </div>

            @if ($officePhone !== '')
               <div class="d-flex align-items-start gap-3">
                  <span class="vcard-contact-icon mt-1" aria-hidden="true">
                     <i class="bi bi-telephone"></i>
                  </span>
                  <div class="min-w-0">
                     <div>
                        <a href="{{ Nav::telHref($officePhone) }}" class="vcard-contact-link fw-medium">
                           {{ $officePhone }}
                        </a>
                     </div>
                     <div class="vcard-contact-sub" lang="en">Office</div>
                  </div>
               </div>
            @endif

            <div class="d-flex align-items-start gap-3">
               <span class="vcard-contact-icon mt-1" aria-hidden="true">
                  <i class="bi bi-envelope"></i>
               </span>
               <div class="min-w-0">
                  <div class="text-break">
                     <a href="mailto:{{ $vcard->email }}" class="vcard-contact-link fw-medium">
                        {{ $vcard->email }}
                     </a>
                  </div>
                  <div class="vcard-contact-sub" lang="en">Email</div>
               </div>
            </div>

            @if ($address !== '')
               <div class="d-flex align-items-start gap-3">
                  <span class="vcard-contact-icon mt-1" aria-hidden="true">
                     <i class="bi bi-geo-alt"></i>
                  </span>
                  <div class="min-w-0">
                     <div class="small lh-base">{{ $address }}</div>
                     @if ($mapsUrl !== '')
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="vcard-map-link d-inline-block mt-1" lang="en">
                           Show on map
                        </a>
                     @endif
                  </div>
               </div>
            @endif

            <div class="d-flex align-items-start gap-3">
               <span class="vcard-contact-icon mt-1" aria-hidden="true">
                  <i class="bi bi-globe"></i>
               </span>
               <div class="min-w-0">
                  <div class="text-break">
                     <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer"
                        class="vcard-contact-link fw-medium">
                        {{ $domainLabel }}
                     </a>
                  </div>
                  <div class="vcard-contact-sub" lang="en">Website</div>
               </div>
            </div>
         </address>
      </section>

      {{-- Bagian Bawah: Logo, Tautan Merek, Kontak Perusahaan & Hak Cipta --}}
      <section class="p-4 p-sm-5 text-dark">
         <div class="mb-5">
            <img src="{{ $logoLight }}" alt="Logo INDRACO" class="h-auto mb-1" style="max-width: 190px;">
            <p class="small text-secondary mb-0" lang="en">{{ $tagline }}</p>
         </div>

         <div class="mb-5">
            <h2 class="h6 fw-bold mb-2 text-dark" lang="en">Links :</h2>
            <nav aria-label="Tautan cepat perusahaan">
               <ul class="list-unstyled small mb-0">
                  <li>
                     <a href="{{ route('links', ['locale' => 'id']) }}" target="_blank" rel="noopener noreferrer"
                        class="vcard-brand-link">
                        <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                        <span lang="en">Linktree</span>
                     </a>
                  </li>
               </ul>
            </nav>
         </div>

         @if ($brands->isNotEmpty())
            <div class="mb-5">
               <h2 class="h6 fw-bold mb-2 text-dark" lang="en">Our Products :</h2>
               <nav aria-label="Tautan merek produk">
                  <ul class="list-unstyled vcard-brand-grid small mb-0">
                     @foreach ($brands as $brand)
                        @php
                           $brandHref =
                               $brand->layout_type === Brand::LAYOUT_SUPRESSO
                                   ? route('products.supresso', ['locale' => 'id'])
                                   : route('products.non-supresso', ['locale' => 'id', 'brand' => $brand->slug]);
                        @endphp
                        <li>
                           <a href="{{ $brandHref }}" target="_blank" rel="noopener noreferrer"
                              class="vcard-brand-link">
                              <i class="bi bi-chevron-right small" aria-hidden="true"></i>
                              <span>{{ $brand->name }}</span>
                           </a>
                        </li>
                     @endforeach
                  </ul>
               </nav>
            </div>
         @endif

         <div>
            <h2 class="h6 fw-bold mb-2 text-dark" lang="en">Contact Us :</h2>
            <address class="small text-secondary mb-0 lh-base">
               <div class="fw-medium text-dark">{{ $companyName }}</div>
               @if ($address !== '')
                  <div class="mb-2">
                     @if ($mapsUrl !== '')
                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                           {{ $address }}
                        </a>
                     @else
                        <span>{{ $address }}</span>
                     @endif
                  </div>
               @endif
               @if ($officePhone !== '' || $officePhone2 !== '')
                  <div>
                     T.
                     @if ($officePhone !== '')
                        <a href="{{ Nav::telHref($officePhone) }}"
                           class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                           {{ $officePhone }}
                        </a>
                     @endif
                     @if ($officePhone !== '' && $officePhone2 !== '')
                        <span>, </span>
                     @endif
                     @if ($officePhone2 !== '')
                        <a href="{{ Nav::telHref($officePhone2) }}"
                           class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                           {{ $officePhone2 }}
                        </a>
                     @endif
                  </div>
               @endif
               @if ($officeEmail !== '')
                  <div class="mb-2">
                     E.
                     <a href="mailto:{{ $officeEmail }}"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        {{ $officeEmail }}
                     </a>
                  </div>
               @endif
               <div>
                  <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer"
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                     {{ $domainLabel }}
                  </a>
               </div>
            </address>
         </div>
      </section>

      <footer class="border-top text-center py-3 px-4 small text-secondary">
         &copy; {{ $copyrightYear }} INDRACO. <span lang="en">All rights reserved.</span>
      </footer>
   </main>
</body>

</html>
