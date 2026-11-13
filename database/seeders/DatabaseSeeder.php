<?php

namespace Database\Seeders;

use App\Models\LessonQuest;
use App\Models\MateriLesson;
use App\Models\MateriLevel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Guru & Siswa Demo
        User::firstOrCreate(
            ['email' => 'guru@sijapanese.sch.id'],
            [
                'name' => 'Sensei Tanaka',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'avatar' => 'img/avatar_default.svg',
                'score' => 999,
            ]
        );

        User::firstOrCreate(
            ['email' => 'kenji@sijapanese.sch.id'],
            [
                'name' => 'Kenji Pratama',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'avatar' => 'img/avatar_default.svg',
                'score' => 150,
                'completed_lessons' => [1],
            ]
        );

        User::firstOrCreate(
            ['email' => 'aoi@sijapanese.sch.id'],
            [
                'name' => 'Aoi Sakura',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'avatar' => 'img/avatar_default.svg',
                'score' => 75,
                'completed_lessons' => [],
            ]
        );

        // 2. Kotak Level
        $lvlN5 = MateriLevel::firstOrCreate(
            ['code' => 'n5'],
            [
                'name' => 'Pengetahuan Umum Jepang',
                'sub' => 'Fondasi, Aksara & Wisata',
                'accent_color' => '#D9383A',
                'order' => 1,
                'is_active' => true,
            ]
        );

        $lvlN4 = MateriLevel::firstOrCreate(
            ['code' => 'n4'],
            [
                'name' => 'N4 Percakapan',
                'sub' => 'Situasi Praktis Traveling Sehari-hari',
                'accent_color' => '#2563EB',
                'order' => 2,
                'is_active' => false,
            ]
        );

        // 3. Modul Pelajaran (16 Modul Lengkap Kurikulum Resmi)
        MateriLesson::query()->delete();
        $lessonsData = json_decode(<<<'JSON'
[
    {
        "id": 1,
        "level_id": 1,
        "lesson_number": 1,
        "title": "Etika, Budaya & Kebiasaan Unik Masyarakat Jepang",
        "subtitle": "Budaya Ojigi (15°/30°/45°), aturan Genkan & Tatami, etika sumpit, dan ketertiban publik",
        "badge": "Budaya & Etika",
        "badge_class": "badge-red",
        "est_minutes": 15,
        "accent_color": "#D9383A",
        "num_bg": "#FEE2E2",
        "intro_content": "Membangun pemahaman sopan santun dan tata krama dasar masyarakat Jepang sebelum mempelajari bahasa.",
        "order": 1,
        "is_published": true,
        "comic_image": "img/comic_aisatsu.svg",
        "audio_text": "ごめんください。お邪魔します。……どうぞ、入ってください。スリッパを使ってくださいね。……ありがとうございます。あ、ここは畳ですね。スリッパを脱ぎます。",
        "audio_label": "Percakapan Bertamu ke Rumah Teman Jepang",
        "mascot_tip": "Tiga sudut Ojigi: 15° (Eshaku) sapaan teman, 30° (Keirei) formal ke guru/tamu, 45° (Saikeirei) minta maaf berat. Jangan pernah tancapkan sumpit tegak di nasi (Tatebashi)!"
    },
    {
        "id": 2,
        "level_id": 1,
        "lesson_number": 2,
        "title": "Mengenal 3 Aksara Jepang (Hiragana, Katakana, Kanji)",
        "subtitle": "Fungsi 3 aksara dalam 1 kalimat, 46 huruf dasar, Tenten/Maru, dan 15 simbol Kanji visual",
        "badge": "Aksara Dasar",
        "badge_class": "badge-blue",
        "est_minutes": 20,
        "accent_color": "#2563EB",
        "num_bg": "#DBEAFE",
        "intro_content": "Memahami peran dan fungsi ketiga aksara Jepang sehingga siswa tidak gentar melihat tulisan Jepang.",
        "order": 2,
        "is_published": true,
        "comic_image": "img/comic_station.svg",
        "audio_text": "あれ、どのドアから入りますか？……あそこに「入口」の漢字がありますよ。……本当だ！となりは「出口」ですね。",
        "audio_label": "Membaca Papan Petunjuk di Stasiun Kereta",
        "mascot_tip": "Kalimat Jepang tanpa spasi: Kanji menandai makna, Hiragana menghubungkan tata bahasa, Katakana untuk kata serapan asing. Furigana kecil di atas Kanji memandu cara baca!"
    },
    {
        "id": 3,
        "level_id": 1,
        "lesson_number": 3,
        "title": "Aisatsu (Sapaan Harian, Kata Sakti & Respons Obrolan)",
        "subtitle": "Sapaan waktu, 3 fungsi utama Sumimasen, ungkapan rumah, dan respons Aizuchi",
        "badge": "Komunikasi Dasar",
        "badge_class": "badge-green",
        "est_minutes": 15,
        "accent_color": "#10B981",
        "num_bg": "#DCFCE7",
        "intro_content": "Menguasai sapaan harian berdasarkan waktu, tiga kata sakti paling sering dipakai, dan seni merespons obrolan (Aizuchi).",
        "order": 3,
        "is_published": true,
        "comic_image": "img/comic_aisatsu.svg",
        "audio_text": "先生、おはようございます！……おはよう。今日も元気ですか？……はい、元気です！お疲れ様でした。また明日！",
        "audio_label": "Menyapa Guru di Pagi Hari & Selesai Kelas",
        "mascot_tip": "Kata sakti Sumimasen punya 3 fungsi: (1) Minta maaf ringan, (2) Permisi memanggil pelayan restoran, (3) Terima kasih atas bantuan yang merepotkan!"
    },
    {
        "id": 4,
        "level_id": 1,
        "lesson_number": 4,
        "title": "Kalimat Pengenalan Diri (Jikoshoukai) & Keluarga (Kazoku)",
        "subtitle": "Urutan Jikoshoukai, rumus [A] wa [B] desu (+/-/?), kepemilikan no, dan sebutan keluarga",
        "badge": "Teori Dasar Sekolah",
        "badge_class": "badge-purple",
        "est_minutes": 18,
        "accent_color": "#7C3AED",
        "num_bg": "#F3E8FF",
        "intro_content": "Memahami urutan perkenalan diri (Jikoshoukai), rumus kalimat identifikasi dasar, serta perbedaan keluarga sendiri vs orang lain.",
        "order": 4,
        "is_published": true,
        "comic_image": "img/comic_aisatsu.svg",
        "audio_text": "はじめまして。私はアンディです。インドネシアから来ました。どうぞよろしくお願いします。……アンディさんは高校生ですか？お父さんは先生ですか？……はい、高校生です。いいえ、父は先生じゃありません。",
        "audio_label": "Perkenalan Siswa Baru di Kelas (Jikoshoukai)",
        "mascot_tip": "Dilarang keras memakai akhiran ~san di belakang nama sendiri! Untuk menceritakan ayah sendiri ke orang lain gunakan sebutan merendah Chichi, bukan Otousan."
    },
    {
        "id": 5,
        "level_id": 1,
        "lesson_number": 5,
        "title": "Kata Tunjuk & Kehidupan Sekolah (Benda di Kelas)",
        "subtitle": "Kore/Sore/Are, Kono/Sono/Ano, Koko/Soko/Asoko, dan benda di ruang kelas",
        "badge": "Benda & Sekolah",
        "badge_class": "badge-yellow",
        "est_minutes": 15,
        "accent_color": "#F59E0B",
        "num_bg": "#FEF3C7",
        "intro_content": "Menguasai kata tunjuk benda mandiri, kata tunjuk pengikut benda, kata tunjuk lokasi, serta kosakata lingkungan sekolah.",
        "order": 5,
        "is_published": true,
        "comic_image": "img/comic_station.svg",
        "audio_text": "すみません、それは何ですか？……これは日本語の辞書です。……あのかばんはユキさんのかばんですか？",
        "audio_label": "Menanyakan Barang di Ruang Kelas",
        "mascot_tip": "Kore/Sore/Are berdiri sendiri tanpa kata benda. Jika ingin diikuti kata benda, wajib gunakan Kono/Sono/Ano (contoh: Kono hon = Buku ini)!"
    },
    {
        "id": 6,
        "level_id": 1,
        "lesson_number": 6,
        "title": "Keberadaan (\"Ada / Tidak Ada\" — Arimasu vs Imasu)",
        "subtitle": "Perbedaan mutlak Arimasu (benda mati) vs Imasu (makhluk hidup), dan tanya fasilitas",
        "badge": "Teori & Survival",
        "badge_class": "badge-blue",
        "est_minutes": 15,
        "accent_color": "#2563EB",
        "num_bg": "#DBEAFE",
        "intro_content": "Memahami perbedaan mutlak antara Arimasu dan Imasu, serta cara menanyakan ketersediaan fasilitas umum.",
        "order": 6,
        "is_published": true,
        "comic_image": "img/comic_hotel.svg",
        "audio_text": "すみません、ここにWi-Fiがありますか？……はい、ありますよ。……あ、あそこに猫がいますね！",
        "audio_label": "Mencari Wi-Fi di Kafe & Melihat Kucing",
        "mascot_tip": "Arimasu (ada) untuk benda mati, tanaman, fasilitas (uang, wifi, toilet). Imasu (ada) khusus makhluk hidup bernyawa yang bisa bergerak (manusia & hewan)!"
    },
    {
        "id": 7,
        "level_id": 1,
        "lesson_number": 7,
        "title": "Kata Sifat (Keiyoushi) — Mendeskripsikan Rasa, Harga & Suasana",
        "subtitle": "Kata sifat -i & -na, perubahan negatif (~kunai desu), dan penguat Totemo/Chotto",
        "badge": "Teori & Belanja",
        "badge_class": "badge-red",
        "est_minutes": 18,
        "accent_color": "#D9383A",
        "num_bg": "#FEE2E2",
        "intro_content": "Menguasai kata sifat bahasa Jepang untuk mengomentari makanan, harga barang, suhu cuaca, dan suasana tempat wisata.",
        "order": 7,
        "is_published": true,
        "comic_image": "img/comic_ramen.svg",
        "audio_text": "このラーメンはどうですか？……とてもおいしいです！でも、ちょっと辛いですね。……この服は高いですか？……いいえ、高くないです。安いですよ。",
        "audio_label": "Mencicipi Ramen & Melihat Harga Jaket",
        "mascot_tip": "Kata sifat -i diubah ke negatif jadi ~kunai desu (Takai -> Takakunai desu). Gunakan \"Chotto takai desu ne\" untuk menolak secara halus tanpa menyinggung penjual!"
    },
    {
        "id": 8,
        "level_id": 1,
        "lesson_number": 8,
        "title": "Kesukaan (Suki/Kirai), Hobi & Kemampuan (Dekimasu)",
        "subtitle": "Ekspresi ~ga suki desu, menceritakan hobi (Shumi), dan kemampuan ~ga dekimasu",
        "badge": "Hobi & Minat",
        "badge_class": "badge-green",
        "est_minutes": 15,
        "accent_color": "#10B981",
        "num_bg": "#DCFCE7",
        "intro_content": "Menyatakan hal yang disukai/tidak disukai, menanyakan hobi teman di sekolah, dan menyatakan kemampuan.",
        "order": 8,
        "is_published": true,
        "comic_image": "img/comic_souvenir.svg",
        "audio_text": "ガリさんの趣味は何ですか？……私の趣味は音楽です。日本のロックが大好きです！……すごいですね！ギターができますか？……はい、少しできます。",
        "audio_label": "Mengobrol Soal Hobi & Musik Jepang",
        "mascot_tip": "Sebelum kata Suki (suka) dan Dekimasu (bisa), partikel yang wajib digunakan adalah GA (が), bukan partikel O (を)! Contoh: Nihongo ga dekimasu."
    },
    {
        "id": 9,
        "level_id": 1,
        "lesson_number": 9,
        "title": "Angka, Harga Yen, Jam & Kalender (Hari & Tanggal)",
        "subtitle": "Angka 0–10.000+, pengecualian ratusan/ribuan, baca harga Yen, jam, dan 7 hari",
        "badge": "Teori & Transaksi",
        "badge_class": "badge-yellow",
        "est_minutes": 20,
        "accent_color": "#F59E0B",
        "num_bg": "#FEF3C7",
        "intro_content": "Menguasai sistem angka Jepang dari 0 hingga puluhan ribu, pengecualian ratusan/ribuan, membaca harga mata uang Yen, jam, dan 7 hari.",
        "order": 9,
        "is_published": true,
        "comic_image": "img/comic_konbini.svg",
        "audio_text": "すみません、このTシャツはいくらですか？……三千八百円（3,800円）です。……今、何時ですか？……午後四時半（4:30）です。",
        "audio_label": "Menanyakan Harga Barang & Jam Buka Toko",
        "mascot_tip": "Pengecualian jam: Jam 4 = Yo-ji, Jam 7 = Shichi-ji, Jam 9 = Ku-ji. Angka 10.000 disebut Ichi-man (一万). Ratusan: 300 Sanbyaku, 600 Roppyaku, 800 Happyaku."
    },
    {
        "id": 10,
        "level_id": 1,
        "lesson_number": 10,
        "title": "Aktivitas Harian, Kata Kerja Dasar & Fungsi Partikel",
        "subtitle": "Logika 6 partikel (wa, o, e/ni, de, to) dan perubahan waktu (~masu vs ~mashita)",
        "badge": "Tata Bahasa Inti",
        "badge_class": "badge-purple",
        "est_minutes": 20,
        "accent_color": "#7C3AED",
        "num_bg": "#F3E8FF",
        "intro_content": "Memahami logika 6 partikel dasar penyusun kalimat dan perubahan kata kerja berdasarkan waktu.",
        "order": 10,
        "is_published": true,
        "comic_image": "img/comic_station.svg",
        "audio_text": "昨日、どこへ行きましたか？……友達と電車で秋葉原へ行きました。ゲームを買いました！",
        "audio_label": "Menceritakan Kegiatan Akhir Pekan",
        "mascot_tip": "Partikel penting: DE (alat/kendaraan/tempat aksi), E/NI (arah tujuan), O (objek aksi), TO (bersama dengan). Lampau gunakan ~mashita / ~masendeshita!"
    },
    {
        "id": 11,
        "level_id": 1,
        "lesson_number": 11,
        "title": "Keinginan (\"Ingin\"), Ajakan (\"Ayo\") & Izin/Larangan (\"Boleh / Tidak Boleh\")",
        "subtitle": "Ingin benda (hoshii), aksi (~tai), ajakan, izin (~temo ii), dan rambu Kinshi",
        "badge": "Komunikasi Terapan",
        "badge_class": "badge-red",
        "est_minutes": 18,
        "accent_color": "#D9383A",
        "num_bg": "#FEE2E2",
        "intro_content": "Menguasai ekspresi keinginan memiliki benda, keinginan beraktivitas, mengajak teman, meminta izin, dan rambu larangan.",
        "order": 11,
        "is_published": true,
        "comic_image": "img/comic_directions.svg",
        "audio_text": "すみません、ここで写真を撮ってもいいですか？……すみません、ここは撮影禁止です。だめですよ。外で撮ってください。",
        "audio_label": "Meminta Izin Memotret di Dalam Kuil/Museum",
        "mascot_tip": "Ingin aksi ganti ~masu jadi ~tai desu (Tabetai = ingin makan). Kenali rambu larangan: 撮影禁止 (Dilarang memotret), 禁煙 (Dilarang merokok), 立入禁止 (Dilarang masuk)!"
    },
    {
        "id": 12,
        "level_id": 1,
        "lesson_number": 12,
        "title": "Menanyakan Arah, Posisi & Navigasi Transportasi Jepang",
        "subtitle": "Posisi letak, tanya arah/rute, petunjuk jalan, navigasi stasiun & IC Card",
        "badge": "Survival Traveling",
        "badge_class": "badge-blue",
        "est_minutes": 18,
        "accent_color": "#2563EB",
        "num_bg": "#DBEAFE",
        "intro_content": "Menguasai kosakata posisi, kalimat menanyakan arah jalan dan rute kereta, petunjuk jalan warga lokal, dan IC Card.",
        "order": 12,
        "is_published": true,
        "comic_image": "img/comic_directions.svg",
        "audio_text": "すみません、駅はどこですか？歩いて何分ぐらいですか？……この道をまっすぐ行って、あの信号を右に曲がってください。歩いて五分ぐらいです。",
        "audio_label": "Bertanya Arah ke Stasiun Kereta",
        "mascot_tip": "Arah: Migi = Kanan, Hidari = Kiri, Massugu = Lurus. Di stasiun kereta, tanyakan \"Kono densha wa [tujuan] ni ikimasu ka?\" dan gunakan kartu Suica/Pasmo!"
    },
    {
        "id": 13,
        "level_id": 1,
        "lesson_number": 13,
        "title": "Survival Kuliner, Restoran & Konbini (Minimarket Jepang)",
        "subtitle": "Pesan makanan, panduan Halal/alergi (Kanji 豚/牛/鶏/酒), 3 pertanyaan kasir Konbini",
        "badge": "Survival Traveling",
        "badge_class": "badge-amber",
        "est_minutes": 18,
        "accent_color": "#F59E0B",
        "num_bg": "#FEF3C7",
        "intro_content": "Cara memesan makanan di restoran, memeriksa kehalalan/alergi bahan makanan melalui Kanji kemasan, dan menjawab kasir Konbini.",
        "order": 13,
        "is_published": true,
        "comic_image": "img/comic_konbini.svg",
        "audio_text": "すみません、このお弁当に豚肉は入っていますか？……いいえ、これは鶏肉と卵だけです。温めますか？……はい、お願いします。",
        "audio_label": "Mengecek Kandungan Makanan & Membeli Bento di Konbini",
        "mascot_tip": "Pesan makan: tunjuk menu + \"Kore o kudasai\". Cek daging: 豚肉 (Babi), 牛肉 (Sapi), 鶏肉 (Ayam). Tiga tanya kasir Konbini: Atatamemasu ka, Fukuro, Pointo kaado."
    },
    {
        "id": 14,
        "level_id": 1,
        "lesson_number": 14,
        "title": "Belanja, Kendala Bahasa & Situasi Darurat",
        "subtitle": "Tanya ukuran/coba baju, Tax-Free, kalimat penyelamat bahasa, lapor ke Kouban",
        "badge": "Survival Traveling",
        "badge_class": "badge-red",
        "est_minutes": 18,
        "accent_color": "#D9383A",
        "num_bg": "#FEE2E2",
        "intro_content": "Menguasai frasa berbelanja pakaian/oleh-oleh, layanan bebas pajak (Tax-Free), kalimat penyelamat kendala bahasa, dan pos polisi.",
        "order": 14,
        "is_published": true,
        "comic_image": "img/comic_emergency.svg",
        "audio_text": "すみません、助けてください！財布をなくしました。……どこでなくしましたか？……すみません、ゆっくり話してください。電車の中でなくしました。",
        "audio_label": "Melapor Kehilangan Dompet di Pos Polisi (Kouban)",
        "mascot_tip": "Kalimat penyelamat: \"Yukkuri hanashite kudasai\" (Tolong bicara pelan) dan \"Mou ichido onegaishimasu\" (Ulangi sekali lagi). Darurat: cari pos polisi Kouban (交番)!"
    },
    {
        "id": 15,
        "level_id": 1,
        "lesson_number": 15,
        "title": "Jelajah Kota Ikonik & Destinasi Populer Jepang",
        "subtitle": "4 pulau utama Jepang, distrik ikonik Tokyo, budaya Kyoto, kuliner Osaka, rusa Nara",
        "badge": "Wawasan Geografi",
        "badge_class": "badge-purple",
        "est_minutes": 20,
        "accent_color": "#7C3AED",
        "num_bg": "#F3E8FF",
        "intro_content": "Mengenal geografi 4 pulau utama Jepang serta keunikan budaya dan kuliner di Tokyo, Kyoto, Osaka, dan Nara.",
        "order": 15,
        "is_published": true,
        "comic_image": "img/comic_station.svg",
        "audio_text": "アリさんは日本でどこへ行きたいですか？……東京の秋葉原と京都へ行きたいです。大阪のたこ焼きも食べたいです！",
        "audio_label": "Merencanakan Destinasi Liburan di Jepang",
        "mascot_tip": "Tokyo punya Shibuya & Akihabara. Kyoto pusat kuil ribuan Torii (Fushimi Inari). Osaka pusat kuliner Takoyaki/Okonomiyaki. Nara terkenal dengan rusa jinak (Shika) yang bisa membungkuk!"
    },
    {
        "id": 16,
        "level_id": 1,
        "lesson_number": 16,
        "title": "Empat Musim (Shiki), Budaya Tradisional & Teknologi Unik Jepang",
        "subtitle": "4 musim & tradisi, Gunung Fuji, etika berendam Onsen, Vending Machine & Washlet",
        "badge": "Wawasan Budaya",
        "badge_class": "badge-matcha",
        "est_minutes": 20,
        "accent_color": "#2E7D32",
        "num_bg": "#E8F5E9",
        "intro_content": "Mengenal pembagian 4 musim di Jepang beserta tradisinya, Gunung Fuji, etika berendam di Onsen, serta teknologi Vending Machine & toilet pintar.",
        "order": 16,
        "is_published": true,
        "comic_image": "img/comic_souvenir.svg",
        "audio_text": "冬の日本はとても寒いですね！……あそこの自動販売機で温かいコーヒーを買いましょう。赤いボタンが「あたたかい」ですよ。",
        "audio_label": "Membeli Minuman Hangat di Vending Machine Saat Musim Dingin",
        "mascot_tip": "Tombol Vending Machine: Merah = Atatakai (panas/hangat), Biru = Tsumetai (dingin). Etika Onsen: wajib mandi sabun hingga bersih sebelum masuk kolam dan jangan masukkan handuk ke air!"
    }
]
JSON
            , true);

        foreach ($lessonsData as $ld) {
            MateriLesson::create([
                'id' => $ld['id'],
                'level_id' => $ld['level_id'],
                'lesson_number' => $ld['lesson_number'],
                'title' => $ld['title'],
                'subtitle' => $ld['subtitle'],
                'badge' => $ld['badge'],
                'badge_class' => $ld['badge_class'],
                'est_minutes' => $ld['est_minutes'],
                'accent_color' => $ld['accent_color'],
                'num_bg' => $ld['num_bg'],
                'comic_image' => $ld['comic_image'],
                'audio_text' => $ld['audio_text'],
                'audio_label' => $ld['audio_label'],
                'mascot_tip' => $ld['mascot_tip'],
                'intro_content' => $ld['intro_content'] ?? null,
                'order' => $ld['order'],
                'is_published' => true,
            ]);
        }

        // 4. Soal Quest Kuis (34 Soal Lengkap Sesuai Dokumen Spesifikasi Kurikulum)
        LessonQuest::query()->delete();
        $questsData = json_decode(<<<'JSON'
[
    {
        "id": 1,
        "lesson_id": 1,
        "question_number": 1,
        "badge_text": "Soal 1.1 • Etika Tatami",
        "question": "Saat menginap di penginapan tradisional Jepang (Ryokan) dan hendak melangkah masuk ke kamar berlantai tikar Tatami, apa yang wajib kamu lakukan pada sandal ruangan (Surippa)?",
        "image_url": "img/comic_aisatsu.svg",
        "audio_text": "スリッパを脱いで、畳の部屋に入ってくださいね。",
        "audio_label": "Petunjuk Masuk Kamar Tatami",
        "options": [
            {
                "label": "A",
                "text": "Tetap dipakai",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Dilepas di depan pintu kamar dan masuk hanya dengan kaus kaki/kaki telanjang",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Dipakai saat tidur",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Dicuci di kamar mandi",
                "isCorrect": false
            }
        ],
        "explanation": "Tikar Tatami tidak boleh diinjak menggunakan sepatu maupun sandal dalam ruangan agar anyaman jeraminya tidak rusak.",
        "points": 100
    },
    {
        "id": 2,
        "lesson_id": 1,
        "question_number": 2,
        "badge_text": "Soal 1.2 • Pantangan Sumpit",
        "question": "Mengapa menancapkan sumpit secara tegak lurus di atas semangkuk nasi (Tatebashi) sangat dilarang di Jepang?",
        "image_url": "img/comic_ramen.svg",
        "audio_text": "ご飯にお箸を立ててはいけませんよ。",
        "audio_label": "Pantangan Sumpit Tatebashi",
        "options": [
            {
                "label": "A",
                "text": "Membuat nasi dingin",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Sumpit mudah patah",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Menyerupai ritual persembahan nasi dan dupa untuk orang meninggal",
                "isCorrect": true
            },
            {
                "label": "D",
                "text": "Tanda makanan kurang asin",
                "isCorrect": false
            }
        ],
        "explanation": "Nasi dengan sumpit tertancap tegak lurus hanya disajikan di altar orang meninggal dalam tradisi pemakaman Jepang.",
        "points": 100
    },
    {
        "id": 3,
        "lesson_id": 1,
        "question_number": 3,
        "badge_text": "Soal 1.3 • Sudut Membungkuk (Ojigi)",
        "question": "Sudut membungkuk (Ojigi) sebesar 15 derajat (Eshaku) paling tepat digunakan pada situasi apa?",
        "image_url": "img/comic_aisatsu.svg",
        "audio_text": "会釈（えしゃく）は軽いお辞儀です。",
        "audio_label": "Sapaan Kasual Eshaku",
        "options": [
            {
                "label": "A",
                "text": "Meminta maaf atas kesalahan besar",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Menyapa teman sekelas saat berpapasan di koridor",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Upacara keagamaan di kuil",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Menyambut kepala sekolah",
                "isCorrect": false
            }
        ],
        "explanation": "Eshaku (15°) digunakan untuk sapaan kasual sehari-hari kepada teman sebaya.",
        "points": 100
    },
    {
        "id": 4,
        "lesson_id": 2,
        "question_number": 1,
        "badge_text": "Soal 2.1 • Penggunaan Katakana",
        "question": "Jika kamu ingin menuliskan nama negaramu \"Indonesia\" (インドネシア) atau kata serapan \"Hotel\" (ホテル), aksara manakah yang wajib digunakan?",
        "image_url": "img/comic_station.svg",
        "audio_text": "カタカナは外来語や外国の国名を書くときに使います。",
        "audio_label": "Fungsi Katakana",
        "options": [
            {
                "label": "A",
                "text": "Hiragana",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Katakana",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Kanji",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Romaji",
                "isCorrect": false
            }
        ],
        "explanation": "Katakana digunakan khusus untuk menulis kata serapan bahasa asing dan nama negara/orang non-Jepang.",
        "points": 100
    },
    {
        "id": 5,
        "lesson_id": 2,
        "question_number": 2,
        "badge_text": "Soal 2.2 • Kanji Rambu Publik",
        "question": "Saat berada di stasiun kereta bawah tanah, kamu ingin mencari jalan keluar menuju jalan raya. Kanji manakah yang harus kamu cari pada papan petunjuk?",
        "image_url": "img/comic_station.svg",
        "audio_text": "出口はこちらです。",
        "audio_label": "Mencari Pintu Keluar",
        "options": [
            {
                "label": "A",
                "text": "入口 (Iriguchi)",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "出口 (Deguchi)",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "山川 (Yamakawa)",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "水火 (Suika)",
                "isCorrect": false
            }
        ],
        "explanation": "出 berarti keluar dan 口 berarti pintu/mulut, sehingga 出口 (Deguchi) berarti Pintu Keluar.",
        "points": 100
    },
    {
        "id": 6,
        "lesson_id": 3,
        "question_number": 1,
        "badge_text": "Soal 3.1 • Kata Sakti Restoran",
        "question": "Kamu sedang duduk di restoran Jepang dan ingin memanggil pelayan untuk memesan makanan. Kata apakah yang paling tepat dan sopan untuk diucapkan?",
        "image_url": "img/comic_ramen.svg",
        "audio_text": "すみません！注文をお願いします。",
        "audio_label": "Memanggil Pelayan Restoran",
        "options": [
            {
                "label": "A",
                "text": "Gomennasai",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Oyasuminasai",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Sumimasen",
                "isCorrect": true
            },
            {
                "label": "D",
                "text": "Ittekimasu",
                "isCorrect": false
            }
        ],
        "explanation": "Sumimasen digunakan untuk memanggil staf restoran/toko (\"Permisi\"), selain untuk meminta maaf ringan.",
        "points": 100
    },
    {
        "id": 7,
        "lesson_id": 3,
        "question_number": 2,
        "badge_text": "Soal 3.2 • Ungkapan Pulang ke Rumah",
        "question": "Saat pulang sekolah dan membuka pintu rumah, kamu mengucapkan \"Tadaima!\". Apa balasan yang diucapkan oleh orang di rumah?",
        "image_url": "img/comic_aisatsu.svg",
        "audio_text": "ただいま！……おかえりなさい！",
        "audio_label": "Salam Pulang ke Rumah",
        "options": [
            {
                "label": "A",
                "text": "Itterasshai",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Okaerinasai",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Ojamashimasu",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Konbanwa",
                "isCorrect": false
            }
        ],
        "explanation": "Tadaima (Saya pulang) selalu dijawab dengan Okaerinasai (Selamat datang kembali).",
        "points": 100
    },
    {
        "id": 8,
        "lesson_id": 4,
        "question_number": 1,
        "badge_text": "Soal 4.1 • Bentuk Negatif Desu",
        "question": "Bagaimana cara mengatakan \"Saya bukan orang Jepang\" dalam bahasa Jepang yang benar?",
        "image_url": "img/comic_aisatsu.svg",
        "audio_text": "私は日本人じゃありません。インドネシア人です。",
        "audio_label": "Kalimat Negatif Identitas",
        "options": [
            {
                "label": "A",
                "text": "Watashi wa nihonjin desu",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Watashi wa nihonjin ja arimasen",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Watashi no nihonjin desu",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Nihonjin kara kimashita",
                "isCorrect": false
            }
        ],
        "explanation": "Bentuk negatif dari ~desu adalah ~ja arimasen (bukan).",
        "points": 100
    },
    {
        "id": 9,
        "lesson_id": 4,
        "question_number": 2,
        "badge_text": "Soal 4.2 • Sebutan Keluarga Sendiri",
        "question": "Saat berbicara kepada gurumu untuk menceritakan tentang ayah kandungmu sendiri, kata manakah yang harus digunakan?",
        "image_url": "img/comic_aisatsu.svg",
        "audio_text": "父は会社員です。",
        "audio_label": "Menyebut Ayah Sendiri (Chichi)",
        "options": [
            {
                "label": "A",
                "text": "Otousan",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Chichi",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Oniisan",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Haha",
                "isCorrect": false
            }
        ],
        "explanation": "Saat menceritakan ayah sendiri kepada orang luar, wajib menggunakan kata merendah Chichi (父).",
        "points": 100
    },
    {
        "id": 10,
        "lesson_id": 5,
        "question_number": 1,
        "badge_text": "Soal 5.1 • Kata Tunjuk Pengikut Benda",
        "question": "Kamu ingin menunjuk sebuah tas yang sedang dipegang oleh teman di depanmu sambil berkata \"Tas itu bagus ya\". Kata tunjuk mana yang tepat untuk mengisi \"[ ... ] kaban wa ii desu ne\"?",
        "image_url": "img/comic_station.svg",
        "audio_text": "そのかばんはいいですね。どこで買いましたか？",
        "audio_label": "Menunjuk Benda Lawan Bicara (Sono)",
        "options": [
            {
                "label": "A",
                "text": "Sore",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Sono",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Kore",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Koko",
                "isCorrect": false
            }
        ],
        "explanation": "Karena diikuti langsung oleh kata benda kaban dan berada di dekat lawan bicara, wajib memakai Sono (Sono kaban).",
        "points": 100
    },
    {
        "id": 11,
        "lesson_id": 5,
        "question_number": 2,
        "badge_text": "Soal 5.2 • Menanyakan Lokasi Tempat",
        "question": "Bagaimana cara bertanya \"Perpustakaan ada di mana?\" dalam bahasa Jepang?",
        "image_url": "img/comic_station.svg",
        "audio_text": "すみません、図書館はどこですか？",
        "audio_label": "Bertanya Lokasi Perpustakaan",
        "options": [
            {
                "label": "A",
                "text": "Toshokan wa nan desu ka?",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Toshokan wa doko desu ka?",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Toshokan wa dore desu ka?",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Koko wa toshokan desu",
                "isCorrect": false
            }
        ],
        "explanation": "Doko (どこ) digunakan untuk menanyakan lokasi tempat (\"Di mana?\").",
        "points": 100
    },
    {
        "id": 12,
        "lesson_id": 6,
        "question_number": 1,
        "badge_text": "Soal 6.1 • Keberadaan Manusia (Imasu)",
        "question": "Manakah kalimat yang tepat untuk mengatakan \"Di ruang kelas ada Pak Guru\"?",
        "image_url": "img/comic_hotel.svg",
        "audio_text": "教室に先生がいます。",
        "audio_label": "Keberadaan Guru di Kelas",
        "options": [
            {
                "label": "A",
                "text": "Kyoushitsu ni sensei ga arimasu",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Kyoushitsu ni sensei ga imasu",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Kyoushitsu wa sensei desu",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Sensei ga arimasen",
                "isCorrect": false
            }
        ],
        "explanation": "Guru (Sensei) adalah manusia, sehingga wajib menggunakan imasu (います).",
        "points": 100
    },
    {
        "id": 13,
        "lesson_id": 6,
        "question_number": 2,
        "badge_text": "Soal 6.2 • Negatif Benda Mati (Arimasen)",
        "question": "Bagaimana cara mengatakan \"Saya tidak punya uang\" dalam bahasa Jepang?",
        "image_url": "img/comic_hotel.svg",
        "audio_text": "今、お金がありません。",
        "audio_label": "Tidak Memiliki Uang",
        "options": [
            {
                "label": "A",
                "text": "Okane ga imasen",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Okane ga arimasen",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Jikan ga arimasen",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Okane wa doko desu ka",
                "isCorrect": false
            }
        ],
        "explanation": "Uang (Okane) adalah benda mati dan bentuk negatif dari arimasu adalah arimasen.",
        "points": 100
    },
    {
        "id": 14,
        "lesson_id": 7,
        "question_number": 1,
        "badge_text": "Soal 7.1 • Negatif Kata Sifat -i",
        "question": "Kata sifat \"Samui\" (寒い) berarti dingin (cuaca). Bagaimana cara mengubahnya menjadi \"Tidak dingin\"?",
        "image_url": "img/comic_ramen.svg",
        "audio_text": "今日は寒くないですね。",
        "audio_label": "Perubahan Negatif Samukunai",
        "options": [
            {
                "label": "A",
                "text": "Samui ja arimasen",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Samukunai desu",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Samimasen",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Totemo samui desu",
                "isCorrect": false
            }
        ],
        "explanation": "Huruf -i di akhir kata sifat Samui diubah menjadi -kunai desu (Samukunai desu).",
        "points": 100
    },
    {
        "id": 15,
        "lesson_id": 7,
        "question_number": 2,
        "badge_text": "Soal 7.2 • Penolakan Halus Harga Toko",
        "question": "Saat melihat harga barang yang terlalu mahal di toko Jepang, kalimat halus apa yang diucapkan untuk mengatakan \"Agak mahal ya...\"?",
        "image_url": "img/comic_ramen.svg",
        "audio_text": "これはちょっと高いですね……また今度にします。",
        "audio_label": "Penolakan Halus Chotto Takai",
        "options": [
            {
                "label": "A",
                "text": "Totemo yasui desu ne",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Chotto takai desu ne",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Takakunai desu",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Kirei desu ne",
                "isCorrect": false
            }
        ],
        "explanation": "Chotto takai desu ne berarti \"Agak mahal ya\".",
        "points": 100
    },
    {
        "id": 16,
        "lesson_id": 8,
        "question_number": 1,
        "badge_text": "Soal 8.1 • Partikel Suki & Dekimasu",
        "question": "Partikel apakah yang wajib diletakkan tepat sebelum kata \"suki desu\" dan \"dekimasu\"?",
        "image_url": "img/comic_souvenir.svg",
        "audio_text": "日本語が好きです。少し話すことができます。",
        "audio_label": "Penggunaan Partikel Ga",
        "options": [
            {
                "label": "A",
                "text": "Partikel を (o)",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Partikel が (ga)",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Partikel へ (e)",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Partikel で (de)",
                "isCorrect": false
            }
        ],
        "explanation": "Ekspresi kesukaan (suki) dan kemampuan (dekimasu) selalu menggunakan partikel が (ga).",
        "points": 100
    },
    {
        "id": 17,
        "lesson_id": 8,
        "question_number": 2,
        "badge_text": "Soal 8.2 • Menyatakan Ketidakmampuan",
        "question": "Bagaimana cara mengatakan \"Saya belum/tidak bisa huruf Kanji\"?",
        "image_url": "img/comic_souvenir.svg",
        "audio_text": "漢字ができません。ひらがなを勉強しています。",
        "audio_label": "Menyatakan Tidak Bisa Kanji",
        "options": [
            {
                "label": "A",
                "text": "Kanji ga dekimasen",
                "isCorrect": true
            },
            {
                "label": "B",
                "text": "Kanji ga daisuki desu",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Kanji wa doko desu ka",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Kanji o tabemasu",
                "isCorrect": false
            }
        ],
        "explanation": "Kanji ga dekimasen berarti \"Tidak bisa Kanji\".",
        "points": 100
    },
    {
        "id": 18,
        "lesson_id": 9,
        "question_number": 1,
        "badge_text": "Soal 9.1 • Pengecualian Harga Ratusan/Ribuan",
        "question": "Bagaimana cara mengucapkan harga \"3.600 Yen\" dengan pelafalan ribuan dan ratusan yang benar?",
        "image_url": "img/comic_konbini.svg",
        "audio_text": "三千六百円（さんぜんろっぴゃくえん）になります。",
        "audio_label": "Harga 3.600 Yen",
        "options": [
            {
                "label": "A",
                "text": "Sansen rokuhyaku en",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Sanzen roppyaku en",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Sanbyaku rokusen en",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Sanman roppyaku en",
                "isCorrect": false
            }
        ],
        "explanation": "3.000 dibaca Sanzen dan 600 dibaca Roppyaku.",
        "points": 100
    },
    {
        "id": 19,
        "lesson_id": 9,
        "question_number": 2,
        "badge_text": "Soal 9.2 • Membaca Jam 4 Pengecualian",
        "question": "Bagaimana cara mengatakan \"Jam 04:30\" dalam bahasa Jepang?",
        "image_url": "img/comic_konbini.svg",
        "audio_text": "今、四時半（よじはん）です。",
        "audio_label": "Pukul 04:30 Sore",
        "options": [
            {
                "label": "A",
                "text": "Yon-ji han",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Shi-ji han",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Yo-ji han",
                "isCorrect": true
            },
            {
                "label": "D",
                "text": "Yotsu-ji han",
                "isCorrect": false
            }
        ],
        "explanation": "Jam 4 wajib dibaca Yo-ji (四時), ditambah han (setengah jam) menjadi Yo-ji han.",
        "points": 100
    },
    {
        "id": 20,
        "lesson_id": 10,
        "question_number": 1,
        "badge_text": "Soal 10.1 • Partikel Kendaraan & Arah",
        "question": "Lengkapilah partikel pada kalimat \"Saya pergi ke sekolah naik bus\": Watashi wa basu [ 1 ] gakkou [ 2 ] ikimasu.",
        "image_url": "img/comic_station.svg",
        "audio_text": "私はバスで学校へ行きます。",
        "audio_label": "Pergi ke Sekolah Naik Bus",
        "options": [
            {
                "label": "A",
                "text": "[1] を, [2] で",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "[1] で (de), [2] へ (e)",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "[1] に, [2] を",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "[1] の, [2] と",
                "isCorrect": false
            }
        ],
        "explanation": "Kendaraan (basu) menggunakan partikel で (de), dan arah tujuan (gakkou) menggunakan partikel へ (e).",
        "points": 100
    },
    {
        "id": 21,
        "lesson_id": 10,
        "question_number": 2,
        "badge_text": "Soal 10.2 • Bentuk Lampau Mashita",
        "question": "Karena kejadiannya terjadi kemarin (Kinou), manakah kalimat yang benar untuk \"Kemarin saya sudah makan Sushi\"?",
        "image_url": "img/comic_ramen.svg",
        "audio_text": "昨日、寿司を食べました。とてもおいしかったです。",
        "audio_label": "Makan Sushi Kemarin",
        "options": [
            {
                "label": "A",
                "text": "Kinou, sushi o tabemasu",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Kinou, sushi o tabemashita",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Kinou, sushi o tabemasen",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Sushi ga imasu",
                "isCorrect": false
            }
        ],
        "explanation": "Kejadian lampau wajib menggunakan akhiran ~mashita (Tabemashita).",
        "points": 100
    },
    {
        "id": 22,
        "lesson_id": 11,
        "question_number": 1,
        "badge_text": "Soal 11.1 • Ingin Melakukan Aksi (~tai)",
        "question": "Bagaimana cara mengubah kata kerja \"Tabemasu\" (Makan) menjadi kalimat \"Saya ingin makan Takoyaki\"?",
        "image_url": "img/comic_directions.svg",
        "audio_text": "大阪でたこ焼きを食べたいです！",
        "audio_label": "Ingin Makan Takoyaki",
        "options": [
            {
                "label": "A",
                "text": "Takoyaki o tabemasenka",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Takoyaki o tabetai desu",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Takoyaki ga hoshii desu",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Takoyaki o tabemashita",
                "isCorrect": false
            }
        ],
        "explanation": "Akhiran ~masu diubah menjadi ~tai desu (Tabetai desu = Ingin makan).",
        "points": 100
    },
    {
        "id": 23,
        "lesson_id": 11,
        "question_number": 2,
        "badge_text": "Soal 11.2 • Rambu Larangan Memotret",
        "question": "Di depan pintu sebuah ruangan terdapat rambu bertuliskan 「撮影禁止」 (Satsuei Kinshi). Apa arti rambu tersebut?",
        "image_url": "img/comic_directions.svg",
        "audio_text": "館内は撮影禁止となっております。",
        "audio_label": "Rambu Dilarang Memotret",
        "options": [
            {
                "label": "A",
                "text": "Dilarang merokok",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Dilarang makan dan minum",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Dilarang memotret / merekam video",
                "isCorrect": true
            },
            {
                "label": "D",
                "text": "Pintu keluar",
                "isCorrect": false
            }
        ],
        "explanation": "撮影 (Satsuei) berarti pemotretan/perekaman dan 禁止 (Kinshi) berarti dilarang.",
        "points": 100
    },
    {
        "id": 24,
        "lesson_id": 12,
        "question_number": 1,
        "badge_text": "Soal 12.1 • Arah Belok Kiri",
        "question": "Jika warga lokal memberi petunjuk \"Hidari ni magatte kudasai\" (左に曲がってください), ke arah mana kamu harus berbelok?",
        "image_url": "img/comic_directions.svg",
        "audio_text": "あの角を左に曲がってください。",
        "audio_label": "Petunjuk Belok Kiri",
        "options": [
            {
                "label": "A",
                "text": "Jalan lurus",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Belok ke kanan",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Belok ke kiri",
                "isCorrect": true
            },
            {
                "label": "D",
                "text": "Putar balik",
                "isCorrect": false
            }
        ],
        "explanation": "左 (Hidari) berarti kiri, sedangkan 右 (Migi) berarti kanan.",
        "points": 100
    },
    {
        "id": 25,
        "lesson_id": 12,
        "question_number": 2,
        "badge_text": "Soal 12.2 • Memastikan Tujuan Kereta",
        "question": "Kalimat apa yang kamu tanyakan kepada petugas di peron untuk memastikan apakah kereta di depanmu menuju ke Tokyo?",
        "image_url": "img/comic_station.svg",
        "audio_text": "この電車は東京に行きますか？……はい、行きますよ。",
        "audio_label": "Memastikan Rute Kereta Tokyo",
        "options": [
            {
                "label": "A",
                "text": "Kono densha wa Tokyo ni ikimasu ka?",
                "isCorrect": true
            },
            {
                "label": "B",
                "text": "Tokyo wa nan-ji desu ka?",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Kippu wa doko desu ka?",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Tokyo ga hoshii desu",
                "isCorrect": false
            }
        ],
        "explanation": "Kono densha wa Tokyo ni ikimasu ka? berarti \"Apakah kereta ini pergi ke Tokyo?\".",
        "points": 100
    },
    {
        "id": 26,
        "lesson_id": 13,
        "question_number": 1,
        "badge_text": "Soal 13.1 • Waspada Kanji Babi",
        "question": "Kanji manakah pada label makanan Jepang yang berarti \"Daging Babi\"?",
        "image_url": "img/comic_konbini.svg",
        "audio_text": "豚肉（ぶたにく）は入っていません。鶏肉です。",
        "audio_label": "Memeriksa Kandungan Daging Babi",
        "options": [
            {
                "label": "A",
                "text": "牛肉 (Gyuniku)",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "鶏肉 (Toriniku)",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "豚肉 (Butaniku)",
                "isCorrect": true
            },
            {
                "label": "D",
                "text": "野菜 (Yasai)",
                "isCorrect": false
            }
        ],
        "explanation": "豚肉 (Butaniku) berarti daging babi.",
        "points": 100
    },
    {
        "id": 27,
        "lesson_id": 13,
        "question_number": 2,
        "badge_text": "Soal 13.2 • Pertanyaan Kasir Konbini",
        "question": "Saat membayar nasi kotak di minimarket Jepang, kasir bertanya \"Atatamemasu ka?\". Apa artinya?",
        "image_url": "img/comic_konbini.svg",
        "audio_text": "お弁当、温めますか？……はい、お願いします。",
        "audio_label": "Pertanyaan Kasir Microwave",
        "options": [
            {
                "label": "A",
                "text": "Butuh kantong plastik?",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Apakah makanannya mau dipanaskan?",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Punya kartu poin?",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Mau bayar tunai?",
                "isCorrect": false
            }
        ],
        "explanation": "Atatamemasu ka? menanyakan apakah makanan perlu dihangatkan di microwave.",
        "points": 100
    },
    {
        "id": 28,
        "lesson_id": 14,
        "question_number": 1,
        "badge_text": "Soal 14.1 • Kalimat Penyelamat Bahasa",
        "question": "Ketika lawan bicara orang Jepang berbicara terlalu cepat, kalimat apa yang kamu ucapkan untuk meminta mereka berbicara lebih pelan?",
        "image_url": "img/comic_emergency.svg",
        "audio_text": "すみません、ゆっくり話してください。",
        "audio_label": "Meminta Bicara Perlahan",
        "options": [
            {
                "label": "A",
                "text": "Yukkuri hanashite kudasai",
                "isCorrect": true
            },
            {
                "label": "B",
                "text": "Kore o kudasai",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Shichaku shitemo ii desu ka",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Okaikei onegaishimasu",
                "isCorrect": false
            }
        ],
        "explanation": "Yukkuri hanashite kudasai berarti \"Tolong bicara dengan perlahan\".",
        "points": 100
    },
    {
        "id": 29,
        "lesson_id": 14,
        "question_number": 2,
        "badge_text": "Soal 14.2 • Lapor Kehilangan ke Kouban",
        "question": "Jika kamu kehilangan barang di jalanan Jepang, tempat manakah yang harus kamu datangi untuk melapor ke polisi lokal?",
        "image_url": "img/comic_emergency.svg",
        "audio_text": "駅前の交番（こうばん）で落とし物の届けを出しましょう。",
        "audio_label": "Pos Polisi Lingkungan (Kouban)",
        "options": [
            {
                "label": "A",
                "text": "Konbini",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Kouban (交番)",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Genkan",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Kaisatsu",
                "isCorrect": false
            }
        ],
        "explanation": "Kouban adalah pos polisi lingkungan di Jepang.",
        "points": 100
    },
    {
        "id": 30,
        "lesson_id": 15,
        "question_number": 1,
        "badge_text": "Soal 15.1 • Pusat Elektronik & Anime Tokyo",
        "question": "Distrik manakah di Tokyo yang terkenal sebagai pusat barang elektronik sekaligus surga penggemar anime dan game?",
        "image_url": "img/comic_station.svg",
        "audio_text": "秋葉原はアニメやゲームの聖地として有名です。",
        "audio_label": "Pusat Subkultur Akihabara",
        "options": [
            {
                "label": "A",
                "text": "Asakusa",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Akihabara",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Dotonbori",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Arashiyama",
                "isCorrect": false
            }
        ],
        "explanation": "Akihabara adalah pusat elektronik dan subkultur anime/game di Tokyo.",
        "points": 100
    },
    {
        "id": 31,
        "lesson_id": 15,
        "question_number": 2,
        "badge_text": "Soal 15.2 • Keunikan Rusa Taman Nara",
        "question": "Apa keunikan terkenal dari rusa-rusa (Shika) yang ada di Taman Nara?",
        "image_url": "img/comic_souvenir.svg",
        "audio_text": "奈良の鹿は、おじぎをして鹿せんべいをおねだりしますよ。",
        "audio_label": "Rusa Membungkuk di Nara",
        "options": [
            {
                "label": "A",
                "text": "Bisa ikut membungkukkan kepala (Ojigi) sebelum diberi biskuit",
                "isCorrect": true
            },
            {
                "label": "B",
                "text": "Berwarna merah",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Hanya keluar saat salju",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Dipelihara di dalam gedung",
                "isCorrect": false
            }
        ],
        "explanation": "Rusa di Taman Nara terbiasa membungkukkan badan meniru pengunjung untuk meminta biskuit rusa.",
        "points": 100
    },
    {
        "id": 32,
        "lesson_id": 16,
        "question_number": 1,
        "badge_text": "Soal 16.1 • Musim Mekar Bunga Sakura",
        "question": "Jika kamu berkunjung ke Jepang pada bulan April untuk melihat mekarnya bunga Sakura, kamu datang pada musim apa?",
        "image_url": "img/comic_souvenir.svg",
        "audio_text": "春になると桜の花が美しく咲きます。",
        "audio_label": "Musim Semi (Haru)",
        "options": [
            {
                "label": "A",
                "text": "Natsu (Musim Panas)",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Aki (Musim Gugur)",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Fuyu (Musim Dingin)",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Haru (春 — Musim Semi)",
                "isCorrect": true
            }
        ],
        "explanation": "Bunga Sakura mekar pada musim semi (Haru) sekitar akhir Maret hingga April.",
        "points": 100
    },
    {
        "id": 33,
        "lesson_id": 16,
        "question_number": 2,
        "badge_text": "Soal 16.2 • Label Tombol Vending Machine",
        "question": "Saat membeli minuman di Vending Machine Jepang pada musim dingin, bagaimana cara memilih minuman kaleng yang disajikan dalam keadaan PANAS/HANGAT?",
        "image_url": "img/comic_souvenir.svg",
        "audio_text": "温かい飲み物は赤いボタンを押してくださいね。",
        "audio_label": "Memilih Minuman Hangat",
        "options": [
            {
                "label": "A",
                "text": "Memilih tombol berlabel Merah (あたたかい / Atatakai)",
                "isCorrect": true
            },
            {
                "label": "B",
                "text": "Memilih tombol berlabel Biru (冷たい / Tsumetai)",
                "isCorrect": false
            },
            {
                "label": "C",
                "text": "Semua minuman dijual dingin",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Memanaskan kaleng di atas kompor",
                "isCorrect": false
            }
        ],
        "explanation": "Label Merah (あたたかい / Atatakai) menandakan minuman disajikan hangat/panas dari dalam mesin, sedangkan label Biru (Tsumetai) untuk minuman dingin.",
        "points": 100
    },
    {
        "id": 34,
        "lesson_id": 16,
        "question_number": 3,
        "badge_text": "Soal 16.3 • Etika Berendam di Onsen",
        "question": "Apa aturan etika paling utama sebelum masuk berendam ke dalam kolam air panas Onsen di Jepang?",
        "image_url": "img/comic_hotel.svg",
        "audio_text": "温泉に入る前に、体をしっかり洗ってからお湯に入りましょう。",
        "audio_label": "Mandi Bersih Sebelum Masuk Onsen",
        "options": [
            {
                "label": "A",
                "text": "Memakai sepatu",
                "isCorrect": false
            },
            {
                "label": "B",
                "text": "Mencuci dan membilas seluruh tubuh hingga bersih di area pancuran sebelum masuk ke kolam",
                "isCorrect": true
            },
            {
                "label": "C",
                "text": "Menuangkan sabun ke dalam kolam",
                "isCorrect": false
            },
            {
                "label": "D",
                "text": "Merendam handuk di air kolam",
                "isCorrect": false
            }
        ],
        "explanation": "Setiap pengunjung wajib menyabuni dan membilas tubuh hingga bersih terlebih dahulu sebelum masuk ke kolam Onsen.",
        "points": 100
    }
]
JSON
            , true);

        foreach ($questsData as $q) {
            LessonQuest::create([
                'id' => $q['id'],
                'lesson_id' => $q['lesson_id'],
                'question_number' => $q['question_number'],
                'badge_text' => $q['badge_text'],
                'question' => $q['question'],
                'image_url' => $q['image_url'],
                'audio_text' => $q['audio_text'],
                'audio_label' => $q['audio_label'],
                'options' => $q['options'],
                'explanation' => $q['explanation'],
                'points' => $q['points'],
            ]);
        }
    }
}
