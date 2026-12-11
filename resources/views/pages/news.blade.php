@extends('layouts.app')

@section('title', 'Berita & Acara')

@push('styles')
   <style>
      @media (min-width: 992px) {
         .news-list-column {
            max-width: 320px;
         }
      }
   </style>
@endpush

@section('content')
   <section class="py-5 mb-5">
      <div class="container">
         <div class="row justify-content-between row-gap-5 gx-lg-5">
            <div class="col-12 col-lg">

               <h1 class="display-6 fw-bold">Kopi Uang Emas Semarakkan Roadshow Ludruk Merdeka 2026</h1>

               <p>
                  <small>10 September 2026</small>
                  <br><br>
                  Lorem, ipsum dolor sit amet consectetur adipisicing elit. Obcaecati doloribus impedit quia magni
                  reprehenderit natus quam in, fugit autem ipsam. A nesciunt architecto ad natus! Culpa alias
                  assumenda voluptatum vel? Lorem ipsum dolor, sit amet consectetur adipisicing elit. Alias
                  inventore, iusto, soluta, nihil quo provident omnis perferendis excepturi doloribus corporis beatae
                  voluptatum? Totam deserunt nesciunt dolores quod ea ipsum ut. Lorem ipsum dolor sit amet
                  consectetur adipisicing elit. Ex accusantium nesciunt eius optio ullam, consequatur deleniti ipsum?
                  Exercitationem, architecto velit ut magni ipsam natus blanditiis assumenda doloribus culpa
                  molestias cum.
                  <br><br>
                  Lorem ipsum dolor sit amet consectetur, adipisicing elit. Exercitationem, id distinctio alias,
                  ullam reprehenderit voluptate ex dolores, facilis assumenda sequi odio? Quibusdam labore accusamus
                  suscipit rem aliquid optio ducimus beatae. Lorem ipsum dolor sit amet consectetur adipisicing elit.
                  Quos tempore facilis quibusdam vero officiis vitae in error. Similique architecto corrupti nesciunt
                  cupiditate officia dolorem, nemo cumque veniam. Saepe, eos dolorum. Lorem ipsum, dolor sit amet
                  consectetur adipisicing elit. Voluptatum, dolor facere rerum eos quae, blanditiis asperiores aut
                  placeat possimus natus eveniet. Non adipisci unde labore asperiores, autem dicta quae optio.
               </p>

               <hr>

               <div class="ratio ratio-1x1 bg-body-tertiary">
                  <img alt="" loading="lazy" decoding="async" class="img-slot object-fit-cover z-1">
                  <img src="{{ asset('template/assets/images/no-image.png') }}"
                     data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                     data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}" alt=""
                     aria-hidden="true" loading="lazy" decoding="async"
                     class="object-fit-contain top-50 start-50 translate-middle w-50 z-0">
               </div>

            </div><!-- end col -->
            <div class="col-12 col-lg-auto">

               <div class="news-list-column sticky-lg-top" style="top: 1.5rem;">
                  <h2 class="fs-5 fw-bold">KALENDER ACARA</h2>

                  <hr class="opacity-100 mb-0">

                  <ul class="list-group list-group-flush mb-5">
                     @for ($i = 0; $i < 5; $i++)
                        <li class="list-group-item list-group-item-action py-3 px-2">
                           <h3 class="fs-6 fw-bold">
                              Kopi Uang Emas Semarakkan Roadshow Ludruk Merdeka 2026
                           </h3>
                           <small>10 September 2026</small>
                           <a href="#" class="stretched-link">
                              <span class="visually-hidden">Selengkapnya</span>
                           </a>
                        </li>
                     @endfor
                  </ul>

                  <nav aria-label="Navigasi halaman berita">
                     <ul class="pagination justify-content-center justify-content-lg-end">
                        <li class="page-item d-flex disabled">
                           <a href="#" class="page-link px-2 rounded-0" aria-disabled="true">
                              <i class="bi bi-chevron-bar-left" aria-hidden="true"></i>
                              <span class="visually-hidden">Awal</span>
                           </a>
                           <a href="#" class="page-link px-2 rounded-0" aria-disabled="true">
                              <i class="bi bi-chevron-left" aria-hidden="true"></i>
                              <span class="visually-hidden">Sebelumnya</span>
                           </a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#" aria-current="page">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item d-flex">
                           <a class="page-link rounded-0 px-2" href="#">
                              <i class="bi bi-chevron-right" aria-hidden="true"></i>
                              <span class="visually-hidden">Berikutnya</span>
                           </a>
                           <a class="page-link rounded-0 px-2" href="#">
                              <i class="bi bi-chevron-bar-right" aria-hidden="true"></i>
                              <span class="visually-hidden">Akhir</span>
                           </a>
                        </li>
                     </ul>
                  </nav>
               </div>

            </div><!-- end col -->
         </div><!-- end row -->
      </div><!-- end container -->
   </section>
@endsection
