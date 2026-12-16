<div id="modal-search" class="modal fade" tabindex="-1" aria-labelledby="modal-search-title" aria-hidden="true"
   data-search-url="{{ route('search.products') }}" data-no-image-light="{{ asset('assets/images/no-image.png') }}"
   data-no-image-dark="{{ asset('assets/images/no-image-invert.png') }}" data-empty-text="{{ __('ui.search.empty') }}"
   data-results-count-text="{{ __('ui.search.results_count') }}">
   <div class="modal-dialog modal-fullscreen-lg-down modal-dialog-scrollable">
      <form id="modal-search-form" class="modal-content" action="{{ route('search.products') }}" method="GET">
         <div class="modal-header flex-column align-items-stretch border-0 pb-0">
            <h2 id="modal-search-title" class="visually-hidden">{{ __('ui.search.title') }}</h2>
            <label for="search" class="visually-hidden">{{ __('ui.search.placeholder') }}</label>
            <div class="input-group input-group-lg mb-3 rounded overflow-hidden border">
               <span class="input-group-text rounded-0 border-0">
                  <i class="bi bi-search" aria-hidden="true"></i>
               </span>
               <input type="search" name="q" id="search"
                  class="form-control border-0 border-start shadow-none" placeholder="{{ __('ui.search.placeholder') }}"
                  autocomplete="off">
               <button class="btn btn-secondary rounded-0 border-0 d-none" type="button" data-search-clear
                  aria-label="{{ __('ui.search.clear_label') }}">
                  {{ __('ui.search.clear') }}
               </button>
            </div>
            <p class="fw-bold small text-body-secondary mb-2">{{ __('ui.search.results') }}</p>
         </div>
         <div class="modal-body py-0">
            <p id="modal-search-status" class="visually-hidden" role="status" aria-live="polite"></p>
            <ul id="modal-search-results" aria-label="{{ __('ui.search.results_label') }}"
               class="list-group list-group-flush"></ul>
         </div>
         <div class="modal-footer border-0">
            <button class="btn btn-danger" type="button" data-bs-dismiss="modal">
               {{ __('ui.search.cancel') }}
            </button>
         </div>
      </form>
   </div>
</div>
