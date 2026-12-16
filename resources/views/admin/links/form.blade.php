@extends('layouts.admin')

@php
   $isEdit = $siteLink->exists;
   $knownOptions = collect($iconGroups)->collapse()->keys()->all();
   $currentIcon = old('icon', $siteLink->icon);
   $isCustomIcon = is_string($currentIcon) && $currentIcon !== '' && ! in_array($currentIcon, $knownOptions, true);
   $selectedOption = $isCustomIcon ? '' : ($currentIcon ?? '');
   $customIconValue = old('custom_icon', $isCustomIcon ? $currentIcon : '');
@endphp

@section('title', $isEdit ? 'Ubah Tautan' : 'Tambah Tautan')
@section('page-title', $isEdit ? 'Ubah Tautan' : 'Tambah Tautan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Tautan' : 'Tambah Tautan' }}</h1>
      <a href="{{ route('admin.links.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.links.update', $siteLink) : route('admin.links.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-8">
                  <label for="title" class="form-label">Judul Tautan*</label>
                  <input type="text" id="title" name="title"
                     class="form-control @error('title') is-invalid @enderror"
                     value="{{ old('title', $siteLink->title) }}" placeholder="Contoh: Situs Web, INDRACO Store, Shopee"
                     maxlength="120" required>
                  @error('title')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-md-4">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order"
                     class="form-control @error('sort_order') is-invalid @enderror" min="0" max="9999"
                     value="{{ old('sort_order', $siteLink->sort_order) }}">
                  @error('sort_order')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>

            <div class="mb-3">
               <label for="url" class="form-label">URL Tujuan*</label>
               <input type="url" id="url" name="url"
                  class="form-control @error('url') is-invalid @enderror"
                  value="{{ old('url', $siteLink->url) }}" placeholder="https://..." maxlength="500" required>
               @error('url')
                  <div class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="icon" class="form-label">Ikon Preset</label>
                  <select id="icon" name="icon" class="form-select @error('resolved_icon') is-invalid @enderror">
                     <option value="">Otomatis (Ikon Tautan Standar)</option>
                     @foreach ($iconGroups as $groupLabel => $options)
                        <optgroup label="{{ $groupLabel }}">
                           @foreach ($options as $key => $label)
                              <option value="{{ $key }}" @selected($selectedOption === $key)>{{ $label }}</option>
                           @endforeach
                        </optgroup>
                     @endforeach
                  </select>
                  <div class="form-text">Pilih ikon bawaan template (SVG) atau Bootstrap Icons.</div>
               </div>
               <div class="col-md-6">
                  <label for="custom_icon" class="form-label">Atau Class Bootstrap Icons Kustom (Opsional)</label>
                  <input type="text" id="custom_icon" name="custom_icon"
                     class="form-control @error('resolved_icon') is-invalid @enderror"
                     value="{{ $customIconValue }}" placeholder="Contoh: bi-instagram atau bi-youtube" maxlength="64">
                  <div class="form-text">Jika diisi, akan menggantikan pilihan ikon preset di samping.</div>
                  @error('resolved_icon')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>

            <div class="d-flex flex-wrap gap-4 mb-4">
               <div class="form-check">
                  <input type="hidden" name="open_in_new_tab" value="0">
                  <input type="checkbox" class="form-check-input" id="open_in_new_tab" name="open_in_new_tab" value="1"
                     @checked(old('open_in_new_tab', $siteLink->open_in_new_tab))>
                  <label for="open_in_new_tab" class="form-check-label">Buka di tab baru</label>
               </div>
               <div class="form-check">
                  <input type="hidden" name="is_active" value="0">
                  <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                     @checked(old('is_active', $siteLink->is_active))>
                  <label for="is_active" class="form-check-label">Aktif</label>
               </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
