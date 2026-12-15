@props([
   'tone' => 'secondary',
])

@php
   $classes = match ($tone) {
       'success' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
       'danger' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
       'info' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
       'primary' => 'bg-primary-subtle text-primary-emphasis border border-primary-subtle',
       'warning' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
       'neutral' => 'bg-body-secondary text-body border',
       default => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
   };
@endphp

<span {{ $attributes->merge(['class' => 'badge fw-medium ' . $classes]) }}>{{ $slot }}</span>
