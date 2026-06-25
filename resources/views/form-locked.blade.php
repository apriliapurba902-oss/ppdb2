{{-- resources/views/form-locked.blade.php --}}
{{-- Tampil saat siswa sudah pernah mengisi form pendaftaran --}}
{{-- Dipanggil dari FormPendaftaranController::index() saat $pendaftaran sudah ada --}}

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran – PPDB SDN 177047 Silangit</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:       #c0392b;
            --red-deep:  #96281b;
            --red-light: #f9e8e6;
            --red-glow:  rgba(192,57,43,0.15);
            --ink:       #1a1a2e;
            --ink-soft:  #4a4a6a;
            --line:      #e8e8f0;
            --bg:        #f7f7fb;
            --white:     #ffffff;
            --gold:      #d4a843;
            --green:     #276749;
            --green-light: #e9f7ef;
            --radius:    14px;
            --shadow:    0 4px 24px rgba(26,26,46,0.08);
            --shadow-lg: 0 12px 48px rgba(26,26,46,0.12);
            --sidebar-w: 280px;
        }

        html { scroll-behavior: smooth; }

        /* ─── BODY: Inter 14px/400 ─── */
        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 400;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            overflow-x: hidden;
            padding-left: var(--sidebar-w);
            transition: padding-left .35s cubic-bezier(.4,0,.2,1);
        }

        /* ─── OVERLAY ─── */
        .overlay { position:fixed;inset:0;background:rgba(26,26,46,.5);backdrop-filter:blur(4px);display:none;z-index:1999; }
        .overlay.active { display:block; }

        /* ─── SIDEBAR ─── */
        .sidebar { width:var(--sidebar-w);height:100vh;background:var(--ink);position:fixed;top:0;left:0;z-index:2000;transition:left .35s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column; }
        .sidebar.active { left:0; }
        .sidebar-header { background:var(--red);padding:28px 24px 24px;position:relative; }
        .sidebar-logo { width:52px;height:52px;background:white;border-radius:14px;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-weight:600;font-size:22px;color:var(--red);margin-bottom:14px;border:2px solid rgba(255,255,255,.25);overflow:hidden; }
        .sidebar-logo img { width:100%;height:100%;object-fit:cover;display:block; }
        .sidebar-header h3 { font-size:13px;font-weight:700;color:white;line-height:1.5; }
        .sidebar-header p  { font-size:11px;font-weight:400;color:rgba(255,255,255,.65);margin-top:4px; }
        .close-btn { position:absolute;top:20px;right:20px;width:32px;height:32px;background:rgba(255,255,255,.15);border:none;border-radius:8px;color:white;font-size:16px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s; }
        .close-btn:hover { background:rgba(255,255,255,.3); }
        .sidebar-nav { flex:1;padding:16px 12px;overflow-y:auto; }
        .nav-label { font-size:10px;font-weight:700;color:rgba(255,255,255,.35);letter-spacing:1.2px;text-transform:uppercase;padding:12px 12px 8px; }

        /* ─── NAV LINK: Inter 13px/500 ─── */
        .sidebar-nav a {
            display:flex;align-items:center;gap:12px;
            color:rgba(255,255,255,.7);
            text-decoration:none;
            padding:11px 14px;
            border-radius:10px;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            transition:all .2s;
            margin-bottom:2px;
        }
        .sidebar-nav a:hover,.sidebar-nav a.active { background:rgba(255,255,255,.08);color:white; }
        .sidebar-nav a.active { background:var(--red); }
        .nav-icon { width:32px;height:32px;background:rgba(255,255,255,.08);border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0; }
        .sidebar-nav a.active .nav-icon { background:rgba(255,255,255,.2); }
        .sidebar-logout { padding:0 12px 8px; }

        /* ─── LOGOUT BUTTON: juga nav link style ─── */
        .sidebar-logout form button {
            display:flex;align-items:center;gap:12px;width:100%;
            color:rgba(255,255,255,.7);background:none;border:none;
            padding:11px 14px;border-radius:10px;
            font-family:'Inter',sans-serif;
            font-size:13px;
            font-weight:500;
            cursor:pointer;transition:all .2s;text-align:left;
        }
        .sidebar-logout form button:hover { background:rgba(255,255,255,.08);color:white; }
        .sidebar-footer { padding:16px 24px;border-top:1px solid rgba(255,255,255,.08); }
        .user-badge { display:flex;align-items:center;gap:12px; }
        .user-avatar { width:38px;height:38px;background:var(--red);border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:700;color:white;font-size:15px; }
        .user-info small { display:block;font-size:11px;font-weight:400;color:rgba(255,255,255,.45); }
        .user-info span  { font-size:13px;color:rgba(255,255,255,.85);font-weight:600; }

        /* ─── TOPBAR ─── */
        .topbar { position:sticky;top:0;background:rgba(247,247,251,.92);backdrop-filter:blur(12px);border-bottom:1px solid var(--line);z-index:100;padding:0 32px;height:64px;display:flex;align-items:center;gap:12px; }
        .menu-btn { width:40px;height:40px;border:1px solid var(--line);background:white;border-radius:10px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:var(--shadow);transition:all .2s;flex-shrink:0; }
        .menu-btn:hover { border-color:var(--red);color:var(--red); }
        /* Sembunyikan tombol menu di desktop karena sidebar selalu tampil */
        .menu-btn { display:none; }
        .back-btn { display:inline-flex;align-items:center;gap:7px;background:white;color:var(--ink-soft);border:1.5px solid var(--line);padding:8px 16px;border-radius:10px;font-family:'Inter',sans-serif;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;transition:all .2s;box-shadow:var(--shadow);flex-shrink:0; }
        .back-btn:hover { border-color:var(--red);color:var(--red); }
        .breadcrumb-nav { display:flex;align-items:center;gap:8px;font-size:13px;font-weight:500; }
        .breadcrumb-nav a { color:var(--ink-soft);text-decoration:none; }
        .breadcrumb-nav a:hover { color:var(--red); }
        .breadcrumb-nav span { color:var(--red);font-weight:700; }
        .breadcrumb-sep { color:var(--line); }
        .topbar-right { margin-left:auto;display:flex;align-items:center;gap:10px; }

        /* ─── BADGE / PILL: Inter 11px/700 ─── */
        .badge-status {
            background:var(--red-light);
            color:var(--red);
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 700;
            padding:5px 12px;
            border-radius:20px;
            border:1px solid rgba(192,57,43,.2);
        }

        /* ─── MAIN ─── */
        .main { width:100%;max-width:1400px;margin:0 auto;padding:32px 40px 64px; }

        /* ─── HERO ─── */
        .page-hero { background:linear-gradient(135deg,var(--red) 0%,var(--red-deep) 100%);border-radius:20px;padding:36px 44px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;gap:24px;overflow:hidden;position:relative;animation:fadeUp .4s ease both; }
        .page-hero::before { content:'';position:absolute;top:-60px;right:-60px;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.05);pointer-events:none; }
        .page-hero::after  { content:'';position:absolute;bottom:-80px;right:80px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.04);pointer-events:none; }

        /* ─── HERO H1: Playfair Display 28px/600 ─── */
        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            font-size: 28px;
            color: white;
            line-height: 1.2;
            margin-bottom: 8px;
        }

        /* ─── HERO SUBTEXT: Inter 14px/400 ─── */
        .hero-text p {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: rgba(255,255,255,.75);
        }

        .hero-steps { display:flex;align-items:center;flex-shrink:0; }
        .step { display:flex;flex-direction:column;align-items:center;gap:6px; }
        .step-circle { width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,.2);border:2px solid rgba(255,255,255,.4);display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;color:white; }
        .step.done   .step-circle { background:var(--gold);border-color:var(--gold); }
        .step.active .step-circle { background:white;color:var(--red);border-color:white; }

        /* ─── STEP LABEL: Inter 10px/600 (badge range) ─── */
        .step-label {
            font-family: 'Inter', sans-serif;
            font-size: 10px;
            font-weight: 600;
            color: rgba(255,255,255,.7);
            white-space: nowrap;
        }
        .step.done  .step-label { color:rgba(255,255,255,.9);font-weight:600; }
        .step.active .step-label { color:white;font-weight:700; }
        .step-line { width:48px;height:2px;background:rgba(255,255,255,.25);margin-bottom:22px; }
        .step-line.done { background:var(--gold); }

        /* ─── FORM CARD ─── */
        .form-card { background:white;border-radius:20px;box-shadow:var(--shadow);overflow:hidden;margin-bottom:22px;animation:fadeUp .4s ease both; }
        .form-card:nth-child(2){animation-delay:.05s} .form-card:nth-child(3){animation-delay:.1s}
        .form-card-header { padding:20px 28px;border-bottom:1px solid var(--line);display:flex;align-items:center;gap:14px; }
        .header-icon { width:44px;height:44px;background:var(--red-light);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0; }

        /* ─── CARD HEADER H4: Inter 15px/700 ─── */
        .form-card-header h4 {
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
        }

        /* ─── CARD HEADER P (hint kecil): Inter 11px/400 ─── */
        .form-card-header p {
            font-family: 'Inter', sans-serif;
            font-size: 11px;
            font-weight: 400;
            color: var(--ink-soft);
            margin-top: 2px;
        }

        .form-card-body { padding:28px 32px; }

        /* ─── LOCKED BODY ─── */
        .locked-body { padding:48px 32px;text-align:center; }

        .lock-icon-wrap {
            width:96px;height:96px;
            background:var(--red-light);
            border-radius:28px;
            display:flex;align-items:center;justify-content:center;
            margin:0 auto 28px;
            border:2px solid rgba(192,57,43,.15);
            animation:lockPulse 3s ease-in-out infinite;
        }
        @keyframes lockPulse {
            0%,100% { box-shadow:0 0 0 0 rgba(192,57,43,.15); }
            50%      { box-shadow:0 0 0 14px rgba(192,57,43,0); }
        }

        /* ─── LOCKED H3: Playfair Display (heading), turunan dari hero heading style ─── */
        .locked-body h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            font-size: 24px;
            color: var(--ink);
            margin-bottom: 10px;
        }

        /* ─── LOCKED SUB: Inter 14px/400 (body) ─── */
        .locked-body .sub {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: var(--ink-soft);
            line-height: 1.7;
            max-width: 500px;
            margin: 0 auto 32px;
        }

        /* Checklist */
        .check-list { display:flex;flex-direction:column;gap:10px;max-width:440px;margin:0 auto 36px;text-align:left; }
        .check-item { display:flex;align-items:center;gap:14px;background:var(--green-light);border:1.5px solid #9ae6b4;border-radius:12px;padding:12px 16px; }
        .check-dot { width:28px;height:28px;border-radius:50%;background:var(--green);flex-shrink:0;display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700; }

        /* ─── CHECK ITEM SPAN: Inter 13px/600 (label field style) ─── */
        .check-item span {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: var(--green);
        }

        /* ─── RINGKASAN DATA ─── */
        .info-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:20px 32px; }

        /* ─── INFO LABEL: Inter 13px/600 (label field) ─── */
        .info-item label {
            display: block;
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink-soft);
            letter-spacing: .8px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        /* ─── INFO VALUE: Inter 14px/400 (body) ─── */
        .info-item span {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: var(--ink);
        }

        /* ─── BUTTONS ─── */
        /* ─── BTN SUBMIT: Inter 14px/700 ─── */
        .btn-submit {
            display:inline-flex;align-items:center;gap:10px;
            background:var(--red);color:white;border:none;
            padding:14px 28px;border-radius:var(--radius);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor:pointer;transition:all .25s;
            text-decoration:none;white-space:nowrap;
        }
        .btn-submit:hover { background:var(--red-deep);color:white;transform:translateY(-2px);box-shadow:0 8px 24px rgba(192,57,43,.35); }

        /* ─── BTN OUTLINE: Inter 14px/700 ─── */
        .btn-outline {
            display:inline-flex;align-items:center;gap:10px;
            background:white;color:var(--ink);border:1.5px solid var(--line);
            padding:13px 22px;border-radius:var(--radius);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor:pointer;transition:all .25s;
            text-decoration:none;
        }
        .btn-outline:hover { border-color:var(--red);color:var(--red); }

        /* ─── NOTICE: Inter 12px/500 (hint/error kecil range) ─── */
        .notice {
            display:flex;align-items:flex-start;gap:10px;
            background:#fdf6e3;border:1.5px solid #f6e05e;
            border-radius:12px;padding:14px 18px;
            font-family: 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 500;
            color:#92620a;
            max-width:500px;margin:28px auto 0;
            text-align:left;line-height:1.6;
        }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 968px) {
            body { padding-left:0; }
            .sidebar { left:-280px; }
            .sidebar.active { left:0; }
            .menu-btn { display:flex; }
        }

        @media (max-width: 768px) {
            .topbar { padding:0 16px;height:56px; }
            .main   { padding:18px 16px 48px; }
            .breadcrumb-nav { display:none; }
            .page-hero { padding:24px 22px;flex-direction:column;align-items:flex-start;gap:18px; }
            /* ─── HERO H1 MOBILE: 20px ─── */
            .hero-text h1 { font-size: 20px; }
            .hero-steps { align-self:center; }
            .locked-body { padding:32px 20px; }
            .info-grid { grid-template-columns:1fr 1fr;gap:14px 20px; }
        }
        @media (max-width: 480px) {
            .hero-steps { display:none; }
            .info-grid { grid-template-columns:1fr; }
            .back-btn-text { display:none; }
        }
    </style>
