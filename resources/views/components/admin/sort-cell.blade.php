@props([
    'id',
    'order' => 0,
    'label' => 'item',
    'draggable' => false,
])

<div class="d-inline-flex align-items-center gap-1">
   @if ($draggable)
      <span class="admin-drag-handle text-body-secondary" title="Seret baris untuk mengubah urutan" aria-hidden="true">
         <i class="bi bi-grip-vertical"></i>
      </span>
      <span class="d-inline-flex flex-column me-1">
         <button type="button" class="btn btn-link p-0 border-0 text-body-secondary admin-sort-step"
            data-sort-move="up" aria-label="Naikkan urutan {{ $label }}" title="Naikkan urutan">
            <i class="bi bi-caret-up-fill" aria-hidden="true"></i>
         </button>
         <button type="button" class="btn btn-link p-0 border-0 text-body-secondary admin-sort-step"
            data-sort-move="down" aria-label="Turunkan urutan {{ $label }}" title="Turunkan urutan">
            <i class="bi bi-caret-down-fill" aria-hidden="true"></i>
         </button>
      </span>
   @endif
   <input type="number" class="form-control form-control-sm admin-sort-input text-center"
      min="0" max="9999" value="{{ (int) $order }}"
      data-sort-input data-sort-item-id="{{ $id }}"
      aria-label="Urutan {{ $label }}">
</div>
