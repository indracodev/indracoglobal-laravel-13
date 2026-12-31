@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Pustaka Media')
@section('page-title', 'Pustaka Media')

@section('content')
   @include('admin.partials.flash-alerts')

   @php
      $isSuperAdmin = (bool) auth()->user()?->isSuperAdmin();
      $hasMediaSettingsError = $isSuperAdmin && $errors->hasAny([
         'media_max_dimension',
         'media_wide_max_dimension',
         'media_target_max_kb',
         'media_upload_max_mb',
      ]);
   @endphp

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-images"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">Pustaka Media</h1>
            <p class="text-body-secondary small mb-0">
               Kelola seluruh gambar unggahan dalam satu folder <code>media/</code> dengan deteksi duplikat otomatis dan pantau pemakaian lintas modul{{ $isSuperAdmin ? ', serta atur kompresi gambar langsung di sini' : '' }}.
            </p>
         </div>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         @if (($stats['unused_count'] ?? 0) > 0)
            <form method="post" action="{{ route('admin.media.purge-unused') }}" class="d-inline"
               data-confirm="Hapus permanen {{ number_format($stats['unused_count']) }} berkas media yang tidak terpakai ({{ $stats['unused_size_label'] }})? Berkas yang sedang dipakai tidak akan disentuh.">
               @csrf
               @method('DELETE')
               <button type="submit" class="btn btn-outline-danger btn-sm">
                  <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Bersihkan Tidak Terpakai ({{ number_format($stats['unused_count']) }})
               </button>
            </form>
         @endif
         @if ($isSuperAdmin)
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse"
               data-bs-target="#mediaCompressionSettings" aria-expanded="{{ $hasMediaSettingsError ? 'true' : 'false' }}"
               aria-controls="mediaCompressionSettings">
               <i class="bi bi-sliders me-1" aria-hidden="true"></i>Pengaturan Kompresi
            </button>
         @endif
      </div>
   </div>

   @if ($isSuperAdmin)
   <!-- Panel Pengaturan Kompresi & Batas Media (khusus Superadmin) -->
   <div class="collapse {{ $hasMediaSettingsError ? 'show' : '' }} mb-4" id="mediaCompressionSettings">
      <div class="card shadow-sm border-primary-subtle">
         <div class="card-header bg-body d-flex align-items-center justify-content-between gap-2">
            <div>
               <h2 class="h6 fw-semibold mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-sliders text-primary" aria-hidden="true"></i>
                  <span>Pengaturan Kompresi &amp; Batas Media Gambar</span>
               </h2>
               <p class="small text-body-secondary mb-0 mt-1">
                  Setiap gambar baru otomatis diperkecil proporsional dan dikonversi ke WebP sesuai batas ini (kecuali Favicon, OG Image SEO, dan Logo Utama Terang).
               </p>
            </div>
         </div>
         <div class="card-body">
            <form method="post" action="{{ route('admin.media.settings.update') }}" class="row g-3">
               @csrf
               @method('PUT')
               <div class="col-sm-6 col-lg-3">
                  <label for="media_max_dimension" class="form-label small fw-medium">Dimensi Standar (px)</label>
                  <input type="number" id="media_max_dimension" name="media_max_dimension"
                     class="form-control form-control-sm @error('media_max_dimension') is-invalid @enderror"
                     min="600" max="2400" step="50" required
                     value="{{ old('media_max_dimension', $mediaSettings['media_max_dimension']) }}">
                  <div class="form-text">600–2400 px (produk, berita, logo).</div>
               </div>
               <div class="col-sm-6 col-lg-3">
                  <label for="media_wide_max_dimension" class="form-label small fw-medium">Dimensi Lebar / Latar (px)</label>
                  <input type="number" id="media_wide_max_dimension" name="media_wide_max_dimension"
                     class="form-control form-control-sm @error('media_wide_max_dimension') is-invalid @enderror"
                     min="1200" max="2560" step="50" required
                     value="{{ old('media_wide_max_dimension', $mediaSettings['media_wide_max_dimension']) }}">
                  <div class="form-text">1200–2560 px (spanduk, peta, latar).</div>
               </div>
               <div class="col-sm-6 col-lg-3">
                  <label for="media_target_max_kb" class="form-label small fw-medium">Target Ukuran Hasil (KB)</label>
                  <select id="media_target_max_kb" name="media_target_max_kb"
                     class="form-select form-select-sm @error('media_target_max_kb') is-invalid @enderror">
                     @foreach ([300 => '300 KB (Sangat Ringan)', 500 => '500 KB (Disarankan)', 750 => '750 KB (Seimbang)', 1000 => '1.000 KB / 1 MB (Tinggi)'] as $kb => $label)
                        <option value="{{ $kb }}" @selected((int) old('media_target_max_kb', $mediaSettings['media_target_max_kb']) === $kb)>
                           {{ $label }}
                        </option>
                     @endforeach
                  </select>
                  <div class="form-text">Kualitas WebP disesuaikan otomatis.</div>
               </div>
               <div class="col-sm-6 col-lg-3">
                  <label for="media_upload_max_mb" class="form-label small fw-medium">Batas File Mentah (MB)</label>
                  <select id="media_upload_max_mb" name="media_upload_max_mb"
                     class="form-select form-select-sm @error('media_upload_max_mb') is-invalid @enderror">
                     @foreach ([2 => '2 MB', 4 => '4 MB (Disarankan)', 6 => '6 MB', 8 => '8 MB'] as $mb => $label)
                        <option value="{{ $mb }}" @selected((int) old('media_upload_max_mb', $mediaSettings['media_upload_max_mb']) === $mb)>
                           {{ $label }}
                        </option>
                     @endforeach
                  </select>
                  <div class="form-text">
                     Sebelum dikompresi.@if ($mediaSettings['php_limit_info'] !== '') Server PHP: {{ $mediaSettings['php_limit_info'] }}.@endif
                  </div>
               </div>
               <div class="col-12 d-flex justify-content-end gap-2">
                  <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse"
                     data-bs-target="#mediaCompressionSettings">Tutup</button>
                  <button type="submit" class="btn btn-primary btn-sm">
                     <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan Pengaturan Kompresi
                  </button>
               </div>
            </form>
         </div>
      </div>
   </div>
   @endif

   <!-- Ringkasan Penyimpanan -->
   <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Total Unggahan</div>
                  <div class="admin-quick-number">{{ $stats['uploaded_count'] }} berkas</div>
               </div>
               <span class="admin-icon-badge admin-tone-blue" aria-hidden="true">
                  <i class="bi bi-images"></i>
               </span>
            </div>
         </div>
      </div>
      <div class="col-6 col-lg-3">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Ukuran Penyimpanan</div>
                  <div class="admin-quick-number">{{ $stats['uploaded_size_label'] }}</div>
               </div>
               <span class="admin-icon-badge admin-tone-violet" aria-hidden="true">
                  <i class="bi bi-hdd"></i>
               </span>
            </div>
         </div>
      </div>
      <div class="col-6 col-lg-3">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Sedang Dipakai</div>
                  <div class="admin-quick-number text-success">{{ $stats['used_count'] }} berkas</div>
               </div>
               <span class="admin-icon-badge admin-tone-green" aria-hidden="true">
                  <i class="bi bi-check2-circle"></i>
               </span>
            </div>
         </div>
      </div>
      <div class="col-6 col-lg-3">
         <div class="card admin-stat-card h-100">
            <div class="card-body py-3 d-flex align-items-center justify-content-between gap-2">
               <div>
                  <div class="small text-body-secondary">Tidak Terpakai</div>
                  <div class="admin-quick-number text-warning-emphasis">
                     {{ $stats['unused_count'] }} berkas
                     @if ($stats['unused_count'] > 0)
                        <span class="admin-kpi-meta fw-normal text-body-secondary">({{ $stats['unused_size_label'] }})</span>
                     @endif
                  </div>
               </div>
               <span class="admin-icon-badge admin-tone-amber" aria-hidden="true">
                  <i class="bi bi-archive"></i>
               </span>
            </div>
         </div>
      </div>
   </div>

   <!-- Unggah Banyak Gambar Sekaligus -->
   <div class="card shadow-sm mb-4">
      <div class="card-body">
         <h2 class="h6 fw-semibold mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-cloud-arrow-up text-primary" aria-hidden="true"></i>
            <span>Unggah Media Baru (Hingga 20 Gambar Sekaligus)</span>
         </h2>
         <form method="post" action="{{ route('admin.media.bulk-upload') }}" enctype="multipart/form-data"
            class="row g-2 align-items-end">
            @csrf
            <div class="col-md-6">
               <label for="bulk_files" class="form-label small text-body-secondary mb-1">
                  Pilih Gambar (JPG, PNG, WebP — maks. {{ SiteData::mediaUploadMaxMb() }} MB/berkas, duplikat otomatis dilewati)
               </label>
               <input type="file" id="bulk_files" name="files[]" class="form-control form-control-sm"
                  accept=".jpg,.jpeg,.png,.webp,.ico" multiple required>
            </div>
            <div class="col-md-4">
               <label for="bulk_profile" class="form-label small text-body-secondary mb-1">Profil Kompresi</label>
               <select id="bulk_profile" name="profile" class="form-select form-select-sm">
                  <option value="standard">Standar (maks. {{ SiteData::mediaMaxDimension() }} px, WebP ~{{ SiteData::mediaTargetMaxKb() }} KB)</option>
                  <option value="wide">Lebar / Latar (maks. {{ SiteData::mediaWideMaxDimension() }} px, WebP ~{{ SiteData::mediaTargetMaxKb() }} KB)</option>
                  <option value="preserve_format">Jaga Format Asli (JPG/PNG)</option>
               </select>
            </div>
            <div class="col-md-2 d-grid">
               <button type="submit" class="btn btn-primary btn-sm">
                  <i class="bi bi-cloud-arrow-up me-1" aria-hidden="true"></i>Unggah
               </button>
            </div>
         </form>
      </div>
   </div>

   <!-- Filter & Pencarian Instan -->
   <form method="get" action="{{ route('admin.media.index') }}" class="row g-2 align-items-end mb-3"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-3">
         <label for="media_q" class="form-label small text-body-secondary mb-1">Cari Nama / Modul</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="media_q" name="q" class="form-control"
               value="{{ $search }}" placeholder="Nama berkas atau modul...">
         </div>
      </div>
      <div class="col-6 col-lg-2">
         <label for="media_folder" class="form-label small text-body-secondary mb-1">Sumber</label>
         <select id="media_folder" name="folder" class="form-select form-select-sm">
            <option value="uploaded" @selected($selectedFolder === 'uploaded')>Unggahan Admin</option>
            <option value="all" @selected($selectedFolder === 'all')>Semua Media</option>
            <option value="assets" @selected($selectedFolder === 'assets')>Aset Bawaan</option>
         </select>
      </div>
      <div class="col-6 col-lg-2">
         <label for="media_module" class="form-label small text-body-secondary mb-1">Dipakai di Modul</label>
         <select id="media_module" name="module" class="form-select form-select-sm">
            <option value="all" @selected(($selectedModule ?? 'all') === 'all')>Semua Modul</option>
            @foreach ($modules as $mod)
               <option value="{{ $mod['label'] }}" @selected(($selectedModule ?? 'all') === $mod['label'])>
                  {{ $mod['label'] }} ({{ $mod['count'] }})
               </option>
            @endforeach
         </select>
      </div>
      <div class="col-6 col-lg-2">
         <label for="media_usage" class="form-label small text-body-secondary mb-1">Pemakaian</label>
         <select id="media_usage" name="usage" class="form-select form-select-sm">
            <option value="all" @selected($selectedUsage === 'all')>Semua Status</option>
            <option value="used" @selected($selectedUsage === 'used')>Sedang Dipakai</option>
            <option value="unused" @selected($selectedUsage === 'unused')>Tidak Terpakai</option>
         </select>
      </div>
      <div class="col-6 col-sm-4 col-lg-2">
         <label for="media_sort" class="form-label small text-body-secondary mb-1">Urutkan</label>
         <select id="media_sort" name="sort" class="form-select form-select-sm">
            <option value="newest" @selected($selectedSort === 'newest')>Terbaru</option>
            <option value="oldest" @selected($selectedSort === 'oldest')>Terlama</option>
            <option value="name_asc" @selected($selectedSort === 'name_asc')>Nama A–Z</option>
            <option value="name_desc" @selected($selectedSort === 'name_desc')>Nama Z–A</option>
            <option value="size_desc" @selected($selectedSort === 'size_desc')>Ukuran Terbesar</option>
            <option value="size_asc" @selected($selectedSort === 'size_asc')>Ukuran Terkecil</option>
         </select>
      </div>
      <div class="col-6 col-sm-4 col-lg-auto">
         <label for="media_per_page" class="form-label small text-body-secondary mb-1">Tampil</label>
         <select id="media_per_page" name="per_page" class="form-select form-select-sm">
            @foreach (($perPageOptions ?? [12, 24, 48, 96]) as $opt)
               <option value="{{ $opt }}" @selected((int) ($perPage ?? 24) === $opt)>{{ $opt }} media</option>
            @endforeach
         </select>
      </div>
      <div class="col-auto d-flex align-items-center gap-1" data-live-filter-actions>
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if ($selectedFolder !== 'uploaded' || ($selectedModule ?? 'all') !== 'all' || $selectedUsage !== 'all' || $selectedSort !== 'newest' || $search !== '' || (int) ($perPage ?? 24) !== (int) ($defaultPerPage ?? 24))
            <a href="{{ route('admin.media.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <!-- Grid Media (langsung di atas kanvas tanpa pembungkus kartu ganda) -->
   <div data-live-filter-results>
      @if ($mediaItems->isEmpty())
         <div class="card">
            <div class="card-body text-center text-body-secondary py-5">
               <i class="bi bi-images fs-2 d-block mb-2" aria-hidden="true"></i>
               <p class="mb-0 small">Tidak ada berkas media yang cocok dengan filter ini.</p>
            </div>
         </div>
      @else
         <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-6 g-3">
            @foreach ($mediaItems as $item)
               <div class="col">
                  <article class="admin-media-tile h-100 d-flex flex-column">
                     <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                        class="admin-media-card-thumb mb-2 text-decoration-none" title="Buka gambar ukuran penuh">
                        <img src="{{ $item['url'] }}" alt="{{ $item['name'] }}" loading="lazy">
                     </a>

                     <div class="small fw-medium text-truncate" title="{{ $item['path'] }}">
                        {{ $item['name'] }}
                     </div>
                     <div class="admin-kpi-meta text-body-secondary mb-2">
                        {{ $item['folder_label'] }} &middot; {{ $item['size_label'] }}
                     </div>

                     <div class="mb-2">
                        @if ($item['is_builtin'])
                           <x-admin.badge tone="secondary">Aset Bawaan</x-admin.badge>
                        @elseif ($item['used_count'] > 0)
                           <x-admin.badge tone="success" title="Dipakai pada: {{ implode(', ', $item['used_in']) }}">
                              Dipakai ({{ $item['used_count'] }})
                           </x-admin.badge>
                           <div class="admin-kpi-meta text-body-secondary text-truncate mt-1"
                              title="{{ implode(', ', $item['used_in']) }}">
                              {{ implode(', ', $item['used_in']) }}
                           </div>
                        @else
                           <x-admin.badge tone="warning">Tidak Terpakai</x-admin.badge>
                        @endif
                     </div>

                     <div class="mt-auto pt-2 admin-media-tile-footer d-flex justify-content-between align-items-center gap-1">
                        <div class="d-inline-flex align-items-center gap-1">
                           <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                              class="btn btn-outline-secondary btn-sm py-0 px-2" title="Lihat penuh" aria-label="Lihat penuh {{ $item['name'] }}">
                              <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                           </a>
                           <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                              data-copy-text="{{ $item['url'] }}" title="Salin tautan media {{ $item['name'] }}"
                              aria-label="Salin tautan media {{ $item['name'] }}">
                              <i class="bi bi-clipboard" aria-hidden="true"></i>
                           </button>
                        </div>

                        @if ($item['can_delete'])
                           <form method="post" action="{{ route('admin.media.destroy') }}" class="d-inline"
                              data-confirm="Hapus berkas media ini secara permanen dari penyimpanan?">
                              @csrf
                              @method('DELETE')
                              <input type="hidden" name="path" value="{{ $item['path'] }}">
                              <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2">Hapus</button>
                           </form>
                        @else
                           <span class="admin-kpi-meta text-body-secondary">
                              {{ $item['is_builtin'] ? 'Statis' : 'Terlindungi' }}
                           </span>
                        @endif
                     </div>
                  </article>
               </div>
            @endforeach
         </div>

         @if ($mediaItems->hasPages())
            <div class="mt-4">
               {{ $mediaItems->links() }}
            </div>
         @endif
      @endif
   </div>
@endsection
