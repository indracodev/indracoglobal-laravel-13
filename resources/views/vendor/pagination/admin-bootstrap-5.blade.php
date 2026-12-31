@if ($paginator->hasPages())
   @php
      $currentPage = $paginator->currentPage();
      $lastPage = $paginator->lastPage();
      $maxVisible = 5;

      if ($lastPage <= $maxVisible) {
          $windowStart = 1;
          $windowEnd = $lastPage;
      } else {
          $half = intdiv($maxVisible, 2);
          $windowStart = max(1, min($currentPage - $half, $lastPage - $maxVisible + 1));
          $windowEnd = min($lastPage, $windowStart + $maxVisible - 1);
      }
   @endphp
   <nav aria-label="Navigasi halaman" class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
      @if ($paginator->firstItem() !== null)
         <p class="small text-body-secondary mb-0">
            Menampilkan
            <span class="fw-semibold">{{ number_format((int) $paginator->firstItem()) }}</span>&ndash;<span class="fw-semibold">{{ number_format((int) $paginator->lastItem()) }}</span>
            dari
            <span class="fw-semibold">{{ number_format($paginator->total()) }}</span>
            data
         </p>
      @else
         <p class="small text-body-secondary mb-0">
            Total <span class="fw-semibold">{{ number_format($paginator->total()) }}</span> data
         </p>
      @endif

      <ul class="pagination pagination-sm mb-0 flex-wrap justify-content-center justify-content-sm-end">
         {{-- Halaman Pertama (<<) --}}
         @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="Halaman pertama">
                  <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
               </span>
            </li>
         @else
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->url(1) }}" aria-label="Halaman pertama" title="Halaman pertama">
                  <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
               </a>
            </li>
         @endif

         {{-- Halaman Sebelumnya (<) --}}
         @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="Halaman sebelumnya">
                  <i class="bi bi-chevron-left" aria-hidden="true"></i>
               </span>
            </li>
         @else
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                  aria-label="Halaman sebelumnya" title="Halaman sebelumnya">
                  <i class="bi bi-chevron-left" aria-hidden="true"></i>
               </a>
            </li>
         @endif

         {{-- Elipsis Awal --}}
         @if ($windowStart > 1)
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true">&hellip;</span>
            </li>
         @endif

         {{-- Nomor Halaman --}}
         @for ($page = $windowStart; $page <= $windowEnd; $page++)
            @if ($page === $currentPage)
               <li class="page-item active" aria-current="page">
                  <span class="page-link">{{ $page }}</span>
               </li>
            @else
               <li class="page-item">
                  <a class="page-link" href="{{ $paginator->url($page) }}"
                     aria-label="Halaman {{ $page }}">{{ $page }}</a>
               </li>
            @endif
         @endfor

         {{-- Elipsis Akhir --}}
         @if ($windowEnd < $lastPage)
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true">&hellip;</span>
            </li>
         @endif

         {{-- Halaman Selanjutnya (>) --}}
         @if ($paginator->hasMorePages())
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                  aria-label="Halaman selanjutnya" title="Halaman selanjutnya">
                  <i class="bi bi-chevron-right" aria-hidden="true"></i>
               </a>
            </li>
         @else
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="Halaman selanjutnya">
                  <i class="bi bi-chevron-right" aria-hidden="true"></i>
               </span>
            </li>
         @endif

         {{-- Halaman Terakhir (>>) --}}
         @if ($paginator->hasMorePages())
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->url($lastPage) }}" aria-label="Halaman terakhir"
                  title="Halaman terakhir">
                  <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
               </a>
            </li>
         @else
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="Halaman terakhir">
                  <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
               </span>
            </li>
         @endif
      </ul>
   </nav>
@endif
