@extends('layouts.admin')

@section('title', 'Pelanggan Buletin')
@section('page-title', 'Pelanggan Buletin')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1 d-flex align-items-center gap-2">
            <i class="bi bi-people text-primary" aria-hidden="true"></i>
            <span>Pelanggan Buletin</span>
         </h1>
         <p class="text-body-secondary small mb-0">Daftar alamat surel pelanggan buletin, siap disaring dan diekspor untuk pengiriman buletin massal.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
         <button type="button" id="copyEmailsBtn" class="btn btn-outline-secondary btn-sm"
            data-emails-url="{{ route('admin.subscribers.emails', array_filter(['locale' => $selectedLocale])) }}"
            @disabled($subscribers->total() === 0)>
            <i class="bi bi-clipboard me-1" aria-hidden="true"></i> Salin Semua Surel
         </button>
         <a href="{{ route('admin.subscribers.export', array_filter(['locale' => $selectedLocale])) }}"
            class="btn btn-outline-primary btn-sm">
            <i class="bi bi-download me-1" aria-hidden="true"></i> Ekspor CSV
         </a>
      </div>
   </div>

   @php
      $nonDefaultPerPage = (int) ($perPage ?? 25) !== (int) ($defaultPerPage ?? 25) ? (int) $perPage : null;
   @endphp

   <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <div class="btn-group btn-group-sm" role="group" aria-label="Filter bahasa pelanggan buletin">
         <a href="{{ route('admin.subscribers.index', array_filter(['q' => ($search ?? '') !== '' ? $search : null, 'per_page' => $nonDefaultPerPage])) }}"
            class="btn {{ $selectedLocale === null ? 'btn-secondary' : 'btn-outline-secondary' }}"
            @if ($selectedLocale === null) aria-current="true" @endif>
            Semua ({{ number_format($counts['all']) }})
         </a>
         <a href="{{ route('admin.subscribers.index', array_filter(['locale' => 'id', 'q' => ($search ?? '') !== '' ? $search : null, 'per_page' => $nonDefaultPerPage])) }}"
            class="btn {{ $selectedLocale === 'id' ? 'btn-secondary' : 'btn-outline-secondary' }}"
            @if ($selectedLocale === 'id') aria-current="true" @endif>
            ID ({{ number_format($counts['id']) }})
         </a>
         <a href="{{ route('admin.subscribers.index', array_filter(['locale' => 'en', 'q' => ($search ?? '') !== '' ? $search : null, 'per_page' => $nonDefaultPerPage])) }}"
            class="btn {{ $selectedLocale === 'en' ? 'btn-secondary' : 'btn-outline-secondary' }}"
            @if ($selectedLocale === 'en') aria-current="true" @endif>
            EN ({{ number_format($counts['en']) }})
         </a>
      </div>

      <form method="get" action="{{ route('admin.subscribers.index') }}" class="d-flex flex-wrap align-items-center gap-2"
         data-live-filter-form>
         @if ($selectedLocale !== null)
            <input type="hidden" name="locale" value="{{ $selectedLocale }}">
         @endif
         <label for="sub_filter_q" class="visually-hidden">Cari alamat surel pelanggan</label>
         <div class="input-group input-group-sm flex-grow-1" style="max-width: 20rem;">
            <span class="input-group-text bg-body-tertiary text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="sub_filter_q" name="q" class="form-control"
               value="{{ $search ?? '' }}" placeholder="Cari surel pelanggan...">
         </div>
         <div>
            <label for="sub_filter_per_page" class="visually-hidden">Tampil per halaman</label>
            <select id="sub_filter_per_page" name="per_page" class="form-select form-select-sm"
               aria-label="Tampil per halaman">
               @foreach (($perPageOptions ?? [15, 25, 50, 100]) as $opt)
                  <option value="{{ $opt }}" @selected((int) ($perPage ?? 25) === $opt)>{{ $opt }} baris</option>
               @endforeach
            </select>
         </div>
         <div class="d-flex align-items-center gap-1" data-live-filter-actions>
            <button type="submit" class="btn btn-outline-primary btn-sm">Cari</button>
            @if (($search ?? '') !== '' || $nonDefaultPerPage !== null)
               <a href="{{ route('admin.subscribers.index', array_filter(['locale' => $selectedLocale])) }}"
                  class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
            @endif
         </div>
      </form>
   </div>
   <div class="mb-2">
      <span id="copyEmailsStatus" class="small text-body-secondary" role="status" aria-live="polite"></span>
   </div>

   <div class="card shadow-sm" data-live-filter-results>
      <div class="table-responsive">
         <table class="table table-hover align-middle mb-0">
            <caption class="visually-hidden">Daftar pelanggan buletin</caption>
            <thead>
               <tr>
                  <th scope="col">Surel</th>
                  <th scope="col">Bahasa</th>
                  <th scope="col">Tanggal Berlangganan</th>
                  <th scope="col" class="text-end">Aksi</th>
               </tr>
            </thead>
            <tbody>
               @forelse ($subscribers as $subscriber)
                  <tr>
                     <td class="fw-medium">{{ $subscriber->email }}</td>
                     <td><x-admin.badge tone="neutral" class="text-uppercase">{{ $subscriber->locale }}</x-admin.badge></td>
                     <td class="small text-body-secondary">{{ $subscriber->subscribed_at?->format('d/m/Y H:i') }}</td>
                     <td class="text-end">
                        <form method="post" action="{{ route('admin.subscribers.destroy', $subscriber) }}" class="d-inline"
                           onsubmit="return confirm('Hapus pelanggan buletin ini?')">
                           @csrf
                           @method('DELETE')
                           @if ($selectedLocale !== null)
                              <input type="hidden" name="locale" value="{{ $selectedLocale }}">
                           @endif
                           @if ($nonDefaultPerPage !== null)
                              <input type="hidden" name="per_page" value="{{ $nonDefaultPerPage }}">
                           @endif
                           <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                        </form>
                     </td>
                  </tr>
               @empty
                  <tr>
                     <td colspan="4" class="text-center text-body-secondary py-4">Belum ada pelanggan buletin.</td>
                  </tr>
               @endforelse
            </tbody>
         </table>
      </div>
      @if ($subscribers->hasPages())
         <div class="card-footer bg-body">
            {{ $subscribers->links() }}
         </div>
      @endif
   </div>
@endsection
