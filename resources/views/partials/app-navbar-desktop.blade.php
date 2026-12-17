@use('App\Models\Brand')
@use('App\Support\Nav')
@use('App\Support\SiteData')

@php
   $consumerBrands = $siteBrands ?? collect();
   $foodserviceItems = $siteFoodservices ?? collect();
   $equipmentCategories = $siteEquipmentCategories ?? collect();
   $warrantyUrl = SiteData::setting('warranty_url');
   $isIndonesian = app()->getLocale() === 'id';
   $navbarLogoLight = SiteData::brandingUrl('logo_navbar_light');
   $navbarLogoDark = SiteData::brandingUrl('logo_navbar_dark');
@endphp

<nav class="navbar navbar-expand d-none d-lg-block" aria-label="{{ __('ui.nav.main_label') }}"
   style="--bs-navbar-padding-y: 2rem;">
   <div class="container mb-3">
      <a href="{{ route('home') }}" class="navbar-brand d-flex p-0">
         <img src="{{ $navbarLogoLight }}"
            data-img-theme-light="{{ $navbarLogoLight }}"
            data-img-theme-dark="{{ $navbarLogoDark }}" alt="Logo INDRACO"
            class="w-100 h-auto" style="max-width: 320px;">
      </a>
      <div class="navbar-collapse">
         <div class="d-flex ms-auto last-vr-none small">
            <x-link-indracostore />
            <x-en-sub-toggle />
            <x-id-sub-toggle />
         </div>
      </div>
   </div>
   <div class="container">
      <ul class="nav last-vr-none" style="--vr-gap: 16px;">
         <li>
            <a href="{{ route('about') }}" data-nav {{ Nav::ariaCurrent('about') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('about') }}">
               {{ __('ui.nav.about') }}
            </a>
         </li>
         <li class="dropdown" data-mega-dropdown>
            <a href="{{ route('products.index') }}" data-nav {{ Nav::ariaCurrent('products.index') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('products.index') }}"
               data-mega-toggle aria-expanded="false" aria-haspopup="true" aria-controls="mega-menu-produk">
               {{ __('ui.nav.products') }}
            </a>
            <div id="mega-menu-produk" class="dropdown-menu rounded-0 border-start-0 border-top-0 border-end-0">
               <div class="container">
                  <p class="fs-5 fw-bold mb-2">{{ __('ui.nav.our_products') }}</p>
                  <hr class="border-body">
                  <div class="d-flex h-100 last-vr-none">
                     <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                        <a href="{{ route('products.index') }}"
                           class="nav-link link-body-emphasis link-opacity-50-hover px-0 active"
                           id="v-pills-product-consumen-tab" data-mega-tab data-bs-target="#v-pills-product-consumen"
                           role="tab" aria-controls="v-pills-product-consumen" aria-selected="true">
                           {{ __('ui.nav.consumer_products') }}
                        </a>
                        <a href="{{ route('foodservice') }}" {{ Nav::ariaCurrent('foodservice') }}
                           class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                           id="v-pills-product-foodservice-tab" data-mega-tab
                           data-bs-target="#v-pills-product-foodservice" role="tab"
                           aria-controls="v-pills-product-foodservice" aria-selected="false">
                           {{ __('ui.nav.foodservice') }}
                        </a>
                        <a href="{{ route('equipment') }}" {{ Nav::ariaCurrent('equipment') }}
                           class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                           id="v-pills-product-machines-tab" data-mega-tab data-bs-target="#v-pills-product-machines"
                           role="tab" aria-controls="v-pills-product-machines" aria-selected="false">
                           {{ __('ui.nav.equipment') }}
                        </a>
                     </div>
                     <div class="tab-content w-100">
                        <div class="tab-pane fade h-100 show active" id="v-pills-product-consumen" role="tabpanel"
                           aria-labelledby="v-pills-product-consumen-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 @php
                                    $firstNonSupressoSlug = $consumerBrands->first(
                                        static fn(Brand $b): bool => $b->layout_type !== Brand::LAYOUT_SUPRESSO,
                                    )?->slug;
                                 @endphp
                                 @foreach ($consumerBrands as $brand)
                                    @php
                                       $isSupresso = $brand->layout_type === Brand::LAYOUT_SUPRESSO;
                                       $brandHref = $isSupresso
                                           ? route('products.supresso')
                                           : route('products.non-supresso', ['brand' => $brand->slug]);
                                       $isBrandActive = $isSupresso
                                           ? Nav::isActive('products.supresso')
                                           : Nav::isActive('products.non-supresso', ['brand' => $brand->slug]) ||
                                               (request()->routeIs('products.non-supresso') &&
                                                   !request()->filled('brand') &&
                                                   $brand->slug === $firstNonSupressoSlug);
                                    @endphp
                                    <a href="{{ $brandHref }}"
                                       @if ($isBrandActive) aria-current="page" @endif
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-product-consumen-{{ $brand->slug }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-product-consumen-{{ $brand->slug }}" role="tab"
                                       aria-controls="v-pills-product-consumen-{{ $brand->slug }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $brand->name }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($consumerBrands as $brand)
                                    @php
                                       $thumbs = is_array($brand->mega_menu_thumbnails)
                                           ? $brand->mega_menu_thumbnails
                                           : [];
                                    @endphp
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-product-consumen-{{ $brand->slug }}" role="tabpanel"
                                       aria-labelledby="v-pills-product-consumen-{{ $brand->slug }}-tab"
                                       tabindex="0">
                                       <div class="vstack h-100">
                                          <p class="fs-3 text-capitalize d-flex gap-2 align-items-center lh-1">
                                             <span class="fw-bold">{{ $brand->name }}</span>
                                             <span class="vr"></span>
                                             @if ($brand->category)
                                                <span class="fw-thin">{{ $brand->category->translated('name') }}</span>
                                             @endif
                                          </p>
                                          <p>{{ $brand->translated('description') }}</p>
                                          <div class="brand-thumbnails mt-auto">
                                             @for ($i = 0; $i < 3; $i++)
                                                @php $thumbUrl = SiteData::mediaUrl($thumbs[$i] ?? null); @endphp
                                                <div class="ratio ratio-1x1 w-100 bg-body-tertiary">
                                                   <x-image-slot :src="$thumbUrl" img-class="object-fit-cover"
                                                      fallback-class="object-fit-contain top-50 start-50 translate-middle w-50" />
                                                </div>
                                             @endfor
                                          </div>
                                       </div>
                                    </div>
                                 @endforeach
                              </div>
                           </div>

                        </div>
                        <div class="tab-pane fade h-100" id="v-pills-product-foodservice" role="tabpanel"
                           aria-labelledby="v-pills-product-foodservice-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 @foreach ($foodserviceItems as $item)
                                    <a href="{{ route('foodservice') }}#{{ $item->slug }}"
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-product-foodservice-{{ $item->slug }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-product-foodservice-{{ $item->slug }}"
                                       role="tab" aria-controls="v-pills-product-foodservice-{{ $item->slug }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $item->translated('name') }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($foodserviceItems as $item)
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-product-foodservice-{{ $item->slug }}" role="tabpanel"
                                       aria-labelledby="v-pills-product-foodservice-{{ $item->slug }}-tab"
                                       tabindex="0">
                                       <p class="fs-3 text-capitalize">
                                          <span class="fw-bold">{{ $item->translated('name') }}</span>
                                       </p>
                                       <p>{{ $item->translated('description') }}</p>
                                    </div>
                                 @endforeach
                              </div>
                           </div>

                        </div>
                        <div class="tab-pane fade h-100" id="v-pills-product-machines" role="tabpanel"
                           aria-labelledby="v-pills-product-machines-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="d-flex flex-column">
                                 <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                    @foreach ($equipmentCategories as $category)
                                       <a href="{{ route('equipment') }}#{{ $category->slug }}"
                                          class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                          id="v-pills-product-tools-{{ $category->slug }}-tab" data-mega-tab
                                          data-bs-target="#v-pills-product-tools-{{ $category->slug }}"
                                          role="tab" aria-controls="v-pills-product-tools-{{ $category->slug }}"
                                          aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                          {{ $category->translated('name') }}
                                       </a>
                                    @endforeach
                                 </div>
                                 @if ($warrantyUrl !== '')
                                    <a href="{{ $warrantyUrl }}" target="_blank" rel="noopener noreferrer"
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0">
                                       {{ __('ui.nav.warranty') }}
                                    </a>
                                 @endif
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($equipmentCategories as $category)
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-product-tools-{{ $category->slug }}" role="tabpanel"
                                       aria-labelledby="v-pills-product-tools-{{ $category->slug }}-tab"
                                       tabindex="0">

                                       <div class="d-flex h-100 last-vr-none">
                                          <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                             @foreach ($category->items as $item)
                                                <a href="{{ route('equipment') }}#item-{{ $item->slug }}"
                                                   class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                                   id="v-pills-product-tools-{{ $category->slug }}-{{ $item->slug }}-tab"
                                                   data-mega-tab
                                                   data-bs-target="#v-pills-product-tools-{{ $category->slug }}-{{ $item->slug }}"
                                                   role="tab"
                                                   aria-controls="v-pills-product-tools-{{ $category->slug }}-{{ $item->slug }}"
                                                   aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                   @if ($item->is_foreign_term && $isIndonesian) lang="en" @endif>
                                                   {{ $item->translated('name') }}
                                                </a>
                                             @endforeach
                                          </div>
                                          <div class="tab-content w-100">
                                             @foreach ($category->items as $item)
                                                <div
                                                   class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                                   id="v-pills-product-tools-{{ $category->slug }}-{{ $item->slug }}"
                                                   role="tabpanel"
                                                   aria-labelledby="v-pills-product-tools-{{ $category->slug }}-{{ $item->slug }}-tab"
                                                   tabindex="0">
                                                   <p class="fs-3 text-capitalize">
                                                      <span class="fw-bold"
                                                         @if ($item->is_foreign_term && $isIndonesian) lang="en" @endif>{{ $item->translated('name') }}</span>
                                                   </p>
                                                   <p>{{ $item->translated('description') }}</p>
                                                </div>
                                             @endforeach
                                          </div>
                                       </div>

                                    </div>
                                 @endforeach
                              </div>
                           </div>

                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </li>
         <li>
            <a href="{{ route('businesses') }}" data-nav {{ Nav::ariaCurrent('businesses') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('businesses') }}">
               {{ __('ui.nav.businesses') }}
            </a>
         </li>
         <li class="dropdown" data-mega-dropdown>
            <a href="{{ route('store') }}" data-nav {{ Nav::ariaCurrent('store') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('store') }}"
               data-mega-toggle aria-expanded="false" aria-haspopup="true" aria-controls="mega-menu-toko-daring">
               {{ __('ui.nav.store') }}
            </a>
            <div id="mega-menu-toko-daring" class="dropdown-menu rounded-0 border-start-0 border-top-0 border-end-0">
               <div class="container">
                  <p class="fs-5 fw-bold mb-2">{{ __('ui.nav.store') }}</p>
                  <hr class="border-body">
                  <div class="d-flex h-100 last-vr-none">
                     <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                        <a href="{{ route('store') }}"
                           class="nav-link link-body-emphasis link-opacity-50-hover px-0 active"
                           id="v-pills-official-store-tab" data-mega-tab data-bs-target="#v-pills-official-store"
                           role="tab" aria-controls="v-pills-official-store" aria-selected="true">
                           {{ __('ui.nav.official_store') }}
                        </a>
                        <a href="{{ route('store') }}" class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                           id="v-pills-marketplace-tab" data-mega-tab data-bs-target="#v-pills-marketplace"
                           role="tab" aria-controls="v-pills-marketplace" aria-selected="false">
                           {{ __('ui.nav.marketplace') }}
                        </a>
                     </div>
                     <div class="tab-content w-100">
                        <div class="tab-pane fade h-100 show active" id="v-pills-official-store" role="tabpanel"
                           aria-labelledby="v-pills-official-store-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 @foreach ($siteOfficialStores ?? collect() as $store)
                                    <a href="{{ $store->url ?: '#' }}"
                                       @if ($store->url) target="_blank" rel="noopener noreferrer" @endif
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-official-store-{{ $store->slug }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-official-store-{{ $store->slug }}" role="tab"
                                       aria-controls="v-pills-official-store-{{ $store->slug }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $store->name }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($siteOfficialStores ?? collect() as $store)
                                    @php
                                       $logoLight = SiteData::mediaUrl($store->logo_light);
                                       $logoDark = SiteData::mediaUrl($store->logo_dark) ?? $logoLight;
                                    @endphp
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-official-store-{{ $store->slug }}" role="tabpanel"
                                       aria-labelledby="v-pills-official-store-{{ $store->slug }}-tab"
                                       tabindex="0">
                                       <div class="container-fluid py-2 px-3">
                                          <p class="small text-body-secondary">{{ __('ui.nav.official_store') }} :
                                          </p>
                                          @if ($logoLight)
                                             <img src="{{ $logoLight }}"
                                                data-img-theme-light="{{ $logoLight }}"
                                                data-img-theme-dark="{{ $logoDark }}"
                                                alt="{{ __('ui.a11y.online_store_logo', ['name' => $store->name]) }}"
                                                class="logo-brand-olshop" loading="lazy" decoding="async">
                                          @endif
                                       </div>
                                    </div>
                                 @endforeach
                              </div>
                           </div>

                        </div>
                        <div class="tab-pane fade h-100" id="v-pills-marketplace" role="tabpanel"
                           aria-labelledby="v-pills-marketplace-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 @foreach ($siteMarketplaces ?? collect() as $marketplace)
                                    <a href="{{ $marketplace->url ?: '#' }}"
                                       @if ($marketplace->url) target="_blank" rel="noopener noreferrer" @endif
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-marketplace-{{ $marketplace->slug }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-marketplace-{{ $marketplace->slug }}" role="tab"
                                       aria-controls="v-pills-marketplace-{{ $marketplace->slug }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $marketplace->name }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($siteMarketplaces ?? collect() as $marketplace)
                                    @php
                                       $logoLight = SiteData::mediaUrl($marketplace->logo_light);
                                       $logoDark = SiteData::mediaUrl($marketplace->logo_dark) ?? $logoLight;
                                    @endphp
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-marketplace-{{ $marketplace->slug }}" role="tabpanel"
                                       aria-labelledby="v-pills-marketplace-{{ $marketplace->slug }}-tab"
                                       tabindex="0">
                                       <div class="container-fluid py-2 px-3">
                                          <p class="small text-body-secondary">{{ __('ui.nav.marketplace') }} :</p>
                                          @if ($logoLight)
                                             <img src="{{ $logoLight }}"
                                                data-img-theme-light="{{ $logoLight }}"
                                                data-img-theme-dark="{{ $logoDark }}"
                                                alt="{{ __('ui.a11y.online_store_logo', ['name' => $marketplace->name]) }}"
                                                class="logo-brand-olshop" loading="lazy" decoding="async">
                                          @endif
                                       </div>
                                    </div>
                                 @endforeach
                              </div>
                           </div>

                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </li>
         <li>
            <a href="{{ route('news') }}" data-nav {{ Nav::ariaCurrent('news') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('news') }}">
               {{ __('ui.nav.news') }}
            </a>
         </li>
         <li>
            <a href="{{ route('downloads') }}" data-nav {{ Nav::ariaCurrent('downloads') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('downloads') }}">
               {{ __('ui.nav.downloads') }}
            </a>
         </li>
         <li>
            <a href="{{ route('career') }}" data-nav {{ Nav::ariaCurrent('career') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('career') }}">
               {{ __('ui.nav.career') }}
            </a>
         </li>
         <li>
            <a href="{{ route('contact') }}" data-nav {{ Nav::ariaCurrent('contact') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('contact') }}">
               {{ __('ui.nav.contact') }}
            </a>
         </li>
      </ul>
      <div class="d-flex fs-5 align-items-center" style="column-gap: 2rem;">
         <x-theme-control />
         <x-modal-search-toggle />
      </div>
   </div>
</nav>