</head>
<body>

@php
    $namaDepan = ucwords(strtolower(explode(' ', trim(auth()->user()->name))[0]));
@endphp

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <button class="close-btn" onclick="toggleSidebar()">✕</button>
        <div class="sidebar-logo">
            <img
                src="{{ asset('images/logo_sd.jpg') }}"
                alt="Logo SDN 177047"
                onerror="this.style.display='none'; this.parentElement.innerHTML='🏫';"
            >
        </div>
        <h3>SDN 177047 SILANGIT</h3>
        <p>Sistem PPDB Online</p>
    </div>
    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}"><span class="nav-icon">🏠</span> Dashboard</a>
        <a href="{{ route('form.pendaftaran') }}" class="active"><span class="nav-icon">📋</span> Form Pendaftaran</a>
        <a href="{{ route('upload.berkas') }}"><span class="nav-icon">📁</span> Upload Berkas</a>
        <a href="{{ route('status.pendaftaran') }}"><span class="nav-icon">🔍</span> Status Pendaftaran</a>
        <a href="{{ route('pengumuman') }}"><span class="nav-icon">📢</span> Pengumuman</a>
    </div>
    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><span class="nav-icon">🚪</span> Logout</button>
        </form>
    </div>
    <div class="sidebar-footer">
        <div class="user-badge">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}</div>
            <div class="user-info">
                <small>Masuk sebagai</small>
                <span>{{ $namaDepan }}</span>
            </div>
        </div>
    </div>
