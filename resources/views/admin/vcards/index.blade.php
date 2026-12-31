@extends('layouts.admin')

@php
   $noImgLight = asset('assets/images/no-image.png');
   $noImgDark = asset('assets/images/no-image-invert.png');
   $hasActiveFilter = ($search ?? '') !== '' || ($selectedStatus ?? '') !== '' || (int) ($perPage ?? 12) !== 12;
@endphp

@section('title', 'vCard Karyawan')
@section('page-title', 'vCard Karyawan')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-3">
         <span class="admin-hero-badge" aria-hidden="true">
            <i class="bi bi-person-vcard"></i>
         </span>
         <div>
            <h1 class="h4 fw-bold mb-0">vCard Karyawan</h1>
            <p class="text-body-secondary small mb-0">
               Kelola kartu nama digital karyawan &mdash;
               <strong>{{ number_format($totalCount) }}</strong> total,
               <strong class="text-success">{{ number_format($activeCount) }}</strong> aktif,
               <strong>{{ number_format($totalViews) }}</strong> total dilihat.
            </p>
         </div>
      </div>
      <a href="{{ route('admin.vcards.create') }}" class="btn btn-primary btn-sm px-3 py-2">
         <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah vCard
      </a>
   </div>

   <form method="get" action="{{ route('admin.vcards.index') }}" class="row g-2 align-items-end mb-4"
      data-live-filter-form>
      <div class="col-sm-6 col-lg-5">
         <label for="vcard_filter_q" class="form-label admin-kpi-meta text-body-secondary mb-1">Cari Karyawan</label>
         <div class="input-group input-group-sm">
            <span class="input-group-text text-body-secondary" aria-hidden="true">
               <i class="bi bi-search"></i>
            </span>
            <input type="search" id="vcard_filter_q" name="q" class="form-control" value="{{ $search ?? '' }}"
               placeholder="Cari nama, jabatan, surel, nomor HP, atau slug...">
         </div>
      </div>
      <div class="col-6 col-sm-3 col-lg-2">
         <label for="vcard_filter_status" class="form-label admin-kpi-meta text-body-secondary mb-1">Status</label>
         <select id="vcard_filter_status" name="status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <option value="active" @selected(($selectedStatus ?? '') === 'active')>Aktif</option>
            <option value="inactive" @selected(($selectedStatus ?? '') === 'inactive')>Nonaktif</option>
         </select>
      </div>
      <div class="col-6 col-sm-3 col-lg-2">
         <label for="vcard_filter_per_page" class="form-label admin-kpi-meta text-body-secondary mb-1">Tampil per
            Halaman</label>
         <select id="vcard_filter_per_page" name="per_page" class="form-select form-select-sm">
            @foreach ($perPageOptions as $opt)
               <option value="{{ $opt }}" @selected((int) $perPage === $opt)>{{ $opt }} kartu</option>
            @endforeach
         </select>
      </div>
      <div class="col-auto d-flex align-items-center gap-1" data-live-filter-actions>
         <button type="submit" class="btn btn-outline-primary btn-sm">Terapkan</button>
         @if ($hasActiveFilter)
            <a href="{{ route('admin.vcards.index') }}" class="btn btn-outline-secondary btn-sm">Atur Ulang</a>
         @endif
      </div>
   </form>

   <div data-live-filter-results>
      @if ($vcards->isEmpty())
         <div class="card">
            <div class="card-body text-center py-5">
               <span class="admin-icon-badge admin-tone-blue mx-auto mb-3" aria-hidden="true">
                  <i class="bi bi-person-vcard"></i>
               </span>
               @if ($totalCount === 0)
                  <h2 class="h6 fw-semibold mb-1">Belum Ada vCard Karyawan</h2>
                  <p class="text-body-secondary small mb-3">
                     Mulai tambahkan kartu nama digital karyawan agar dapat dibagikan melalui tautan
                     <code>/vcard/nama</code>.
                  </p>
                  <a href="{{ route('admin.vcards.create') }}" class="btn btn-primary btn-sm px-3">
                     <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah vCard Pertama
                  </a>
               @else
                  <h2 class="h6 fw-semibold mb-1">Tidak Ada vCard yang Cocok</h2>
                  <p class="text-body-secondary small mb-3">
                     Coba ubah kata kunci pencarian atau filter status yang dipilih.
                  </p>
                  <a href="{{ route('admin.vcards.index') }}" class="btn btn-outline-secondary btn-sm">
                     Atur Ulang Filter
                  </a>
               @endif
            </div>
         </div>
      @else
         <div
            class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 admin-kpi-meta text-body-secondary">
            <span>
               Menampilkan {{ $vcards->firstItem() }}–{{ $vcards->lastItem() }} dari
               {{ number_format($vcards->total()) }} vCard
            </span>
            <span data-sort-status aria-live="polite"></span>
         </div>

         <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3">
            @foreach ($vcards as $vcard)
               @php
                  $photoUrl = $vcard->photoUrl();
                  $publicUrl = $vcard->publicUrl();
                  $switchId = 'vcard_status_' . $vcard->id;
                  $menuId = 'vcard_menu_' . $vcard->id;
               @endphp
               <div class="col">
                  <article class="card h-100 admin-vcard-card">
                     <div class="card-body d-flex flex-column p-3">
                        {{-- Baris atas: jumlah dilihat, status, & menu lainnya --}}
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                           <span class="admin-kpi-meta text-body-secondary d-inline-flex align-items-center gap-1"
                              title="Jumlah dilihat">
                              <i class="bi bi-eye" aria-hidden="true"></i>
                              <span>{{ number_format((int) $vcard->views_count) }}</span>
                           </span>
                           <div class="d-inline-flex align-items-center gap-2">
                              <div class="form-check form-switch mb-0 d-inline-flex align-items-center gap-1">
                                 <input type="checkbox" class="form-check-input mt-0" role="switch"
                                    id="{{ $switchId }}" @checked($vcard->is_active) data-status-toggle
                                    data-status-url="{{ route('admin.vcards.status', $vcard) }}"
                                    aria-label="Status aktif vCard {{ $vcard->full_name }}">
                                 <label
                                    class="form-check-label admin-kpi-meta fw-medium {{ $vcard->is_active ? 'text-success' : 'text-body-secondary' }}"
                                    for="{{ $switchId }}" data-status-label>
                                    {{ $vcard->is_active ? 'Aktif' : 'Nonaktif' }}
                                 </label>
                              </div>

                              <div class="dropdown">
                                 <button type="button" id="{{ $menuId }}" class="btn btn-sm admin-vcard-more-btn"
                                    data-bs-toggle="dropdown" aria-expanded="false"
                                    title="Aksi lainnya untuk {{ $vcard->full_name }}"
                                    aria-label="Aksi lainnya untuk {{ $vcard->full_name }}">
                                    <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                 </button>
                                 <ul class="dropdown-menu dropdown-menu-end shadow-sm"
                                    aria-labelledby="{{ $menuId }}">
                                    <li>
                                       <a class="dropdown-item d-flex align-items-center gap-2" href="{{ $publicUrl }}"
                                          target="_blank" rel="noopener noreferrer">
                                          <i class="bi bi-box-arrow-up-right text-body-secondary" aria-hidden="true"></i>
                                          <span>Pratinjau Publik</span>
                                       </a>
                                    </li>
                                    <li>
                                       <button type="button" class="dropdown-item d-flex align-items-center gap-2"
                                          data-copy-text="{{ $publicUrl }}">
                                          <i class="bi bi-clipboard text-body-secondary" aria-hidden="true"></i>
                                          <span>Salin Tautan</span>
                                       </button>
                                    </li>
                                    <li>
                                       <a class="dropdown-item d-flex align-items-center gap-2"
                                          href="{{ route('admin.vcards.create', ['duplicate' => $vcard->id]) }}">
                                          <i class="bi bi-copy text-body-secondary" aria-hidden="true"></i>
                                          <span>Duplikat vCard</span>
                                       </a>
                                    </li>
                                    <li>
                                       <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                       <form method="post"
                                          action="{{ route('admin.vcards.destroy', array_filter(['vcard' => $vcard->id, 'q' => $search !== '' ? $search : null, 'status' => $selectedStatus !== '' ? $selectedStatus : null, 'per_page' => $perPage !== 12 ? $perPage : null], static fn(mixed $v): bool => $v !== null)) }}"
                                          data-confirm="Hapus vCard {{ $vcard->full_name }}?">
                                          @csrf
                                          @method('DELETE')
                                          <button type="submit"
                                             class="dropdown-item text-danger d-flex align-items-center gap-2">
                                             <i class="bi bi-trash" aria-hidden="true"></i>
                                             <span>Hapus vCard</span>
                                          </button>
                                       </form>
                                    </li>
                                 </ul>
                              </div>
                           </div>
                        </div>

                        {{-- Identitas utama --}}
                        <div class="text-center mb-3">
                           <div class="admin-vcard-avatar mx-auto mb-2 bg-body-tertiary">
                              @if ($photoUrl)
                                 <img src="{{ $photoUrl }}" alt="Foto {{ $vcard->full_name }}" loading="lazy"
                                    decoding="async" class="w-100 h-100 object-fit-cover">
                              @else
                                 <img src="{{ $noImgLight }}" data-img-theme-light="{{ $noImgLight }}"
                                    data-img-theme-dark="{{ $noImgDark }}" alt="" aria-hidden="true"
                                    loading="lazy" decoding="async"
                                    class="admin-vcard-avatar-fallback object-fit-contain">
                              @endif
                           </div>

                           <h2 class="fs-6 fw-semibold mb-1 text-truncate" title="{{ $vcard->full_name }}">
                              {{ $vcard->full_name }}
                           </h2>
                           <p class="admin-kpi-meta text-body-secondary mb-0 text-truncate"
                              title="{{ $vcard->job_title }}">
                              {{ $vcard->job_title }}
                           </p>
                        </div>

                        {{-- Kontak & tautan ringkas --}}
                        <div class="admin-vcard-meta mt-auto pt-3 d-flex flex-column gap-1 text-center">
                           <div class="admin-kpi-meta text-body-secondary text-truncate" title="{{ $vcard->email }}">
                              <i class="bi bi-envelope me-1 opacity-75" aria-hidden="true"></i>{{ $vcard->email }}
                           </div>
                           <div class="admin-kpi-meta text-body-secondary text-truncate" title="{{ $vcard->phone }}">
                              <i class="bi bi-telephone me-1 opacity-75" aria-hidden="true"></i>{{ $vcard->phone }}
                           </div>
                           <div class="d-inline-flex align-items-center justify-content-center gap-1 mt-2">
                              <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer"
                                 class="admin-vcard-slug-pill text-truncate"
                                 title="Buka halaman publik {{ $publicUrl }}">
                                 /vcard/{{ $vcard->slug }}
                              </a>
                              <button type="button" class="btn btn-sm admin-vcard-copy-btn"
                                 data-copy-text="{{ $publicUrl }}" title="Salin tautan {{ $publicUrl }}"
                                 aria-label="Salin tautan vCard {{ $vcard->full_name }}">
                                 <i class="bi bi-clipboard" aria-hidden="true"></i>
                              </button>
                           </div>
                        </div>
                     </div>

                     {{-- Footer bersih: 2 aksi utama sejajar tanpa penuh --}}
                     <div class="card-footer px-3 py-2 d-flex align-items-center gap-2">
                        <a href="{{ route('admin.vcards.edit', $vcard) }}"
                           class="btn btn-outline-primary btn-sm flex-grow-1 text-nowrap">
                           <i class="bi bi-pencil me-1" aria-hidden="true"></i>Ubah
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm text-nowrap" data-vcard-qr-trigger
                           data-qr-name="{{ $vcard->full_name }}" data-qr-slug="{{ $vcard->slug }}"
                           data-qr-public-url="{{ $publicUrl }}"
                           data-qr-svg-url="{{ route('admin.vcards.qr', $vcard) }}"
                           data-qr-download-url="{{ route('admin.vcards.qr', ['vcard' => $vcard, 'download' => 1]) }}"
                           title="Lihat &amp; unduh QR Code {{ $vcard->full_name }}"
                           aria-label="QR Code vCard {{ $vcard->full_name }}">
                           <i class="bi bi-qr-code me-1" aria-hidden="true"></i>QR
                        </button>
                     </div>
                  </article>
               </div>
            @endforeach
         </div>

         @if ($vcards->hasPages())
            <div class="mt-4">
               {{ $vcards->links() }}
            </div>
         @endif
      @endif
   </div>

   @include('admin.vcards.partials.qr-modal')
@endsection
