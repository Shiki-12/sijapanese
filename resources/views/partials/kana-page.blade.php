@php
  $kanaType = $type; // 'hiragana' | 'katakana'
@endphp
<div id="page-{{ $kanaType }}" class="page active">
  <div class="shell-container">
    <x-page-header
      :title="$title"
      :glyph="$glyph"
      :subtitle="$subtitle"
    />

    <div class="kana-script-switch-wrap">
      <x-segmented label="Pilih modul pembelajaran atau jenis aksara" :full="true" role="navigation">
        <a href="{{ route('materi') }}"
           class="shell-segment-item"
           data-page="materi">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:6px;" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M12 6v14"/></svg>
          <span>Modul</span>
        </a>
        <a href="{{ route('hiragana') }}"
           class="shell-segment-item {{ $kanaType === 'hiragana' ? 'active' : '' }}"
           data-page="hiragana"
           @if($kanaType === 'hiragana') aria-current="page" @endif>
          <span>Hiragana</span>
        </a>
        <a href="{{ route('katakana') }}"
           class="shell-segment-item {{ $kanaType === 'katakana' ? 'active' : '' }}"
           data-page="katakana"
           @if($kanaType === 'katakana') aria-current="page" @endif>
          <span>Katakana</span>
        </a>
      </x-segmented>
    </div>

    <div class="kana-control-bar">
      <x-segmented label="Mode Belajar atau Kuis">
        <button type="button"
                class="shell-segment-item active"
                id="{{ $kanaType }}-mode-learn"
                role="tab"
                aria-selected="true"
                onclick="setMode('{{ $kanaType }}','learn')">
          <span>Belajar</span>
        </button>
        <button type="button"
                class="shell-segment-item"
                id="{{ $kanaType }}-mode-quiz"
                role="tab"
                aria-selected="false"
                onclick="setMode('{{ $kanaType }}','quiz')">
          <span>Kuis</span>
        </button>
      </x-segmented>

      <x-switch
        id="{{ $kanaType }}-romaji-toggle"
        label="Romaji"
        labelId="{{ $kanaType }}-romaji-label"
        :checked="true"
        onclick="toggleRomajiVisibility('{{ $kanaType }}')"
        title="Sembunyikan/Tampilkan Romaji untuk Hafalan"
      />
    </div>

    <div id="{{ $kanaType }}-learn-mode" class="char-grid-container"></div>
    <div id="{{ $kanaType }}-quiz-mode" class="quiz-container hidden">
      <div class="quiz-card-wrap" id="{{ $kanaType }}-quiz-wrap"></div>
    </div>
  </div>
</div>
