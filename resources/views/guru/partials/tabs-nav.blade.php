    <!-- TAB NAVIGASI UTAMA -->
    <div class="guru-tabs-nav">
      <button class="guru-tab-btn active" data-tab="levels" onclick="switchGuruTab('levels', this)">
        <span class="tab-text">Tingkat Level</span>
        <span class="tab-badge">{{ $stats['total_levels'] ?? 2 }}</span>
      </button>
      <button class="guru-tab-btn" data-tab="lessons" onclick="switchGuruTab('lessons', this)">
        <span class="tab-text">Modul Pelajaran</span>
        <span class="tab-badge">{{ $stats['total_lessons'] ?? 49 }}</span>
      </button>
      <button class="guru-tab-btn" data-tab="quests" onclick="switchGuruTab('quests', this)">
        <span class="tab-text">Bank Soal Quest</span>
        <span class="tab-badge">{{ $stats['total_quests'] ?? 0 }}</span>
      </button>
      <button class="guru-tab-btn" data-tab="minigames" onclick="switchGuruTab('minigames', this)">
        <span class="tab-text">Kelola Mini Games</span>
        <span class="tab-badge">6</span>
      </button>
      <button class="guru-tab-btn" data-tab="students" onclick="switchGuruTab('students', this)">
        <span class="tab-text">Pantauan Nilai &amp; Siswa</span>
        <span class="tab-badge">{{ $stats['total_students'] ?? 0 }}</span>
      </button>
    </div>
