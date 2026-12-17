@use('App\Models\Brand')
@use('App\Support\Nav')
@use('App\Support\SiteData')

@php
   $phone1 = SiteData::setting('phone');
   $phone2 = SiteData::setting('phone_2');
   $email = SiteData::setting('email');
   $footerLogoLight = SiteData::brandingUrl('logo_footer_light');
   $footerLogoDark = SiteData::brandingUrl('logo_footer_dark');
@endphp

<footer class="bg-body-tertiary small">
   <div class="container">
      <div class="row py-5 row-gap-5 gx-lg-5 justify-content-lg-between">
         <div class="col-12 col-lg-auto order-lg-1">
            <div class="vstack h-100">
               <div class="small mb-lg-auto">
                  <img src="{{ $footerLogoLight }}"
                     data-img-theme-light="{{ $footerLogoLight }}"
                     data-img-theme-dark="{{ $footerLogoDark }}" alt="Logo INDRACO"
                     loading="lazy" decoding="async" class="w-100 h-auto" style="max-width: 40ch;">
                  <p lang="en">
                     {{ SiteData::setting('footer_tagline', null, 'INDRACO roasting fine exquisite coffee since 1971.') }}
                  </p>
               </div>
               <x-sosmed />
            </div>
         </div>
         <div class="col-12 col-md-6 col-lg-auto order-lg-3">
            <h2 class="fs-6 fw-bold mb-3 text-uppercase">{{ __('ui.common.contact_us') }}</h2>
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
                     <a href="mailto:{{ $email }}"
                        class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
                        {{ $email }}
                     </a>
                  </li>
               </ul>
            </address>
         </div>
         <div class="col-12 col-md-6 col-lg-auto order-lg-2">
            <h2 class="fs-6 fw-bold mb-3 text-uppercase">{{ __('ui.nav.product_pages') }}</h2>
            @php
               $firstNonSupressoSlug = ($siteBrands ?? collect())
                   ->first(static fn (Brand $b): bool => $b->layout_type !== Brand::LAYOUT_SUPRESSO)
                   ?->slug;
            @endphp
            <nav aria-label="{{ __('ui.nav.product_pages') }}">
               <ul class="nav row-gap-2 column-gap-3 d-lg-grid row-gap-lg-3 column-gap-lg-4 column-gap-xxl-5"
                  style="grid-template-columns: repeat(2, 1fr);">
                  @foreach ($siteBrands ?? collect() as $brand)
                     @php
                        $isSupresso = $brand->layout_type === Brand::LAYOUT_SUPRESSO;
                        $brandHref = $isSupresso
                            ? route('products.supresso')
                            : route('products.non-supresso', ['brand' => $brand->slug]);
                        $isBrandActive = $isSupresso
                            ? Nav::isActive('products.supresso')
                            : (Nav::isActive('products.non-supresso', ['brand' => $brand->slug])
                                || (request()->routeIs('products.non-supresso')
                                    && ! request()->filled('brand')
                                    && $brand->slug === $firstNonSupressoSlug));
                     @endphp
                     <li>
                        <a href="{{ $brandHref }}" @if ($isBrandActive) aria-current="page" @endif
                           class="link-body-emphasis text-decoration-none link-opacity-50-hover {{ $isBrandActive ? 'active' : '' }}">
                           <i class="bi bi-chevron-right" aria-hidden="true"></i>
                           <span>{{ $brand->name }}</span>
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
               {{ __('ui.common.copyright') }} &copy; {{ SiteData::setting('copyright_year') }}
               <strong>{{ SiteData::setting('app_name') }}</strong>. {{ __('ui.common.all_rights_reserved') }}
            </div>
         </div>
         <div class="col-12 col-lg order-lg-1">
            <nav aria-label="{{ __('ui.nav.policy_links') }}">
               <ul class="nav text-capitalize last-vr-none">
                  <li>
                     <a href="{{ route('privacy') }}" {{ Nav::ariaCurrent('privacy') }}
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover {{ Nav::activeClass('privacy') }}">
                        {{ __('ui.nav.privacy') }}
                     </a>
                  </li>
                  <li>
                     <a href="{{ route('terms') }}" {{ Nav::ariaCurrent('terms') }}
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover {{ Nav::activeClass('terms') }}">
                        {{ __('ui.nav.terms') }}
                     </a>
                  </li>
                  <li>
                     <a href="{{ route('admin.dashboard') }}"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        {{ __('ui.nav.dashboard') }}
                     </a>
                  </li>
                  <li>
                     <a href="{{ route('links') }}" target="_blank" rel="noopener noreferrer"
                        class="link-body-emphasis text-decoration-none link-opacity-50-hover">
                        {{ __('ui.nav.links') }}
                     </a>
                  </li>
               </ul>
            </nav>
         </div>
      </div>
   </div>
</footer>
