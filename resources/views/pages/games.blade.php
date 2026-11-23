@extends('layouts.app')

@section('title', 'Mini Games - SIJapanese')

@section('content')
          <!-- MINI GAMES PAGE -->
    <div id="page-games" class="page">
      <div class="page-header coral-header">
        <div class="page-header-content">
          <button class="back-btn" id="games-back-btn" onclick="handleGamesBack()">
            <svg viewBox="0 0 24 24" class="svg-icon-mini"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Kembali</span>
          </button>
          <div class="page-title-wrap">
            <h1 id="game-page-title">Mini Games <span class="sub-title">Bahasa Jepang</span></h1>
            <p id="game-page-subtitle">Latihan interaktif kecepatan membaca dan mengingat aksara Jepang.</p>
          </div>
          <div class="page-mode-toggle">
            <button class="mode-btn active" id="btn-game-filter-all" onclick="filterGameCards('all')">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><rect width="20" height="12" x="2" y="6" rx="6"/><path d="M6 12h4m-2-2v4m10-2h.01m-4 0h.01"/></svg>
              <span>Semua Game</span>
            </button>
            <button class="mode-btn" id="btn-game-filter-action" onclick="filterGameCards('action')">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
              <span>Aksi &amp; Refleks</span>
            </button>
            <button class="mode-btn" id="btn-game-filter-quiz" onclick="filterGameCards('quiz')">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
              <span>Kuis &amp; Kartu</span>
            </button>
          </div>
        </div>
      </div>

      <div id="game-menu" class="game-menu">
        <div class="game-card game-card-blast" onclick="startGame('kana-blast')" data-game-category="action">
          <span class="game-watermark-kanji" aria-hidden="true">æ’ƒ</span>
          <div class="game-card-header-row">
            <div class="game-icon-wrap icon-cyan-blast">
              <svg viewBox="0 0 24 24" class="svg-icon-large">
                <circle cx="12" cy="17" r="5" fill="none" stroke="currentColor" stroke-width="2"/>
                <line x1="12" y1="12" x2="12" y2="4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                <line x1="9" y1="7" x2="15" y2="7" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="6" cy="7" r="2.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="2 2"/>
                <circle cx="18" cy="8" r="3" fill="none" stroke="currentColor" stroke-width="1.5"/>
              </svg>
            </div>
            <span class="game-badge-tag tag-blue">Refleks Cepat</span>
          </div>
          <h3>Kana Blast</h3>
          <p>Tembak gelembung huruf sesuai bacaan romaji secara akurat dan tepat waktu.</p>
          <div class="game-card-action">
            <span>Mulai Main</span>
            <svg viewBox="0 0 24 24" class="svg-act-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="game-card game-card-defense" onclick="showPage('monster')" data-game-category="action">
          <span class="game-watermark-kanji" aria-hidden="true">é˜²</span>
          <div class="game-card-header-row">
            <div class="game-icon-wrap icon-indigo">
              <svg viewBox="0 0 24 24" class="svg-icon-large">
                <polyline points="14.5 17.5 3 6 3 3 6 3 17.5 14.5"/>
                <line x1="13" x2="19" y1="19" y2="13"/>
                <line x1="16" x2="20" y1="16" y2="20"/>
                <polyline points="14.5 6.5 18 3 21 3 21 6 17.5 9.5"/>
              </svg>
            </div>
            <span class="game-badge-tag tag-indigo">Pertahanan</span>
          </div>
          <h3>Sky Atk Defense</h3>
          <p>Ketik bacaan aksara siluman untuk melindungi gerbang desa.</p>
          <div class="game-card-action">
            <span>Mulai Main</span>
            <svg viewBox="0 0 24 24" class="svg-act-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="game-card game-card-flash" onclick="startGame('flash-card')" data-game-category="quiz">
          <span class="game-watermark-kanji" aria-hidden="true">æœ­</span>
          <div class="game-card-header-row">
            <div class="game-icon-wrap icon-cyan">
              <svg viewBox="0 0 24 24" class="svg-icon-large"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
            </div>
            <span class="game-badge-tag tag-cyan">Hafalan Visual</span>
          </div>
          <h3>Flash Card</h3>
          <p>Latihan hafalan visual aksara bolak-balik interaktif dengan pelafalan audio.</p>
          <div class="game-card-action">
            <span>Mulai Main</span>
            <svg viewBox="0 0 24 24" class="svg-act-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="game-card game-card-karakuri" onclick="startGame('karakuri-kotodama')" data-game-category="action">
          <span class="game-watermark-kanji" aria-hidden="true">æ©Ÿ</span>
          <div class="game-card-header-row">
            <div class="game-icon-wrap icon-terracotta">
              <svg viewBox="0 0 24 24" class="svg-icon-large" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="3"/>
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
              </svg>
            </div>
            <span class="game-badge-tag tag-red">Lintasan Aksara</span>
          </div>
          <h3>Karakuri Kotodama</h3>
          <p>Tangkap tablet aksara yang sesuai pada lintasan mekanik bergerak.</p>
          <div class="game-card-action">
            <span>Mulai Main</span>
            <svg viewBox="0 0 24 24" class="svg-act-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="game-card game-card-speed" onclick="startGame('speed-quiz')" data-game-category="quiz">
          <span class="game-watermark-kanji" aria-hidden="true">é€Ÿ</span>
          <div class="game-card-header-row">
            <div class="game-icon-wrap icon-orange">
              <svg viewBox="0 0 24 24" class="svg-icon-large"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/><path d="m13 2 4 4"/></svg>
            </div>
            <span class="game-badge-tag tag-yellow">Tantangan Waktu</span>
          </div>
          <h3>Speed Quiz</h3>
          <p>Kuis kilat berbatas waktu untuk menguji refleks dan kecepatan membaca.</p>
          <div class="game-card-action">
            <span>Mulai Main</span>
            <svg viewBox="0 0 24 24" class="svg-act-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>

        <div class="game-card game-card-builder" onclick="startGame('word-builder')" data-game-category="quiz">
          <span class="game-watermark-kanji" aria-hidden="true">çµ„</span>
          <div class="game-card-header-row">
            <div class="game-icon-wrap icon-rose">
              <svg viewBox="0 0 24 24" class="svg-icon-large"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
            </div>
            <span class="game-badge-tag tag-green">Susun Kata</span>
          </div>
          <h3>Word Builder</h3>
          <p>Susun potongan suku kata menjadi kosakata yang utuh dan tepat.</p>
          <div class="game-card-action">
            <span>Mulai Main</span>
            <svg viewBox="0 0 24 24" class="svg-act-arrow"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </div>
        </div>
      </div>

      <div id="game-screen" class="game-screen hidden"></div>
    </div>
@endsection
