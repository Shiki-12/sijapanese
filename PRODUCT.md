# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
Siswa pemula dan menengah bahasa Jepang (fokus JLPT N5 / Hiragana, Katakana, Kosakata, Tata Bahasa) serta Guru bahasa Jepang yang mengelola materi, penilaian kuis, dan rapor nilai siswa.

## Product Purpose
Platform pembelajaran bahasa Jepang mandiri yang interaktif, tenang (cognitive calm), terstruktur, dan bebas distorsi (bebas AI slop). Menjadikan proses belajar aksara dan percakapan efektif melalui visual bersih, audio jernih, dan latihan gamifikasi edukatif.

## Positioning
Bukan kursus membosankan dan bukan platform gamifikasi anak-anak yang bising. SIJapanese memadukan estetika editorial Jepang modern (kertas washi alami, tinta sumi, aksen cinnabar/torii) dengan sistem pembelajaran terstruktur yang profesional dan ramah dewasa/akademik.

## Operating Context
- Halaman Publik/Landing Page (`index.html` / `app.blade.php`): Pengenalan platform, akses cepat ke modul, aksara, kosakata, dan mini game.
- Halaman Belajar (`materi`, `hiragana`, `katakana`, `vocabulary`): Fokus baca, kartu flash interaktif, audio penutur asli, dan kuis pemahaman.
- Dashboard Guru & Evaluasi (`guru.html` / `dashboard.blade.php`): Pemantauan skor siswa, input materi pelajaran, dan administrasi kuis.

## Capabilities and Constraints
- Stack: Laravel 10 (PHP 8.2) + Vanilla HTML/CSS/ES6+ JS (tanpa build step bundler, tanpa React/Vue).
- Tidak ada perubahan pada backend/API/database/controller.
- Konten teks Jepang harus menggunakan atribut `lang="ja"` dan tipografi Jepang yang terbaca jelas (`Klee One`, `Shippori Mincho`, font sistem Jepang sans-serif).
- Desain wajib memenuhi Web Interface Guidelines: kontras rasio minimal 4.5:1, semantik HTML, navigasi keyboard lengkap, target sentuh minimal 44x44px.

## Brand Commitments
- Nama: **SIJapanese**
- Warna utama: Kertas Washi Alami (`#FAF4EE`), Teks Arang Sumi (`#2B211E`), Aksen Merah Cinnabar/Torii (`#B33E2B`), Indigo Tenang (`#2F5270`), Sage Lembut (`#2E6F51`).
- Suasana: Minimalis, tertata, dewasa, menghargai tipografi dan ruang kosong (ma / 間).
- Dilarang keras: Emojis berlebihan, efek bounce yang norak, borders tebal sisi kiri ala AI-slop, partikel animasi bergerak tanpa henti.

## Evidence on Hand
- Kurikulum 16 modul tata bahasa dan budaya.
- 104 aksara Hiragana & 104 aksara Katakana dengan audio pelafalan.
- 200+ kosakata esensial JLPT N5 dengan flashcard dan kuis.
- Mini game refleks membaca: Kana Blast & Sky Atk Defense.

## Product Principles
1. **Restraint Over Decoration**: Setiap elemen visual harus memiliki fungsi pembelajaran.
2. **Accessible by Default**: Aksesibilitas tingkat tinggi untuk keyboard, kontras teks, dan responsivitas mobile.
3. **Responsive Tactile Feedback**: Umpan balik sentuhan mikro cepat (120–160ms) tanpa jeda animasi lambat.
