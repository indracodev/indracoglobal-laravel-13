@extends('layouts.app')

@section('title', 'Unduhan')

@push('styles')
   <style>
      #download-list article {
         display: grid;
         grid-template-columns: repeat(2, 1fr);
         gap: 1rem;
         align-items: center;
      }

      @media (min-width: 768px) {
         #download-list article {
            gap: 1.5rem;
         }
      }
   </style>
@endpush

@section('content')
   <section class="py-5 mb-5">
      <h1 class="visually-hidden">Unduhan</h1>

      <div class="container">
         <ul id="download-list" class="list-unstyled row row-cols-1 row-cols-lg-2 row-gap-5 gx-xl-5">
            @foreach ([
               ['title' => 'INDRACO', 'subtitle' => 'Profil Perusahaan', 'image' => 'brochure-cp.jpg', 'lazy' => false],
               ['title' => 'SUPRESSO', 'subtitle' => 'Spesifikasi Produk', 'image' => 'brochure-supresso.jpg', 'lazy' => false],
               ['title' => 'UCAFÉ', 'subtitle' => 'Spesifikasi Produk', 'image' => 'brochure-products.jpg', 'lazy' => true],
               ['title' => 'BROCHOCO', 'subtitle' => 'Spesifikasi Produk', 'image' => 'brochure-products.jpg', 'lazy' => true],
               ['title' => 'Jaheku', 'subtitle' => 'Spesifikasi Produk', 'image' => 'brochure-products.jpg', 'lazy' => true],
            ] as $brochure)
               <li class="col">
                  <article>
                     <div class="ratio ratio-1x1 bg-body-tertiary">
                        <img src="{{ asset('template/assets/images/'.$brochure['image']) }}" alt=""
                           @if ($brochure['lazy']) loading="lazy" decoding="async" @endif class="object-fit-contain">
                     </div>
                     <div>
                        <h2 class="fs-4 fw-bold">{{ $brochure['title'] }}</h2>
                        <p>{{ $brochure['subtitle'] }}</p>
                        <a href="#" class="btn btn-outline rounded-0 w-100 w-lg-auto px-4">
                           <i class="bi bi-download me-2" aria-hidden="true"></i> Unduh
                        </a>
                     </div>
                  </article>
               </li><!-- end col -->
            @endforeach
         </ul>
      </div><!-- end container -->
   </section>
@endsection
