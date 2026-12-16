@use('App\Models\Brand')
@use('App\Support\Nav')
@use('App\Support\SiteData')

@php $warrantyUrl = SiteData::setting('warranty_url'); @endphp

<aside class="d-lg-none">
   <div id="sidebar" class="offcanvas offcanvas-start" tabindex="-1" aria-label="{{ __('ui.nav.mobile_menu') }}">
      <div class="offcanvas-header">
         <button type="button" class="btn-close rounded-0 border-0 shadow-none" data-bs-dismiss="offcanvas"
            aria-label="{{ __('ui.nav.close_menu') }}"></button>
      </div>
      <div class="offcanvas-body p-0 vstack">

         <nav aria-label="{{ __('ui.nav.mobile_label') }}" class="flex-grow-1 px-3">
            <ul class="list-unstyled vstack">
               <li>
                  <a href="{{ route('about') }}" data-nav {{ Nav::ariaCurrent('about') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('about') }}">
                     {{ __('ui.nav.about') }}
                  </a>
               </li>
               <li>
                  <a data-bs-toggle="collapse" href="#collapseProduct" role="button" aria-expanded="false"
                     aria-controls="collapseProduct"
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 collapse-toggle collapsed">
                     {{ __('ui.nav.products') }}
                  </a>
                  <div id="collapseProduct" class="collapse">
                     <ul class="list-unstyled vstack ps-3 pb-3">
                        <li>
                           <a href="{{ route('products.index') }}" data-nav {{ Nav::ariaCurrent('products.index') }}
                              class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('products.index') }}">
                              {{ __('ui.nav.all_products') }}
                           </a>
                        </li>
                        <li>
                           <a data-bs-toggle="collapse" href="#collapseProductConsument" role="button"
                              aria-expanded="false" aria-controls="collapseProductConsument"
                              class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 collapse-toggle collapsed">
                              {{ __('ui.nav.consumer_products') }}
                           </a>
                           <div id="collapseProductConsument" class="collapse">
                              <ul class="list-unstyled vstack ps-3 pb-3">
                                 @php
                                    $firstNonSupressoSlug = ($siteBrands ?? collect())
                                       ->first(static fn (Brand $b): bool => $b->layout_type !== Brand::LAYOUT_SUPRESSO)
                                       ?->slug;
                                 @endphp
                                 @foreach (($siteBrands ?? collect()) as $brand)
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
                                       <a href="{{ $brandHref }}" data-nav @if ($isBrandActive) aria-current="page" @endif
                                          class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ $isBrandActive ? 'active' : '' }}">
                                          {{ $brand->name }}
                                       </a>
                                    </li>
                                 @endforeach
                              </ul>
                           </div>
                        </li>
                        <li>
                           <a href="{{ route('foodservice') }}" data-nav {{ Nav::ariaCurrent('foodservice') }}
                              class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('foodservice') }}">
                              {{ __('ui.nav.foodservice') }}
                           </a>
                        </li>
                        <li>
                           <a href="{{ route('equipment') }}" data-nav {{ Nav::ariaCurrent('equipment') }}
                              class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('equipment') }}">
                              {{ __('ui.nav.equipment') }}
                           </a>
                        </li>
                        @if ($warrantyUrl !== '')
                           <li>
                              <a href="{{ $warrantyUrl }}" target="_blank" rel="noopener noreferrer"
                                 class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2">
                                 {{ __('ui.nav.warranty') }}
                              </a>
                           </li>
                        @endif
                     </ul>
                  </div>
               </li>
               <li>
                  <a href="{{ route('businesses') }}" data-nav {{ Nav::ariaCurrent('businesses') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('businesses') }}">
                     {{ __('ui.nav.businesses') }}
                  </a>
               </li>
               <li>
                  <a href="{{ route('store') }}" data-nav {{ Nav::ariaCurrent('store') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('store') }}">
                     {{ __('ui.nav.store') }}
                  </a>
               </li>
               <li>
                  <a href="{{ route('news') }}" data-nav {{ Nav::ariaCurrent('news') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('news') }}">
                     {{ __('ui.nav.news') }}
                  </a>
               </li>
               <li>
                  <a href="{{ route('downloads') }}" data-nav {{ Nav::ariaCurrent('downloads') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('downloads') }}">
                     {{ __('ui.nav.downloads') }}
                  </a>
               </li>
               <li>
                  <a href="{{ route('career') }}" data-nav {{ Nav::ariaCurrent('career') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('career') }}">
                     {{ __('ui.nav.career') }}
                  </a>
               </li>
               <li>
                  <a href="{{ route('contact') }}" data-nav {{ Nav::ariaCurrent('contact') }}
                     class="link-body-emphasis text-decoration-none link-opacity-50-hover d-block py-2 {{ Nav::activeClass('contact') }}">
                     {{ __('ui.nav.contact') }}
                  </a>
               </li>
            </ul>
         </nav>

         <div class="bg-body px-3 pb-3 sticky-bottom">
            <hr class="mt-0">
            <div class="vstack align-items-start row-gap-3">
               <x-link-indracostore />
               <x-en-sub-toggle />
               <x-id-sub-toggle />
            </div>
         </div>
      </div>
   </div>
</aside>
