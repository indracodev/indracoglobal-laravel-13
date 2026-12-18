@extends('layouts.admin')

@use('App\Support\SiteData')

@section('title', 'Varian Produk')
@section('page-title', 'Varian Produk')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Varian Produk &amp; Profil Rasa</h1>
         <p class="text-body-secondary small mb-0">Kelola varian produk beserta warna tema, ikon lingkaran, peta asal, serta tingkat keasaman &amp; kekentalan (Supresso).</p>
      </div>
      <a href="{{ route('admin.product-variants.create', array_filter(['brand_id' => $selectedBrandId])) }}"
         class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah Varian</a>
   </div>

   <form method="get" action="{{ route('admin.product-variants.index') }}" class="row g-2 align-items-end mb-3">
      <div class="col-sm-6 col-md-4">
         <label for="filter_brand_id" class="form-label small text-body-secondary mb-1">Filter Merek</label>
         <select id="filter_brand_id" name="brand_id" class="form-select form-select-sm">
            <option value="">Semua Merek</option>
            @foreach ($brands as $brand)
               <option value="{{ $brand->id }}" @selected((string) $selectedBrandId === (string) $brand->id)>
                  {{ $brand->name }}
               </option>
            @endforeach
         </select>
      </div>
      <div class="col-auto">
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if ($selectedBrandId)
            <a href="{{ route('admin.product-variants.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div class="card shadow-sm">
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar varian produk</caption>
                        <thead>
               <tr>
                  <th scope="col">Merek / Koleksi</th>
                  <th scope="col">Varian</th>
                  <th scope="col">Warna Tema</th>
                  <th scope="col">Produk</th>
                  <th scope="col">Urutan</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($variants as $variant)
                  <tr>
                     <td>
                        <div class="fw-medium">{{ $variant->brand?->name ?? '—' }}</div>
                        @if ($variant->collection)
                           <div class="small text-body-secondary">{{ $variant->collection->translated('name', 'id') }}</div>
                        @endif
                     </td>
                     <td>
                        <div class="d-flex align-items-center gap-2">
                           @if ($variant->circle_image)
                              <img src="{{ SiteData::mediaUrl($variant->circle_image) }}"
                                 alt="{{ $variant->translated('name', 'id') }}"
                                 class="rounded-circle border" style="width: 32px; height: 32px; object-fit: cover;">
                           @endif
                           <div>
                              <div class="fw-medium">{{ $variant->rawTranslation('name', 'id') }}</div>
                              <div class="small text-body-secondary"><code>{{ $variant->slug }}</code></div>
                           </div>
                        </div>
                     </td>
                     <td>
                        @php $safeHex = $variant->safeColorHex(''); @endphp
                        @if ($safeHex !== '')
                           <span class="d-inline-flex align-items-center gap-2">
                              <span class="rounded-circle border d-inline-block"
                                 style="width: 18px; height: 18px; background-color: {{ $safeHex }};"
                                 aria-hidden="true"></span>
                              <code class="small">{{ $safeHex }}</code>
                           </span>
                        @else
                           <span class="text-body-secondary small">—</span>
                        @endif
                     </td>
                     <td>{{ $variant->products_count }}</td>
                     <td>{{ $variant->sort_order }}</td>
                     <td>
                        <x-admin.badge :tone="$variant->is_active ? 'success' : 'secondary'">
                           {{ $variant->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-admin.badge>
                     </td>
                     <td class="text-end text-nowrap">
                        <a href="{{ route('admin.product-variants.create', ['duplicate' => $variant->id]) }}"
                           class="btn btn-outline-secondary btn-sm">Duplikat</a>
                        <a href="{{ route('admin.product-variants.edit', $variant) }}" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <form method="post" action="{{ route('admin.product-variants.destroy', $variant) }}"
                           class="d-inline" onsubmit="return confirm('Hapus varian ini? Produk di bawahnya akan dilepas dari varian ini.');">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="7" class="text-center text-body-secondary py-4">Belum ada varian produk.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($variants->hasPages())
         <div class="card-footer">
            {{ $variants->links('pagination::bootstrap-5') }}
         </div>
      @endif
   </div>
@endsection
