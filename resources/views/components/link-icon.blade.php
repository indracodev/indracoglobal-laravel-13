@use('App\Support\LinkIcon')

@props([
   'icon' => null,
   'size' => '1.75em',
])

@php
   $preset = LinkIcon::preset($icon);
@endphp

@if ($preset !== null)
   <svg xmlns="http://www.w3.org/2000/svg" viewBox="{{ $preset['viewBox'] }}" width="100" height="100"
      aria-hidden="true" {{ $attributes->merge(['style' => "width: {$size}; height: {$size};"]) }}>
      @foreach ($preset['shapes'] as $shape)
         @if ($shape['tag'] === 'polygon')
            <polygon fill="{{ $shape['attrs']['fill'] ?? 'currentColor' }}"
               points="{{ $shape['attrs']['points'] }}" />
         @else
            <path fill="{{ $shape['attrs']['fill'] ?? 'currentColor' }}"
               @if (isset($shape['attrs']['fill-rule'])) fill-rule="{{ $shape['attrs']['fill-rule'] }}" @endif
               @if (isset($shape['attrs']['clip-rule'])) clip-rule="{{ $shape['attrs']['clip-rule'] }}" @endif
               d="{{ $shape['attrs']['d'] }}" />
         @endif
      @endforeach
   </svg>
@else
   <i {{ $attributes->merge(['class' => 'bi ' . LinkIcon::bootstrapClass($icon), 'style' => "font-size: {$size}; line-height: 1;"]) }}
      aria-hidden="true"></i>
@endif
