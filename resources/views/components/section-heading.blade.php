@props([
  'title',
  'badge' => null,
  'count' => null,
  'hue' => 0,
])

<div class="shell-section-heading topic-hue-{{ $hue % 4 }}">
  @if($badge)
    <span class="shell-section-badge" aria-hidden="true">{{ $badge }}</span>
  @endif
  <h2 class="shell-section-title">{{ $title }}</h2>
  @if($count)
    <span class="shell-section-count">{{ $count }}</span>
  @endif
</div>
