@php
  $user = auth()->user();
  $userName = $user->name ?? 'Sensei Tanaka';
  $userEmail = $user->email ?? 'guru@sijapanese.sch.id';
  $curAvatar = $user->avatar ?? 'img/avatar_tanaka.svg';
  $previewSrc = $curAvatar;
  if (!str_starts_with($previewSrc, 'http') && !str_starts_with($previewSrc, 'data:') && !str_starts_with($previewSrc, '/')) {
    $previewSrc = asset($previewSrc);
  }
  $defaultAvatarAsset = asset('img/avatar_default.svg');
@endphp

<style>
  /* Strictly ensure zero backdrop blur on profile dialog per Web Interface & performance guidelines */
  #modal-edit-guru-profile.profile-dialog-backdrop {
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    background: rgba(28, 25, 23, 0.55) !important;
  }
</style>

<!-- PROFILE DIALOG MODAL (REFACTORED CLEAN COMPONENT) -->
<div class="guru-modal-backdrop profile-dialog-backdrop" id="modal-edit-guru-profile" role="dialog" aria-modal="true" aria-labelledby="guru-profile-dialog-title" style="display:none;" onclick="handleProfileBackdropClick(event)">
  <div class="profile-dialog-box" onclick="event.stopPropagation()">
    <!-- Mobile Drag Handle -->
    <div class="profile-sheet-handle" aria-hidden="true"></div>

    <!-- Close Button -->
    <button type="button" class="profile-dialog-close-btn" onclick="closeGuruProfileDialog()" aria-label="Tutup dialog">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>

    <form action="{{ route('guru.profile.update') }}" method="POST" id="form-edit-guru-profile" enctype="multipart/form-data" onsubmit="handleGuruProfileSubmit(event)">
      @csrf

      <!-- Dialog Header: Avatar 88px, Serif Name, Neutral Badge & Muted Email -->
      <div class="profile-dialog-head">
        <div class="profile-avatar-container">
          <div class="profile-avatar-circle-88" onclick="triggerGuruPhotoUpload()" role="button" tabindex="0" title="Klik untuk mengganti foto profil" aria-label="Ganti foto profil" onkeydown="if(event.key==='Enter'||event.key===' ') triggerGuruPhotoUpload()">
            <img id="guru-profile-avatar-preview" src="{{ $previewSrc }}" alt="{{ $userName }}" />
            <button type="button" class="profile-avatar-badge-btn" onclick="event.stopPropagation(); triggerGuruPhotoUpload();" aria-label="Upload foto baru" title="Upload foto">
              <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            </button>
          </div>
          <div class="profile-avatar-actions">
            <button type="button" class="profile-avatar-ghost-link" onclick="setGuruAnonymousPhoto()">Gunakan avatar default</button>
          </div>
          <div id="guru-photo-error" class="profile-inline-error" style="display:none;" role="alert"></div>
          <input type="file" id="guru-photo-input" name="avatar_file" accept="image/jpeg,image/png,image/webp,image/jpg,image/svg+xml" style="display:none;" onchange="handleGuruPhotoSelected(event)" />
          <input type="hidden" name="avatar" id="guru-avatar-input" value="{{ $curAvatar }}" />
        </div>

        <h2 class="profile-dialog-name" id="guru-profile-dialog-title">{{ $userName }}</h2>
        <div class="profile-dialog-submeta">
          <span class="badge-role-guru">Guru</span>
          <span class="profile-dialog-email-text" id="guru-profile-email-meta">{{ $userEmail }}</span>
        </div>
      </div>

      <!-- Dialog Scrollable Body -->
      <div class="profile-dialog-body">
        <div id="guru-profile-form-error" class="profile-banner-error" style="display:none;" role="alert"></div>

        <div class="profile-form-group">
          <label for="guru-name-input" class="profile-field-label">Nama lengkap</label>
          <input type="text" name="name" id="guru-name-input" class="profile-input" value="{{ $userName }}" required minlength="1" maxlength="100" autocomplete="name" aria-describedby="guru-name-error" oninput="handleProfileFieldInput()" />
          <div id="guru-name-error" class="profile-inline-error" style="display:none;" role="alert"></div>
        </div>

        <div class="profile-form-group">
          <label for="guru-email-input" class="profile-field-label">Email</label>
          <input type="email" name="email" id="guru-email-input" class="profile-input" value="{{ $userEmail }}" required maxlength="255" autocomplete="email" aria-describedby="guru-email-error" oninput="handleProfileFieldInput()" />
          <div id="guru-email-error" class="profile-inline-error" style="display:none;" role="alert"></div>
        </div>

        <div class="profile-form-group">
          <div class="profile-readonly-card" aria-readonly="true">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="profile-readonly-icon" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <div class="profile-readonly-text">
              <span class="profile-readonly-label">Hak akses</span>
              <span class="profile-readonly-desc">Kelola semua modul, tingkat, dan soal</span>
            </div>
          </div>
        </div>

        <div class="profile-form-group">
          <label for="guru-password-input" class="profile-field-label">Kata sandi baru</label>
          <div class="profile-password-wrap">
            <input type="password" name="password" id="guru-password-input" class="profile-input" placeholder="Masukkan sandi baru jika ingin diubah" minlength="6" autocomplete="new-password" aria-describedby="guru-password-help guru-password-error" oninput="handleProfileFieldInput()" />
            <button type="button" class="profile-pass-toggle-btn" id="btn-toggle-guru-pass" onclick="toggleGuruPassVisibility()" aria-label="Tampilkan atau sembunyikan kata sandi" aria-pressed="false">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg-eye-icon" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="profile-field-help" id="guru-password-help">Kosongkan jika tidak ingin mengubah</div>
          <div id="guru-password-error" class="profile-inline-error" style="display:none;" role="alert"></div>
        </div>
      </div>

      <!-- Dialog Sticky Footer -->
      <div class="profile-dialog-footer">
        <div id="guru-profile-dirty-indicator" class="profile-dirty-indicator" style="display:none;">
          <span class="profile-dirty-dot" aria-hidden="true"></span>
          <span>Ada perubahan belum disimpan</span>
        </div>
        <div class="profile-footer-actions">
          <button type="button" class="profile-btn-ghost" onclick="closeGuruProfileDialog()">Batal</button>
          <button type="submit" class="profile-btn-primary" id="btn-save-guru-profile" disabled>
            <span class="btn-text">Simpan perubahan</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- PROFILE SUCCESS TOAST -->
