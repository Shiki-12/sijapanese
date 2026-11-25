@props([
  'title',
  'subtitle' => null,
  'glyph' => null,
  'backHref' => null,
  'backOnclick' => null,
  'backLabel' => 'Kembali',
  'titleId' => null,
  'subtitleId' => null,
])

<header class="shell-page-header">
  <div class="shell-page-header-row">
    <div class="shell-page-header-main">
      @if($backHref)
        <a href="{{ $backHref }}" class="shell-back-btn" aria-label="{{ $backLabel }}" title="{{ $backLabel }}">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        </a>
      @elseif($backOnclick)
        <button type="button" class="shell-back-btn" onclick="{{ $backOnclick }}" aria-label="{{ $backLabel }}" title="{{ $backLabel }}">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        </button>
      @endif

      <div class="shell-page-title-block">
        <div class="shell-page-title-line">
          <h1 class="shell-page-title" @if($titleId) id="{{ $titleId }}" @endif>{{ $title }}</h1>
          @if($glyph)
            <span class="shell-page-glyph" lang="ja" aria-hidden="true">{{ $glyph }}</span>
          @endif
        </div>
        @if($subtitle)
          <p class="shell-page-subtitle" @if($subtitleId) id="{{ $subtitleId }}" @endif>{{ $subtitle }}</p>
        @endif
      </div>
    </div>

    @if(isset($actions) && !$actions->isEmpty())
      <div class="shell-page-actions">
        {{ $actions }}
      </div>
    @endif
  </div>
</header>
