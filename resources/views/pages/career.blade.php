@extends('layouts.app')

@section('title', 'Karir')

@push('styles')
   <style>
      #job-list>* {
         flex: 1 1 320px;
         max-width: 400px;
      }

      #recruitment-stage img {
         margin: auto;
         max-width: 80px;
         margin-bottom: 1rem;
      }
   </style>
@endpush

@section('content')
   <section>
      <div class="container">

         <div class="hero-banner text-dark mb-3" style="background-color: #f3f6f6">
            <div class="row g-0 row-cols-1 row-cols-lg-2 align-items-lg-center">
               <div class="col">
                  <div class="p-4 p-xl-5">
                     <h1 class="fw-bold display-6">Berkarir di INDRACO</h1>
                     <p class="lead m-0">
                        Ketahui alur proses rekrutmen di INDRACO mulai dari mengirimkan lamaran sampai tahap
                        penerimaan karyawan. Ayo bergabung dan jadilah bagian dari kami!
                     </p>
                  </div>
               </div><!-- end col -->
               <div class="col">
                  <img src="{{ asset('template/assets/images/banner-karir.png') }}" alt="" class="img-fluid">
               </div><!-- end col -->
            </div><!-- end row -->
         </div>

         <p class="mb-5">
            Kami mencari talenta-talenta untuk pekerjaan yang sesuai dalam berbagai tingkatan organisasi. Proses
            rekrutmen dilakukan secara selektif agar mendapat calon karyawan terbaik. Berikut alur proses rekrutmen
            di INDRACO GLOBAL INDONESIA mulai dari mengirimkan lamaran sampai ke tahap penerimaan karyawan.
         </p>

         <ul id="recruitment-stage"
            class="list-unstyled mb-5 row row-gap-5 row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 text-center align-items-baseline">
            @foreach ([
               1 => 'Lamaran Diterima',
               2 => 'Tes Tulis & Tes Keahlian',
               3 => 'Wawancara',
               4 => 'Pemeriksaan kesehatan',
               5 => 'Selamat Bergabung',
            ] as $stageNumber => $stageLabel)
               <li class="col">
                  <figure class="figure">
                     <img src="{{ asset('template/assets/images/career-stage-'.$stageNumber.'.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/career-stage-'.$stageNumber.'.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/career-stage-'.$stageNumber.'-invert.png') }}"
                        alt="" class="figure-img img-fluid">
                     <figcaption class="figure-caption">{{ $stageNumber }}. <br> {{ $stageLabel }}</figcaption>
                  </figure>
               </li>
            @endforeach
         </ul>

         <h2 class="fs-5 fw-bold text-center mb-5">Cari tahu lebih lanjut di:</h2>

         <ul id="job-list" class="list-unstyled mb-5 d-flex flex-wrap justify-content-center gap-3 column-gap-lg-5">
            <li>
               <article class="position-relative">
                  <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                     <img src="{{ asset('template/assets/images/JobS.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/JobS.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/JobS-invert.png') }}" alt=""
                        class="object-fit-contain top-50 start-50 translate-middle w-75 h-auto">
                  </div>
                  <a href="#" class="stretched-link">
                     <span class="visually-hidden">Temukan lowongan pekerjaan di JobStreet</span>
                  </a>
               </article>
            </li>
            <li>
               <article class="position-relative">
                  <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
                     <img src="{{ asset('template/assets/images/LinkedIn.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/LinkedIn.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/LinkedIn-invert.png') }}" alt=""
                        class="object-fit-contain top-50 start-50 translate-middle w-75 h-auto">
                  </div>
                  <a href="#" class="stretched-link">
                     <span class="visually-hidden">Temukan lowongan pekerjaan di LinkedIn</span>
                  </a>
               </article>
            </li>
         </ul>

      </div><!-- end container -->
   </section>
@endsection
