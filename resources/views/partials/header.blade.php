@php
  $navItems = config('navigation');
  $currentPage = $currentPage ?? '';
@endphp
<nav class="navbar" id="navbar">
  <a href="{{ route('home') }}" class="nav-logo" title="Beranda SIJapanese" aria-label="Beranda SIJapanese">
    <span class="logo-crest" aria-hidden="true">
      <svg viewBox="0 0 32 32" class="svg-crest">
        <circle cx="16" cy="16" r="14" fill="#C6533E"/>
        <path d="M8 11h16M9 8v15M23 8v15M7 14h18" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </span>
    <span class="logo-text">SI<span class="logo-accent">Japanese</span></span>
  </a>

  <div class="nav-links">
    @foreach($navItems as $item)
      @php
        $isActive = ($currentPage === $item['name'])
            || (isset($item['route']) && request()->routeIs($item['route']));
      @endphp
      <a href="{{ route($item['route']) }}"
         class="nav-btn {{ $isActive ? 'active' : '' }}"
         data-page="{{ $item['name'] }}">
        @if(isset($item['kana']))
          <span class="kana-badge">{{ $item['kana'] }}</span>
        @else
          {!! $item['icon'] !!}
        @endif
        <span>{{ $item['label'] }}</span>
      </a>
    @endforeach
  </div>

  <div class="nav-user-widget" id="nav-user-widget"></div>
</nav>
