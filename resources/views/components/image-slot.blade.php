@props([
    'src' => null,
    'alt' => '',
    'imgClass' => 'object-fit-contain',
    'fallbackClass' => 'object-fit-contain top-50 start-50 translate-middle w-50',
    'lazy' => true,
    'invertOnly' => false,
])

@php
   $hasSrc = is_string($src) && trim($src) !== '' && trim($src) !== '#';
   $fallbackLight = $invertOnly ? asset('assets/images/no-image-invert.png') : asset('assets/images/no-image.png');
   $fallbackDark = asset('assets/images/no-image-invert.png');
@endphp

@if ($hasSrc)
   <img src="{{ $src }}" alt="{{ $alt }}" @if ($lazy) loading="lazy" @endif
      decoding="async" class="img-slot {{ $imgClass }}">
@endif

<img src="{{ $fallbackLight }}"
   @unless ($invertOnly)
      data-img-theme-light="{{ $fallbackLight }}"
      data-img-theme-dark="{{ $fallbackDark }}"
   @endunless
   alt="" aria-hidden="true" @if ($lazy) loading="lazy" @endif decoding="async"
   class="img-slot-fallback {{ $fallbackClass }}" @if ($hasSrc) hidden @endif>
