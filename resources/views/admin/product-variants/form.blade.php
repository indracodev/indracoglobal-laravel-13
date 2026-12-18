@extends('layouts.admin')

@use('App\Support\SiteData')

@php
   $isEdit = $variant->exists;
   $colorValue = old('color_hex', $variant->color_hex);
   $pickerValue = preg_match('/^#[0-9a-fA-F]{6}$/', (string) $colorValue) ? $colorValue : '#0c86ad';
@endphp

@section('title', $isEdit ? 'Ubah Varian Produk' : 'Tambah Varian Produk')
@section('page-title', $isEdit ? 'Ubah Varian Produk' : 'Tambah Varian Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Varian Produk' : 'Tambah Varian Produk' }}</h1>
      <a href="{{ route('admin.product-variants.index', ! empty($returnFilters) ? $returnFilters : array_filter(['brand_id' => $variant->brand_id])) }}"
         class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   @include('admin.partials.duplicate-banner')

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.product-variants.update', $variant) : route('admin.product-variants.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
               @if (! empty($returnFilters))
                  <input type="hidden" name="return_brand_id" value="{{ $returnFilters['brand_id'] ?? '' }}">
                  <input type="hidden" name="return_image_status" value="{{ $returnFilters['image_status'] ?? '' }}">
                  <input type="hidden" name="return_q" value="{{ $returnFilters['q'] ?? '' }}">
                  <input type="hidden" name="return_page" value="{{ $returnFilters['page'] ?? '' }}">
               @endif
            @endif

            <h2 class="h6 fw-semibold mb-3">Identitas Varian</h2>
            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="brand_id" class="form-label">Merek*</label>
                  <select id="brand_id" name="brand_id" class="form-select" required>
                     <option value="">— Pilih Merek —</option>
                     @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) old('brand_id', $variant->brand_id) === (string) $brand->id)>
                           {{ $brand->name }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="brand_collection_id" class="form-label">Koleksi Merek (khusus Supresso)</label>
                  <select id="brand_collection_id" name="brand_collection_id" class="form-select">
                     <option value="">— Tanpa Koleksi —</option>
                     @foreach ($collections as $col)
                        <option value="{{ $col->id }}" data-brand-id="{{ $col->brand_id }}"
                           @selected((string) old('brand_collection_id', $variant->brand_collection_id) === (string) $col->id)>
                           {{ $col->brand?->name }} — {{ $col->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $variant->slug) }}" placeholder="Otomatis dari nama ID">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="name_id" class="form-label">Nama Varian (ID)*</label>
                  <input type="text" id="name_id" name="name_id" class="form-control"
                     value="{{ old('name_id', $variant->rawTranslation('name', 'id')) }}" required>
               </div>
               <div class="col-md-5">
                  <label for="name_en" class="form-label">Nama Varian (EN)</label>
                  <input type="text" id="name_en" name="name_en" class="form-control"
                     value="{{ old('name_en', $variant->rawTranslation('name', 'en')) }}">
               </div>
               <div class="col-md-2">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $variant->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-4">
                  <label for="color_hex" class="form-label">Warna Tema (HEX)</label>
                  <div class="input-group">
                     <input type="color" id="color_picker" class="form-control form-control-color"
                        value="{{ $pickerValue }}" aria-label="Pilih warna tema varian">
                     <input type="text" id="color_hex" name="color_hex" class="form-control"
                        value="{{ $colorValue }}" placeholder="#0c86ad" pattern="^#[0-9a-fA-F]{6}$">
                  </div>
                  <div class="form-text">Kosongkan bila tidak memakai warna khusus. Contoh Aceh Gayo: <code>#0c86ad</code>.</div>

                  @php
                     $selectedTextColorMode = old('text_color_mode', $variant->text_color_mode ?: \App\Models\ProductVariant::TEXT_COLOR_AUTO);
                  @endphp
                  <label for="text_color_mode" class="form-label mt-3">Warna Teks Header (Supresso)</label>
                  <select id="text_color_mode" name="text_color_mode" class="form-select">
                     <option value="{{ \App\Models\ProductVariant::TEXT_COLOR_AUTO }}" @selected($selectedTextColorMode === \App\Models\ProductVariant::TEXT_COLOR_AUTO)>
                        Otomatis (sesuaikan kontras)
                     </option>
                     <option value="{{ \App\Models\ProductVariant::TEXT_COLOR_LIGHT }}" @selected($selectedTextColorMode === \App\Models\ProductVariant::TEXT_COLOR_LIGHT)>
                        Putih (Terang)
                     </option>
                     <option value="{{ \App\Models\ProductVariant::TEXT_COLOR_DARK }}" @selected($selectedTextColorMode === \App\Models\ProductVariant::TEXT_COLOR_DARK)>
                        Gelap
                     </option>
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="circle_image" class="form-label">Ikon Lingkaran Navigasi (opsional)</label>
                  <input type="file" id="circle_image" name="circle_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  <div class="form-text">Maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP (maks. {{ SiteData::mediaMaxDimension() }} px).</div>
                  @if ($variant->circle_image)
                     <div class="mt-2">
                        <img src="{{ SiteData::mediaUrl($variant->circle_image) }}" alt="Ikon lingkaran"
                           class="rounded-circle border" style="width: 48px; height: 48px; object-fit: cover;">
                     </div>
                     @if ($isEdit)
                        <div class="form-check mt-2">
                           <input type="checkbox" class="form-check-input" id="remove_circle_image" name="remove_circle_image" value="1">
                           <label for="remove_circle_image" class="form-check-label small text-danger">Hapus ikon lingkaran saat disimpan</label>
                        </div>
                     @endif
                  @endif
               </div>
               <div class="col-md-4">
                  <label for="map_image" class="form-label">Gambar Peta / Latar Header Varian (opsional)</label>
                  <input type="file" id="map_image" name="map_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  <div class="form-text">Profil lebar (maks. {{ SiteData::mediaWideMaxDimension() }} px), maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP.</div>
                  @if ($variant->map_image)
                     <div class="mt-2">
                        <img src="{{ SiteData::mediaUrl($variant->map_image) }}" alt="Gambar peta"
                           class="rounded border bg-body-tertiary" style="max-height: 56px;">
                     </div>
                     @if ($isEdit)
                        <div class="form-check mt-2">
                           <input type="checkbox" class="form-check-input" id="remove_map_image" name="remove_map_image" value="1">
                           <label for="remove_map_image" class="form-check-label small text-danger">Hapus gambar latar saat disimpan</label>
                        </div>
                     @endif
                  @endif
               </div>
            </div>

            <hr class="my-4">
            <h2 class="h6 fw-semibold mb-3">Deskripsi &amp; Profil Rasa (Supresso / Detail Varian)</h2>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="description_id" class="form-label">Deskripsi (ID)</label>
                  <textarea id="description_id" name="description_id" rows="4" class="form-control">{{ old('description_id', $variant->rawTranslation('description', 'id')) }}</textarea>
               </div>
               <div class="col-md-6">
                  <label for="description_en" class="form-label">Deskripsi (EN)</label>
                  <textarea id="description_en" name="description_en" rows="4" class="form-control">{{ old('description_en', $variant->rawTranslation('description', 'en')) }}</textarea>
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="taste_notes_id" class="form-label">Catatan Rasa / <span lang="en">Taste Notes</span> (ID)</label>
                  <input type="text" id="taste_notes_id" name="taste_notes_id" class="form-control"
                     value="{{ old('taste_notes_id', $variant->rawTranslation('taste_notes', 'id')) }}"
                     placeholder="mis. Fruity, Floral, Caramel">
               </div>
               <div class="col-md-6">
                  <label for="taste_notes_en" class="form-label">Catatan Rasa / <span lang="en">Taste Notes</span> (EN)</label>
                  <input type="text" id="taste_notes_en" name="taste_notes_en" class="form-control"
                     value="{{ old('taste_notes_en', $variant->rawTranslation('taste_notes', 'en')) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="acidity_label_id" class="form-label">Label Keasaman / <span lang="en">Acidity</span> (ID)</label>
                  <input type="text" id="acidity_label_id" name="acidity_label_id" class="form-control"
                     value="{{ old('acidity_label_id', $variant->rawTranslation('acidity_label', 'id')) }}"
                     placeholder="mis. Tinggi / Sedang">
               </div>
               <div class="col-md-4">
                  <label for="acidity_label_en" class="form-label">Label Keasaman / <span lang="en">Acidity</span> (EN)</label>
                  <input type="text" id="acidity_label_en" name="acidity_label_en" class="form-control"
                     value="{{ old('acidity_label_en', $variant->rawTranslation('acidity_label', 'en')) }}"
                     placeholder="mis. High / Medium">
               </div>
               <div class="col-md-4">
                  <label for="acidity_score" class="form-label">Skor Keasaman (0 – 5)</label>
                  <input type="number" id="acidity_score" name="acidity_score" class="form-control"
                     min="0" max="5" step="0.5" value="{{ old('acidity_score', $variant->acidity_score) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="body_label_id" class="form-label">Label Kekentalan / <span lang="en">Body</span> (ID)</label>
                  <input type="text" id="body_label_id" name="body_label_id" class="form-control"
                     value="{{ old('body_label_id', $variant->rawTranslation('body_label', 'id')) }}"
                     placeholder="mis. Penuh / Sedang">
               </div>
               <div class="col-md-4">
                  <label for="body_label_en" class="form-label">Label Kekentalan / <span lang="en">Body</span> (EN)</label>
                  <input type="text" id="body_label_en" name="body_label_en" class="form-control"
                     value="{{ old('body_label_en', $variant->rawTranslation('body_label', 'en')) }}"
                     placeholder="mis. Full / Medium">
               </div>
               <div class="col-md-4">
                  <label for="body_score" class="form-label">Skor Kekentalan (0 – 5)</label>
                  <input type="number" id="body_score" name="body_score" class="form-control"
                     min="0" max="5" step="0.5" value="{{ old('body_score', $variant->body_score) }}">
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-4">
                  <label for="roast_level" class="form-label">Tingkat Sangrai (<span lang="en">Roast Level</span>)</label>
                  <input type="text" id="roast_level" name="roast_level" class="form-control"
                     value="{{ old('roast_level', $variant->roast_level) }}" placeholder="mis. Full City Roast">
               </div>
               <div class="col-md-4">
                  <label for="ingredient_id" class="form-label">Komposisi / Bahan (ID)</label>
                  <input type="text" id="ingredient_id" name="ingredient_id" class="form-control"
                     value="{{ old('ingredient_id', $variant->rawTranslation('ingredient', 'id')) }}"
                     placeholder="mis. 100% Kopi Arabika">
               </div>
               <div class="col-md-4">
                  <label for="ingredient_en" class="form-label">Komposisi / Bahan (EN)</label>
                  <input type="text" id="ingredient_en" name="ingredient_en" class="form-control"
                     value="{{ old('ingredient_en', $variant->rawTranslation('ingredient', 'en')) }}"
                     placeholder="mis. 100% Arabica Coffee">
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $variant->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
