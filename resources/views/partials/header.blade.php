@php
  $navItems = config('navigation');
@endphp
<nav class="navbar" id="navbar">
  <a href="{{ route('home') }}" class="nav-logo" title="Ke beranda" aria-label="Ke beranda">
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
         class="nav-btn {{ $isActive ? 'active' : '' }}"
         data-page="{{ $item['name'] }}"
         @if($isActive) aria-current="page" @endif>
        <span>{{ $item['label'] }}</span>
      </a>
    @endforeach
  </div>

  <div class="nav-user-widget" id="nav-user-widget"></div>
</nav>
