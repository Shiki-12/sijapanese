# Dokumentasi Analisis & Baseline Halaman Kosakata

## Arsitektur & Sumber Data
- **View**: `resources/views/pages/vocabulary.blade.php` (disajikan via `PageController::kosakata()`, URL `/kosakata`).
- **Data Sumber**: `public/js/data.js` (`const VOCABULARY`).
- **Total Kata**: 206 kata (9 kategori):
  - `greetings`: 24 kata (Salam & Sapaan)
  - `questions`: 19 kata (Kata Tanya)
  - `food`: 29 kata (Makanan & Minuman)
  - `verbs`: 24 kata (Kata Kerja Harian)
  - `adjectives`: 27 kata (Kata Sifat)
  - `school`: 18 kata (Sekolah & Benda Kelas)
  - `numbers_time`: 30 kata (Angka & Waktu)
  - `family`: 14 kata (Keluarga)
  - `places`: 21 kata (Tempat & Transportasi)
- **Kunci Penyimpanan Status "Dikuasai"**: `state.learnedVocab` (diserialisasi ke `localStorage` melalui `sijapanese_state.learnedVocab` dan `saveState()`).
- **Fungsi Audio**: `speakJapanese(text)` (TTS audio native dengan fallback Web Speech API synthesis).
- **Mesin Belajar**:
  - Flashcard: target batch `10`, `15`, `30`, `all`.
  - Kuis Evaluasi: target soal `10`, `15`, `30`, `all`.

## Metrik Baseline Sebelum Redesign (Viewport 390px)
- **Tinggi Dokumen Total**: 63.359 px (menghasilkan 206 kartu raksasa bertumpuk vertikal).
- **Jumlah Elemen DOM**: 5.325 node DOM.
- **Tinggi Rata-rata per Kartu Kata**: 293,15 px - 312,85 px.
- **Masalah Utama**: Kolom pencarian dan chip kategori bergeser ke kanan (tidak konsisten margin 20px), tata letak kartu terlalu tebal dan berat untuk mobile, tab segmented Kamus/Flashcard/Kuis memecah navigasi.

## Metrik Sesudah Redesign (Fase 4 - Viewport 390px)
- **Tinggi Dokumen Total (Tab Semua)**: 1.139 px (Reduksi **98,2%**, dari 63.359 px).
- **Jumlah Elemen DOM**: 2.474 node DOM (Reduksi drastis dari 5.325 node).
- **Tinggi Baris Ringkas**: 60 px (`grid 1fr 1fr 44px`, reduksi dari ~293 px per kartu).
- **Horizontal Overflow**: 0 px (Tidak ada scroll horizontal pada 320px, 360px, 390px, 768px, 1280px).
- **Console Errors**: 0 error pada seluruh pengujian.

## Ringkasan Perubahan Arsitektur & UI
1. **Header & Kontrol Terpadu**:
   - Margin horizontal konsisten 20px di semua elemen (selaras dengan halaman Aksara).
   - Judul serif "Kosakata" + `ことば` dan keterangan "206 kata · ketuk untuk detail".
   - Switch Romaji mungil di kanan atas (status disimpan di `localStorage`).
   - Bar pencarian 44px dengan font 16px (mencegah auto-zoom iOS), ikon cari dan tombol reset (x) di dalam input.
2. **Tab Kategori & Akordion Ringkas**:
   - Tab kategori scroll horizontal bergaris bawah cinnabar 2px.
   - Tab "Semua": Ringkasan akordion 9 baris kategori terlipat, ekspansi in-place (1 kategori terbuka per waktu).
   - Tab Kategori Tunggal: Baris ringkas 3-kolom (Jepang + Romaji, Arti + status kuasai, tombol audio 44px) dengan pemisah garis tipis 1px.
3. **Detail Bottom Sheet (`<dialog>`)**:
   - Mengetuk baris membuka bottom sheet modal dengan backdrop semi-transparan polos tanpa filter blur.
   - Menampilkan karakter kanji/kana ukuran besar (48px), romaji, arti tebal, kotak kalimat contoh, tombol dengar audio pelafalan, tombol aksi "Sudah dikuasai" (tersimpan langsung ke `state.learnedVocab`), dan navigasi Sebelumnya/Berikutnya dengan indikator nomor kata.
4. **Latihan Layar Penuh (Flashcard & Kuis)**:
   - Bar aksi lengket (sticky) 72px di atas bottom nav menampilkan ringkasan kata dan tombol "Mulai Latihan".
   - Modal bottom sheet konfigurasi memilih mode (Flashcard / Kuis), cakupan kata (Kategori Ini / Semua / Belum Dikuasai), dan jumlah kata (10, 15, 30, Semua).
   - Layar penuh menyembunyikan header dan bottom nav, menyajikan kartu prompt besar dengan target sentuh jempol (>= 56px) dan konfirmasi keluar aman.
