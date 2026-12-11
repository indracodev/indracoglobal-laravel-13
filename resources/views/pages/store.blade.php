@extends('layouts.app')

@section('title', 'Toko Daring')

@push('styles')
   <style>
      @media (min-width: 1200px) {
         .marketplace-item article img {
            padding: 4.5rem 3rem !important;
         }
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Toko Daring</h1>
   <div class="container">

      <section class="py-5">
         <h2 class="fs-2 fw-bold mb-3">Gerai Resmi</h2>
         <ul id="official-store-list" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            <li class="col">
               <article class="position-relative">
                  <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                     <img src="{{ asset('template/assets/images/logo-supresso-typograph.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/logo-supresso-typograph.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/logo-supresso-typograph-invert.png') }}"
                        alt="" class="w-100 h-100 object-fit-contain p-5">
                  </div>
                  <a href="https://supresso.com/" class="stretched-link" target="_blank" rel="noopener noreferrer">
                     <span class="visually-hidden">tautan ke gerai resmi www.supresso.com</span>
                  </a>
               </article>
            </li><!-- end col -->
            <li class="col">
               <article class="position-relative">
                  <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                     <img src="{{ asset('template/assets/images/logo-indracostore.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/logo-indracostore.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/logo-indracostore-invert.png') }}" alt=""
                        class="w-100 h-100 object-fit-contain p-5">
                  </div>
                  <a href="{{ config('company.indraco_store_url') }}" class="stretched-link" target="_blank"
                     rel="noopener noreferrer">
                     <span class="visually-hidden">tautan ke gerai resmi www.indracostore.com</span>
                  </a>
               </article>
            </li><!-- end col -->
         </ul><!-- end row -->
      </section>

      <hr class="my-5">

      <section class="py-5 mb-5">
         <h2 class="fs-2 fw-bold mb-3">Lokapasar</h2>
         <ul id="marketplace-list" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
            @foreach ([
               ['label' => 'tokopedia', 'image' => 'logo-tokopedia'],
               ['label' => 'shopee', 'image' => 'logo-shopee'],
               ['label' => 'lazada', 'image' => 'logo-lazada'],
               ['label' => 'blibli', 'image' => 'logo-blibli'],
               ['label' => 'tiktok shop', 'image' => 'logo-tiktok-shop'],
            ] as $shop)
               <li class="col marketplace-item">
                  <article class="position-relative">
                     <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                        <img src="{{ asset('template/assets/images/'.$shop['image'].'.png') }}"
                           data-img-theme-light="{{ asset('template/assets/images/'.$shop['image'].'.png') }}"
                           data-img-theme-dark="{{ asset('template/assets/images/'.$shop['image'].'-invert.png') }}"
                           alt="" loading="lazy" decoding="async" class="w-100 h-100 object-fit-contain p-5">
                     </div>
                     <a href="#" class="stretched-link" target="_blank" rel="noopener noreferrer">
                        <span class="visually-hidden">tautan ke lokapasar {{ $shop['label'] }}</span>
                     </a>
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul><!-- end row -->
      </section>

   </div><!-- end container -->
@endsection
