1. View: resources/views/pages/materi.blade.php disajikan via route GET /materi (PageController::materi).
2. Asset: Stylesheet public/css/materi.css (dan css/materi.css), script public/js/materi.js (dan js/materi.js).
3. Sumber data: Model MateriLevel ('pengantar' dan 'n5') berelasi dengan MateriLesson melalui foreign key level_id.
4. Definisi level: Pengantar = 3 modul (id 17, 18, 19), Pengetahuan Umum N5 = 16 modul (id 1–16), Semua Level = total 19 modul.
5. Status filter awal: Blade me-render pill 'Semua Level', tetapi materi.js mengaktifkan default activeMateriLevel = 'n5'.
6. Penyimpanan filter: Tidak tersimpan di localStorage/session/query string (hanya completed_lessons dan active_lesson_id).
7. Hitungan level: Level Pengantar memiliki 3 pelajaran; Level Pengetahuan Umum N5 memiliki 16 pelajaran; Total = 19 pelajaran.
8. Hitungan topik: Topik 6 (3 pelajaran: 17–19), Topik 1 (3: 1–3), Topik 2 (3: 4–6), Topik 3 (3: 7–9), Topik 4 (3: 10–12), Topik 5 (4: 13–16).
9. Progres sebelum: Menampilkan "0 dari 16 pelajaran selesai" (setelah hidrasi N5) dengan subline spesifik level "Pelajaran 1".
10. Progres sesudah: Menampilkan "0 dari 19 pelajaran selesai" (seluruh 6 topik), subline "6 topik · 19 pelajaran", jalur 19 segmen.
