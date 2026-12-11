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
      ];
   @endphp

   <form method="post" action="{{ route('admin.settings.update') }}">
      @csrf
      @method('PUT')

      @foreach ($settingGroups as $group => $items)
         <section class="card shadow-sm mb-4">
            <div class="card-header bg-body fw-semibold">
               {{ $groupLabels[$group] ?? ucfirst($group) }}
            </div>
            <div class="card-body">
               @foreach ($items as $setting)
                  @php
                     $label = $keyLabels[$setting->key] ?? $setting->key;
                  @endphp

                  @if ($setting->is_translatable)
                     <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                           <label for="setting-{{ $setting->key }}-id" class="form-label">{{ $label }} (ID)</label>
                           @if ($setting->type === 'textarea')
                              <textarea id="setting-{{ $setting->key }}-id" name="settings[{{ $setting->key }}][id]"
                                 rows="2" class="form-control">{{ old("settings.{$setting->key}.id", $setting->rawTranslation('value', 'id')) }}</textarea>
                           @else
                              <input type="text" id="setting-{{ $setting->key }}-id"
                                 name="settings[{{ $setting->key }}][id]" class="form-control"
                                 value="{{ old("settings.{$setting->key}.id", $setting->rawTranslation('value', 'id')) }}">
                           @endif
                        </div>
                        <div class="col-12 col-md-6">
                           <label for="setting-{{ $setting->key }}-en" class="form-label">{{ $label }} (EN)</label>
                           @if ($setting->type === 'textarea')
                              <textarea id="setting-{{ $setting->key }}-en" name="settings[{{ $setting->key }}][en]"
                                 rows="2" class="form-control">{{ old("settings.{$setting->key}.en", $setting->rawTranslation('value', 'en')) }}</textarea>
                           @else
                              <input type="text" id="setting-{{ $setting->key }}-en"
                                 name="settings[{{ $setting->key }}][en]" class="form-control"
                                 value="{{ old("settings.{$setting->key}.en", $setting->rawTranslation('value', 'en')) }}">
                           @endif
                        </div>
                     </div>
                  @else
                     <div class="mb-3">
                        <label for="setting-{{ $setting->key }}" class="form-label">{{ $label }}</label>
                        <input type="{{ in_array($setting->type, ['email', 'url'], true) ? $setting->type : 'text' }}"
                           id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" class="form-control"
                           value="{{ old("settings.{$setting->key}", $setting->resolvedValue()) }}">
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
