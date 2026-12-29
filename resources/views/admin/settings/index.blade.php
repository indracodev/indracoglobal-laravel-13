@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Pengaturan Situs')
@section('page-title', 'Pengaturan Situs')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-gear"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">Pengaturan Struktural &amp; Situs</h1>
            <p class="text-body-secondary small mb-0">Kelola informasi perusahaan, identitas visual &amp; logo, SEO, konfigurasi global, dan notifikasi surel.</p>
         </div>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         <a href="{{ route('admin.media.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-images me-1" aria-hidden="true"></i> Kompresi &amp; Pustaka Media
         </a>
         <a href="{{ route('admin.sales-contacts.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-headset me-1" aria-hidden="true"></i> Kelola Kontak Penjualan
         </a>
      </div>
   </div>

   @php
      $groupLabels = [
         'company' => 'Informasi Perusahaan',
         'branding' => 'Identitas Visual & Aset SEO',
         'media' => 'Optimasi & Batas Media Gambar',
         'seo' => 'SEO & Integrasi Eksternal',
         'structural' => 'Struktural & Global',
         'notifications' => 'Notifikasi Surel',
      ];
      $groupIcons = [
         'company' => 'bi-building',
         'branding' => 'bi-palette2',
         'media' => 'bi-images',
         'seo' => 'bi-search',
         'structural' => 'bi-sliders',
         'notifications' => 'bi-bell',
      ];
      $groupDescriptions = [
         'branding' => 'Unggah logo perusahaan, ikon tab browser (favicon), gambar pratinjau media sosial (OG Image), dan latar halaman masuk. Bila dikosongkan atau dikembalikan ke bawaan, situs memakai aset bawaan secara otomatis.',
         'media' => 'Setiap gambar baru yang diunggah melalui panel admin akan diperkecil proporsional dan dikonversi otomatis ke WebP agar halaman cepat dimuat (kecuali Favicon, OG Image SEO, dan Logo Utama Terang untuk kompatibilitas laporan PDF & media sosial).',
         'seo' => 'Atur deskripsi meta bawaan situs serta kode verifikasi dan analitik eksternal tanpa perlu mengubah kode program.',
         'notifications' => 'Aktifkan notifikasi surel otomatis saat pengunjung mengirim pesan dari halaman Kontak (memerlukan konfigurasi SMTP server yang aktif).',
      ];
      $keyLabels = [
         'app_name' => 'Nama Aplikasi',
         'company_name' => 'Nama Perusahaan',
         'domain' => 'Domain',
         'url' => 'URL Utama',
         'address' => 'Alamat Kantor Pusat',
         'maps_url' => 'Tautan Google Maps',
         'phone' => 'Telepon 1',
         'phone_2' => 'Telepon 2',
         'fax' => 'Faksimile',
         'email' => 'Surel Utama',
         'logo_main_light' => 'Logo Utama (Tema Terang)',
         'logo_main_dark' => 'Logo Utama (Tema Gelap)',
         'logo_navbar_light' => 'Logo Navigasi Atas (Tema Terang)',
         'logo_navbar_dark' => 'Logo Navigasi Atas (Tema Gelap)',
         'logo_footer_light' => 'Logo Footer Monokrom (Tema Terang)',
         'logo_footer_dark' => 'Logo Footer Monokrom (Tema Gelap)',
         'site_favicon' => 'Ikon Tab Browser (Favicon)',
         'seo_og_image' => 'Gambar Pratinjau Media Sosial (OG Image SEO)',
         'auth_bg_image' => 'Gambar Latar Halaman Masuk Admin',
         'media_max_dimension' => 'Dimensi Maksimal Gambar Standar (px)',
         'media_wide_max_dimension' => 'Dimensi Maksimal Gambar Lebar / Latar (px)',
         'media_target_max_kb' => 'Target Ukuran Hasil Kompresi (KB)',
         'media_upload_max_mb' => 'Batas Maksimal File Mentah Sebelum Kompresi (MB)',
         'seo_default_description' => 'Deskripsi Meta SEO Bawaan',
         'google_site_verification' => 'Token Verifikasi Google Search Console',
         'google_analytics_id' => 'ID Google Analytics 4 (GA4)',
         'admin_title' => 'Judul Panel Admin',
         'copyright_year' => 'Tahun Hak Cipta',
         'footer_tagline' => 'Tagline Footer',
         'warranty_url' => 'URL Pendaftaran Garansi',
         'youtube_hero_id' => 'ID Video YouTube Hero Beranda',
         'default_theme' => 'Tema Awal Situs (Kunjungan Pertama)',
         'theme_control_style' => 'Gaya Tombol Pengalih Tema',
         'default_locale' => 'Bahasa Awal Situs (Kunjungan Pertama)',
         'admin_idle_timeout_minutes' => 'Batas Waktu Tidak Aktif Panel Admin',
         'contact_notify_enabled' => 'Notifikasi Surel Pesan Kontak Masuk',
         'contact_notify_email' => 'Surel Penerima Notifikasi',
      ];
      $selectOptions = [
         'default_theme' => [
            'light' => 'Terang (Default)',
            'dark' => 'Gelap',
            'auto' => 'Otomatis (Menyesuaikan Tema Browser/Perangkat)',
         ],
         'theme_control_style' => [
            'toggle' => 'Tombol Toggle (1 Klik Terang/Gelap)',
            'dropdown' => 'Dropdown Menu (Terang / Gelap / Otomatis)',
         ],
         'default_locale' => [
            'auto' => 'Otomatis (Menyesuaikan Region / Bahasa Browser)',
            'id' => 'Bahasa Indonesia (ID)',
            'en' => 'Bahasa Inggris (EN)',
         ],
         'admin_idle_timeout_minutes' => [
            '5' => '5 Menit',
            '15' => '15 Menit',
            '30' => '30 Menit (Disarankan)',
            '60' => '60 Menit (1 Jam)',
            '120' => '120 Menit (2 Jam)',
            '0' => 'Nonaktif (Ikuti Masa Sesi Server)',
         ],
         'contact_notify_enabled' => [
            '0' => 'Nonaktif (Hanya Simpan di Panel Admin)',
            '1' => 'Aktif (Kirim Surel Pemberitahuan)',
         ],
         'media_target_max_kb' => [
            '300' => '300 KB (Sangat Ringan)',
            '500' => '500 KB (Disarankan)',
            '750' => '750 KB (Seimbang)',
            '1000' => '1.000 KB / 1 MB (Kualitas Tinggi)',
         ],
         'media_upload_max_mb' => [
            '2' => '2 MB',
            '4' => '4 MB (Disarankan)',
            '6' => '6 MB',
            '8' => '8 MB',
         ],
      ];
      $phpLimitInfo = SiteData::phpUploadMaxLabel();
      $maxUploadMb = SiteData::mediaUploadMaxMb();
      $keyHelp = [
         'logo_main_light' => 'Dipakai di sidebar admin, halaman masuk, halaman tautan, laporan PDF, dan metadata SEO. Format PNG/JPG/WebP, maks. '.$maxUploadMb.' MB.',
         'logo_main_dark' => 'Versi warna terang untuk tampilan mode gelap (sidebar admin, halaman masuk, halaman tautan). Otomatis dioptimasi ke WebP, maks. '.$maxUploadMb.' MB.',
         'logo_navbar_light' => 'Logo lebar di header situs publik pada tema terang. Otomatis dioptimasi ke WebP, maks. '.$maxUploadMb.' MB.',
         'logo_navbar_dark' => 'Logo lebar di header situs publik pada tema gelap. Otomatis dioptimasi ke WebP, maks. '.$maxUploadMb.' MB.',
         'logo_footer_light' => 'Logo monokrom di footer situs publik pada tema terang. Otomatis dioptimasi ke WebP, maks. '.$maxUploadMb.' MB.',
         'logo_footer_dark' => 'Logo monokrom di footer situs publik pada tema gelap. Otomatis dioptimasi ke WebP, maks. '.$maxUploadMb.' MB.',
         'site_favicon' => 'Ikon kecil pada tab browser seluruh halaman (publik, admin, masuk, tautan). Format ICO/PNG/JPG/WebP, maks. 512 KB, disarankan rasio 1:1.',
         'seo_og_image' => 'Gambar pratinjau saat tautan situs dibagikan ke WhatsApp, LinkedIn, Facebook, atau X. Disarankan 1200×630 px (format asli dijaga, maks. '.$maxUploadMb.' MB).',
         'auth_bg_image' => 'Gambar latar belakang halaman masuk panel admin (memakai batas dimensi lebar & otomatis WebP, maks. '.$maxUploadMb.' MB).',
         'media_max_dimension' => 'Rentang 600–2400 px (default 1200 px). Berlaku untuk berita, produk/SKU, spanduk, merek, jasa boga, peralatan, toko daring, portal karir, sampul brosur, dan logo.',
         'media_wide_max_dimension' => 'Rentang 1200–2560 px (default 1920 px). Berlaku khusus gambar bidang lebar: latar halaman masuk, foto lokasi pabrik, dan ilustrasi bagian halaman statis.',
         'media_target_max_kb' => 'Server otomatis menyesuaikan kualitas kompresi bertahap agar berkas hasil mendekati atau di bawah batas ukuran ini.',
         'media_upload_max_mb' => 'Ukuran file mentah maksimal yang dapat dipilih admin sebelum dikompresi server.'.($phpLimitInfo !== '' ? ' Kapasitas server PHP saat ini: '.$phpLimitInfo.'.' : ''),
         'seo_default_description' => 'Dipakai sebagai meta description halaman publik apabila halaman terkait tidak memiliki deskripsi SEO khusus.',
         'google_site_verification' => 'Opsional. Isi nilai token dari atribut content="..." milik meta google-site-verification.',
         'google_analytics_id' => 'Opsional. Format ID pengukuran GA4, misalnya G-XXXXXXXXXX. Kosongkan jika tidak menggunakan Google Analytics.',
         'default_theme' => 'Berlaku saat pengunjung pertama kali membuka situs sebelum memilih tema secara manual.',
         'theme_control_style' => 'Mengatur tampilan pengalih tema di navigasi publik, halaman masuk, dan panel admin.',
         'default_locale' => 'Menentukan bahasa tujuan saat pengunjung membuka alamat utama situs sebelum memilih bahasa secara manual.',
         'admin_idle_timeout_minutes' => 'Menutup sesi admin secara otomatis bila tidak ada aktivitas selama durasi terpilih (dengan peringatan 1 menit sebelumnya).',
         'contact_notify_enabled' => 'Bila diaktifkan dan SMTP belum siap, pesan pengunjung tetap aman tersimpan di panel admin.',
         'contact_notify_email' => 'Kosongkan untuk memakai Surel Utama perusahaan secara otomatis.',
      ];
      $tabShortLabels = [
         'company' => 'Perusahaan',
         'branding' => 'Logo & Visual',
         'seo' => 'SEO',
         'structural' => 'Tampilan & Global',
         'notifications' => 'Notifikasi Surel',
      ];
      $darkPreviewKeys = ['logo_main_dark', 'logo_navbar_dark', 'logo_footer_dark'];

      $groupHasErrors = [];
      foreach ($settingGroups as $gKey => $gItems) {
         $hasErr = false;
         foreach ($gItems as $gSetting) {
            if (
               $errors->has("settings.{$gSetting->key}")
               || $errors->has("settings.{$gSetting->key}.id")
               || $errors->has("settings.{$gSetting->key}.en")
               || $errors->has("images.{$gSetting->key}")
            ) {
               $hasErr = true;
               break;
            }
         }
         $groupHasErrors[$gKey] = $hasErr;
      }

      $groupKeys = $settingGroups->keys()->all();
      $requestedTab = (string) old('active_tab', request()->query('tab', ''));
      $firstErrorGroup = collect($groupHasErrors)->filter()->keys()->first();
      $activeTab = is_string($firstErrorGroup)
         ? $firstErrorGroup
         : (in_array($requestedTab, $groupKeys, true) ? $requestedTab : ($groupKeys[0] ?? 'company'));
   @endphp

   <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <input type="hidden" name="active_tab" id="settingsActiveTabInput" value="{{ $activeTab }}">

      <ul class="nav nav-tabs mb-3 flex-nowrap overflow-x-auto" id="adminSettingsTabs" role="tablist"
         data-admin-settings-tabs>
         @foreach ($settingGroups as $group => $items)
            @php $isTabActive = $activeTab === $group; @endphp
            <li class="nav-item flex-shrink-0" role="presentation">
               <button type="button"
                  class="nav-link d-inline-flex align-items-center gap-2 {{ $isTabActive ? 'active' : '' }}"
                  id="settings-tab-{{ $group }}" data-bs-toggle="tab"
                  data-bs-target="#settings-pane-{{ $group }}" data-settings-tab-key="{{ $group }}"
                  role="tab" aria-controls="settings-pane-{{ $group }}"
                  aria-selected="{{ $isTabActive ? 'true' : 'false' }}">
                  <i class="bi {{ $groupIcons[$group] ?? 'bi-sliders' }}" aria-hidden="true"></i>
                  <span>{{ $tabShortLabels[$group] ?? ($groupLabels[$group] ?? ucfirst($group)) }}</span>
                  @if (! empty($groupHasErrors[$group]))
                     <span class="badge text-bg-danger rounded-pill" style="font-size: 0.65rem;">!</span>
                  @endif
               </button>
            </li>
         @endforeach
      </ul>

      <div class="tab-content" id="adminSettingsTabContent">
         @foreach ($settingGroups as $group => $items)
            @php $isTabActive = $activeTab === $group; @endphp
            <div class="tab-pane fade {{ $isTabActive ? 'show active' : '' }}" id="settings-pane-{{ $group }}"
               role="tabpanel" aria-labelledby="settings-tab-{{ $group }}" tabindex="0">
               <section class="card shadow-sm mb-4" aria-labelledby="setting-group-{{ $group }}">
                  <div class="card-header bg-body">
                     <h2 id="setting-group-{{ $group }}" class="h6 mb-0 fw-semibold d-flex align-items-center gap-2">
                        <i class="bi {{ $groupIcons[$group] ?? 'bi-sliders' }} text-primary" aria-hidden="true"></i>
                        <span>{{ $groupLabels[$group] ?? ucfirst($group) }}</span>
                     </h2>
                     @if (isset($groupDescriptions[$group]))
                        <p class="small text-body-secondary mb-0 mt-1">{{ $groupDescriptions[$group] }}</p>
                     @endif
                  </div>
                  <div class="card-body">
               @if ($group === 'branding')
                  <div class="row g-4">
                     @foreach ($items as $setting)
                        @php
                           $label = $keyLabels[$setting->key] ?? $setting->key;
                           $isCustom = SiteData::brandingIsCustom($setting->key);
                           $previewUrl = SiteData::brandingUrl($setting->key);
                           $errKey = "images.{$setting->key}";
                           $helpId = "setting-{$setting->key}-help";
                           $errId = "setting-{$setting->key}-error";
                           $isDarkPreview = in_array($setting->key, $darkPreviewKeys, true);
                           $acceptAttr = $setting->key === 'site_favicon'
                              ? '.ico,.png,.jpg,.jpeg,.webp,image/x-icon,image/png,image/jpeg,image/webp'
                              : '.png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp';
                           $isWide = in_array($setting->key, ['seo_og_image', 'auth_bg_image'], true);
                           $settingProfile = match ($setting->key) {
                              'site_favicon' => 'original',
                              'seo_og_image', 'logo_main_light' => 'preserve_format',
                              'auth_bg_image' => 'wide',
                              default => 'standard',
                           };
                           $currentSettingPath = $setting->resolvedValue(null, '');
                           $oldSelectedSetting = (string) old("selected_images.{$setting->key}", '');
                           $effectiveSettingPath = $oldSelectedSetting !== '' ? $oldSelectedSetting : $currentSettingPath;
                           $effectivePreviewUrl = $oldSelectedSetting !== ''
                              ? (SiteData::mediaUrl($oldSelectedSetting) ?? $previewUrl)
                              : $previewUrl;
                        @endphp
                        <div class="col-12 col-md-6">
                           <div class="h-100 d-flex flex-column gap-2" data-media-picker
                              data-directory="branding" data-profile="{{ $settingProfile }}"
                              data-allow-ico="{{ $setting->key === 'site_favicon' ? '1' : '0' }}"
                              data-initial-path="{{ $effectiveSettingPath }}">
                              <div class="d-flex justify-content-between align-items-center gap-2">
                                 <label for="image-btn-{{ $setting->key }}" class="form-label fw-medium mb-0">{{ $label }}</label>
                                 <x-admin.badge :tone="$isCustom ? 'primary' : 'secondary'">
                                    {{ $isCustom ? 'Kustom' : 'Bawaan' }}
                                 </x-admin.badge>
                              </div>

                              <div class="rounded d-flex align-items-center justify-content-center p-3 {{ $isDarkPreview ? 'bg-dark' : 'bg-light' }}"
                                 style="min-height: 92px;" data-media-preview-wrap>
                                 <img src="{{ $effectivePreviewUrl }}" alt="Pratinjau {{ $label }}"
                                    class="{{ $isWide ? 'img-fluid rounded' : 'object-fit-contain' }} {{ $effectivePreviewUrl === '' ? 'd-none' : '' }}"
                                    style="max-height: {{ $setting->key === 'site_favicon' ? '40px' : ($isWide ? '110px' : '56px') }}; max-width: 100%;"
                                    data-media-preview-img>
                              </div>

                              <div>
                                 <div class="input-group input-group-sm">
                                    <button type="button" id="image-btn-{{ $setting->key }}"
                                       class="btn btn-outline-primary text-nowrap" data-media-picker-open>
                                       <i class="bi bi-images me-1" aria-hidden="true"></i>Pilih / Unggah Media
                                    </button>
                                    <input type="text" class="form-control bg-body-tertiary" readonly
                                       value="{{ $effectiveSettingPath !== '' ? basename($effectiveSettingPath) : '' }}"
                                       placeholder="Aset bawaan — klik untuk buka galeri"
                                       aria-label="Berkas gambar terpilih untuk {{ $label }}"
                                       data-media-display-input data-media-picker-open style="cursor: pointer;">
                                 </div>
                                 <input type="file" id="image-{{ $setting->key }}" name="images[{{ $setting->key }}]"
                                    accept="{{ $acceptAttr }}" class="d-none" tabindex="-1" aria-hidden="true"
                                    data-media-file-input>
                                 <input type="hidden" name="selected_images[{{ $setting->key }}]" value="{{ $oldSelectedSetting }}" data-media-selected-input>
                                 <div class="small mt-1 {{ $oldSelectedSetting !== '' ? '' : 'd-none' }}" data-media-selected-meta>
                                    <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle me-1">Galeri</span>
                                    <code data-media-selected-name>{{ $oldSelectedSetting !== '' ? basename($oldSelectedSetting) : '' }}</code>
                                    <button type="button" class="btn btn-link btn-sm p-0 ms-2 text-decoration-none text-secondary {{ $oldSelectedSetting !== '' ? '' : 'd-none' }}"
                                       data-media-clear-selection>Batalkan</button>
                                 </div>
                                 @error($errKey)
                                    <div id="{{ $errId }}" class="invalid-feedback d-block">{{ $message }}</div>
                                 @enderror
                                 @if (isset($keyHelp[$setting->key]))
                                    <div id="{{ $helpId }}" class="form-text">{{ $keyHelp[$setting->key] }}</div>
                                 @endif
                              </div>

                              @if ($isCustom)
                                 <div class="form-check mt-auto pt-1">
                                    <input type="checkbox" class="form-check-input" id="reset-{{ $setting->key }}"
                                       name="reset_images[{{ $setting->key }}]" value="1" data-media-remove-checkbox>
                                    <label class="form-check-label small text-danger" for="reset-{{ $setting->key }}">
                                       Kembalikan ke aset bawaan
                                    </label>
                                 </div>
                              @endif
                           </div>
                        </div>
                     @endforeach
                  </div>
               @else
                  @foreach ($items as $setting)
                     @php
                        $label = $keyLabels[$setting->key] ?? $setting->key;
                        $errKey = "settings.{$setting->key}";
                        $helpId = isset($keyHelp[$setting->key]) ? "setting-{$setting->key}-help" : null;
                        $errId = "setting-{$setting->key}-error";
                     @endphp

                     @if ($setting->is_translatable)
                        <div class="row g-3 mb-3">
                           <div class="col-12 col-md-6">
                              <label for="setting-{{ $setting->key }}-id" class="form-label">{{ $label }} (ID)</label>
                              @if ($setting->type === 'textarea')
                                 <textarea id="setting-{{ $setting->key }}-id" name="settings[{{ $setting->key }}][id]"
                                    rows="3" class="form-control @error($errKey . '.id') is-invalid @enderror"
                                    @error($errKey . '.id') aria-invalid="true" aria-describedby="{{ $errId }}-id" @enderror>{{ old("settings.{$setting->key}.id", $setting->rawTranslation('value', 'id')) }}</textarea>
                              @else
                                 <input type="text" id="setting-{{ $setting->key }}-id"
                                    name="settings[{{ $setting->key }}][id]"
                                    class="form-control @error($errKey . '.id') is-invalid @enderror"
                                    @error($errKey . '.id') aria-invalid="true" aria-describedby="{{ $errId }}-id" @enderror
                                    value="{{ old("settings.{$setting->key}.id", $setting->rawTranslation('value', 'id')) }}">
                              @endif
                              @error($errKey . '.id')
                                 <div id="{{ $errId }}-id" class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>
                           <div class="col-12 col-md-6">
                              <label for="setting-{{ $setting->key }}-en" class="form-label">{{ $label }} (EN)</label>
                              @if ($setting->type === 'textarea')
                                 <textarea id="setting-{{ $setting->key }}-en" name="settings[{{ $setting->key }}][en]"
                                    rows="3" class="form-control @error($errKey . '.en') is-invalid @enderror"
                                    @error($errKey . '.en') aria-invalid="true" aria-describedby="{{ $errId }}-en" @enderror>{{ old("settings.{$setting->key}.en", $setting->rawTranslation('value', 'en')) }}</textarea>
                              @else
                                 <input type="text" id="setting-{{ $setting->key }}-en"
                                    name="settings[{{ $setting->key }}][en]"
                                    class="form-control @error($errKey . '.en') is-invalid @enderror"
                                    @error($errKey . '.en') aria-invalid="true" aria-describedby="{{ $errId }}-en" @enderror
                                    value="{{ old("settings.{$setting->key}.en", $setting->rawTranslation('value', 'en')) }}">
                              @endif
                              @error($errKey . '.en')
                                 <div id="{{ $errId }}-en" class="invalid-feedback">{{ $message }}</div>
                              @enderror
                           </div>
                           @if (isset($keyHelp[$setting->key]))
                              <div class="col-12 mt-1">
                                 <div id="{{ $helpId }}" class="form-text mt-0">{{ $keyHelp[$setting->key] }}</div>
                              </div>
                           @endif
                        </div>
                     @else
                        @php
                           $describedBy = trim(($helpId ? $helpId . ' ' : '') . ($errors->has($errKey) ? $errId : ''));
                        @endphp
                        <div class="mb-3">
                           <label for="setting-{{ $setting->key }}" class="form-label">{{ $label }}</label>
                           @if (isset($selectOptions[$setting->key]))
                              @php
                                 $selectedVal = old("settings.{$setting->key}", $setting->resolvedValue());
                              @endphp
                              <select id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                                 class="form-select @error($errKey) is-invalid @enderror"
                                 @error($errKey) aria-invalid="true" @enderror
                                 @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif>
                                 @foreach ($selectOptions[$setting->key] as $optValue => $optLabel)
                                    <option value="{{ $optValue }}" @selected($selectedVal === $optValue)>{{ $optLabel }}</option>
                                 @endforeach
                              </select>
                           @else
                              @php
                                 $inputType = match ($setting->type) {
                                     'email' => 'email',
                                     'url' => 'url',
                                     'number' => 'number',
                                     default => 'text',
                                 };
                                 $numMin = $setting->key === 'media_wide_max_dimension' ? 1200 : ($setting->key === 'media_max_dimension' ? 600 : null);
                                 $numMax = $setting->key === 'media_wide_max_dimension' ? 2560 : ($setting->key === 'media_max_dimension' ? 2400 : null);
                              @endphp
                              <input type="{{ $inputType }}"
                                 id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                                 class="form-control @error($errKey) is-invalid @enderror"
                                 @if ($numMin !== null) min="{{ $numMin }}" max="{{ $numMax }}" step="10" @endif
                                 @error($errKey) aria-invalid="true" @enderror
                                 @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
                                 value="{{ old("settings.{$setting->key}", $setting->resolvedValue()) }}">
                           @endif
                           @error($errKey)
                              <div id="{{ $errId }}" class="invalid-feedback">{{ $message }}</div>
                           @enderror
                           @if (isset($keyHelp[$setting->key]))
                              <div id="{{ $helpId }}" class="form-text">{{ $keyHelp[$setting->key] }}</div>
                           @endif
                        </div>
                     @endif
                  @endforeach
               @endif
                  </div>
               </section>
            </div>
         @endforeach
      </div>

      <div class="text-end">
         <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan Pengaturan
         </button>
      </div>
   </form>
@endsection
