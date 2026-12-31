@use('App\Support\SiteData')

<div class="modal fade" id="adminMediaLibraryModal" tabindex="-1" aria-labelledby="adminMediaLibraryTitle"
   aria-hidden="true" data-list-url="{{ route('admin.media-library.index') }}"
   data-upload-url="{{ route('admin.media-library.upload') }}">
   <div class="modal-dialog modal-xl modal-dialog-centered align-items-stretch modal-dialog-scrollable">
      <div class="modal-content">
         <div class="modal-header py-3">
            <h2 class="modal-title h5 fw-semibold mb-0" id="adminMediaLibraryTitle">Pilih Media</h2>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
         </div>

         <div class="modal-body">
            <!-- Baris pencarian, filter folder, urutkan, dan tampilan -->
            <div class="row g-2 align-items-center mb-3">
               <div class="col-md-5">
                  <div class="input-group input-group-sm">
                     <span class="input-group-text text-body-secondary" aria-hidden="true"><i
                           class="bi bi-search"></i></span>
                     <input type="search" id="adminMediaSearch" class="form-control" placeholder="Cari nama berkas..."
                        aria-label="Cari nama berkas">
                  </div>
               </div>
               <div class="col-6 col-md-3">
                  <select id="adminMediaFolder" class="form-select form-select-sm" aria-label="Filter folder media">
                     <option value="all">Semua Media</option>
                     <option value="uploaded">Unggahan Admin</option>
                  </select>
               </div>
               <div class="col-6 col-md-2">
                  <select id="adminMediaSort" class="form-select form-select-sm" aria-label="Urutkan media">
                     <option value="newest">Terbaru</option>
                     <option value="oldest">Terlama</option>
                     <option value="name_asc">Nama A–Z</option>
                     <option value="name_desc">Nama Z–A</option>
                     <option value="size_asc">Ukuran Terkecil</option>
                     <option value="size_desc">Ukuran Terbesar</option>
                  </select>
               </div>
               <div class="col-12 col-md-2 d-flex justify-content-md-end">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Mode tampilan media">
                     <button type="button" class="btn btn-outline-secondary active" data-media-view="grid"
                        aria-label="Tampilan kotak" title="Tampilan kotak">
                        <i class="bi bi-grid" aria-hidden="true"></i>
                     </button>
                     <button type="button" class="btn btn-outline-secondary" data-media-view="list"
                        aria-label="Tampilan daftar" title="Tampilan daftar">
                        <i class="bi bi-list-ul" aria-hidden="true"></i>
                     </button>
                  </div>
               </div>
            </div>

            <!-- Zona seret & lepas / unggah langsung ala Shopify -->
            <div id="adminMediaDropzone" class="admin-media-dropzone rounded-3 p-3 p-md-4 text-center mb-3">
               <input type="file" id="adminMediaDropInput" class="d-none" accept=".jpg,.jpeg,.png,.webp">
               <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-1">
                  <button type="button" id="adminMediaUploadBtn" class="btn btn-outline-primary btn-sm">
                     <i class="bi bi-cloud-arrow-up me-1" aria-hidden="true"></i>Unggah Media Baru
                  </button>
               </div>
               <p class="small text-body-secondary mb-0">
                  Seret dan lepas gambar ke sini (JPG, PNG, WebP — maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis
                  dioptimalkan ke WebP).
               </p>
               <div id="adminMediaUploadStatus" class="small mt-2 d-none" aria-live="polite"></div>
            </div>

            <!-- Daftar / Grid Media -->
            <div id="adminMediaLoading" class="text-center py-5 text-body-secondary d-none">
               <div class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></div>
               <span>Memuat pustaka media...</span>
            </div>

            <div id="adminMediaEmpty" class="text-center py-5 text-body-secondary d-none">
               <i class="bi bi-images fs-2 d-block mb-2" aria-hidden="true"></i>
               <p class="mb-0 small">Belum ada gambar yang cocok dengan filter ini. Unggah media baru di atas.</p>
            </div>

            <div id="adminMediaGrid" class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-3"></div>
         </div>

         <div class="modal-footer justify-content-between py-2">
            <div class="small text-body-secondary text-truncate me-2" id="adminMediaFooterInfo">
               Pilih satu gambar atau unggah gambar baru.
            </div>
            <div class="d-flex gap-2 flex-shrink-0">
               <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
               <button type="button" id="adminMediaConfirmBtn" class="btn btn-primary btn-sm" disabled>Selesai</button>
            </div>
         </div>
      </div>
   </div>
</div>
