@extends('layouts.app')

@section('title', 'Merek Selain Supresso')

@section('content')
   <!-- breadcrumb halaman -->
   <nav aria-label="Jejak halaman" class="container py-3 mb-5 small">
      <ol class="breadcrumb mb-0">
         <li class="breadcrumb-item">
            <a href="{{ route('products.index') }}"
               class="link-body-emphasis link-underline link-underline-opacity-0 link-underline-opacity-50-hover link-opacity-50-hover">
               Produk Kami
            </a>
         </li>
         <li class="breadcrumb-item active" aria-current="page">
            Merek Selain Supresso
         </li>
      </ol>
   </nav>

   <section class="py-5">
      <div class="container">
         <div
            class="d-flex flex-column row-gap-3 align-items-center flex-md-row justify-content-md-between column-gap-md-5 mb-5">
            <a href="https://www.indracostore.com/produk/uangemas" target="_blank" rel="noopener noreferrer"
               aria-label="Kunjungi halaman produk Uang Emas di INDRACO Store" class="d-block order-md-2">
               <img src="{{ asset('template/assets/images/logo-uang-emas.png') }}"
                  data-img-theme-light="{{ asset('template/assets/images/logo-uang-emas.png') }}"
                  data-img-theme-dark="{{ asset('template/assets/images/logo-uang-emas-invert.png') }}" alt=""
                  class="object-fit-contain" style="max-height: 210px; max-width: 320px;">
            </a>
            <h1 class="display-5 order-md-1">
               <span class="fw-thin small">Produk Kopi</span>
               <br>
               <span class="fw-bold">Uang Emas</span>
            </h1>
         </div>

         <ul class="list-unstyled product-list text-center d-grid gap-5 mb-5"
            style="grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));">
            @for ($i = 0; $i < 11; $i++)
               <li class="product-item">
                  <article class="product-card position-relative">
                     <div class="ratio ratio-1x1">
                        <img src="{{ asset('template/assets/images/contoh-produk.webp') }}" alt="" loading="lazy"
                           decoding="async" class="img-slot object-fit-contain bg-body z-1">
                        <img src="{{ asset('template/assets/images/no-image.png') }}"
                           data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                           data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}" alt=""
                           aria-hidden="true" loading="lazy" decoding="async"
                           class="object-fit-contain top-50 start-50 translate-middle w-50 z-0">
                     </div>
                     <h2 class="fw-bold fs-5">Uang Emas Kopi Bro Kopi Gula Aren</h2>
                     <p>Renceng (10 saset &times; 23g)</p>
                     <a href="#" target="_blank" rel="noopener noreferrer" class="stretched-link">
                        <span class="visually-hidden">Beli Uang Emas Kopi Bro Kopi Gula Aren</span>
                     </a>
                  </article>
               </li>
            @endfor
         </ul>
      </div><!-- end container -->
   </section>
@endsection
