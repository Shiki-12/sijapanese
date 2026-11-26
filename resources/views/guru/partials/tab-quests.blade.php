
        <!-- ==============================================
         TAB 3: BANK SOAL QUEST & KUIS INTERAKTIF
         ============================================== -->
    <div class="guru-tab-content" id="guru-tab-quests">
      <div class="master-card" style="padding-top: 1rem;">
        <div class="master-card-header" style="margin-bottom: 0.9rem; padding-bottom: 0.75rem;">
          <div class="master-card-title">
            <h3>Bank Soal Quest Interaktif Berhadiah Poin</h3>
            <p>Kelola pertanyaan kuis, pilihan jawaban, kunci nilai, dan pembahasan materi.</p>
          </div>
          <button class="btn-guru-primary btn-add-quest-main" onclick="openAddQuestModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <span>Buat Soal Quest Baru</span>
          </button>
        </div>

        <!-- STICKY FILTER BAR -->
        <div class="quest-sticky-filterbar" id="quest-sticky-filterbar">
          <div class="quest-search-field">
            <input type="text" id="search-quest-input" class="form-control" placeholder="Cari pertanyaan, opsi, pembahasan..." oninput="filterQuests()" />
          </div>
          <div class="quest-filter-field">
            <label for="filter-quest-lesson">Modul:</label>
            <select id="filter-quest-lesson" onchange="filterQuests()" class="form-control" style="font-size:0.82rem; padding:0.35rem 0.65rem;">
              <option value="all">Semua Modul ({{ $quests->count() }})</option>
              @foreach($lessons as $les)
              <option value="{{ $les->id }}">{{ $les->title }} ({{ strtoupper($les->level->code ?? 'N5') }})</option>
              @endforeach
            </select>
          </div>
          <div class="quest-filter-field">
            <label for="filter-quest-type">Tipe:</label>
            <select id="filter-quest-type" onchange="filterQuests()" class="form-control" style="font-size:0.82rem; padding:0.35rem 0.65rem;">
              <option value="all">Semua Tipe</option>
              <option value="image">Ada Gambar</option>
              <option value="text">Teks Saja</option>
            </select>
          </div>
          <div class="quest-filter-field">
            <label for="sort-quest-select">Sortir:</label>
            <select id="sort-quest-select" onchange="filterQuests()" class="form-control" style="font-size:0.82rem; padding:0.35rem 0.65rem;">
              <option value="default">Urutan Bawaan</option>
              <option value="points-desc">Poin Terbesar</option>
              <option value="points-asc">Poin Terkecil</option>
              <option value="question-asc">Pertanyaan (A - Z)</option>
            </select>
          </div>
          <div class="quest-results-badge">
            <span id="quest-count-display">{{ $quests->count() }}</span> Soal
          </div>
          <button type="button" class="btn-quest-reset" id="btn-reset-quest-filter" onclick="resetQuestFilters()" title="Reset semua filter pencarian">
            Reset
          </button>
        </div>

        <!-- DAFTAR SOAL DALAM ACCORDION RINGKAS (<details>/<summary>) -->
        <div id="quest-list-container">
          @forelse($quests as $q)
          <details class="quest-compact-item quest-admin-item"
                   id="quest-item-{{ $q->id }}"
                   name="quest-accordion"
                   data-id="{{ $q->id }}"
                   data-lesson-id="{{ $q->lesson_id }}"
                   data-points="{{ $q->points }}"
                   data-has-img="{{ !empty($q->image_url) ? 'image' : 'text' }}"
                   data-question="{{ strtolower($q->question) }}"
                   data-order="{{ $q->order_num ?? $loop->iteration }}">
            <summary class="quest-row-summary" aria-label="Soal #{{ $loop->iteration }}: {{ \Illuminate\Support\Str::limit($q->question, 60) }}">
              <div class="quest-summary-left">
                <span class="quest-num-col">#{{ $loop->iteration }}</span>
                <div class="quest-summary-content">
                  <div class="quest-summary-title">{{ $q->question }}</div>
                  <div class="quest-summary-tags">
                    <span class="quest-badge-modul">{{ $q->lesson->title ?? 'Pelajaran' }} ({{ strtoupper($q->lesson->level->code ?? 'N5') }})</span>
                    @if(!empty($q->image_url))
                    <span class="quest-badge-type">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                      <span>Ada Gambar</span>
                    </span>
                    @else
                    <span class="quest-badge-type">
                      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                      <span>Teks Saja</span>
                    </span>
                    @endif
                    <span class="quest-badge-points">{{ $q->points }} Poin</span>
                  </div>
                </div>
              </div>
              <div class="quest-summary-right">
                <span class="quest-toggle-pill">
                  <span class="toggle-text">Detail</span>
                  <svg class="quest-chevron" viewBox="0 0 20 20" fill="currentColor" width="14" height="14"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                </span>
              </div>
            </summary>

            <div class="quest-expanded-body">
              @if(!empty($q->image_url))
              <div class="quest-media-row">
                <div class="quest-thumb-fixed" title="Pratinjau gambar kuis">
                  <img src="{{ asset($q->image_url) }}" alt="Ilustrasi Soal" loading="lazy" width="160" height="110" />
                </div>
              </div>
              @endif

              @if(!empty($q->audio_text))
              <div class="quest-audio-row">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
                <span><strong>Audio {{ $q->audio_label ?: 'Chokai' }}:</strong> {{ \Illuminate\Support\Str::limit($q->audio_text, 70) }}</span>
              </div>
              @endif

              <!-- Opsi Pilihan Ganda -->
              <div class="quest-options-compact-grid">
                @foreach($q->options ?? [] as $idx => $opt)
                @php
                  $lbl = !empty($opt['label']) ? $opt['label'] : chr(65 + $idx);
                  $isCorr = !empty($opt['isCorrect']);
                @endphp
                <div class="quest-opt-pill {{ $isCorr ? 'is-correct' : '' }}">
                  <span class="opt-prefix">{{ $lbl }}.</span>
                  <span class="opt-val">{{ $opt['text'] }}</span>
                  @if($isCorr)
                  <span class="opt-correct-tag">
                    <svg viewBox="0 0 20 20" fill="currentColor" width="12" height="12"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                    <span>Benar</span>
                  </span>
                  @endif
                </div>
                @endforeach
              </div>

              @if(!empty($q->explanation))
              <div class="quest-explanation-box">
                <strong style="color:var(--guru-text);">Penjelasan:</strong> {{ $q->explanation }}
              </div>
              @endif

              <!-- Tombol Aksi (Target Sentuh 44px) -->
              <div class="quest-row-actions">
                <button type="button" class="btn-quest-touch btn-quest-touch-edit" onclick="openEditQuestModal({{ $q->id }})">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                  <span>Ubah Soal</span>
                </button>
                <button type="button" class="btn-quest-touch btn-quest-touch-delete" onclick="deleteQuest({{ $q->id }})">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                  <span>Hapus</span>
                </button>
              </div>
            </div>
          </details>
          @empty
          <div style="text-align:center; padding:3rem 2rem; color:var(--guru-text-muted); background:#FFFFFF; border-radius:12px; border:1px dashed var(--guru-border);">
            <p style="font-size:1.1rem; font-weight:700; margin-bottom:0.5rem; color:var(--guru-text);">Belum ada soal kuis yang terpasang.</p>
            <p style="font-size:0.88rem; margin-bottom:1.2rem; color:var(--guru-text-soft);">Klik tombol di bawah untuk menambah tantangan kuis baru untuk siswa.</p>
            <button class="btn-guru-primary" onclick="openAddQuestModal()">+ Buat Soal Quest Baru</button>
          </div>
          @endforelse
        </div>

        <!-- KONTROL PAGINASI SISI KLIEN (20 BARIS PER HALAMAN) -->
        <div class="quest-pagination-bar" id="quest-pagination-bar" style="display:none;">
          <button type="button" class="btn-page-ctrl" id="btn-quest-prev" onclick="changeQuestPage(-1)">
            <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
            <span>Sebelumnya</span>
          </button>
          <span class="page-info-label" id="quest-page-info">Halaman 1</span>
          <button type="button" class="btn-page-ctrl" id="btn-quest-next" onclick="changeQuestPage(1)">
            <span>Berikutnya</span>
            <svg width="15" height="15" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
          </button>
        </div>
      </div>
    </div>
