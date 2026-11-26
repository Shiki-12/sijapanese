
    <!-- ==============================================
         TAB 1: MANAJEMEN KOTAK LEVEL (N5, N4, N3, N2, N1)
         ============================================== -->
    <div class="guru-tab-content active" id="guru-tab-levels">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Manajemen Kotak Level Materi (Tingkatan Belajar)</h3>
          </div>
          <div class="level-actions-grid" style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
            <button class="btn-preset" onclick="addPresetLevel('n3')">+ Tambah N3</button>
            <button class="btn-preset" onclick="addPresetLevel('n2')">+ Tambah N2</button>
            <button class="btn-preset" onclick="addPresetLevel('n1')">+ Tambah N1</button>
            <button class="btn-guru-primary" onclick="openAddLevelModal()">
              <span>+ Level Kustom Baru</span>
            </button>
          </div>
        </div>

        <div class="levels-grid">
          @foreach($levels as $lvl)
          <div class="level-admin-card" style="--lvl-accent: {{ $lvl->accent_color }};">
            <div>
              <div class="level-top-row">
                <span class="level-code-badge">{{ strtoupper($lvl->code) }}</span>
                <span class="level-status-pill {{ $lvl->is_active ? 'status-active' : 'status-inactive' }}">
                  {{ $lvl->is_active ? 'Aktif di Siswa' : 'Nonaktif' }}
                </span>
              </div>
              <h4 class="level-name-h4">{{ $lvl->name }}</h4>
              <div class="level-sub-desc">{{ $lvl->sub }}</div>
            </div>

            <div>
              <div class="level-meta-row">
                <span>{{ $lvl->lessons->count() }} Modul Materi</span>
                <div style="display:flex; gap:0.4rem;">
                  <button class="btn-table-edit" style="padding:0.25rem 0.65rem;" onclick="openEditLevelModal({{ $lvl->id }}, '{{ addslashes($lvl->name) }}', '{{ addslashes($lvl->sub) }}', '{{ $lvl->accent_color }}', {{ $lvl->is_active ? 'true' : 'false' }}, {{ $lvl->order }})">
                    Edit
                  </button>
                  <button class="btn-table-delete" style="padding:0.25rem 0.65rem;" onclick="deleteLevel({{ $lvl->id }}, '{{ addslashes($lvl->name) }}')">
                    Hapus
                  </button>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
