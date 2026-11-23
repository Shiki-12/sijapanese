{{-- CHARACTER DETAIL MODAL --}}
<div class="char-modal-overlay hidden" id="char-modal" onclick="if(event.target===this)closeModal()">
  <div class="char-modal-card" role="dialog" aria-labelledby="modal-char" aria-modal="true">
    <button class="modal-close-btn" onclick="closeModal()" aria-label="Tutup">&times;</button>
    <div class="modal-char-display" id="modal-char">あ</div>
    <div class="modal-romaji-display" id="modal-romaji">a</div>
    <div class="modal-example-text" id="modal-example"></div>
    <div class="modal-mnemonic-text" id="modal-mnemonic"></div>
    <div class="modal-action-buttons">
      <button type="button" class="btn-modal-audio" id="modal-audio-btn" onclick="speakJapanese(document.getElementById('modal-char').textContent)">
        <svg viewBox="0 0 24 24" class="svg-icon-mini"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
        <span>Dengar Pelafalan</span>
      </button>
      <button type="button" class="btn-modal-mark" id="modal-mark-btn" onclick="markLearned()">
        <span>Tandai Sudah Hafal</span>
      </button>
    </div>
  </div>
</div>

{{-- CUSTOM CONFIRM MODAL --}}
<div class="custom-confirm-overlay hidden" id="custom-confirm-modal">
  <div class="custom-confirm-card">
    <h3 id="custom-confirm-title">Konfirmasi</h3>
    <p id="custom-confirm-msg">Apakah Anda yakin?</p>
    <div class="custom-confirm-actions">
      <button type="button" class="btn-confirm-ok" id="custom-confirm-ok-btn">Lanjutkan</button>
      <button type="button" class="btn-confirm-cancel" id="custom-confirm-cancel-btn">Batal</button>
    </div>
  </div>
</div>

{{-- TOAST NOTIFICATION --}}
<div class="toast-container" id="toast-container"></div>

{{-- SAVE FILE INPUT (hidden) --}}
<input type="file" id="save-file-input" accept=".json" style="display:none" onchange="handleImportSave(event)" />
