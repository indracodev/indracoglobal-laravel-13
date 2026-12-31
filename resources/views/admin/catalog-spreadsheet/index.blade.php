@extends('layouts.admin')

@section('title', 'Ekspor / Impor Katalog')
@section('page-title', 'Ekspor / Impor Katalog')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-spreadsheet text-primary" aria-hidden="true"></i>
            <span>Ekspor &amp; Impor Katalog Produk</span>
         </h1>
         <p class="text-body-secondary small mb-0">
            Unduh seluruh data <strong>Merek</strong>, <strong>Varian Produk</strong>, dan <strong>SKU Produk</strong> ke Excel / LibreOffice Calc (<code>.xlsx</code>), sunting massal, lalu unggah kembali dengan pratinjau sebelum diterapkan.
         </p>
      </div>
      <div class="d-flex flex-wrap gap-2">
         <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-award me-1" aria-hidden="true"></i>Daftar Merek
         </a>
         <a href="{{ route('admin.product-variants.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-palette me-1" aria-hidden="true"></i>Daftar Varian
         </a>
         <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-box-seam me-1" aria-hidden="true"></i>Daftar SKU
         </a>
      </div>
   </div>

   <div class="row g-4 mb-4">
      {{-- Langkah 1: Unduh Data Terkini --}}
      <div class="col-12 col-lg-6">
         <section class="card shadow-sm h-100" aria-labelledby="exportHeading">
            <div class="card-header bg-body">
               <h2 id="exportHeading" class="h6 fw-semibold mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-download text-primary" aria-hidden="true"></i>
                  <span>1. Unduh Data &amp; Template Terbaru (.xlsx)</span>
               </h2>
            </div>
            <div class="card-body d-flex flex-column justify-content-between gap-3">
               <div class="small text-body-secondary">
                  <p class="mb-2">
                     Berkas dibuat <strong>langsung dari data terbaru</strong> saat ini ({{ number_format($stats['brands']) }} merek, {{ number_format($stats['variants']) }} varian, {{ number_format($stats['products']) }} SKU) dalam 4 sheet:
                  </p>
                  <ul class="mb-2 ps-3">
                     <li><strong>Merek</strong> — data seluruh merek (nama, kategori, tata letak, deskripsi ID/EN, <code>store_url</code>, urutan, status).</li>
                     <li><strong>SKU Produk</strong> — data seluruh SKU (nama, kemasan, gramatur, <code>buy_url</code>, urutan, status).</li>
                     <li><strong>Varian Produk</strong> — data seluruh varian (deskripsi, catatan rasa, komposisi, skor, warna, urutan, status).</li>
                     <li><strong>Referensi</strong> — daftar <em>slug</em> valid (Merek, Koleksi, Jenis, Kemasan, Gramatur) untuk disalin saat menambah/mengubah data.</li>
                  </ul>
                  <p class="mb-0">
                     <i class="bi bi-shield-check text-success me-1" aria-hidden="true"></i>
                     <strong>Gambar 100% aman:</strong> logo merek, thumbnail mega-menu, foto produk, ikon varian, dan peta tidak ikut diubah atau dihapus.
                  </p>
               </div>
               <div>
                  <a href="{{ route('admin.catalog-spreadsheet.export') }}" class="btn btn-primary btn-sm">
                     <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i>Unduh Katalog (.xlsx)
                  </a>
               </div>
            </div>
         </section>
      </div>

      {{-- Langkah 2: Unggah & Pratinjau --}}
      <div class="col-12 col-lg-6">
         <section class="card shadow-sm h-100" aria-labelledby="importHeading">
            <div class="card-header bg-body">
               <h2 id="importHeading" class="h6 fw-semibold mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-upload text-primary" aria-hidden="true"></i>
                  <span>2. Unggah &amp; Pratinjau Perubahan (.xlsx / .ods)</span>
               </h2>
            </div>
            <div class="card-body">
               <form method="post" action="{{ route('admin.catalog-spreadsheet.preview') }}" enctype="multipart/form-data">
                  @csrf
                  <div class="mb-3">
                     <label for="spreadsheetFile" class="form-label small fw-medium">Pilih Berkas Hasil Suntingan</label>
                     <input type="file" id="spreadsheetFile" name="spreadsheet"
                        class="form-control form-control-sm @error('spreadsheet') is-invalid @enderror"
                        accept=".xlsx,.ods,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.oasis.opendocument.spreadsheet"
                        required>
                     @error('spreadsheet')
                        <div class="invalid-feedback">{{ $message }}</div>
                     @enderror
                     <div class="form-text">
                        Mendukung <code>.xlsx</code> (Excel / Google Sheets / LibreOffice) dan <code>.ods</code> (LibreOffice Calc), maks. 5 MB.
                     </div>
                  </div>
                  <div class="small text-body-secondary mb-3">
                     <ul class="mb-0 ps-3">
                        <li>Kosongkan kolom <code>id</code> untuk menambah baris baru; isi <code>id</code> untuk memperbarui data lama.</li>
                        <li>Menghapus baris di spreadsheet <strong>tidak menghapus</strong> data di web (gunakan <code>is_active = 0</code> untuk menyembunyikan).</li>
                        <li>Data belum berubah sampai Anda menekan <strong>Konfirmasi &amp; Terapkan</strong> di tahap pratinjau.</li>
                     </ul>
                  </div>
                  <button type="submit" class="btn btn-outline-primary btn-sm">
                     <i class="bi bi-search me-1" aria-hidden="true"></i>Periksa &amp; Tampilkan Pratinjau
                  </button>
               </form>
            </div>
         </section>
      </div>
   </div>

   {{-- Langkah 3: Hasil Pratinjau (Dry-Run) --}}
   @if ($previewState !== null)
      @php
         $preview = $previewState['preview'] ?? [];
         $errorsList = $preview['errors'] ?? [];
         $brandCreate = $preview['brands']['create'] ?? [];
         $brandUpdate = $preview['brands']['update'] ?? [];
         $brandUnchanged = (int) ($preview['brands']['unchanged'] ?? 0);
         $varCreate = $preview['variants']['create'] ?? [];
         $varUpdate = $preview['variants']['update'] ?? [];
         $varUnchanged = (int) ($preview['variants']['unchanged'] ?? 0);
         $prodCreate = $preview['products']['create'] ?? [];
         $prodUpdate = $preview['products']['update'] ?? [];
         $prodUnchanged = (int) ($preview['products']['unchanged'] ?? 0);
         $totalChanges = count($brandCreate) + count($brandUpdate) + count($varCreate) + count($varUpdate) + count($prodCreate) + count($prodUpdate);
      @endphp

      <section class="card shadow-sm border-primary-subtle mb-4" aria-labelledby="previewHeading">
         <div class="card-header bg-body d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
               <h2 id="previewHeading" class="h6 fw-semibold mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-clipboard-check text-primary" aria-hidden="true"></i>
                  <span>3. Pratinjau Impor: {{ $previewState['filename'] ?? 'berkas' }}</span>
               </h2>
               <div class="small text-body-secondary">
                  Diperiksa pada {{ $previewState['uploaded_at'] ?? '-' }}
                  @if (! empty($preview['sheets_found']))
                     &middot; Sheet terbaca: {{ implode(', ', $preview['sheets_found']) }}
                  @endif
               </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
               <form method="post" action="{{ route('admin.catalog-spreadsheet.cancel') }}" class="d-inline">
                  @csrf
                  <button type="submit" class="btn btn-outline-secondary btn-sm">Batalkan</button>
               </form>
               @if ($errorsList === [] && $totalChanges > 0)
                  <form method="post" action="{{ route('admin.catalog-spreadsheet.commit') }}" class="d-inline"
                     data-confirm="Terapkan {{ $totalChanges }} perubahan katalog ke database? Foto produk tidak akan berubah."
                     data-confirm-title="Konfirmasi Impor Excel"
                     data-confirm-label="Ya, Terapkan">
                     @csrf
                     <input type="hidden" name="preview_token" value="{{ $previewState['token'] ?? '' }}">
                     <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Konfirmasi &amp; Terapkan ({{ $totalChanges }} Perubahan)
                     </button>
                  </form>
               @endif
            </div>
         </div>

         <div class="card-body">
            {{-- Ringkasan Angka --}}
            <div class="row g-2 mb-3 small">
               <div class="col-6 col-md-4 col-lg">
                  <div class="rounded p-2 bg-body-secondary">
                     <div class="text-body-secondary">Merek Baru / Diubah</div>
                     <div class="fw-semibold fs-6">{{ count($brandCreate) }} baru &middot; {{ count($brandUpdate) }} ubah</div>
                     <div class="text-body-secondary">{{ $brandUnchanged }} tidak berubah</div>
                  </div>
               </div>
               <div class="col-6 col-md-4 col-lg">
                  <div class="rounded p-2 bg-body-secondary">
                     <div class="text-body-secondary">Varian Baru / Diubah</div>
                     <div class="fw-semibold fs-6">{{ count($varCreate) }} baru &middot; {{ count($varUpdate) }} ubah</div>
                     <div class="text-body-secondary">{{ $varUnchanged }} tidak berubah</div>
                  </div>
               </div>
               <div class="col-6 col-md-4 col-lg">
                  <div class="rounded p-2 bg-body-secondary">
                     <div class="text-body-secondary">SKU Baru / Diubah</div>
                     <div class="fw-semibold fs-6">{{ count($prodCreate) }} baru &middot; {{ count($prodUpdate) }} ubah</div>
                     <div class="text-body-secondary">{{ $prodUnchanged }} tidak berubah</div>
                  </div>
               </div>
               <div class="col-6 col-md-6 col-lg">
                  <div class="rounded p-2 bg-body-secondary">
                     <div class="text-body-secondary">Total Perubahan</div>
                     <div class="fw-semibold fs-6 text-primary">{{ $totalChanges }} baris</div>
                     <div class="text-body-secondary">Siap diterapkan</div>
                  </div>
               </div>
               <div class="col-12 col-md-6 col-lg">
                  <div class="rounded p-2 bg-body-secondary">
                     <div class="text-body-secondary">Kesalahan Validasi</div>
                     <div class="fw-semibold fs-6 {{ $errorsList !== [] ? 'text-danger' : 'text-success' }}">
                        {{ count($errorsList) }} error
                     </div>
                     <div class="text-body-secondary">{{ $errorsList !== [] ? 'Wajib diperbaiki dulu' : 'Siap impor' }}</div>
                  </div>
               </div>
            </div>

            {{-- Daftar Error Validasi --}}
            @if ($errorsList !== [])
               <div class="alert alert-danger mb-3" role="alert">
                  <div class="fw-semibold mb-2 d-flex align-items-center gap-2">
                     <i class="bi bi-exclamation-octagon-fill" aria-hidden="true"></i>
                     <span>Ditemukan {{ count($errorsList) }} kesalahan validasi. Perbaiki berkas lalu unggah ulang:</span>
                  </div>
                  <div class="table-responsive" style="max-height: 260px;">
                     <table class="table table-sm table-bordered bg-body mb-0 small">
                        <thead>
                           <tr>
                              <th scope="col">Sheet</th>
                              <th scope="col">Baris</th>
                              <th scope="col">Keterangan Kesalahan</th>
                           </tr>
                        </thead>
                        <tbody>
                           @foreach ($errorsList as $err)
                              <tr>
                                 <td class="text-nowrap fw-medium">{{ $err['sheet'] }}</td>
                                 <td class="text-nowrap">{{ $err['row'] }}</td>
                                 <td>{{ $err['message'] }}</td>
                              </tr>
                           @endforeach
                        </tbody>
                     </table>
                  </div>
               </div>
            @elseif ($totalChanges === 0)
               <div class="alert alert-info mb-0 small d-flex align-items-center gap-2" role="status">
                  <i class="bi bi-info-circle-fill" aria-hidden="true"></i>
                  <span>Seluruh baris pada berkas sama persis dengan data di database. Tidak ada perubahan yang perlu diterapkan.</span>
               </div>
            @endif

            {{-- Detail Perubahan Merek --}}
            @if ($brandCreate !== [] || $brandUpdate !== [])
               <h3 class="h6 fw-semibold mt-3 mb-2">Perubahan Merek ({{ count($brandCreate) + count($brandUpdate) }})</h3>
               <div class="table-responsive border rounded mb-3" style="max-height: 240px;">
                  <table class="table table-sm table-hover align-middle mb-0 small">
                     <thead>
                        <tr>
                           <th scope="col">Baris</th>
                           <th scope="col">Aksi</th>
                           <th scope="col">Merek / Slug</th>
                           <th scope="col">Kolom Berubah</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($brandCreate as $item)
                           <tr>
                              <td>{{ $item['row'] }}</td>
                              <td><x-admin.badge tone="success">Baru</x-admin.badge></td>
                              <td><strong>{{ $item['label'] }}</strong> <code class="ms-1">{{ $item['slug'] }}</code></td>
                              <td class="text-body-secondary">Data merek baru</td>
                           </tr>
                        @endforeach
                        @foreach ($brandUpdate as $item)
                           <tr>
                              <td>{{ $item['row'] }}</td>
                              <td><x-admin.badge tone="info">Ubah #{{ $item['id'] }}</x-admin.badge></td>
                              <td><strong>{{ $item['label'] }}</strong> <code class="ms-1">{{ $item['slug'] }}</code></td>
                              <td><code>{{ implode(', ', $item['changed']) }}</code></td>
                           </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @endif

            {{-- Detail Perubahan Varian --}}
            @if ($varCreate !== [] || $varUpdate !== [])
               <h3 class="h6 fw-semibold mt-3 mb-2">Perubahan Varian Produk ({{ count($varCreate) + count($varUpdate) }})</h3>
               <div class="table-responsive border rounded mb-3" style="max-height: 260px;">
                  <table class="table table-sm table-hover align-middle mb-0 small">
                     <thead>
                        <tr>
                           <th scope="col">Baris</th>
                           <th scope="col">Aksi</th>
                           <th scope="col">Merek</th>
                           <th scope="col">Varian / Slug</th>
                           <th scope="col">Kolom Berubah</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($varCreate as $item)
                           <tr>
                              <td>{{ $item['row'] }}</td>
                              <td><x-admin.badge tone="success">Baru</x-admin.badge></td>
                              <td>{{ $item['brand'] }}</td>
                              <td><strong>{{ $item['label'] }}</strong> <code class="ms-1">{{ $item['slug'] }}</code></td>
                              <td class="text-body-secondary">Data varian baru</td>
                           </tr>
                        @endforeach
                        @foreach ($varUpdate as $item)
                           <tr>
                              <td>{{ $item['row'] }}</td>
                              <td><x-admin.badge tone="info">Ubah #{{ $item['id'] }}</x-admin.badge></td>
                              <td>{{ $item['brand'] }}</td>
                              <td><strong>{{ $item['label'] }}</strong> <code class="ms-1">{{ $item['slug'] }}</code></td>
                              <td><code>{{ implode(', ', $item['changed']) }}</code></td>
                           </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @endif

            {{-- Detail Perubahan SKU --}}
            @if ($prodCreate !== [] || $prodUpdate !== [])
               <h3 class="h6 fw-semibold mt-3 mb-2">Perubahan SKU Produk ({{ count($prodCreate) + count($prodUpdate) }})</h3>
               <div class="table-responsive border rounded" style="max-height: 320px;">
                  <table class="table table-sm table-hover align-middle mb-0 small">
                     <thead>
                        <tr>
                           <th scope="col">Baris</th>
                           <th scope="col">Aksi</th>
                           <th scope="col">Merek</th>
                           <th scope="col">SKU / Slug</th>
                           <th scope="col">Kolom Berubah</th>
                        </tr>
                     </thead>
                     <tbody>
                        @foreach ($prodCreate as $item)
                           <tr>
                              <td>{{ $item['row'] }}</td>
                              <td><x-admin.badge tone="success">Baru</x-admin.badge></td>
                              <td>{{ $item['brand'] }}</td>
                              <td><strong>{{ $item['label'] }}</strong> <code class="ms-1">{{ $item['slug'] }}</code></td>
                              <td class="text-body-secondary">Data SKU baru</td>
                           </tr>
                        @endforeach
                        @foreach ($prodUpdate as $item)
                           <tr>
                              <td>{{ $item['row'] }}</td>
                              <td><x-admin.badge tone="info">Ubah #{{ $item['id'] }}</x-admin.badge></td>
                              <td>{{ $item['brand'] }}</td>
                              <td><strong>{{ $item['label'] }}</strong> <code class="ms-1">{{ $item['slug'] }}</code></td>
                              <td><code>{{ implode(', ', $item['changed']) }}</code></td>
                           </tr>
                        @endforeach
                     </tbody>
                  </table>
               </div>
            @endif
         </div>
      </section>
   @endif
@endsection
