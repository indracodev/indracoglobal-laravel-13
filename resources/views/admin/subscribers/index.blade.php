@extends('layouts.admin')

@section('title', 'Pelanggan Buletin')
@section('page-title', 'Pelanggan Buletin')

@section('content')
   @include('admin.partials.flash-alerts')

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
         <h1 class="h4 fw-semibold mb-1">Pelanggan Buletin</h1>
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

   <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div class="btn-group btn-group-sm" role="group" aria-label="Filter bahasa pelanggan buletin">
         <a href="{{ route('admin.subscribers.index') }}"
            class="btn {{ $selectedLocale === null ? 'btn-secondary' : 'btn-outline-secondary' }}"
            @if ($selectedLocale === null) aria-current="true" @endif>
            Semua ({{ number_format($counts['all']) }})
         </a>
         <a href="{{ route('admin.subscribers.index', ['locale' => 'id']) }}"
            class="btn {{ $selectedLocale === 'id' ? 'btn-secondary' : 'btn-outline-secondary' }}"
            @if ($selectedLocale === 'id') aria-current="true" @endif>
            ID ({{ number_format($counts['id']) }})
         </a>
         <a href="{{ route('admin.subscribers.index', ['locale' => 'en']) }}"
            class="btn {{ $selectedLocale === 'en' ? 'btn-secondary' : 'btn-outline-secondary' }}"
            @if ($selectedLocale === 'en') aria-current="true" @endif>
            EN ({{ number_format($counts['en']) }})
         </a>
      </div>
      <span id="copyEmailsStatus" class="small text-body-secondary" role="status" aria-live="polite"></span>
   </div>

   <div class="card shadow-sm">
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

@push('scripts')
   <script>
      (function () {
         'use strict';

         const copyBtn = document.getElementById('copyEmailsBtn');
         const statusEl = document.getElementById('copyEmailsStatus');
         if (!copyBtn || !statusEl) {
            return;
         }

         async function copyText(text) {
            if (navigator.clipboard && window.isSecureContext) {
               await navigator.clipboard.writeText(text);
               return;
            }

            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
         }

         copyBtn.addEventListener('click', async function () {
            const url = copyBtn.getAttribute('data-emails-url');
            if (!url) {
               return;
            }

            copyBtn.disabled = true;
            statusEl.textContent = 'Menyiapkan daftar surel...';

            try {
               const response = await fetch(url, {
                  headers: { 'Accept': 'application/json' },
                  credentials: 'same-origin',
               });

               if (!response.ok) {
                  throw new Error('Gagal memuat daftar surel.');
               }

               const data = await response.json();
               const emails = Array.isArray(data.emails) ? data.emails : [];

               if (emails.length === 0) {
                  statusEl.textContent = 'Tidak ada alamat surel untuk disalin.';
                  return;
               }

               await copyText(emails.join('\n'));
               statusEl.textContent = data.truncated
                  ? emails.length + ' alamat surel pertama disalin. Gunakan Ekspor CSV untuk seluruh daftar.'
                  : emails.length + ' alamat surel berhasil disalin ke papan klip.';
            } catch (_error) {
               statusEl.textContent = 'Gagal menyalin surel. Silakan gunakan tombol Ekspor CSV.';
            } finally {
               copyBtn.disabled = false;
            }
         });
      })();
   </script>
@endpush
