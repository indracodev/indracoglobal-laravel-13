@props(['draggable' => true])
<div class="card-header bg-body py-2 d-flex flex-wrap align-items-center justify-content-between gap-2">
   <span class="small text-body-secondary">
      @if ($draggable)
         <i class="bi bi-grip-vertical me-1" aria-hidden="true"></i>Seret baris, gunakan panah, atau ubah angka urutan &mdash; tersimpan otomatis.
      @else
         <i class="bi bi-arrow-down-up me-1" aria-hidden="true"></i>Ubah angka urutan langsung pada kolom Urutan &mdash; tersimpan otomatis.
      @endif
   </span>
   <span data-sort-status class="small text-body-secondary" role="status" aria-live="polite"></span>
</div>
