<h2 id="brands" class="fs-3 fw-bold mb-5 text-center">Produk Kami</h2>
<div class="mb-5">
   <h3 class="fs-5 fw-bold mb-4 d-flex gap-3">
      Kopi
   </h3>
   <ul id="product-coffee-list" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-supresso.png') }}" alt="" loading="lazy" decoding="async"
                  class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.supresso') }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk Supresso</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-balicafe.png') }}" alt="" loading="lazy" decoding="async"
                  class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'balicafe']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk BaliCafé</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-ucafe.png') }}"
                  data-img-theme-light="{{ asset('template/assets/images/logo-ucafe.png') }}"
                  data-img-theme-dark="{{ asset('template/assets/images/logo-ucafe-invert.png') }}" alt="" loading="lazy"
                  decoding="async" class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'ucafe']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk UCAFÉ</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-rasa-sayang.png') }}" alt="" loading="lazy"
                  decoding="async" class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'rasa-sayang']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk Rasa Sayang</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-tugu-buaya.png') }}"
                  data-img-theme-light="{{ asset('template/assets/images/logo-tugu-buaya.png') }}"
                  data-img-theme-dark="{{ asset('template/assets/images/logo-tugu-buaya-invert.png') }}" alt=""
                  loading="lazy" decoding="async" class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'tugu-buaya']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk Tugu Buaya</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-uang-emas.png') }}"
                  data-img-theme-light="{{ asset('template/assets/images/logo-uang-emas.png') }}"
                  data-img-theme-dark="{{ asset('template/assets/images/logo-uang-emas-invert.png') }}" alt=""
                  loading="lazy" decoding="async" class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'uang-emas']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk Uang Emas</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-haocafe.png') }}" alt="" loading="lazy" decoding="async"
                  class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'hao-cafe']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk Hao Cafe</span>
            </a>
         </article>
      </li><!-- end col -->
   </ul><!-- end row -->
</div>
<div>
   <h3 class="fs-5 fw-bold mb-4 d-flex gap-3">
      <span>Jahe</span>
      <span class="vr" aria-hidden="true"></span>
      <span>Santan</span>
      <span class="vr" aria-hidden="true"></span>
      <span>Cokelat</span>
   </h3>
   <ul id="product-other-list" class="list-unstyled row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 g-xl-4">
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-jaheku.png') }}" alt="" loading="lazy" decoding="async"
                  class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'jaheku']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk Jaheku</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-intirasa.png') }}" alt="" loading="lazy" decoding="async"
                  class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'intirasa']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk intiRasa</span>
            </a>
         </article>
      </li><!-- end col -->
      <li class="col">
         <article class="position-relative">
            <div class="ratio ratio-16x9 bg-body-tertiary rounded-4 overflow-hidden">
               <img src="{{ asset('template/assets/images/logo-brochoco.png') }}"
                  data-img-theme-light="{{ asset('template/assets/images/logo-brochoco.png') }}"
                  data-img-theme-dark="{{ asset('template/assets/images/logo-brochoco-invert.png') }}" alt=""
                  loading="lazy" decoding="async" class="w-100 h-100 object-fit-contain p-5">
            </div>
            <a href="{{ route('products.non-supresso', ['brand' => 'brochoco']) }}" class="stretched-link">
               <span class="visually-hidden">Lihat produk BROCHOCO</span>
            </a>
         </article>
      </li><!-- end col -->
   </ul><!-- end row -->
</div>
