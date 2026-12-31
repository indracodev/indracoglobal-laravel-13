@props([
    'resource',
    'id',
    'active' => true,
    'label' => 'item',
    'onLabel' => 'Aktif',
    'offLabel' => 'Nonaktif',
])

@php
   $switchId = 'status_' . str_replace('-', '_', $resource) . '_' . $id;
   $isActive = (bool) $active;
@endphp

<div class="form-check form-switch mb-0 d-inline-flex align-items-center gap-2">
   <input type="checkbox" class="form-check-input mt-0" role="switch" id="{{ $switchId }}"
      @checked($isActive)
      data-status-toggle
      data-status-url="{{ route('admin.catalog-status.update', ['resource' => $resource, 'id' => $id]) }}"
      data-status-on-label="{{ $onLabel }}"
      data-status-off-label="{{ $offLabel }}"
      aria-label="Status {{ $label }}">
   <label class="form-check-label small fw-medium text-nowrap {{ $isActive ? 'text-success' : 'text-body-secondary' }}"
      for="{{ $switchId }}" data-status-label>{{ $isActive ? $onLabel : $offLabel }}</label>
</div>
