# Catatan Arsitektur & Baseline Redesign Aksara (Hiragana & Katakana)

## 1. File Terkait (Blade, CSS, JS)
- **Blade View**:
  - `resources/views/pages/hiragana.blade.php` & `resources/views/pages/katakana.blade.php` (keduanya memanggil satu partial `partials.kana-page`).
  - `resources/views/partials/kana-page.blade.php`: Komponen partial bersama dengan parameter `$type`, `$title`, `$glyph`, `$subtitle`.
- **CSS**:
  - `public/css/shell.css` & `css/shell.css`: Layout `.kana-section-panel`, `.gojuon-table-wrap`, `.gojuon-row`, `.char-card`, serta styling bottom action bar dan sheet.
- **JS**:
  - `public/js/data.js` & `js/data.js`: Definisi data `HIRAGANA` (104 huruf) dan `KATAKANA` (104 huruf).
  - `public/js/app.js` & `js/app.js`: Logika `renderCharGrid`, `toggleRomajiVisibility`, `handleKanaCellClick`, `startQuiz`, `renderQuizQuestion`, `answerQuiz`, `renderQuizResult`.

## 2. Parameter Mesin Kuis Saat Ini
- **Cakupan Aksara**:
  - Terdapat 4 kategori pada dataset: `Dasar` (46 huruf), `Tenten` (20 huruf), `Maru` (5 huruf), `Gabungan` (33 huruf).
- **Jenis Soal**:
  - **HANYA 1 jenis soal yang didukung oleh mesin kuis saat ini**: `Kana → Romaji`. Soal menampilkan aksara besar dan tombol audio, pilihan jawaban berupa 4 tombol teks romaji. Tidak ada mesin lain (seperti Romaji → Kana atau Dengar → Kana) yang terimplementasi di kode kuis aksara saat ini.
- **Jumlah Soal**:
  - Sebelumnya hardcoded 15 soal (`shuffled.slice(0, 15)`). Sheet latihan akan mendukung opsi: `10`, `20`, atau `Semua`.

## 3. Kunci Penyimpanan & State
- **Romaji Switch**: Disimpan ke `localStorage.getItem('sijapanese_romaji_visibility')`.
- **Progres Hafalan**: `state.learnedHiragana` dan `state.learnedKatakana` (tersimpan di `localStorage` via `saveState()`).
- **Laporan Evaluasi**: Tersimpan di `localStorage` dengan kunci `sijapanese_student_assessments` dan dikirim via `recordStudentEvaluation()`.
- **Konfigurasi Sheet Latihan**: Kunci baru `sijapanese_kana_quiz_config_hiragana` dan `sijapanese_kana_quiz_config_katakana`.

## 4. Fungsi Audio
- `speakJapanese(char)`: Memutar pelafalan native melalui endpoint `/api/tts?text=...`, dengan fallback ke `window.speechSynthesis`.

## 5. Metrik Baseline (Sebelum Redesign)
- **Posisi Y Baris Pertama (First Row Y)**:
  - 360px: `547px`
  - 390px: `547px`
- **Slot Sel & Huruf per Kategori**:
  - Dasar: 55 sel (46 huruf valid + 9 sel kosong)
  - Tenten: 20 sel (20 huruf valid)
  - Maru: 5 sel (5 huruf valid)
  - Gabungan: 33 sel (33 huruf valid)
  - Total: 113 sel grid (104 huruf aktif)
- **Target Redesign**:
  - Tinggi area di atas tabel (Y baris pertama) turun >= 35% (dari 547px menjadi <= 355px).
  - Screenshot tersimpan di `docs/aksara/mobile-before/` (`hiragana-360.png`, `hiragana-390.png`, `katakana-360.png`, `katakana-390.png`).
