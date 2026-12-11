@use('App\Support\Nav')
@use('App\Support\SiteData')

@php
   $phone1 = SiteData::setting('phone');
   $phone2 = SiteData::setting('phone_2');
   $email = SiteData::setting('email');
@endphp

<footer class="bg-body-tertiary small">
   <div class="container">
      <div class="row py-5 row-gap-5 gx-lg-5 justify-content-lg-between">
         <div class="col-12 col-lg-auto order-lg-1">
            <div class="vstack h-100">
               <div class="small mb-lg-auto">
                  <img src="{{ asset('template/assets/images/logo-indraco-dark.png') }}"
                     data-img-theme-light="{{ asset('template/assets/images/logo-indraco-dark.png') }}"
                     data-img-theme-dark="{{ asset('template/assets/images/logo-indraco-light.png') }}"
                     alt="Logo INDRACO" loading="lazy" decoding="async" class="w-100 h-auto" style="max-width: 40ch;">
                  <p lang="en">{{ SiteData::setting('footer_tagline', null, 'INDRACO roasting fine exquisite coffee since 1971.') }}</p>
               </div>
               <x-sosmed />
            </div>
         </div>
         <div class="col-12 col-md-6 col-lg-auto order-lg-3">
            <h2 class="fs-6 fw-bold mb-3">HUBUNGI KAMI</h2>
            <address class="mb-0">
               <ul class="list-unstyled mb-0">
                  <li class="mb-4">
                     <a href="{{ SiteData::setting('maps_url') }}" target="_blank" rel="noopener noreferrer"
                        class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                        {{ SiteData::setting('address') }}
                     </a>
                  </li>
                  <li>
                     <abbr title="Telepon" class="text-decoration-none"><strong>T</strong></abbr>.
                     <a href="{{ Nav::telHref($phone1) }}"
                        class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                        {{ $phone1 }}
                     </a>
                  </li>
                  <li>
                     <abbr title="Telepon" class="text-decoration-none"><strong>T</strong></abbr>.
                     <a href="{{ Nav::telHref($phone2) }}"
                        class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                        {{ $phone2 }}
                     </a>
                  </li>
                  <li>
                     <abbr title="Faksimile" class="text-decoration-none"><strong>F</strong></abbr>.
                     <span>{{ SiteData::setting('fax') }}</span>
                  </li>
                  <li>
                     <abbr title="Surel" class="text-decoration-none"><strong>E</strong></abbr>.
                     <a href="mailto:{{ $email }}"
                        class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                        {{ $email }}
                     </a>
                  </li>
               </ul>
            </address>
         </div>
         <div class="col-12 col-md-6 col-lg-auto order-lg-2">
            <h2 class="fs-6 fw-bold mb-3">LAMAN PRODUK</h2>
            <nav aria-label="Laman produk">
               <ul class="nav row-gap-2 column-gap-3 d-lg-grid row-gap-lg-3 column-gap-lg-4 column-gap-xxl-5"
                  style="grid-template-columns: repeat(2, 1fr);">
                  <li>
                     <a href="{{ route('products.supresso') }}"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        <span>Supresso</span>
                     </a>
                  </li>
                  @foreach ([
                     'balicafe' => 'BaliCafé',
                     'ucafe' => 'UCAFÉ',
                     'rasa-sayang' => 'Rasa Sayang',
                     'tugu-buaya' => 'Tugu Buaya',
                     'uang-emas' => 'Uang Emas',
                     'brochoco' => 'BROCHOCO',
                     'jaheku' => 'Jaheku',
                     'intirasa' => 'intiRasa',
                     'hao-cafe' => 'Hao Cafe',
                  ] as $brandSlug => $brandLabel)
                     <li>
                        <a href="{{ route('products.non-supresso', ['brand' => $brandSlug]) }}"
                           class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                           <i class="bi bi-chevron-right" aria-hidden="true"></i>
                           <span>{{ $brandLabel }}</span>
                        </a>
                     </li>
                  @endforeach
               </ul>
            </nav>
         </div>
      </div>
   </div>
   <hr class="m-0">
   <div class="container pt-3" style="padding-bottom: 2rem;">
      <div class="row g-3">
         <div class="col-12 col-lg-auto order-lg-2">
            <div class="text-body-secondary">
               Hak cipta &copy; {{ SiteData::setting('copyright_year') }} <strong>{{ SiteData::setting('app_name') }}</strong>. Semua hak
               dilindungi undang-undang.
            </div>
         </div>
         <div class="col-12 col-lg order-lg-1">
            <nav aria-label="Tautan kebijakan dan ketentuan">
               <ul class="nav text-capitalize last-vr-none">
                  <li>
                     <a href="{{ route('privacy') }}"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        {{ __('ui.nav.privacy') }}
                     </a>
                  </li>
                  <li>
                     <a href="{{ route('terms') }}"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        {{ __('ui.nav.terms') }}
                     </a>
                  </li>
                  <li>
                     <a href="{{ route('admin.dashboard') }}"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        {{ __('ui.nav.dashboard') }}
                     </a>
                  </li>
               </ul>
            </nav>
         </div>
      </div>
   </div>
</footer>
