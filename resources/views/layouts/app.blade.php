<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:        #B71C1C;
            --red-deep:   #7F0000;
            --red-light:  #FFEBEE;
            --gold:       #FFD54F;
            --gold-text:  #E65100;
            --green:      #2E7D32;
            --ink:        #1C1C2E;
            --ink-soft:   #5C5C7A;
            --line:       #EBEBF2;
            --bg:         #F4F4F9;
            --sidebar-w:  240px;
            --shadow:     0 2px 16px rgba(28,28,46,0.07);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            min-height: 100vh;
        }

        /* ── APP SHELL ── */
        .app-shell { display: flex; min-height: 100vh; }

        /* ── OVERLAY ── */
        .overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(28,28,46,.5);
            backdrop-filter: blur(4px); z-index: 999;
        }
        .overlay.active { display: block; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w); flex-shrink: 0;
            background: var(--ink); display: flex;
            flex-direction: column; min-height: 100vh;
            position: sticky; top: 0; height: 100vh; overflow-y: auto;
        }
        .sidebar-header {
            background: var(--red); padding: 24px 20px 20px;
            position: relative; flex-shrink: 0;
        }
        .sidebar-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 4px; }

        /* Logo gambar */
        .sidebar-logo {
            width: 44px; height: 44px; border-radius: 10px;
            overflow: hidden; border: 2px solid rgba(255,255,255,0.35);
            flex-shrink: 0; background: white;
            display: flex; align-items: center; justify-content: center;
        }
        .sidebar-logo img { width: 100%; height: 100%; object-fit: cover; display: block; }

        .sidebar-school h3 { font-size: 13px; font-weight: 700; color: white; line-height: 1.35; }
        .sidebar-school p  { font-size: 10px; color: rgba(255,255,255,0.62); margin-top: 2px; }
        .ta-pill {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(255,255,255,0.13); border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px; padding: 4px 10px; font-size: 10px;
            color: rgba(255,255,255,0.85); font-weight: 600; margin-top: 10px;
        }

        .close-btn {
            display: none; position: absolute; top: 16px; right: 16px;
            width: 30px; height: 30px; background: rgba(255,255,255,0.15);
            border: none; border-radius: 8px; color: white; font-size: 15px;
            cursor: pointer; align-items: center; justify-content: center;
        }
        .close-btn:hover { background: rgba(255,255,255,0.3); }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: 9px; font-weight: 700; color: rgba(255,255,255,0.3);
            letter-spacing: 1.4px; text-transform: uppercase; padding: 10px 10px 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            color: rgba(255,255,255,0.65); text-decoration: none;
            padding: 10px 12px; border-radius: 10px;
            font-size: 13px; font-weight: 500; transition: all .18s;
            margin-bottom: 2px; position: relative;
        }
        .nav-link:hover { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.9); }
        .nav-link.active { background: var(--red); color: white; font-weight: 600; }
        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 50%;
            transform: translateY(-50%); width: 3px; height: 20px;
            background: var(--gold); border-radius: 0 3px 3px 0;
        }
        .nav-icon {
            width: 32px; height: 32px; background: rgba(255,255,255,0.07);
            border-radius: 8px; display: flex; align-items: center;
            justify-content: center; font-size: 15px; flex-shrink: 0;
        }
        .nav-link.active .nav-icon { background: rgba(255,255,255,0.18); }
        .nav-link:hover  .nav-icon { background: rgba(255,255,255,0.1); }
        .sidebar-divider { height: 1px; background: rgba(255,255,255,0.07); margin: 8px 12px; }

        .sidebar-footer { padding: 14px 16px; border-top: 1px solid rgba(255,255,255,0.07); flex-shrink: 0; }
        .user-row { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--red); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 14px; flex-shrink: 0;
        }
        .user-info small { display: block; font-size: 10px; color: rgba(255,255,255,0.38); }
        .user-info span  { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 600; }
        .logout-btn {
            display: flex; align-items: center; gap: 9px; width: 100%;
            background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 9px; padding: 9px 12px; color: rgba(255,255,255,0.6);
            font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13px; font-weight: 500;
            cursor: pointer; transition: all .18s; text-align: left;
        }
        .logout-btn:hover { background: rgba(183,28,28,0.25); color: #EF9A9A; border-color: rgba(183,28,28,0.35); }

        /* ── MAIN WRAPPER ── */
        .main-wrapper { flex: 1; display: flex; flex-direction: column; min-width: 0; min-height: 100vh; }

        .topbar {
            height: 56px; background: rgba(244,244,249,0.95);
            backdrop-filter: blur(10px); border-bottom: 1px solid var(--line);
            padding: 0 32px; display: flex; align-items: center; gap: 12px;
            position: sticky; top: 0; z-index: 50;
        }
        .menu-btn {
            display: none; width: 38px; height: 38px;
            border: 1px solid var(--line); background: white; border-radius: 10px;
            cursor: pointer; align-items: center; justify-content: center;
            font-size: 18px; box-shadow: var(--shadow); transition: all .2s; flex-shrink: 0;
        }
        .menu-btn:hover { border-color: var(--red); color: var(--red); }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; color: var(--ink-soft); }
        .breadcrumb strong { color: var(--red); font-weight: 700; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .ta-badge-top {
            background: var(--red-light); color: var(--red); font-size: 11px; font-weight: 600;
            padding: 5px 12px; border-radius: 20px; border: 1px solid rgba(183,28,28,0.18);
        }

        .page-content { padding: 28px 36px 80px; flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; }

        /* ── BOTTOM NAV mobile ── */
        .bottom-nav { display: none; }

        /* ── TABLET ── */
        @media (max-width: 1080px) {
            :root { --sidebar-w: 200px; }
            .page-content { padding: 22px 22px 80px; }
        }

        /* ── MOBILE ── */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed; top: 0; left: 0; height: 100vh;
                transform: translateX(-100%);
                transition: transform .35s cubic-bezier(.4,0,.2,1); z-index: 1000;
            }
            .sidebar.active { transform: translateX(0); }
            .close-btn { display: flex; }
            .menu-btn  { display: flex; }

            .topbar { padding: 0 16px; height: 52px; background: var(--red); border-bottom: none; }
            .breadcrumb { color: rgba(255,255,255,0.85); }
            .breadcrumb strong { color: white; font-size: 14px; }
            .topbar-right .ta-badge-top { background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.2); }
            .menu-btn { background: rgba(255,255,255,0.15); border-color: rgba(255,255,255,0.2); color: white; box-shadow: none; }

            .page-content { padding: 16px 14px 100px; }

            .bottom-nav {
                display: flex; position: fixed; bottom: 0; left: 0; right: 0;
                height: 64px; background: var(--ink);
                border-top: 1px solid rgba(255,255,255,0.08);
                z-index: 200; padding: 0 4px;
                padding-bottom: env(safe-area-inset-bottom);
            }
            .bn-item {
                flex: 1; display: flex; flex-direction: column;
                align-items: center; justify-content: center; gap: 3px;
                text-decoration: none; color: rgba(255,255,255,0.45);
                font-size: 10px; font-weight: 500; padding: 6px 0; position: relative;
            }
            .bn-item.active { color: white; }
            .bn-item.active::before {
                content: ''; position: absolute; top: 0; left: 50%;
                transform: translateX(-50%); width: 28px; height: 2px;
                background: var(--red); border-radius: 0 0 3px 3px;
            }
            .bn-icon {
                width: 32px; height: 32px; border-radius: 9px;
                display: flex; align-items: center; justify-content: center; font-size: 18px;
            }
            .bn-item.active .bn-icon { background: var(--red); }
        }
    </style>
