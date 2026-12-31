@if (session('success'))
   <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
      <i class="bi bi-check-circle-fill flex-shrink-0" aria-hidden="true"></i>
      <div>{{ session('success') }}</div>
      <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
   </div>
@endif

@if (session('error'))
   <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
      <i class="bi bi-exclamation-octagon-fill flex-shrink-0" aria-hidden="true"></i>
      <div>{{ session('error') }}</div>
      <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Tutup"></button>
   </div>
@endif

@if ($errors->any())
   <div class="alert alert-danger" role="alert">
      <p class="fw-semibold mb-1 d-flex align-items-center gap-2">
         <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
         <span>Periksa kembali data yang Anda masukkan:</span>
      </p>
      <ul class="mb-0 ps-4 small">
         @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
         @endforeach
      </ul>
   </div>
@endif
