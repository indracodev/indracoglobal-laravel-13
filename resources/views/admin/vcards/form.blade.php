@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $isEdit = $vcard->exists;
   $photoUrl = $vcard->photoUrl();
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
   $maxUploadMb = rtrim(rtrim(number_format(SiteData::mediaUploadMaxKb() / 1024, 1, ',', ''), '0'), ',');
   $basePublicHost = (string) (parse_url(url('/'), PHP_URL_HOST) ?: '');
   $basePublicFullPrefix = rtrim(url('/vcard'), '/').'/';
@endphp

@section('title', $isEdit ? 'Ubah vCard' : 'Tambah vCard')
@section('page-title', $isEdit ? 'Ubah vCard' : 'Tambah vCard')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-person-vcard"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">{{ $isEdit ? 'Ubah vCard Karyawan' : 'Tambah vCard Karyawan' }}</h1>
            <p class="text-body-secondary small mb-0">
               Lengkapi identitas kontak karyawan untuk ditampilkan pada halaman kartu nama digital.
            </p>
         </div>
      </div>
      <div class="d-flex align-items-center gap-2">
         @if ($isEdit)
            <button type="button" class="btn btn-outline-secondary btn-sm"
               data-vcard-qr-trigger
               data-qr-name="{{ $vcard->full_name }}"
               data-qr-slug="{{ $vcard->slug }}"
               data-qr-public-url="{{ $vcard->publicUrl() }}"
               data-qr-svg-url="{{ route('admin.vcards.qr', $vcard) }}"
               data-qr-download-url="{{ route('admin.vcards.qr', ['vcard' => $vcard, 'download' => 1]) }}">
               <i class="bi bi-qr-code me-1" aria-hidden="true"></i> QR Code
            </button>
            @if ($vcard->is_active)
               <a href="{{ $vcard->publicUrl() }}" target="_blank" rel="noopener noreferrer"
                  class="btn btn-outline-primary btn-sm">
                  <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i> Pratinjau
               </a>
            @endif
         @endif
         <a href="{{ route('admin.vcards.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
      </div>
   </div>

   @include('admin.partials.duplicate-banner')

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.vcards.update', $vcard) : route('admin.vcards.store') }}"
            enctype="multipart/form-data" data-vcard-form data-vcard-is-edit="{{ $isEdit ? '1' : '0' }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-4 align-items-start">
               {{-- Kolom Foto Profil --}}
               <div class="col-lg-4">
                  <div class="rounded-3 p-3 text-center bg-body-secondary">
                     <div class="admin-vcard-avatar admin-vcard-avatar-lg mx-auto mb-3 border bg-body">
                        <img src="{{ $photoUrl ?? $noImgLight }}"
                           @if (! $photoUrl)
                              data-img-theme-light="{{ $noImgLight }}"
                              data-img-theme-dark="{{ $noImgDark }}"
                           @endif
                           data-vcard-photo-preview
                           data-fallback-light="{{ $noImgLight }}"
                           data-fallback-dark="{{ $noImgDark }}"
                           alt="{{ $photoUrl ? 'Foto '.$vcard->full_name : '' }}"
                           class="{{ $photoUrl ? 'w-100 h-100 object-fit-cover' : 'admin-vcard-avatar-fallback object-fit-contain' }}">
                     </div>

                     <label for="photo" class="form-label small fw-medium mb-1">Foto Profil (Opsional)</label>
                     <input type="file" id="photo" name="photo"
                        class="form-control form-control-sm @error('photo') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        data-vcard-photo-input
                        aria-describedby="photo-help @error('photo') photo-error @enderror"
                        @error('photo') aria-invalid="true" @enderror>
                     @error('photo')
                        <div id="photo-error" class="invalid-feedback text-start">{{ $message }}</div>
                     @enderror
                     <div id="photo-help" class="form-text text-start">
                        JPG/PNG/WebP, maks. {{ $maxUploadMb }} MB (otomatis dikompresi ke WebP). Jika kosong, otomatis menampilkan gambar bawaan.
                     </div>

                     @if ($isEdit && $photoUrl)
                        <div class="form-check text-start mt-3">
                           <input type="checkbox" class="form-check-input" id="remove_photo" name="remove_photo"
                              value="1" @checked(old('remove_photo'))>
                           <label for="remove_photo" class="form-check-label small text-danger">
                              Hapus foto profil saat disimpan
                           </label>
                        </div>
                     @endif
                  </div>
               </div>

               {{-- Kolom Data Identitas --}}
               <div class="col-lg-8">
                  <div class="row g-3">
                     <div class="col-md-6">
                        <label for="short_name" class="form-label">Nama (Panggilan)*</label>
                        <input type="text" id="short_name" name="short_name"
                           class="form-control @error('short_name') is-invalid @enderror"
                           value="{{ old('short_name', $vcard->short_name) }}" required maxlength="100"
                           placeholder="Contoh: Rio"
                           data-vcard-short-name
                           @error('short_name') aria-invalid="true" aria-describedby="short_name-error" @enderror>
                        @error('short_name')
                           <div id="short_name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="col-md-6">
                        <label for="is_active" class="form-label">Status*</label>
                        <select id="is_active" name="is_active"
                           class="form-select @error('is_active') is-invalid @enderror" required
                           @error('is_active') aria-invalid="true" aria-describedby="is_active-error" @enderror>
                           <option value="1" @selected((string) old('is_active', $vcard->is_active ? '1' : '0') === '1')>
                              Aktif
                           </option>
                           <option value="0" @selected((string) old('is_active', $vcard->is_active ? '1' : '0') === '0')>
                              Nonaktif
                           </option>
                        </select>
                        @error('is_active')
                           <div id="is_active-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="col-12">
                        <label for="full_name" class="form-label">Nama Lengkap*</label>
                        <input type="text" id="full_name" name="full_name"
                           class="form-control @error('full_name') is-invalid @enderror"
                           value="{{ old('full_name', $vcard->full_name) }}" required maxlength="160"
                           placeholder="Contoh: Rio Chandra Sejahtera"
                           @error('full_name') aria-invalid="true" aria-describedby="full_name-error" @enderror>
                        @error('full_name')
                           <div id="full_name-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="col-12">
                        <label for="job_title" class="form-label">Jabatan*</label>
                        <input type="text" id="job_title" name="job_title"
                           class="form-control @error('job_title') is-invalid @enderror"
                           value="{{ old('job_title', $vcard->job_title) }}" required maxlength="160"
                           placeholder="Contoh: National Sales Manager"
                           @error('job_title') aria-invalid="true" aria-describedby="job_title-error" @enderror>
                        @error('job_title')
                           <div id="job_title-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="col-md-6">
                        <label for="email" class="form-label">Surel*</label>
                        <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $vcard->email) }}" required maxlength="191"
                           placeholder="nama@indracoglobal.com"
                           @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                           <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="col-md-6">
                        <label for="phone" class="form-label">Nomor HP*</label>
                        <input type="tel" id="phone" name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $vcard->phone) }}" required maxlength="40"
                           placeholder="0812xxxxxxxx"
                           @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                        @error('phone')
                           <div id="phone-error" class="invalid-feedback">{{ $message }}</div>
                        @enderror
                     </div>

                     <div class="col-12">
                        <label for="slug" class="form-label">Link Name (Slug URL)*</label>
                        <div class="input-group @error('slug') has-validation @enderror">
                           <span class="input-group-text text-body-secondary">
                              @if ($basePublicHost !== '')
                                 <span class="d-none d-sm-inline">{{ $basePublicHost }}</span>
                              @endif
                              <span>/vcard/</span>
                           </span>
                           <input type="text" id="slug" name="slug"
                              class="form-control @error('slug') is-invalid @enderror"
                              value="{{ old('slug', $vcard->slug) }}" required maxlength="80"
                              placeholder="rio"
                              data-vcard-slug
                              aria-describedby="slug-help @error('slug') slug-error @enderror"
                              @error('slug') aria-invalid="true" @enderror>
                           @error('slug')
                              <div id="slug-error" class="invalid-feedback">{{ $message }}</div>
                           @enderror
                        </div>
                        <div id="slug-help" class="form-text">
                           URL penuh: <code class="text-break">{{ $basePublicFullPrefix }}{{ old('slug', $vcard->slug) ?: 'nama-karyawan' }}</code> &mdash; gunakan huruf kecil, angka, atau tanda hubung (<code>-</code>).
                        </div>
                     </div>
                  </div>

                  <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                     <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1" aria-hidden="true"></i>
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan vCard' }}
                     </button>
                     <a href="{{ route('admin.vcards.index') }}" class="btn btn-outline-secondary">Batal</a>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>

   @if ($isEdit)
      @include('admin.vcards.partials.qr-modal')
   @endif
@endsection
