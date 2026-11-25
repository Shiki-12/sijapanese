@props([
  'id',
  'label',
  'checked' => true,
  'onclick' => null,
  'labelId' => null,
  'title' => null,
])

<button type="button"
        id="{{ $id }}"
        class="shell-switch-btn"
        role="switch"
        aria-checked="{{ $checked ? 'true' : 'false' }}"
        @if($onclick) onclick="{{ $onclick }}" @endif
        @if($title) title="{{ $title }}" @endif>
  <span @if($labelId) id="{{ $labelId }}" @endif>{{ $label }}</span>
  <span class="shell-switch-track" aria-hidden="true">
    <span class="shell-switch-thumb"></span>
  </span>
</button>
