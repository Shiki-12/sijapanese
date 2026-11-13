<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>Dashboard Guru - SIJapanese</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,500;0,600;0,700;0,800;1,500;1,600;1,700&family=Noto+Sans+JP:wght@500;700;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/materi.css') }}" />
  <style>
    :root {
      --primary: #BA3D27;
      --primary-hover: #991B1B;
      --primary-subtle: #FDF2F0;
      --guru-primary: #BA3D27;
      --guru-bg: #F8FAFC;
      --guru-card: #FFFFFF;
      --guru-border: #E2E8F0;
      --text: #0F172A;
      --text-muted: #64748B;
      --text-subtle: #94A3B8;
      --radius: 12px;
      --radius-lg: 16px;
      --radius-pill: 9999px;
    }

    * {
      box-sizing: border-box;
    }

    body {
      background: var(--guru-bg);
      font-family: 'Plus Jakarta Sans', 'Noto Sans JP', sans-serif;
      font-weight: 500;
      color: var(--text);
      margin: 0;
      padding: 0;
      -webkit-font-smoothing: antialiased;
    }

    /* TOP NAVBAR */
    .guru-navbar {
      background: #FFFFFF;
      border-bottom: 1px solid var(--guru-border);
      padding: 0.75rem 2rem;
      height: 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
    }
    .guru-nav-left {
      display: flex;
      align-items: center;
      gap: 0.85rem;
    }
    .guru-brand-wrap {
      display: flex;
      align-items: center;
      gap: 0.65rem;
      text-decoration: none;
    }
    .svg-crest-mini {
      width: 28px;
      height: 28px;
      display: block;
    }
    .guru-brand-text {
      font-size: 1.15rem;
      font-weight: 800;
      color: #0F172A;
      letter-spacing: -0.01em;
    }
    .badge-master-guru {
      font-size: 0.72rem;
      font-weight: 700;
      color: #475569;
      background: #F1F5F9;
      border: 1px solid var(--guru-border);
      padding: 0.25rem 0.65rem;
      border-radius: var(--radius-pill);
    }
    .guru-profile-bar {
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .btn-preview-web {
      font-size: 0.82rem;
      font-weight: 700;
      color: #334155;
      background: #FFFFFF;
      border: 1px solid var(--guru-border);
      padding: 0.45rem 0.95rem;
      border-radius: var(--radius-pill);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: all 0.15s ease;
    }
    .btn-preview-web:hover {
      background: #F8FAFC;
      border-color: #CBD5E1;
      color: #0F172A;
    }
    .guru-user-chip {
      display: inline-flex;
      align-items: center;
      gap: 0.6rem;
      background: #F8FAFC;
      border: 1px solid var(--guru-border);
      padding: 0.3rem 0.85rem 0.3rem 0.35rem;
      border-radius: var(--radius-pill);
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .guru-user-chip:hover {
      background: #FFFFFF;
      border-color: #CBD5E1;
    }
    .guru-avatar-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
      border: 1.5px solid #CBD5E1;
      background: #FFFFFF;
    }
    .guru-avatar-circle img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .guru-name {
      font-size: 0.85rem;
      font-weight: 700;
      color: #0F172A;
    }

    /* MAIN CONTAINER */
    .guru-container {
      max-width: 1320px;
      margin: 0 auto;
      padding: 1.75rem 1.5rem 4rem;
    }

    /* PAGE HEADER */
    .guru-page-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 1.5rem;
      margin-bottom: 1.5rem;
      flex-wrap: wrap;
    }

    /* KPI STATS GRID */
    .guru-kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 1rem;
      margin-bottom: 1.75rem;
    }
    .kpi-card {
      background: #FFFFFF;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
      padding: 1.15rem 1.25rem;
      box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .kpi-card:hover {
      border-color: #CBD5E1;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .kpi-label {
      font-size: 0.78rem;
      font-weight: 700;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }
    .kpi-value {
      font-size: 1.75rem;
      font-weight: 800;
      color: #0F172A;
      line-height: 1.2;
      margin: 0.35rem 0 0.2rem;
    }
    .kpi-sub {
      font-size: 0.76rem;
      color: var(--text-subtle);
      font-weight: 500;
    }

    /* TABS NAVIGATION */
    .guru-tabs-nav {
      display: flex;
      gap: 0.5rem;
      border-bottom: 1px solid var(--guru-border);
      margin-bottom: 1.5rem;
      overflow-x: auto;
      padding-bottom: 1px;
    }
    .guru-tab-btn {
      background: transparent;
      border: none;
      border-bottom: 2px solid transparent;
      padding: 0.75rem 1.15rem;
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--text-muted);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      white-space: nowrap;
      transition: all 0.15s ease;
      font-family: inherit;
    }
    .guru-tab-btn:hover {
      color: #0F172A;
    }
    .guru-tab-btn.active {
      color: var(--primary);
      border-bottom-color: var(--primary);
      font-weight: 700;
    }
    .tab-badge {
      background: #F1F5F9;
      color: #475569;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.15rem 0.5rem;
      border-radius: var(--radius-pill);
    }
    .guru-tab-btn.active .tab-badge {
      background: var(--primary-subtle);
      color: var(--primary);
    }

    .guru-tab-content {
      display: none;
    }
    .guru-tab-content.active {
      display: block;
    }

    /* MASTER CARDS & CONTAINERS */
    .master-card {
      background: #FFFFFF;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius-lg);
      padding: 1.5rem;
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .master-card-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.25rem;
      flex-wrap: wrap;
    }
    .master-card-title h3 {
      font-size: 1.15rem;
      font-weight: 800;
      color: #0F172A;
      margin: 0;
    }
    .master-card-title p {
      font-size: 0.82rem;
      color: var(--text-muted);
      margin: 0.2rem 0 0;
    }

    /* TOOLBARS */
    .master-toolbar-row {
      display: flex;
      gap: 0.75rem;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 1.25rem;
      padding: 0.75rem 1rem;
      background: #F8FAFC;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
    }
    .toolbar-search-box {
      flex: 1;
      min-width: 220px;
    }
    .toolbar-filter-group {
      display: flex;
      align-items: center;
      gap: 0.45rem;
      font-size: 0.82rem;
      font-weight: 600;
      color: #475569;
    }
    .toolbar-count-badge {
      font-size: 0.8rem;
      color: var(--text-muted);
      margin-left: auto;
    }

    /* BUTTONS */
    .btn-guru-primary {
      background: var(--primary);
      color: #FFFFFF;
      border: none;
      padding: 0.55rem 1.15rem;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      text-decoration: none;
      transition: background-color 0.15s ease;
      font-family: inherit;
    }
    .btn-guru-primary:hover {
      background: var(--primary-hover);
    }
    .btn-preset {
      background: #FFFFFF;
      color: #334155;
      border: 1px solid var(--guru-border);
      padding: 0.5rem 0.95rem;
      border-radius: 8px;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      text-decoration: none;
      transition: all 0.15s ease;
      font-family: inherit;
    }
    .btn-preset:hover {
      border-color: #CBD5E1;
      background: #F8FAFC;
      color: #0F172A;
    }
    .btn-preset.active {
      background: #0F172A;
      color: #FFFFFF;
      border-color: #0F172A;
    }
    .btn-cancel {
      background: #F8FAFC;
      color: #475569;
      border: 1px solid var(--guru-border);
      padding: 0.55rem 1.15rem;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 600;
      cursor: pointer;
      font-family: inherit;
      transition: all 0.15s ease;
    }
    .btn-cancel:hover {
      background: #F1F5F9;
      color: #0F172A;
    }

    /* FORM CONTROLS */
    .form-group {
      margin-bottom: 1rem;
    }
    .form-group label {
      display: block;
      font-size: 0.82rem;
      font-weight: 700;
      color: #334155;
      margin-bottom: 0.35rem;
    }
    .form-control {
      width: 100%;
      padding: 0.55rem 0.85rem;
      border: 1px solid var(--guru-border);
      border-radius: 8px;
      font-size: 0.88rem;
      font-family: inherit;
      color: #0F172A;
      background: #FFFFFF;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-control:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(186, 61, 39, 0.12);
    }

    /* DATA TABLES */
    .guru-table-wrap {
      width: 100%;
      overflow-x: auto;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
    }
    .guru-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.86rem;
      text-align: left;
    }
    .guru-table th {
      background: #F8FAFC;
      color: #475569;
      font-weight: 700;
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--guru-border);
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }
    .guru-table td {
      padding: 0.85rem 1rem;
      border-bottom: 1px solid #F1F5F9;
      vertical-align: middle;
      color: #1E293B;
    }
    .guru-table tr:hover td {
      background: #FBFCFD;
    }
    .guru-table tr:last-child td {
      border-bottom: none;
    }

    /* BADGES & PILLS */
    .level-code-badge {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 800;
      padding: 0.2rem 0.55rem;
      border-radius: 6px;
      color: #FFFFFF;
      background: #2563EB;
      letter-spacing: 0.03em;
    }
    .level-status-pill {
      font-size: 0.74rem;
      font-weight: 700;
      padding: 0.2rem 0.6rem;
      border-radius: var(--radius-pill);
    }
    .status-active {
      background: #ECFDF5;
      color: #065F46;
      border: 1px solid #A7F3D0;
    }
    .status-inactive {
      background: #F1F5F9;
      color: #64748B;
      border: 1px solid var(--guru-border);
    }
    .materi-card-badge {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.2rem 0.55rem;
      border-radius: 6px;
      background: #F1F5F9;
      color: #475569;
    }
    .badge-has-img {
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.2rem 0.55rem;
      border-radius: 6px;
      background: #EFF6FF;
      color: #1D4ED8;
    }
    .badge-no-img {
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.2rem 0.55rem;
      border-radius: 6px;
      background: #F1F5F9;
      color: #64748B;
    }

    /* TAB 1: LEVELS GRID */
    .levels-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1rem;
    }
    .level-admin-card {
      background: #FFFFFF;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
      padding: 1.25rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 1rem;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .level-admin-card:hover {
      border-color: #CBD5E1;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
    .level-top-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.65rem;
    }
    .level-name-h4 {
      font-size: 1.05rem;
      font-weight: 800;
      color: #0F172A;
      margin: 0 0 0.25rem;
    }
    .level-sub-desc {
      font-size: 0.8rem;
      color: var(--text-muted);
      line-height: 1.4;
    }
    .level-meta-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 0.75rem;
      border-top: 1px solid #F1F5F9;
      font-size: 0.8rem;
      font-weight: 600;
      color: #475569;
    }

    /* TAB 3: QUEST ITEM */
    .quest-admin-item {
      background: #FFFFFF;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
      padding: 1.15rem 1.25rem;
      transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .quest-admin-item:hover {
      border-color: #CBD5E1;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }
    .quest-thumb-preview {
      width: 80px;
      height: 56px;
      border-radius: 8px;
      overflow: hidden;
      border: 1px solid var(--guru-border);
      background: #F8FAFC;
      flex-shrink: 0;
    }
    .quest-thumb-preview img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    /* TAB 4: MINIGAMES */
    .admin-minigames-wrap {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }
    .admin-games-selector {
      display: flex;
      gap: 0.5rem;
      overflow-x: auto;
      padding-bottom: 0.5rem;
    }
    .admin-game-chip {
      background: #F8FAFC;
      color: #475569;
      border: 1px solid var(--guru-border);
      padding: 0.55rem 1rem;
      border-radius: 8px;
      font-size: 0.85rem;
      font-weight: 600;
      cursor: pointer;
      white-space: nowrap;
      transition: all 0.15s ease;
      font-family: inherit;
    }
    .admin-game-chip:hover {
      background: #F1F5F9;
      color: #0F172A;
    }
    .admin-game-chip.active {
      background: #0F172A;
      color: #FFFFFF;
      border-color: #0F172A;
    }
    .admin-settings-card {
      background: #FFFFFF;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
      padding: 1.25rem;
      margin-bottom: 1.25rem;
    }
    .admin-card-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
      flex-wrap: wrap;
      gap: 0.75rem;
    }
    .admin-card-head h4 {
      font-size: 1rem;
      font-weight: 800;
      color: #0F172A;
      margin: 0 0 0.2rem;
    }
    .admin-card-head p {
      font-size: 0.8rem;
      color: var(--text-muted);
      margin: 0;
    }
    .admin-submodes-list {
      display: flex;
      gap: 0.5rem;
      flex-wrap: wrap;
    }
    .admin-submode-badge {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.35rem 0.75rem;
      border-radius: 8px;
      font-size: 0.82rem;
      font-weight: 700;
      border: 1px solid var(--guru-border);
      background: #F8FAFC;
    }
    .admin-submode-badge.is-active {
      border-color: #A7F3D0;
      background: #ECFDF5;
      color: #065F46;
    }
    .admin-submode-badge.is-inactive {
      border-color: var(--guru-border);
      background: #F1F5F9;
      color: #64748B;
    }
    .admin-soal-toolbar {
      display: flex;
      gap: 0.75rem;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      margin-bottom: 1rem;
      padding: 0.75rem;
      background: #F8FAFC;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
    }
    .admin-soal-filter-pills {
      display: flex;
      gap: 0.4rem;
      flex-wrap: wrap;
    }
    .admin-soal-filter-pill {
      border: 1px solid var(--guru-border);
      background: #FFFFFF;
      color: #475569;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.15s ease;
    }
    .admin-soal-filter-pill.active {
      background: #0F172A;
      color: #FFFFFF;
      border-color: #0F172A;
    }
    .admin-table-wrap {
      width: 100%;
      overflow-x: auto;
      border: 1px solid var(--guru-border);
      border-radius: var(--radius);
    }
    .admin-soal-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.86rem;
      text-align: left;
    }
    .admin-soal-table th {
      background: #F8FAFC;
      color: #475569;
      font-weight: 700;
      padding: 0.75rem 1rem;
      border-bottom: 1px solid var(--guru-border);
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.02em;
    }
    .admin-soal-table td {
      padding: 0.85rem 1rem;
      border-bottom: 1px solid #F1F5F9;
      vertical-align: middle;
    }
    .admin-soal-table tr:hover td {
      background: #FBFCFD;
    }

    /* MODALS */
    .guru-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.45);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      padding: 1.5rem;
    }
    .guru-modal-backdrop.show {
      display: flex;
    }
    .guru-modal-box {
      background: #FFFFFF;
      border-radius: var(--radius-lg);
      width: 100%;
      max-width: 580px;
      max-height: 90vh;
      overflow-y: auto;
      padding: 1.75rem;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .guru-modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.25rem;
      padding-bottom: 0.85rem;
      border-bottom: 1px solid var(--guru-border);
    }
    .guru-modal-header h3 {
      font-size: 1.15rem;
      font-weight: 800;
      color: #0F172A;
      margin: 0;
    }
    .btn-close-modal {
      background: #F1F5F9;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      font-size: 1.25rem;
      color: var(--text-muted);
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      line-height: 1;
      transition: all 0.15s ease;
    }
    .btn-close-modal:hover {
      background: #E2E8F0;
      color: #0F172A;
    }
    .modal-btn-row {
      display: flex;
      justify-content: flex-end;
      gap: 0.75rem;
      margin-top: 1.25rem;
      padding-top: 1rem;
      border-top: 1px solid var(--guru-border);
    }

    /* AVATAR SELECTOR */
    .avatar-picker-grid {
      display: flex;
      gap: 0.65rem;
      justify-content: center;
      margin: 0.5rem 0;
    }
    .avatar-option-btn {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      border: 2px solid var(--guru-border);
      padding: 0;
      cursor: pointer;
      overflow: hidden;
      background: #FFFFFF;
      transition: all 0.15s ease;
    }
    .avatar-option-btn:hover {
      border-color: #94A3B8;
    }
    .avatar-option-btn.selected {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(186, 61, 39, 0.25);
    }
    .avatar-option-btn img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    @media (max-width: 768px) {
      .guru-navbar {
        padding: 0.75rem 1rem;
      }
      .guru-container {
        padding: 1rem 1rem 3rem;
      }
      .master-card {
        padding: 1.15rem;
      }
      .guru-modal-box {
        padding: 1.25rem;
      }
    }
  </style>
