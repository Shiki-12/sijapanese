# SIJapanese — Multi-Page Parity Checklist

Baseline dari SPA `app.blade.php` pada commit `18c9657` (branch `refactor/multi-page`).

## Halaman SPA & Elemen Kunci

| Halaman | ID | Fitur Interaktif | Elemen yang Harus Ada |
|---|---|---|---|
| Home | `page-home` | Hero 2 cards (Mulai Belajar, Mini Games), modul flat list (4 row), kana link chips (3), footer 4-kolom, sakura (disabled) | `.hero`, `.features-section`, `.site-footer` |
| Hiragana | `page-hiragana` | Grid 104+ kartu kana (render JS), filter kategori/grup, toggle romaji, mode belajar/kuis, modal karakter, audio | `hiragana-learn-mode`, `hiragana-quiz-mode`, `hiragana-quiz-wrap` |
| Katakana | `page-katakana` | Identik hiragana tapi data KATAKANA | `katakana-learn-mode`, `katakana-quiz-mode`, `katakana-quiz-wrap` |
| Kosakata | `page-vocabulary` | 3 mode (kamus/flashcard/kuis), search, kategori filter, 200+ vocab cards, flashcard flip, kuis MCQ, checkpoint/completion | `vocab-view-explore`, `vocab-view-flashcard`, `vocab-view-quiz`, `vocab-grid` |
| Materi | `page-materi` | Catalog view (level pills, lesson list), Detail view (7-step stepper: ringkasan, komik 4-panel SVG, huruf, kalimat bedah, romaji, quest kuis, selesai) | `materi-catalog-view`, `materi-lesson-view`, `materi-lesson-items` |
| Games | `page-games` | 6 game cards (Kana Blast, Sky Atk, Flash Card, Karakuri, Speed Quiz, Word Builder), filter aksi/kuis | `game-menu`, `game-screen` |
| Monster (Sky Atk) | `page-monster` | Lobby settings, game arena canvas-like, keyboard virtual, wave system, combo, HUD | `ms-lobby`, `ms-arena`, `ms-input-box` |

## Navigasi

- **Top navbar**: logo + 6 nav-btn (home, materi, hiragana, katakana, vocabulary, games) + user widget
- **Bottom nav mobile**: 5 mob-nav-btn (home, materi, hiragana, katakana, games) — `vocabulary` tidak ada di bottom nav
- **Footer**: hanya tampil di home
- **Back buttons**: tiap halaman punya tombol kembali khusus

## Modal & Overlay Global

| ID | Fungsi |
|---|---|
| `char-modal` | Detail karakter kana (char, romaji, contoh, tips, audio, mark learned) |
| `custom-confirm-modal` | Konfirmasi kustom (mengganti alert/confirm browser) |

## JS Files & Urutan Load

1. `data.js` — HIRAGANA, KATAKANA arrays
2. `app.js` — Semua logika SPA (7726 baris): state, nav, audio, kana grid, vocab, flashcard, games, monster
3. `materi.js` — LESSON_DETAIL_DATA, lesson rendering, quest handling
4. `auth.js` — Login/register modals, user widget, profile

## CSS Files

1. `style.css` — Base: semua komponen, desktop layout
2. `materi.css` — Lesson/quest/comic
3. `auth.css` — Login/register forms
4. `mobile_vibrant.css` — Mobile responsive, bottom-nav, touch
5. `visual_overhaul_v2.css` — Design overhaul (flat beranda, kana grid fix)

## Data Sources

- JS arrays: `HIRAGANA` (104), `KATAKANA` (104) di `data.js`
- JS object: `LESSON_DETAIL_DATA` (16 lessons) di `materi.js`
- JS array: `VOCAB_DATA` (~206 kata) di `app.js`
- API: `/api/materi/levels`, `/api/materi/lessons/{code}`, `/api/materi/quests/{id}`
- API: `/api/auth/status`, `/api/auth/score`, `/api/auth/assessment`
- API: `/api/minigames/config`
- API: `/api/tts?q=...`
- Blade: `$levels`, `$lessons` passed from route closure

## Parity Verification Targets

Setiap halaman multi-page harus memenuhi:

- [ ] HTTP 200, konten tidak kosong
- [ ] 0 console error
- [ ] Tidak ada horizontal scroll di 320/360/390/768/1280px
- [ ] Bottom nav 5 tab, tab aktif sesuai halaman
- [ ] Touch target minimum 44px
- [ ] Semua fitur interaktif berfungsi (audio, filter, mode switch, quiz, game)
- [ ] Jumlah elemen cocok dengan baseline (kana cards, vocab items, game cards, lessons)
- [ ] Refresh halaman mengembalikan ke halaman yang benar (bukan home)
- [ ] Back button browser berfungsi
