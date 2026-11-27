# Analisis Baris Pelajaran Halaman MATERI (FASE 0: PELAJARI)

## 1. File & Aset yang Disajikan
- **View Blade**: \esources/views/pages/materi.blade.php\
- **Styling**: \public/css/materi.css\ dan di-bundle ke \public/css/bundle.min.css\ / \css/bundle.min.css\
- **Script Hidrasi**: \public/js/materi.js\ dan \js/materi.js\

## 2. Struktur Elemen Baris Saat Ini
Struktur HTML baris (\.materi-lesson-card\):
\\\html
<a href=\"javascript:void(0)\" class=\"materi-lesson-card {statusClass}\" id=\"lesson-card-{id}\" role=\"button\">
  <div class=\"materi-card-badge-col\">
    <div class=\"materi-num-badge\" id=\"lesson-node-{id}\">...</div>
  </div>
  <div class=\"materi-card-body-col\">
    <div class=\"materi-card-meta-line\">
      <span class=\"materi-kicker\">Pelajaran X</span>
      <span class=\"meta-dot\">·</span>
      <span class=\"materi-time-chip\">...</span>
      <span class=\"materi-meta-status\" id=\"lesson-meta-status-{id}\">...</span>
    </div>
    <h4 class=\"materi-lesson-title\">...</h4>
    <div class=\"materi-cando-row\">...</div>
  </div>
  <div class=\"materi-card-action-col\" id=\"lesson-action-col-{id}\">...</div>
</a>
\\\

## 3. Perbedaan Antar Status Sebelum Diseragamkan
1. **Latar & Border Kartu**:
   - \status-is-done\: pernah memiliki background \#FCFDFD !important\ dan border hijau, berbeda dari baris belum-mulai (\status-is-pending\) yang menyatu dengan latar topik.
   - \status-is-next\: memiliki latar \gba(179, 62, 43, 0.04)\ atau \#FAF3EE\ yang membuat baris memiliki kontras kartu tersendiri.
2. **Label Teks 'Selesai' di Baris Meta**:
   - Muncul secara visual di elemen \#lesson-meta-status-{id}\ berupa \<span class=\"materi-meta-status-done\">Selesai</span>\.
   - Melanggar aturan: teks status tidak boleh terlihat visual, hanya boleh via kotak nomor kecil dan \ria-label\ / \.sr-only\.
3. **Tombol Aksi Kanan**:
   - \status-is-next\: Menampilkan tombol \.cta-next-btn-44\ (\"Lanjutkan\") di kolom aksi kanan, sementara \status-is-pending\ dan \status-is-done\ hanya menampilkan \.card-chevron-btn\.
   - Sesuai aturan: Tombol \"Lanjutkan\" pada baris berikutnya boleh tetap ada di sisi kanan tetapi tidak boleh mengubah tinggi baris atau layout baris dibanding baris lainnya, dan latar baris tidak boleh diubah.
4. **Kotak Nomor**:
   - Pending: nomor 2 digit, latar putih hangat, border tipis.
   - Selesai: ikon centang SVG warna hijau status.
   - Next: latar cinnabar pekat dengan angka putih.
5. **Garis Timeline Vertikal**:
   - Dibuat via \.materi-topic-grid::before\ dengan lebar 2px pada posisi \left: 35px\.
   - Karena posisi badge col 44px terpusat di x=33px (pusat di 33 + 22 = 55px), koordinat garis rail timeline harus tepat berada di tengah badge kolom (\left: 37px\ atau \left: calc(16px + 22px - 1px) = 37px\).

## 4. Rencana Tindakan (FASE 1)
1. Seragamkan seluruh properti baris \.materi-lesson-card\ untuk SEMUA status (\.status-is-done\, \.status-is-next\, \.status-is-pending\):
   - Background transparan identik.
   - Border-bottom 1px solid rgba(232, 222, 200, 0.6) identik (kecuali baris terakhir \order-bottom: none\).
   - Padding 12px 16px identik, border-radius 0 identik, shadow none identik.
2. Status HANYA terlihat pada \.materi-num-badge\:
   - Belum: latar putih hangat, border tipis, angka muted.
   - Selesai: latar & ukuran kotak tetap, angka diganti centang SVG warna \--ok-ink\ / \#174733\.
   - Berikutnya: latar cinnabar (\ar(--hue-0-solid)\), teks putih.
3. Hapus teks visual \"Selesai\" dari meta line di JS dan Blade. Gunakan \ria-label\ dan \ria-current=\"step\"\.
4. Pastikan garis timeline \.materi-topic-grid::before\ tepat di tengah kotak nomor (pusat kotak di \16px padding + 22px setengah kotak = 38px\, jadi \left: 37px; width: 2px\), menerus dari atas ke bawah tanpa putus.
5. Update file: \esources/views/pages/materi.blade.php\, \public/js/materi.js\, \js/materi.js\, \public/css/materi.css\, \css/materi.css\, dan rebuild bundle CSS.
