@use('App\Support\Nav')

@php
   $consumerBrands = [
      [
         'key' => 'supresso',
         'label' => 'Supresso',
         'category' => 'kopi',
         'href' => route('products.supresso'),
         'ariaCurrent' => Nav::ariaCurrent('products.supresso'),
         'description' => 'Dengan biji-biji kopi yang berasal dari timur hingga barat Indonesia, koleksi kopi single-origin Supresso menghasilkan profil rasa yang premium, mewah sekaligus unik. Dengan sepenuh hati, kami fokus menyajikan kopi kualitas tinggi untuk penikmat kopi di seluruh dunia dalam bentuk biji, bubuk, drip, dan kapsul. Nikmati pengalaman kopi Indonesia dalam kualitas dan kemurniannya, bersama Supresso.',
      ],
      [
         'key' => 'balicafe',
         'label' => 'BaliCafé',
         'category' => 'kopi',
         'href' => route('products.non-supresso', ['brand' => 'balicafe']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'balicafe']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'ucafe',
         'label' => 'UCAFÉ',
         'category' => 'kopi',
         'href' => route('products.non-supresso', ['brand' => 'ucafe']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'ucafe']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'rs',
         'label' => 'Rasa Sayang',
         'category' => 'kopi',
         'href' => route('products.non-supresso', ['brand' => 'rasa-sayang']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'rasa-sayang']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'tb',
         'label' => 'Tugu Buaya',
         'category' => 'kopi',
         'href' => route('products.non-supresso', ['brand' => 'tugu-buaya']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'tugu-buaya']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'ue',
         'label' => 'Uang Emas',
         'category' => 'kopi',
         'href' => route('products.non-supresso', ['brand' => 'uang-emas']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'uang-emas']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'brochoco',
         'label' => 'BROCHOCO',
         'category' => 'Cokelat',
         'href' => route('products.non-supresso', ['brand' => 'brochoco']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'brochoco']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'jaheku',
         'label' => 'Jaheku',
         'category' => 'Jahe',
         'href' => route('products.non-supresso', ['brand' => 'jaheku']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'jaheku']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'intirasa',
         'label' => 'intiRasa',
         'category' => 'Santan',
         'href' => route('products.non-supresso', ['brand' => 'intirasa']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'intirasa']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
      [
         'key' => 'hc',
         'label' => 'Hao Cafe',
         'category' => 'kopi',
         'href' => route('products.non-supresso', ['brand' => 'hao-cafe']),
         'ariaCurrent' => Nav::ariaCurrent('products.non-supresso', ['brand' => 'hao-cafe']),
         'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Tempore non aliquam veniam rerum voluptatum excepturi earum numquam officiis aliquid fugiat! Deleniti in maiores rem molestias eos aspernatur consectetur corrupti cumque.',
      ],
   ];

   $foodserviceItems = [
      [
         'key' => 'coffee',
         'anchor' => 'kopi',
         'label' => 'Kopi',
         'heading' => 'kopi',
         'description' => 'Dari biji kopi Sumatra hingga Papua, serangkaian kopi spesial Indonesia yang terkenal di seluruh dunia.',
      ],
      [
         'key' => 'creamer',
         'anchor' => 'krimer',
         'label' => 'Krimer',
         'heading' => 'krimer',
         'description' => 'Krimer berkualitas dengan standar produksi dan penjaminan mutu yang tinggi, untuk skala konsumsi rumah ataupun industri.',
      ],
      [
         'key' => 'tea',
         'anchor' => 'teh',
         'label' => 'Teh',
         'heading' => 'teh',
         'description' => 'Teh autentik Indonesia dengan pengalaman tradisi ngeteh yang kaya. Rasa yang kuat dengan tekstur yang lembut.',
      ],
      [
         'key' => 'ginger',
         'anchor' => 'jahe',
         'label' => 'Jahe',
         'heading' => 'jahe',
         'description' => 'Minuman jahe premium yang diracik untuk memberikan kehangatan yang seimbang sempurna, dalam berbagai varian yang istimewa.',
      ],
      [
         'key' => 'cocoa',
         'anchor' => 'cokelat',
         'label' => 'Cokelat',
         'heading' => 'Cokelat',
         'description' => 'Dipetik dari kebun kakao asli Indonesia, lini produk cokelat kami mengutamakan rasa yang asli dengan tekstur yang lembut, kaya dan mewah.',
      ],
      [
         'key' => 'sugar',
         'anchor' => 'gula',
         'label' => 'Gula',
         'heading' => 'gula',
         'description' => 'Gula dan berbagai produk pemanis lainnya juga tersedia dalam berbagai tipe, ukuran dan skala produksi/bisnis.',
      ],
   ];

   $coffeeMachines = [
      [
         'key' => 'full-auto',
         'label' => 'Mesin Kopi Full-Otomatis',
         'heading' => 'mesin kopi full-otomatis',
         'description' => 'Siapkan kopi dalam hitungan menit, dengan hanya tap pada mesin yang mudah penggunaannya. Bentuknya ergonomis dan bisa diandalkan setiap hari.',
      ],
      [
         'key' => 'semi-auto',
         'label' => 'Mesin Kopi Semi-Otomatis',
         'heading' => 'mesin kopi semi-otomatis',
         'description' => 'Sajikan kopi dengan mudah, memanfaatkan mesin semi-otomatis yang terpercaya. Mudah digunakan, siap dalam hitungan menit.',
      ],
      [
         'key' => 'brewing-systems',
         'label' => 'Sistem Seduh Kopi',
         'heading' => 'sistem seduh kopi',
         'description' => 'Dengan pengetahuan pakar kopi, kami mempersembahkan sistem penyeduhan kopi yang sesuai untuk berbagai keperluan dan metode penyajian. Semua demi kualitas dan rasa kopi terbaik.',
      ],
      [
         'key' => 'coffee-capsules',
         'label' => 'Mesin Kapsul Kopi',
         'heading' => 'Mesin Kapsul Kopi',
         'description' => 'Menyajikan kopi dengan lebih mudah. Mesin kapsul kopi yang mudah digunakan, hemat energi demi pengalaman kopi terbaik.',
      ],
      [
         'key' => 'grinders',
         'label' => 'Alat Penggiling',
         'heading' => 'alat penggiling',
         'description' => 'Untuk penggunaan pribadi dan profesional, dapatkan manfaat terbaik dari mesin giling kopi kami, cara lebih baik dalam menyajikan aslinya rasa kopi.',
      ],
   ];

   $beverageDispensers = [
      [
         'key' => 'instant-machines',
         'label' => 'Mesin Minuman Instan',
         'heading' => 'mesin minuman instan',
         'description' => 'Jaga kualitas minuman tetap paling baik, dan sajikan lebih baik menggunakan mesin minuman instan kami.',
      ],
      [
         'key' => 'cold-drink',
         'label' => 'Mesin Minuman Dingin',
         'heading' => 'mesin minuman dingin',
         'description' => 'Untuk berbagai jenis minuman segar! Dispenser minuman dingin kami telah siap untuk berbagai kegunaan, semua untuk kelancaran aktivitas Anda.',
      ],
   ];

   $accessories = [
      [
         'key' => 'milk-frothers',
         'label' => 'Pembuih Susu',
         'heading' => 'pembuih susu',
         'lang' => null,
         'description' => 'Menjaga kualitas produk susu Anda pada tingkat kesegaran paling tinggi. Koleksi alat pengaduk susu kami memudahkan Anda menikmati susu segar setiap hari.',
      ],
      [
         'key' => 'electric-kettles',
         'label' => 'Ketel Elektrik',
         'heading' => 'ketel elektrik',
         'lang' => null,
         'description' => 'Menjaga kopi dan teh pada suhu optimum memerlukan dedikasi khusus. Ketel elektrik membuat suhu terjaga dalam waktu yang lebih lama, memastikan hasil seduhan tetap prima.',
      ],
      [
         'key' => 'french-press',
         'label' => 'French Press',
         'heading' => 'french press',
         'lang' => 'en',
         'description' => 'Sentuhan artistik dari alat French Press kini lebih dekat dengan keseharian Anda.',
      ],
      [
         'key' => 'moka-pot',
         'label' => 'Moka Pot',
         'heading' => 'moka pot',
         'lang' => null,
         'description' => 'Menggunakan sistem aliran moka pot yang legendaris, metode seduh favorit kami menghasilkan produk dan pengalaman kopi yang nyata.',
      ],
      [
         'key' => 'double-wall-glass-cups',
         'label' => 'Gelas Dua Lapis',
         'heading' => 'gelas dua lapis',
         'lang' => null,
         'description' => 'Sentuhan artistik dalam penyajian kopi, semua dalam bentuk gelas unik ini.',
      ],
   ];

   $marketplaces = [
      ['key' => 'tokopedia', 'label' => 'Tokopedia', 'image' => 'logo-tokopedia'],
      ['key' => 'shopee', 'label' => 'Shopee', 'image' => 'logo-shopee'],
      ['key' => 'lazada', 'label' => 'Lazada', 'image' => 'logo-lazada'],
      ['key' => 'blibli', 'label' => 'Blibli', 'image' => 'logo-blibli'],
      ['key' => 'tiktok', 'label' => 'TikTok Shop', 'image' => 'logo-tiktok-shop'],
   ];
@endphp

<nav class="navbar navbar-expand d-none d-lg-block" aria-label="Navigasi utama" style="--bs-navbar-padding-y: 2rem;">
   <div class="container mb-3">
      <a href="{{ route('home') }}" class="navbar-brand d-flex p-0">
         <img src="{{ asset('template/assets/images/logo-indraco-est.png') }}"
            data-img-theme-light="{{ asset('template/assets/images/logo-indraco-est.png') }}"
            data-img-theme-dark="{{ asset('template/assets/images/logo-indraco-est-invert.png') }}" alt="Logo INDRACO"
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
               tentang kami
            </a>
         </li>
         <li class="dropdown" data-mega-dropdown>
            <a href="{{ route('products.index') }}" data-nav {{ Nav::ariaCurrent('products.index') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('products.index') }}"
               data-mega-toggle aria-expanded="false" aria-haspopup="true" aria-controls="mega-menu-produk">
               produk
            </a>
            <div id="mega-menu-produk"
               class="dropdown-menu start-0 end-0 rounded-0 border-start-0 border-top-0 border-end-0 shadow">
               <div class="container">
                  <p class="fs-5 fw-bold mb-2">Produk Kami</p>
                  <hr class="border-body">
                  <div class="d-flex h-100 last-vr-none">
                     <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                        <a href="#" class="nav-link link-body-emphasis link-opacity-50-hover px-0 active"
                           id="v-pills-product-consumen-tab" data-mega-tab data-bs-target="#v-pills-product-consumen"
                           role="tab" aria-controls="v-pills-product-consumen" aria-selected="true">
                           Produk Konsumen
                        </a>
                        <a href="{{ route('foodservice') }}" {{ Nav::ariaCurrent('foodservice') }}
                           class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                           id="v-pills-product-foodservice-tab" data-mega-tab
                           data-bs-target="#v-pills-product-foodservice" role="tab"
                           aria-controls="v-pills-product-foodservice" aria-selected="false">
                           Jasa Boga
                        </a>
                        <a href="{{ route('equipment') }}" {{ Nav::ariaCurrent('equipment') }}
                           class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                           id="v-pills-product-machines-tab" data-mega-tab data-bs-target="#v-pills-product-machines"
                           role="tab" aria-controls="v-pills-product-machines" aria-selected="false">
                           Mesin-mesin &amp; Peralatan Khusus
                        </a>
                     </div>
                     <div class="tab-content w-100">
                        <div class="tab-pane fade h-100 show active" id="v-pills-product-consumen" role="tabpanel"
                           aria-labelledby="v-pills-product-consumen-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 @foreach ($consumerBrands as $brand)
                                    <a href="{{ $brand['href'] }}" {{ $brand['ariaCurrent'] }}
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-product-consumen-{{ $brand['key'] }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-product-consumen-{{ $brand['key'] }}" role="tab"
                                       aria-controls="v-pills-product-consumen-{{ $brand['key'] }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $brand['label'] }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($consumerBrands as $brand)
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-product-consumen-{{ $brand['key'] }}" role="tabpanel"
                                       aria-labelledby="v-pills-product-consumen-{{ $brand['key'] }}-tab" tabindex="0">
                                       <div class="vstack h-100">
                                          <p class="fs-3 text-capitalize">
                                             <span class="fw-bold">{{ $brand['label'] }}</span>
                                             <span class="fw-thin">{{ $brand['category'] }}</span>
                                          </p>
                                          <p>{{ $brand['description'] }}</p>
                                          <div class="brand-thumbnails mt-auto">
                                             @for ($i = 0; $i < 3; $i++)
                                                <div class="ratio ratio-1x1 w-100 bg-body-tertiary">
                                                   <img alt="" loading="lazy" decoding="async"
                                                      class="img-slot object-fit-cover bg-body z-1">
                                                   <img src="{{ asset('template/assets/images/no-image.png') }}"
                                                      data-img-theme-light="{{ asset('template/assets/images/no-image.png') }}"
                                                      data-img-theme-dark="{{ asset('template/assets/images/no-image-invert.png') }}"
                                                      alt="" aria-hidden="true" loading="lazy" decoding="async"
                                                      class="object-fit-contain top-50 start-50 translate-middle w-50 z-0">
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
                                    <a href="{{ route('foodservice') }}#{{ $item['anchor'] }}"
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-product-foodservice-{{ $item['key'] }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-product-foodservice-{{ $item['key'] }}" role="tab"
                                       aria-controls="v-pills-product-foodservice-{{ $item['key'] }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $item['label'] }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($foodserviceItems as $item)
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-product-foodservice-{{ $item['key'] }}" role="tabpanel"
                                       aria-labelledby="v-pills-product-foodservice-{{ $item['key'] }}-tab"
                                       tabindex="0">
                                       <p class="fs-3 text-capitalize">
                                          <span class="fw-bold">{{ $item['heading'] }}</span>
                                       </p>
                                       <p>{{ $item['description'] }}</p>
                                    </div>
                                 @endforeach
                              </div>
                           </div>

                        </div>
                        <div class="tab-pane fade h-100" id="v-pills-product-machines" role="tabpanel"
                           aria-labelledby="v-pills-product-machines-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 <a href="{{ route('equipment') }}#mesin-kopi"
                                    class="nav-link link-body-emphasis link-opacity-50-hover px-0 active"
                                    id="v-pills-product-tools-machines-tab" data-mega-tab
                                    data-bs-target="#v-pills-product-tools-machines" role="tab"
                                    aria-controls="v-pills-product-tools-machines" aria-selected="true">
                                    Mesin Kopi
                                 </a>
                                 <a href="{{ route('equipment') }}#dispenser-minuman"
                                    class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                                    id="v-pills-product-tools-beverage-tab" data-mega-tab
                                    data-bs-target="#v-pills-product-tools-beverage" role="tab"
                                    aria-controls="v-pills-product-tools-beverage" aria-selected="false">
                                    Dispenser Minuman
                                 </a>
                                 <a href="{{ route('equipment') }}#aksesoris"
                                    class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                                    id="v-pills-product-tools-accessories-tab" data-mega-tab
                                    data-bs-target="#v-pills-product-tools-accessories" role="tab"
                                    aria-controls="v-pills-product-tools-accessories" aria-selected="false">
                                    Aksesoris
                                 </a>
                                 <a href="#" class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                                    id="v-pills-product-tools-warranty-tab" data-mega-tab
                                    data-bs-target="#v-pills-product-tools-warranty" role="tab"
                                    aria-controls="v-pills-product-tools-warranty" aria-selected="false">
                                    Pendaftaran Garansi
                                 </a>
                              </div>
                              <div class="tab-content w-100">
                                 <div class="tab-pane fade h-100 show active" id="v-pills-product-tools-machines"
                                    role="tabpanel" aria-labelledby="v-pills-product-tools-machines-tab" tabindex="0">

                                    <div class="d-flex h-100 last-vr-none">
                                       <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                          @foreach ($coffeeMachines as $machine)
                                             <a href="#"
                                                class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                                id="v-pills-product-tools-machines-{{ $machine['key'] }}-tab"
                                                data-mega-tab
                                                data-bs-target="#v-pills-product-tools-machines-{{ $machine['key'] }}"
                                                role="tab"
                                                aria-controls="v-pills-product-tools-machines-{{ $machine['key'] }}"
                                                aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                {{ $machine['label'] }}
                                             </a>
                                          @endforeach
                                       </div>
                                       <div class="tab-content w-100">
                                          @foreach ($coffeeMachines as $machine)
                                             <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                                id="v-pills-product-tools-machines-{{ $machine['key'] }}"
                                                role="tabpanel"
                                                aria-labelledby="v-pills-product-tools-machines-{{ $machine['key'] }}-tab"
                                                tabindex="0">
                                                <p class="fs-3 text-capitalize">
                                                   <span class="fw-bold">{{ $machine['heading'] }}</span>
                                                </p>
                                                <p>{{ $machine['description'] }}</p>
                                             </div>
                                          @endforeach
                                       </div>
                                    </div>

                                 </div>
                                 <div class="tab-pane fade h-100" id="v-pills-product-tools-beverage" role="tabpanel"
                                    aria-labelledby="v-pills-product-tools-beverage-tab" tabindex="0">

                                    <div class="d-flex h-100 last-vr-none">
                                       <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                          @foreach ($beverageDispensers as $dispenser)
                                             <a href="#"
                                                class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                                id="v-pills-product-tools-beverage-{{ $dispenser['key'] }}-tab"
                                                data-mega-tab
                                                data-bs-target="#v-pills-product-tools-beverage-{{ $dispenser['key'] }}"
                                                role="tab"
                                                aria-controls="v-pills-product-tools-beverage-{{ $dispenser['key'] }}"
                                                aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                {{ $dispenser['label'] }}
                                             </a>
                                          @endforeach
                                       </div>
                                       <div class="tab-content w-100">
                                          @foreach ($beverageDispensers as $dispenser)
                                             <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                                id="v-pills-product-tools-beverage-{{ $dispenser['key'] }}"
                                                role="tabpanel"
                                                aria-labelledby="v-pills-product-tools-beverage-{{ $dispenser['key'] }}-tab"
                                                tabindex="0">
                                                <p class="fs-3 text-capitalize">
                                                   <span class="fw-bold">{{ $dispenser['heading'] }}</span>
                                                </p>
                                                <p>{{ $dispenser['description'] }}</p>
                                             </div>
                                          @endforeach
                                       </div>
                                    </div>

                                 </div>
                                 <div class="tab-pane fade h-100" id="v-pills-product-tools-accessories" role="tabpanel"
                                    aria-labelledby="v-pills-product-tools-accessories-tab" tabindex="0">

                                    <div class="d-flex h-100 last-vr-none">
                                       <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                          @foreach ($accessories as $accessory)
                                             <a href="#"
                                                class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                                id="v-pills-product-tools-accessories-{{ $accessory['key'] }}-tab"
                                                data-mega-tab
                                                data-bs-target="#v-pills-product-tools-accessories-{{ $accessory['key'] }}"
                                                role="tab"
                                                aria-controls="v-pills-product-tools-accessories-{{ $accessory['key'] }}"
                                                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                @if ($accessory['lang']) lang="{{ $accessory['lang'] }}" @endif>
                                                {{ $accessory['label'] }}
                                             </a>
                                          @endforeach
                                       </div>
                                       <div class="tab-content w-100">
                                          @foreach ($accessories as $accessory)
                                             <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                                id="v-pills-product-tools-accessories-{{ $accessory['key'] }}"
                                                role="tabpanel"
                                                aria-labelledby="v-pills-product-tools-accessories-{{ $accessory['key'] }}-tab"
                                                tabindex="0">
                                                <p class="fs-3 text-capitalize">
                                                   <span class="fw-bold"
                                                      @if ($accessory['lang']) lang="{{ $accessory['lang'] }}" @endif>{{ $accessory['heading'] }}</span>
                                                </p>
                                                <p>{{ $accessory['description'] }}</p>
                                             </div>
                                          @endforeach
                                       </div>
                                    </div>

                                 </div>
                                 <div class="tab-pane fade h-100" id="v-pills-product-tools-warranty" role="tabpanel"
                                    aria-labelledby="v-pills-product-tools-warranty-tab" tabindex="0">
                                    <p class="fs-3">Pendaftaran Garansi</p>
                                 </div>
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
               bisnis
            </a>
         </li>
         <li class="dropdown" data-mega-dropdown>
            <a href="{{ route('store') }}" data-nav {{ Nav::ariaCurrent('store') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('store') }}"
               data-mega-toggle aria-expanded="false" aria-haspopup="true" aria-controls="mega-menu-toko-daring">
               toko daring
            </a>
            <div id="mega-menu-toko-daring"
               class="dropdown-menu start-0 end-0 rounded-0 border-start-0 border-top-0 border-end-0 shadow">
               <div class="container">
                  <p class="fs-5 fw-bold mb-2">Toko Daring</p>
                  <hr class="border-body">
                  <div class="d-flex h-100 last-vr-none">
                     <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                        <a href="#" class="nav-link link-body-emphasis link-opacity-50-hover px-0 active"
                           id="v-pills-official-store-tab" data-mega-tab data-bs-target="#v-pills-official-store"
                           role="tab" aria-controls="v-pills-official-store" aria-selected="true">
                           Gerai Resmi
                        </a>
                        <a href="#" class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                           id="v-pills-marketplace-tab" data-mega-tab data-bs-target="#v-pills-marketplace" role="tab"
                           aria-controls="v-pills-marketplace" aria-selected="false">
                           Lokapasar
                        </a>
                     </div>
                     <div class="tab-content w-100">
                        <div class="tab-pane fade h-100 show active" id="v-pills-official-store" role="tabpanel"
                           aria-labelledby="v-pills-official-store-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 <a href="https://supresso.com/" target="_blank" rel="noopener noreferrer"
                                    class="nav-link link-body-emphasis link-opacity-50-hover px-0 active"
                                    id="v-pills-official-store-supresso-tab" data-mega-tab
                                    data-bs-target="#v-pills-official-store-supresso" role="tab"
                                    aria-controls="v-pills-official-store-supresso" aria-selected="true">
                                    Supresso
                                 </a>
                                 <a href="{{ config('company.indraco_store_url') }}" target="_blank"
                                    rel="noopener noreferrer"
                                    class="nav-link link-body-emphasis link-opacity-50-hover px-0"
                                    id="v-pills-official-store-indracostore-tab" data-mega-tab
                                    data-bs-target="#v-pills-official-store-indracostore" role="tab"
                                    aria-controls="v-pills-official-store-indracostore" aria-selected="false">
                                    INDRACO Store
                                 </a>
                              </div>
                              <div class="tab-content w-100">
                                 <div class="tab-pane fade h-100 show active" id="v-pills-official-store-supresso"
                                    role="tabpanel" aria-labelledby="v-pills-official-store-supresso-tab" tabindex="0">
                                    <div class="container-fluid py-2 px-3">
                                       <p class="small text-body-secondary">Gerai Resmi :</p>
                                       <img src="{{ asset('template/assets/images/logo-supresso-typograph.png') }}"
                                          data-img-theme-light="{{ asset('template/assets/images/logo-supresso-typograph.png') }}"
                                          data-img-theme-dark="{{ asset('template/assets/images/logo-supresso-typograph-invert.png') }}"
                                          alt="Logo Toko Daring Supresso" class="logo-brand-olshop" loading="lazy"
                                          decoding="async">
                                    </div>
                                 </div>
                                 <div class="tab-pane fade h-100" id="v-pills-official-store-indracostore"
                                    role="tabpanel" aria-labelledby="v-pills-official-store-indracostore-tab"
                                    tabindex="0">
                                    <div class="container-fluid py-2 px-3">
                                       <p class="small text-body-secondary">Gerai Resmi :</p>
                                       <img src="{{ asset('template/assets/images/logo-indracostore.png') }}"
                                          data-img-theme-light="{{ asset('template/assets/images/logo-indracostore.png') }}"
                                          data-img-theme-dark="{{ asset('template/assets/images/logo-indracostore-invert.png') }}"
                                          alt="Logo Toko Daring INDRACO Store" class="logo-brand-olshop" loading="lazy"
                                          decoding="async">
                                    </div>
                                 </div>
                              </div>
                           </div>

                        </div>
                        <div class="tab-pane fade h-100" id="v-pills-marketplace" role="tabpanel"
                           aria-labelledby="v-pills-marketplace-tab" tabindex="0">

                           <div class="d-flex h-100 last-vr-none">
                              <div class="nav flex-column" role="tablist" aria-orientation="vertical">
                                 @foreach ($marketplaces as $marketplace)
                                    <a href="#" target="_blank" rel="noopener noreferrer"
                                       class="nav-link link-body-emphasis link-opacity-50-hover px-0 {{ $loop->first ? 'active' : '' }}"
                                       id="v-pills-marketplace-{{ $marketplace['key'] }}-tab" data-mega-tab
                                       data-bs-target="#v-pills-marketplace-{{ $marketplace['key'] }}" role="tab"
                                       aria-controls="v-pills-marketplace-{{ $marketplace['key'] }}"
                                       aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                       {{ $marketplace['label'] }}
                                    </a>
                                 @endforeach
                              </div>
                              <div class="tab-content w-100">
                                 @foreach ($marketplaces as $marketplace)
                                    <div class="tab-pane fade h-100 {{ $loop->first ? 'show active' : '' }}"
                                       id="v-pills-marketplace-{{ $marketplace['key'] }}" role="tabpanel"
                                       aria-labelledby="v-pills-marketplace-{{ $marketplace['key'] }}-tab"
                                       tabindex="0">
                                       <div class="container-fluid py-2 px-3">
                                          <p class="small text-body-secondary">Lokapasar :</p>
                                          <img
                                             src="{{ asset('template/assets/images/'.$marketplace['image'].'.png') }}"
                                             data-img-theme-light="{{ asset('template/assets/images/'.$marketplace['image'].'.png') }}"
                                             data-img-theme-dark="{{ asset('template/assets/images/'.$marketplace['image'].'-invert.png') }}"
                                             alt="Logo Toko Daring {{ $marketplace['label'] }}"
                                             class="logo-brand-olshop" loading="lazy" decoding="async">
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
               berita
            </a>
         </li>
         <li>
            <a href="{{ route('downloads') }}" data-nav {{ Nav::ariaCurrent('downloads') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('downloads') }}">
               unduhan
            </a>
         </li>
         <li>
            <a href="{{ route('career') }}" data-nav {{ Nav::ariaCurrent('career') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('career') }}">
               karir
            </a>
         </li>
         <li>
            <a href="{{ route('contact') }}" data-nav {{ Nav::ariaCurrent('contact') }}
               class="link-body-emphasis text-decoration-none link-opacity-50-hover text-capitalize {{ Nav::activeClass('contact') }}">
               kontak
            </a>
         </li>
      </ul>
      <div class="d-flex fs-5" style="column-gap: 2rem;">
         <x-theme-toggle />
         <x-modal-search-toggle />
      </div>
   </div>
</nav>
