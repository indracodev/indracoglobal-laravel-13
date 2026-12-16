@props([
    'showLabel' => true,
    'buttonClass' => 'btn rounded-0 border-0 shadow-none btn-sm dropdown-toggle d-inline-flex align-items-center gap-1',
])

<div class="dropdown" data-theme-switcher>
   <button class="{{ $buttonClass }}" type="button" data-bs-toggle="dropdown" aria-expanded="false"
      aria-label="{{ __('ui.a11y.theme_change') }}" title="{{ __('ui.a11y.theme_change') }}">
      <i class="bi bi-sun-fill" data-theme-icon aria-hidden="true"></i>
      @if ($showLabel)
         <span class="d-none d-sm-inline">{{ __('ui.a11y.theme_label') }}</span>
      @endif
   </button>
   <ul class="dropdown-menu dropdown-menu-end shadow-sm fs-6">
      <li>
         <button type="button" class="dropdown-item d-flex align-items-center justify-content-between gap-2"
            data-theme-value="light" aria-pressed="false">
            <span class="d-inline-flex align-items-center gap-2">
               <i class="bi bi-sun-fill" aria-hidden="true"></i>
               {{ __('ui.a11y.theme_light') }}
            </span>
            <i class="bi bi-check2 d-none" data-theme-check aria-hidden="true"></i>
         </button>
      </li>
      <li>
         <button type="button" class="dropdown-item d-flex align-items-center justify-content-between gap-2"
            data-theme-value="dark" aria-pressed="false">
            <span class="d-inline-flex align-items-center gap-2">
               <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
               {{ __('ui.a11y.theme_dark') }}
            </span>
            <i class="bi bi-check2 d-none" data-theme-check aria-hidden="true"></i>
         </button>
      </li>
      <li>
         <button type="button" class="dropdown-item d-flex align-items-center justify-content-between gap-2"
            data-theme-value="auto" aria-pressed="false">
            <span class="d-inline-flex align-items-center gap-2">
               <i class="bi bi-circle-half" aria-hidden="true"></i>
               {{ __('ui.a11y.theme_auto') }}
            </span>
            <i class="bi bi-check2 d-none" data-theme-check aria-hidden="true"></i>
         </button>
      </li>
   </ul>
</div>
