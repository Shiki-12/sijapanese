# Design System & Direction (SIJapanese)

<!-- impeccable:design-schema 1 -->

## Design Direction: Washi & Ink (和紙と墨)

Mengadopsi filosofi *Minimalism & Editorial Japanese Craft* yang dipadukan dengan standar *Impeccable & Web Interface Guidelines*. Menghilangkan segala bentuk "AI slop" (kartu ber-border tebal warna-warni, partikel melayang tak berujung, kurva pegas berlebihan).

### 1. Color Palette (Rasio Kontras >= 4.5:1)
- **Background Utama (`--bg-page`)**: `#FAF4EE` (Kertas Washi lembut alami)
- **Background Kartu (`--bg-surface`)**: `#FFFFFF` (Putih bersih dengan border halus `#E8DEC8`)
- **Background Panel Sekunder (`--bg-surface-subtle`)**: `#F4EDE3`
- **Teks Utama (`--text-primary`)**: `#2B211E` (Kontras 13.5:1 terhadap `--bg-page` - Lulus AAA)
- **Teks Muted (`--text-muted`)**: `#5C524C` (Kontras 5.8:1 terhadap `--bg-page` - Lulus AA)
- **Aksen Utama / Cinnabar (`--brand-cinnabar`)**: `#B33E2B` (Merah Torii klasik, kontras 5.2:1)
- **Aksen Indigo (`--brand-indigo`)**: `#23496D` (Biru tenang, kontras 7.2:1)
- **Aksen Sage (`--brand-sage`)**: `#216147` (Hijau lumut, kontras 5.5:1)
- **Aksen Amber (`--brand-amber`)**: `#8C5311` (Emas antik terkalibrasi kontras, kontras 5.1:1)
- **Focus Ring (`--focus-ring`)**: `#B33E2B` (Outline 2px offset 2px untuk navigasi keyboard)

### 2. Typography Scale
- **Display / Hero**: `Shippori Mincho`, serif kaligrafi Jepang terstruktur.
- **Headings & Body UI**: `Plus Jakarta Sans`, sans-serif jernih dan ramah keterbacaan tinggi.
- **Karakter Kana / Kanji Pembelajaran**: `Klee One`, font bergaya tulisan kuas edukatif presisi.
- Skala spasi modular: 4px, 8px, 12px, 16px, 24px, 32px, 48px, 64px.

### 3. Motion & Micro-Interactions (Emil Kowalski Restraint)
- **Durasi Mikro**: 120ms - 160ms.
- **Easing Standard**: `cubic-bezier(0.23, 1, 0.32, 1)` (ease-out-quint alami).
- **Tombol / Kartu Active**: `transform: scale(0.98)` pada `:active`.
- **Dilarang**: Animasi partikel sakura di latar belakang, animasi perpindahan tab menu utama, kurva `cubic-bezier` dengan pantulan elastis (bounce).
- **Reduced Motion**: Matikan transform saat `@media (prefers-reduced-motion: reduce)`.

### 4. Accessibility & Semantics
- Seluruh elemen interaktif wajib berupa `<button>` atau `<a href>`, bukan `div`/`span`.
- Setiap tombol ikon wajib menyertakan `aria-label`.
- Seluruh target klik di mobile minimal 44x44px.
