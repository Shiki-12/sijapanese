@php
  $navItems = config('navigation');
@endphp
<nav class="mobile-bottom-nav" id="bottom-nav" aria-label="Navigasi Utama">
  @foreach($navItems as $item)
    @php
      $isActive = false;
      if (isset($item['active_patterns'])) {
        foreach ($item['active_patterns'] as $pattern) {
          if (request()->routeIs($pattern)) {
            $isActive = true;
            break;
          }
        }
      } elseif (isset($item['route'])) {
        $isActive = request()->routeIs($item['route']);
      }
    @endphp
    <a href="{{ route($item['route']) }}"
       class="mob-nav-btn {{ $isActive ? 'active' : '' }}"
       data-page="{{ $item['name'] }}"
       @if($isActive) aria-current="page" @endif
       aria-label="{{ $item['label'] }}">
      {!! $item['icon'] !!}
      <span class="mob-label">{{ $item['label'] }}</span>
    </a>
  @endforeach
</nav>
