@extends('layouts.app')

@section('title', 'Hiragana - SIJapanese')

@section('content')
    <div id="page-hiragana" class="page active">
      <div class="page-header green-header">
        <div class="page-header-content">
          <a href="{{ route('home') }}" class="back-btn">
            <svg viewBox="0 0 24 24" class="svg-icon-mini"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Kembali</span>
          </a>
          <div class="page-title-wrap">
            <h1>ひらがな <span class="sub-title">Hiragana</span></h1>
            <p>104 Huruf Lengkap: Huruf Dasar, Tenten, Maru, dan Gabungan</p>
          </div>
          <div class="page-mode-toggle">
            <a href="{{ route('materi') }}" class="mode-btn">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
              <span class="mode-lbl-full">Modul Pembelajaran</span>
              <span class="mode-lbl-short">Modul</span>
            </a>
            <a href="{{ route('hiragana') }}" class="mode-btn active" id="hiragana-mode-catalog">
              <span>Hiragana</span>
            </a>
            <a href="{{ route('katakana') }}" class="mode-btn">
              <span>Katakana</span>
            </a>
          </div>
        </div>
      </div>

      <div class="kana-toolbar-container">
        <div class="kana-mode-pills">
          <button type="button" class="mode-sub-btn active" id="hiragana-mode-learn" onclick="setMode('hiragana','learn')">
            <svg viewBox="0 0 24 24" class="svg-icon-mini"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <span>Belajar</span>
          </button>
          <button type="button" class="mode-sub-btn" id="hiragana-mode-quiz" onclick="setMode('hiragana','quiz')">
            <svg viewBox="0 0 24 24" class="svg-icon-mini"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            <span>Kuis</span>
          </button>
        </div>
        <button type="button" class="mode-sub-btn romaji-btn" id="hiragana-romaji-toggle" onclick="toggleRomajiVisibility('hiragana')" title="Sembunyikan/Tampilkan Romaji untuk Hafalan">
          <svg viewBox="0 0 24 24" class="svg-icon-mini"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          <span id="hiragana-romaji-label">Romaji: ON</span>
        </button>
      </div>

      <div id="hiragana-learn-mode" class="char-grid-container"></div>
      <div id="hiragana-quiz-mode" class="quiz-container hidden">
        <div class="quiz-card-wrap" id="hiragana-quiz-wrap"></div>
      </div>
    </div>
@endsection
