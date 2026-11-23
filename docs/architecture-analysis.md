# SIJapanese — Architecture Analysis (SPA → Multi-Page)

## 1. Struktur SPA Saat Ini

File: `resources/views/app.blade.php` (2749 baris)

```
<body>
  <nav#navbar>                     ← Header global
    .nav-logo
    .nav-links (6 nav-btn)
    #nav-user-widget
  </nav>

  <div#page-home.page.active>      ← HOME (L101-365)
    section.hero (cards, art)
    section.features-section (module list)
    footer.site-footer
  </div>

  <div#page-hiragana.page>         ← HIRAGANA (L367-417)
    .page-header + toolbar + grid container + quiz container
  </div>

  <div#page-katakana.page>         ← KATAKANA (L419-469)
    Mirror of hiragana
  </div>

  <div#page-vocabulary.page>       ← KOSAKATA (L471-878)
    3 views: explore, flashcard, quiz (massive inline markup)
  </div>

  <div#page-materi.page>           ← MATERI (L880-2105)
    Catalog view + Detail lesson view (7-step stepper with SVG comics)
  </div>

  <div#page-games.page>            ← GAMES (L2107-2249)
    6 game cards + #game-screen container
  </div>

  <div#page-monster.page>          ← MONSTER/SKY ATK (L2251-2690+)
    Lobby, arena, keyboard virtual
  </div>

  <!-- Modals, toast, bottom-nav at end -->
  #char-modal
  #custom-confirm-modal
  .bottom-nav (5 tabs)
  <script> tags (data.js, app.js, materi.js, auth.js)
</body>
```

## 2. JavaScript Dependencies

### Global State & Functions

**State object** (`app.js:16-25`): `state.score`, `learnedHiragana/Katakana/Vocab`, `currentModalChar/Type`, `currentHiraganaFilter/KatakanaFilter`

**Navigation** (`showPage(name)`): Toggles `.page.active`, updates nav buttons, calls init functions per page. Uses `sessionStorage` for persistence across refresh.

### Cross-Page Function Dependencies

| Function | Called From | Page(s) | Needs |
|---|---|---|---|
| `showPage(name)` | onclick everywhere | ALL | All `#page-*` elements in DOM |
| `speakJapanese(text)` | onclick everywhere | ALL | Audio engine |
| `openModal(char, type)` | kana card click | Hiragana, Katakana | `#char-modal` in DOM |
| `renderCharGrid(type)` | showPage, filter, import | Hiragana, Katakana | `HIRAGANA`/`KATAKANA` from `data.js` |
| `initVocabularySystem()` | showPage('vocabulary') | Vocabulary | All `#vocab-*` elements |
| `initMateriPage()` | showPage('materi') | Materi | `LESSON_DETAIL_DATA` from `materi.js` |
| `showGameMenu()` | showPage('games') | Games | `#game-menu`, `#game-screen` |
| `initMonsterLobby()` | showPage('monster') | Monster | All `#ms-*` elements |
| `startGame(name)` | game card click | Games | Writes into `#game-screen` |
| `updateProgressBars()` | showPage('home'), import | Home | `#*-progress-text/bar` (null-guarded) |

### onclick Functions Called From HTML (must be global)

```
showPage, speakJapanese, filterKanaCategory, filterKanaGroup,
openModal, closeModal, markLearned, setMode, toggleRomajiVisibility,
handleKanaBack, handleVocabBack, handleMateriBack, handleGamesBack,
switchVocabMode, handleVocabSearch, clearVocabSearch, selectVocabCategory,
flipFlashcard, prevFlashcard, nextFlashcard, playFlashcardAudio,
markFlashcardMastered, markFlashcardReview, continueFlashcardNextRound,
restartCurrentFlashcardDeck, changeFlashcardDeck, changeFlashcardBatch,
retryMissedVocabQuiz, retryCurrentVocabQuiz, backToVocabLobby,
startGame, startKanaBlast, startFlashCard, startSpeedQuiz, startWordBuilder,
startSushiConveyor, startKarakuriKotodama, startMemoryMatch,
exitMonsterGame, toggleMonsterPause, toggleMonsterSound, toggleMonsterHint,
setMonsterMode, setMonsterSpeed, startMonsterGame, restartMonsterGame,
pressVirtualKey, clearMonsterInput,
filterGameCards, closeLessonToCatalog, openLesson, setLessonStep,
finishCurrentLesson, toggleHurufExamples, toggleFurigana,
filterSentenceScript, highlightWordInSentence, checkMiniChallenge,
handleQuestOptionClick, playChokaiAudio,
exportSaveData, triggerImportSave, handleImportSave, resetAllProgress,
showCustomConfirm, addScore, updateScoreDisplay, updateProgressBars,
loadState, saveState, flipDailyWordCard, shuffleDailyWord,
speakCurrentDailyWord, speakCurrentDailyExample, quitVocabQuiz
```

