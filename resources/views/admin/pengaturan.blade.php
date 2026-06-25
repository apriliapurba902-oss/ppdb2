<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan – Admin PPDB</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --red:        #B71C1C;
            --red-deep:   #7F0000;
            --red-light:  #FFEBEE;
            --gold:       #FFD54F;
            --green:      #2E7D32;
            --green-light:#E8F5E9;
            --ink:        #1C1C2E;
            --ink-soft:   #5C5C7A;
            --line:       #EBEBF2;
            --bg:         #F4F4F9;
            --white:      #FFFFFF;
            --red-glow:   rgba(183,28,28,0.12);
            --sidebar-w:  260px;
            --radius:     14px;
        }

        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ══ SIDEBAR ══ */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--ink);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            overflow-y: auto;
        }
        .sidebar-header { background: var(--red); padding: 24px 20px 20px; position: relative; }
        .sidebar-brand  { display: flex; align-items: center; gap: 12px; margin-bottom: 4px; }
        .sidebar-logo {
            width: 44px; height: 44px;
            background: rgba(255,255,255,.18);
            border: 2px solid rgba(255,255,255,.28);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; overflow: hidden;
        }
        .sidebar-logo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .sidebar-school h3 { font-size: 13px; font-weight: 700; color: white; line-height: 1.35; }
        .sidebar-school p  { font-size: 10px; color: rgba(255,255,255,.62); margin-top: 2px; }
        .ta-pill {
            display: inline-flex; align-items: center; gap: 5px;
            background: rgba(255,255,255,.13); border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px; padding: 4px 10px;
            font-size: 10px; color: rgba(255,255,255,.85); font-weight: 600; margin-top: 10px;
        }
        .close-btn {
            display: none;
            position: absolute; top: 16px; right: 16px;
            width: 28px; height: 28px;
            background: rgba(255,255,255,.15); border: none;
            border-radius: 7px; color: white; font-size: 14px;
            cursor: pointer; align-items: center; justify-content: center;
        }

        .sidebar-nav { flex: 1; padding: 16px 12px; }
        .nav-section-label {
            font-size: 9px; font-weight: 700; color: rgba(255,255,255,.3);
            letter-spacing: 1.4px; text-transform: uppercase; padding: 10px 10px 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            color: rgba(255,255,255,.65); text-decoration: none;
            padding: 10px 12px; border-radius: 10px;
            font-size: 13px; font-weight: 500;
            transition: all .18s; margin-bottom: 2px; position: relative;
        }
        .nav-link:hover { background: rgba(255,255,255,.07); color: rgba(255,255,255,.9); }
        .nav-link.active { background: var(--red); color: white; font-weight: 600; }
        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 50%;
            transform: translateY(-50%); width: 3px; height: 20px;
            background: var(--gold); border-radius: 0 3px 3px 0;
        }
        .nav-icon {
            width: 32px; height: 32px; background: rgba(255,255,255,.07);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            font-size: 15px; flex-shrink: 0; transition: background .18s;
        }
        .nav-link.active .nav-icon { background: rgba(255,255,255,.18); }
        .nav-link:hover   .nav-icon { background: rgba(255,255,255,.1); }
        .sidebar-divider { height: 1px; background: rgba(255,255,255,.07); margin: 8px 12px; }

        .sidebar-logout { padding: 0 12px 8px; }
        .sidebar-logout form button {
            display: flex; align-items: center; gap: 11px;
            width: 100%; color: rgba(255,255,255,.65);
            background: none; border: none;
            padding: 10px 12px; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500;
            cursor: pointer; transition: all .18s; text-align: left;
        }
        .sidebar-logout form button:hover { background: rgba(255,255,255,.07); color: white; }

        .sidebar-footer { padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.07); }
        .user-row { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--red); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 14px; flex-shrink: 0;
        }
        .user-info small { display: block; font-size: 10px; color: rgba(255,255,255,.38); }
        .user-info span  { font-size: 13px; color: rgba(255,255,255,.85); font-weight: 600; }

        /* ══ PAGE WRAPPER ══ */
        .page-wrapper {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ══ TOPBAR ══ */
        .topbar {
            height: 56px;
            background: rgba(244,244,249,.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
            padding: 0 40px;
            display: flex; align-items: center; gap: 12px;
            position: sticky; top: 0; z-index: 50;
        }
        .menu-btn {
            display: none; width: 36px; height: 36px;
            border: 1px solid var(--line); background: var(--white);
            border-radius: 8px; cursor: pointer;
            align-items: center; justify-content: center;
            font-size: 16px; color: var(--ink-soft);
        }
        .breadcrumb { display: flex; align-items: center; gap: 6px; font-size: 13px; }
        .breadcrumb a { color: var(--ink-soft); text-decoration: none; }
        .breadcrumb a:hover { color: var(--red); }
        .breadcrumb .sep { color: var(--line); font-size: 16px; }
        .breadcrumb strong { color: var(--red); font-weight: 700; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 8px; }
        .chip {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 13px; border-radius: 20px; font-size: 11.5px; font-weight: 600;
        }
        .chip-dark { background: var(--ink); color: #fff; }
        .chip-red  { background: var(--red-light); color: var(--red); border: 1px solid rgba(183,28,28,.18); }

        /* ══ OVERLAY ══ */
        .overlay { position: fixed; inset: 0; background: rgba(0,0,0,.45); display: none; z-index: 199; }
        .overlay.on { display: block; }

        /* ══ MAIN ══ */
        .main { flex: 1; padding: 40px 52px 80px; }

        /* ══ FLASH ══ */
        .flash {
            display: flex; align-items: center; gap: 10px;
            padding: 14px 20px; border-radius: var(--radius);
            font-size: 14px; font-weight: 500; margin-bottom: 28px;
            background: var(--green-light); border: 1px solid #A5D6A7; color: var(--green);
            transition: opacity .4s;
        }
        .flash.hidden { opacity: 0; pointer-events: none; }

        /* ══ TOAST ══ */
        .toast {
            position: fixed; bottom: 28px; right: 28px; z-index: 999;
            display: flex; align-items: center; gap: 10px;
            background: var(--ink); color: #fff;
            padding: 14px 22px; border-radius: 12px;
            font-size: 14px; font-weight: 500;
            box-shadow: 0 8px 32px rgba(0,0,0,.25);
            transform: translateY(80px); opacity: 0;
            transition: all .3s cubic-bezier(.34,1.56,.64,1);
            pointer-events: none;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast.success { border-left: 4px solid var(--green); }
        .toast.error   { border-left: 4px solid var(--red); }

        /* ══ HERO ══ */
        .page-hero {
            background: var(--ink);
            border-radius: 20px; padding: 36px 44px; margin-bottom: 32px;
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
        }
        .hero-tag {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.12);
            border-radius: 20px; padding: 5px 14px;
            font-size: 12px; font-weight: 600; color: rgba(255,255,255,.8); margin-bottom: 14px;
        }
        .hero-body h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px; color: #fff; line-height: 1.2; margin-bottom: 8px;
        }
        .hero-body p { color: rgba(255,255,255,.5); font-size: 14px; }
        .hero-icon {
            width: 80px; height: 80px; border-radius: 22px;
            background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.12);
            display: flex; align-items: center; justify-content: center;
            font-size: 36px; flex-shrink: 0;
        }

        /* ══ SETTING CARD ══ */
        .setting-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 24px;
            transition: box-shadow .2s;
        }
        .setting-card:hover { box-shadow: 0 6px 28px rgba(28,28,46,.08); }
        .setting-card-header {
            padding: 22px 32px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; gap: 16px;
        }
        .setting-icon {
            width: 48px; height: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .setting-icon.red { background: var(--red-light); }
        .setting-card-header h4 { font-size: 17px; font-weight: 700; color: var(--ink); }
        .setting-card-header p  { font-size: 13px; color: var(--ink-soft); margin-top: 3px; }
        .setting-card-body { padding: 8px 32px 24px; }

        /* ══ TOGGLE ROW ══ */
        .toggle-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 20px 0; border-bottom: 1px solid var(--line); gap: 24px;
        }
        .toggle-row:last-child { border-bottom: none; padding-bottom: 0; }
        .toggle-row:first-child { padding-top: 20px; }
        .toggle-info h5 { font-size: 15px; font-weight: 700; color: var(--ink); margin-bottom: 5px; }
        .toggle-info p  { font-size: 13px; color: var(--ink-soft); line-height: 1.5; }
        .toggle-switch { position: relative; width: 52px; height: 28px; flex-shrink: 0; }
        .toggle-switch input[type="checkbox"] { opacity: 0; width: 0; height: 0; }
        .toggle-slider {
            position: absolute; inset: 0;
            background: #DDE1EA; border-radius: 99px;
            cursor: pointer; transition: .3s;
        }
        .toggle-slider::before {
            content: ''; position: absolute;
            width: 22px; height: 22px;
            left: 3px; bottom: 3px;
            background: #fff; border-radius: 50%;
            transition: .3s; box-shadow: 0 1px 5px rgba(0,0,0,.2);
        }
        .toggle-switch input[type="checkbox"]:checked + .toggle-slider { background: var(--green); }
        .toggle-switch input[type="checkbox"]:checked + .toggle-slider::before { transform: translateX(24px); }
        .toggle-switch.saving .toggle-slider { opacity: .6; cursor: wait; }

        /* ══ SUBMIT ══ */
        .submit-area {
            background: var(--white); border: 1px solid var(--line);
            border-radius: 18px; padding: 28px 32px;
            display: flex; align-items: center; justify-content: space-between; gap: 24px;
            margin-top: 4px;
        }
        .submit-info { font-size: 14px; color: var(--ink-soft); line-height: 1.7; }
        .submit-info strong { color: var(--ink); font-size: 15px; display: block; margin-bottom: 3px; }
        .btn-save {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--red); color: #fff; border: none;
            padding: 14px 32px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 700;
            cursor: pointer; transition: all .2s; white-space: nowrap;
        }
        .btn-save:hover { background: var(--red-deep); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(183,28,28,.35); }

        /* ══ RESPONSIVE TABLET ══ */
        @media (max-width: 1100px) {
            .main { padding: 32px 36px 64px; }
        }

        /* ══ RESPONSIVE MOBILE ══ */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); transition: transform .3s ease; }
            .sidebar.on { transform: translateX(0); }
            .close-btn { display: flex; }
            .menu-btn  { display: flex; }
            .page-wrapper { margin-left: 0; }
            .topbar { padding: 0 16px; height: 52px; background: var(--red); border-bottom: none; }
            .menu-btn { background: rgba(255,255,255,.15); border-color: rgba(255,255,255,.25); color: white; }
            .breadcrumb a      { color: rgba(255,255,255,.7); }
            .breadcrumb strong { color: white; font-size: 14px; }
            .breadcrumb .sep   { color: rgba(255,255,255,.3); }
            .chip-dark { background: rgba(255,255,255,.15); color: white; }
            .chip-red  { background: rgba(255,255,255,.1); color: rgba(255,255,255,.85); border-color: rgba(255,255,255,.2); }
            .main { padding: 20px 16px 64px; }
            .page-hero { flex-direction: column; padding: 26px 22px; }
            .hero-icon { display: none; }
            .hero-body h1 { font-size: 24px; }
            .setting-card-header { padding: 16px 20px; }
            .setting-card-body   { padding: 4px 20px 18px; }
            .toggle-row          { padding: 16px 0; }
            .submit-area { flex-direction: column; align-items: stretch; padding: 20px; }
            .btn-save { justify-content: center; }
            .toast { bottom: 16px; right: 16px; left: 16px; }
        }

        @media (max-width: 480px) {
            .hero-body h1 { font-size: 22px; }
            .setting-card-header h4 { font-size: 15px; }
        }
    </style>
