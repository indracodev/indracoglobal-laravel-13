@props([
   'id',
   'name',
   'value' => '',
   'mode' => 'block',
   'minHeight' => null,
   'placeholder' => '',
   'required' => false,
])

@php
   $resolvedMinHeight = $minHeight ?? match ($mode) {
       'inline' => '52px',
       'document' => '260px',
       default => '130px',
   };
   $hasError = $errors->has($name);
@endphp

<div class="rich-editor border rounded {{ $hasError ? 'border-danger' : '' }}" data-rich-editor data-rich-mode="{{ $mode }}">
   <div class="rich-editor-toolbar d-flex flex-wrap align-items-center gap-1 p-1 border-bottom bg-body-tertiary rounded-top"
      role="toolbar" aria-label="Bilah format teks">
      <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="thin"
         title="Tipis (Thin 100) — cocok untuk baris atas judul 2 baris">
         <span class="fw-thin">Tipis</span>
      </button>
      <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="bold" title="Tebal (Bold)">
         <i class="bi bi-type-bold" aria-hidden="true"></i>
         <span class="visually-hidden">Tebal</span>
      </button>
      <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="italic" title="Miring (Italic)">
         <i class="bi bi-type-italic" aria-hidden="true"></i>
         <span class="visually-hidden">Miring</span>
      </button>
      <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="br"
         title="Sisipkan baris baru (Enter)">
         <i class="bi bi-arrow-return-left" aria-hidden="true"></i>
         <span class="visually-hidden">Baris baru</span>
      </button>

      @if ($mode === 'block' || $mode === 'document')
         <span class="vr mx-1 opacity-50" aria-hidden="true"></span>
         @if ($mode === 'document')
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="h2" title="Subjudul H2">H2</button>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="h3" title="Subjudul H3">H3</button>
            <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="p" title="Paragraf">P</button>
         @endif
         <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="ul" title="Daftar poin">
            <i class="bi bi-list-ul" aria-hidden="true"></i>
            <span class="visually-hidden">Daftar poin</span>
         </button>
         <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="ol" title="Daftar bernomor">
            <i class="bi bi-list-ol" aria-hidden="true"></i>
            <span class="visually-hidden">Daftar bernomor</span>
         </button>
         <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="link" title="Sisipkan tautan">
            <i class="bi bi-link-45deg" aria-hidden="true"></i>
            <span class="visually-hidden">Tautan</span>
         </button>
      @endif

      <span class="vr mx-1 opacity-50" aria-hidden="true"></span>
      <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" data-rich-cmd="clear" title="Hapus format">
         <i class="bi bi-eraser" aria-hidden="true"></i>
         <span class="visually-hidden">Hapus format</span>
      </button>
   </div>

   <div class="rich-editor-surface form-control border-0 rounded-0 rounded-bottom shadow-none {{ $mode === 'inline' ? 'rich-editor-inline' : '' }}"
      contenteditable="true"
      role="textbox"
      aria-multiline="true"
      aria-labelledby="{{ $id }}_label"
      data-rich-surface
      data-placeholder="{{ $placeholder }}"
      style="min-height: {{ $resolvedMinHeight }};"></div>

   <textarea id="{{ $id }}" name="{{ $name }}" class="d-none" data-rich-input
      @if ($required) required @endif>{{ $value }}</textarea>
</div>

@pushOnce('scripts')
   <script src="{{ \App\Support\SiteData::assetUrl('assets/js/rich-editor.js') }}"></script>
@endPushOnce
