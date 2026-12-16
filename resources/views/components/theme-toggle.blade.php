@props([
    'buttonClass' => 'nav-link',
])

<button type="button" {{ $attributes->merge(['class' => $buttonClass]) }} data-theme-toggle
   aria-label="{{ __('ui.a11y.switch_dark') }}" aria-pressed="false" title="{{ __('ui.a11y.switch_dark') }}">
   <i class="bi bi-moon-stars-fill" data-theme-toggle-icon aria-hidden="true"></i>
</button>
