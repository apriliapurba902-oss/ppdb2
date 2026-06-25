{{-- resources/views/upload-berkas-locked.blade.php --}}
{{-- Tampil saat siswa sudah pernah upload berkas --}}
{{-- Dipanggil dari UploadBerkasController::index() saat $berkas sudah ada --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Berkas – PPDB SDN 177047 Silangit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:        #B71C1C;
            --red-mid:    #C62828;
            --red-deep:   #7F0000;
            --red-light:  #FFEBEE;
            --gold:       #FFD54F;
            --gold-text:  #E65100;
            --gold-light: #FFF8E1;
            --green:      #2E7D32;
            --green-light:#E8F5E9;
            --ink:        #1C1C2E;
            --ink-soft:   #5C5C7A;
            --line:       #EBEBF2;
            --bg:         #F4F4F9;
            --white:      #FFFFFF;
            --red-glow:   rgba(183,28,28,0.12);
            --sidebar-w:  260px;
            --shadow:     0 2px 16px rgba(28,28,46,0.07);
            --shadow-lg:  0 8px 40px rgba(28,28,46,0.12);
            --radius:     14px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--ink);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }
        .sidebar-header {
            background: var(--red);
            padding: 24px 20px 20px;
            flex-shrink: 0;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
        }
        .sidebar-logo {
            width: 52px; height: 52px;
            background: white; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: var(--red);
            margin-bottom: 14px;
            border: 2px solid rgba(255,255,255,.25);
            overflow: hidden;
        }
        .sidebar-logo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .sidebar-school h3 {
            font-size: 13px; font-weight: 700;
            color: white; line-height: 1.35;
        }
        .sidebar-school p {
            font-size: 10px;
            color: rgba(255,255,255,0.62);
            margin-top: 2px;
        }
        .ta-pill {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px; padding: 4px 10px;
            font-size: 10px; color: rgba(255,255,255,0.85);
            font-weight: 600; margin-top: 10px;
        }
        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: 9px; font-weight: 700;
            color: rgba(255,255,255,0.3);
            letter-spacing: 1.4px; text-transform: uppercase;
            padding: 10px 10px 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            padding: 10px 12px; border-radius: 10px;
            font-size: 13px; font-weight: 500;
            transition: all .18s; margin-bottom: 2px;
            position: relative;
        }
        .nav-link:hover { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.9); }
        .nav-link.active { background: var(--red); color: white; font-weight: 600; }
        .nav-link.active::before {
            content: '';
            position: absolute; left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--gold); border-radius: 0 3px 3px 0;
        }
        .nav-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,0.07);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0;
            transition: background .18s;
        }
        .nav-link.active .nav-icon { background: rgba(255,255,255,0.18); }
        .nav-link:hover   .nav-icon { background: rgba(255,255,255,0.1); }
        .sidebar-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 8px 12px; }
        .sidebar-footer { padding: 14px 16px; border-top: 1px solid rgba(255,255,255,0.07); flex-shrink: 0; }
        .user-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--red);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 14px; flex-shrink: 0;
        }
        .user-info small { display: block; font-size: 10px; color: rgba(255,255,255,0.38); }
        .user-info span  { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 600; }
        .logout-btn {
            display: flex; align-items: center; gap: 9px;
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 9px; padding: 9px 12px;
            color: rgba(255,255,255,0.6);
            font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500;
            cursor: pointer; transition: all .18s; text-align: left;
        }
        .logout-btn:hover { background: rgba(183,28,28,0.25); color: #EF9A9A; border-color: rgba(183,28,28,0.35); }

        /* ── PAGE WRAPPER ── */
        .page-wrapper {
            flex: 1;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: 56px;
            background: rgba(244,244,249,0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
            padding: 0 36px;
            display: flex; align-items: center; gap: 12px;
            position: sticky; top: 0; z-index: 50;
        }
        .back-btn {
            display: inline-flex; align-items: center; gap: 6px;
            background: white; color: var(--ink-soft);
            border: 1px solid var(--line); padding: 6px 13px;
            border-radius: 8px; font-family: 'Inter', sans-serif;
            font-size: 13px; font-weight: 600; text-decoration: none;
            transition: all .18s; flex-shrink: 0;
        }
        .back-btn:hover { border-color: var(--red); color: var(--red); }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--ink-soft); }
        .breadcrumb strong { color: var(--red); font-weight: 700; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .ta-badge-top {
            background: var(--red-light); color: var(--red);
            font-size: 11px; font-weight: 600;
            padding: 5px 12px; border-radius: 20px;
            border: 1px solid rgba(183,28,28,0.18);
        }

        /* ── MAIN ── */
        .main { padding: 28px 36px 80px; flex: 1; }

        /* ── HERO ── */
        .page-hero {
            background: linear-gradient(135deg, var(--red) 0%, var(--red-deep) 100%);
            border-radius: 20px; padding: 32px 40px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 24px; overflow: hidden; position: relative;
        }
        .page-hero::before {
            content: ''; position: absolute; top: -50px; right: -50px;
            width: 200px; height: 200px; border-radius: 50%;
            background: rgba(255,255,255,0.04); pointer-events: none;
        }
        .hero-greeting-pill {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.13); border: 1px solid rgba(255,255,255,0.22);
            border-radius: 30px; padding: 4px 13px; margin-bottom: 11px;
            font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.9);
        }
        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 28px; color: white; line-height: 1.2; margin-bottom: 7px;
        }
        .hero-text p { color: rgba(255,255,255,0.7); font-size: 14px; }
        .hero-steps { display: flex; align-items: center; flex-shrink: 0; }
        .step { display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .step-circle {
            width: 38px; height: 38px; border-radius: 50%;
            background: rgba(255,255,255,0.17); border: 2px solid rgba(255,255,255,0.32);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: white;
        }
        .step.done   .step-circle { background: var(--gold); border-color: var(--gold); color: var(--red-deep); }
        .step.active .step-circle { background: white; color: var(--red); border-color: white; }
        .step-label { font-size: 10px; color: rgba(255,255,255,0.6); white-space: nowrap; }
        .step.done   .step-label { color: rgba(255,255,255,0.9); font-weight: 600; }
        .step.active .step-label { color: white; font-weight: 700; }
        .step-line { width: 44px; height: 2px; background: rgba(255,255,255,0.2); margin-bottom: 20px; }
        .step-line.done { background: var(--gold); }

        /* ── FORM CARD ── */
        .form-card {
            background: white; border-radius: 18px;
            box-shadow: var(--shadow); overflow: hidden; margin-bottom: 20px;
        }
        .form-card-header {
            padding: 16px 24px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; gap: 13px;
        }
        .header-icon {
            width: 40px; height: 40px; background: var(--red-light);
            border-radius: 11px; display: flex; align-items: center; justify-content: center;
            font-size: 19px; flex-shrink: 0;
        }
        .form-card-header h4 { font-size: 15px; font-weight: 700; color: var(--ink); }
        .form-card-header p  { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }
        .form-card-body { padding: 24px 28px; }

        /* ── PROGRESS ── */
        .progress-wrap {
            display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;
        }
        .progress-label { font-size: 14px; font-weight: 700; color: var(--ink); }
        .progress-sub   { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }
        .progress-pct   { font-size: 22px; font-weight: 700; color: var(--green); }
        .progress-bar-track { background: var(--line); border-radius: 99px; height: 10px; overflow: hidden; }
        .progress-bar-fill  {
            height: 100%;
            background: linear-gradient(90deg, var(--green), #38a169);
            border-radius: 99px; width: 100%;
        }

        /* ── BERKAS GRID ── */
        .upload-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; }

        .berkas-done-item {
            border: 2px solid #A5D6A7;
            border-radius: 16px; padding: 22px;
            background: var(--green-light); position: relative;
        }
        .berkas-done-item.gold-done {
            border-color: #FFD54F; background: var(--gold-light);
        }
        .done-badge {
            position: absolute; top: 12px; right: 12px;
            background: var(--green); color: white;
            font-size: 10px; font-weight: 700;
            padding: 3px 10px; border-radius: 999px;
        }
        .berkas-done-item.gold-done .done-badge { background: var(--gold-text); }
        .berkas-icon { font-size: 30px; margin-bottom: 12px; }
        .berkas-done-item h5 { font-size: 14px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
        .berkas-done-item p  { font-size: 12px; color: var(--ink-soft); line-height: 1.5; }
        .file-info {
            margin-top: 12px; padding: 8px 12px;
            background: white; border-radius: 8px;
            border: 1px solid #A5D6A7;
            font-size: 11px; font-weight: 600; color: var(--green);
            display: flex; align-items: center; gap: 6px;
        }
        .berkas-done-item.gold-done .file-info {
            border-color: #FFD54F; color: var(--gold-text);
        }

        /* ── FINISH CENTER ── */
        .finish-center {
            padding: 44px 32px; text-align: center;
        }
        .finish-icon {
            width: 88px; height: 88px; background: var(--green-light);
            border-radius: 24px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px; border: 2px solid #A5D6A7;
            animation: lockPulse 3s ease-in-out infinite;
        }
        @keyframes lockPulse {
            0%,100% { box-shadow: 0 0 0 0 rgba(46,125,50,.15); }
            50%      { box-shadow: 0 0 0 14px rgba(46,125,50,0); }
        }
        .finish-center h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px; color: var(--ink); margin-bottom: 10px;
        }
        .finish-center p {
            font-size: 14px; color: var(--ink-soft);
            line-height: 1.7; max-width: 460px;
            margin: 0 auto 28px;
        }
        .finish-actions { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .finish-tip {
            display: flex; align-items: flex-start; gap: 10px;
            background: var(--gold-light); border: 1.5px solid #FFE082;
            border-radius: 12px; padding: 14px 18px;
            font-size: 12px; color: #92620a; font-weight: 500;
            max-width: 460px; margin: 24px auto 0; text-align: left; line-height: 1.6;
        }

        /* ── BUTTONS ── */
        .btn-submit {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--red); color: white; border: none;
            padding: 12px 26px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .25s; text-decoration: none; white-space: nowrap;
        }
        .btn-submit:hover { background: var(--red-deep); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(183,28,28,.35); color: white; }
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--ink); color: white; border: none;
            padding: 12px 22px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .25s; text-decoration: none; white-space: nowrap;
        }
        .btn-secondary:hover { background: #2d2d4e; transform: translateY(-2px); color: white; }

        /* ── BOTTOM NAV ── */
        .bottom-nav { display: none; }

        /* ── RESPONSIVE ── */
        @media (max-width: 1024px) {
            :root { --sidebar-w: 220px; }
            .main { padding: 22px 22px 80px; }
            .upload-grid { grid-template-columns: 1fr 1fr; }
            .page-hero { padding: 26px 28px; }
            .hero-text h1 { font-size: 24px; }
        }

        @media (max-width: 768px) {
            body { overflow-x: hidden; }
            .sidebar { display: none; }
            .page-wrapper { margin-left: 0; }

            .topbar {
                padding: 0 16px; height: 52px;
                background: var(--red); border-bottom: none;
            }
            .breadcrumb { color: rgba(255,255,255,0.8); }
            .breadcrumb strong { color: white; font-size: 14px; }
            .back-btn {
                background: rgba(255,255,255,0.15); color: white;
                border-color: rgba(255,255,255,0.25);
            }
            .back-btn:hover { background: rgba(255,255,255,0.25); border-color: white; color: white; }
            .ta-badge-top {
                background: rgba(255,255,255,0.15); color: white;
                border-color: rgba(255,255,255,0.2); font-size: 10px;
            }

            .main { padding: 16px 14px 100px; }

            .page-hero {
                padding: 20px 18px; flex-direction: column;
                align-items: flex-start; gap: 16px; border-radius: 16px;
            }
            .hero-text h1 { font-size: 20px; }
            .hero-text p  { font-size: 13px; }
            .hero-steps { align-self: center; }

            .upload-grid { grid-template-columns: 1fr 1fr; }
            .form-card-body { padding: 16px 18px; }
            .form-card-header { padding: 13px 18px; }
            .finish-center { padding: 28px 18px; }
            .finish-actions { flex-direction: column; align-items: stretch; }
            .btn-submit, .btn-secondary { justify-content: center; width: 100%; }

            .bottom-nav {
                display: flex;
                position: fixed; bottom: 0; left: 0; right: 0;
                height: 64px; background: var(--ink);
                border-top: 1px solid rgba(255,255,255,0.08);
                z-index: 200; padding: 0 4px;
                padding-bottom: env(safe-area-inset-bottom);
            }
            .bn-item {
                flex: 1; display: flex; flex-direction: column;
                align-items: center; justify-content: center; gap: 3px;
                text-decoration: none; color: rgba(255,255,255,0.45);
                font-size: 10px; font-weight: 500;
                transition: color .15s; padding: 6px 0; position: relative;
            }
            .bn-item.active { color: white; }
            .bn-item.active::before {
                content: ''; position: absolute; top: 0; left: 50%;
                transform: translateX(-50%); width: 28px; height: 2px;
                background: var(--red); border-radius: 0 0 3px 3px;
            }
            .bn-icon {
                width: 32px; height: 32px; border-radius: 9px;
                display: flex; align-items: center; justify-content: center;
                font-size: 18px; transition: background .15s;
            }
            .bn-item.active .bn-icon { background: var(--red); }
        }

        @media (max-width: 480px) {
            .hero-steps { display: none; }
            .upload-grid { grid-template-columns: 1fr; }
            .back-btn-text { display: none; }
        }
    </style>
</head>
<body>

@php
    $namaDepan = ucwords(strtolower(explode(' ', trim(auth()->user()->name))[0]));
@endphp

<!-- ══ SIDEBAR ══ -->
<nav class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img
                    src="{{ asset('images/logo_sd.jpg') }}"
                    alt="Logo SDN 177047"
                    onerror="this.style.display='none'; this.parentElement.innerHTML='🏫';"
                >
            </div>
            <div class="sidebar-school">
                <h3>SDN 177047 SILANGIT</h3>
                <p>Sistem PPDB Online</p>
            </div>
        </div>
        <div class="ta-pill">📅 Tahun Ajaran 2026/2027</div>
    </div>
    <div class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}"          class="nav-link"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="{{ route('form.pendaftaran') }}"   class="nav-link"><span class="nav-icon">📋</span> Form Pendaftaran</a>
        <a href="{{ route('upload.berkas') }}"      class="nav-link active"><span class="nav-icon">📁</span> Upload Berkas</a>
        <div class="sidebar-divider"></div>
        <div class="nav-section-label">Informasi</div>
        <a href="{{ route('status.pendaftaran') }}" class="nav-link"><span class="nav-icon">🔍</span> Status Pendaftaran</a>
        <a href="{{ route('pengumuman') }}"          class="nav-link"><span class="nav-icon">📢</span> Pengumuman</a>
    </div>
    <div class="sidebar-footer">
        <div class="user-row">
            <div class="user-avatar">
                {{ strtoupper(substr(explode(' ', trim(auth()->user()->name))[0], 0, 1)) }}
            </div>
            <div class="user-info">
                <small>Masuk sebagai</small>
                <span>{{ $namaDepan }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">🚪 Keluar dari Akun</button>
        </form>
    </div>
</nav>

<!-- ══ PAGE WRAPPER ══ -->
<div class="page-wrapper">

    <!-- Topbar -->
    <header class="topbar">
        <a href="{{ route('dashboard') }}" class="back-btn">
            ← <span class="back-btn-text">Dashboard</span>
        </a>
        <nav class="breadcrumb">
            <span>Form</span>
            <span style="margin:0 4px;opacity:.4">›</span>
            <strong>Upload Berkas</strong>
        </nav>
        <div class="topbar-right">
            <span class="ta-badge-top">● TA 2026/2027</span>
        </div>
    </header>

    <!-- Main -->
    <main class="main">

        <!-- HERO — step 1 done, step 2 done, step 3 active (konfirmasi) -->
        <div class="page-hero">
            <div class="hero-text">
                <div class="hero-greeting-pill">📁 Upload Berkas</div>
                <h1>Upload Berkas Persyaratan</h1>
                <p>Semua dokumen sudah dikirim. Menunggu verifikasi oleh panitia sekolah.</p>
            </div>
            <div class="hero-steps">
                <div class="step done">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Data Siswa</div>
                </div>
                <div class="step-line done"></div>
                <div class="step done">
                    <div class="step-circle">✓</div>
                    <div class="step-label">Upload Berkas</div>
                </div>
                <div class="step-line done"></div>
                <div class="step active">
                    <div class="step-circle">3</div>
                    <div class="step-label">Konfirmasi</div>
                </div>
            </div>
        </div>

        <!-- PROGRESS 100% -->
        <div class="form-card">
            <div class="form-card-body">
                <div class="progress-wrap">
                    <div>
                        <div class="progress-label">Kelengkapan Berkas</div>
                        <div class="progress-sub">Semua berkas wajib telah berhasil diunggah ✅</div>
                    </div>
                    <div class="progress-pct">100%</div>
                </div>
                <div class="progress-bar-track">
                    <div class="progress-bar-fill"></div>
                </div>
            </div>
        </div>

        <!-- BERKAS WAJIB (tampilan done) -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="header-icon" style="background:var(--green-light);">📄</div>
                <div>
                    <h4>Berkas Wajib</h4>
                    <p>Ketiga dokumen telah berhasil diunggah ke sistem</p>
                </div>
            </div>
            <div class="form-card-body">
                <div class="upload-grid">

                    <div class="berkas-done-item">
                        <span class="done-badge">✓ Terunggah</span>
                        <div class="berkas-icon">🏠</div>
                        <h5>Kartu Keluarga (KK)</h5>
                        <p>Foto/scan KK yang memuat nama calon siswa</p>
                        <div class="file-info">📄 Berkas sudah diterima sistem</div>
                    </div>

                    <div class="berkas-done-item">
                        <span class="done-badge">✓ Terunggah</span>
                        <div class="berkas-icon">📜</div>
                        <h5>Akta Kelahiran</h5>
                        <p>Akta kelahiran resmi dari Dinas Kependudukan</p>
                        <div class="file-info">📄 Berkas sudah diterima sistem</div>
                    </div>

                    <div class="berkas-done-item">
                        <span class="done-badge">✓ Terunggah</span>
                        <div class="berkas-icon">🖼️</div>
                        <h5>Pas Foto</h5>
                        <p>Foto terbaru calon peserta didik baru</p>
                        <div class="file-info">📄 Berkas sudah diterima sistem</div>
                    </div>

                    {{-- Ijazah TK hanya tampil jika ada --}}
                    @if(isset($berkas->ijazah_tk) && $berkas->ijazah_tk)
                    <div class="berkas-done-item gold-done">
                        <span class="done-badge">✓ Terunggah</span>
                        <div class="berkas-icon">🎓</div>
                        <h5>Ijazah / Surat Keterangan TK</h5>
                        <p>Dokumen prioritas seleksi</p>
                        <div class="file-info">📄 Berkas sudah diterima sistem</div>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        <!-- CARD SELESAI -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="header-icon" style="background:var(--green-light);">✅</div>
                <div>
                    <h4>Pendaftaran Selesai</h4>
                    <p>Berkas sudah diterima dan menunggu verifikasi admin</p>
                </div>
            </div>
            <div class="finish-center">
                <div class="finish-icon">
                    <svg width="40" height="40" viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="20" fill="#2E7D32" opacity=".12"/>
                        <path d="M14 25l7 7 13-13" stroke="#2E7D32" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Semua Berkas Sudah Diunggah</h3>
                <p>
                    Ketiga dokumen persyaratan sudah berhasil dikirim ke sistem PPDB.
                    Berkas Anda sedang menunggu verifikasi oleh panitia sekolah.
                    Upload tidak dapat dilakukan lagi.
                </p>
                <div class="finish-actions">
                    <a href="/cetak/{{ $pendaftaran->id }}" target="_blank" class="btn-secondary">
                        🖨️ Cetak Bukti Pendaftaran
                    </a>
                    <a href="{{ route('status.pendaftaran') }}" class="btn-submit">
                        🔍 Pantau Status →
                    </a>
                </div>
                <div class="finish-tip">
                    <span style="font-size:16px;flex-shrink:0;">💬</span>
                    Ada berkas yang salah? Hubungi panitia PPDB sekolah untuk bantuan penggantian dokumen.
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ══ BOTTOM NAV — Mobile ══ -->
<nav class="bottom-nav">
    <a href="{{ route('dashboard') }}"          class="bn-item"><div class="bn-icon">🏠</div><span>Dashboard</span></a>
    <a href="{{ route('form.pendaftaran') }}"   class="bn-item"><div class="bn-icon">📋</div><span>Daftar</span></a>
    <a href="{{ route('upload.berkas') }}"      class="bn-item active"><div class="bn-icon">📁</div><span>Berkas</span></a>
    <a href="{{ route('status.pendaftaran') }}" class="bn-item"><div class="bn-icon">🔍</div><span>Status</span></a>
    <a href="{{ route('pengumuman') }}"         class="bn-item"><div class="bn-icon">📢</div><span>Info</span></a>
</nav>

</body>
</html>