## 3. Risiko Pemecahan

### TINGGI
1. **`showPage()` dipanggil dari mana-mana** — Footer links, nav buttons, hero cards, module list, back buttons, game cards. Multi-page harus mengganti semua `showPage('x')` dengan `href="/x"` atau `window.location`.
2. **Global state** — `state` object shared across all pages. Multi-page = setiap halaman load ulang. State harus via `localStorage`/`sessionStorage` (sudah dilakukan via `MASTER_SAVE_KEY`).
3. **Modals** — `#char-modal` dan `#custom-confirm-modal` harus ada di setiap halaman yang membutuhkan.

### SEDANG
4. **JS file besar** — `app.js` 7726 baris. Semua fungsi untuk semua halaman. Memecah berisiko missing dependency. Strategi: **tetap load `app.js` utuh di semua halaman**, null-guard elemen per halaman.
5. **Inline styles** — Banyak `style="..."` di markup vocabulary dan materi. Harus dipindahkan ke CSS agar konsisten.
6. **Game screen render** — Games menulis innerHTML ke `#game-screen`. Harus tetap di halaman games.

### RENDAH
7. **Duplikasi file root** — `index.html`, `css/`, `js/` di root. Instruksi: jangan hapus, jangan edit, hanya laporkan.
8. **Sakura disabled** — `createSakura()` langsung return. Aman.

## 4. Strategi Pemecahan

### A. Layout Blade Shared
```
resources/views/
  layouts/
    app.blade.php          ← <html>, <head>, CSS, header, bottom-nav, modals, scripts
  partials/
    head.blade.php         ← Meta tags, CSS links, fonts
    header.blade.php       ← <nav#navbar> dengan nav-links
    bottom-nav.blade.php   ← Bottom nav mobile
    footer.blade.php       ← Site footer (only included on home)
    modals.blade.php       ← char-modal, custom-confirm-modal
  pages/
    home.blade.php
    hiragana.blade.php
    katakana.blade.php
    vocabulary.blade.php
    materi.blade.php
    games.blade.php
    monster.blade.php
  legacy/
    app.blade.php          ← SPA lama, served at /legacy
```

### B. JS Strategy
- **Tidak memecah `app.js`** di fase awal. Semua halaman load `data.js` + `app.js` + `materi.js` + `auth.js`.
- `showPage()` dimodifikasi: jika `#page-X` tidak ada di DOM, redirect ke `/X`.
- Fungsi init per halaman dipanggil saat `DOMContentLoaded` berdasarkan `body.dataset.page`.
- Null-guards sudah ada untuk banyak `getElementById` calls.

### C. Navigation
- `showPage('x')` → diganti `window.location.href = '/x'` di multi-page, ATAU tetap `showPage()` yang cek keberadaan target element.
- Nav buttons: `onclick="showPage('x')"` → `href="/x"` dengan `<a>` tag.
- Bottom nav: same approach.
- Footer links: same.

### D. Route Table

| URL | Name | View | JS Init |
|---|---|---|---|
| `/` | `home` | `pages.home` | `updateProgressBars()`, `initDailyWordCard()` |
| `/hiragana` | `hiragana` | `pages.hiragana` | `renderCharGrid('hiragana')` |
| `/katakana` | `katakana` | `pages.katakana` | `renderCharGrid('katakana')` |
| `/kosakata` | `vocabulary` | `pages.vocabulary` | `initVocabularySystem()` |
| `/materi` | `materi` | `pages.materi` | `initMateriPage()` |
| `/games` | `games` | `pages.games` | `showGameMenu()` |
| `/games/sky-attack` | `monster` | `pages.monster` | `initMonsterLobby()` |
| `/guru` | `guru.dashboard` | `guru.dashboard` | (existing) |
| `/legacy` | `legacy` | `legacy.app` | (SPA) |

### E. Navigation Config
```php
// config/navigation.php
return [
    ['name' => 'home', 'label' => 'Beranda', 'route' => 'home', 'icon' => 'home'],
    ['name' => 'materi', 'label' => 'Materi', 'route' => 'materi', 'icon' => 'book'],
    ['name' => 'hiragana', 'label' => 'Hiragana', 'route' => 'hiragana', 'kana' => 'あ'],
    ['name' => 'katakana', 'label' => 'Katakana', 'route' => 'katakana', 'kana' => 'ア'],
    ['name' => 'games', 'label' => 'Mini Games', 'route' => 'games', 'icon' => 'gamepad'],
];
```