</head>
<body>

<!-- ══ TOAST NOTIFICATION ══ -->
<div class="toast" id="toast"></div>

<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

<!-- ══ SIDEBAR ══ -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <button class="close-btn" onclick="closeSidebar()">✕</button>
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo"
                     onerror="this.style.display='none';this.parentElement.innerHTML='🏫';">
            </div>
            <div class="sidebar-school">
                <h3>SDN 177047 SILANGIT</h3>
                <p>Panel Manajemen PPDB</p>
            </div>
        </div>
        <div class="ta-pill">📅 Tahun Ajaran 2026/2027</div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-label">Manajemen</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <span class="nav-icon">📊</span> Dashboard
        </a>
        <a href="{{ route('admin.pendaftar') }}" class="nav-link">
            <span class="nav-icon">👥</span> Data Pendaftar
        </a>
        <a href="{{ route('admin.verifikasi') }}" class="nav-link">
            <span class="nav-icon">✅</span> Verifikasi Berkas
        </a>
        <a href="{{ route('admin.pengumuman') }}" class="nav-link">
            <span class="nav-icon">📢</span> Pengumuman
        </a>
        <div class="sidebar-divider"></div>
        <div class="nav-section-label">Laporan</div>
        <a href="{{ route('admin.export') }}" class="nav-link">
            <span class="nav-icon">📥</span> Export Data
        </a>
        <a href="{{ route('admin.pengaturan') }}" class="nav-link active">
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
        <div class="user-row">
            <div class="user-avatar">A</div>
            <div class="user-info">
                <small>Masuk sebagai</small>
                <span>Administrator</span>
            </div>
        </div>
    </div>
