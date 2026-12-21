@use('App\Support\SiteData')

@props([
    'name',
    'selectedName' => null,
    'id' => null,
    'label' => null,
    'currentPath' => null,
    'currentUrl' => null,
    'alt' => 'Pratinjau gambar',
    'directory' => 'media',
    'profile' => 'standard',
    'accept' => '.jpg,.jpeg,.png,.webp',
    'allowIco' => false,
    'help' => null,
    'removeName' => null,
    'removeLabel' => 'Hapus gambar saat disimpan',
    'previewClass' => 'rounded border bg-body-tertiary',
    'previewStyle' => 'max-height: 96px; object-fit: contain;',
    'compact' => false,
])

@php
   $inputId = $id ?: preg_replace('/[^a-zA-Z0-9_-]+/', '_', $name);
   $triggerId = $inputId . '_picker_btn';
   $resolvedSelectedName = $selectedName ?: $name . '_selected';
   $oldSelectedKey = trim(str_replace(['[', ']'], ['.', ''], $resolvedSelectedName), '.');
   $oldSelectedValue = old($oldSelectedKey, '');
   $initialPath = $oldSelectedValue !== '' ? $oldSelectedValue : (string) ($currentPath ?? '');
   $initialFilename = $initialPath !== '' ? basename($initialPath) : '';
   $resolvedPreviewUrl =
       $oldSelectedValue !== ''
           ? SiteData::mediaUrl($oldSelectedValue)
           : ($currentUrl ?? SiteData::mediaUrl($currentPath));
@endphp

<div class="admin-media-field" data-media-picker data-directory="{{ $directory }}" data-profile="{{ $profile }}"
   data-allow-ico="{{ $allowIco ? '1' : '0' }}" data-initial-path="{{ $initialPath }}">
   @if ($label)
      <label for="{{ $triggerId }}" class="form-label {{ $compact ? 'small' : '' }}">{{ $label }}</label>
   @endif

   <div class="input-group {{ $compact ? 'input-group-sm' : '' }}">
      <button type="button" id="{{ $triggerId }}" class="btn btn-outline-primary text-nowrap" data-media-picker-open>
         <i class="bi bi-images me-1" aria-hidden="true"></i>Pilih / Unggah Media
      </button>
      <input type="text" class="form-control bg-body-tertiary" readonly
         value="{{ $initialFilename }}" placeholder="Belum ada gambar — klik untuk buka galeri"
         aria-label="Berkas gambar terpilih" data-media-display-input data-media-picker-open style="cursor: pointer;">
   </div>

   <input type="file" id="{{ $inputId }}" name="{{ $name }}" class="d-none" accept="{{ $accept }}"
      tabindex="-1" aria-hidden="true" data-media-file-input>
   <input type="hidden" name="{{ $resolvedSelectedName }}" value="{{ $oldSelectedValue }}" data-media-selected-input>

   @if ($help)
      <div class="form-text">{{ $help }}</div>
   @endif

   <div class="mt-2 d-flex align-items-center gap-2 flex-wrap {{ $resolvedPreviewUrl ? '' : 'd-none' }}"
      data-media-preview-wrap>
      <div class="p-1 border rounded bg-body-tertiary d-inline-flex align-items-center justify-content-center">
         <img src="{{ $resolvedPreviewUrl ?: '' }}" alt="{{ $alt }}" class="{{ $previewClass }}"
            style="{{ $previewStyle }}" data-media-preview-img>
      </div>
      <div class="small">
         <div class="text-body-secondary {{ $oldSelectedValue !== '' ? '' : 'd-none' }}" data-media-selected-meta>
            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle me-1">Galeri</span>
            <code data-media-selected-name>{{ $oldSelectedValue !== '' ? basename($oldSelectedValue) : '' }}</code>
         </div>
         <button type="button"
            class="btn btn-link btn-sm p-0 text-decoration-none text-secondary {{ $oldSelectedValue !== '' ? '' : 'd-none' }}"
            data-media-clear-selection>
            Batalkan pilihan galeri
         </button>
      </div>
   </div>

   @if ($removeName && $currentPath)
      <div class="form-check mt-2">
         <input type="checkbox" class="form-check-input" id="{{ $inputId }}_remove" name="{{ $removeName }}"
            value="1" data-media-remove-checkbox>
         <label for="{{ $inputId }}_remove" class="form-check-label small text-danger">{{ $removeLabel }}</label>
      </div>
   @endif
</div>
