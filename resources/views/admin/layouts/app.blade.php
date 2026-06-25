<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') – PPDB SDN 177047 Silangit</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:        #c0392b;
            --red-deep:   #96281b;
            --red-light:  #f9e8e6;
            --red-glow:   rgba(192,57,43,0.15);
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
            position: fixed; top: 0; left: 0;
            z-index: 2000;
            transition: left .35s cubic-bezier(.4,0,.2,1);
            display: flex; flex-direction: column;
        }
        .sidebar.active { left: 0; }

        .sidebar-header {
            background: var(--red);
            padding: 28px 24px 22px;
            position: relative;
        }
        .sidebar-logo { width:52px;height:52px;background:white;border-radius:14px;display:flex;align-items:center;justify-content:center;font-family:'DM Serif Display',serif;font-size:22px;color:var(--red);margin-bottom:14px;border:2px solid rgba(255,255,255,.25);overflow:hidden; }
        .sidebar-logo img { width:100%;height:100%;object-fit:cover;display:block; }
        .sidebar-header h3 {
            font-size: 12px; font-weight: 700;
            color: white; line-height: 1.5; letter-spacing: .4px;
        }
        .sidebar-header p { font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 3px; }

        .close-btn {
            position: absolute; top: 18px; right: 18px;
            width: 30px; height: 30px;
            background: rgba(255,255,255,0.15);
            border: none; border-radius: 8px;
            color: white; font-size: 14px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
        }
        .close-btn:hover { background: rgba(255,255,255,0.3); }

        .sidebar-nav { flex: 1; padding: 14px 12px; overflow-y: auto; }
        .nav-label {
            font-size: 10px; font-weight: 700;
            color: rgba(255,255,255,0.3);
            letter-spacing: 1.3px; text-transform: uppercase;
            padding: 12px 12px 7px;
        }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 11px;
            color: rgba(255,255,255,0.65);
            text-decoration: none; padding: 10px 13px;
            border-radius: 10px; font-size: 13.5px; font-weight: 500;
            transition: all .2s; margin-bottom: 2px;
        }
        .sidebar-nav a:hover,
        .sidebar-nav a.active { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-nav a.active  { background: var(--red); }
        .nav-icon {
            width: 30px; height: 30px;
            background: rgba(255,255,255,0.08);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; flex-shrink: 0;
        }
        .sidebar-nav a.active .nav-icon { background: rgba(255,255,255,0.2); }

        .sidebar-logout { padding: 0 12px 8px; }
        .sidebar-logout form button {
            display: flex; align-items: center; gap: 11px;
            width: 100%; color: rgba(255,255,255,0.65);
            background: none; border: none;
            padding: 10px 13px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px; font-weight: 500;
            cursor: pointer; transition: all .2s; text-align: left;
        }
        .sidebar-logout form button:hover { background: rgba(255,255,255,0.08); color: white; }

        .sidebar-footer { padding: 14px 20px; border-top: 1px solid rgba(255,255,255,0.08); }
        .user-badge { display: flex; align-items: center; gap: 11px; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--red);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 14px;
        }
        .user-info small { display: block; font-size: 10px; color: rgba(255,255,255,0.4); }
        .user-info span  { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 600; }

        /* ─── TOPBAR ─── */
        .topbar {
            position: sticky; top: 0;
            margin-left: 280px;
            width: calc(100% - 280px);
            background: rgba(247,247,251,0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
            z-index: 100; padding: 0 32px; height: 64px;
            display: flex; align-items: center; gap: 16px;
        }
        .menu-btn {
            width: 40px; height: 40px;
            border: 1px solid var(--line); background: white;
            border-radius: 10px; cursor: pointer;
            display: none; align-items: center; justify-content: center;
            font-size: 18px; box-shadow: var(--shadow);
            transition: all .2s; flex-shrink: 0;
        }
        .menu-btn:hover { border-color: var(--red); color: var(--red); }

        .breadcrumb-nav { display: flex; align-items: center; gap: 8px; font-size: 13px; }
        .breadcrumb-nav a { color: var(--ink-soft); text-decoration: none; }
        .breadcrumb-nav a:hover { color: var(--red); }
        .breadcrumb-nav span { color: var(--red); font-weight: 700; }
        .breadcrumb-sep { color: var(--line); }

        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .badge-admin {
            background: var(--ink); color: white;
            font-size: 11px; font-weight: 700;
            padding: 5px 12px; border-radius: 20px; letter-spacing: .3px;
        }
        .badge-year {
            background: var(--red-light); color: var(--red);
            font-size: 11px; font-weight: 700;
            padding: 5px 12px; border-radius: 20px;
            border: 1px solid rgba(192,57,43,0.2);
        }

        /* ─── MAIN ─── */
        .main {
            margin-left: 280px;
            padding: 32px;
        }

        /* ─── ALERT ─── */
        .alert {
            padding: 13px 18px; border-radius: var(--radius);
            font-size: 13px; font-weight: 500; margin-bottom: 22px;
            border: 1.5px solid; display: flex; align-items: center; gap: 9px;
        }
        .alert-success { background: var(--green-light); color: var(--green); border-color: #9ae6b4; }
        .alert-danger  { background: var(--red-light); color: var(--red); border-color: #feb2b2; }
        .alert-warning { background: #fdf6e3; color: #b7791f; border-color: #f6e05e; }
        .alert-info    { background: var(--blue-light); color: var(--blue); border-color: #bfdbfe; }

        /* ─── PAGE HERO ─── */
        .page-hero {
            background: linear-gradient(135deg, var(--ink) 0%, #2d2d52 100%);
            border-radius: 20px; padding: 28px 36px; margin-bottom: 28px;
            position: relative; overflow: hidden;
        }
        .page-hero::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 180px; height: 180px; border-radius: 50%;
            background: rgba(192,57,43,0.1); pointer-events: none;
        }
        .hero-greeting {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 30px; padding: 4px 13px; margin-bottom: 10px;
            font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.85);
        }
        .hero-text h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 24px; color: white; line-height: 1.2;
        }
        .hero-text p { color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 6px; }

        /* ─── REUSABLE COMPONENTS ─── */
        .pill { display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.2px;white-space:nowrap; }
        .pill.menunggu   { background:#fdf6e3;color:#b7791f;border:1px solid #f6e05e; }
        .pill.verifikasi { background:var(--blue-light);color:var(--blue);border:1px solid #bfdbfe; }
        .pill.diterima   { background:var(--green-light);color:var(--green);border:1px solid #9ae6b4; }
        .pill.ditolak    { background:var(--red-light);color:var(--red);border:1px solid #feb2b2; }

        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--line); border-radius: var(--radius);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px; color: var(--ink);
            background: #fafafa; transition: all .2s; outline: none; appearance: none;
        }
        .form-control:focus {
            border-color: var(--red); background: white;
            box-shadow: 0 0 0 3px var(--red-glow);
        }
        select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%234a4a6a' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center;
            padding-right: 38px; cursor: pointer;
        }
        textarea.form-control { resize: vertical; min-height: 90px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 640px) {
            .main   { padding: 18px 14px 48px; }
            .topbar { padding: 0 14px; }
        }
        @media (max-width: 992px) {
            .sidebar { left: -280px; }
            .sidebar.active { left: 0; }
            .topbar { margin-left: 0; width: 100%; }
            .main { margin-left: 0; }
            .menu-btn { display: flex; }
            .close-btn { display: flex; }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar active" id="sidebar">
    <div class="sidebar-header">
        <button class="close-btn" onclick="toggleSidebar()">✕</button>
        <div class="sidebar-logo">
            <img
                src="{{ asset('images/logo_sd.jpg') }}"
                alt="Logo SDN 177047"
                onerror="this.style.display='none'; this.parentElement.innerHTML='🏫';"
            >
        </div>
        <h3>ADMIN – SDN 177047 SILANGIT</h3>
        <p>Panel Manajemen PPDB</p>
    </div>
    <div class="sidebar-nav">
        <div class="nav-label">Manajemen</div>
        <a href="{{ route('admin.dashboard') }}"  class="{{ request()->routeIs('admin.dashboard')  ? 'active' : '' }}">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="{{ route('admin.pendaftar') }}"  class="{{ request()->routeIs('admin.pendaftar')  ? 'active' : '' }}">
            <span class="nav-icon">👥</span> Data Pendaftar
        </a>
        <a href="{{ route('admin.verifikasi') }}" class="{{ request()->routeIs('admin.verifikasi') ? 'active' : '' }}">
            <span class="nav-icon">✅</span> Verifikasi Berkas
        </a>
        <a href="{{ route('admin.pengumuman') }}" class="{{ request()->routeIs('admin.pengumuman') ? 'active' : '' }}">
            <span class="nav-icon">📢</span> Pengumuman
        </a>
        <div class="nav-label">Laporan</div>
        <a href="{{ route('admin.export') }}"     class="{{ request()->routeIs('admin.export')     ? 'active' : '' }}">
            <span class="nav-icon">📥</span> Export Data
        </a>
        <a href="{{ route('admin.pengaturan') }}" class="{{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}">
            <span class="nav-icon">⚙️</span> Pengaturan
        </a>
    </div>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><span class="nav-icon">🚪</span> Logout</button>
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
        @hasSection('breadcrumb')
            <span class="breadcrumb-sep">›</span>
            <span>@yield('breadcrumb')</span>
        @endif
    </nav>
    <div class="topbar-right">
        <span class="badge-admin">👤 Admin</span>
        <span class="badge-year">● {{ \App\Models\Pengaturan::aktif()->tahun_ajaran ?? '2025/2026' }}</span>
    </div>
</header>

<!-- CONTENT -->
<main class="main">

    @if(session('success'))
    <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">❌ {{ session('error') }}</div>
    @endif

    @if(session('warning'))
    <div class="alert alert-warning">⚠️ {{ session('warning') }}</div>
    @endif

    @if(session('info'))
    <div class="alert alert-info">ℹ️ {{ session('info') }}</div>
    @endif

    @yield('content')

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.getElementById('sidebar').classList.remove('active');
            document.getElementById('overlay').classList.remove('active');
        }
    });
</script>

@stack('scripts')

</body>
</html>