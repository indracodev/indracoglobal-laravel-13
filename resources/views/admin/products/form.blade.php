@extends('layouts.admin')

@use('App\Support\SiteData')

@php $isEdit = $product->exists; @endphp

@section('title', $isEdit ? 'Ubah Produk' : 'Tambah Produk')
@section('page-title', $isEdit ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Produk Konsumen' : 'Tambah Produk Konsumen' }}</h1>
      <a href="{{ route('admin.products.index', ! empty($returnFilters) ? $returnFilters : array_filter(['brand_id' => $product->brand_id])) }}"
         class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   @include('admin.partials.duplicate-banner')

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post" enctype="multipart/form-data"
            action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
               @if (! empty($returnFilters))
                  <input type="hidden" name="return_brand_id" value="{{ $returnFilters['brand_id'] ?? '' }}">
                  <input type="hidden" name="return_variant_id" value="{{ $returnFilters['variant_id'] ?? '' }}">
                  <input type="hidden" name="return_image_status" value="{{ $returnFilters['image_status'] ?? '' }}">
                  <input type="hidden" name="return_q" value="{{ $returnFilters['q'] ?? '' }}">
                  <input type="hidden" name="return_page" value="{{ $returnFilters['page'] ?? '' }}">
               @endif
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="brand_id" class="form-label">Merek*</label>
                  <select id="brand_id" name="brand_id" class="form-select" required>
                     <option value="">— Pilih Merek —</option>
                     @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" @selected((string) old('brand_id', $product->brand_id) === (string) $brand->id)>
                           {{ $brand->name }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="product_category_id" class="form-label">Kategori Produk (opsional)</label>
                  <select id="product_category_id" name="product_category_id" class="form-select">
                     <option value="">— Ikuti Kategori Merek —</option>
                     @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('product_category_id', $product->product_category_id) === (string) $category->id)>
                           {{ $category->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="slug" class="form-label">Slug (opsional)</label>
                  <input type="text" id="slug" name="slug" class="form-control"
                     value="{{ old('slug', $product->slug) }}" placeholder="Otomatis dari nama/varian/tipe">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="product_variant_id" class="form-label">Varian Produk (opsional)</label>
                  <select id="product_variant_id" name="product_variant_id" class="form-select">
                     <option value="">— Tanpa Varian —</option>
                     @foreach ($variants as $variant)
                        <option value="{{ $variant->id }}" data-brand-id="{{ $variant->brand_id }}"
                           @selected((string) old('product_variant_id', $product->product_variant_id) === (string) $variant->id)>
                           {{ $variant->brand?->name }} — {{ $variant->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-6">
                  <label for="product_type_id" class="form-label">Jenis / Tipe Produk (opsional)</label>
                  <select id="product_type_id" name="product_type_id" class="form-select">
                     <option value="">— Pilih Jenis Produk —</option>
                     @foreach ($productTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) old('product_type_id', $product->product_type_id) === (string) $type->id)>
                           {{ $type->translated('name', 'id') }}
                           @if ($type->rawTranslation('name', 'en') !== '')
                              ({{ $type->rawTranslation('name', 'en') }})
                           @endif
                        </option>
                     @endforeach
                  </select>
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="name_id" class="form-label">Nama Produk Kustom (ID, opsional)</label>
                  <input type="text" id="name_id" name="name_id" class="form-control"
                     value="{{ old('name_id', $product->rawTranslation('name', 'id')) }}"
                     placeholder="Kosongkan untuk otomatis dari Merek + Varian + Jenis Produk">
                  <div class="form-text">Jika dikosongkan, nama otomatis tersusun dari Merek, Varian, dan Jenis Produk (bilingual).</div>
               </div>
               <div class="col-md-6">
                  <label for="name_en" class="form-label">Nama Produk Kustom (EN, opsional)</label>
                  <input type="text" id="name_en" name="name_en" class="form-control"
                     value="{{ old('name_en', $product->rawTranslation('name', 'en')) }}"
                     placeholder="Leave blank to auto-compose from Brand + Variant + Product Type">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-4">
                  <label for="packaging_type_id" class="form-label">Jenis Kemasan</label>
                  <select id="packaging_type_id" name="packaging_type_id" class="form-select">
                     <option value="">— Pilih Kemasan —</option>
                     @foreach ($packagings as $pack)
                        <option value="{{ $pack->id }}" @selected((string) old('packaging_type_id', $product->packaging_type_id) === (string) $pack->id)>
                           {{ $pack->translated('name', 'id') }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="grammage_id" class="form-label">Gramatur</label>
                  <select id="grammage_id" name="grammage_id" class="form-select">
                     <option value="">— Pilih Gramatur —</option>
                     @foreach ($grammages as $gram)
                        <option value="{{ $gram->id }}" @selected((string) old('grammage_id', $product->grammage_id) === (string) $gram->id)>
                           {{ $gram->label }}
                        </option>
                     @endforeach
                  </select>
               </div>
               <div class="col-md-4">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order" class="form-control" min="0"
                     value="{{ old('sort_order', $product->sort_order) }}">
               </div>
            </div>

            <div class="row g-3 mb-3">
               <div class="col-md-6">
                  <label for="pack_label_id" class="form-label">Label Kemasan Kustom (ID, opsional)</label>
                  <input type="text" id="pack_label_id" name="pack_label_id" class="form-control"
                     value="{{ old('pack_label_id', $product->rawTranslation('pack_label', 'id')) }}"
                     placeholder="Kosongkan untuk otomatis: Kemasan + Gramatur (mis. Can 200 g)">
               </div>
               <div class="col-md-6">
                  <label for="pack_label_en" class="form-label">Label Kemasan Kustom (EN, opsional)</label>
                  <input type="text" id="pack_label_en" name="pack_label_en" class="form-control"
                     value="{{ old('pack_label_en', $product->rawTranslation('pack_label', 'en')) }}"
                     placeholder="Leave blank to auto-compose (e.g. Can 200 g)">
               </div>
            </div>

            <div class="row g-3 mb-4">
               <div class="col-md-6">
                  <label for="image" class="form-label">Foto Produk (JPG/PNG/WebP, maks. {{ SiteData::mediaUploadMaxMb() }} MB, otomatis WebP)</label>
                  <input type="file" id="image" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                  @if ($product->image)
                     <div class="mt-2 p-2 border rounded bg-body-tertiary d-inline-block">
                        <img src="{{ SiteData::mediaUrl($product->image) }}" alt="{{ $product->displayName('id') }}"
                           style="max-height: 96px; object-fit: contain;">
                     </div>
                     @if ($isEdit)
                        <div class="form-check mt-2">
                           <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image" value="1">
                           <label for="remove_image" class="form-check-label small text-danger">Hapus foto produk saat disimpan</label>
                        </div>
                     @endif
                  @endif
               </div>
               <div class="col-md-6">
                  <label for="buy_url" class="form-label">URL Beli Produk (opsional)</label>
                  <input type="url" id="buy_url" name="buy_url" class="form-control"
                     value="{{ old('buy_url', $product->buy_url) }}" placeholder="https://www.indracostore.com/...">
                  <div class="form-text">Kosongkan bila tautan pembelian belum tersedia.</div>
               </div>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $product->is_active))>
               <label for="is_active" class="form-check-label">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