</head>
<body>

  <!-- TOP NAVBAR GURU -->
  <header class="guru-navbar">
    <div class="guru-nav-left">
      <a href="{{ route('guru.dashboard') }}" class="guru-brand-wrap">
        <span class="logo-crest">
          <svg viewBox="0 0 32 32" class="svg-crest-mini">
            <circle cx="16" cy="16" r="14" fill="#BA3D27"/>
            <path d="M8 11h16M9 8v15M23 8v15M7 14h18" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round"/>
          </svg>
        </span>
        <span class="guru-brand-text">SI<span style="color:var(--primary);">Japanese</span></span>
      </a>
      <span class="badge-master-guru">Portal Pengajar</span>
    </div>

    <div class="guru-profile-bar">
      <a href="{{ route('home') }}" class="btn-preview-web" target="_blank" title="Buka antarmuka siswa di tab baru">
        Lihat Web Siswa ↗
      </a>
      <div onclick="openModal('modal-edit-guru-profile')" class="guru-user-chip" title="Edit profil pengajar">
        <div class="guru-avatar-circle">
          @php
            $gAvatar = auth()->user()->avatar ?? 'img/avatar_default.svg';
          @endphp
          @if(str_contains($gAvatar, '/') || str_contains($gAvatar, '.svg') || str_contains($gAvatar, '.png'))
            <img id="nav-guru-avatar-img" src="{{ asset($gAvatar) }}" alt="Avatar" />
          @else
            <span>{{ $gAvatar }}</span>
          @endif
        </div>
        <div class="guru-info-text">
          <span class="guru-name" id="nav-guru-name">{{ auth()->user()->name }}</span>
        </div>
      </div>
      <form action="{{ route('logout') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" class="btn-preset" onclick="try { localStorage.removeItem('sijapanese_active_user'); localStorage.removeItem('sijapanese_auth_user'); sessionStorage.clear(); } catch(e){}" style="color:#DC2626; border-color:#FECACA;" title="Keluar">
          Keluar
        </button>
      </form>
    </div>
  </header>

  <main class="guru-container">

    @if(session('success'))
    <div style="background:#ECFDF5; border:1.5px solid #10B981; color:#065F46; padding:0.95rem 1.4rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; font-weight:700; box-shadow:0 4px 12px rgba(16,185,129,0.12);">
      <div style="display:flex; align-items:center; gap:0.65rem;">
        <span style="font-size:1.25rem;"></span>
        <span>{{ session('success') }}</span>
      </div>
      <button type="button" onclick="this.parentElement.remove()" style="background:transparent; border:none; font-size:1.3rem; cursor:pointer; color:#065F46; line-height:1;">&times;</button>
    </div>
    @endif

    @if(session('error'))
    <div style="background:#FEF2F2; border:1.5px solid #EF4444; color:#991B1B; padding:0.95rem 1.4rem; border-radius:14px; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; font-weight:700; box-shadow:0 4px 12px rgba(239,68,68,0.12);">
      <div style="display:flex; align-items:center; gap:0.65rem;">
        <span style="font-size:1.25rem;"></span>
        <span>{{ session('error') }}</span>
      </div>
      <button type="button" onclick="this.parentElement.remove()" style="background:transparent; border:none; font-size:1.3rem; cursor:pointer; color:#991B1B; line-height:1;">&times;</button>
    </div>
    @endif

    @if(isset($errors) && $errors->any())
    <div style="background:#FEF2F2; border:1.5px solid #EF4444; color:#991B1B; padding:0.95rem 1.4rem; border-radius:14px; margin-bottom:1.5rem; font-weight:600;">
      <div style="font-weight:800; margin-bottom:0.4rem;">Perhatian: Ada kesalahan input data:</div>
      <ul style="margin:0; padding-left:1.2rem;">
        @foreach($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <!-- PAGE HEADER -->
    <div class="guru-page-header">
      <div>
        <h1 style="font-size:1.45rem; font-weight:800; color:#0F172A; margin:0 0 0.35rem;">Panel Pengajar</h1>
        <p style="font-size:0.88rem; color:#64748B; margin:0;">Kelola kurikulum tingkatan N5–N1, modul pelajaran, bank soal quest kuis, minigame, dan evaluasi hasil belajar siswa.</p>
      </div>
      <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
        <button type="button" class="btn-preset" onclick="openAddLessonModal()">
          + Tambah Modul
        </button>
        <button type="button" class="btn-guru-primary" onclick="openAddQuestModal()">
          + Buat Soal Quest
        </button>
      </div>
    </div>

    <!-- KPI STAT CARDS -->
    <section class="guru-kpi-grid">
      <div class="kpi-card">
        <div class="kpi-label">Siswa Terdaftar</div>
        <div class="kpi-value">{{ $stats['total_students'] }}</div>
        <div class="kpi-sub">Total akun murid aktif</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Kotak Level Aktif</div>
        <div class="kpi-value">{{ $stats['active_levels'] }} <span style="font-size:1rem; font-weight:600; color:#94A3B8;">/ {{ $stats['total_levels'] }}</span></div>
        <div class="kpi-sub">Tingkatan kelas kurikulum</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Modul Materi</div>
        <div class="kpi-value">{{ $stats['total_lessons'] }}</div>
        <div class="kpi-sub">Materi pelajaran terpasang</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Bank Soal Quest</div>
        <div class="kpi-value">{{ $stats['total_quests'] }}</div>
        <div class="kpi-sub">Tantangan kuis terdaftar</div>
      </div>
      <div class="kpi-card">
        <div class="kpi-label">Poin Siswa Tertinggi</div>
        <div class="kpi-value">{{ $stats['highest_score'] }}</div>
        <div class="kpi-sub">Skor pencapaian murid</div>
      </div>
    </section>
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

    <!-- ==============================================
         TAB 1: MANAJEMEN KOTAK LEVEL (N5, N4, N3, N2, N1)
         ============================================== -->
    <div class="guru-tab-content active" id="guru-tab-levels">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Tingkat Level Materi</h3>
          </div>
          <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
            <button class="btn-preset" onclick="addPresetLevel('n3')">+ Tambah N3 Menengah</button>
            <button class="btn-preset" onclick="addPresetLevel('n2')">+ Tambah N2 Lanjutan</button>
            <button class="btn-preset" onclick="addPresetLevel('n1')">+ Tambah N1 Mahir</button>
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
                  <button class="btn-preset" style="padding:0.25rem 0.65rem;" onclick="openEditLevelModal({{ $lvl->id }}, '{{ addslashes($lvl->name) }}', '{{ addslashes($lvl->sub) }}', '{{ $lvl->accent_color }}', {{ $lvl->is_active ? 'true' : 'false' }}, {{ $lvl->order }})">
                    Edit
                  </button>
                  <button class="btn-preset" style="padding:0.25rem 0.65rem; color:#DC2626; border-color:#FECACA;" onclick="deleteLevel({{ $lvl->id }}, '{{ addslashes($lvl->name) }}')">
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

    <!-- ==============================================
         TAB 2: MANAJEMEN MODUL PELAJARAN
         ============================================== -->
    <div class="guru-tab-content" id="guru-tab-lessons">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Daftar Modul Kurikulum</h3>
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
                  <span class="level-code-badge" style="background:{{ $les->level->accent_color ?? '#2563EB' }}; font-size:0.7rem;">
                    {{ strtoupper($les->level->code ?? 'N5') }}
                  </span>
                </td>
                <td>
                  <strong style="font-size:0.95rem; color:#0F172A;">{{ $les->title }}</strong>
                  <div style="font-size:0.78rem; color:#64748B; margin-top:0.15rem;">{{ $les->subtitle }}</div>
                  @if(!empty($les->mascot_tip))
                  <div style="font-size:0.74rem; color:#334155; margin-top:0.35rem; background:#F8FAFC; border:1px solid #E2E8F0; padding:0.3rem 0.55rem; border-radius:6px; max-width:320px;">
                    <strong>Sensei Tanaka:</strong> {{ \Illuminate\Support\Str::limit($les->mascot_tip, 65) }}
                  </div>
                  @endif
                </td>
                <td>
                  <div style="display:flex; align-items:center; gap:0.6rem;">
                    @if(!empty($les->comic_image))
                    <div style="width:70px; height:46px; border-radius:8px; overflow:hidden; border:1.5px solid #CBD5E1; background:#F1F5F9; flex-shrink:0;">
                      <img src="{{ asset($les->comic_image) }}" alt="Komik Modul" style="width:100%; height:100%; object-fit:cover;" />
                    </div>
                    @else
                    <span style="font-size:0.72rem; color:#94A3B8; background:#F1F5F9; padding:0.2rem 0.5rem; border-radius:6px;">Komik Bawaan</span>
                    @endif
                    <div>
                      @if(!empty($les->audio_text))
                      <span style="font-size:0.72rem; font-weight:800; background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; padding:0.2rem 0.55rem; border-radius:12px; display:inline-block;">
                        Audio  {{ \Illuminate\Support\Str::limit($les->audio_label ?: 'Audio Komik', 18) }}
                      </span>
                      @else
                      <span style="font-size:0.72rem; color:#94A3B8;">Tanpa Audio</span>
                      @endif
                    </div>
                  </div>
                </td>
                <td style="font-size:0.85rem; font-weight:700;">{{ $les->est_minutes }} Menit</td>
                <td>
                  <span class="materi-card-badge {{ $les->badge_class }}">{{ $les->badge }}</span>
                </td>
                <td><strong style="color:#2563EB;">{{ $les->quests->count() }}</strong> Soal</td>
                <td style="text-align:right;">
                  <button type="button" class="btn-guru-primary" style="padding:0.3rem 0.8rem; font-size:0.8rem;" onclick="openEditLessonModal({{ $les->id }})">
                    <span>Edit</span>
                  </button>
                  <button type="button" class="btn-preset" style="padding:0.3rem 0.65rem; color:#DC2626; border-color:#FECACA; font-size:0.8rem;" onclick="deleteLesson({{ $les->id }}, '{{ addslashes($les->title) }}')">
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

        <!-- ==============================================
         TAB 3: BANK SOAL QUEST & KUIS INTERAKTIF
         ============================================== -->
    <div class="guru-tab-content" id="guru-tab-quests">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Bank Soal Quest</h3>
          </div>
          <button class="btn-guru-primary" onclick="openAddQuestModal()">
            <span>+ Buat Soal Quest Baru</span>
          </button>
        </div>

        <!-- TOOLBAR PENCARIAN & FILTER QUEST -->
        <div class="master-toolbar-row">
          <div class="toolbar-search-box">
            <input type="text" id="search-quest-input" class="form-control" placeholder="Cari isi pertanyaan quest, opsi, pembahasan..." oninput="filterQuests()" />
          </div>
          <div class="toolbar-filter-group">
            <label>Filter Modul:</label>
            <select id="filter-quest-lesson" onchange="filterQuests()" class="form-control" style="width:auto; min-width:180px;">
              <option value="all">Semua Modul ({{ $quests->count() }} Soal)</option>
              @foreach($lessons as $les)
              <option value="{{ $les->id }}">{{ $les->title }} ({{ strtoupper($les->level->code ?? 'N5') }})</option>
              @endforeach
            </select>
          </div>
          <div class="toolbar-filter-group">
            <label>Tipe:</label>
            <select id="filter-quest-type" onchange="filterQuests()" class="form-control">
              <option value="all">Semua Tipe</option>
              <option value="image">Ada Gambar</option>
              <option value="text">Teks Saja</option>
            </select>
          </div>
          <div class="toolbar-filter-group">
            <label>Sortir:</label>
            <select id="sort-quest-select" onchange="filterQuests()" class="form-control">
              <option value="default">Urutan Bawaan</option>
              <option value="points-desc">Poin Terbesar</option>
              <option value="points-asc">Poin Terkecil</option>
              <option value="question-asc">Pertanyaan (A - Z)</option>
            </select>
          </div>
          <div class="toolbar-count-badge">
            Menampilkan <span id="quest-count-display">{{ $quests->count() }}</span> Soal
          </div>
        </div>

        <div id="quest-list-container" style="display:flex; flex-direction:column; gap:1.2rem;">
          @forelse($quests as $q)
          <div class="quest-admin-item" id="quest-item-{{ $q->id }}" data-id="{{ $q->id }}" data-lesson-id="{{ $q->lesson_id }}" data-points="{{ $q->points }}" data-has-img="{{ !empty($q->image_url) ? 'image' : 'text' }}" data-question="{{ strtolower($q->question) }}" data-order="{{ $q->order_num }}">
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem; flex-wrap:wrap; gap:0.5rem;">
              <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                <span style="background:var(--blue); color:#FFF; font-size:0.75rem; font-weight:800; padding:0.25rem 0.75rem; border-radius:var(--radius-pill);">
                  {{ $q->badge_text }}
                </span>
                <span style="font-size:0.82rem; font-weight:700; color:#475569;">
                  {{ $q->lesson->title ?? 'Pelajaran' }} ({{ strtoupper($q->lesson->level->code ?? 'N5') }})
                </span>
                @if(!empty($q->image_url))
                <span class="badge-has-img">Ada Gambar Ilustrasi</span>
                @else
                <span class="badge-no-img">Teks Saja</span>
                @endif
              </div>
              <div style="display:flex; align-items:center; gap:0.5rem;">
                <span style="background:#FEF3C7; color:#92400E; font-size:0.75rem; font-weight:800; padding:0.25rem 0.7rem; border-radius:var(--radius-pill);">
                  {{ $q->points }} Poin
                </span>
                <button type="button" class="btn-guru-primary" style="padding:0.35rem 0.95rem; font-size:0.82rem;" onclick="openEditQuestModal({{ $q->id }})">
                  <span>Edit Soal</span>
                </button>
                <button type="button" class="btn-preset" style="padding:0.35rem 0.75rem; color:#DC2626; border-color:#FECACA; font-size:0.82rem;" onclick="deleteQuest({{ $q->id }})">
                  Hapus
                </button>
              </div>
            </div>

            <!-- Pertanyaan & Preview Gambar -->
            <div style="display:flex; gap:1.2rem; align-items:flex-start; margin:0.8rem 0; flex-wrap:wrap;">
              @if(!empty($q->image_url))
              <div class="quest-thumb-preview" title="Klik untuk pratinjau">
                <img src="{{ asset($q->image_url) }}" alt="Ilustrasi Soal" />
              </div>
              @endif
              <div style="flex:1; min-width:240px;">
                <div style="font-size:1.05rem; font-weight:800; color:#0F172A; line-height:1.45;">
                  {{ $q->question }}
                </div>
                @if(!empty($q->audio_text))
                <div style="margin-top:0.5rem; font-size:0.82rem; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:0.4rem 0.75rem; display:inline-flex; align-items:center; gap:0.5rem; color:#334155;">
                  <span><strong>Audio {{ $q->audio_label ?: 'Chokai Audio' }}:</strong> {{ \Illuminate\Support\Str::limit($q->audio_text, 70) }}</span>
                </div>
                @endif
              </div>
            </div>

            <!-- Opsi Pilihan Ganda -->
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:0.6rem; margin:0.9rem 0 0.6rem;">
              @foreach($q->options ?? [] as $idx => $opt)
              @php
                $lbl = !empty($opt['label']) ? $opt['label'] : chr(65 + $idx);
                $isCorr = !empty($opt['isCorrect']);
              @endphp
              <div style="background:{{ $isCorr ? '#ECFDF5' : '#FFFFFF' }}; border:1.5px solid {{ $isCorr ? '#10B981' : '#E2E8F0' }}; border-radius:10px; padding:0.6rem 0.85rem; font-size:0.86rem; font-weight:600; display:flex; align-items:center; gap:0.5rem;">
                <span style="font-weight:800; color:{{ $isCorr ? '#065F46' : '#64748B' }}; width:20px;">{{ $lbl }}.</span>
                <span style="flex:1;">{{ $opt['text'] }}</span>
                @if($isCorr)
                <span style="color:#059669; font-weight:900; font-size:0.75rem; background:#D1FAE5; padding:0.15rem 0.5rem; border-radius:var(--radius-pill); white-space:nowrap;">Kunci Benar</span>
                @endif
              </div>
              @endforeach
            </div>

            <!-- Penjelasan Kunci Jawaban -->
            <div style="font-size:0.85rem; color:#1E3A8A; background:#EFF6FF; border:1px solid #BFDBFE; padding:0.6rem 0.95rem; border-radius:6px; margin-top:0.7rem;">
              <strong>Penjelasan:</strong>
              @if(!empty($q->explanation))
                {{ $q->explanation }}
              @else
                <span style="color:#64748B; font-style:italic;">(Belum ada penjelasan — klik Edit Soal untuk menambahkan pembahasan bagi siswa)</span>
              @endif
            </div>
          </div>
          @empty
          <div style="text-align:center; padding:3rem 2rem; color:#94A3B8; background:#FFFFFF; border-radius:16px; border:1.5px dashed #CBD5E1;">
            <p style="font-size:1.1rem; font-weight:700; margin-bottom:0.5rem;">Belum ada soal kuis yang terpasang.</p>
            <p style="font-size:0.88rem; margin-bottom:1.2rem;">Klik tombol di bawah untuk menambah tantangan kuis baru untuk siswa.</p>
            <button class="btn-guru-primary" onclick="openAddQuestModal()">+ Buat Soal Quest Baru</button>
          </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- ==============================================
         TAB 4: PANTAUAN SISWA & REKAP PENILAIAN LATIHAN
         ============================================== -->
    <div class="guru-tab-content" id="guru-tab-students">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Pantauan Penilaian &amp; Siswa</h3>
          </div>
        </div>

        <!-- SUB-NAVIGASI PENILAIAN & SISWA -->
        <div style="display:flex; gap:0.6rem; margin-bottom:1.4rem; border-bottom:1.5px solid #E2E8F0; padding-bottom:0.9rem; flex-wrap:wrap;">
          <button type="button" class="btn-preset active" id="btn-subnav-assessments" onclick="switchStudentSubTab('assessments')" style="font-size:0.85rem; font-weight:700; padding:0.5rem 1.1rem; border-radius:var(--radius-pill);">
            <span>Hasil Penilaian Latihan</span>
          </button>
          <button type="button" class="btn-preset" id="btn-subnav-students" onclick="switchStudentSubTab('students')" style="font-size:0.88rem; font-weight:700; padding:0.55rem 1.2rem; border-radius:var(--radius-pill); display:inline-flex; align-items:center; gap:0.5rem;">
            <span>Daftar Akun Siswa &amp; Leaderboard</span>
          </button>
        </div>

        <!-- ==============================================
             SUB-PANEL 1: REKAP PENILAIAN LATIHAN SISWA
             ============================================== -->
        <div id="subpanel-assessments">
          <!-- MINI RINGKASAN PENILAIAN KELAS -->
          <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; margin-bottom:1.4rem;">
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:1rem 1.2rem;">
              <div style="font-size:0.75rem; font-weight:700; color:#64748B; text-transform:uppercase;">Rata-rata Nilai Kelas</div>
              <div style="font-size:1.6rem; font-weight:800; color:#0F172A; margin:0.2rem 0;">{{ $stats['class_avg_score'] ?? 0 }} <span style="font-size:0.9rem; color:#94A3B8;">/ 100</span></div>
              <div style="font-size:0.75rem; color:#64748B;">Skala nilai evaluasi</div>
            </div>
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:1rem 1.2rem;">
              <div style="font-size:0.75rem; font-weight:700; color:#64748B; text-transform:uppercase;">Tingkat Kelulusan</div>
              <div style="font-size:1.6rem; font-weight:800; color:#0F172A; margin:0.2rem 0;">{{ $stats['pass_rate'] ?? 100 }}%</div>
              <div style="font-size:0.75rem; color:#64748B;">Mencapai KKM (&ge;60)</div>
            </div>
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:1rem 1.2rem;">
              <div style="font-size:0.75rem; font-weight:700; color:#64748B; text-transform:uppercase;">Total Latihan Selesai</div>
              <div style="font-size:1.6rem; font-weight:800; color:#0F172A; margin:0.2rem 0;">{{ $stats['total_assessments'] ?? 0 }}</div>
              <div style="font-size:0.75rem; color:#64748B;">Pengerjaan diserahkan</div>
            </div>
            <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:12px; padding:1rem 1.2rem;">
              <div style="font-size:0.75rem; font-weight:700; color:#64748B; text-transform:uppercase;">Perlu Bimbingan</div>
              <div style="font-size:1.6rem; font-weight:800; color:#0F172A; margin:0.2rem 0;">{{ $stats['remedial_count'] ?? 0 }}</div>
              <div style="font-size:0.75rem; color:#64748B;">Skor di bawah 60</div>
            </div>
          </div>

          <!-- TOOLBAR FILTER PENILAIAN LATIHAN -->
          <div class="master-toolbar-row">
            <div class="toolbar-search-box">
              <input type="text" id="search-assessment-input" class="form-control" placeholder="Cari nama murid, judul materi latihan..." oninput="filterAssessmentsTable()" />
            </div>
            <div class="toolbar-filter-group">
              <label>Filter Siswa:</label>
              <select id="filter-assessment-student" class="form-control" onchange="filterAssessmentsTable()">
                <option value="all">Semua Siswa</option>
                @foreach($students as $std)
                <option value="{{ $std->id }}">{{ $std->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="toolbar-filter-group">
              <label>Grade / Predikat:</label>
              <select id="filter-assessment-grade" class="form-control" onchange="filterAssessmentsTable()">
                <option value="all">Semua Grade</option>
                <option value="A">Grade A (Sangat Baik: 85 - 100)</option>
                <option value="B">Grade B (Baik: 70 - 84)</option>
                <option value="C">Grade C (Cukup: 60 - 69)</option>
                <option value="D">Grade D / Remedial (&lt; 60)</option>
              </select>
            </div>
            <div class="toolbar-filter-group">
              <label>Sortir:</label>
              <select id="sort-assessment-select" class="form-control" onchange="filterAssessmentsTable()">
                <option value="newest">Terbaru Diserahkan</option>
                <option value="score-desc">Nilai Tertinggi (100 - 0)</option>
                <option value="score-asc">Nilai Terendah</option>
                <option value="correct-desc">Jawaban Benar Terbanyak</option>
              </select>
            </div>
            <div class="toolbar-count-badge">
              Menampilkan <span id="assessment-count-display">{{ isset($assessments) ? $assessments->count() : 0 }}</span> Data Nilai
            </div>
          </div>

          <!-- TABEL HASIL PENILAIAN LATIHAN SISWA -->
          <div class="guru-table-wrap">
            <table class="guru-table" id="assessments-table">
              <thead>
                <tr>
                  <th style="width:130px;">Waktu Pengerjaan</th>
                  <th>Nama Murid</th>
                  <th>Materi / Latihan</th>
                  <th style="text-align:center;">Hasil Jawaban (Benar / Salah)</th>
                  <th style="text-align:center; width:110px;">Nilai Akhir</th>
                  <th style="text-align:center; width:90px;">Grade</th>
                  <th style="text-align:center; width:110px;">Status Evaluasi</th>
                </tr>
              </thead>
              <tbody id="assessments-table-body">
                @forelse($assessments ?? [] as $asm)
                <tr class="assessment-table-row" data-id="{{ $asm->id }}" data-student-id="{{ $asm->user_id }}" data-name="{{ strtolower($asm->user->name ?? '') }}" data-title="{{ strtolower($asm->exercise_title) }}" data-score="{{ $asm->score }}" data-correct="{{ $asm->correct_count }}" data-grade="{{ $asm->grade }}" data-status="{{ $asm->status }}">
                  <td style="color:#64748B; font-size:0.82rem; white-space:nowrap;">
                    <strong style="color:#1E293B; display:block;">{{ $asm->created_at ? $asm->created_at->format('d M Y') : 'Hari ini' }}</strong>
                    <span>{{ $asm->created_at ? $asm->created_at->format('H:i') . ' WIB' : '-' }}</span>
                  </td>
                  <td>
                    <div style="display:flex; align-items:center; gap:0.65rem;">
                      <div style="width:36px; height:36px; border-radius:50%; overflow:hidden; flex-shrink:0; border:1.5px solid #CBD5E1; background:#F8FAFC; display:flex; align-items:center; justify-content:center;">
                        @php
                          $sAv = $asm->user->avatar ?? 'img/avatar_default.svg';
                        @endphp
                        @if(str_contains($sAv, '/') || str_contains($sAv, '.svg') || str_contains($sAv, '.png'))
                          <img src="{{ asset($sAv) }}" alt="{{ $asm->user->name ?? 'Siswa' }}" style="width:100%; height:100%; object-fit:cover;" />
                        @else
                          <span>{{ $sAv }}</span>
                        @endif
                      </div>
                      <div>
                        <strong style="color:#0F172A; display:block;">{{ $asm->user->name ?? 'Murid' }}</strong>
                        <span style="font-size:0.75rem; color:#64748B;">{{ $asm->user->email ?? '' }}</span>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div style="font-weight:700; color:#1E293B;">{{ $asm->exercise_title }}</div>
                    @if($asm->lesson)
                      <span style="display:inline-block; margin-top:3px; font-size:0.72rem; padding:2px 8px; border-radius:9999px; background:#EFF6FF; color:#1D4ED8; font-weight:700;">
                        {{ strtoupper($asm->lesson->level->code ?? 'N5') }} / Modul {{ $asm->lesson->lesson_number }}
                      </span>
                    @endif
                  </td>
                  <td style="text-align:center;">
                    <div style="display:inline-flex; align-items:center; gap:6px;">
                      <!-- Badge Benar -->
                      <span style="background:#ECFDF5; color:#065F46; border:1px solid #A7F3D0; font-weight:800; font-size:0.8rem; padding:0.25rem 0.65rem; border-radius:9999px;" title="{{ $asm->correct_count }} Jawaban Benar">
                        <span>{{ $asm->correct_count }} Benar</span>
                      </span>
                      <!-- Badge Salah -->
                      <span style="background:{{ $asm->wrong_count > 0 ? '#FEF2F2' : '#F1F5F9' }}; color:{{ $asm->wrong_count > 0 ? '#991B1B' : '#64748B' }}; border:1px solid {{ $asm->wrong_count > 0 ? '#FECACA' : '#E2E8F0' }}; font-weight:800; font-size:0.8rem; padding:0.25rem 0.65rem; border-radius:9999px;" title="{{ $asm->wrong_count }} Jawaban Salah">
                        <span>{{ $asm->wrong_count }} Salah</span>
                      </span>
                    </div>
                    <div style="font-size:0.72rem; color:#94A3B8; margin-top:3px;">
                      Total: {{ $asm->total_questions }} Soal
                    </div>
                  </td>
                  <td style="text-align:center;">
                    <div style="font-size:1.15rem; font-weight:900; color:{{ $asm->score >= 70 ? '#059669' : ($asm->score >= 60 ? '#D97706' : '#DC2626') }};">
                      {{ $asm->score }} <span style="font-size:0.78rem; font-weight:700; color:#94A3B8;">/ 100</span>
                    </div>
                  </td>
                  <td style="text-align:center;">
                    <span style="display:inline-flex; align-items:center; justify-content:center; width:34px; height:34px; border-radius:50%; font-weight:900; font-size:1.05rem; background:{{ $asm->grade === 'A' ? '#ECFDF5' : ($asm->grade === 'B' ? '#EFF6FF' : ($asm->grade === 'C' ? '#FFFBEB' : '#FEF2F2')) }}; color:{{ $asm->grade === 'A' ? '#059669' : ($asm->grade === 'B' ? '#1D4ED8' : ($asm->grade === 'C' ? '#D97706' : '#DC2626')) }}; border:2px solid {{ $asm->grade === 'A' ? '#A7F3D0' : ($asm->grade === 'B' ? '#BFDBFE' : ($asm->grade === 'C' ? '#FDE68A' : '#FECACA')) }};">
                      {{ $asm->grade }}
                    </span>
                  </td>
                  <td style="text-align:center;">
                    @if($asm->status === 'lulus')
                      <span class="level-status-pill status-active" style="padding:0.3rem 0.8rem; font-size:0.78rem;">Lulus KKM</span>
                    @else
                      <span style="display:inline-block; padding:0.3rem 0.8rem; font-size:0.78rem; font-weight:800; border-radius:9999px; background:#FEF2F2; color:#DC2626; border:1px solid #FECACA;">Remedial</span>
                    @endif
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" style="text-align:center; padding:3rem 2rem; color:#94A3B8;">
                    <p style="font-size:1rem; font-weight:700; margin-bottom:0.4rem;">Belum ada riwayat pengerjaan latihan dari murid.</p>
                    <p style="font-size:0.82rem; margin:0;">Saat siswa mengerjakan kuis quest atau latihan di web siswa, seluruh nilai, rincian benar, dan salah akan otomatis tercatat di sini.</p>
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <!-- ==============================================
             SUB-PANEL 2: DAFTAR AKUN SISWA & LEADERBOARD
             ============================================== -->
        <div id="subpanel-students" style="display:none;">
          <!-- TOOLBAR PENCARIAN & SORTIR SISWA -->
          <div class="master-toolbar-row">
            <div class="toolbar-search-box">
              <input type="text" id="search-student-input" class="form-control" placeholder="Cari nama siswa, email murid..." oninput="filterStudentsTable()" />
            </div>
            <div class="toolbar-filter-group">
              <label>Sortir:</label>
              <select id="sort-student-select" class="form-control" onchange="filterStudentsTable()">
                <option value="score-desc">Poin Tertinggi (#1)</option>
                <option value="score-asc">Poin Terendah</option>
                <option value="name-asc">Nama Siswa (A - Z)</option>
                <option value="name-desc">Nama Siswa (Z - A)</option>
                <option value="lessons-desc">Modul Selesai Terbanyak</option>
              </select>
            </div>
            <div class="toolbar-filter-group">
              <label>Status Belajar:</label>
              <select id="filter-student-status" class="form-control" onchange="filterStudentsTable()">
                <option value="all">Semua Siswa</option>
                <option value="has-score">Sudah Punya Poin (&gt; 0)</option>
                <option value="zero-score">Belum Ada Poin (0)</option>
                <option value="has-lesson">Sudah Selesai Modul</option>
              </select>
            </div>
            <div class="toolbar-count-badge">
              Menampilkan <span id="student-count-display">{{ $students->count() }}</span> Siswa
            </div>
          </div>

          <div class="guru-table-wrap">
            <table class="guru-table" id="students-table">
              <thead>
                <tr>
                  <th style="width:60px;">Peringkat</th>
                  <th>Siswa</th>
                  <th>Email</th>
                  <th>Rata-rata Nilai</th>
                  <th>Latihan Dikerjakan</th>
                  <th>Poin Gamifikasi</th>
                  <th>Materi Selesai</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody id="students-table-body">
                @forelse($students as $idx => $std)
                @php
                  $stdAvg = $std->average_assessment_score;
                  $stdAssCount = $std->assessments ? $std->assessments->count() : 0;
                @endphp
                <tr class="student-table-row" data-rank="{{ $idx + 1 }}" data-name="{{ strtolower($std->name) }}" data-email="{{ strtolower($std->email) }}" data-score="{{ $std->score }}" data-lessons="{{ is_array($std->completed_lessons) ? count($std->completed_lessons) : 0 }}">
                  <td>
                    <strong>#{{ $idx + 1 }}</strong>
                  </td>
                  <td>
                    <div style="display:flex; align-items:center; gap:0.65rem;">
                      <div style="width:36px; height:36px; border-radius:50%; overflow:hidden; flex-shrink:0; border:1.5px solid #CBD5E1; background:#F8FAFC; display:flex; align-items:center; justify-content:center;">
                        @php
                          $stdAv = $std->avatar ?? 'img/avatar_default.svg';
                        @endphp
                        @if(str_contains($stdAv, '/') || str_contains($stdAv, '.svg') || str_contains($stdAv, '.png'))
                          <img src="{{ asset($stdAv) }}" alt="{{ $std->name }}" style="width:100%; height:100%; object-fit:cover;" />
                        @else
                          <span>{{ $stdAv }}</span>
                        @endif
                      </div>
                      <div>
                        <strong style="color:#0F172A;">{{ $std->name }}</strong>
                      </div>
                    </div>
                  </td>
                  <td style="color:#64748B;">{{ $std->email }}</td>
                  <td>
                    @if($stdAvg !== null)
                      <span style="background:{{ $stdAvg >= 70 ? '#ECFDF5' : '#FFFBEB' }}; color:{{ $stdAvg >= 70 ? '#065F46' : '#92400E' }}; border:1px solid {{ $stdAvg >= 70 ? '#A7F3D0' : '#FDE68A' }}; font-weight:800; font-size:0.85rem; padding:0.25rem 0.65rem; border-radius:9999px;">
                        {{ $stdAvg }} / 100
                      </span>
                    @else
                      <span style="color:#94A3B8; font-size:0.8rem;">Belum ada nilai</span>
                    @endif
                  </td>
                  <td>
                    <strong>{{ $stdAssCount }}</strong> Selesai
                  </td>
                  <td>
                    <span style="background:#FEF3C7; color:#92400E; font-weight:800; font-size:0.85rem; padding:0.3rem 0.8rem; border-radius:var(--radius-pill);">
                      {{ $std->score }} Poin
                    </span>
                  </td>
                  <td>
                    <strong>{{ is_array($std->completed_lessons) ? count($std->completed_lessons) : 0 }}</strong> Modul
                  </td>
                  <td>
                    <span class="level-status-pill status-active">Aktif Belajar</span>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="8" style="text-align:center; padding:2rem; color:#94A3B8;">
                    Belum ada murid yang terdaftar.
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ==============================================
         TAB 5: KELOLA MINI GAMES & BANK SOAL GAME
         ============================================== -->
    <div class="guru-tab-content" id="guru-tab-minigames">
      <div class="master-card">
        <div class="master-card-header">
          <div class="master-card-title">
            <h3>Pengaturan Mini Games</h3>
          </div>
          <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
            <button type="button" class="btn-preset" onclick="resetAdminGameDefault()" style="color:#DC2626; border-color:#FECACA;" title="Reset seluruh bank soal kosakata ke bawaan database">Reset Database Soal</button>
            <button type="button" class="btn-guru-primary" onclick="openAddGameQuestionModal()">
              <span>+ Tambah Soal Kosakata</span>
            </button>
          </div>
        </div>

        <div class="admin-minigames-wrap">
          <!-- Game Selection Chips -->
          <div class="admin-games-selector" id="admin-games-selector">
            <button type="button" class="admin-game-chip active" id="chip-game-kana-blast" onclick="switchAdminGameTab('kana-blast')">
              <span>Kana Blast (Turret Blaster)</span>
            </button>
            <button type="button" class="admin-game-chip" id="chip-game-sky-defense" onclick="switchAdminGameTab('sky-defense')">
              <span>Sky Atk Defense</span>
            </button>
            <button type="button" class="admin-game-chip" id="chip-game-flash-card" onclick="switchAdminGameTab('flash-card')">
              <span>Flash Card</span>
            </button>
            <button type="button" class="admin-game-chip" id="chip-game-memory-match" onclick="switchAdminGameTab('memory-match')">
              <span>Sushi Conveyor Rush</span>
            </button>
            <button type="button" class="admin-game-chip" id="chip-game-speed-quiz" onclick="switchAdminGameTab('speed-quiz')">
              <span>Speed Quiz</span>
            </button>
            <button type="button" class="admin-game-chip" id="chip-game-word-builder" onclick="switchAdminGameTab('word-builder')">
              <span>Word Builder</span>
            </button>
          </div>

          <!-- Game Dynamic Details Panel -->
          <div class="admin-game-details" id="admin-game-details">
            <!-- Dynamically populated by JS renderAdminGameView() -->
          </div>
        </div>
      </div>
    </div>

  </main>

    <!-- ==============================================
       MODAL: EDIT PROFIL GURU
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-edit-guru-profile">
    <div class="guru-modal-box" style="max-width: 520px;">
      <div class="guru-modal-header">
        <div>
          <h3>Edit Profil Pengajar</h3>
          <span style="color: #64748B; font-size: 0.82rem;">Kelola nama tampilan, foto avatar, email login, dan kata sandi.</span>
        </div>
        <button type="button" class="btn-close-modal" onclick="closeModal('modal-edit-guru-profile')">&times;</button>
      </div>

      <form action="{{ route('guru.profile.update') }}" method="POST" id="form-edit-guru-profile" onsubmit="handleGuruProfileSubmit(event)">
        @csrf

        <!-- Avatar Selection -->
        <div style="display:flex; flex-direction:column; align-items:center; gap:0.6rem; margin-bottom:1.25rem; padding:1.15rem; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px;">
          <div style="width:72px; height:72px; border-radius:50%; border:2px solid #BA3D27; overflow:hidden; background:#FFFFFF;">
            @php
              $curAvatar = auth()->user()->avatar ?? 'img/avatar_default.svg';
              if (!str_starts_with($curAvatar, 'img/') && !str_starts_with($curAvatar, '/') && !str_starts_with($curAvatar, 'uploads/')) {
                $curAvatar = 'img/' . $curAvatar;
              }
            @endphp
            <img id="guru-profile-avatar-preview" src="{{ asset($curAvatar) }}" alt="Avatar Preview" style="width:100%; height:100%; object-fit:cover; display:block;" />
          </div>
          <span style="font-size:0.8rem; font-weight:700; color:#334155;">Pilih Avatar Karakter</span>
          <div class="avatar-picker-grid">
            <button type="button" class="avatar-option-btn {{ $curAvatar === 'img/avatar_default.svg' ? 'selected' : '' }}" onclick="selectGuruAvatar('img/avatar_default.svg', this)" title="Foto Default">
              <img src="{{ asset('img/avatar_default.svg') }}" alt="Default" />
            </button>
            <button type="button" class="avatar-option-btn {{ str_contains($curAvatar, 'tanaka') ? 'selected' : '' }}" onclick="selectGuruAvatar('img/avatar_tanaka.svg', this)" title="Sensei Tanaka">
              <img src="{{ asset('img/avatar_tanaka.svg') }}" alt="Tanaka" />
            </button>
            <button type="button" class="avatar-option-btn {{ str_contains($curAvatar, 'anggata') ? 'selected' : '' }}" onclick="selectGuruAvatar('img/avatar_anggata.svg', this)" title="Sensei Angga">
              <img src="{{ asset('img/avatar_anggata.svg') }}" alt="Angga" />
            </button>
            <button type="button" class="avatar-option-btn {{ str_contains($curAvatar, 'aoi') ? 'selected' : '' }}" onclick="selectGuruAvatar('img/avatar_aoi.svg', this)" title="Sensei Aoi">
              <img src="{{ asset('img/avatar_aoi.svg') }}" alt="Aoi" />
            </button>
          </div>
          <input type="hidden" name="avatar" id="guru-avatar-input" value="{{ $curAvatar }}" />
        </div>

        <div class="form-group">
          <label>Nama Lengkap Pengajar:</label>
          <input type="text" name="name" id="guru-name-input" class="form-control" value="{{ auth()->user()->name }}" required />
        </div>

        <div class="form-group">
          <label>Alamat Email Akun:</label>
          <input type="email" name="email" id="guru-email-input" class="form-control" value="{{ auth()->user()->email }}" required />
        </div>

        <div class="form-group">
          <label>Ganti Kata Sandi (Opsional):</label>
          <input type="password" name="password" id="guru-password-input" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah sandi..." minlength="6" />
        </div>

        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-guru-profile')">
            Batal
          </button>
          <button type="submit" class="btn-guru-primary" id="btn-save-guru-profile">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==============================================
       MODAL: POPUP SUKSES UPDATE PROFIL GURU
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-profile-success">
    <div class="guru-modal-box" style="max-width: 440px; text-align: center; padding: 2.2rem 1.8rem; border-radius: 24px; box-shadow: 0 20px 45px rgba(0,0,0,0.2);">
      <div style="width: 72px; height: 72px; border-radius: 50%; background: #DCFCE7; color: #16A34A; display: inline-flex; align-items: center; justify-content: center; margin: 0 auto 1.2rem; font-size: 1.1rem; font-weight: 800; box-shadow: 0 10px 25px rgba(22, 163, 74, 0.25);">
        OK
      </div>
      <h3 style="font-size: 1.35rem; font-weight: 800; color: #0F172A; margin: 0 0 0.5rem;" id="modal-profile-success-title">Profil Berhasil Diperbarui!</h3>
      <p style="color: #64748B; font-size: 0.92rem; line-height: 1.5; margin: 0 0 1.4rem;" id="modal-profile-success-msg">
        {{ session('success') ?? 'Data profil Guru Anda telah berhasil disimpan ke database.' }}
      </p>
      <div style="background: #F8FAFC; border: 1.5px solid #E2E8F0; border-radius: 14px; padding: 0.9rem 1.1rem; margin-bottom: 1.5rem; text-align: left;">
        <div style="font-size: 0.78rem; font-weight: 700; color: #94A3B8; text-transform: uppercase; margin-bottom: 0.35rem;">Informasi Akun Guru Terkini:</div>
        <div style="font-size: 0.95rem; font-weight: 800; color: #1E293B; display: flex; align-items: center; gap: 0.5rem;">
          <span>Nama:</span>
          <span id="modal-profile-success-name">{{ auth()->user()->name ?? 'Sensei Tanaka' }}</span>
        </div>
        <div style="font-size: 0.88rem; font-weight: 700; color: #475569; margin-top: 0.35rem; display: flex; align-items: center; gap: 0.5rem;">
          <span>Email:</span>
          <span id="modal-profile-success-email">{{ auth()->user()->email ?? 'guru@sijapanese.id' }}</span>
        </div>
      </div>
      <button type="button" class="btn-primary" onclick="closeModal('modal-profile-success')" style="width: 100%; justify-content: center; padding: 0.85rem 1.5rem; font-size: 0.95rem; font-weight: 800; border-radius: 12px; background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: #FFF; border: none; cursor: pointer; box-shadow: 0 4px 14px rgba(16,185,129,0.35);">
        Siap, Lanjutkan
      </button>
    </div>
  </div>

  <!-- ==============================================
       MODAL: TAMBAH LEVEL KUSTOM
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-add-level">
    <div class="guru-modal-box">
      <div class="guru-modal-header">
        <h3>Tambah Kotak Level Baru</h3>
        <button class="btn-close-modal" onclick="closeModal('modal-add-level')">&times;</button>
      </div>
      <form action="{{ route('guru.levels.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label>Kode Level (Unik, huruf kecil):</label>
          <input type="text" name="code" class="form-control" placeholder="contoh: n3, n2, khusus" required />
        </div>
        <div class="form-group">
          <label>Nama Level:</label>
          <input type="text" name="name" class="form-control" placeholder="contoh: N3 Menengah" required />
        </div>
        <div class="form-group">
          <label>Sub-judul / Deskripsi Pendek:</label>
          <input type="text" name="sub" class="form-control" placeholder="contoh: Pemahaman Konteks Kalimat" required />
        </div>
        <div class="form-group">
          <label>Warna Aksen Kotak (Hex):</label>
          <select name="accent_color" class="form-control">
            <option value="#D9383A">Merah (#D9383A)</option>
            <option value="#2563EB" selected>Biru (#2563EB)</option>
            <option value="#F59E0B">Kuning / Amber (#F59E0B)</option>
            <option value="#10B981">Hijau (#10B981)</option>
            <option value="#8B5CF6">Ungu (#8B5CF6)</option>
          </select>
        </div>
        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-add-level')">Batal</button>
          <button type="submit" class="btn-guru-primary">Simpan Kotak Level</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: EDIT LEVEL -->
  <div class="guru-modal-backdrop" id="modal-edit-level">
    <div class="guru-modal-box">
      <div class="guru-modal-header">
        <h3>Edit Kotak Level</h3>
        <button class="btn-close-modal" onclick="closeModal('modal-edit-level')">&times;</button>
      </div>
      <form id="form-edit-level" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label>Nama Level:</label>
          <input type="text" name="name" id="edit-level-name" class="form-control" required />
        </div>
        <div class="form-group">
          <label>Sub-judul / Deskripsi Pendek:</label>
          <input type="text" name="sub" id="edit-level-sub" class="form-control" required />
        </div>
        <div class="form-group">
          <label>Warna Aksen:</label>
          <select name="accent_color" id="edit-level-color" class="form-control">
            <option value="#D9383A">Merah (#D9383A)</option>
            <option value="#2563EB">Biru (#2563EB)</option>
            <option value="#F59E0B">Kuning / Amber (#F59E0B)</option>
            <option value="#10B981">Hijau (#10B981)</option>
            <option value="#8B5CF6">Ungu (#8B5CF6)</option>
          </select>
        </div>
        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-level')">Batal</button>
          <button type="submit" class="btn-guru-primary">Perbarui Level</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==============================================
       MODAL: TAMBAH MODUL PELAJARAN
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-add-lesson">
    <div class="guru-modal-box">
      <div class="guru-modal-header">
        <h3>Tambah Modul Pelajaran Baru</h3>
        <button class="btn-close-modal" onclick="closeModal('modal-add-lesson')">&times;</button>
      </div>
      <form action="{{ route('guru.lessons.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label>Pilih Kotak Level:</label>
          <select name="level_id" class="form-control" required>
            @foreach($levels as $lvl)
            <option value="{{ $lvl->id }}">{{ $lvl->name }} ({{ strtoupper($lvl->code) }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Nomor Pelajaran:</label>
          <input type="number" name="lesson_number" class="form-control" value="1" min="1" required />
        </div>
        <div class="form-group">
          <label>Judul Modul Pelajaran:</label>
          <input type="text" name="title" class="form-control" placeholder="contoh: Percakapan di Stasiun & Membeli Tiket" required />
        </div>
        <div class="form-group">
          <label>Sub-judul / Rincian Materi:</label>
          <input type="text" name="subtitle" class="form-control" placeholder="contoh: Mempelajari kosakata tiket, petunjuk arah, dan percakapan" />
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem;">
          <div class="form-group">
            <label>Badge Kategori:</label>
            <input type="text" name="badge" class="form-control" value="Modul Baru" />
          </div>
          <div class="form-group">
            <label>Estimasi Menit:</label>
            <input type="number" name="est_minutes" class="form-control" value="15" />
          </div>
        </div>
        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-add-lesson')">Batal</button>
          <button type="submit" class="btn-guru-primary">Simpan Modul</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: EDIT MODUL PELAJARAN (LENGKAP DENGAN KOMIK, AUDIO & CATATAN SENSEI TANAKA) -->
  <div class="guru-modal-backdrop" id="modal-edit-lesson">
    <div class="guru-modal-box" style="max-width:680px;">
      <div class="guru-modal-header">
        <div>
          <h3 id="edit-lesson-modal-title">Edit Modul &amp; Pembahasan Komik</h3>
          <span style="font-size:0.8rem; color:#64748B;">Atur judul, estimasi, ilustrasi komik visual, pelafalan audio, dan catatan Sensei Tanaka</span>
        </div>
        <button class="btn-close-modal" onclick="closeModal('modal-edit-lesson')">&times;</button>
      </div>
      <form id="form-edit-lesson" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Informasi Umum Modul -->
        <div class="form-group">
          <label>Judul Modul:</label>
          <input type="text" name="title" id="edit-lesson-title" class="form-control" required />
        </div>
        <div class="form-group">
          <label>Sub-judul / Rincian Materi:</label>
          <input type="text" name="subtitle" id="edit-lesson-subtitle" class="form-control" />
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem;">
          <div class="form-group">
            <label>Badge Kategori:</label>
            <input type="text" name="badge" id="edit-lesson-badge" class="form-control" />
          </div>
          <div class="form-group">
            <label>Estimasi Menit:</label>
            <input type="number" name="est_minutes" id="edit-lesson-minutes" class="form-control" />
          </div>
        </div>

        <!--  Gambar Komik Pembahasan Awal -->
        <!--  Pengaturan Ilustrasi Komik Cerita Petualangan (Langkah 2) -->
        <div style="background:#F8FAFC; padding:1.2rem; border-radius:14px; border:1.5px solid #E2E8F0; margin-bottom:1.2rem;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem; flex-wrap:wrap; gap:0.5rem;">
            <label style="font-weight:800; color:#0F172A; margin:0;">
              Ilustrasi Komik Cerita Petualangan (Langkah 2):
            </label>
            <div style="display:flex; gap:0.4rem; background:#E2E8F0; padding:3px; border-radius:8px;">
              <button type="button" id="btn-comic-mode-multi" class="btn-preset" style="padding:0.25rem 0.65rem; font-size:0.75rem; font-weight:700; border-radius:6px; background:#FFFFFF; color:#0F172A; border:none; box-shadow:0 1px 3px rgba(0,0,0,0.1);" onclick="setComicMode('multi')">Mode 4 Panel Komik</button>
              <button type="button" id="btn-comic-mode-full" class="btn-preset" style="padding:0.25rem 0.65rem; font-size:0.75rem; font-weight:700; border-radius:6px; background:transparent; color:#64748B; border:none;" onclick="setComicMode('full')">Komik 1 Halaman Penuh</button>
            </div>
          </div>
          <p style="font-size:0.8rem; color:#64748B; margin:0 0 1rem;">Anda dapat mengedit setiap gambar panel komik satu per satu atau mengembalikan ke gambar bawaan default.</p>
          <input type="hidden" name="comic_mode" id="edit-lesson-comic-mode" value="multi" />

          <!-- MODE 4 PANEL -->
          <div id="comic-mode-multi-wrap">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.9rem;">
              
              <!-- PANEL 1 -->
              <div style="background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <span style="font-weight:800; font-size:0.8rem; color:#1E293B;">Panel 1: Bandara / Kedatangan</span>
                  <span id="p1-badge" style="font-size:0.7rem; font-weight:700; padding:2px 6px; border-radius:4px; background:#EFF6FF; color:#2563EB;">Bawaan</span>
                </div>
                <div style="height:85px; border-radius:6px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center;">
                  <img id="p1-preview-img" src="" alt="Panel 1" style="width:100%; height:100%; object-fit:cover; display:none;" />
                  <span id="p1-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Ilustrasi Bawaan (Bandara)</span>
                </div>
                <div>
                  <label style="font-size:0.72rem; color:#64748B; display:block; margin-bottom:2px;">Upload File Baru Panel 1:</label>
                  <input type="file" name="comic_file_panel1" id="p1-file-input" class="form-control" style="font-size:0.75rem; padding:0.3rem;" accept="image/*" onchange="previewIndividualPanelFile(this, 1)" />
                </div>
                <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.74rem; color:#DC2626; cursor:pointer;">
                  <input type="checkbox" name="reset_panel1" value="1" id="p1-reset-chk" onchange="handlePanelResetChange(1)" />
                  <span>Kembalikan ke ilustrasi bawaan</span>
                </label>
              </div>

              <!-- PANEL 2 -->
              <div style="background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <span style="font-weight:800; font-size:0.8rem; color:#1E293B;">Panel 2: Kedai Ramen (ラーメン)</span>
                  <span id="p2-badge" style="font-size:0.7rem; font-weight:700; padding:2px 6px; border-radius:4px; background:#EFF6FF; color:#2563EB;">Bawaan</span>
                </div>
                <div style="height:85px; border-radius:6px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center;">
                  <img id="p2-preview-img" src="" alt="Panel 2" style="width:100%; height:100%; object-fit:cover; display:none;" />
                  <span id="p2-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Ilustrasi Bawaan (Kedai Ramen)</span>
                </div>
                <div>
                  <label style="font-size:0.72rem; color:#64748B; display:block; margin-bottom:2px;">Upload File Baru Panel 2:</label>
                  <input type="file" name="comic_file_panel2" id="p2-file-input" class="form-control" style="font-size:0.75rem; padding:0.3rem;" accept="image/*" onchange="previewIndividualPanelFile(this, 2)" />
                </div>
                <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.74rem; color:#DC2626; cursor:pointer;">
                  <input type="checkbox" name="reset_panel2" value="1" id="p2-reset-chk" onchange="handlePanelResetChange(2)" />
                  <span>Kembalikan ke ilustrasi bawaan</span>
                </label>
              </div>

              <!-- PANEL 3 -->
              <div style="background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <span style="font-weight:800; font-size:0.8rem; color:#1E293B;">Panel 3: Stasiun Tokyo (東京)</span>
                  <span id="p3-badge" style="font-size:0.7rem; font-weight:700; padding:2px 6px; border-radius:4px; background:#EFF6FF; color:#2563EB;">Bawaan</span>
                </div>
                <div style="height:85px; border-radius:6px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center;">
                  <img id="p3-preview-img" src="" alt="Panel 3" style="width:100%; height:100%; object-fit:cover; display:none;" />
                  <span id="p3-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Ilustrasi Bawaan (Stasiun Kereta)</span>
                </div>
                <div>
                  <label style="font-size:0.72rem; color:#64748B; display:block; margin-bottom:2px;">Upload File Baru Panel 3:</label>
                  <input type="file" name="comic_file_panel3" id="p3-file-input" class="form-control" style="font-size:0.75rem; padding:0.3rem;" accept="image/*" onchange="previewIndividualPanelFile(this, 3)" />
                </div>
                <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.74rem; color:#DC2626; cursor:pointer;">
                  <input type="checkbox" name="reset_panel3" value="1" id="p3-reset-chk" onchange="handlePanelResetChange(3)" />
                  <span>Kembalikan ke ilustrasi bawaan</span>
                </label>
              </div>

              <!-- PANEL 4 -->
              <div style="background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px; padding:0.75rem; display:flex; flex-direction:column; gap:0.5rem;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <span style="font-weight:800; font-size:0.8rem; color:#1E293B;">Panel 4: Kedai Sushi (すし)</span>
                  <span id="p4-badge" style="font-size:0.7rem; font-weight:700; padding:2px 6px; border-radius:4px; background:#EFF6FF; color:#2563EB;">Bawaan</span>
                </div>
                <div style="height:85px; border-radius:6px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center;">
                  <img id="p4-preview-img" src="" alt="Panel 4" style="width:100%; height:100%; object-fit:cover; display:none;" />
                  <span id="p4-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Ilustrasi Bawaan (Kedai Sushi)</span>
                </div>
                <div>
                  <label style="font-size:0.72rem; color:#64748B; display:block; margin-bottom:2px;">Upload File Baru Panel 4:</label>
                  <input type="file" name="comic_file_panel4" id="p4-file-input" class="form-control" style="font-size:0.75rem; padding:0.3rem;" accept="image/*" onchange="previewIndividualPanelFile(this, 4)" />
                </div>
                <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.74rem; color:#DC2626; cursor:pointer;">
                  <input type="checkbox" name="reset_panel4" value="1" id="p4-reset-chk" onchange="handlePanelResetChange(4)" />
                  <span>Kembalikan ke ilustrasi bawaan</span>
                </label>
              </div>

            </div>
          </div>

          <!-- MODE 1 HALAMAN PENUH -->
          <div id="comic-mode-full-wrap" style="display:none;">
            <div class="form-group">
              <label style="font-size:0.8rem; color:#475569;">Pilih Template Komik Cerita:</label>
              <select name="comic_template" id="edit-lesson-comic-template" class="form-control" onchange="handleFullTemplateChange()">
                <option value="">-- Tanpa Template (Upload Sendiri di Bawah) --</option>
                <option value="img/comic_ramen.svg">Kedai Ramen Katakana Tokyo (ラーメン)</option>
                <option value="img/comic_aisatsu.svg">Suasana Kelas Salam Aisatsu (おはようございます)</option>
                <option value="img/comic_station.svg">Papan Stasiun Kereta Tokyo (東京 / とうきょう)</option>
                <option value="img/comic_konbini.svg">Minimarket Konbini & Uang Yen (¥150)</option>
                <option value="img/comic_hotel.svg">Check-in Hotel / Ryokan (ホテル)</option>
                <option value="img/comic_directions.svg">Petunjuk Arah Wisata & Stasiun (まっすぐ)</option>
                <option value="img/comic_souvenir.svg">Toko Suvenir Asakusa (おみやげ)</option>
                <option value="img/comic_emergency.svg">Situasi Darurat & Bantuan (トイレ / 英語)</option>
              </select>
            </div>

            <div class="form-group" style="margin-bottom:0.8rem;">
              <label style="font-size:0.8rem; color:#475569;">Upload File Komik 1 Halaman Penuh (PNG, JPG, SVG, WebP):</label>
              <input type="file" name="comic_file_full" id="edit-lesson-comic-file-full" class="form-control" accept="image/*" onchange="previewFullComicFile(this)" />
            </div>

            <!-- Full Preview -->
            <div style="display:flex; align-items:center; gap:1rem; padding:0.6rem; background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px;">
              <div style="width:100px; height:65px; border-radius:8px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; flex-shrink:0; display:flex; align-items:center; justify-content:center;">
                <img id="full-preview-img" src="" alt="Preview Komik" style="width:100%; height:100%; object-fit:cover; display:none;" />
                <span id="full-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Komik Bawaan</span>
              </div>
              <div style="flex:1;">
                <div id="full-preview-text" style="font-size:0.82rem; font-weight:700; color:#334155;">Ilustrasi Komik Bawaan</div>
                <label style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8rem; color:#DC2626; cursor:pointer; margin-top:0.35rem;">
                  <input type="checkbox" name="remove_comic_image" value="1" id="edit-lesson-remove-comic" onchange="handleRemoveAllComicCheckbox()" />
                  <span>Reset seluruh gambar komik ke bawaan sistem</span>
                </label>
              </div>
            </div>
          </div>

        </div>

        <!-- Audio  Audio Pelafalan Percakapan Komik -->
        <div style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:14px; padding:1.2rem; margin-bottom:1.2rem;">
          <label style="font-weight:800; color:#0F172A; display:block; margin-bottom:0.3rem;">
            Audio  Audio Pelafalan Percakapan Komik:
          </label>
          <p style="font-size:0.8rem; color:#64748B; margin:0 0 0.8rem;">Dengarkan suara asli Jepang dialog komik ini langsung di layar belajar siswa</p>
          <div class="form-group">
            <label style="font-size:0.8rem; color:#475569;">Label / Judul Audio:</label>
            <input type="text" name="audio_label" id="edit-lesson-audio-label" class="form-control" placeholder="Contoh: Percakapan Kenji & Sensei Tanaka di Tokyo" />
          </div>
          <div class="form-group" style="margin-bottom:0;">
            <label style="font-size:0.8rem; color:#475569;">Teks Dialog Jepang (Dibacakan Audio Player):</label>
            <textarea name="audio_text" id="edit-lesson-audio-text" class="form-control" rows="3" placeholder="Tuliskan teks kalimat/percakapan bahasa Jepang aslinya..."></textarea>
          </div>
        </div>

        <!-- Catatan Pembahasan Sensei Tanaka & Kiko -->
        <div style="background:#EFF6FF; border:1.5px solid #BFDBFE; border-radius:14px; padding:1.2rem; margin-bottom:1.2rem;">
          <label style="font-weight:800; color:#1E3A8A; display:block; margin-bottom:0.3rem;">
            Catatan Pembahasan Sensei Tanaka &amp; Kiko (Langkah 1 &amp; Langkah 2):
          </label>
          <p style="font-size:0.8rem; color:#3B82F6; margin:0 0 0.6rem;">Pesan dan tips penting dari Sensei Tanaka yang ditampilkan di bawah komik dan pengantar modul</p>
          <textarea name="mascot_tip" id="edit-lesson-mascot-tip" class="form-control" rows="3" placeholder="Tuliskan tips belajar, penjelasan tata bahasa, atau trik mengingat dari Sensei Tanaka..."></textarea>
        </div>

        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-lesson')">Batal</button>
          <button type="submit" class="btn-guru-primary">Perbarui Modul &amp; Komik</button>
        </div>
      </form>
    </div>
  </div>

    <!-- ==============================================
       MODAL: TAMBAH SOAL QUEST BARU
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-add-quest">
    <div class="guru-modal-box" style="max-width:680px;">
      <div class="guru-modal-header">
        <div>
          <h3>Buat Soal Quest Baru</h3>
          <span style="font-size:0.8rem; color:#64748B;">Lengkapi pertanyaan, pilihan jawaban, kunci benar, gambar, dan penjelasan</span>
        </div>
        <button class="btn-close-modal" onclick="closeModal('modal-add-quest')">&times;</button>
      </div>
      <form action="{{ route('guru.quests.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- 1. Tautan Modul Pelajaran -->
        <div class="form-group">
          <label>Tautkan ke Modul Pelajaran:</label>
          <select name="lesson_id" class="form-control" required>
            @foreach($lessons as $les)
            <option value="{{ $les->id }}">{{ $les->title }} ({{ strtoupper($les->level->code ?? 'N5') }})</option>
            @endforeach
          </select>
        </div>

        <!-- 2. Pertanyaan Soal -->
        <div class="form-group">
          <label>Teks Pertanyaan Soal:</label>
          <textarea name="question" class="form-control" rows="3" placeholder="Tuliskan pertanyaan soal latihan..." required></textarea>
        </div>

        <!-- 3. Badge & Poin -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem;">
          <div class="form-group">
            <label>Badge Header:</label>
            <input type="text" name="badge_text" class="form-control" value="Tantangan Quest" />
          </div>
          <div class="form-group">
            <label>Poin Hadiah Kuis:</label>
            <input type="number" name="points" class="form-control" value="25" />
          </div>
        </div>

        <!-- 4. Gambar Ilustrasi Soal -->
        <div style="background:#F8FAFC; padding:1.2rem; border-radius:14px; border:1.5px solid #E2E8F0; margin-bottom:1.2rem;">
          <label style="font-weight:800; color:#0F172A; display:block; margin-bottom:0.3rem;">
            Gambar Ilustrasi Soal (Opsional):
          </label>
          <p style="font-size:0.8rem; color:#64748B; margin:0 0 0.8rem;">Pilih template komik visual beresolusi tajam atau upload file gambar sendiri</p>

          <div class="form-group">
            <label style="font-size:0.8rem; color:#475569;">Pilih Template Ilustrasi Komik:</label>
            <select name="image_url" id="add-quest-image-url" class="form-control" onchange="handleImageTemplateChange('add')">
              <option value="">-- Tanpa Ilustrasi Gambar (Hanya Teks) --</option>
              <option value="img/comic_ramen.svg">Kedai Ramen Katakana (ラーメン)</option>
              <option value="img/comic_aisatsu.svg">Suasana Kelas Aisatsu (おはようございます)</option>
              <option value="img/comic_station.svg">Papan Stasiun Kereta Tokyo (東京 / とうきょう)</option>
              <option value="img/comic_konbini.svg">Minimarket Konbini & Uang Yen (¥150)</option>
              <option value="img/comic_hotel.svg">Check-in Hotel / Ryokan (ホテル)</option>
              <option value="img/comic_directions.svg">Petunjuk Arah Wisata & Stasiun (まっすぐ)</option>
              <option value="img/comic_souvenir.svg">Toko Suvenir Asakusa (おみやげ)</option>
              <option value="img/comic_emergency.svg">Situasi Darurat & Bantuan (トイレ / 英語)</option>
              <option value="__custom__">-- Masukkan Path / URL Gambar Kustom --</option>
            </select>
          </div>

          <div class="form-group" id="add-quest-custom-url-group" style="display:none;">
            <label style="font-size:0.8rem; color:#475569;">Path / URL Gambar Kustom:</label>
            <input type="text" id="add-quest-custom-url" class="form-control" placeholder="Contoh: img/comic_ramen.svg atau https://..." oninput="handleCustomUrlInput('add')" />
          </div>

          <div class="form-group" style="margin-bottom:0.8rem;">
            <label style="font-size:0.8rem; color:#475569;">Atau Upload File Gambar Baru (PNG, JPG, SVG, WebP):</label>
            <input type="file" name="image_file" class="form-control" accept="image/*" onchange="previewUploadedImage('add', this)" />
          </div>

          <!-- Live Preview -->
          <div id="add-quest-preview-wrap" style="display:flex; align-items:center; gap:1rem; padding:0.6rem; background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px;">
            <div style="width:90px; height:60px; border-radius:8px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; flex-shrink:0; display:flex; align-items:center; justify-content:center;">
              <img id="add-quest-preview-img" src="" alt="Preview Gambar" style="width:100%; height:100%; object-fit:cover; display:none;" />
              <span id="add-quest-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Tanpa Gambar</span>
            </div>
            <div style="flex:1;">
              <div id="add-quest-preview-text" style="font-size:0.82rem; font-weight:700; color:#334155;">Tidak ada gambar dipilih</div>
            </div>
          </div>
        </div>

        <!-- 5. Semua Pilihan Jawaban (A, B, C, D) & Kunci Benar -->
        <div style="background:#F8FAFC; padding:1.2rem; border-radius:14px; border:1.5px solid #E2E8F0; margin-bottom:1.2rem;">
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.8rem; flex-wrap:wrap; gap:0.5rem;">
            <label style="font-weight:800; color:#0F172A; margin:0;">
              Pilihan Jawaban (Pilih Radio Jawaban Benar):
            </label>
            <span style="font-size:0.78rem; background:#DCFCE7; color:#166534; font-weight:700; padding:0.2rem 0.6rem; border-radius:var(--radius-pill);">
              Tandai 1 radio button sebagai kunci benar
            </span>
          </div>

          <div style="display:flex; flex-direction:column; gap:0.75rem;">
            <!-- OPSI A -->
            <div class="opt-row-box is-correct" id="add-opt-box-a" style="display:flex; align-items:center; gap:0.6rem; background:#ECFDF5; border:1.5px solid #10B981; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="A" id="add-radio-opt-a" checked style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('add')" required />
              <span style="font-weight:800; color:#1E293B; width:20px;">A.</span>
              <input type="text" name="opt_a" class="form-control" placeholder="Pilihan A..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="add-badge-correct-a" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto;">Kunci Benar</span>
            </div>

            <!-- OPSI B -->
            <div class="opt-row-box" id="add-opt-box-b" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="B" id="add-radio-opt-b" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('add')" />
              <span style="font-weight:800; color:#1E293B; width:20px;">B.</span>
              <input type="text" name="opt_b" class="form-control" placeholder="Pilihan B..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="add-badge-correct-b" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>

            <!-- OPSI C -->
            <div class="opt-row-box" id="add-opt-box-c" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="C" id="add-radio-opt-c" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('add')" />
              <span style="font-weight:800; color:#1E293B; width:20px;">C.</span>
              <input type="text" name="opt_c" class="form-control" placeholder="Pilihan C..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="add-badge-correct-c" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>

            <!-- OPSI D -->
            <div class="opt-row-box" id="add-opt-box-d" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="D" id="add-radio-opt-d" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('add')" />
              <span style="font-weight:800; color:#1E293B; width:20px;">D.</span>
              <input type="text" name="opt_d" class="form-control" placeholder="Pilihan D..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="add-badge-correct-d" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>
          </div>
        </div>

        <!-- 6. Penjelasan Kunci Jawaban -->
        <div class="form-group" style="background:#EFF6FF; padding:1.2rem; border-radius:14px; border:1.5px solid #BFDBFE;">
          <label style="font-weight:800; color:#1E3A8A; display:block; margin-bottom:0.4rem;">
             Penjelasan Kunci Jawaban:
          </label>
          <p style="font-size:0.8rem; color:#3B82F6; margin:0 0 0.6rem;">Penjelasan ini akan muncul di layar siswa saat mereka menjawab soal untuk membantu pemahaman materi secara mendalam.</p>
          <textarea name="explanation" class="form-control" rows="3" placeholder="Jelaskan alasan jawaban benar agar siswa memahami konsepnya..."></textarea>
        </div>

        <!-- 7. Audio Percakapan Chokai (Opsional) -->
        <details style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; padding:0.8rem 1rem; margin-bottom:1.2rem;">
          <summary style="font-weight:800; color:#475569; cursor:pointer; font-size:0.88rem;">
            Audio  Pengaturan Audio Chokai (Listening Dialogue - Opsional)
          </summary>
          <div style="margin-top:0.8rem; display:flex; flex-direction:column; gap:0.6rem;">
            <div class="form-group" style="margin:0;">
              <label style="font-size:0.8rem;">Label Audio:</label>
              <input type="text" name="audio_label" class="form-control" placeholder="Contoh: Percakapan di Kedai Ramen" />
            </div>
            <div class="form-group" style="margin:0;">
              <label style="font-size:0.8rem;">Teks Percakapan Audio (Jepang):</label>
              <textarea name="audio_text" class="form-control" rows="2" placeholder="Teks dialog Jepang yang akan dibacakan mesin suara TTS..."></textarea>
            </div>
          </div>
        </details>

        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-add-quest')">Batal</button>
          <button type="submit" class="btn-guru-primary">Simpan Soal Baru</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==============================================
       MODAL: EDIT SOAL QUEST (LENGKAP SEMUA FITUR)
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-edit-quest">
    <div class="guru-modal-box" style="max-width:680px;">
      <div class="guru-modal-header">
        <div>
          <h3 id="edit-quest-modal-title">Edit Soal Quest</h3>
          <span style="font-size:0.8rem; color:#64748B;">Perbarui pertanyaan, gambar, semua pilihan opsi, kunci jawaban, dan penjelasannya</span>
        </div>
        <button class="btn-close-modal" onclick="closeModal('modal-edit-quest')">&times;</button>
      </div>
      <form id="form-edit-quest" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- 1. Tautan Modul Pelajaran -->
        <div class="form-group">
          <label>Tautkan ke Modul Pelajaran:</label>
          <select name="lesson_id" id="edit-quest-lesson-id" class="form-control" required>
            @foreach($lessons as $les)
            <option value="{{ $les->id }}">{{ $les->title }} ({{ strtoupper($les->level->code ?? 'N5') }})</option>
            @endforeach
          </select>
        </div>

        <!-- 2. Pertanyaan Soal -->
        <div class="form-group">
          <label>Teks Pertanyaan Soal:</label>
          <textarea name="question" id="edit-quest-question" class="form-control" rows="3" placeholder="Tuliskan pertanyaan soal latihan..." required></textarea>
        </div>

        <!-- 3. Badge & Poin -->
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.8rem;">
          <div class="form-group">
            <label>Badge Header:</label>
            <input type="text" name="badge_text" id="edit-quest-badge" class="form-control" placeholder="Contoh: Soal 1 • Identifikasi Bentuk" />
          </div>
          <div class="form-group">
            <label>Poin Hadiah Kuis:</label>
            <input type="number" name="points" id="edit-quest-points" class="form-control" value="25" />
          </div>
        </div>

        <!-- 4. Gambar Ilustrasi Soal -->
        <div style="background:#F8FAFC; padding:1.2rem; border-radius:14px; border:1.5px solid #E2E8F0; margin-bottom:1.2rem;">
          <label style="font-weight:800; color:#0F172A; display:block; margin-bottom:0.3rem;">
            Gambar Ilustrasi Soal:
          </label>
          <p style="font-size:0.8rem; color:#64748B; margin:0 0 0.8rem;">Ganti dengan template komik visual, upload gambar baru, atau hapus gambar</p>

          <div class="form-group">
            <label style="font-size:0.8rem; color:#475569;">Pilih Template Ilustrasi Komik:</label>
            <select name="image_url" id="edit-quest-image-url" class="form-control" onchange="handleImageTemplateChange('edit')">
              <option value="">-- Tanpa Ilustrasi Gambar (Hanya Teks) --</option>
              <option value="img/comic_ramen.svg">Kedai Ramen Katakana (ラーメン)</option>
              <option value="img/comic_aisatsu.svg">Suasana Kelas Aisatsu (おはようございます)</option>
              <option value="img/comic_station.svg">Papan Stasiun Kereta Tokyo (東京 / とうきょう)</option>
              <option value="img/comic_konbini.svg">Minimarket Konbini & Uang Yen (¥150)</option>
              <option value="img/comic_hotel.svg">Check-in Hotel / Ryokan (ホテル)</option>
              <option value="img/comic_directions.svg">Petunjuk Arah Wisata & Stasiun (まっすぐ)</option>
              <option value="img/comic_souvenir.svg">Toko Suvenir Asakusa (おみやげ)</option>
              <option value="img/comic_emergency.svg">Situasi Darurat & Bantuan (トイレ / 英語)</option>
              <option value="__custom__">-- Masukkan Path / URL Gambar Kustom --</option>
            </select>
          </div>

          <div class="form-group" id="edit-quest-custom-url-group" style="display:none;">
            <label style="font-size:0.8rem; color:#475569;">Path / URL Gambar Kustom:</label>
            <input type="text" id="edit-quest-custom-url" class="form-control" placeholder="Contoh: img/comic_ramen.svg atau https://..." oninput="handleCustomUrlInput('edit')" />
          </div>

          <div class="form-group" style="margin-bottom:0.8rem;">
            <label style="font-size:0.8rem; color:#475569;">Atau Upload File Gambar Baru (PNG, JPG, SVG, WebP):</label>
            <input type="file" name="image_file" id="edit-quest-image-file" class="form-control" accept="image/*" onchange="previewUploadedImage('edit', this)" />
          </div>

          <!-- Live Preview & Checkbox Hapus -->
          <div id="edit-quest-preview-wrap" style="display:flex; align-items:center; gap:1rem; padding:0.6rem; background:#FFFFFF; border:1px solid #CBD5E1; border-radius:10px;">
            <div style="width:90px; height:60px; border-radius:8px; overflow:hidden; background:#F1F5F9; border:1px solid #E2E8F0; flex-shrink:0; display:flex; align-items:center; justify-content:center;">
              <img id="edit-quest-preview-img" src="" alt="Preview Gambar" style="width:100%; height:100%; object-fit:cover; display:none;" />
              <span id="edit-quest-preview-none" style="font-size:0.75rem; color:#94A3B8; text-align:center;">Tanpa Gambar</span>
            </div>
            <div style="flex:1;">
              <div id="edit-quest-preview-text" style="font-size:0.82rem; font-weight:700; color:#334155;">Tidak ada gambar terpasang</div>
              <label style="display:inline-flex; align-items:center; gap:0.4rem; font-size:0.8rem; color:#DC2626; cursor:pointer; margin-top:0.35rem;">
                <input type="checkbox" name="remove_image" value="1" id="edit-quest-remove-image" onchange="handleRemoveImageCheckbox('edit')" />
                <span>Hapus gambar dari soal ini (jadikan teks saja)</span>
              </label>
            </div>
          </div>
        </div>

        <!-- 5. Semua Pilihan Jawaban (A, B, C, D) & Kunci Benar -->
        <div style="background:#F8FAFC; padding:1.2rem; border-radius:14px; border:1.5px solid #E2E8F0; margin-bottom:1.2rem;">
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.8rem; flex-wrap:wrap; gap:0.5rem;">
            <label style="font-weight:800; color:#0F172A; margin:0;">
              Semua Pilihan Jawaban &amp; Kunci Benar:
            </label>
            <span style="font-size:0.78rem; background:#DCFCE7; color:#166534; font-weight:700; padding:0.2rem 0.6rem; border-radius:var(--radius-pill);">
              Pilih radio button pada opsi yang benar
            </span>
          </div>

          <div style="display:flex; flex-direction:column; gap:0.75rem;">
            <!-- OPSI A -->
            <div class="opt-row-box" id="edit-opt-box-a" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="A" id="edit-radio-opt-a" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('edit')" required />
              <span style="font-weight:800; color:#1E293B; width:20px;">A.</span>
              <input type="text" name="opt_a" id="edit-quest-opt-a" class="form-control" placeholder="Teks pilihan A..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="edit-badge-correct-a" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>

            <!-- OPSI B -->
            <div class="opt-row-box" id="edit-opt-box-b" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="B" id="edit-radio-opt-b" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('edit')" />
              <span style="font-weight:800; color:#1E293B; width:20px;">B.</span>
              <input type="text" name="opt_b" id="edit-quest-opt-b" class="form-control" placeholder="Teks pilihan B..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="edit-badge-correct-b" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>

            <!-- OPSI C -->
            <div class="opt-row-box" id="edit-opt-box-c" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="C" id="edit-radio-opt-c" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('edit')" />
              <span style="font-weight:800; color:#1E293B; width:20px;">C.</span>
              <input type="text" name="opt_c" id="edit-quest-opt-c" class="form-control" placeholder="Teks pilihan C..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="edit-badge-correct-c" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>

            <!-- OPSI D -->
            <div class="opt-row-box" id="edit-opt-box-d" style="display:flex; align-items:center; gap:0.6rem; background:#FFFFFF; border:1.5px solid #CBD5E1; border-radius:10px; padding:0.4rem 0.8rem;">
              <input type="radio" name="correct_opt" value="D" id="edit-radio-opt-d" style="width:18px; height:18px; cursor:pointer;" onchange="highlightCorrectOption('edit')" />
              <span style="font-weight:800; color:#1E293B; width:20px;">D.</span>
              <input type="text" name="opt_d" id="edit-quest-opt-d" class="form-control" placeholder="Teks pilihan D..." required style="border:none; box-shadow:none; padding:0.4rem 0.2rem;" />
              <span class="correct-badge-pill" id="edit-badge-correct-d" style="font-size:0.72rem; font-weight:800; color:#10B981; margin-left:auto; display:none;">Kunci Benar</span>
            </div>
          </div>
        </div>

        <!-- 6. Penjelasan Kunci Jawaban -->
        <div class="form-group" style="background:#EFF6FF; padding:1.2rem; border-radius:14px; border:1.5px solid #BFDBFE;">
          <label style="font-weight:800; color:#1E3A8A; display:block; margin-bottom:0.4rem;">
             Penjelasan / Pembahasan Kunci Jawaban:
          </label>
          <p style="font-size:0.8rem; color:#3B82F6; margin:0 0 0.6rem;">Penjelasan ini akan muncul di layar siswa saat mereka menjawab kuis untuk membantu pemahaman materi secara mendalam.</p>
          <textarea name="explanation" id="edit-quest-explanation" class="form-control" rows="3" placeholder="Tuliskan alasan mengapa jawaban tersebut benar..."></textarea>
        </div>

        <!-- 7. Audio Percakapan Chokai (Opsional) -->
        <details style="background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:12px; padding:0.8rem 1rem; margin-bottom:1.2rem;">
          <summary style="font-weight:800; color:#475569; cursor:pointer; font-size:0.88rem;">
            Audio  Pengaturan Audio Chokai (Listening Dialogue - Opsional)
          </summary>
          <div style="margin-top:0.8rem; display:flex; flex-direction:column; gap:0.6rem;">
            <div class="form-group" style="margin:0;">
              <label style="font-size:0.8rem;">Label Audio:</label>
              <input type="text" name="audio_label" id="edit-quest-audio-label" class="form-control" placeholder="Contoh: Percakapan Rin & Guru Kucing" />
            </div>
            <div class="form-group" style="margin:0;">
              <label style="font-size:0.8rem;">Teks Percakapan Audio (Jepang):</label>
              <textarea name="audio_text" id="edit-quest-audio-text" class="form-control" rows="2" placeholder="Teks dialog Jepang yang akan dibacakan mesin suara TTS..."></textarea>
            </div>
          </div>
        </details>

        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-edit-quest')">Batal</button>
          <button type="submit" class="btn-guru-primary">Simpan Perubahan Soal</button>
        </div>
      </form>
    </div>
  <!-- ==============================================
       MODAL: TAMBAH SUB-MODE MINIGAME BARU
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-add-submode">
    <div class="guru-modal-box">
      <div class="guru-modal-header">
        <h3>Tambah Sub-Mode Game Baru</h3>
        <button type="button" class="btn-close-modal" onclick="closeModal('modal-add-submode')">&times;</button>
      </div>
      <form onsubmit="submitAddSubMode(event)">
        <div class="form-group">
          <label>Game Tujuan:</label>
          <input type="text" id="submode-target-game" class="form-control" readonly style="background:#F1F5F9; font-weight:700;" />
        </div>
        <div class="form-group">
          <label>ID Sub-Mode (Unik, huruf kecil tanpa spasi):</label>
          <input type="text" id="submode-id" class="form-control" placeholder="contoh: kanji-n5, kanji-n4, tema-hewan" required />
          <small style="color:#64748B;">Digunakan sebagai pengenal teknis sub-mode.</small>
        </div>
        <div class="form-group">
          <label>Nama Tampilan Sub-Mode (Muncul di layar siswa):</label>
          <input type="text" id="submode-name" class="form-control" placeholder="contoh: Kanji N5 Dasar (日, 月, dll.)" required />
        </div>
        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-add-submode')">Batal</button>
          <button type="submit" class="btn-guru-primary">Tambahkan Sub-Mode</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==============================================
       MODAL: TAMBAH / EDIT SOAL MINIGAME
       ============================================== -->
  <div class="guru-modal-backdrop" id="modal-add-game-question">
    <div class="guru-modal-box">
      <div class="guru-modal-header">
        <h3 id="modal-game-q-title">Tambah Soal Kosakata Game (Database)</h3>
        <button type="button" class="btn-close-modal" onclick="closeModal('modal-add-game-question')">&times;</button>
      </div>
      <form onsubmit="submitAddGameQuestion(event)">
        <input type="hidden" id="game-q-edit-id" value="" />
        <div class="form-group">
          <label>Game Tujuan:</label>
          <select id="game-q-target" class="form-control" onchange="updateSubmodeDropdownForModal()">
            <option value="kana-blast">Kana Blast (Turret Blaster)</option>
            <option value="sky-defense">Sky Atk Defense (Gerbang Desa)</option>
            <option value="flash-card">Flash Card</option>
            <option value="memory-match">Sushi Conveyor Rush</option>
            <option value="speed-quiz">Speed Quiz</option>
            <option value="word-builder">Word Builder</option>
          </select>
        </div>
        <div class="form-group">
          <label>Sub-Mode / Kategori Soal:</label>
          <select id="game-q-submode" class="form-control" required>
            <!-- Populated dynamically -->
          </select>
        </div>
        <div class="form-group">
          <label>Kata / Aksara Bahasa Jepang:</label>
          <input type="text" id="game-q-char" class="form-control" placeholder="contoh: かさ atau ねこ atau パン atau 日" required style="font-size:1.15rem; font-family:'Noto Sans JP', sans-serif;" />
        </div>
        <div class="form-group">
          <label>Romaji / Cara Baca Latin:</label>
          <input type="text" id="game-q-romaji" class="form-control" placeholder="contoh: kasa atau neko atau pan atau hi" required />
        </div>
        <div class="form-group">
          <label>Arti Bahasa Indonesia:</label>
          <input type="text" id="game-q-mean" class="form-control" placeholder="contoh: Payung atau Kucing atau Roti atau Matahari" required />
        </div>
        <div class="modal-btn-row">
          <button type="button" class="btn-cancel" onclick="closeModal('modal-add-game-question')">Batal</button>
          <button type="submit" class="btn-guru-primary">Simpan ke Database SQLite</button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/app.js') }}"></script>
  <script>
    // Tab Switching
    function switchGuruTab(tabKey, targetBtn = null) {
      document.querySelectorAll('.guru-tab-btn').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.guru-tab-content').forEach(c => c.classList.remove('active'));

      if (targetBtn && targetBtn.classList) {
        targetBtn.classList.add('active');
      } else {
        const found = document.querySelector(`.guru-tab-btn[data-tab="${tabKey}"]`) || 
                      Array.from(document.querySelectorAll('.guru-tab-btn')).find(b => b.getAttribute('onclick') && b.getAttribute('onclick').includes(tabKey));
        if (found) found.classList.add('active');
      }

      const target = document.getElementById('guru-tab-' + tabKey);
      if (target) {
        target.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      if (tabKey === 'minigames') {
        renderAdminGameView();
      }
    }

    function selectGuruAvatar(avatarPath, btnElem) {
      document.getElementById('guru-avatar-input').value = avatarPath;
      const preview = document.getElementById('guru-profile-avatar-preview');
      if (preview) {
        preview.src = '/' + avatarPath.replace(/^\//, '');
      }
      document.querySelectorAll('.avatar-option-btn').forEach(b => b.classList.remove('selected'));
      if (btnElem) btnElem.classList.add('selected');
    }

    function setGuruAvatar(avatarPath) {
      selectGuruAvatar(avatarPath, null);
    }
    // Modal Helpers
    function openModal(id) {
      document.getElementById(id).classList.add('show');
    }
    function closeModal(id) {
      document.getElementById(id).classList.remove('show');
    }

    function openAddLevelModal() {
      openModal('modal-add-level');
    }

    function openEditLevelModal(id, name, sub, color, isActive, order) {
      document.getElementById('form-edit-level').action = '/guru/levels/' + id;
      document.getElementById('edit-level-name').value = name;
      document.getElementById('edit-level-sub').value = sub;
      document.getElementById('edit-level-color').value = color;
      openModal('modal-edit-level');
    }

    // One-Click Preset Add (N3 / N2 / N1)
    async function addPresetLevel(code) {
      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      try {
        const res = await fetch('/guru/levels/preset', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ preset: code })
        });
        const data = await res.json();
        if (data.success) {
          alert('' + data.message);
          window.location.reload();
        } else {
          alert(data.message || 'Gagal menambahkan level preset.');
        }
      } catch (err) {
        alert('Terjadi kesalahan koneksi.');
      }
    }

    async function deleteLevel(id, name) {
      if (!confirm('Hapus kotak level "' + name + '" beserta modul di dalamnya?')) return;
      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      try {
        const res = await fetch('/guru/levels/' + id, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          }
        });
        const data = await res.json();
        if (data.success) {
          window.location.reload();
        }
      } catch (err) {
        alert('Gagal menghapus level.');
      }
    }

    const allLessonsData = @json($lessons);

    function openAddLessonModal() {
      openModal('modal-add-lesson');
    }

    function setComicMode(mode) {
      const modeMulti = document.getElementById('comic-mode-multi-wrap');
      const modeFull = document.getElementById('comic-mode-full-wrap');
      const btnMulti = document.getElementById('btn-comic-mode-multi');
      const btnFull = document.getElementById('btn-comic-mode-full');
      const modeInp = document.getElementById('edit-lesson-comic-mode');
      if (modeInp) modeInp.value = mode;

      if (mode === 'multi') {
        if (modeMulti) modeMulti.style.display = 'block';
        if (modeFull) modeFull.style.display = 'none';
        if (btnMulti) {
          btnMulti.style.background = '#FFFFFF';
          btnMulti.style.color = '#0F172A';
          btnMulti.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
        }
        if (btnFull) {
          btnFull.style.background = 'transparent';
          btnFull.style.color = '#64748B';
          btnFull.style.boxShadow = 'none';
        }
      } else {
        if (modeMulti) modeMulti.style.display = 'none';
        if (modeFull) modeFull.style.display = 'block';
        if (btnFull) {
          btnFull.style.background = '#FFFFFF';
          btnFull.style.color = '#0F172A';
          btnFull.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
        }
        if (btnMulti) {
          btnMulti.style.background = 'transparent';
          btnMulti.style.color = '#64748B';
          btnMulti.style.boxShadow = 'none';
        }
      }
    }

    function previewIndividualPanelFile(input, panelNum) {
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          const img = document.getElementById(`p${panelNum}-preview-img`);
          const noneTxt = document.getElementById(`p${panelNum}-preview-none`);
          const badge = document.getElementById(`p${panelNum}-badge`);
          const resetChk = document.getElementById(`p${panelNum}-reset-chk`);
          if (resetChk) resetChk.checked = false;
          if (img) {
            img.src = e.target.result;
            img.style.display = 'block';
          }
          if (noneTxt) noneTxt.style.display = 'none';
          if (badge) {
            badge.textContent = 'File Baru Terpilih';
            badge.style.background = '#FEF3C7';
            badge.style.color = '#B45309';
          }
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    function handlePanelResetChange(panelNum) {
      const resetChk = document.getElementById(`p${panelNum}-reset-chk`);
      const fileInp = document.getElementById(`p${panelNum}-file-input`);
      const img = document.getElementById(`p${panelNum}-preview-img`);
      const noneTxt = document.getElementById(`p${panelNum}-preview-none`);
      const badge = document.getElementById(`p${panelNum}-badge`);

      if (resetChk && resetChk.checked) {
        if (fileInp) fileInp.value = '';
        if (img) { img.src = ''; img.style.display = 'none'; }
        if (noneTxt) noneTxt.style.display = 'block';
        if (badge) {
          badge.textContent = 'Akan Direset Bawaan';
          badge.style.background = '#FEE2E2';
          badge.style.color = '#DC2626';
        }
      } else {
        const lesId = window.currentEditingLessonId;
        const les = allLessonsData.find(item => item.id == lesId);
        populatePanelData(les);
      }
    }

    function previewFullComicFile(input) {
      if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          const img = document.getElementById('full-preview-img');
          const noneTxt = document.getElementById('full-preview-none');
          const prevTxt = document.getElementById('full-preview-text');
          const remChk = document.getElementById('edit-lesson-remove-comic');
          if (remChk) remChk.checked = false;
          if (img) { img.src = e.target.result; img.style.display = 'block'; }
          if (noneTxt) noneTxt.style.display = 'none';
          if (prevTxt) prevTxt.textContent = 'File baru: ' + input.files[0].name;
        };
        reader.readAsDataURL(input.files[0]);
      }
    }

    function handleFullTemplateChange() {
      const sel = document.getElementById('edit-lesson-comic-template');
      const img = document.getElementById('full-preview-img');
      const noneTxt = document.getElementById('full-preview-none');
      const prevTxt = document.getElementById('full-preview-text');
      const val = sel.value;
      if (val) {
        const src = (val.startsWith('http') || val.startsWith('/')) ? val : ('/' + val);
        if (img) { img.src = src; img.style.display = 'block'; }
        if (noneTxt) noneTxt.style.display = 'none';
        if (prevTxt) prevTxt.textContent = 'Template: ' + val;
      } else {
        if (img) { img.src = ''; img.style.display = 'none'; }
        if (noneTxt) noneTxt.style.display = 'block';
        if (prevTxt) prevTxt.textContent = 'Komik Bawaan Default';
      }
    }

    function handleRemoveAllComicCheckbox() {
      const remChk = document.getElementById('edit-lesson-remove-comic');
      const fullFile = document.getElementById('edit-lesson-comic-file-full');
      const tmplSel = document.getElementById('edit-lesson-comic-template');
      const img = document.getElementById('full-preview-img');
      const noneTxt = document.getElementById('full-preview-none');
      const prevTxt = document.getElementById('full-preview-text');
      if (remChk && remChk.checked) {
        if (fullFile) fullFile.value = '';
        if (tmplSel) tmplSel.value = '';
        if (img) { img.src = ''; img.style.display = 'none'; }
        if (noneTxt) noneTxt.style.display = 'block';
        if (prevTxt) prevTxt.textContent = 'Seluruh gambar akan direset ke bawaan';
      }
    }

    function populatePanelData(les) {
      if (!les) return;
      let pObj = {};
      let isFull = false;

      if (les.comic_image) {
        try {
          const parsed = JSON.parse(les.comic_image);
          if (parsed && typeof parsed === 'object') {
            pObj = parsed;
            if (pObj.full) isFull = true;
          }
        } catch(e) {
          if (les.id === 1) {
            pObj.panel1 = les.comic_image;
          } else {
            isFull = true;
            pObj.full = les.comic_image;
          }
        }
      }

      setComicMode(isFull ? 'full' : 'multi');

      const panelDefs = [
        { num: 1, name: 'Bandara / Kedatangan Tokyo', defSvg: '' },
        { num: 2, name: 'Kedai Ramen (ラーメン)', defSvg: '/img/comic_ramen.svg' },
        { num: 3, name: 'Stasiun Kereta (東京)', defSvg: '/img/comic_station.svg' },
        { num: 4, name: 'Kedai Sushi (すし)', defSvg: '' }
      ];

      panelDefs.forEach(p => {
        const imgEl = document.getElementById(`p${p.num}-preview-img`);
        const noneEl = document.getElementById(`p${p.num}-preview-none`);
        const badgeEl = document.getElementById(`p${p.num}-badge`);
        const fileEl = document.getElementById(`p${p.num}-file-input`);
        const resetEl = document.getElementById(`p${p.num}-reset-chk`);

        if (fileEl) fileEl.value = '';
        if (resetEl) resetEl.checked = false;

        const currentVal = pObj[`panel${p.num}`];
        if (currentVal && typeof currentVal === 'string' && !currentVal.startsWith('{')) {
          const src = (currentVal.startsWith('http') || currentVal.startsWith('/') || currentVal.startsWith('data:')) ? currentVal : ('/' + currentVal);
          if (imgEl) { imgEl.src = src; imgEl.style.display = 'block'; }
          if (noneEl) noneEl.style.display = 'none';
          if (badgeEl) {
            badgeEl.textContent = 'Kustom';
            badgeEl.style.background = '#DCFCE7';
            badgeEl.style.color = '#15803D';
          }
        } else {
          if (p.defSvg) {
            if (imgEl) { imgEl.src = p.defSvg; imgEl.style.display = 'block'; }
            if (noneEl) noneEl.style.display = 'none';
          } else {
            if (imgEl) { imgEl.src = ''; imgEl.style.display = 'none'; }
            if (noneEl) noneEl.style.display = 'block';
          }
          if (badgeEl) {
            badgeEl.textContent = 'Bawaan';
            badgeEl.style.background = '#EFF6FF';
            badgeEl.style.color = '#2563EB';
          }
        }
      });

      // Full strip preview
      const fullImg = document.getElementById('full-preview-img');
      const fullNone = document.getElementById('full-preview-none');
      const fullTxt = document.getElementById('full-preview-text');
      const tmplSel = document.getElementById('edit-lesson-comic-template');
      const fullFile = document.getElementById('edit-lesson-comic-file-full');
      const fullRem = document.getElementById('edit-lesson-remove-comic');
      if (fullFile) fullFile.value = '';
      if (fullRem) fullRem.checked = false;

      if (isFull && pObj.full) {
        const src = (pObj.full.startsWith('http') || pObj.full.startsWith('/')) ? pObj.full : ('/' + pObj.full);
        if (fullImg) { fullImg.src = src; fullImg.style.display = 'block'; }
        if (fullNone) fullNone.style.display = 'none';
        if (fullTxt) fullTxt.textContent = 'Komik 1 Lembar: ' + pObj.full;
        if (tmplSel) tmplSel.value = pObj.full;
      } else {
        if (fullImg) { fullImg.src = ''; fullImg.style.display = 'none'; }
        if (fullNone) fullNone.style.display = 'block';
        if (fullTxt) fullTxt.textContent = 'Komik Bawaan Default';
        if (tmplSel) tmplSel.value = '';
      }
    }

    function openEditLessonModal(id) {
      const les = allLessonsData.find(item => item.id == id);
      if (!les) {
        alert('Data modul materi #' + id + ' tidak ditemukan.');
        return;
      }

      window.currentEditingLessonId = les.id;
      document.getElementById('form-edit-lesson').action = '/guru/lessons/' + les.id;
      document.getElementById('edit-lesson-modal-title').textContent = 'Edit Modul: ' + les.title;
      document.getElementById('edit-lesson-title').value = les.title || '';
      document.getElementById('edit-lesson-subtitle').value = les.subtitle || '';
      document.getElementById('edit-lesson-badge').value = les.badge || '';
      document.getElementById('edit-lesson-minutes').value = les.est_minutes || 15;

      populatePanelData(les);

      // Audio & Mascot Tip
      const audLabel = document.getElementById('edit-lesson-audio-label');
      const audText = document.getElementById('edit-lesson-audio-text');
      const tipText = document.getElementById('edit-lesson-mascot-tip');

      if (audLabel) audLabel.value = les.audio_label || '';
      if (audText) audText.value = les.audio_text || '';
      if (tipText) tipText.value = les.mascot_tip || '';

      openModal('modal-edit-lesson');
    }

    async function deleteLesson(id, title) {
      if (!confirm('Hapus modul materi "' + title + '"?')) return;
      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      try {
        const res = await fetch('/guru/lessons/' + id, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          }
        });
        const data = await res.json();
        if (data.success) {
          window.location.reload();
        }
      } catch (err) {
        alert('Gagal menghapus modul.');
      }
    }

    // ==========================================
    // BANK SOAL QUEST LOGIC (EDIT, TAMBAH, PREVIEW)
    // ==========================================
    const allQuestsData = @json($quests);

    function openAddQuestModal() {
      document.getElementById('add-quest-image-url').value = '';
      handleImageTemplateChange('add');
      highlightCorrectOption('add');
      openModal('modal-add-quest');
    }

    function openEditQuestModal(id) {
      const q = allQuestsData.find(item => item.id === id);
      if (!q) {
        alert('Data soal #' + id + ' tidak ditemukan.');
        return;
      }

      document.getElementById('edit-quest-modal-title').textContent = 'Edit Soal Quest #' + q.id + ' (Pelajaran ' + q.lesson_id + ')';
      document.getElementById('form-edit-quest').action = '/guru/quests/' + q.id;

      // Fill basic fields
      document.getElementById('edit-quest-lesson-id').value = q.lesson_id;
      document.getElementById('edit-quest-question').value = q.question || '';
      document.getElementById('edit-quest-badge').value = q.badge_text || '';
      document.getElementById('edit-quest-points').value = q.points || 25;
      document.getElementById('edit-quest-explanation').value = q.explanation || '';
      document.getElementById('edit-quest-audio-text').value = q.audio_text || '';
      document.getElementById('edit-quest-audio-label').value = q.audio_label || '';

      // Uncheck remove image
      const removeImgCheckbox = document.getElementById('edit-quest-remove-image');
      if (removeImgCheckbox) removeImgCheckbox.checked = false;

      // Handle Image
      const imgSelect = document.getElementById('edit-quest-image-url');
      const customUrlGroup = document.getElementById('edit-quest-custom-url-group');
      const customUrlInput = document.getElementById('edit-quest-custom-url');
      
      const standardComics = [
        'img/comic_ramen.svg',
        'img/comic_aisatsu.svg',
        'img/comic_station.svg',
        'img/comic_konbini.svg',
        'img/comic_hotel.svg',
        'img/comic_directions.svg',
        'img/comic_souvenir.svg',
        'img/comic_emergency.svg'
      ];

      if (!q.image_url) {
        imgSelect.value = '';
        customUrlGroup.style.display = 'none';
        customUrlInput.value = '';
      } else if (standardComics.includes(q.image_url)) {
        imgSelect.value = q.image_url;
        customUrlGroup.style.display = 'none';
        customUrlInput.value = '';
      } else {
        imgSelect.value = '__custom__';
        customUrlGroup.style.display = 'block';
        customUrlInput.value = q.image_url;
      }
      updatePreviewDisplay('edit', q.image_url);

      // Handle Options & Correct Answer
      const opts = q.options || [];
      const optA = opts[0] ? opts[0].text : '';
      const optB = opts[1] ? opts[1].text : '';
      const optC = opts[2] ? opts[2].text : '';
      const optD = opts[3] ? opts[3].text : '';

      document.getElementById('edit-quest-opt-a').value = optA;
      document.getElementById('edit-quest-opt-b').value = optB;
      document.getElementById('edit-quest-opt-c').value = optC;
      document.getElementById('edit-quest-opt-d').value = optD;

      // Detect correct option
      let correctKey = 'A';
      if (opts[0] && opts[0].isCorrect) correctKey = 'A';
      else if (opts[1] && opts[1].isCorrect) correctKey = 'B';
      else if (opts[2] && opts[2].isCorrect) correctKey = 'C';
      else if (opts[3] && opts[3].isCorrect) correctKey = 'D';

      const radio = document.getElementById('edit-radio-opt-' + correctKey.toLowerCase());
      if (radio) radio.checked = true;
      highlightCorrectOption('edit');

      openModal('modal-edit-quest');
    }

    // Highlight radio button selection
    function highlightCorrectOption(type) {
      const keys = ['a', 'b', 'c', 'd'];
      keys.forEach(k => {
        const radio = document.getElementById(type + '-radio-opt-' + k);
        const box = document.getElementById(type + '-opt-box-' + k);
        const badge = document.getElementById(type + '-badge-correct-' + k);
        if (radio && radio.checked) {
          if (box) {
            box.classList.add('is-correct');
            box.style.background = '#ECFDF5';
            box.style.borderColor = '#10B981';
          }
          if (badge) badge.style.display = 'inline';
        } else {
          if (box) {
            box.classList.remove('is-correct');
            box.style.background = '#FFFFFF';
            box.style.borderColor = '#CBD5E1';
          }
          if (badge) badge.style.display = 'none';
        }
      });
    }

    // Image Template Change Handler
    function handleImageTemplateChange(type) {
      const select = document.getElementById(type + '-quest-image-url');
      const customGroup = document.getElementById(type + '-quest-custom-url-group');
      const customInput = document.getElementById(type + '-quest-custom-url');
      const val = select.value;

      if (val === '__custom__') {
        customGroup.style.display = 'block';
        updatePreviewDisplay(type, customInput.value);
      } else {
        customGroup.style.display = 'none';
        updatePreviewDisplay(type, val);
      }
    }

    function handleCustomUrlInput(type) {
      const customInput = document.getElementById(type + '-quest-custom-url');
      const select = document.getElementById(type + '-quest-image-url');
      if (select.value === '__custom__') {
        updatePreviewDisplay(type, customInput.value);
      }
    }

    function previewUploadedImage(type, input) {
      if (input.files && input.files[0]) {
        const file = input.files[0];
        const reader = new FileReader();
        reader.onload = function(e) {
          updatePreviewDisplay(type, e.target.result, file.name);
        };
        reader.readAsDataURL(file);
      }
    }

    function handleRemoveImageCheckbox(type) {
      const cb = document.getElementById(type + '-quest-remove-image');
      if (cb && cb.checked) {
        updatePreviewDisplay(type, null);
      } else {
        handleImageTemplateChange(type);
      }
    }

    function updatePreviewDisplay(type, src, customLabel) {
      const img = document.getElementById(type + '-quest-preview-img');
      const noneSpan = document.getElementById(type + '-quest-preview-none');
      const text = document.getElementById(type + '-quest-preview-text');

      if (src && src.trim() !== '') {
        img.src = src.startsWith('data:') || src.startsWith('http') || src.startsWith('/') ? src : ('/' + src);
        img.style.display = 'block';
        noneSpan.style.display = 'none';
        text.textContent = customLabel ? ('File baru: ' + customLabel) : ('Gambar aktif: ' + src.split('/').pop());
        text.style.color = '#1D4ED8';
      } else {
        img.src = '';
        img.style.display = 'none';
        noneSpan.style.display = 'block';
        text.textContent = 'Tidak ada gambar terpasang (Hanya teks)';
        text.style.color = '#64748B';
      }
    }

    // Switch Sub-Tab di Pantauan Siswa (Assessments vs Students)
    function switchStudentSubTab(tab) {
      const btnAss = document.getElementById('btn-subnav-assessments');
      const btnStd = document.getElementById('btn-subnav-students');
      const panelAss = document.getElementById('subpanel-assessments');
      const panelStd = document.getElementById('subpanel-students');

      if (tab === 'assessments') {
        if (btnAss) {
          btnAss.classList.add('active');
          btnAss.style.background = '#2563EB';
          btnAss.style.color = '#FFF';
          btnAss.style.borderColor = '#2563EB';
          btnAss.style.boxShadow = '0 3px 10px rgba(37,99,235,0.25)';
        }
        if (btnStd) {
          btnStd.classList.remove('active');
          btnStd.style.background = '#F8FAFC';
          btnStd.style.color = '#475569';
          btnStd.style.borderColor = '#CBD5E1';
          btnStd.style.boxShadow = 'none';
        }
        if (panelAss) panelAss.style.display = 'block';
        if (panelStd) panelStd.style.display = 'none';
      } else {
        if (btnStd) {
          btnStd.classList.add('active');
          btnStd.style.background = '#2563EB';
          btnStd.style.color = '#FFF';
          btnStd.style.borderColor = '#2563EB';
          btnStd.style.boxShadow = '0 3px 10px rgba(37,99,235,0.25)';
        }
        if (btnAss) {
          btnAss.classList.remove('active');
          btnAss.style.background = '#F8FAFC';
          btnAss.style.color = '#475569';
          btnAss.style.borderColor = '#CBD5E1';
          btnAss.style.boxShadow = 'none';
        }
        if (panelAss) panelAss.style.display = 'none';
        if (panelStd) panelStd.style.display = 'block';
      }
    }

    // Filter & Sort Tabel Penilaian Latihan Siswa (Benar, Salah & Nilai)
    function filterAssessmentsTable() {
      const kw = (document.getElementById('search-assessment-input')?.value || '').trim().toLowerCase();
      const studentFilter = document.getElementById('filter-assessment-student')?.value || 'all';
      const gradeFilter = document.getElementById('filter-assessment-grade')?.value || 'all';
      const sortMode = document.getElementById('sort-assessment-select')?.value || 'newest';
      const rows = Array.from(document.querySelectorAll('.assessment-table-row'));
      const tbody = document.getElementById('assessments-table-body');
      const countEl = document.getElementById('assessment-count-display');

      let visibleCount = 0;
      rows.forEach(row => {
        const studentId = row.getAttribute('data-student-id') || '';
        const name = row.getAttribute('data-name') || '';
        const title = row.getAttribute('data-title') || '';
        const grade = row.getAttribute('data-grade') || '';

        let matchKw = !kw || name.includes(kw) || title.includes(kw);
        let matchStudent = (studentFilter === 'all') || (studentId === String(studentFilter));
        let matchGrade = (gradeFilter === 'all') || (grade === gradeFilter);

        if (matchKw && matchStudent && matchGrade) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      // Sort rows
      rows.sort((a, b) => {
        const idA = parseInt(a.getAttribute('data-id') || '0', 10);
        const idB = parseInt(b.getAttribute('data-id') || '0', 10);
        const scoreA = parseInt(a.getAttribute('data-score') || '0', 10);
        const scoreB = parseInt(b.getAttribute('data-score') || '0', 10);
        const correctA = parseInt(a.getAttribute('data-correct') || '0', 10);
        const correctB = parseInt(b.getAttribute('data-correct') || '0', 10);

        if (sortMode === 'score-desc') return scoreB - scoreA;
        if (sortMode === 'score-asc') return scoreA - scoreB;
        if (sortMode === 'correct-desc') return correctB - correctA;
        return idB - idA; // newest
      });

      if (tbody) {
        rows.forEach(row => tbody.appendChild(row));
      }
      if (countEl) countEl.textContent = visibleCount;
    }

    // Filter & Sort Students Table
    function filterStudentsTable() {
      const kw = (document.getElementById('search-student-input')?.value || '').trim().toLowerCase();
      const sortMode = document.getElementById('sort-student-select')?.value || 'score-desc';
      const statusFilter = document.getElementById('filter-student-status')?.value || 'all';
      const rows = Array.from(document.querySelectorAll('.student-table-row'));
      const tbody = document.getElementById('students-table-body');
      const countEl = document.getElementById('student-count-display');

      let visibleCount = 0;
      rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const email = row.getAttribute('data-email') || '';
        const score = parseInt(row.getAttribute('data-score') || '0', 10);
        const lessons = parseInt(row.getAttribute('data-lessons') || '0', 10);

        let matchKw = !kw || name.includes(kw) || email.includes(kw);
        let matchStatus = true;
        if (statusFilter === 'has-score') matchStatus = score > 0;
        if (statusFilter === 'zero-score') matchStatus = score === 0;
        if (statusFilter === 'has-lesson') matchStatus = lessons > 0;

        if (matchKw && matchStatus) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      // Sort rows
      rows.sort((a, b) => {
        const scoreA = parseInt(a.getAttribute('data-score') || '0', 10);
        const scoreB = parseInt(b.getAttribute('data-score') || '0', 10);
        const nameA = a.getAttribute('data-name') || '';
        const nameB = b.getAttribute('data-name') || '';
        const lessonsA = parseInt(a.getAttribute('data-lessons') || '0', 10);
        const lessonsB = parseInt(b.getAttribute('data-lessons') || '0', 10);

        if (sortMode === 'score-desc') return scoreB - scoreA;
        if (sortMode === 'score-asc') return scoreA - scoreB;
        if (sortMode === 'name-asc') return nameA.localeCompare(nameB);
        if (sortMode === 'name-desc') return nameB.localeCompare(nameA);
        if (sortMode === 'lessons-desc') return lessonsB - lessonsA;
        return 0;
      });

      if (tbody) {
        rows.forEach(row => tbody.appendChild(row));
      }
      if (countEl) countEl.textContent = visibleCount;
    }

    // Filter & Sort Lessons Table
    function filterLessonsTable() {
      const kw = (document.getElementById('search-lesson-input')?.value || '').trim().toLowerCase();
      const levelFilter = document.getElementById('filter-lesson-level')?.value || 'all';
      const sortMode = document.getElementById('sort-lesson-select')?.value || 'order-asc';
      const rows = Array.from(document.querySelectorAll('.lesson-table-row'));
      const tbody = document.getElementById('lessons-table-body');
      const countEl = document.getElementById('lesson-count-display');

      let visibleCount = 0;
      rows.forEach(row => {
        const title = row.getAttribute('data-title') || '';
        const sub = row.getAttribute('data-sub') || '';
        const num = row.getAttribute('data-num') || '';
        const level = row.getAttribute('data-level') || '';

        let matchKw = !kw || title.includes(kw) || sub.includes(kw) || ('modul ' + num).includes(kw);
        let matchLevel = (levelFilter === 'all') || (level === levelFilter);

        if (matchKw && matchLevel) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      // Sort rows
      rows.sort((a, b) => {
        const numA = parseInt(a.getAttribute('data-num') || '0', 10);
        const numB = parseInt(b.getAttribute('data-num') || '0', 10);
        const titleA = a.getAttribute('data-title') || '';
        const titleB = b.getAttribute('data-title') || '';
        const estA = parseInt(a.getAttribute('data-est') || '0', 10);
        const estB = parseInt(b.getAttribute('data-est') || '0', 10);
        const questsA = parseInt(a.getAttribute('data-quests') || '0', 10);
        const questsB = parseInt(b.getAttribute('data-quests') || '0', 10);

        if (sortMode === 'order-asc') return numA - numB;
        if (sortMode === 'title-asc') return titleA.localeCompare(titleB);
        if (sortMode === 'title-desc') return titleB.localeCompare(titleA);
        if (sortMode === 'est-asc') return estA - estB;
        if (sortMode === 'est-desc') return estB - estA;
        if (sortMode === 'quests-desc') return questsB - questsA;
        return 0;
      });

      if (tbody) {
        rows.forEach(row => tbody.appendChild(row));
      }
      if (countEl) countEl.textContent = visibleCount;
    }

    // Filter & Sort Quests
    function filterQuests() {
      const kw = (document.getElementById('search-quest-input')?.value || '').trim().toLowerCase();
      const lessonId = document.getElementById('filter-quest-lesson')?.value || 'all';
      const typeFilter = document.getElementById('filter-quest-type')?.value || 'all';
      const sortMode = document.getElementById('sort-quest-select')?.value || 'default';
      const items = Array.from(document.querySelectorAll('.quest-admin-item'));
      const container = document.getElementById('quest-list-container');
      const countEl = document.getElementById('quest-count-display');

      let visibleCount = 0;
      items.forEach(item => {
        const lId = item.getAttribute('data-lesson-id') || '';
        const hasImg = item.getAttribute('data-has-img') || 'text';
        const qText = item.getAttribute('data-question') || '';

        let matchLesson = (lessonId === 'all') || (lId === String(lessonId));
        let matchType = (typeFilter === 'all') || (hasImg === typeFilter);
        let matchKw = !kw || qText.includes(kw);

        if (matchLesson && matchType && matchKw) {
          item.style.display = 'block';
          visibleCount++;
        } else {
          item.style.display = 'none';
        }
      });

      // Sort items
      items.sort((a, b) => {
        const ptsA = parseInt(a.getAttribute('data-points') || '0', 10);
        const ptsB = parseInt(b.getAttribute('data-points') || '0', 10);
        const qA = a.getAttribute('data-question') || '';
        const qB = b.getAttribute('data-question') || '';
        const ordA = parseInt(a.getAttribute('data-order') || a.getAttribute('data-id') || '0', 10);
        const ordB = parseInt(b.getAttribute('data-order') || b.getAttribute('data-id') || '0', 10);

        if (sortMode === 'points-desc') return ptsB - ptsA;
        if (sortMode === 'points-asc') return ptsA - ptsB;
        if (sortMode === 'question-asc') return qA.localeCompare(qB);
        return ordA - ordB; // default
      });

      if (container) {
        items.forEach(item => container.appendChild(item));
      }
      if (countEl) countEl.textContent = visibleCount;
    }

    function filterQuestsByLesson(lessonId) {
      const sel = document.getElementById('filter-quest-lesson');
      if (sel) sel.value = lessonId;
      filterQuests();
    }

    async function deleteQuest(id) {
      if (!confirm('Hapus soal quest #' + id + ' secara permanen?')) return;
      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      try {
        const res = await fetch('/guru/quests/' + id, {
          method: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          }
        });
        const data = await res.json();
        if (data.success) {
          const item = document.getElementById('quest-item-' + id);
          if (item) item.remove();
          filterQuests();
          alert('Soal berhasil dihapus.');
        } else {
          alert('Gagal menghapus soal: ' + (data.message || ''));
        }
      } catch (err) {
        alert('Gagal menghapus soal.');
      }
    }

    // ==========================================
    // MINIGAMES MASTER ADMINISTRATION LOGIC
    // ==========================================
    let currentAdminGame = 'kana-blast';
    let adminSoalFilterMode = 'all';
    let adminSoalSearch = '';
    let adminSoalSort = 'default';
    let adminSoalPage = 1;
    const adminSoalPageSize = 15;

    function setAdminSoalSort(sort) {
      adminSoalSort = sort;
      adminSoalPage = 1;
      renderAdminGameView();
    }

    function switchAdminGameTab(gameKey) {
      currentAdminGame = gameKey;
      adminSoalFilterMode = 'all';
      adminSoalSearch = '';
      adminSoalPage = 1;
      document.querySelectorAll('.admin-game-chip').forEach(btn => btn.classList.remove('active'));
      const activeBtn = document.getElementById('chip-game-' + gameKey);
      if (activeBtn) activeBtn.classList.add('active');
      renderAdminGameView();
    }

    function setAdminSoalFilter(mode) {
      adminSoalFilterMode = mode;
      adminSoalPage = 1;
      renderAdminGameView();
    }

    function onAdminSoalSearch(kw) {
      adminSoalSearch = kw;
      adminSoalPage = 1;
      renderAdminGameView();
    }

    function setAdminSoalPage(page) {
      adminSoalPage = page;
      renderAdminGameView();
    }

    async function loadAdminPreset(presetType) {
      const added = await GameConfigManager.loadPreset(currentAdminGame, presetType);
      const label = presetType === 'hiragana' || presetType === 'vocab-hiragana' ? 'Kosakata Hiragana (kasa, neko, dll)' : (presetType === 'katakana' || presetType === 'vocab-katakana' ? 'Kosakata Katakana (pan, terebi, dll)' : 'Kanji N5');
      alert(`Paket ${label} berhasil disinkronkan ke database (${added} butir baru ditambahkan)!`);
      renderAdminGameView();
    }

    function renderAdminGameView() {
      const container = document.getElementById('admin-game-details');
      if (!container || typeof GameConfigManager === 'undefined') return;

      const g = GameConfigManager.getGame(currentAdminGame);
      if (!g) return;

      const subModes = GameConfigManager.getAllSubModes(currentAdminGame);
      const allQuestions = GameConfigManager.getQuestions(currentAdminGame);
      const duration = GameConfigManager.getDuration(currentAdminGame, 60);

      // Filtering sub-mode
      let filtered = allQuestions;
      if (adminSoalFilterMode !== 'all') {
        filtered = filtered.filter(q => {
          if (q.mode === adminSoalFilterMode) return true;
          if (adminSoalFilterMode === 'vocab-hiragana' || adminSoalFilterMode === 'hiragana') {
            return q.mode === 'vocab-hiragana' || q.mode === 'kana-hiragana' || q.mode === 'hiragana' || q.mode === 'words';
          }
          if (adminSoalFilterMode === 'vocab-katakana' || adminSoalFilterMode === 'katakana') {
            return q.mode === 'vocab-katakana' || q.mode === 'kana-katakana' || q.mode === 'katakana';
          }
          if (adminSoalFilterMode === 'kanji-n5' || adminSoalFilterMode.includes('kanji')) {
            return q.mode && q.mode.includes('kanji');
          }
          if (adminSoalFilterMode === 'word-builder') {
            return q.mode === 'word-builder';
          }
          return false;
        });
      }

      // Filtering search keyword
      if (adminSoalSearch && adminSoalSearch.trim()) {
        const kw = adminSoalSearch.trim().toLowerCase();
        filtered = filtered.filter(q => {
          const c = (q.char || (q.answer ? q.answer.join('') : '')).toLowerCase();
          const r = (q.romaji || '').toLowerCase();
          const m = (q.mean || q.meaning || '').toLowerCase();
          return c.includes(kw) || r.includes(kw) || m.includes(kw);
        });
      }

      // Hitung jumlah butir per kategori
      const countAll = allQuestions.length;
      const countHira = allQuestions.filter(q => q.mode === 'vocab-hiragana' || q.mode === 'hiragana' || q.mode === 'kana-hiragana' || q.mode === 'words').length;
      const countKata = allQuestions.filter(q => q.mode === 'vocab-katakana' || q.mode === 'katakana' || q.mode === 'kana-katakana').length;
      const countKanji = allQuestions.filter(q => q.mode && q.mode.includes('kanji')).length;
      const countWb = allQuestions.filter(q => q.mode === 'word-builder').length;

      // Sorting
      if (adminSoalSort === 'romaji-asc') {
        filtered.sort((a, b) => (a.romaji || '').localeCompare(b.romaji || ''));
      } else if (adminSoalSort === 'romaji-desc') {
        filtered.sort((a, b) => (b.romaji || '').localeCompare(a.romaji || ''));
      } else if (adminSoalSort === 'char-asc') {
        filtered.sort((a, b) => (a.char || (a.answer ? a.answer.join('') : '')).localeCompare(b.char || (b.answer ? b.answer.join('') : '')));
      } else if (adminSoalSort === 'mean-asc') {
        filtered.sort((a, b) => (a.mean || a.meaning || '').localeCompare(b.mean || b.meaning || ''));
      } else if (adminSoalSort === 'newest') {
        filtered.sort((a, b) => (b.id || 0) - (a.id || 0));
      }

      // Pagination setup
      const totalPages = Math.ceil(filtered.length / adminSoalPageSize) || 1;
      if (adminSoalPage > totalPages) adminSoalPage = totalPages;
      if (adminSoalPage < 1) adminSoalPage = 1;
      const startIdx = (adminSoalPage - 1) * adminSoalPageSize;
      const paged = filtered.slice(startIdx, startIdx + adminSoalPageSize);

      container.innerHTML = `
        <!-- CARD 1: PENGATURAN DURASI / WAKTU PERMAINAN -->
        <div class="admin-settings-card">
          <div class="admin-card-head">
            <div>
              <h4>
                <span>Pengaturan Waktu &amp; Kecepatan (${g.title})</span>
              </h4>
              <p>Atur limit waktu bermain siswa agar latihan membaca kosakata lebih menantang atau santai.</p>
            </div>
            <button type="button" class="btn-guru-primary" onclick="saveAdminGameDuration()">
              <span>Simpan Pengaturan Waktu</span>
            </button>
          </div>
          
          <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:8px;">
              <label style="font-weight:700; font-size:0.9rem;">Waktu Standar Permainan:</label>
              <input type="number" id="admin-game-duration-input" class="form-control" style="width:110px; font-weight:800; font-size:1.1rem; text-align:center;" value="${duration < 900 ? duration : 60}" min="10" max="300" step="5" />
              <span style="font-weight:700; color:#64748B;">Detik</span>
            </div>
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
              <span style="font-size:0.8rem; color:#64748B; font-weight:700;">Preset Cepat:</span>
              <button type="button" class="btn-preset" onclick="document.getElementById('admin-game-duration-input').value = 30">30s (Blitz)</button>
              <button type="button" class="btn-preset" onclick="document.getElementById('admin-game-duration-input').value = 45">45s</button>
              <button type="button" class="btn-preset" onclick="document.getElementById('admin-game-duration-input').value = 60">60s (Standar)</button>
              <button type="button" class="btn-preset" onclick="document.getElementById('admin-game-duration-input').value = 90">90s (Maraton)</button>
            </div>
          </div>
        </div>

        <!-- CARD 2: KELOLA SUB-MODE PERMAINAN (KOSAKATA HIRAGANA, KATAKANA, KANJI, DLL) -->
        <div class="admin-settings-card">
          <div class="admin-card-head">
            <div>
              <h4>
                <span>Sub-Mode Permainan (${subModes.length} Mode Tersedia di Database)</span>
              </h4>
              <p>Aktifkan, nonaktifkan, atau tambah sub-mode baru (contoh: <strong>Kosakata Hiragana, Kosakata Katakana, Kanji N5 Dasar</strong>) untuk game ini.</p>
            </div>
            <button type="button" class="btn-preset" style="color:#2563EB; border-color:#BFDBFE;" onclick="openAddSubModeModal()">
              <span>+ Tambah Sub-Mode Baru</span>
            </button>
          </div>

          <div class="admin-submodes-list">
            ${subModes.map(sm => `
              <div class="admin-submode-badge ${sm.active !== false ? 'is-active' : 'is-inactive'}">
                <span>${sm.name}</span>
                <button type="button" onclick="toggleAdminSubMode('${sm.id}')" style="background:transparent; border:none; cursor:pointer; font-weight:800; font-size:0.8rem; color:${sm.active !== false ? '#10B981' : '#64748B'};" title="Ubah Status">
                  ${sm.active !== false ? 'Aktif' : 'Nonaktif'}
                </button>
                ${(sm.id.startsWith('custom') || sm.id === 'kanji-n5' || sm.id === 'kanji-n4') ? `
                  <button type="button" onclick="deleteAdminSubMode('${sm.id}')" style="background:transparent; border:none; cursor:pointer; color:#DC2626; font-size:1rem; line-height:1;" title="Hapus Sub-Mode">&times;</button>
                ` : ''}
              </div>
            `).join('')}
          </div>
        </div>

        <!-- CARD 3: BANK SOAL KOSAKATA (KASA, NEKO, PAN, DLL) & KANJI DATABASE -->
        <div class="admin-settings-card">
          <div class="admin-card-head">
            <div>
              <h4>
                <span>Bank Soal Kosakata &amp; Aksara Database (${allQuestions.length} Butir Soal Terdaftar)</span>
              </h4>
              <p>Kelola seluruh butir kosakata utuh (seperti <strong>かさ / kasa</strong>, <strong>ねこ / neko</strong>, <strong>パン / pan</strong>, dll.) dan <strong>Kanji</strong> yang tersimpan langsung di database SQLite untuk game ini.</p>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
              <button type="button" class="btn-preset" onclick="loadAdminPreset('vocab-hiragana')" title="Muat 25 Kosakata Hiragana Standar (kasa, neko, dll)">+ Kosakata Hiragana</button>
              <button type="button" class="btn-preset" onclick="loadAdminPreset('vocab-katakana')" title="Muat 18 Kosakata Katakana Standar (pan, terebi, dll)">+ Kosakata Katakana</button>
              <button type="button" class="btn-preset" onclick="loadAdminPreset('kanji-n5')" title="Muat 87 Kanji N5 Dasar Lengkap">+ Paket Kanji N5</button>
              <button type="button" class="btn-guru-primary" onclick="openAddGameQuestionModal()">
                <span>+ Tambah Soal Kosakata</span>
              </button>
              <button type="button" class="btn-preset" style="color:#DC2626; border-color:#FECACA;" onclick="resetAdminGameDefault()">
                <span>Reset Database</span>
              </button>
            </div>
          </div>

          <!-- TOOLBAR FILTER SUB-MODE & SEARCH -->
          <div class="admin-soal-toolbar">
            <div class="admin-soal-filter-pills">
              <button type="button" class="admin-soal-filter-pill ${adminSoalFilterMode === 'all' ? 'active' : ''}" onclick="setAdminSoalFilter('all')">
                Semua Soal (${countAll})
              </button>
              ${countHira > 0 ? `
                <button type="button" class="admin-soal-filter-pill ${adminSoalFilterMode === 'vocab-hiragana' ? 'active' : ''}" onclick="setAdminSoalFilter('vocab-hiragana')">
                  Kosakata Hiragana (${countHira})
                </button>
              ` : ''}
              ${countKata > 0 ? `
                <button type="button" class="admin-soal-filter-pill ${adminSoalFilterMode === 'vocab-katakana' ? 'active' : ''}" onclick="setAdminSoalFilter('vocab-katakana')">
                  Kosakata Katakana (${countKata})
                </button>
              ` : ''}
              ${countKanji > 0 ? `
                <button type="button" class="admin-soal-filter-pill ${adminSoalFilterMode === 'kanji-n5' ? 'active' : ''}" onclick="setAdminSoalFilter('kanji-n5')">
                  Kanji N5 (${countKanji})
                </button>
              ` : ''}
              ${countWb > 0 ? `
                <button type="button" class="admin-soal-filter-pill ${adminSoalFilterMode === 'word-builder' ? 'active' : ''}" onclick="setAdminSoalFilter('word-builder')">
                  Susun Kosakata (${countWb})
                </button>
              ` : ''}
            </div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; flex:1; justify-content:flex-end;">
              <div style="min-width:220px; flex:1;">
                <input type="text" id="admin-soal-search" class="form-control" placeholder="Cari kosakata, romaji, arti..." oninput="onAdminSoalSearch(this.value)" value="${adminSoalSearch}" />
              </div>
              <select id="admin-soal-sort" class="form-control" onchange="setAdminSoalSort(this.value)" style="width:auto; min-width:180px; font-weight:700;">
                <option value="default" ${adminSoalSort === 'default' ? 'selected' : ''}>Urutan: Bawaan</option>
                <option value="romaji-asc" ${adminSoalSort === 'romaji-asc' ? 'selected' : ''}>Romaji (A - Z)</option>
                <option value="romaji-desc" ${adminSoalSort === 'romaji-desc' ? 'selected' : ''}>Romaji (Z - A)</option>
                <option value="char-asc" ${adminSoalSort === 'char-asc' ? 'selected' : ''}>Karakter / Aksara</option>
                <option value="mean-asc" ${adminSoalSort === 'mean-asc' ? 'selected' : ''}>Arti Kata (A - Z)</option>
                <option value="newest" ${adminSoalSort === 'newest' ? 'selected' : ''}>Terbaru Ditambahkan</option>
              </select>
            </div>
          </div>

          <!-- TABLE -->
          <div class="admin-table-wrap">
            <table class="admin-soal-table">
              <thead>
                <tr>
                  <th style="width:40px;">#</th>
                  <th style="width:150px;">Kata / Karakter</th>
                  <th>Romaji (Cara Baca)</th>
                  <th>Arti Bahasa Indonesia</th>
                  <th>Kategori Sub-Mode</th>
                  <th style="width:140px; text-align:center;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                ${paged.length === 0 ? `
                  <tr>
                    <td colspan="6" style="text-align:center; padding:2rem; color:#94A3B8;">Tidak ada butir soal kosakata yang sesuai pencarian atau filter kategori.</td>
                  </tr>
                ` : paged.map((q, idx) => {
                  const displayChar = q.char || (q.answer ? q.answer.join('') : '-');
                  const displayMean = q.mean || q.meaning || '-';
                  return `
                    <tr>
                      <td><strong>${startIdx + idx + 1}</strong></td>
                      <td><span class="char-preview-pill" style="font-size:1.15rem; font-weight:800; letter-spacing:1px;">${displayChar}</span></td>
                      <td><strong style="color:#0F172A;">${q.romaji || '-'}</strong></td>
                      <td>${displayMean}</td>
                      <td><span style="font-size:0.75rem; padding:3px 10px; border-radius:12px; background:#EFF6FF; color:#1D4ED8; font-weight:700;">${q.mode || 'Semua'}</span></td>
                      <td style="text-align:center;">
                        <button type="button" class="btn-preset" style="padding:4px 8px; font-size:0.78rem;" onclick="editAdminGameQuestion('${q.id}')">Edit</button>
                        <button type="button" class="btn-preset" style="padding:4px 8px; font-size:0.78rem; color:#DC2626; border-color:#FECACA;" onclick="deleteAdminGameQuestion('${q.id}')">Hapus</button>
                      </td>
                    </tr>
                  `;
                }).join('')}
              </tbody>
            </table>
          </div>

          <!-- PAGINATION -->
          ${filtered.length > adminSoalPageSize ? `
            <div class="admin-soal-pagination">
              <div>
                Menampilkan <strong>${startIdx + 1} - ${Math.min(startIdx + adminSoalPageSize, filtered.length)}</strong> dari <strong>${filtered.length}</strong> butir soal kosakata (Total Database: ${countAll})
              </div>
              <div class="admin-soal-pagination-btns">
                <button type="button" class="admin-page-btn" ${adminSoalPage <= 1 ? 'disabled' : ''} onclick="setAdminSoalPage(1)">&laquo;</button>
                <button type="button" class="admin-page-btn" ${adminSoalPage <= 1 ? 'disabled' : ''} onclick="setAdminSoalPage(${adminSoalPage - 1})">&lsaquo;</button>
                <span style="font-weight:700; padding:0 8px;">Hal ${adminSoalPage} dari ${totalPages}</span>
                <button type="button" class="admin-page-btn" ${adminSoalPage >= totalPages ? 'disabled' : ''} onclick="setAdminSoalPage(${adminSoalPage + 1})">&rsaquo;</button>
                <button type="button" class="admin-page-btn" ${adminSoalPage >= totalPages ? 'disabled' : ''} onclick="setAdminSoalPage(${totalPages})">&raquo;</button>
              </div>
            </div>
          ` : `
            <div style="font-size:0.8rem; color:#64748B; margin-top:12px; text-align:right;">
              Total: <strong>${filtered.length}</strong> butir soal kosakata ditampilkan
            </div>
          `}
        </div>
      `;
    }

    async function saveAdminGameDuration() {
      const input = document.getElementById('admin-game-duration-input');
      if (!input) return;
      const sec = parseInt(input.value, 10);
      if (isNaN(sec) || sec < 5) {
        alert('Masukkan durasi detik yang valid (minimal 5 detik).');
        return;
      }
      await GameConfigManager.setDuration(currentAdminGame, sec);
      alert(`Durasi waktu bermain untuk ${currentAdminGame} berhasil disimpan di database: ${sec} detik!`);
      renderAdminGameView();
    }

    function openAddSubModeModal() {
      const targetInput = document.getElementById('submode-target-game');
      const idInput = document.getElementById('submode-id');
      const nameInput = document.getElementById('submode-name');
      if (targetInput) targetInput.value = currentAdminGame;
      if (idInput) idInput.value = '';
      if (nameInput) nameInput.value = '';
      openModal('modal-add-submode');
    }

    async function submitAddSubMode(e) {
      e.preventDefault();
      const id = document.getElementById('submode-id').value.trim().toLowerCase().replace(/[^a-z0-9-_]/g, '-');
      const name = document.getElementById('submode-name').value.trim();
      if (!id || !name) return;

      await GameConfigManager.addSubMode(currentAdminGame, { id, name, active: true });
      closeModal('modal-add-submode');
      alert(`Sub-mode "${name}" berhasil ditambahkan ke database!`);
      renderAdminGameView();
    }

    async function toggleAdminSubMode(modeId) {
      await GameConfigManager.toggleSubMode(currentAdminGame, modeId);
      renderAdminGameView();
    }

    async function deleteAdminSubMode(modeId) {
      if (!confirm('Hapus sub-mode ini dari database?')) return;
      await GameConfigManager.deleteSubMode(currentAdminGame, modeId);
      renderAdminGameView();
    }

    function updateSubmodeDropdownForModal() {
      const targetGame = document.getElementById('game-q-target').value;
      const subSelect = document.getElementById('game-q-submode');
      if (!subSelect) return;
      const subModes = GameConfigManager.getAllSubModes(targetGame);
      subSelect.innerHTML = subModes.map(sm => `<option value="${sm.id}">${sm.name}</option>`).join('');
    }

    function openAddGameQuestionModal() {
      document.getElementById('modal-game-q-title').textContent = 'Tambah Soal Kosakata Game (Database)';
      document.getElementById('game-q-edit-id').value = '';
      document.getElementById('game-q-target').value = currentAdminGame;
      document.getElementById('game-q-char').value = '';
      document.getElementById('game-q-romaji').value = '';
      document.getElementById('game-q-mean').value = '';
      updateSubmodeDropdownForModal();
      openModal('modal-add-game-question');
    }

    async function submitAddGameQuestion(e) {
      e.preventDefault();
      const targetGame = document.getElementById('game-q-target').value;
      const editId = document.getElementById('game-q-edit-id').value;
      const submode = document.getElementById('game-q-submode').value;
      const char = document.getElementById('game-q-char').value.trim();
      const romaji = document.getElementById('game-q-romaji').value.trim();
      const mean = document.getElementById('game-q-mean').value.trim();

      if (!char || !romaji) return;

      if (editId) {
        await GameConfigManager.updateQuestion(targetGame, editId, { char, romaji, mean, mode: submode });
        alert(`Soal kosakata "${char}" berhasil diperbarui di database!`);
      } else {
        await GameConfigManager.addQuestion(targetGame, { char, romaji, mean, mode: submode });
        alert(`Soal kosakata baru "${char}" berhasil disimpan ke database SQLite!`);
      }

      closeModal('modal-add-game-question');
      renderAdminGameView();
    }

    function editAdminGameQuestion(qId) {
      const questions = GameConfigManager.getQuestions(currentAdminGame);
      const q = questions.find(item => String(item.id) === String(qId));
      if (!q) return;

      document.getElementById('modal-game-q-title').textContent = 'Edit Soal Kosakata Game (Database)';
      document.getElementById('game-q-edit-id').value = q.id;
      document.getElementById('game-q-target').value = currentAdminGame;
      updateSubmodeDropdownForModal();
      document.getElementById('game-q-submode').value = q.mode || '';
      document.getElementById('game-q-char').value = q.char || (q.answer ? q.answer.join('') : '');
      document.getElementById('game-q-romaji').value = q.romaji || '';
      document.getElementById('game-q-mean').value = q.mean || q.meaning || '';

      openModal('modal-add-game-question');
    }

    async function deleteAdminGameQuestion(qId) {
      if (!confirm('Hapus butir soal kosakata ini dari database SQLite?')) return;
      await GameConfigManager.deleteQuestion(currentAdminGame, qId);
      renderAdminGameView();
    }

    async function resetAdminGameDefault() {
      if (!confirm('Kembalikan seluruh bank soal ke database bawaan (kosakata kasa, neko, pan, dan kanji N5)?')) return;
      await GameConfigManager.resetToDefault(currentAdminGame);
      alert('Bank soal kosakata database berhasil direset!');
      renderAdminGameView();
    }

    // Inisialisasi GameConfigManager dengan data server jika tersedia
    @if(isset($minigameConfigs) && isset($minigameQuestions))
      try {
        const sConfigs = @json($minigameConfigs);
        const sQuestions = @json($minigameQuestions);
        GameConfigManager.initFromServer(sConfigs, sQuestions);
      } catch (e) {}
    @endif

    GameConfigManager.subscribe(() => {
      renderAdminGameView();
    });

    async function handleGuruProfileSubmit(e) {
      e.preventDefault();
      const form = document.getElementById('form-edit-guru-profile');
      const submitBtn = document.getElementById('btn-save-guru-profile');
      const name = document.getElementById('guru-name-input')?.value.trim();
      const email = document.getElementById('guru-email-input')?.value.trim();
      const avatar = document.getElementById('guru-avatar-input')?.value;

      if (!name) {
        alert('Nama tidak boleh kosong');
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';
      }

      try {
        const formData = new FormData(form);
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const res = await fetch(form.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          },
          body: formData
        });

        const data = await res.json();
        if (data.success || res.ok) {
          // Update header directly
          const navName = document.getElementById('nav-guru-name');
          if (navName && name) navName.textContent = name;
          const navImg = document.getElementById('nav-guru-avatar-img');
          if (navImg && avatar) navImg.src = '/' + avatar.replace(/^\//, '');

          // Update localStorage
          try {
            const stored = localStorage.getItem('sijapanese_active_user');
            let user = stored ? JSON.parse(stored) : {};
            if (name) user.name = name;
            if (email) user.email = email;
            if (avatar) user.avatar = avatar;
            localStorage.setItem('sijapanese_active_user', JSON.stringify(user));
          } catch(err) {}

          closeModal('modal-edit-guru-profile');
          alert('Profil pengajar berhasil diperbarui!');
          window.location.reload();
        } else {
          alert(data.message || 'Gagal memperbarui profil.');
        }
      } catch (err) {
        form.submit();
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Simpan Perubahan';
        }
      }
    }

    @if(session('profile_updated'))
      document.addEventListener('DOMContentLoaded', function() {
        openModal('modal-profile-success');
      });
    @endif
  </script>
</body>
</html>
