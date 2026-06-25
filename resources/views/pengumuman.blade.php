<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman – SDN 177047 Silangit</title>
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
            --blue:       #1565C0;
            --blue-light: #E3F2FD;
            --ink:        #1C1C2E;
            --ink-soft:   #5C5C7A;
            --line:       #EBEBF2;
            --bg:         #F4F4F9;
            --white:      #FFFFFF;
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
            font-size: 15px;
        }

        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(28,28,46,.5);
            backdrop-filter: blur(4px);
            z-index: 999;
        }
        .overlay.active { display: block; }

        /* ── SIDEBAR (sama dengan dashboard) ── */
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
            position: relative;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 4px; }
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
        .sidebar-school h3 { font-size: 13px; font-weight: 700; color: white; line-height: 1.35; }
        .sidebar-school p  { font-size: 10px; color: rgba(255,255,255,0.62); margin-top: 2px; }
        .ta-pill {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px; padding: 4px 10px;
            font-size: 10px; color: rgba(255,255,255,0.85);
            font-weight: 600; margin-top: 10px;
        }
        .close-btn {
            display: none;
            position: absolute; top: 14px; right: 14px;
            width: 30px; height: 30px;
            background: rgba(255,255,255,0.15);
            border: none; border-radius: 8px;
            color: white; font-size: 15px; cursor: pointer;
            align-items: center; justify-content: center;
            transition: background .2s;
        }
        .close-btn:hover { background: rgba(255,255,255,0.3); }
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
        .page-wrapper { flex: 1; margin-left: var(--sidebar-w); display: flex; flex-direction: column; min-height: 100vh; }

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
        .menu-btn {
            display: none;
            width: 38px; height: 38px;
            border: 1px solid rgba(255,255,255,0.25);
            background: rgba(255,255,255,0.15);
            border-radius: 9px; cursor: pointer;
            align-items: center; justify-content: center;
            font-size: 17px; color: white;
            transition: all .2s; flex-shrink: 0;
        }
        .menu-btn:hover { background: rgba(255,255,255,0.25); }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--ink-soft); text-decoration: none; }
        .breadcrumb a { color: var(--ink-soft); text-decoration: none; }
        .breadcrumb a:hover { color: var(--red); }
        .breadcrumb strong { color: var(--red); font-weight: 700; }
        .breadcrumb-sep { color: var(--line); }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .ta-badge-top {
            background: var(--red-light); color: var(--red);
            font-size: 11px; font-weight: 600;
            padding: 5px 12px; border-radius: 20px;
            border: 1px solid rgba(183,28,28,0.18);
        }

        /* ── MAIN ── */
        .main { padding: 28px 36px 80px; flex: 1; }

        /* Hero */
        .page-hero {
            background: linear-gradient(135deg, var(--red) 0%, var(--red-deep) 100%);
            border-radius: 20px; padding: 32px 40px;
            margin-bottom: 22px;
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
            background: rgba(255,255,255,0.13);
            border: 1px solid rgba(255,255,255,0.22);
            border-radius: 30px; padding: 4px 13px;
            margin-bottom: 11px; font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.9);
        }
        .hero-text h1 { font-family: 'Playfair Display', serif; font-size: 28px; color: white; line-height: 1.2; margin-bottom: 7px; }
        .hero-text p   { color: rgba(255,255,255,0.7); font-size: 14px; }

        /* Content grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 20px;
            align-items: start;
        }

        /* Form Card */
        .form-card { background: white; border-radius: 18px; box-shadow: var(--shadow); overflow: hidden; margin-bottom: 20px; }
        .form-card-header { padding: 16px 24px; border-bottom: 1px solid var(--line); display: flex; align-items: center; gap: 13px; }
        .header-icon { width: 40px; height: 40px; background: var(--red-light); border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
        .form-card-header h4 { font-size: 15px; font-weight: 700; color: var(--ink); }
        .form-card-header p  { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }

        /* Status personal card (kanan) */
        .status-personal { position: sticky; top: 76px; }
        .sp-body { padding: 22px 24px; }

        /* Status pill */
        .status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 30px; font-size: 13px; font-weight: 700; }
        .status-pill.menunggu     { background: var(--gold-light); color: var(--gold-text); border: 1.5px solid #FFE082; }
        .status-pill.diverifikasi { background: var(--green-light); color: var(--green); border: 1.5px solid #A5D6A7; }
        .status-pill.diterima     { background: var(--green-light); color: var(--green); border: 1.5px solid #A5D6A7; }
        .status-pill.ditolak      { background: var(--red-light); color: var(--red); border: 1.5px solid #EF9A9A; }
        .status-pill.belum        { background: var(--line); color: var(--ink-soft); border: 1.5px solid var(--line); }

        .sp-status-desc { margin-top: 12px; }
        .sp-status-desc h5 { font-family: 'Playfair Display', serif; font-size: 18px; color: var(--ink); margin-bottom: 6px; }
        .sp-status-desc p  { font-size: 13px; color: var(--ink-soft); line-height: 1.6; }

        /* Timeline (gaya sama seperti dashboard) */
        .sp-timeline { display: flex; align-items: center; margin: 18px 0 4px; }
        .sp-tl-step { display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .sp-tl-circle {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--line); border: 2px solid var(--line);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; color: var(--ink-soft); font-weight: 700;
        }
        .sp-tl-circle.done   { background: var(--green); border-color: var(--green); color: white; }
        .sp-tl-circle.active { background: var(--red); border-color: var(--red); color: white; }
        .sp-tl-circle.gold   { background: var(--gold); border-color: var(--gold); color: var(--red-deep); }
        .sp-tl-label { font-size: 9px; color: var(--ink-soft); font-weight: 600; white-space: nowrap; }
        .sp-tl-label.active { color: var(--red); font-weight: 700; }
        .sp-tl-line { flex: 1; height: 2px; background: var(--line); margin-bottom: 18px; }
        .sp-tl-line.done { background: var(--green); }

        /* Berkas */
        .sp-berkas { margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--line); }
        .sp-berkas-title {
            font-size: 10px; font-weight: 700; color: var(--ink-soft);
            letter-spacing: .8px; text-transform: uppercase; margin-bottom: 10px;
        }
        .sp-berkas-row { display: flex; align-items: center; justify-content: space-between; padding: 6px 0; font-size: 13px; }
        .sp-berkas-row .label { color: var(--ink); font-weight: 500; }
        .check-ok { color: var(--green); font-weight: 700; }
        .check-no { color: var(--ink-soft); font-weight: 700; }

        /* CTA */
        .sp-cta { margin-top: 18px; display: flex; flex-direction: column; gap: 8px; }
        .btn-submit, .btn-outline {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            border: none; padding: 11px 16px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .2s; text-decoration: none;
        }
        .btn-submit { background: var(--red); color: white; }
        .btn-submit:hover { background: var(--red-deep); color: white; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(183,28,28,0.35); }
        .btn-outline { background: white; color: var(--ink); border: 1.5px solid var(--line); }
        .btn-outline:hover { border-color: var(--red); color: var(--red); }

        /* Jadwal list */
        .jadwal-list { padding: 6px 0; }
        .jadwal-item { display: flex; align-items: center; gap: 16px; padding: 16px 28px; border-bottom: 1px solid var(--line); }
        .jadwal-item:last-child { border-bottom: none; }
        .jadwal-date { text-align: center; flex-shrink: 0; width: 50px; }
        .jadwal-date .day   { font-size: 22px; font-weight: 800; color: var(--red); line-height: 1; }
        .jadwal-date .month { font-size: 10px; font-weight: 700; color: var(--ink-soft); text-transform: uppercase; letter-spacing: .5px; }
        .jadwal-divider { width: 3px; height: 42px; border-radius: 99px; flex-shrink: 0; }
        .jadwal-divider.ongoing  { background: var(--red); }
        .jadwal-divider.upcoming { background: var(--gold); }
        .jadwal-divider.done     { background: var(--line); }
        .jadwal-info { flex: 1; }
        .jadwal-info h5 { font-size: 15px; font-weight: 700; color: var(--ink); margin-bottom: 3px; }
        .jadwal-info p  { font-size: 12px; color: var(--ink-soft); }
        .jadwal-chip { font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 999px; flex-shrink: 0; white-space: nowrap; }
        .jadwal-chip.ongoing  { background: var(--red-light); color: var(--red); }
        .jadwal-chip.upcoming { background: var(--gold-light); color: var(--gold-text); }
        .jadwal-chip.done     { background: var(--line); color: var(--ink-soft); }

        /* ── BOTTOM NAV (sama seperti dashboard) ── */
        .bottom-nav { display: none; }

        @media (max-width: 1180px) {
            .content-grid { grid-template-columns: 1fr 320px; }
        }

        @media (max-width: 1024px) {
            :root { --sidebar-w: 220px; }
            .main { padding: 22px 22px 80px; }
            .page-hero { padding: 26px 28px; }
            .hero-text h1 { font-size: 24px; }
        }

        @media (max-width: 900px) {
            .content-grid { grid-template-columns: 1fr; }
            .status-personal { position: static; }
        }

        @media (max-width: 768px) {
            body { overflow-x: hidden; }
            .sidebar { transform: translateX(-100%); transition: transform .35s cubic-bezier(.4,0,.2,1); z-index: 1000; height: 100vh; overflow-y: auto; }
            .sidebar.active { transform: translateX(0); }
            .close-btn { display: flex; }
            .menu-btn  { display: flex; }
            .page-wrapper { margin-left: 0; }
            .topbar { padding: 0 16px; height: 52px; background: var(--red); border-bottom: none; }
            .breadcrumb, .breadcrumb a { color: rgba(255,255,255,0.85); }
            .breadcrumb strong { color: white; font-size: 14px; }
            .breadcrumb-sep { color: rgba(255,255,255,0.4); }
            .topbar-right .ta-badge-top { background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.2); font-size: 10px; }
            .main { padding: 16px 14px 100px; }
            .page-hero { padding: 20px 18px; border-radius: 16px; }
            .hero-text h1 { font-size: 20px; }
            .hero-text p  { font-size: 13px; }
            .form-card-header { padding: 13px 18px; }
            .jadwal-item { padding: 13px 18px; gap: 12px; }
            .jadwal-info h5 { font-size: 14px; }
            .sp-body { padding: 18px 18px; }
            .bottom-nav {
                display: flex; position: fixed; bottom: 0; left: 0; right: 0;
                height: 64px; background: var(--ink);
                border-top: 1px solid rgba(255,255,255,0.08); z-index: 200;
                padding: 0 4px; padding-bottom: env(safe-area-inset-bottom);
            }
            .bn-item { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px; text-decoration: none; color: rgba(255,255,255,0.45); font-size: 10px; font-weight: 500; transition: color .15s; padding: 6px 0; position: relative; }
            .bn-item.active { color: white; }
            .bn-item.active::before { content: ''; position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 28px; height: 2px; background: var(--red); border-radius: 0 0 3px 3px; }
            .bn-icon { width: 32px; height: 32px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 18px; transition: background .15s; }
            .bn-item.active .bn-icon { background: var(--red); }
        }

        @media (max-width: 480px) {
            .sp-timeline { display: none; }
            .jadwal-date { width: 42px; }
            .jadwal-date .day { font-size: 18px; }
        }
    </style>
</head>
<body>

@php
    $namaDepan = ucwords(strtolower(explode(' ', trim(auth()->user()->name))[0]));
    $berkas    = $pendaftaran ? $pendaftaran->berkas : null;
@endphp

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <button class="close-btn" onclick="closeSidebar()" aria-label="Tutup menu">✕</button>
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047 Silangit"
                     onerror="this.style.display='none'; this.parentElement.innerHTML='🏫';">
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
        <a href="{{ route('dashboard') }}" class="nav-link">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('form.pendaftaran') }}" class="nav-link">
            <span class="nav-icon">📋</span> Form Pendaftaran
        </a>
        <a href="{{ route('upload.berkas') }}" class="nav-link">
            <span class="nav-icon">📁</span> Upload Berkas
        </a>
        <div class="sidebar-divider"></div>
        <div class="nav-section-label">Informasi</div>
        <a href="{{ route('status.pendaftaran') }}" class="nav-link">
            <span class="nav-icon">🔍</span> Status Pendaftaran
        </a>
        <a href="{{ route('pengumuman') }}" class="nav-link active">
            <span class="nav-icon">📢</span> Pengumuman
        </a>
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

