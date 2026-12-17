@extends('layouts.admin')

@use('App\Models\SalesContact')

@php $isEdit = $salesContact->exists; @endphp

@section('title', $isEdit ? 'Ubah Kontak Penjualan' : 'Tambah Kontak Penjualan')
@section('page-title', $isEdit ? 'Ubah Kontak Penjualan' : 'Tambah Kontak Penjualan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h4 fw-semibold mb-0">{{ $isEdit ? 'Ubah Kontak Penjualan' : 'Tambah Kontak Penjualan' }}</h1>
      <a href="{{ route('admin.sales-contacts.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
   </div>

   <div class="card shadow-sm">
      <div class="card-body">
         <form method="post"
            action="{{ $isEdit ? route('admin.sales-contacts.update', $salesContact) : route('admin.sales-contacts.store') }}">
            @csrf
            @if ($isEdit)
               @method('PUT')
            @endif

            <div class="row g-3 mb-3">
               <div class="col-md-5">
                  <label for="group" class="form-label">Kelompok*</label>
                  <select id="group" name="group" class="form-select @error('group') is-invalid @enderror" required
                     @error('group') aria-invalid="true" aria-describedby="group-error" @enderror>
                     @foreach (SalesContact::GROUP_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('group', $salesContact->group) === $value)>{{ $label }}</option>
                     @endforeach
                  </select>
                  @error('group')
                     <div id="group-error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-md-5">
                  <label for="label" class="form-label">Nama Divisi*</label>
                  <input type="text" id="label" name="label"
                     class="form-control @error('label') is-invalid @enderror"
                     value="{{ old('label', $salesContact->label) }}" placeholder="General Trade, Modern Trade..." required
                     maxlength="120" @error('label') aria-invalid="true" aria-describedby="label-error" @enderror>
                  @error('label')
                     <div id="label-error" class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-md-2">
                  <label for="sort_order" class="form-label">Urutan</label>
                  <input type="number" id="sort_order" name="sort_order"
                     class="form-control @error('sort_order') is-invalid @enderror" min="0" max="9999"
                     value="{{ old('sort_order', $salesContact->sort_order) }}">
                  @error('sort_order')
                     <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>

            <div class="mb-3">
               <label for="email" class="form-label">Surel Divisi*</label>
               <input type="email" id="email" name="email"
                  class="form-control @error('email') is-invalid @enderror"
                  value="{{ old('email', $salesContact->email) }}" placeholder="divisi@indracoglobal.com" required
                  maxlength="255" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
               @error('email')
                  <div id="email-error" class="invalid-feedback">{{ $message }}</div>
               @enderror
            </div>

            <div class="form-check mb-2">
               <input type="hidden" name="is_foreign_term" value="0">
               <input type="checkbox" class="form-check-input" id="is_foreign_term" name="is_foreign_term" value="1"
                  @checked(old('is_foreign_term', $salesContact->is_foreign_term))>
               <label for="is_foreign_term" class="form-check-label">Nama divisi berbahasa Inggris (beri atribut <code>lang="en"</code> untuk aksesibilitas)</label>
            </div>

            <div class="form-check mb-4">
               <input type="hidden" name="is_active" value="0">
               <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                  @checked(old('is_active', $salesContact->is_active))>
               <label for="is_active" class="form-check-label">Aktif (tampil di halaman Kontak)</label>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}</button>
         </form>
      </div>
   </div>
@endsection
