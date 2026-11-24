@extends('layouts.app')

@section('title', 'Kosakata - SIJapanese')

@section('content')
    <!-- VOCABULARY PAGE -->
    <div id="page-vocabulary" class="page active">
      <div class="page-header yellow-header">
        <div class="page-header-content">
          <button class="back-btn" onclick="handleVocabBack()">
            <svg viewBox="0 0 24 24" class="svg-icon-mini"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            <span>Kembali</span>
          </button>
          <div class="page-title-wrap">
            <h1>Kosakata <span class="sub-title">Bahasa Jepang</span></h1>
            <p>Kosakata esensial harian dengan audio, flashcard, dan kuis pemahaman.</p>
          </div>
          <div class="page-mode-toggle">
            <button class="mode-btn active" id="btn-vocab-mode-explore" onclick="switchVocabMode('explore')">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
              <span>Kamus</span>
            </button>
            <button class="mode-btn" id="btn-vocab-mode-flashcard" onclick="switchVocabMode('flashcard')">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="m9 8 6 4-6 4Z"/></svg>
              <span>Flashcard</span>
            </button>
            <button class="mode-btn" id="btn-vocab-mode-quiz" onclick="switchVocabMode('quiz')">
              <svg viewBox="0 0 24 24" class="svg-icon-mini"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
              <span>Kuis</span>
            </button>
          </div>
        </div>
      </div>

      <!-- VIEW 1: KAMUS & EKSPLORASI -->
      <div id="vocab-view-explore" class="vocab-mode-view">
        <div class="vocab-explore-controls">
          <div class="vocab-search-wrap">
            <input type="text" id="vocab-search-input" class="vocab-search-input" placeholder="Cari kanji, hiragana, romaji, atau arti bahasa Indonesia..." oninput="handleVocabSearch(this.value)" />
            <button type="button" class="vocab-search-clear-btn" onclick="clearVocabSearch()">Reset</button>
          </div>
          <div class="vocab-categories-bar" id="vocab-categories-bar"></div>
          <div class="vocab-results-summary" id="vocab-results-summary"></div>
        </div>
        <div class="vocab-grid" id="vocab-grid"></div>
      </div>

      <!-- VIEW 2: FLASHCARD AUDIO -->
      <div id="vocab-view-flashcard" class="vocab-mode-view hidden">
        <div class="vocab-flashcard-container">
          <div class="vocab-flashcard-header">
            <div class="vocab-deck-selector-row" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end;">
              <div style="flex: 1; min-width: 200px;">
                <label class="vocab-control-label">Pilih Kategori Deck:</label>
                <select id="vocab-flashcard-deck-select" class="vocab-select-control" onchange="changeFlashcardDeck(this.value)">
                  <option value="all" selected>Semua Kosakata</option>
                  <option value="greetings">Salam &amp; Sapaan</option>
                  <option value="questions">Kata Tanya &amp; Bertanya</option>
                  <option value="food">Makanan &amp; Minuman</option>
                  <option value="verbs">Kata Kerja Harian</option>
                  <option value="adjectives">Kata Sifat &amp; Kondisi</option>
                  <option value="school">Sekolah &amp; Benda Kelas</option>
                  <option value="numbers_time">Angka, Hari &amp; Waktu</option>
                  <option value="family">Keluarga</option>
                  <option value="places">Tempat &amp; Transportasi</option>
                </select>
              </div>
              <div style="min-width: 140px;">
                <label class="vocab-control-label">Target Hafalan:</label>
                <select id="vocab-flashcard-batch-select" class="vocab-select-control" onchange="changeFlashcardBatch(this.value)">
                  <option value="15">15 Kartu</option>
                  <option value="30" selected>30 Kartu</option>
                  <option value="45">45 Kartu</option>
                  <option value="60">60 Kartu</option>
                  <option value="all">Semua Kartu</option>
                </select>
              </div>
            </div>
            <div class="vocab-flashcard-progress-bar-wrap">
              <div class="vocab-flashcard-progress-info">
                <div style="display: flex; align-items: center; gap: 8px;">
                  <span id="flashcard-round-badge" style="font-size: 0.75rem; font-weight: 700; padding: 2px 8px; border-radius: 50px; background: #EFF6FF; color: #1D4ED8;">Putaran 1</span>
                  <span id="flashcard-counter-text">Sisa 0 dari 0 kartu</span>
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                  <span style="font-size:0.75rem; font-weight:700; padding:2px 8px; border-radius:50px; background:#DCFCE7; color:#15803D;"><strong id="flashcard-mastered-text">0 Dikuasai</strong></span>
                  <span style="font-size:0.75rem; font-weight:700; padding:2px 8px; border-radius:50px; background:#FEF3C7; color:#B45309;"><strong id="flashcard-review-badge">0 Perlu Ulang</strong></span>
                </div>
              </div>
              <div class="vocab-progress-track">
                <div class="vocab-progress-fill" id="flashcard-progress-fill" style="width:0%"></div>
              </div>
            </div>
          </div>

          <!-- THE FLIP CARD -->
          <div class="vocab-card-scene" onclick="flipFlashcard()">
            <div class="vocab-flipper" id="vocab-flipper">
              <!-- FRONT -->
              <div class="vocab-flashcard-side vocab-flashcard-front">
                <div class="vocab-flashcard-badge-row">
                  <span class="vocab-level-chip" id="flash-front-level">N5</span>
                  <span class="vocab-tap-hint">Klik untuk Membalik</span>
                </div>
                <div class="vocab-flashcard-main-jp" id="flash-front-jp">ã‚ãŸã—</div>
                <div class="vocab-flashcard-sub-kana" id="flash-front-kana"></div>
                <div class="vocab-flashcard-romaji" id="flash-front-romaji">watashi</div>
                <button type="button" class="btn-flashcard-audio" onclick="event.stopPropagation(); playFlashcardAudio()">
                  <span>Dengar Pelafalan Audio</span>
                </button>
              </div>

              <!-- BACK -->
              <div class="vocab-flashcard-side vocab-flashcard-back">
                <div class="vocab-flashcard-badge-row">
                  <span class="vocab-level-chip" id="flash-back-level">N5</span>
                  <span class="vocab-tap-hint">Sisi Terjemahan</span>
                </div>
                <div class="vocab-flashcard-meaning" id="flash-back-meaning">Saya / Aku</div>
                <div class="vocab-flashcard-example-box">
                  <div class="vocab-example-jp" id="flash-back-example-jp">ã‚ãŸã— ã¯ ãŒãã›ã„ ã§ã™ã€‚</div>
                  <div class="vocab-example-id" id="flash-back-example-id">Saya adalah murid.</div>
                </div>
                <button type="button" class="btn-flashcard-audio" onclick="event.stopPropagation(); playFlashcardAudio()">
                  <span>Dengar Pelafalan Audio</span>
                </button>
              </div>
            </div>
          </div>

          <!-- ACTION CONTROLS -->
          <div class="vocab-flashcard-actions">
            <button type="button" class="btn-flash-nav" onclick="prevFlashcard()">
              <span>Sebelumnya</span>
            </button>
            <button type="button" class="btn-flash-flip" onclick="flipFlashcard()">
              <span>Balik Kartu</span>
            </button>
            <button type="button" class="btn-flash-review" onclick="markFlashcardReview()">
              <span>Belum Hafal</span>
            </button>
            <button type="button" class="btn-flash-master" onclick="markFlashcardMastered()">
              <span>Sudah Hafal</span>
            </button>
            <button type="button" class="btn-flash-nav" onclick="nextFlashcard()">
              <span>Selanjutnya</span>
            </button>
          </div>

          <!-- QUIZLET-STYLE ROUND CHECKPOINT CARD (JIKA ADA KARTU BELUM HAFAL) -->
          <div id="vocab-flashcard-checkpoint" class="vocab-flashcard-checkpoint hidden" style="background: var(--card); border: 2px solid var(--border); border-radius: 12px; padding: 32px 24px; text-align: center; margin-top: 10px; box-shadow: 0 12px 32px rgba(45,37,32,0.08);">
            <div style="width: 68px; height: 68px; border-radius: 50%; background: #FEF3C7; color: #D97706; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
              <svg viewBox="0 0 24 24" style="width: 34px; height: 34px; fill: none; stroke: currentColor; stroke-width: 2.3; stroke-linecap: round; stroke-linejoin: round;"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <span style="display: inline-block; padding: 4px 14px; border-radius: 50px; background: #FEF3C7; color: #B45309; font-size: 0.8rem; font-weight: 700; margin-bottom: 10px;">PUTARAN <span id="flash-checkpoint-round-num">1</span> SELESAI</span>
            <h2 style="font-size: 1.45rem; font-weight: 700; color: #2F2620; margin-bottom: 8px;">Progres Bagus! Mari Tuntaskan Sisanya</h2>
            <p style="font-size: 0.92rem; color: #6E6157; max-width: 480px; margin: 0 auto 20px; line-height: 1.5;">Kamu telah menyelesaikan kartu di putaran ini. Yuk fokus ulangi sisa kartu yang belum hafal sampai semuanya tuntas 100%!</p>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; max-width: 400px; margin: 0 auto 24px;">
              <div style="background: #DCFCE7; padding: 14px 12px; border-radius: 12px; border: 1px solid #86EFAC;">
                <span style="font-size: 0.75rem; color: #15803D; font-weight: 700; display: block; margin-bottom: 4px;">Sudah Hafal</span>
                <strong id="flash-checkpoint-mastered-count" style="font-size: 1.45rem; color: #166534;">0 Kartu</strong>
              </div>
              <div style="background: #FEF2F2; padding: 14px 12px; border-radius: 12px; border: 1px solid #FECACA;">
                <span style="font-size: 0.75rem; color: #B91C1C; font-weight: 700; display: block; margin-bottom: 4px;">Perlu Diulang</span>
                <strong id="flash-checkpoint-unmastered-count" style="font-size: 1.45rem; color: #991B1B;">0 Kartu</strong>
              </div>
            </div>

            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
              <button type="button" class="btn-primary" onclick="continueFlashcardNextRound()" style="padding: 12px 24px; font-weight: 700; border-radius: 12px;">
                <span>Lanjutkan Sisa <span id="flash-checkpoint-next-count">0</span> Kartu</span>
              </button>
              <button type="button" class="btn-secondary" onclick="restartCurrentFlashcardDeck()" style="padding: 12px 20px; font-weight: 700; border-radius: 12px;">
                <span>Ulangi Semua Dari Awal</span>
              </button>
            </div>
          </div>

          <!-- QUIZLET-STYLE COMPLETION CARD (OTOMATIS MASUK DATABASE GURU) -->
          <div id="vocab-flashcard-complete" class="vocab-flashcard-complete hidden" style="background: var(--card); border: 2px solid var(--border); border-radius: 12px; padding: 36px 24px; text-align: center; margin-top: 10px; box-shadow: 0 12px 32px rgba(45,37,32,0.08);">
            <div style="width: 72px; height: 72px; border-radius: 50%; background: #DCFCE7; color: #16A34A; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
              <svg viewBox="0 0 24 24" style="width: 38px; height: 38px; fill: none; stroke: currentColor; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <span style="display: inline-block; padding: 5px 16px; border-radius: 50px; background: #DCFCE7; color: #15803D; font-size: 0.8rem; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 12px;">SELESAI 100% &bull; TERSIMPAN KE DATABASE GURU</span>
            <h2 style="font-size: 1.55rem; font-weight: 700; color: #2F2620; margin-bottom: 8px;">Semua Kartu Berhasil Dikuasai</h2>
            <p style="font-size: 0.95rem; color: #6E6157; max-width: 480px; margin: 0 auto 24px; line-height: 1.55;">Seluruh kosakata pada set ini selesai dihafal. Kartu yang belum hafal telah diulang hingga tuntas, dan hasil latihan tercatat di sistem.</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 14px; max-width: 520px; margin: 0 auto 28px;">
              <div style="background: var(--card-warm); padding: 16px 12px; border-radius: 12px; border: 1px solid var(--border);">
                <span style="font-size: 0.75rem; color: #6E6157; font-weight: 700; display: block; margin-bottom: 4px;">Total Kosakata</span>
                <strong id="flash-result-total" style="font-size: 1.45rem; color: #2F2620;">0 Kartu</strong>
              </div>
              <div style="background: var(--card-warm); padding: 16px 12px; border-radius: 12px; border: 1px solid var(--border);">
                <span style="font-size: 0.75rem; color: #6E6157; font-weight: 700; display: block; margin-bottom: 4px;">Pengulangan</span>
                <strong id="flash-result-reviews" style="font-size: 1.45rem; color: #D97706;">0x Ulang</strong>
              </div>
              <div style="background: var(--card-warm); padding: 16px 12px; border-radius: 12px; border: 1px solid var(--border);">
                <span style="font-size: 0.75rem; color: #6E6157; font-weight: 700; display: block; margin-bottom: 4px;">Tingkat Kuasai</span>
                <strong id="flash-result-points" style="font-size: 1.45rem; color: #16A34A;">100%</strong>
              </div>
            </div>

            <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
              <button type="button" class="btn-primary" onclick="restartCurrentFlashcardDeck()" style="padding: 12px 24px; font-weight: 700; border-radius: 12px;">
                <span>Ulangi Deck Ini</span>
              </button>
              <button type="button" class="btn-secondary" onclick="switchVocabMode('explore')" style="padding: 12px 24px; font-weight: 700; border-radius: 12px;">
                <span>Buka Kamus</span>
              </button>
              <button type="button" class="btn-secondary" onclick="switchVocabMode('quiz')" style="padding: 12px 24px; font-weight: 700; border-radius: 12px;">
                <span>Lanjut ke Kuis</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- VIEW 3: LATIHAN & KUIS KOSAKATA -->
      <div id="vocab-view-quiz" class="vocab-mode-view hidden">
        <!-- LOBBY -->
        <div id="vocab-quiz-lobby" class="vocab-quiz-lobby">
          <div class="vocab-quiz-intro-card">
            <span class="badge-pill-brand">EVALUASI AKADEMIK</span>
            <h2>Latihan &amp; Kuis Kosakata Interaktif</h2>
            <p>Uji penguasaan kosakata melalui kuis pilihan ganda. Nilai latihan otomatis tercatat di laporan Guru.</p>
          </div>

          <div class="vocab-quiz-settings-bar" style="background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
              <label for="vocab-quiz-count-select" style="font-size: 0.88rem; font-weight: 700; color: var(--text);">Jumlah Soal per Paket:</label>
              <select id="vocab-quiz-count-select" class="vocab-select-control" style="padding: 6px 14px; font-weight: 700; border-radius: 10px;">
                <option value="10">10 Soal (Cepat)</option>
                <option value="15" selected>15 Soal (Standar)</option>
                <option value="30">30 Soal (Mendalam)</option>
                <option value="45">45 Soal</option>
                <option value="60">60 Soal</option>
                <option value="all">Semua Soal Tersedia</option>
              </select>
            </div>
            <div id="vocab-quiz-resume-badge" class="hidden" style="display: flex; align-items: center; gap: 8px;">
              <span style="font-size: 0.78rem; font-weight: 700; padding: 4px 10px; border-radius: 50px; background: #FEF3C7; color: #B45309;">Ada sesi kuis tersimpan</span>
              <button type="button" onclick="resumeSavedQuizSession()" style="padding: 5px 14px; font-size: 0.82rem; font-weight: 700; border-radius: 8px; background: #C6533E; color: #FFF; border: none; cursor: pointer;">Lanjutkan</button>
            </div>
          </div>

          <div class="vocab-quiz-packets-grid">
            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('greetings')">
              <div class="vocab-packet-badge">SALAM &amp; SAPAAN</div>
              <h3>Salam &amp; Ungkapan Sehari-hari</h3>
              <p>10 Soal pemahaman salam pagi, terima kasih, perkenalan, dan etika.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('questions')">
              <div class="vocab-packet-badge">KATA TANYA</div>
              <h3>Pola &amp; Kata Tanya Fondasi</h3>
              <p>10 Soal penggunaan apa, siapa, di mana, kapan, kenapa, dan berapa.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('food')">
              <div class="vocab-packet-badge">KULINER</div>
              <h3>Makanan &amp; Minuman N5</h3>
              <p>10 Soal seputar hidangan, minuman, memesan makanan, dan rasa.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('verbs')">
              <div class="vocab-packet-badge">KATA KERJA</div>
              <h3>Kata Kerja Harian (Doushi)</h3>
              <p>10 Soal pemahaman makan, minum, pergi, melihat, menulis, dll.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('adjectives')">
              <div class="vocab-packet-badge">KATA SIFAT</div>
              <h3>Kata Sifat Dasar (Keiyoushi)</h3>
              <p>10 Soal antonim, rasa makanan, kondisi, dan sifat benda.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('school')">
              <div class="vocab-packet-badge">SEKOLAH</div>
              <h3>Sekolah &amp; Benda Kelas</h3>
              <p>10 Soal seputar alat tulis, ruang kelas, guru, dan teman belajar.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('numbers_time')">
              <div class="vocab-packet-badge">ANGKA &amp; WAKTU</div>
              <h3>Angka, Hari &amp; Waktu</h3>
              <p>10 Soal menghitung angka, harga Yen, jam, dan nama-nama hari.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>

            <div class="vocab-packet-card" onclick="selectVocabQuizPacket('mixed')">
              <div class="vocab-packet-badge">TANTANGAN</div>
              <h3>Campuran Semua Kosakata</h3>
              <p>10 Soal acak komprehensif dari seluruh perbendaharaan kosakata.</p>
              <div class="vocab-packet-footer">
                <span class="packet-kkm">KKM: 70</span>
                <span class="btn-packet-start">Mulai Latihan</span>
              </div>
            </div>
          </div>
        </div>

        <!-- ACTIVE QUIZ PLAY -->
        <div id="vocab-quiz-play" class="vocab-quiz-play hidden">
          <div class="vocab-quiz-header-bar">
            <div class="vocab-quiz-status-col">
              <span class="vocab-quiz-packet-name" id="vocab-quiz-packet-title">Paket: JLPT N5</span>
              <span class="vocab-quiz-step-info" id="vocab-quiz-step-text">Soal 1 dari 10</span>
            </div>
            <div class="vocab-quiz-score-badge">
              <span>Nilai Sementara: </span>
              <strong id="vocab-quiz-live-score">0</strong>
            </div>
            <button type="button" class="btn-vocab-quiz-quit" onclick="quitVocabQuiz()">Keluar Latihan</button>
          </div>

          <div class="vocab-quiz-progress-bar-wrap">
            <div class="vocab-quiz-progress-fill" id="vocab-quiz-progress-fill" style="width:10%"></div>
          </div>

          <div class="vocab-quiz-question-box">
            <div class="vocab-quiz-type-badge" id="vocab-q-type-badge">Tebak Arti Kosakata</div>
            <div class="vocab-quiz-prompt" id="vocab-q-prompt">Apa arti dari kosakata bahasa Jepang berikut?</div>
            
            <div class="vocab-quiz-target-word-wrap">
              <div class="vocab-quiz-main-jp" id="vocab-q-main-jp">ã›ã‚“ã›ã„</div>
              <div class="vocab-quiz-sub-reading" id="vocab-q-sub-reading">sensei</div>
              <button type="button" class="btn-quiz-audio-play" id="btn-quiz-audio" onclick="playQuizTargetAudio()">
                <span>Dengar Audio Pelafalan</span>
              </button>
            </div>

            <div class="vocab-quiz-options-grid" id="vocab-quiz-options-container"></div>

            <div class="vocab-quiz-feedback-box" id="vocab-quiz-feedback-box"></div>
          </div>
        </div>

        <!-- QUIZ RESULT -->
        <div id="vocab-quiz-result" class="vocab-quiz-result hidden">
          <div class="vocab-result-card">
            <span class="vocab-result-pill" id="vocab-result-grade-pill">Grade A - Sangat Baik</span>
            <h2 class="vocab-result-title" id="vocab-result-heading">Latihan Selesai!</h2>
            <div class="vocab-result-score-circle">
              <div class="vocab-result-number" id="vocab-result-score-val">90</div>
              <div class="vocab-result-denom">/ 100</div>
            </div>
            <div class="vocab-result-stats-row">
              <div class="result-stat-col">
                <span class="stat-col-label">Jawaban Benar</span>
                <span class="stat-col-val text-green" id="vocab-result-correct-count">9 Soal</span>
              </div>
              <div class="result-stat-col">
                <span class="stat-col-label">Jawaban Salah</span>
                <span class="stat-col-val text-red" id="vocab-result-wrong-count">1 Soal</span>
              </div>
              <div class="result-stat-col">
                <span class="stat-col-label">Predikat Nilai</span>
                <span class="stat-col-val text-amber" id="vocab-result-points-val">Grade A</span>
              </div>
              <div class="result-stat-col">
                <span class="stat-col-label">Status Kelulusan</span>
                <span class="stat-col-val" id="vocab-result-status-text">LULUS</span>
              </div>
            </div>
            <div class="vocab-result-note">
              <span>Hasil penilaian ini telah disinkronkan ke rekapitulasi evaluasi Guru.</span>
            </div>
            <div class="vocab-result-actions">
              <button type="button" class="btn-result-review-missed hidden" id="btn-quiz-retry-missed" onclick="retryMissedVocabQuiz()" style="background: #C6533E; color: #FFFFFF; font-weight: 700; padding: 12px 20px; border-radius: 12px; border: none; cursor: pointer;">
                <span>Latih Soal yang Salah Saja (<span id="quiz-missed-count-badge">0</span> Soal)</span>
              </button>
              <button type="button" class="btn-result-restart" onclick="retryCurrentVocabQuiz()">
                <span>Ulangi Kuis Ini</span>
              </button>
              <button type="button" class="btn-result-change-packet" onclick="backToVocabLobby()">
                <span>Pilih Paket Latihan Lain</span>
              </button>
              <button type="button" class="btn-result-back-explore" onclick="switchVocabMode('explore')">
                <span>Kembali ke Kamus</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
