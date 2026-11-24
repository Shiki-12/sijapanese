@php
  $navItems = config('navigation');
  $currentPage = $currentPage ?? '';
@endphp
<nav class="mobile-bottom-nav" id="bottom-nav" aria-label="Navigasi Utama">
  @foreach($navItems as $item)
    @if($item['bottom_nav'] ?? false)
      @php
        $isActive = ($currentPage === $item['name'])
            || (isset($item['route']) && request()->routeIs($item['route']));
        $navPage = $item['name'];
        $displayLabel = $item['short_label'] ?? $item['label'];
      @endphp
      <a href="{{ route($item['route']) }}"
         class="mob-nav-btn {{ $isActive ? 'active' : '' }}"
         data-page="{{ $navPage }}"
         aria-label="{{ $item['label'] }}">
        @if(isset($item['kana']))
          <span class="kana-badge" lang="ja">{{ $item['kana'] }}</span>
        @else
          {!! $item['icon'] !!}
        @endif
        <span class="mob-label">{{ $displayLabel }}</span>
      </a>
    @endif
  @endforeach
</nav>