</nav>

<!-- ══ PAGE WRAPPER ══ -->
<div class="page-wrapper">

    <header class="topbar">
        <button class="menu-btn" onclick="openSidebar()">☰</button>
        <nav class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <span class="sep">›</span>
            <strong>Pengaturan</strong>
        </nav>
        <div class="topbar-right">
            <span class="chip chip-dark">👤 Admin</span>
            <span class="chip chip-red">● 2026/2027</span>
        </div>
    </header>

    <main class="main">

        @if(session('success'))
        <div class="flash" id="flash-msg">✅ {{ session('success') }}</div>
        @endif

        <!-- HERO -->
        <div class="page-hero">
            <div class="hero-body">
                <div class="hero-tag">⚙️ Pengaturan Sistem</div>
                <h1>Konfigurasi PPDB</h1>
                <p>Atur status penerimaan peserta didik baru SDN 177047 Silangit</p>
            </div>
            <div class="hero-icon">⚙️</div>
        </div>

        <form method="POST" action="{{ route('admin.pengaturan.update') }}" id="form-pengaturan">
            @csrf

            <!-- STATUS PENDAFTARAN -->
            <div class="setting-card">
                <div class="setting-card-header">
                    <div class="setting-icon red">🚦</div>
                    <div>
                        <h4>Status Pendaftaran</h4>
                        <p>Buka atau tutup akses sistem PPDB untuk calon siswa</p>
                    </div>
                </div>
                <div class="setting-card-body">

                    {{-- PPDB Aktif --}}
                    <div class="toggle-row">
                        <div class="toggle-info">
                            <h5>Pendaftaran Aktif</h5>
                            <p>Jika dimatikan, calon siswa tidak dapat mengisi form pendaftaran</p>
                        </div>
                        <label class="toggle-switch" id="switch-ppdb">
                            <input type="hidden" name="ppdb_aktif" value="0">
                            <input type="checkbox" name="ppdb_aktif" value="1"
                                   {{ $pengaturan->ppdb_aktif ? 'checked' : '' }}
                                   data-key="ppdb_aktif">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    {{-- Upload Aktif --}}
                    <div class="toggle-row">
                        <div class="toggle-info">
                            <h5>Upload Berkas Aktif</h5>
                            <p>Jika dimatikan, calon siswa tidak dapat mengunggah dokumen persyaratan</p>
                        </div>
                        <label class="toggle-switch" id="switch-upload">
                            <input type="hidden" name="upload_aktif" value="0">
                            <input type="checkbox" name="upload_aktif" value="1"
                                   {{ $pengaturan->upload_aktif ? 'checked' : '' }}
                                   data-key="upload_aktif">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                </div>
            </div>

            <!-- SUBMIT -->
            <div class="submit-area">
                <div class="submit-info">
                    <strong>Simpan semua perubahan pengaturan</strong>
                    Perubahan akan langsung berlaku setelah disimpan.
                </div>
                <button type="submit" class="btn-save">
                    💾 Simpan Pengaturan
                </button>
            </div>

        </form>
    </main>