</head>
<body class="font-sans antialiased">

@php
    $namaDepan = ucwords(strtolower(explode(' ', trim(auth()->user()->name ?? 'User'))[0]));
    $routeName = Route::currentRouteName();
@endphp

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<div class="app-shell">

    {{-- ══ SIDEBAR — tulis sekali, muncul di semua page ══ --}}
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <button class="close-btn" onclick="closeSidebar()">✕</button>
            <div class="sidebar-brand">

                {{-- LOGO — dari public/images/logo_sd.jpg --}}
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
            <a href="{{ route('dashboard') }}"        class="nav-link {{ $routeName === 'dashboard' ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>
            <a href="{{ route('form.pendaftaran') }}" class="nav-link {{ $routeName === 'form.pendaftaran' ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Form Pendaftaran
            </a>
            <a href="{{ route('upload.berkas') }}"   class="nav-link {{ $routeName === 'upload.berkas' ? 'active' : '' }}">
                <span class="nav-icon">📁</span> Upload Berkas
            </a>
            <div class="sidebar-divider"></div>
            <div class="nav-section-label">Informasi</div>
            <a href="{{ route('status.pendaftaran') }}" class="nav-link {{ $routeName === 'status.pendaftaran' ? 'active' : '' }}">
                <span class="nav-icon">🔍</span> Status Pendaftaran
            </a>
            <a href="{{ route('pengumuman') }}"      class="nav-link {{ $routeName === 'pengumuman' ? 'active' : '' }}">
                <span class="nav-icon">📢</span> Pengumuman
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-row">
                <div class="user-avatar">
                    {{ strtoupper(substr($namaDepan, 0, 1)) }}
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

    {{-- ══ MAIN WRAPPER ══ --}}
    <div class="main-wrapper">

        <header class="topbar">
            <button class="menu-btn" onclick="openSidebar()">☰</button>
            <nav class="breadcrumb">
                <strong>{{ $pageTitle ?? config('app.name') }}</strong>
            </nav>
            <div class="topbar-right">
                <span class="ta-badge-top">● TA 2026/2027</span>
            </div>
        </header>

        {{-- Konten halaman masuk di sini --}}
        <div class="page-content">
            {{ $slot }}
        </div>

    </div>
</div>

{{-- BOTTOM NAV — mobile --}}
<nav class="bottom-nav">
    <a href="{{ route('dashboard') }}"           class="bn-item {{ $routeName === 'dashboard' ? 'active' : '' }}">
        <div class="bn-icon">🏠</div><span>Dashboard</span>
    </a>
    <a href="{{ route('form.pendaftaran') }}"    class="bn-item {{ $routeName === 'form.pendaftaran' ? 'active' : '' }}">
        <div class="bn-icon">📋</div><span>Daftar</span>
    </a>
    <a href="{{ route('upload.berkas') }}"       class="bn-item {{ $routeName === 'upload.berkas' ? 'active' : '' }}">
        <div class="bn-icon">📁</div><span>Berkas</span>
    </a>
    <a href="{{ route('status.pendaftaran') }}"  class="bn-item {{ $routeName === 'status.pendaftaran' ? 'active' : '' }}">
        <div class="bn-icon">🔍</div><span>Status</span>
    </a>
    <a href="{{ route('pengumuman') }}"          class="bn-item {{ $routeName === 'pengumuman' ? 'active' : '' }}">
        <div class="bn-icon">📢</div><span>Info</span>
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