<!-- PAGE WRAPPER -->
<div class="page-wrapper">

    <!-- TOPBAR -->
    <header class="topbar">
        <button class="menu-btn" onclick="openSidebar()" aria-label="Buka menu">☰</button>
        <nav class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span class="breadcrumb-sep">›</span>
            <strong>Pengumuman</strong>
        </nav>
        <div class="topbar-right">
            <span class="ta-badge-top">● TA 2026/2027</span>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- HERO -->
        <div class="page-hero">
            <div class="hero-text">
                <div class="hero-greeting-pill">📅 Jadwal PPDB</div>
                <h1>Jadwal Tahapan PPDB</h1>
                <p>SDN 177047 Silangit – Rangkaian kegiatan penerimaan peserta didik baru Tahun Ajaran 2026/2027</p>
            </div>
        </div>

        <div class="content-grid">

            <!-- KOLOM KIRI — Jadwal -->
            <div>
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="header-icon" style="background: var(--gold-light);">📅</div>
                        <div>
                            <h4>Jadwal Tahapan PPDB</h4>
                            <p>Rangkaian kegiatan penerimaan peserta didik baru</p>
                        </div>
                    </div>
                    <div class="jadwal-list">
                        <div class="jadwal-item">
                            <div class="jadwal-date"><div class="day">29</div><div class="month">Jun</div></div>
                            <div class="jadwal-divider ongoing"></div>
                            <div class="jadwal-info">
                                <h5>Pembukaan Pendaftaran Online</h5>
                                <p>Sistem PPDB online resmi dibuka untuk umum</p>
                            </div>
                            <span class="jadwal-chip ongoing">● Aktif</span>
                        </div>
                        <div class="jadwal-item">
                            <div class="jadwal-date"><div class="day">3</div><div class="month">Jul</div></div>
                            <div class="jadwal-divider upcoming"></div>
                            <div class="jadwal-info">
                                <h5>Batas Upload Berkas</h5>
                                <p>Deadline upload semua dokumen persyaratan</p>
                            </div>
                            <span class="jadwal-chip upcoming">Mendatang</span>
                        </div>
                        <div class="jadwal-item">
                            <div class="jadwal-date"><div class="day">5-7</div><div class="month">Jul</div></div>
                            <div class="jadwal-divider upcoming"></div>
                            <div class="jadwal-info">
                                <h5>Verifikasi Berkas oleh Panitia</h5>
                                <p>Panitia memeriksa kelengkapan dokumen</p>
                            </div>
                            <span class="jadwal-chip upcoming">Mendatang</span>
                        </div>
                        <div class="jadwal-item">
                            <div class="jadwal-date"><div class="day">8-9</div><div class="month">Jul</div></div>
                            <div class="jadwal-divider upcoming"></div>
                            <div class="jadwal-info">
                                <h5>Pengumuman Hasil Seleksi</h5>
                                <p>Hasil seleksi diumumkan melalui sistem ini</p>
                            </div>
                            <span class="jadwal-chip upcoming">Mendatang</span>
                        </div>
                        <div class="jadwal-item">
                            <div class="jadwal-date"><div class="day">10</div><div class="month">Jul</div></div>
                            <div class="jadwal-divider upcoming"></div>
                            <div class="jadwal-info">
                                <h5>Daftar Ulang Siswa Diterima</h5>
                                <p>Siswa yang diterima wajib melakukan daftar ulang</p>
                            </div>
                            <span class="jadwal-chip upcoming">Mendatang</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN — Status Personal -->
            <div>
                <div class="form-card status-personal">
                    <div class="form-card-header">
                        <div class="header-icon">👤</div>
                        <div>
                            <h4>Status Saya</h4>
                            <p>Perkembangan pendaftaran Anda</p>
                        </div>
                    </div>
                    <div class="sp-body">

                        @if($pendaftaran)

                            @if($pendaftaran->status == 'Diterima')
                                <span class="status-pill diterima">🎉 Diterima</span>
                                <div class="sp-status-desc">
                                    <h5>Selamat, Anda Diterima!</h5>
                                    <p>Silakan cetak bukti dan ikuti tahap daftar ulang sesuai jadwal.</p>
                                </div>
                            @elseif($pendaftaran->status == 'Ditolak')
                                <span class="status-pill ditolak">❌ Tidak Diterima</span>
                                <div class="sp-status-desc">
                                    <h5>Mohon Maaf</h5>
                                    <p>Hubungi sekolah untuk informasi lebih lanjut.</p>
                                </div>
                            @elseif($pendaftaran->status == 'Diverifikasi')
                                <span class="status-pill diverifikasi">✅ Diverifikasi</span>
                                <div class="sp-status-desc">
                                    <h5>Data Sudah Diverifikasi</h5>
                                    <p>Menunggu hasil seleksi akhir dari panitia.</p>
                                </div>
                            @else
                                <span class="status-pill menunggu">⏳ Menunggu</span>
                                <div class="sp-status-desc">
                                    <h5>Sedang Diproses</h5>
                                    <p>Panitia sedang memproses data pendaftaran Anda.</p>
                                </div>
                            @endif

                            <div class="sp-timeline">
                                <div class="sp-tl-step">
                                    <div class="sp-tl-circle done">✓</div>
                                    <div class="sp-tl-label">Daftar</div>
                                </div>
                                <div class="sp-tl-line {{ in_array($pendaftaran->status, ['Diverifikasi','Diterima','Ditolak']) ? 'done' : '' }}"></div>
                                <div class="sp-tl-step">
                                    <div class="sp-tl-circle {{ in_array($pendaftaran->status, ['Diverifikasi','Diterima','Ditolak']) ? 'done' : 'active' }}">
                                        {{ in_array($pendaftaran->status, ['Diverifikasi','Diterima','Ditolak']) ? '✓' : '2' }}
                                    </div>
                                    <div class="sp-tl-label {{ !in_array($pendaftaran->status, ['Diverifikasi','Diterima','Ditolak']) ? 'active' : '' }}">Verifikasi</div>
                                </div>
                                <div class="sp-tl-line {{ in_array($pendaftaran->status, ['Diterima','Ditolak']) ? 'done' : '' }}"></div>
                                <div class="sp-tl-step">
                                    <div class="sp-tl-circle {{ $pendaftaran->status == 'Diterima' ? 'gold' : (in_array($pendaftaran->status, ['Ditolak']) ? 'active' : '') }}">
                                        {{ in_array($pendaftaran->status, ['Diterima','Ditolak']) ? '✓' : '3' }}
                                    </div>
                                    <div class="sp-tl-label">Hasil</div>
                                </div>
                            </div>

                            <div class="sp-berkas">
                                <div class="sp-berkas-title">Kelengkapan Berkas</div>
                                <div class="sp-berkas-row">
                                    <span class="label">🏠 Kartu Keluarga</span>
                                    <span class="{{ ($berkas && $berkas->kk) ? 'check-ok' : 'check-no' }}">{{ ($berkas && $berkas->kk) ? '✓ Ada' : '✗ Belum' }}</span>
                                </div>
                                <div class="sp-berkas-row">
                                    <span class="label">📜 Akta Kelahiran</span>
                                    <span class="{{ ($berkas && $berkas->akta) ? 'check-ok' : 'check-no' }}">{{ ($berkas && $berkas->akta) ? '✓ Ada' : '✗ Belum' }}</span>
                                </div>
                                <div class="sp-berkas-row">
                                    <span class="label">🖼️ Pas Foto</span>
                                    <span class="{{ ($berkas && $berkas->foto) ? 'check-ok' : 'check-no' }}">{{ ($berkas && $berkas->foto) ? '✓ Ada' : '✗ Belum' }}</span>
                                </div>
                                <div class="sp-berkas-row">
                                    <span class="label">🎓 Ijazah TK</span>
                                    <span class="{{ ($berkas && $berkas->ijazah_tk) ? 'check-ok' : 'check-no' }}">{{ ($berkas && $berkas->ijazah_tk) ? '✓ Ada' : '— Opsional' }}</span>
                                </div>
                            </div>

                            <div class="sp-cta">
                                <a href="{{ route('status.pendaftaran') }}" class="btn-submit">
                                    🔍 Detail Status Lengkap
                                </a>
                                @if(!$berkas || !$berkas->kk || !$berkas->akta || !$berkas->foto)
                                <a href="{{ route('upload.berkas') }}" class="btn-outline">
                                    📁 Lengkapi Berkas
                                </a>
                                @else
                                <a href="{{ route('cetak.pendaftaran', $pendaftaran->id) }}" target="_blank" class="btn-outline">
                                    🖨️ Cetak Bukti
                                </a>
                                @endif
                            </div>

                        @else

                            <span class="status-pill belum">— Belum Mendaftar</span>
                            <div class="sp-status-desc">
                                <h5>Formulir Belum Diisi</h5>
                                <p>Anda belum mengisi formulir pendaftaran PPDB.</p>
                            </div>
                            <div class="sp-cta">
                                <a href="{{ route('form.pendaftaran') }}" class="btn-submit">
                                    📋 Daftar Sekarang
                                </a>
                            </div>

                        @endif

                    </div>
                </div>
            </div>

        </div>

    </main>
</div>

<!-- BOTTOM NAV -->
<nav class="bottom-nav">
    <a href="{{ route('dashboard') }}" class="bn-item">
        <div class="bn-icon">🏠</div>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('form.pendaftaran') }}" class="bn-item">
        <div class="bn-icon">📋</div>
        <span>Daftar</span>
    </a>
    <a href="{{ route('upload.berkas') }}" class="bn-item">
        <div class="bn-icon">📁</div>
        <span>Berkas</span>
    </a>
    <a href="{{ route('status.pendaftaran') }}" class="bn-item">
        <div class="bn-icon">🔍</div>
        <span>Status</span>
    </a>
    <a href="{{ route('pengumuman') }}" class="bn-item active">
        <div class="bn-icon">📢</div>
        <span>Info</span>
    </a>
</nav>

<script>
    function openSidebar() {
        document.getElementById('sidebar').classList.add('active');
        document.getElementById('overlay').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('active');
        document.getElementById('overlay').classList.remove('active');
        document.body.style.overflow = '';
    }
</script>

</body>
</html>