</div>

<script>
    // ══ SIDEBAR ══
    function openSidebar() {
        document.getElementById('sidebar').classList.add('on');
        document.getElementById('overlay').classList.add('on');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('on');
        document.getElementById('overlay').classList.remove('on');
        document.body.style.overflow = '';
    }

    // ══ TOAST ══
    let toastTimer;
    function showToast(msg, type = 'success') {
        const toast = document.getElementById('toast');
        toast.textContent = (type === 'success' ? '✅ ' : '❌ ') + msg;
        toast.className = 'toast ' + type + ' show';
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // ══ AUTO-SAVE TOGGLE ══
    const csrfToken = document.querySelector('input[name="_token"]').value;
    const actionUrl = '{{ route('admin.pengaturan.update') }}';

    document.querySelectorAll('.toggle-switch input[type="checkbox"]').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            const switchLabel = this.closest('.toggle-switch');
            switchLabel.classList.add('saving');
            this.disabled = true;

            const ppdbEl   = document.querySelector('input[data-key="ppdb_aktif"]');
            const uploadEl = document.querySelector('input[data-key="upload_aktif"]');

            const params = new URLSearchParams();
            params.append('_token',       csrfToken);
            params.append('ppdb_aktif',   ppdbEl.checked  ? '1' : '0');
            params.append('upload_aktif', uploadEl.checked ? '1' : '0');

            fetch(actionUrl, {
                method: 'POST',
                headers: {
                    'Content-Type':     'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN':     csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: params.toString(),
            })
            .then(function (res) {
                if (res.ok) {
                    showToast('Pengaturan berhasil disimpan');
                } else {
                    throw new Error('Gagal');
                }
            })
            .catch(function () {
                showToast('Gagal menyimpan pengaturan', 'error');
                // Kembalikan toggle ke posisi semula jika gagal
                checkbox.checked = !checkbox.checked;
            })
            .finally(function () {
                switchLabel.classList.remove('saving');
                checkbox.disabled = false;
            });
        });
    });

    // ══ AUTO-HIDE FLASH ══
    const flash = document.getElementById('flash-msg');
    if (flash) {
        setTimeout(() => flash.classList.add('hidden'), 3000);
    }
</script>
</body>
</html>