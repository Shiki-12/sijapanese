@props([
  'label' => 'Pilihan tampilan',
  'full' => false,
  'role' => 'tablist',
])

<div class="shell-segmented {{ $full ? 'is-full' : '' }}" @if($role) role="{{ $role }}" @endif aria-label="{{ $label }}">
  {{ $slot }}
</div>
