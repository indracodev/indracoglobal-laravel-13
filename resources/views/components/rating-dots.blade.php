@props(['score' => 0])

@php
   $clamped = max(0.0, min(5.0, (float) ($score ?? 0)));
   $displayScore = fmod($clamped, 1.0) === 0.0 ? (string) (int) $clamped : (string) $clamped;
@endphp

<span {{ $attributes->class(['rating-dots']) }} role="img"
   aria-label="{{ __('ui.products.out_of_five', ['score' => $displayScore]) }}">
   @for ($i = 1; $i <= 5; $i++)
      @php
         $state = $clamped >= $i ? 'full' : ($clamped >= $i - 0.5 ? 'half' : 'empty');
      @endphp
      <span class="rating-dot rating-dot--{{ $state }}" aria-hidden="true"></span>
   @endfor
</span>
