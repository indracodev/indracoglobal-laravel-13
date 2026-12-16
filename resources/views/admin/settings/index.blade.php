@extends('layouts.admin')

@section('title', 'Pengaturan Situs')
@section('page-title', 'Pengaturan Situs')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="mb-4">
      <h1 class="h4 fw-semibold mb-1">Pengaturan Struktural &amp; Situs</h1>
      <p class="text-body-secondary small mb-0">Kelola informasi perusahaan, kontak penjualan, tautan garansi, dan konfigurasi global situs.</p>
   </div>

   @php
      $groupLabels = [
         'company' => 'Informasi Perusahaan',
         'sales' => 'Kontak Penjualan (Domestik & Internasional)',
         'structural' => 'Struktural & Global',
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
         'email_getra' => 'Surel General Trade (Getra)',
         'email_motra' => 'Surel Modern Trade (Motra)',
         'email_ecom' => 'Surel E-commerce (Ecom)',
         'email_fopro' => 'Surel Food Service (Fopro)',
         'email_fobev' => 'Surel F&B Services (Fobev)',
         'email_inbus' => 'Surel International Business (Inbus)',
         'admin_title' => 'Judul Panel Admin',
         'copyright_year' => 'Tahun Hak Cipta',
         'footer_tagline' => 'Tagline Footer',
         'warranty_url' => 'URL Pendaftaran Garansi',
         'youtube_hero_id' => 'ID Video YouTube Hero Beranda',
         'default_theme' => 'Tema Awal Situs (Kunjungan Pertama)',
         'theme_control_style' => 'Gaya Tombol Pengalih Tema',
         'default_locale' => 'Bahasa Awal Situs (Kunjungan Pertama)',
         'admin_idle_timeout_minutes' => 'Batas Waktu Tidak Aktif Panel Admin',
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
      ];
      $keyHelp = [
         'default_theme' => 'Berlaku saat pengunjung pertama kali membuka situs sebelum memilih tema secara manual.',
         'theme_control_style' => 'Mengatur tampilan pengalih tema di navigasi publik, halaman masuk, dan panel admin.',
         'default_locale' => 'Menentukan bahasa tujuan saat pengunjung membuka alamat utama situs sebelum memilih bahasa secara manual.',
         'admin_idle_timeout_minutes' => 'Menutup sesi admin secara otomatis bila tidak ada aktivitas selama durasi terpilih (dengan peringatan 1 menit sebelumnya).',
      ];
   @endphp

   <form method="post" action="{{ route('admin.settings.update') }}">
      @csrf
      @method('PUT')

      @foreach ($settingGroups as $group => $items)
         <section class="card shadow-sm mb-4" aria-labelledby="setting-group-{{ $group }}">
            <div class="card-header bg-body">
               <h2 id="setting-group-{{ $group }}" class="h6 mb-0 fw-semibold">
                  {{ $groupLabels[$group] ?? ucfirst($group) }}
               </h2>
            </div>
            <div class="card-body">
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
                                 rows="2" class="form-control @error($errKey . '.id') is-invalid @enderror"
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
                                 rows="2" class="form-control @error($errKey . '.en') is-invalid @enderror"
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
                           <input type="{{ in_array($setting->type, ['email', 'url'], true) ? $setting->type : 'text' }}"
                              id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]"
                              class="form-control @error($errKey) is-invalid @enderror"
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
            </div>
         </section>
      @endforeach

      <div class="text-end">
         <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
      </div>
   </form>
@endsection