<div id="profile-success-toast" class="profile-toast" role="status" aria-live="polite">
  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#10B981" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
  <span id="profile-toast-message">Profil diperbarui</span>
</div>

<script>
  let initialProfileState = {
    name: '{{ addslashes($userName) }}',
    email: '{{ addslashes($userEmail) }}',
    avatar: '{{ addslashes($curAvatar) }}',
    password: ''
  };
  let profileTriggerElement = null;

  function openGuruProfileDialog(triggerEl) {
    profileTriggerElement = triggerEl || document.activeElement;
    const backdrop = document.getElementById('modal-edit-guru-profile');
    if (!backdrop) return;

    // Cache current state
    const nameInput = document.getElementById('guru-name-input');
    const emailInput = document.getElementById('guru-email-input');
    const avatarInput = document.getElementById('guru-avatar-input');
    const passwordInput = document.getElementById('guru-password-input');

    if (nameInput) initialProfileState.name = nameInput.value;
    if (emailInput) initialProfileState.email = emailInput.value;
    if (avatarInput) initialProfileState.avatar = avatarInput.value;
    if (passwordInput) {
      passwordInput.value = '';
      initialProfileState.password = '';
    }

    // Clear inline errors
    clearProfileErrors();

    // Reset dirty state
    updateProfileDirtyState(false);

    backdrop.style.display = 'flex';
    void backdrop.offsetWidth; // Force reflow
    backdrop.classList.add('show');
    document.body.classList.add('dialog-open');

    // Focus first input
    setTimeout(() => {
      if (nameInput) nameInput.focus();
    }, 120);

    // Setup focus trap
    setupProfileFocusTrap();
  }
  window.openGuruProfileDialog = openGuruProfileDialog;

  function closeGuruProfileDialog(force = false) {
    if (!force && isProfileDirty()) {
      if (!confirm('Ada perubahan yang belum disimpan. Yakin ingin menutup dialog?')) {
        return;
      }
    }

    const backdrop = document.getElementById('modal-edit-guru-profile');
    if (!backdrop) return;

    backdrop.classList.remove('show');
    document.body.classList.remove('dialog-open');

    setTimeout(() => {
      backdrop.style.display = 'none';
      clearProfileErrors();
      if (profileTriggerElement && typeof profileTriggerElement.focus === 'function') {
        profileTriggerElement.focus();
      }
    }, 200);
  }
  window.closeGuruProfileDialog = closeGuruProfileDialog;

  function handleProfileBackdropClick(e) {
    const backdrop = document.getElementById('modal-edit-guru-profile');
    if (e.target === backdrop) {
      closeGuruProfileDialog();
    }
  }
  window.handleProfileBackdropClick = handleProfileBackdropClick;

  function clearProfileErrors() {
    const errorIds = ['guru-photo-error', 'guru-name-error', 'guru-email-error', 'guru-password-error', 'guru-profile-form-error'];
    errorIds.forEach(id => {
      const el = document.getElementById(id);
      if (el) {
        el.textContent = '';
        el.style.display = 'none';
      }
    });
    const inputs = document.querySelectorAll('.profile-input');
    inputs.forEach(input => input.classList.remove('has-error'));
  }

  function isProfileDirty() {
    const nameInput = document.getElementById('guru-name-input');
    const emailInput = document.getElementById('guru-email-input');
    const avatarInput = document.getElementById('guru-avatar-input');
    const passwordInput = document.getElementById('guru-password-input');
    const photoFileInput = document.getElementById('guru-photo-input');

    const nameChanged = nameInput ? nameInput.value.trim() !== initialProfileState.name.trim() : false;
    const emailChanged = emailInput ? emailInput.value.trim().toLowerCase() !== initialProfileState.email.trim().toLowerCase() : false;
    const avatarChanged = avatarInput ? avatarInput.value !== initialProfileState.avatar : false;
    const passwordChanged = passwordInput ? passwordInput.value.length > 0 : false;
    const fileSelected = photoFileInput && photoFileInput.files && photoFileInput.files.length > 0;

    return nameChanged || emailChanged || avatarChanged || passwordChanged || fileSelected;
  }

  function updateProfileDirtyState(isDirty) {
    const indicator = document.getElementById('guru-profile-dirty-indicator');
    const saveBtn = document.getElementById('btn-save-guru-profile');
    if (indicator) indicator.style.display = isDirty ? 'inline-flex' : 'none';
    if (saveBtn) saveBtn.disabled = !isDirty || !validateProfileForm(false);
  }

  function handleProfileFieldInput() {
    const isValid = validateProfileForm(false);
    const isDirty = isProfileDirty();
    const saveBtn = document.getElementById('btn-save-guru-profile');
    const indicator = document.getElementById('guru-profile-dirty-indicator');

    if (indicator) indicator.style.display = isDirty ? 'inline-flex' : 'none';
    if (saveBtn) saveBtn.disabled = !isDirty || !isValid;
  }
  window.handleProfileFieldInput = handleProfileFieldInput;

  function validateProfileForm(showErrors = false) {
    const nameInput = document.getElementById('guru-name-input');
    const emailInput = document.getElementById('guru-email-input');
    const passwordInput = document.getElementById('guru-password-input');

    let isValid = true;

    // Validate Name
    if (nameInput) {
      const nameVal = nameInput.value.trim();
      const nameError = document.getElementById('guru-name-error');
      if (nameVal.length === 0) {
        isValid = false;
        if (showErrors && nameError) {
          nameError.textContent = 'Nama lengkap tidak boleh kosong';
          nameError.style.display = 'block';
          nameInput.classList.add('has-error');
        }
      } else {
        if (nameError) {
          nameError.textContent = '';
          nameError.style.display = 'none';
        }
        nameInput.classList.remove('has-error');
      }
    }

    // Validate Email
    if (emailInput) {
      const emailVal = emailInput.value.trim();
      const emailError = document.getElementById('guru-email-error');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (emailVal.length > 0 && !emailRegex.test(emailVal)) {
        isValid = false;
        if (showErrors && emailError) {
          emailError.textContent = 'Format alamat email tidak valid';
          emailError.style.display = 'block';
          emailInput.classList.add('has-error');
        }
      } else {
        if (emailError) {
          emailError.textContent = '';
          emailError.style.display = 'none';
        }
        emailInput.classList.remove('has-error');
      }
    }

    // Validate Password
    if (passwordInput && passwordInput.value.length > 0) {
      const passError = document.getElementById('guru-password-error');
      if (passwordInput.value.length < 6) {
        isValid = false;
        if (showErrors && passError) {
          passError.textContent = 'Kata sandi baru minimal 6 karakter';
          passError.style.display = 'block';
          passwordInput.classList.add('has-error');
        }
      } else {
        if (passError) {
          passError.textContent = '';
          passError.style.display = 'none';
        }
        passwordInput.classList.remove('has-error');
      }
    }

    return isValid;
  }

  function triggerGuruPhotoUpload() {
    const fileInput = document.getElementById('guru-photo-input');
    if (fileInput) fileInput.click();
  }
  window.triggerGuruPhotoUpload = triggerGuruPhotoUpload;

  function handleGuruPhotoSelected(e) {
    const file = e.target.files && e.target.files[0];
    const errorEl = document.getElementById('guru-photo-error');
    if (!file) return;

    if (file.size > 3 * 1024 * 1024) {
      if (errorEl) {
        errorEl.textContent = 'Ukuran foto maksimal 3MB';
        errorEl.style.display = 'block';
      }
      e.target.value = '';
      return;
    }

    const validTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg', 'image/svg+xml'];
    if (!validTypes.includes(file.type)) {
      if (errorEl) {
        errorEl.textContent = 'Format foto harus berupa JPG, PNG, WEBP, atau SVG';
        errorEl.style.display = 'block';
      }
      e.target.value = '';
      return;
    }

    if (errorEl) {
      errorEl.textContent = '';
      errorEl.style.display = 'none';
    }

    const reader = new FileReader();
    reader.onload = function(evt) {
      const dataUrl = evt.target.result;
      const preview = document.getElementById('guru-profile-avatar-preview');
      if (preview) preview.src = dataUrl;
      const avatarHidden = document.getElementById('guru-avatar-input');
      if (avatarHidden) avatarHidden.value = dataUrl;
      handleProfileFieldInput();
    };
    reader.readAsDataURL(file);
  }
  window.handleGuruPhotoSelected = handleGuruPhotoSelected;

  function setGuruAnonymousPhoto() {
    const defaultAvatar = 'img/avatar_default.svg';
    const preview = document.getElementById('guru-profile-avatar-preview');
    if (preview) preview.src = '{{ $defaultAvatarAsset }}';
    const avatarHidden = document.getElementById('guru-avatar-input');
    if (avatarHidden) avatarHidden.value = defaultAvatar;
    const fileInput = document.getElementById('guru-photo-input');
    if (fileInput) fileInput.value = '';
    const errorEl = document.getElementById('guru-photo-error');
    if (errorEl) {
      errorEl.textContent = '';
      errorEl.style.display = 'none';
    }
    handleProfileFieldInput();
  }
  window.setGuruAnonymousPhoto = setGuruAnonymousPhoto;

  function toggleGuruPassVisibility() {
    const passInput = document.getElementById('guru-password-input');
    const toggleBtn = document.getElementById('btn-toggle-guru-pass');
    if (!passInput || !toggleBtn) return;

    const isPass = passInput.type === 'password';
    passInput.type = isPass ? 'text' : 'password';
    toggleBtn.setAttribute('aria-pressed', isPass ? 'true' : 'false');

    if (isPass) {
      toggleBtn.innerHTML = `<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg-eye-icon" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;
    } else {
      toggleBtn.innerHTML = `<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="svg-eye-icon" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
    }
  }
  window.toggleGuruPassVisibility = toggleGuruPassVisibility;

  async function handleGuruProfileSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('form-edit-guru-profile');
    const saveBtn = document.getElementById('btn-save-guru-profile');
    if (!form || !saveBtn) return;

    if (!validateProfileForm(true)) {
      const firstError = form.querySelector('.profile-input.has-error');
      if (firstError) firstError.focus();
      return;
    }

    const btnTextSpan = saveBtn.querySelector('.btn-text') || saveBtn;
    const prevText = btnTextSpan.textContent;
    btnTextSpan.textContent = 'Menyimpan...';
    saveBtn.disabled = true;

    const bannerError = document.getElementById('guru-profile-form-error');
    if (bannerError) {
      bannerError.textContent = '';
      bannerError.style.display = 'none';
    }

    const formData = new FormData(form);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || formData.get('_token');

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': csrfToken
        },
        body: formData
      });

      const data = await response.json();

      if (response.ok && data.success) {
        const nameInput = document.getElementById('guru-name-input');
        const emailInput = document.getElementById('guru-email-input');
        const avatarInput = document.getElementById('guru-avatar-input');
        const passwordInput = document.getElementById('guru-password-input');

        const newName = data.user?.name || (nameInput ? nameInput.value : '');
        const newEmail = data.user?.email || (emailInput ? emailInput.value : '');
        const newAvatar = data.user?.avatar || (avatarInput ? avatarInput.value : '');

        // Update local state
        initialProfileState.name = newName;
        initialProfileState.email = newEmail;
        initialProfileState.avatar = newAvatar;
        initialProfileState.password = '';
        if (passwordInput) passwordInput.value = '';

        // Synchronize UI headers
        const headerAvatar = document.getElementById('nav-guru-avatar-img');
        const dropdownAvatar = document.getElementById('nav-guru-dropdown-avatar-img');
        const dropdownName = document.querySelector('.nav-dropdown-name');
        const dialogName = document.getElementById('guru-profile-dialog-title');
        const dialogEmailMeta = document.getElementById('guru-profile-email-meta');
        const heroName = document.getElementById('hero-guru-name');

        if (headerAvatar && newAvatar) headerAvatar.src = newAvatar;
        if (dropdownAvatar && newAvatar) dropdownAvatar.src = newAvatar;
        if (dropdownName && newName) dropdownName.textContent = newName;
        if (dialogName && newName) dialogName.textContent = newName;
        if (dialogEmailMeta && newEmail) dialogEmailMeta.textContent = newEmail;
        if (heroName && newName) heroName.textContent = /sensei/i.test(newName) ? newName : (newName + ' Sensei');

        try {
          const stored = localStorage.getItem('sijapanese_active_user');
          let u = stored ? JSON.parse(stored) : {};
          if (newName) u.name = newName;
          if (newEmail) u.email = newEmail;
          if (newAvatar) u.avatar = newAvatar;
          localStorage.setItem('sijapanese_active_user', JSON.stringify(u));
        } catch (err) {}

        closeGuruProfileDialog(true);
        showProfileToast('Profil diperbarui');
      } else {
        const errorMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Gagal memperbarui profil.');
        if (bannerError) {
          bannerError.textContent = errorMsg;
          bannerError.style.display = 'block';
        }
      }
    } catch (err) {
      // Fallback submit if AJAX fails
      form.submit();
      return;
    } finally {
      btnTextSpan.textContent = prevText;
      handleProfileFieldInput();
    }
  }
  window.handleGuruProfileSubmit = handleGuruProfileSubmit;

  function showProfileToast(msg) {
    const toast = document.getElementById('profile-success-toast');
    const msgEl = document.getElementById('profile-toast-message');
    if (!toast) return;
    if (msgEl) msgEl.textContent = msg;
    toast.classList.add('show');
    setTimeout(() => {
      toast.classList.remove('show');
    }, 3200);
  }
  window.showProfileToast = showProfileToast;

  function setupProfileFocusTrap() {
    const dialog = document.getElementById('modal-edit-guru-profile');
    if (!dialog) return;

    dialog.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        e.preventDefault();
        closeGuruProfileDialog();
        return;
      }

      if (e.key !== 'Tab') return;

      const focusables = dialog.querySelectorAll('button:not([disabled]), input:not([disabled]):not([type="hidden"]), [tabindex="0"]');
      if (focusables.length === 0) return;

      const first = focusables[0];
      const last = focusables[focusables.length - 1];

      if (e.shiftKey) {
        if (document.activeElement === first) {
          e.preventDefault();
          last.focus();
        }
      } else {
        if (document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  }

  // Intercept openModal and closeModal calls for modal-edit-guru-profile
  const origOpenModal = window.openModal;
  window.openModal = function(id) {
    if (id === 'modal-edit-guru-profile') {
      openGuruProfileDialog();
    } else if (typeof origOpenModal === 'function') {
      origOpenModal(id);
    }
  };

  const origCloseModal = window.closeModal;
  window.closeModal = function(id) {
    if (id === 'modal-edit-guru-profile') {
      closeGuruProfileDialog();
    } else if (typeof origCloseModal === 'function') {
      origCloseModal(id);
    }
  };
</script>