</nav>

<!-- TOPBAR -->
<header class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">☰</button>
    <a href="{{ route('dashboard') }}" class="back-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
        <span class="back-btn-text">Dashboard</span>
    </a>
    <nav class="breadcrumb-nav">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span class="breadcrumb-sep">›</span>
        <span>Form Pendaftaran</span>
    </nav>
    <div class="topbar-right">
        <span class="badge-status">● 2026/2027</span>
    </div>
</header>

<main class="main">

    <!-- HERO — step 1 = done, step 2 = active (lanjut ke upload) -->
    <div class="page-hero">
        <div class="hero-text">
            <h1>Formulir Pendaftaran PPDB</h1>
            <p>Isi data dengan lengkap dan benar sesuai dokumen resmi yang dimiliki.</p>
        </div>
        <div class="hero-steps">
            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Data Siswa</div>
            </div>
            <div class="step-line done"></div>
            <div class="step active">
                <div class="step-circle">2</div>
                <div class="step-label">Upload Berkas</div>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-circle">3</div>
                <div class="step-label">Konfirmasi</div>
            </div>
        </div>
    </div>

    <!-- CARD LOCKED UTAMA -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">📋</div>
            <div>
                <h4>Form Pendaftaran</h4>
                <p>Status pengisian formulir calon peserta didik</p>
            </div>
        </div>

        <div class="locked-body">
            <!-- Ikon kunci -->
            <div class="lock-icon-wrap">
                <svg width="44" height="44" viewBox="0 0 48 48" fill="none">
                    <rect x="8" y="20" width="32" height="24" rx="6" fill="#c0392b" opacity=".12"/>
                    <rect x="8" y="20" width="32" height="24" rx="6" stroke="#c0392b" stroke-width="2.5"/>
                    <path d="M16 20v-5a8 8 0 0 1 16 0v5" stroke="#c0392b" stroke-width="2.5" stroke-linecap="round"/>
                    <circle cx="24" cy="32" r="3" fill="#c0392b"/>
                    <line x1="24" y1="35" x2="24" y2="39" stroke="#c0392b" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </div>

            <h3>Formulir Sudah Terisi</h3>
            <p class="sub">
                Anda sudah berhasil mengisi dan mengirimkan formulir pendaftaran.
                Data tidak dapat diubah kembali melalui sistem.
                Lanjutkan ke langkah berikutnya yaitu upload berkas persyaratan.
            </p>

            <div class="check-list">
                <div class="check-item">
                    <div class="check-dot">✓</div>
                    <span>Data diri calon siswa telah dikirim</span>
                </div>
                <div class="check-item">
                    <div class="check-dot">✓</div>
                    <span>NIK dan tanggal lahir telah tercatat</span>
                </div>
                <div class="check-item">
                    <div class="check-dot">✓</div>
                    <span>Data orang tua/wali telah tersimpan</span>
                </div>
            </div>

            <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
                <a href="{{ route('upload.berkas') }}" class="btn-submit">
                    📁 Lanjut Upload Berkas
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
                <a href="{{ route('status.pendaftaran') }}" class="btn-outline">
                    🔍 Lihat Status
                </a>
            </div>

            <div class="notice">
                <span style="font-size:16px;flex-shrink:0;">💬</span>
                Perlu koreksi data? Silakan hubungi panitia PPDB sekolah secara langsung untuk membantu mengubah data Anda.
            </div>
        </div>
    </div>

    <!-- RINGKASAN DATA -->
    <div class="form-card">
        <div class="form-card-header">
            <div class="header-icon">👤</div>
            <div>
                <h4>Ringkasan Data yang Telah Dikirim</h4>
                <p>Data yang sudah tersimpan dalam sistem PPDB</p>
            </div>
        </div>
        <div class="form-card-body">
            <div class="info-grid">
                <div class="info-item">
                    <label>Nama Lengkap</label>
                    <span>{{ $pendaftaran->nama_lengkap }}</span>
                </div>
                <div class="info-item">
                    <label>NIK</label>
                    <span>{{ $pendaftaran->nik }}</span>
                </div>
                <div class="info-item">
                    <label>Tempat, Tgl. Lahir</label>
                    <span>{{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <label>Jenis Kelamin</label>
                    <span>{{ $pendaftaran->jenis_kelamin }}</span>
                </div>
                <div class="info-item">
                    <label>Agama</label>
                    <span>{{ $pendaftaran->agama ?? '—' }}</span>
                </div>
                <div class="info-item">
                    <label>Alamat</label>
                    <span>{{ $pendaftaran->alamat ?: '—' }}</span>
                </div>
                <div class="info-item">
                    <label>Nama Ayah</label>
                    <span>{{ $pendaftaran->nama_ayah ?? '—' }}</span>
                </div>
                <div class="info-item">
                    <label>Nama Ibu</label>
                    <span>{{ $pendaftaran->nama_ibu ?? '—' }}</span>
                </div>
                <div class="info-item">
                    <label>No. HP Orang Tua</label>
                    <span>{{ $pendaftaran->no_hp ?: '—' }}</span>
                </div>
            </div>

            <div style="margin-top:28px;display:flex;gap:14px;flex-wrap:wrap;align-items:center;">
                <a href="/cetak/{{ $pendaftaran->id }}" target="_blank" class="btn-submit">
                    🖨️ Cetak Bukti Pendaftaran
                </a>
                <div style="display:flex;align-items:center;gap:8px;background:#fdf6e3;border:1.5px solid #f6e05e;border-radius:12px;padding:10px 16px;font-family:'Inter',sans-serif;font-size:12px;font-weight:500;color:#92620a;line-height:1.5;">
                    💬 Perlu ubah data? Hubungi panitia PPDB sekolah
                </div>
            </div>
        </div>
    </div>

</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }
</script>
</body>
</html>