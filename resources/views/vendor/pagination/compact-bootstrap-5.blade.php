@if ($paginator->hasPages())
   @php
      $currentPage = $paginator->currentPage();
      $lastPage = $paginator->lastPage();
      $maxVisible = 3;

      if ($lastPage <= 5) {
          $windowStart = 1;
          $windowEnd = $lastPage;
      } else {
          $windowStart = max(1, min($currentPage - 1, $lastPage - $maxVisible + 1));
          $windowEnd = min($lastPage, $windowStart + $maxVisible - 1);
      }
   @endphp
   <nav aria-label="{{ __('ui.news.pagination_label') }}">
      <ul class="pagination pagination-sm mb-0 flex-wrap justify-content-center justify-content-lg-end">
         {{-- Halaman Pertama (<<) --}}
         @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="{{ __('ui.news.page_first') }}">
                  <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
               </span>
            </li>
         @else
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->url(1) }}" aria-label="{{ __('ui.news.page_first') }}"
                  title="{{ __('ui.news.page_first') }}">
                  <i class="bi bi-chevron-double-left" aria-hidden="true"></i>
               </a>
            </li>
         @endif

         {{-- Halaman Sebelumnya (<) --}}
         @if ($paginator->onFirstPage())
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="{{ __('ui.news.page_previous') }}">
                  <i class="bi bi-chevron-left" aria-hidden="true"></i>
               </span>
            </li>
         @else
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                  aria-label="{{ __('ui.news.page_previous') }}" title="{{ __('ui.news.page_previous') }}">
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
                     aria-label="{{ __('ui.news.page_number', ['page' => $page]) }}">{{ $page }}</a>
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
                  aria-label="{{ __('ui.news.page_next') }}" title="{{ __('ui.news.page_next') }}">
                  <i class="bi bi-chevron-right" aria-hidden="true"></i>
               </a>
            </li>
         @else
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="{{ __('ui.news.page_next') }}">
                  <i class="bi bi-chevron-right" aria-hidden="true"></i>
               </span>
            </li>
         @endif

         {{-- Halaman Terakhir (>>) --}}
         @if ($paginator->hasMorePages())
            <li class="page-item">
               <a class="page-link" href="{{ $paginator->url($lastPage) }}" aria-label="{{ __('ui.news.page_last') }}"
                  title="{{ __('ui.news.page_last') }}">
                  <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
               </a>
            </li>
         @else
            <li class="page-item disabled" aria-disabled="true">
               <span class="page-link" aria-hidden="true" title="{{ __('ui.news.page_last') }}">
                  <i class="bi bi-chevron-double-right" aria-hidden="true"></i>
               </span>
            </li>
         @endif
      </ul>
   </nav>
@endif
