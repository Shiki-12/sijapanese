
    <!-- ==============================================
         TAB 2: MANAJEMEN MODUL PELAJARAN
         ============================================== -->
    <div class="guru-tab-content" id="guru-tab-lessons">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Daftar Modul Kurikulum Bahasa Jepang</h3>
          </div>
          <button class="btn-guru-primary" onclick="openAddLessonModal()">
            <span>+ Tambah Modul Baru</span>
          </button>
        </div>

        <!-- TOOLBAR PENCARIAN & FILTER MODUL -->
        <div class="master-toolbar-row">
          <div class="toolbar-search-box">
            <input type="text" id="search-lesson-input" class="form-control" placeholder="Cari judul modul, nomor, materi..." oninput="filterLessonsTable()" />
          </div>
          <div class="toolbar-filter-group">
            <label>Filter Level:</label>
            <select id="filter-lesson-level" class="form-control" onchange="filterLessonsTable()">
              <option value="all">Semua Level Materi</option>
              @foreach($levels as $lvl)
              <option value="{{ strtolower($lvl->code) }}">{{ strtoupper($lvl->code) }} - {{ $lvl->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="toolbar-filter-group">
            <label>Sortir:</label>
            <select id="sort-lesson-select" class="form-control" onchange="filterLessonsTable()">
              <option value="order-asc">Nomor Modul (Urut)</option>
              <option value="title-asc">Judul Modul (A - Z)</option>
              <option value="title-desc">Judul Modul (Z - A)</option>
              <option value="est-asc">Estimasi Cepat</option>
              <option value="est-desc">Estimasi Terlama</option>
              <option value="quests-desc">Soal Terbanyak</option>
            </select>
          </div>
          <div class="toolbar-count-badge">
            Menampilkan <span id="lesson-count-display">{{ $lessons->count() }}</span> Modul
          </div>
        </div>

        <div class="guru-table-wrap">
          <table class="guru-table" id="lessons-table">
            <thead>
              <tr>
                <th style="width:50px;">No</th>
                <th>Level</th>
                <th>Judul Modul</th>
                <th>Komik &amp; Audio Pembahasan</th>
                <th>Estimasi</th>
                <th>Badge</th>
                <th>Soal</th>
                <th style="text-align:right;">Aksi</th>
              </tr>
            </thead>
            <tbody id="lessons-table-body">
              @forelse($lessons as $les)
              <tr id="lesson-row-{{ $les->id }}" class="lesson-table-row" data-id="{{ $les->id }}" data-num="{{ $les->lesson_number }}" data-level="{{ strtolower($les->level->code ?? 'n5') }}" data-title="{{ strtolower($les->title) }}" data-sub="{{ strtolower($les->subtitle ?? '') }}" data-est="{{ $les->est_minutes ?? 0 }}" data-quests="{{ $les->quests->count() }}">
                <td><strong>{{ $les->lesson_number }}</strong></td>
                <td>
                  <span class="level-code-badge" style="background:{{ $les->level->accent_color ?? 'var(--guru-primary)' }}; font-size:0.7rem;">
                    {{ strtoupper($les->level->code ?? 'N5') }}
                  </span>
                </td>
                <td>
                  <strong style="font-size:0.95rem; color:var(--guru-text);">{{ $les->title }}</strong>
                  <div style="font-size:0.78rem; color:var(--guru-text-soft); margin-top:0.15rem;">{{ $les->subtitle }}</div>
                  @if(!empty($les->mascot_tip))
                  <div style="font-size:0.74rem; color:var(--guru-text); margin-top:0.35rem; background:#FAF8F5; border:1px solid var(--guru-border-soft); padding:0.35rem 0.65rem; border-radius:8px; max-width:320px;">
                    <strong style="color:var(--guru-primary);">Sensei Tanaka:</strong> {{ \Illuminate\Support\Str::limit($les->mascot_tip, 65) }}
                  </div>
                  @endif
                </td>
                <td>
                  <div style="display:flex; align-items:center; gap:0.6rem;">
                    @if(!empty($les->comic_image))
                    <div style="width:70px; height:46px; border-radius:8px; overflow:hidden; border:1px solid var(--guru-border); background:#FAF8F5; flex-shrink:0;">
                      <img src="{{ asset($les->comic_image) }}" alt="Komik Modul" style="width:100%; height:100%; object-fit:cover;" />
                    </div>
                    @else
                    <span style="font-size:0.72rem; color:var(--guru-text-muted); background:#FAF8F5; border:1px solid var(--guru-border-soft); padding:0.2rem 0.5rem; border-radius:6px;">Komik Bawaan</span>
                    @endif
                    <div>
                      @if(!empty($les->audio_text))
                      <span style="font-size:0.72rem; font-weight:700; background:#FAF5F2; color:var(--guru-primary); border:1px solid #F1D6CF; padding:0.2rem 0.55rem; border-radius:12px; display:inline-block;">
                        Audio {{ \Illuminate\Support\Str::limit($les->audio_label ?: 'Audio Komik', 18) }}
                      </span>
                      @else
                      <span style="font-size:0.72rem; color:var(--guru-text-muted);">Tanpa Audio</span>
                      @endif
                    </div>
                  </div>
                </td>
                <td style="font-size:0.85rem; font-weight:700; color:var(--guru-text-soft);">{{ $les->est_minutes }} Menit</td>
                <td>
                  <span class="materi-card-badge {{ $les->badge_class }}">{{ $les->badge }}</span>
                </td>
                <td><strong style="color:var(--guru-text);">{{ $les->quests->count() }}</strong> <span style="color:var(--guru-text-soft); font-size:0.82rem;">Soal</span></td>
                <td style="text-align:right;">
                  <button type="button" class="btn-table-edit" onclick="openEditLessonModal({{ $les->id }})">
                    <span>Edit</span>
                  </button>
                  <button type="button" class="btn-table-delete" onclick="deleteLesson({{ $les->id }}, '{{ addslashes($les->title) }}')">
                    Hapus
                  </button>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" style="text-align:center; padding:2rem; color:#94A3B8;">
                  Belum ada modul pelajaran. Silakan klik tombol "+ Tambah Modul Baru".
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
