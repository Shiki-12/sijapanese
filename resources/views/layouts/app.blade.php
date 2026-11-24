<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head')
</head>
<body data-page="{{ $currentPage ?? 'home' }}" data-home-layout="flat-v6">

  <div id="app">
    @include('partials.header', ['currentPage' => $currentPage ?? 'home'])

    @yield('content')

    @include('partials.modals')
    @include('partials.bottom-nav', ['currentPage' => $currentPage ?? 'home'])
  </div>

  <script src="{{ asset('js/data.js') }}?v=14"></script>
  <script src="{{ asset('js/app.js') }}?v=14"></script>
  <script src="{{ asset('js/materi.js') }}?v=14"></script>
  <script src="{{ asset('js/auth.js') }}?v=14"></script>
  @stack('scripts')
  <script>
    // Multi-page init: call the right init function based on current page
    document.addEventListener('DOMContentLoaded', function() {
      var page = document.body.dataset.page || 'home';

      // Load saved state
      if (typeof loadState === 'function') loadState();
      if (typeof updateScoreDisplay === 'function') updateScoreDisplay();

      // Mark current page as active without full showPage() navigation
      var targetEl = document.getElementById('page-' + page);
      if (targetEl) {
        targetEl.classList.add('active');
      }

      // Page-specific init
      switch(page) {
        case 'home':
          if (typeof updateProgressBars === 'function') updateProgressBars();
          if (typeof initDailyWordCard === 'function') initDailyWordCard();
          break;
        case 'hiragana':
          if (typeof renderCharGrid === 'function') renderCharGrid('hiragana');
          break;
        case 'katakana':
          if (typeof renderCharGrid === 'function') renderCharGrid('katakana');
          break;
        case 'vocabulary':
          if (typeof initVocabularySystem === 'function') initVocabularySystem();
          break;
        case 'materi':
          if (typeof initMateriPage === 'function') initMateriPage();
          break;
        case 'games':
          if (typeof showGameMenu === 'function') showGameMenu();
          break;
        case 'monster':
          if (typeof initMonsterLobby === 'function') initMonsterLobby();
          break;
      }

      // Footer only on home
      var siteFooter = document.querySelector('.site-footer');
      if (siteFooter) {
        siteFooter.style.display = (page === 'home') ? '' : 'none';
      }

      // Store active page for sessionStorage compat
      try { sessionStorage.setItem('sijapanese_active_page', page); } catch(e) {}
    });
  </script>
</body>
</html>
