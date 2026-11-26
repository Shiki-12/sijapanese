# Inventarisasi Komponen Navigasi (Baseline Fase 0)

Dokumen pemetaan seluruh lokasi definisi, markup, style, dan script navigasi di repositori SIJapanese.

## 1. Konfigurasi Terpusat
- `config/navigation.php`: Array PHP item navigasi berisi key `name`, `label`, `short_label`, `route`, `icon`, `kana`, dan flag `bottom_nav`.

## 2. Blade Partials & Views
- `resources/views/partials/bottom-nav.blade.php`: Komponen partial mobile bottom navigation (`<nav class="mobile-bottom-nav" id="bottom-nav">`), me-looping `config('navigation')` dan memeriksa rute aktif.
- `resources/views/partials/header.blade.php`: Komponen partial desktop navbar (`<nav class="navbar" id="navbar">`), memuat logo SIJapanese (`.nav-logo`) dan tautan horizontal (`.nav-links` -> `.nav-btn`).
- `resources/views/layouts/app.blade.php`: Master layout aplikasi yang meng-include `partials.header` dan `partials.bottom-nav`.
- `resources/views/app.blade.php` & `index.html`: Template single-page / portabel yang memiliki markup navigasi serupa.

## 3. Stylesheet (CSS)
- `public/css/shell.css` & `css/shell.css`: Kontainer `#bottom-nav.mobile-bottom-nav`, item `.mob-nav-btn`, ikon SVG, dan `.kana-badge`.
- `public/css/mobile_vibrant.css` & `css/mobile_vibrant.css`: Aturan visual bottom nav mobile, efek tap pseudo-element `::before`/`::after`, per-page color hooks, padding bottom `#app`.
- `public/css/style.css` & `css/style.css`: Navigasi desktop `.navbar`, `.nav-links`, `.nav-btn`, serta aturan legacy mobile bottom nav.
- `public/css/visual_overhaul_v2.css` & `css/visual_overhaul_v2.css`: Layer override modern untuk `.mob-nav-btn`, `.kana-badge`, dan label text.

## 4. Javascript (JS)
- `public/js/app.js` & `js/app.js`: Fungsi navigasi `showPage(page)` (baris 686–700) yang mengatur class `.active` dan atribut `aria-current` pada `.nav-btn` dan `.mob-nav-btn`.
