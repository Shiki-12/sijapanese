# SIJapanese — Multi-Page Refactor Plan

## Strategi Utama

Pecah SPA `app.blade.php` jadi halaman Blade terpisah yang berbagi layout, header, bottom-nav, modals, dan semua JS/CSS. Setiap halaman punya URL sendiri.

## Route Table

| URL | Name | Controller/Closure | View | JS Init |
|---|---|---|---|---|
| `/` | `home` | Closure (query levels, lessons) | `pages.home` | `initHomePage()` |
| `/hiragana` | `hiragana` | Closure | `pages.hiragana` | `renderCharGrid('hiragana')` |
| `/katakana` | `katakana` | Closure | `pages.katakana` | `renderCharGrid('katakana')` |
| `/kosakata` | `vocabulary` | Closure | `pages.vocabulary` | `initVocabularySystem()` |
| `/materi` | `materi` | Closure (query levels, lessons) | `pages.materi` | `initMateriPage()` |
| `/games` | `games` | Closure | `pages.games` | `showGameMenu()` |
| `/games/sky-attack` | `monster` | Closure | `pages.monster` | `initMonsterLobby()` |
| `/legacy` | `legacy` | Closure | `legacy.app` | SPA utuh |
| `/guru` | `guru.dashboard` | GuruMasterController | `guru.dashboard` | (existing) |

## View Structure

```
resources/views/
  layouts/app.blade.php
  partials/
    head.blade.php
    header.blade.php
    bottom-nav.blade.php
    footer.blade.php
    modals.blade.php
  pages/
    home.blade.php
    hiragana.blade.php
    katakana.blade.php
    vocabulary.blade.php
    materi.blade.php
    games.blade.php
    monster.blade.php
  legacy/app.blade.php
```

## JS Strategy

- Load semua JS (`data.js`, `app.js`, `materi.js`, `auth.js`) di setiap halaman.
- `showPage()` dimodifikasi: cek `#page-X` ada di DOM, jika tidak ada redirect ke URL.
- Tiap halaman punya `<body data-page="hiragana">`, JS init fungsi yang sesuai saat `DOMContentLoaded`.
- Fungsi yang mereferensi elemen halaman lain sudah null-guarded.

## CSS Strategy

- Semua CSS dimuat di semua halaman (file kecil, total <100KB).
- Tidak ada perubahan CSS di fase ini.

## Navigation Config

`config/navigation.php` mendefinisikan menu items. Layout render dari config ini. Active state via `request()->routeIs()`.

## Fase Implementasi

1. Fase 3: Layout + partials + config + legacy route
2. Fase 4: Pilot — Hiragana
3. Fase 5: Katakana, Kosakata, Materi, Games, Monster
4. Fase 6: (Guru sudah terpisah, verifikasi saja)
5. Fase 7: Home
6. Fase 8: Smoke test + responsive check
