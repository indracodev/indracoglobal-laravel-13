@extends('layouts.app')

@section('title', 'Bisnis Kami')

@push('styles')
   <style>
      .section-list {
         gap: 3rem 8rem;
      }
   </style>
@endpush

@section('content')
   <h1 class="visually-hidden">Bisnis Kami</h1>
   <div class="container">

      <section class="py-5">
         <h2 class="display-5 title-2-line">
            Ekspor Produk Makanan &amp; Minuman
         </h2>
         <p class="lead mb-5">
            Membawa cita rasa terbaik Indonesia ke panggung dunia. Kami aktif mengekspor berbagai produk F&amp;B
            berkualitas ke mancanegara, memenuhi standar internasional dan permintaan pasar global yang beragam.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article class="d-flex align-items-baseline gap-3 gap-sm-4">
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/exim.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/exim.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/exim-invert.png') }}" alt=""
                        class="object-fit-contain">
                  </div>
                  <ul class="list-unstyled mb-0 vstack row-gap-1">
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span>Formulasi Kustom &amp; Eksklusif</span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span>Ekspor ke Berbagai Benua</span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span>Logistik Ekspor Terpercaya</span>
                     </li>
                  </ul>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section class="py-5">
         <h2 class="display-5 title-2-line">
            Layanan Pengemasan Label Privat
         </h2>
         <p class="lead mb-5">
            Kami menyediakan layanan manufaktur kontrak (OEM) yang memungkinkan mitra bisnis untuk meluncurkan merek
            kopi mereka sendiri dengan menggunakan fasilitas produksi modern dan kontrol kualitas tinggi dari
            Indraco.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article class="d-flex align-items-baseline gap-3 gap-sm-4">
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/layanan-pengemasan.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/layanan-pengemasan.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/layanan-pengemasan-invert.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <ul class="list-unstyled mb-0 vstack row-gap-1">
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span>Formulasi Kustom &amp; Eksklusif</span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span>Desain Kemasan Profesional</span>
                     </li>
                     <li class="d-flex align-items-baseline gap-2">
                        <span class="p-1 bg-color rounded-circle flex-shrink-0" aria-hidden="true"></span>
                        <span>Sertifikasi Lengkap (Halal, BPOM, dsb.)</span>
                     </li>
                  </ul>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section class="py-5">
         <h2 class="display-5 title-2-line" style="max-width: 12ch">
            Jalur-jalur Distribusi
         </h2>
         <p class="lead mb-5">
            Kami mengandalkan sistem distribusi dengan beberapa jalur pendukung membawa misi dan layanan kami ke
            seluruh penjuru negeri.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-domestic.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-domestic.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-domestic-invert.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Peta Distribusi Domestik</h3>
                  <p>
                     Tim distributor kami bekerja sepenuh hati untuk mengantarkan pelayanan terbaik ke penjuru
                     negeri.
                  </p>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-global.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-global.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-global-invert.png') }}" alt=""
                        loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Peta Distribusi Internasional</h3>
                  <p>
                     Kami sedang membangun jaringan distribusi internasional yang akan menjangkau lebih banyak
                     negara, dimulai dari Asia.
                  </p>
               </article>
            </li>
         </ul>
      </section>

      <hr class="my-5">

      <section class="py-5 mb-5">
         <h2 class="display-5 title-2-line" style="max-width: 10ch">
            Belanja Online
         </h2>
         <p class="lead mb-5">
            Platform online canggih kami kini telah aktif dan tersedia bagi para pelanggan untuk mencari,
            menjelajahi, dan menikmati produk kami dengan cara yang paling mudah.
         </p>
         <ul class="list-unstyled section-list">
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-ecommerce.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-ecommerce.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-ecommerce-invert.png') }}"
                        alt="" loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Perdagangan Elektronik</h3>
                  <p class="mb-4">
                     Katalog produk online kami hadir dengan harga terbaik, voucher, dan berbagai promo khusus untuk
                     semua pengguna maupun komunitas pecinta kopi pada umumnya.
                  </p>
                  <ul class="olshop-list list-unstyled">
                     <li>
                        <a href="https://supresso.com/" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis text-decoration-none"
                           aria-label="Kunjungi gerai resmi Supresso">
                           <img src="{{ asset('template/assets/images/logo-supresso-typograph.png') }}"
                              data-img-theme-light="{{ asset('template/assets/images/logo-supresso-typograph.png') }}"
                              data-img-theme-dark="{{ asset('template/assets/images/logo-supresso-typograph-invert.png') }}"
                              alt="" loading="lazy" decoding="async">
                        </a>
                     </li>
                     <li>
                        <a href="{{ config('company.indraco_store_url') }}" target="_blank" rel="noopener noreferrer"
                           class="link-body-emphasis text-decoration-none"
                           aria-label="Kunjungi gerai resmi INDRACO Store">
                           <img src="{{ asset('template/assets/images/logo-indracostore.png') }}"
                              data-img-theme-light="{{ asset('template/assets/images/logo-indracostore.png') }}"
                              data-img-theme-dark="{{ asset('template/assets/images/logo-indracostore-invert.png') }}"
                              alt="" loading="lazy" decoding="async">
                        </a>
                     </li>
                  </ul>
               </article>
            </li>
            <li>
               <article>
                  <div class="article-thumbnail ratio ratio-1x1">
                     <img src="{{ asset('template/assets/images/businesses-marketplace.png') }}"
                        data-img-theme-light="{{ asset('template/assets/images/businesses-marketplace.png') }}"
                        data-img-theme-dark="{{ asset('template/assets/images/businesses-marketplace-invert.png') }}"
                        alt="" loading="lazy" decoding="async" class="object-fit-contain">
                  </div>
                  <h3 class="fs-4 fw-bold my-3">Lokapasar</h3>
                  <p class="mb-4">
                     Temukan produk unggulan kami yang tersedia sekarang di pasar terkemuka di dekat Anda.
                  </p>
                  <ul class="olshop-list list-unstyled">
                     @foreach ([
                        ['label' => 'Tokopedia', 'image' => 'logo-tokopedia'],
                        ['label' => 'Shopee', 'image' => 'logo-shopee'],
                        ['label' => 'Lazada', 'image' => 'logo-lazada'],
                        ['label' => 'Blibli', 'image' => 'logo-blibli'],
                        ['label' => 'TikTok Shop', 'image' => 'logo-tiktok-shop'],
                     ] as $shop)
                        <li>
                           <a href="#" target="_blank" rel="noopener noreferrer"
                              class="link-body-emphasis text-decoration-none"
                              aria-label="Kunjungi toko resmi di {{ $shop['label'] }}">
                              <img src="{{ asset('template/assets/images/'.$shop['image'].'.png') }}"
                                 data-img-theme-light="{{ asset('template/assets/images/'.$shop['image'].'.png') }}"
                                 data-img-theme-dark="{{ asset('template/assets/images/'.$shop['image'].'-invert.png') }}"
                                 alt="" loading="lazy" decoding="async">
                           </a>
                        </li>
                     @endforeach
                  </ul>
               </article>
            </li>
         </ul>
      </section>

   </div><!-- end container -->
@endsection
