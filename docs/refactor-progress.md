# Refactor Progress — SIJapanese Multi-Page

Branch: `refactor/multi-page`

## Status Keseluruhan

| Fase | Deskripsi | Status | Commit |
|------|-----------|--------|--------|
| 0 | Git setup, snapshot, branch | ✅ Done | `18c9657` |
| 1 | Analisis arsitektur SPA | ✅ Done | `d4e3e46` |
| 2 | Rencana multi-page | ✅ Done | `d4e3e46` |
| 3 | Layout foundation, partials, page views, legacy | ✅ Done | `d4e3e46` |
| 4 | Verifikasi pilot: hiragana + semua halaman | ✅ Done | `d4e3e46` |
| 5 | Verifikasi semua halaman (kosakata, materi, games, monster) | ✅ Done | `d4e3e46` |
| 6 | Guru dashboard (sudah punya route sendiri) | ✅ Existing | — |
| 7 | Home verification | ✅ Done | `d4e3e46` |
| 8 | Responsive verification + final report | ✅ Done | `4346007` |

## Route Table

| URL | Route Name | View | Status |
|-----|-----------|------|--------|
| `/` | `home` | `pages.home` | ✅ 200 |
| `/hiragana` | `hiragana` | `pages.hiragana` | ✅ 200 |
| `/katakana` | `katakana` | `pages.katakana` | ✅ 200 |
| `/kosakata` | `vocabulary` | `pages.vocabulary` | ✅ 200 |
| `/materi` | `materi` | `pages.materi` | ✅ 200 |
| `/games` | `games` | `pages.games` | ✅ 200 |
| `/games/sky-attack` | `monster` | `pages.monster` | ✅ 200 |
| `/legacy` | `legacy` | `legacy.app` | ✅ 200 (193KB SPA) |
| `/guru` | `guru.dashboard` | `guru/dashboard` | ✅ Existing |
| `/login` | `login` | `auth/login` | ✅ Existing |
| `/register` | `register` | `auth/register` | ✅ Existing |

## Parity Check (Fase 4–5)

Dilakukan via `Invoke-WebRequest` + pattern matching. Semua 8 URL pass:

| URL | IDs/Patterns Dicek | Hasil |
|-----|--------------------|-------|
| `/` | page-home, Mulai Belajar, Mini Games, bottom-nav | ✅ PASS |
| `/hiragana` | page-hiragana, hiragana-romaji-toggle, hiragana-mode-quiz, bottom-nav | ✅ PASS |
| `/katakana` | page-katakana, katakana-romaji-toggle, katakana-mode-quiz, bottom-nav | ✅ PASS |
| `/kosakata` | page-vocabulary, vocab-explore, vocab-flashcard, vocab-quiz | ✅ PASS |
| `/materi` | page-materi, materi-catalog, bottom-nav | ✅ PASS |
| `/games` | page-games, game-screen, kana-blast | ✅ PASS |
| `/games/sky-attack` | page-monster, ms-lobby, ms-input, ms-arena | ✅ PASS |
| `/legacy` | page-home, page-hiragana, page-monster (SPA multi-page) | ✅ PASS |

## Arsitektur

### File Structure
```
resources/views/
├── layouts/
│   └── app.blade.php          # Master layout (head, header, footer, bottom-nav, modals, scripts)
├── partials/
│   ├── head.blade.php          # Meta, fonts, CSS links (?v=7)
│   ├── header.blade.php        # Navbar desktop
│   ├── bottom-nav.blade.php    # 5-tab mobile bottom nav (home, materi, hiragana, katakana, games)
│   ├── footer.blade.php        # 4-column site footer
│   └── modals.blade.php        # char-modal, confirm-modal, toast, save-input
├── pages/
│   ├── home.blade.php           # /
│   ├── hiragana.blade.php       # /hiragana
│   ├── katakana.blade.php       # /katakana
│   ├── vocabulary.blade.php     # /kosakata
│   ├── materi.blade.php         # /materi
│   ├── games.blade.php          # /games
│   └── monster.blade.php        # /games/sky-attack
├── legacy/
│   └── app.blade.php           # /legacy (SPA rollback)
├── app.blade.php                # SPA asli (tidak dihapus)
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
└── guru/
    └── dashboard.blade.php
```

### JS Strategy

`showPage()` di `public/js/app.js` dimodifikasi: jika `#page-X` tidak ada di DOM (karena halaman berbeda), redirect via `window.location.href` ke URL yang sesuai:

```javascript
const pageUrls = {
  home: '/', materi: '/materi', hiragana: '/hiragana',
  katakana: '/katakana', vocabulary: '/kosakata',
  games: '/games', monster: '/games/sky-attack'
};
```

Init per-halaman lewat `DOMContentLoaded` di layout, berdasarkan `body.data-page`.

### Config
- `config/navigation.php` — 6 nav items dengan route names, icons, bottom_nav flags

## Sisa Pekerjaan

- **Fase 8**: Responsive check 320/390/768/1280px via kode (browser tidak tersedia via remote debugging)
- **Cleanup**: Hapus root `index.html` duplikat jika user setuju
- **Final report**: Tabel route, semua commit hash, parity checklist

## Catatan Regresi

- Jangan hapus ID/class yang dipakai JS. Hiragana/katakana grid dirender dinamis via `renderCharGrid()` — tidak ada markup statis, normal.
- `vocabulary.blade.php` dan `materi.blade.php` diekstrak dari SPA; masih mengandung beberapa `onclick="showPage('x')"` yang akan redirect via patch showPage().
