@if (! empty($duplicateSourceLabel))
   <div class="bg-body-tertiary text-body border rounded p-3 small d-flex align-items-start gap-2 mb-4" role="status">
      <i class="bi bi-files text-primary mt-1 flex-shrink-0" aria-hidden="true"></i>
      <div>
         <strong>Menyalin data dari:</strong> {{ $duplicateSourceLabel }}.
         <span class="text-body-secondary">
            Slug dan unggahan gambar dikosongkan otomatis agar tidak bentrok dengan data asli — silakan sesuaikan bagian yang berbeda lalu klik Simpan.
         </span>
      </div>
   </div>
@endif
