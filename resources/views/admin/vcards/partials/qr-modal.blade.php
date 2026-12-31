<div class="modal fade" id="adminVcardQrModal" tabindex="-1" aria-labelledby="adminVcardQrTitle" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
         <div class="modal-header py-2">
            <h2 class="modal-title h6 fw-semibold mb-0 d-flex align-items-center gap-2" id="adminVcardQrTitle">
               <i class="bi bi-qr-code text-primary" aria-hidden="true"></i>
               <span>QR Code vCard</span>
            </h2>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
         </div>
         <div class="modal-body text-center">
            <div class="fw-semibold mb-1 text-truncate" data-qr-name></div>
            <div class="small text-body-secondary mb-3 text-truncate" data-qr-url-label></div>

            <div class="bg-white border rounded p-3 d-inline-flex align-items-center justify-content-center mb-3">
               <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'/%3E"
                  alt="Pratinjau QR Code vCard" width="216" height="216" class="d-block"
                  data-qr-image>
            </div>

            <div class="d-grid gap-2">
               <button type="button" class="btn btn-primary btn-sm" data-qr-download-png>
                  <i class="bi bi-download me-1" aria-hidden="true"></i> Unduh PNG (Siap Cetak)
               </button>
               <a href="#" class="btn btn-outline-secondary btn-sm" data-qr-download-svg>
                  <i class="bi bi-filetype-svg me-1" aria-hidden="true"></i> Unduh SVG (Vektor)
               </a>
               <button type="button" class="btn btn-outline-secondary btn-sm" data-qr-copy data-copy-text="">
                  <i class="bi bi-clipboard me-1" aria-hidden="true"></i> Salin Tautan vCard
               </button>
            </div>
         </div>
      </div>
   </div>
</div>
