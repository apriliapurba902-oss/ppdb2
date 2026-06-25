<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftar – PPDB SDN 177047 Silangit</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:        #c0392b;
            --red-deep:   #96281b;
            --red-light:  #f9e8e6;
            --ink:        #1a1a2e;
            --ink-soft:   #4a4a6a;
            --line:       #e8e8f0;
            --bg:         #f7f7fb;
            --white:      #ffffff;
            --gold:       #d4a843;
            --green:      #276749;
            --green-light:#e9f7ef;
            --blue:       #2563eb;
            --blue-light: #eff6ff;
            --radius:     14px;
            --shadow:     0 4px 24px rgba(26,26,46,0.08);
            --shadow-lg:  0 12px 48px rgba(26,26,46,0.14);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ─── OVERLAY ─── */
        .overlay {
            position: fixed; inset: 0;
            background: rgba(26,26,46,0.55);
            backdrop-filter: blur(4px);
            display: none; z-index: 1999;
        }
        .overlay.active { display: block; }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: 280px; height: 100vh;
            background: var(--ink);
            position: fixed; top: 0; left: -280px;
            z-index: 2000;
            transition: left .35s cubic-bezier(.4,0,.2,1);
            display: flex; flex-direction: column;
        }
        .sidebar.active { left: 0; }
        .sidebar-header {
            background: var(--red); padding: 28px 24px 22px; position: relative;
        }
        .sidebar-logo {
            width: 50px; height: 50px; background: rgba(255,255,255,0.15);
            border-radius: 13px; display: flex; align-items: center; justify-content: center;
            font-family: 'DM Serif Display', serif; font-size: 21px; color: white;
            margin-bottom: 12px; border: 2px solid rgba(255,255,255,0.25);
        }
        .sidebar-header h3 { font-size: 12px; font-weight: 700; color: white; line-height: 1.5; letter-spacing: .4px; }
        .sidebar-header p  { font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 3px; }
        .close-btn {
            position: absolute; top: 18px; right: 18px; width: 30px; height: 30px;
            background: rgba(255,255,255,0.15); border: none; border-radius: 8px;
            color: white; font-size: 14px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: background .2s;
        }
        .close-btn:hover { background: rgba(255,255,255,0.3); }
        .sidebar-nav { flex: 1; padding: 14px 12px; overflow-y: auto; }
        .nav-label {
            font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.3);
            letter-spacing: 1.3px; text-transform: uppercase; padding: 12px 12px 7px;
        }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 11px; color: rgba(255,255,255,0.65);
            text-decoration: none; padding: 10px 13px; border-radius: 10px;
            font-size: 13.5px; font-weight: 500; transition: all .2s; margin-bottom: 2px;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-nav a.active { background: var(--red); }
        .nav-icon {
            width: 30px; height: 30px; background: rgba(255,255,255,0.08); border-radius: 8px;
            display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;
        }
        .sidebar-nav a.active .nav-icon { background: rgba(255,255,255,0.2); }
        .sidebar-logout { padding: 0 12px 8px; }
        .sidebar-logout form button {
            display: flex; align-items: center; gap: 11px; width: 100%;
            color: rgba(255,255,255,0.65); background: none; border: none;
            padding: 10px 13px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 500;
            cursor: pointer; transition: all .2s; text-align: left;
        }
        .sidebar-logout form button:hover { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-footer { padding: 14px 20px; border-top: 1px solid rgba(255,255,255,0.08); }
        .user-badge { display: flex; align-items: center; gap: 11px; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--red); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 14px;
        }
        .user-info small { display: block; font-size: 10px; color: rgba(255,255,255,0.4); }
        .user-info span  { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 600; }

        /* ─── TOPBAR ─── */
        .topbar {
            position: sticky; top: 0;
            background: rgba(247,247,251,0.92); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
            z-index: 100; padding: 0 32px; height: 64px;
            display: flex; align-items: center; gap: 16px;
        }
        .menu-btn {
            width: 40px; height: 40px; border: 1px solid var(--line); background: white;
            border-radius: 10px; cursor: pointer; display: flex; align-items: center;
            justify-content: center; font-size: 18px; box-shadow: var(--shadow);
            transition: all .2s; flex-shrink: 0;
        }
        .menu-btn:hover { border-color: var(--red); color: var(--red); }
        .breadcrumb-nav { display: flex; align-items: center; gap: 8px; font-size: 13px; }
        .breadcrumb-nav a { color: var(--ink-soft); text-decoration: none; }
        .breadcrumb-nav a:hover { color: var(--red); }
        .breadcrumb-nav span { color: var(--red); font-weight: 700; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .badge-admin {
            background: var(--ink); color: white; font-size: 11px; font-weight: 700;
            padding: 5px 12px; border-radius: 20px; letter-spacing: .3px;
        }
        .badge-year {
            background: var(--red-light); color: var(--red); font-size: 11px; font-weight: 700;
            padding: 5px 12px; border-radius: 20px; border: 1px solid rgba(192,57,43,0.2);
        }

        /* ─── MAIN ─── */
        .main { max-width: 1100px; margin: 0 auto; padding: 32px 32px 64px; }

        /* ─── HERO ─── */
        .page-hero {
            background: linear-gradient(135deg, var(--ink) 0%, #2d2d52 100%);
            border-radius: 20px; padding: 28px 36px; margin-bottom: 28px;
            display: flex; align-items: center; gap: 22px;
            overflow: hidden; position: relative;
            animation: fadeUp .4s ease both;
        }
        .page-hero::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 180px; height: 180px; border-radius: 50%;
            background: rgba(192,57,43,0.12); pointer-events: none;
        }
        .hero-avatar {
            width: 64px; height: 64px; background: var(--red);
            border-radius: 18px; display: flex; align-items: center; justify-content: center;
            font-family: 'DM Serif Display', serif; font-size: 28px; color: white;
            flex-shrink: 0; border: 3px solid rgba(255,255,255,0.2);
        }
        .hero-text h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 22px; color: white; line-height: 1.2; margin-bottom: 4px;
        }
        .hero-text p { color: rgba(255,255,255,0.6); font-size: 13px; }
        .hero-right { margin-left: auto; display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 14px; border-radius: 20px;
            font-size: 12px; font-weight: 700; white-space: nowrap;
        }
        .pill.menunggu   { background: #fdf6e3; color: #b7791f; border: 1px solid #f6e05e; }
        .pill.verifikasi { background: var(--blue-light); color: var(--blue); border: 1px solid #bfdbfe; }
        .pill.diterima   { background: var(--green-light); color: var(--green); border: 1px solid #9ae6b4; }
        .pill.ditolak    { background: var(--red-light); color: var(--red); border: 1px solid #feb2b2; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.12); color: white;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 9px 16px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px; font-weight: 600; text-decoration: none;
            transition: all .2s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.22); color: white; }

        /* ─── GRID LAYOUT ─── */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 22px;
            align-items: start;
        }

        /* ─── SECTION CARD ─── */
        .section-card {
            background: white; border-radius: 20px;
            box-shadow: var(--shadow); overflow: hidden;
            margin-bottom: 22px;
            animation: fadeUp .4s ease both;
        }
        .section-card:nth-child(1) { animation-delay: .06s; }
        .section-card:nth-child(2) { animation-delay: .10s; }
        .section-card:nth-child(3) { animation-delay: .14s; }

        .section-header {
            padding: 18px 24px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; gap: 12px;
        }
        .section-icon {
            width: 38px; height: 38px; background: var(--red-light);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }
        .section-header h4 { font-size: 14px; font-weight: 700; color: var(--ink); }
        .section-header p  { font-size: 12px; color: var(--ink-soft); margin-top: 1px; }
        .section-body { padding: 22px 24px; }

        /* ─── DATA GRID ─── */
        .data-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 20px; }
        .data-grid.single { grid-template-columns: 1fr; }
        .data-item label {
            display: block; font-size: 10px; font-weight: 700;
            color: var(--ink-soft); letter-spacing: .9px;
            text-transform: uppercase; margin-bottom: 4px;
        }
        .data-item span {
            font-size: 14px; font-weight: 600; color: var(--ink);
            display: block; line-height: 1.4;
        }
        .col-full { grid-column: 1 / -1; }
        .divider-label {
            grid-column: 1 / -1;
            font-size: 10px; font-weight: 700; color: var(--ink-soft);
            letter-spacing: 1.2px; text-transform: uppercase;
            padding-top: 14px; margin-top: 4px;
            border-top: 1px solid var(--line);
        }

        /* ─── SIDEBAR RIGHT ─── */
        .sidebar-right { position: sticky; top: 84px; }

        /* FOTO CARD */
        .foto-card {
            background: white; border-radius: 20px;
            box-shadow: var(--shadow); overflow: hidden;
            margin-bottom: 22px;
            animation: fadeUp .4s ease .08s both;
        }
        .foto-card-header {
            padding: 16px 20px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; gap: 10px;
        }
        .foto-card-header h4 { font-size: 14px; font-weight: 700; color: var(--ink); }
        .foto-card-body { padding: 20px; text-align: center; }
        .foto-img {
            width: 140px; height: 175px; object-fit: cover;
            border-radius: 14px; border: 3px solid var(--line);
            cursor: pointer; transition: all .25s;
            display: block; margin: 0 auto 16px;
        }
        .foto-img:hover { transform: scale(1.03); box-shadow: var(--shadow-lg); border-color: var(--red); }
        .btn-download {
            display: inline-flex; align-items: center; gap: 7px;
            width: 100%; justify-content: center;
            background: var(--ink); color: white; border: none;
            padding: 10px 18px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px; font-weight: 700; text-decoration: none;
            transition: all .2s; margin-top: 6px;
        }
        .btn-download:hover { background: var(--red); color: white; }

        /* STATUS CARD */
        .status-card {
            background: white; border-radius: 20px;
            box-shadow: var(--shadow); overflow: hidden;
            animation: fadeUp .4s ease .12s both;
        }
        .status-card-header {
            padding: 16px 20px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; gap: 10px;
        }
        .status-card-header h4 { font-size: 14px; font-weight: 700; color: var(--ink); }
        .status-card-body { padding: 20px; }

        .status-select {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--line); border-radius: var(--radius);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; color: var(--ink);
            background: #fafafa; outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%234a4a6a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 38px;
            cursor: pointer;
            transition: all .2s;
            margin-bottom: 14px;
        }
        .status-select:focus { border-color: var(--red); background-color: white; box-shadow: 0 0 0 3px rgba(192,57,43,0.1); }

        .btn-save {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; background: var(--green); color: white; border: none;
            padding: 12px; border-radius: var(--radius);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .25s;
        }
        .btn-save:hover { background: #1e5237; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(39,103,73,.3); }

        /* ─── BERKAS SECTION ─── */
        .berkas-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .berkas-card {
            border: 1.5px solid var(--line); border-radius: 14px;
            overflow: hidden; transition: all .2s;
        }
        .berkas-card:hover { border-color: var(--red); box-shadow: var(--shadow); }
        .berkas-preview {
            width: 100%; height: 160px; object-fit: cover;
            cursor: pointer; display: block; transition: all .2s;
            background: var(--bg);
        }
        .berkas-preview:hover { opacity: .9; }
        .berkas-footer {
            padding: 12px 14px; border-top: 1px solid var(--line);
            background: #fafafa;
        }
        .berkas-name { font-size: 12px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
        .berkas-actions { display: flex; gap: 8px; }
        .btn-sm {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 12px; border-radius: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px; font-weight: 600; text-decoration: none;
            transition: all .2s; border: none; cursor: pointer; flex: 1; justify-content: center;
        }
        .btn-sm.dark { background: var(--ink); color: white; }
        .btn-sm.dark:hover { background: var(--red); color: white; }
        .btn-sm.green-outline {
            background: var(--green-light); color: var(--green);
            border: 1px solid #9ae6b4;
        }
        .btn-sm.green-outline:hover { background: var(--green); color: white; }

        .berkas-empty {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            height: 160px; background: #f5f5f8; gap: 8px;
        }
        .berkas-empty span { font-size: 28px; }
        .berkas-empty p { font-size: 12px; color: var(--ink-soft); font-weight: 500; }

        /* ─── LIGHTBOX ─── */
        .lightbox {
            position: fixed; inset: 0;
            background: rgba(26,26,46,0.92); backdrop-filter: blur(8px);
            z-index: 5000; display: none;
            align-items: center; justify-content: center;
            padding: 24px;
        }
        .lightbox.show { display: flex; }
        .lightbox img {
            max-width: 90vw; max-height: 85vh;
            border-radius: 16px; box-shadow: var(--shadow-lg);
        }
        .lightbox-close {
            position: fixed; top: 20px; right: 24px;
            width: 40px; height: 40px; background: rgba(255,255,255,0.15);
            border: none; border-radius: 10px; color: white;
            font-size: 18px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
        }
        .lightbox-close:hover { background: var(--red); }

        /* ─── ALERT ─── */
        .alert {
            padding: 13px 18px; border-radius: var(--radius);
            font-size: 13px; font-weight: 500; margin-bottom: 22px;
            border: 1.5px solid; display: flex; align-items: center; gap: 9px;
            animation: fadeUp .3s ease both;
        }
        .alert-success { background: var(--green-light); color: var(--green); border-color: #9ae6b4; }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 900px) {
            .detail-grid { grid-template-columns: 1fr; }
            .sidebar-right { position: static; }
            .berkas-grid { grid-template-columns: 1fr; }
            .data-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .main   { padding: 18px 14px 48px; }
            .topbar { padding: 0 14px; }
            .page-hero { padding: 20px; flex-wrap: wrap; }
            .hero-right { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

{{-- ✅ FIX: Definisikan helper URL berkas di satu tempat --}}
@php
    // Fungsi pembantu: ubah path storage menjadi URL yang benar
    // Menggunakan route /storage/{folder}/{filename} yang sudah kita buat di web.php
    // Contoh: "berkas/foto.jpg" → "/storage/berkas/foto.jpg"
    function berkasUrl($path) {
        if (!$path) return null;
        $parts = explode('/', $path, 2);
        if (count($parts) === 2) {
            return url('/storage/' . $parts[0] . '/' . $parts[1]);
        }
        return url('/storage/' . $path);
    }

    // Siapkan URL semua berkas di awal agar tidak berulang
    $urlKk       = berkasUrl($pendaftaran->berkas?->kk);
    $urlAkta     = berkasUrl($pendaftaran->berkas?->akta);
    $urlFoto     = berkasUrl($pendaftaran->berkas?->foto);
    $urlIjazah   = berkasUrl($pendaftaran->berkas?->ijazah_tk);
@endphp

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <button class="close-btn" onclick="toggleSidebar()">✕</button>
        <div class="sidebar-logo">A</div>
        <h3>ADMIN – SDN 177047 SILANGIT</h3>
        <p>Panel Manajemen PPDB</p>
    </div>
    <div class="sidebar-nav">
        <div class="nav-label">Manajemen</div>
        <a href="{{ route('admin.dashboard') }}">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="{{ route('admin.pendaftar') }}" class="active">
            <span class="nav-icon">👥</span> Data Pendaftar
        </a>
        <a href="{{ route('admin.verifikasi') }}">
            <span class="nav-icon">✅</span> Verifikasi Berkas
        </a>
        <a href="{{ route('admin.pengumuman') }}">
            <span class="nav-icon">📢</span> Pengumuman
        </a>
        <div class="nav-label">Laporan</div>
        <a href="{{ route('admin.export') }}">
            <span class="nav-icon">📥</span> Export Data
        </a>
        <a href="{{ route('admin.pengaturan') }}">
            <span class="nav-icon">⚙️</span> Pengaturan
        </a>
    </div>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <span class="nav-icon">🚪</span> Logout
            </button>
        </form>
    </div>
    <div class="sidebar-footer">
        <div class="user-badge">
            <div class="user-avatar">A</div>
            <div class="user-info">
                <small>Masuk sebagai</small>
                <span>Administrator</span>
            </div>
        </div>
    </div>
</nav>

<!-- TOPBAR -->
<header class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">☰</button>
    <nav class="breadcrumb-nav">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span style="color:var(--line);">›</span>
        <a href="{{ route('admin.pendaftar') }}">Data Pendaftar</a>
        <span style="color:var(--line);">›</span>
        <span>Detail</span>
    </nav>
    <div class="topbar-right">
        <span class="badge-admin">👤 Admin</span>
        <span class="badge-year">● 2026/2027</span>
    </div>
</header>

<!-- MAIN -->
<main class="main">

    @if(session('success'))
    <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    <!-- HERO -->
    <div class="page-hero">
        <div class="hero-avatar">
            {{ strtoupper(substr($pendaftaran->nama_lengkap, 0, 1)) }}
        </div>
        <div class="hero-text">
            <h1>{{ $pendaftaran->nama_lengkap }}</h1>
            <p>NIK: {{ $pendaftaran->nik }} &nbsp;·&nbsp; Terdaftar: {{ \Carbon\Carbon::parse($pendaftaran->created_at)->format('d M Y') }}</p>
        </div>
        <div class="hero-right">
            @php $st = strtolower($pendaftaran->status); @endphp
            @if($st == 'diterima')
                <span class="pill diterima">🎉 Diterima</span>
            @elseif($st == 'ditolak')
                <span class="pill ditolak">❌ Ditolak</span>
            @elseif($st == 'diverifikasi')
                <span class="pill verifikasi">✅ Diverifikasi</span>
            @else
                <span class="pill menunggu">⏳ Menunggu</span>
            @endif
            <a href="{{ route('admin.pendaftar') }}" class="btn-back">← Kembali</a>
        </div>
    </div>

    <!-- GRID LAYOUT -->
    <div class="detail-grid">

        <!-- KIRI: DATA -->
        <div>

            <!-- DATA PRIBADI -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon">👤</div>
                    <div>
                        <h4>Data Pribadi Siswa</h4>
                        <p>Identitas lengkap calon peserta didik</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="data-grid">
                        <div class="data-item">
                            <label>Nama Lengkap</label>
                            <span>{{ $pendaftaran->nama_lengkap }}</span>
                        </div>
                        <div class="data-item">
                            <label>NIK</label>
                            <span style="font-family:monospace; letter-spacing:.5px;">{{ $pendaftaran->nik }}</span>
                        </div>
                        <div class="data-item">
                            <label>No. Kartu Keluarga</label>
                            <span style="font-family:monospace; letter-spacing:.5px;">{{ $pendaftaran->no_kk }}</span>
                        </div>
                        <div class="data-item">
                            <label>Tempat, Tgl. Lahir</label>
                            <span>{{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d M Y') }}</span>
                        </div>
                        <div class="data-item">
                            <label>Usia</label>
                            <span>{{ $pendaftaran->usia }} Tahun</span>
                        </div>
                        <div class="data-item">
                            <label>Jenis Kelamin</label>
                            <span>{{ $pendaftaran->jenis_kelamin }}</span>
                        </div>
                        <div class="data-item">
                            <label>Agama</label>
                            <span>{{ $pendaftaran->agama }}</span>
                        </div>
                        <div class="data-item">
                            <label>Kewarganegaraan</label>
                            <span>{{ $pendaftaran->kewarganegaraan ?? 'Indonesia' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Kebutuhan Khusus</label>
                            <span>{{ $pendaftaran->berkebutuhan_khusus ?? 'Tidak' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Anak Ke-</label>
                            <span>{{ $pendaftaran->anak_ke }}</span>
                        </div>
                        <div class="divider-label">Alamat</div>
                        <div class="data-item col-full">
                            <label>Alamat Lengkap</label>
                            <span>{{ $pendaftaran->alamat }}</span>
                        </div>
                        <div class="data-item">
                            <label>Desa / Kelurahan</label>
                            <span>{{ $pendaftaran->desa }}</span>
                        </div>
                        <div class="data-item">
                            <label>Kecamatan</label>
                            <span>{{ $pendaftaran->kecamatan }}</span>
                        </div>
                        <div class="data-item">
                            <label>Kode Pos</label>
                            <span>{{ $pendaftaran->kode_pos }}</span>
                        </div>
                        <div class="data-item">
                            <label>Jarak ke Sekolah</label>
                            <span>{{ $pendaftaran->jarak ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DATA ORANG TUA -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon">👨‍👩‍👧</div>
                    <div>
                        <h4>Data Orang Tua</h4>
                        <p>Informasi ayah, ibu, dan kontak</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="data-grid">
                        <div class="divider-label" style="padding-top:0; margin-top:0; border-top:none;">Data Ayah</div>
                        <div class="data-item">
                            <label>Nama Ayah</label>
                            <span>{{ $pendaftaran->nama_ayah ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>NIK Ayah</label>
                            <span style="font-family:monospace;">{{ $pendaftaran->nik_ayah ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Tahun Lahir</label>
                            <span>{{ $pendaftaran->tahun_lahir_ayah ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Pendidikan</label>
                            <span>{{ $pendaftaran->pendidikan_ayah ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Pekerjaan</label>
                            <span>{{ $pendaftaran->pekerjaan_ayah ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Penghasilan/Bulan</label>
                            <span>{{ $pendaftaran->penghasilan_ayah ?? '—' }}</span>
                        </div>
                        <div class="divider-label">Data Ibu</div>
                        <div class="data-item">
                            <label>Nama Ibu</label>
                            <span>{{ $pendaftaran->nama_ibu ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>NIK Ibu</label>
                            <span style="font-family:monospace;">{{ $pendaftaran->nik_ibu ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Tahun Lahir</label>
                            <span>{{ $pendaftaran->tahun_lahir_ibu ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Pendidikan</label>
                            <span>{{ $pendaftaran->pendidikan_ibu ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Pekerjaan</label>
                            <span>{{ $pendaftaran->pekerjaan_ibu ?? '—' }}</span>
                        </div>
                        <div class="data-item">
                            <label>Penghasilan/Bulan</label>
                            <span>{{ $pendaftaran->penghasilan_ibu ?? '—' }}</span>
                        </div>
                        <div class="divider-label">Kontak</div>
                        <div class="data-item">
                            <label>No. HP Orang Tua</label>
                            <span>{{ $pendaftaran->no_hp ?? '—' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BERKAS DOKUMEN -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-icon">📁</div>
                    <div>
                        <h4>Berkas Dokumen</h4>
                        <p>Klik gambar untuk memperbesar, atau unduh file</p>
                    </div>
                </div>
                <div class="section-body">
                    <div class="berkas-grid">

                        {{-- KARTU KELUARGA --}}
                        @if($urlKk)
                        <div class="berkas-card">
                            <img src="{{ $urlKk }}"
                                 class="berkas-preview"
                                 onclick="bukaLightbox('{{ $urlKk }}')"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="berkas-empty" style="display:none;"><span>🏠</span><p>Tidak bisa ditampilkan</p></div>
                            <div class="berkas-footer">
                                <div class="berkas-name">Kartu Keluarga</div>
                                <div class="berkas-actions">
                                    <button class="btn-sm dark" onclick="bukaLightbox('{{ $urlKk }}')">👁️ Lihat</button>
                                    <a href="{{ $urlKk }}" download class="btn-sm green-outline">⬇️ Unduh</a>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="berkas-card">
                            <div class="berkas-empty"><span>🏠</span><p>Belum diunggah</p></div>
                            <div class="berkas-footer">
                                <div class="berkas-name">Kartu Keluarga</div>
                                <div class="berkas-actions">
                                    <span style="font-size:12px;color:var(--ink-soft);">Tidak ada file</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- AKTA KELAHIRAN --}}
                        @if($urlAkta)
                        <div class="berkas-card">
                            <img src="{{ $urlAkta }}"
                                 class="berkas-preview"
                                 onclick="bukaLightbox('{{ $urlAkta }}')"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="berkas-empty" style="display:none;"><span>📜</span><p>Tidak bisa ditampilkan</p></div>
                            <div class="berkas-footer">
                                <div class="berkas-name">Akta Kelahiran</div>
                                <div class="berkas-actions">
                                    <button class="btn-sm dark" onclick="bukaLightbox('{{ $urlAkta }}')">👁️ Lihat</button>
                                    <a href="{{ $urlAkta }}" download class="btn-sm green-outline">⬇️ Unduh</a>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="berkas-card">
                            <div class="berkas-empty"><span>📜</span><p>Belum diunggah</p></div>
                            <div class="berkas-footer">
                                <div class="berkas-name">Akta Kelahiran</div>
                                <div class="berkas-actions">
                                    <span style="font-size:12px;color:var(--ink-soft);">Tidak ada file</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- IJAZAH TK --}}
                        @if($urlIjazah)
                        <div class="berkas-card">
                            <img src="{{ $urlIjazah }}"
                                 class="berkas-preview"
                                 onclick="bukaLightbox('{{ $urlIjazah }}')"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="berkas-empty" style="display:none;"><span>🎓</span><p>Tidak bisa ditampilkan</p></div>
                            <div class="berkas-footer">
                                <div class="berkas-name">Ijazah / Surat TK</div>
                                <div class="berkas-actions">
                                    <button class="btn-sm dark" onclick="bukaLightbox('{{ $urlIjazah }}')">👁️ Lihat</button>
                                    <a href="{{ $urlIjazah }}" download class="btn-sm green-outline">⬇️ Unduh</a>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="berkas-card">
                            <div class="berkas-empty"><span>🎓</span><p>Belum diunggah</p></div>
                            <div class="berkas-footer">
                                <div class="berkas-name">Ijazah / Surat TK</div>
                                <div class="berkas-actions">
                                    <span style="font-size:12px;color:var(--ink-soft);">Tidak ada file</span>
                                </div>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>

        </div>

        <!-- KANAN: FOTO + STATUS -->
        <div class="sidebar-right">

            <!-- PAS FOTO -->
            <div class="foto-card">
                <div class="foto-card-header">
                    <div class="section-icon" style="width:32px;height:32px;font-size:15px;">🖼️</div>
                    <h4>Pas Foto</h4>
                </div>
                <div class="foto-card-body">
                    @if($urlFoto)
                    <img src="{{ $urlFoto }}"
                         class="foto-img"
                         onclick="bukaLightbox('{{ $urlFoto }}')">
                    <a href="{{ $urlFoto }}" download class="btn-download">
                        ⬇️ Unduh Pas Foto
                    </a>
                    @else
                    <div style="width:140px;height:175px;background:var(--bg);border-radius:14px;border:2px dashed var(--line);display:flex;flex-direction:column;align-items:center;justify-content:center;margin:0 auto 16px;gap:8px;">
                        <span style="font-size:32px;">📷</span>
                        <p style="font-size:12px;color:var(--ink-soft);">Belum diunggah</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- UBAH STATUS -->
            <div class="status-card">
                <div class="status-card-header">
                    <div class="section-icon" style="width:32px;height:32px;font-size:15px;">⚙️</div>
                    <h4>Ubah Status</h4>
                </div>
                <div class="status-card-body">
                    <form method="POST"
                          action="{{ route('admin.update-status', $pendaftaran->id) }}">
                        @csrf
                        @method('PUT')

                        <p style="font-size:12px;color:var(--ink-soft);margin-bottom:12px;line-height:1.6;">
                            Status saat ini:
                            <strong style="color:var(--ink);">{{ $pendaftaran->status }}</strong>
                        </p>

                        <select name="status" class="status-select">
                            <option value="Menunggu"     {{ $pendaftaran->status == 'Menunggu'     ? 'selected' : '' }}>⏳ Menunggu</option>
                            <option value="Diverifikasi" {{ $pendaftaran->status == 'Diverifikasi' ? 'selected' : '' }}>✅ Diverifikasi</option>
                            <option value="Diterima"     {{ $pendaftaran->status == 'Diterima'     ? 'selected' : '' }}>🎉 Diterima</option>
                            <option value="Ditolak"      {{ $pendaftaran->status == 'Ditolak'      ? 'selected' : '' }}>❌ Ditolak</option>
                        </select>

                        <button type="submit" class="btn-save">
                            💾 Simpan Status
                        </button>
                    </form>

                    <div style="margin-top:12px; padding:10px 12px; background:#fdf6e3; border-radius:10px; border:1px solid #f6e05e; font-size:11px; color:#92620a; font-weight:500; line-height:1.5;">
                        💡 Perubahan status akan langsung terlihat oleh pendaftar.
                    </div>
                </div>
            </div>

        </div>

    </div><!-- /.detail-grid -->

</main>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="tutupLightbox()">
    <button class="lightbox-close" onclick="tutupLightbox()">✕</button>
    <img id="lightbox-img" src="" alt="Preview Berkas">
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    function bukaLightbox(src) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox').classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function tutupLightbox() {
        document.getElementById('lightbox').classList.remove('show');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') tutupLightbox();
    });
</script>

</body>
</html>