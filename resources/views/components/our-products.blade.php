@use('App\Models\Brand')
@use('App\Models\ProductCategory')
@use('App\Support\SiteData')

@php
   $allBrands = $siteBrands ?? collect();
   $allCategories = $siteProductCategories ?? collect();

   $coffeeBrands = $allBrands
      ->filter(static fn ($brand): bool => $brand->category?->display_group === ProductCategory::GROUP_COFFEE)
      ->values();

   $otherBrands = $allBrands
      ->filter(static fn ($brand): bool => $brand->category?->display_group !== ProductCategory::GROUP_COFFEE)
      ->values();

   $coffeeHeading = $allCategories
      ->firstWhere('display_group', ProductCategory::GROUP_COFFEE)
      ?->translated('name') ?: 'Kopi';

   $otherCategories = $allCategories
      ->where('display_group', '!=', ProductCategory::GROUP_COFFEE)
      ->filter(static fn ($cat): bool => $otherBrands->contains('product_category_id', $cat->id))
      ->values();

   if ($otherCategories->isEmpty()) {
      $otherCategories = $allCategories->where('display_group', '!=', ProductCategory::GROUP_COFFEE)->values();
   }

   $otherHeadings = $otherCategories
      ->map(static fn ($cat): string => $cat->translated('name'))
      ->filter(static fn (string $label): bool => $label !== '')
      ->values()
      ->all();

   if ($otherHeadings === []) {
      $otherHeadings = [__('ui.products.other_products')];
   }

   $brandGroups = [
      [
         'id' => 'product-coffee-list',
         'headings' => [$coffeeHeading],
         'brands' => $coffeeBrands,
         'wrapperClass' => 'mb-5',
      ],
      [
         'id' => 'product-other-list',
         'headings' => $otherHeadings,
         'brands' => $otherBrands,
         'wrapperClass' => '',
      ],
   ];
@endphp

<h2 id="brands" class="fs-3 fw-bold mb-5 text-center">{{ __('ui.products.title') }}</h2>

@foreach ($brandGroups as $group)
   @if ($group['brands']->isNotEmpty())
      <div @if ($group['wrapperClass'] !== '') class="{{ $group['wrapperClass'] }}" @endif>
         <h3 class="fs-5 fw-bold mb-4 d-flex flex-wrap gap-3">
            @foreach ($group['headings'] as $heading)
               <span>{{ $heading }}</span>
               @if (! $loop->last)
                  <span class="vr" aria-hidden="true"></span>
               @endif
            @endforeach
         </h3>
         <ul id="{{ $group['id'] }}" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            @foreach ($group['brands'] as $brand)
               @php
                  $brandHref = $brand->layout_type === Brand::LAYOUT_SUPRESSO
                     ? route('products.supresso')
                     : route('products.non-supresso', ['brand' => $brand->slug]);
                  $logoLight = SiteData::mediaUrl($brand->logo_light);
                  $logoDark = SiteData::mediaUrl($brand->logo_dark);
               @endphp
               <li class="col">
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        @if ($logoLight)
                           <img src="{{ $logoLight }}"
                              @if ($logoDark)
                                 data-img-theme-light="{{ $logoLight }}"
                                 data-img-theme-dark="{{ $logoDark }}"
                              @endif
                              alt="" loading="lazy" decoding="async"
                              class="w-100 h-100 object-fit-contain p-5">
                        @else
                           <span class="d-flex align-items-center justify-content-center fw-bold fs-4 text-body-secondary">
                              {{ $brand->name }}
                           </span>
                        @endif
                     </div>
                     <a href="{{ $brandHref }}" class="stretched-link">
                        <span class="visually-hidden">{{ __('ui.products.view_brand', ['brand' => $brand->name]) }}</span>
                     </a>
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul><!-- end row -->
      </div>
   @endif
@endforeach
