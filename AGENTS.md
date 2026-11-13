# AGENTS.md

Guidance for coding agents operating in the **SIJapanese** repository (interactive Japanese language learning platform).

## Commands

- **Dev server (Laravel)**: `php artisan serve` (serves at `http://localhost:8000`)
- **Database setup / reset**: `php artisan migrate --seed` (defaults to SQLite at `database/database.sqlite` per `.env.example`)
- **Format / Lint (PHP)**: `php vendor/bin/pint --dirty --format agent` (always run before finalizing PHP changes)
- **Tests**:
  - Run all: `php artisan test --compact`
  - Run single file: `php artisan test --compact tests/Feature/ExampleTest.php`
  - Filter single test: `php artisan test --compact --filter=testName`
  - *Note*: `phpunit/phpunit` v10 is installed in `vendor/bin/phpunit`, but `tests/` and `phpunit.xml` are not currently present in the repo; add them if writing new PHPUnit tests.
- **Frontend assets**: No Node/Vite build step (`package.json` is absent). CSS and JS in `public/css/` and `public/js/` are vanilla assets served directly.

## Architecture Overview

SIJapanese is a **Laravel 10 (PHP 8.2)** application with a **vanilla HTML/CSS/ES6+ JS** frontend, supporting two deployment modes:

1. **Fullstack Laravel mode**: `routes/web.php` serves Blade views (`resources/views/app.blade.php`, `auth/`, `guru/dashboard.blade.php`) and JSON endpoints.
2. **Portable static mode**: Root `index.html`, `login.html`, `register.html`, `guru.html` with root `css/`, `js/`, `img/` can be served directly via XAMPP Apache. When editing shared frontend assets, check whether both `public/` and root copies need updating.

### Key Directories & Files

- **Controllers (`app/Http/Controllers/`)**:
  - `AuthController`: Session/API auth, profile/avatar updates, score & assessment submission.
  - `MateriApiController`: Public API for active `MateriLevel`, published `MateriLesson`, and `LessonQuest`.
  - `GuruMasterController`: Teacher dashboard (`/guru`) CRUD for levels, lessons, quests, and minigame questions/settings.
- **Models (`app/Models/`)**:
  - `User` (`role`: `'guru'` | `'siswa'`, `isGuru()`, `isSiswa()`, `completed_lessons` array cast, `score`)
  - `MateriLevel`, `MateriLesson`, `LessonQuest`
  - `MinigameConfig`, `MinigameQuestion`, `StudentAssessment`
- **Routing (`routes/web.php`, `routes/api.php`)**:
  - Auth & student APIs: `/api/auth/*`, `/api/materi/*`, `/api/minigames/*`, `/api/tts` (proxies Japanese TTS and caches `.mp3` in `storage/app/tts_cache/`).
  - Teacher routes: `/guru/*` grouped under `web` middleware with an inline `auth()->user()->isGuru()` check.
- **Frontend (`public/js/`, `public/css/`, `resources/views/`)**:
  - JS modules: `app.js`, `auth.js`, `data.js`, `materi.js`.
  - Styles: `style.css`, `auth.css`, `materi.css`, `mobile_vibrant.css`.
  - Graphics: Static SVGs in `public/img/` (avatars, situational comic panels).

## Code Style & Conventions

- **PHP 8.2 / Laravel 10** (from `GEMINI.md`):
  - Always use curly braces `{}` for control structures, even single-line ones.
  - Use explicit return type declarations and parameter type hints on all methods/functions.
  - Use PHP 8 constructor property promotion; avoid empty zero-arg constructors unless private.
  - Prefer PHPDoc blocks over inline comments; use `TitleCase` for Enum keys.
  - Use `Model::query()` and Eloquent relationships instead of `DB::`; eager-load to prevent N+1 queries.
  - Use Form Requests for validation, named `route()` helpers for URLs, `config()` instead of `env()`, and `protected $casts = []` (Laravel 10 syntax).
  - Scaffold new files with `php artisan make:<type> --no-interaction`. Write PHPUnit tests (not Pest).

## Repository Rules (`GEMINI.md`)

- **Git workflow for fixes & features**:
  1. Create a new branch (`fix/<name>` or `feat/<name>`).
  2. Implement and verify changes without errors.
  3. Commit with a clear message and push immediately: `git push -u origin <branch>`.
  4. Provide a direct GitHub Pull Request link in the final response.
- Do not change dependencies or create extra documentation files unless explicitly requested.

## UI & Visual Design Rules (Anti-AI Slop)

When creating or modifying frontend HTML/CSS/JS views (`resources/views/`, `public/css/`, `public/js/`), strictly avoid generic "AI-generated" UI clichés:

- **No Left Border Callouts**: Never use thick colored left borders (`border-left: 4px solid ...`) on quote boxes, example sentences, or cards. Use clean, uniform 1px borders or subtle background elevation instead.
- **No Neon or High-Saturation Accents**: Avoid neon orange, bright amber, or overly saturated accent text (e.g., on romaji or subtitles). Use a restrained, mature, high-contrast color palette (neutral slate/charcoal for primary text, muted gray or soft indigo/teal for secondary labels).
- **No Emojis or Childish Elements**: Never insert Unicode emojis (`🎉`, `🔥`, `✨`, `📚`, etc.) anywhere in UI copy, headings, buttons, alerts, or code comments. Keep the visual tone clean, modern, and suited for adult/academic learners rather than childish or overly playful.
- **Typography & Spacing**: Rely on clean typographic hierarchy (font size, weight, and spacing) instead of decorative badges, excessive drop shadows, or loud pill tags (`#3`, bright yellow `N5` badges). Keep card layouts minimal, flat, and structured.

