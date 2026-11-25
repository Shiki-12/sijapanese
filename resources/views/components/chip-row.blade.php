@props([
  'id' => null,
  'label' => 'Filter',
  'sticky' => false,
  'announcerId' => null,
  'announcerText' => '',
])

<div class="shell-chip-bar {{ $sticky ? 'is-sticky' : '' }}" @if($id) id="{{ $id }}" @endif>
  <div class="shell-chip-row" role="group" aria-label="{{ $label }}">
    {{ $slot }}
  </div>
  @if($announcerId)
    <div id="{{ $announcerId }}" class="sr-only" aria-live="polite">{{ $announcerText }}</div>
  @endif
</div>
