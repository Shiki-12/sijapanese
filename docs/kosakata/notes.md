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
  - Flashcard: target batch `15`, `30`, `45`, `60`, `all`.
  - Kuis Evaluasi: target soal `10`, `15`, `30`, `45`, `60`, `all`.

## Metrik Baseline Sebelum Redesign (Viewport 390px)
- **Tinggi Dokumen Total**: 63.359 px (menghasilkan 206 kartu raksasa bertumpuk vertikal).
- **Jumlah Elemen DOM**: 5.325 node DOM.
- **Tinggi Rata-rata per Kartu Kata**: 293,15 px - 312,85 px.
- **Masalah Utama**: Kolom pencarian dan chip kategori bergeser ke kanan (tidak konsisten margin 20px), tata letak kartu terlalu tebal dan berat untuk mobile, tab segmented Kamus/Flashcard/Kuis memecah navigasi.

## Target Redesign
1. Tinggi baris ringkas: minimum 60px (`grid 1fr 1fr 44px`).
2. Tab "Semua": Ringkasan akordion per kategori (hanya 9 baris kategori terlipat) sehingga total tinggi halaman awal <= 1,5x tinggi layar (~1.200px) dan DOM drop drastis.
3. Detail kata dibuka melalui modal bottom sheet (`<dialog>`).
4. Latihan dipicu dari bar aksi sticky 72px di atas bottom nav -> Sheet pengaturan latihan -> Flashcard / Kuis layar penuh.
