<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PPDB – SDN 177047 Silangit</title>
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
            --red-glow:   rgba(183,28,28,0.12);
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

        /* KUNCI PERBAIKAN: sidebar-nav flex dengan overflow scroll */
        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
            /* Pastikan tidak memotong footer */
            min-height: 0;
        }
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

        /* KUNCI PERBAIKAN: sidebar-footer tidak boleh flex-shrink */
        .sidebar-footer {
            padding: 14px 16px;
            border-top: 1px solid rgba(255,255,255,0.07);
            flex-shrink: 0;
            /* Selalu terlihat di bagian bawah */
            background: var(--ink);
        }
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

        .alert { padding: 12px 16px; border-radius: var(--radius); font-size: 14px; font-weight: 500; margin-bottom: 18px; border: 1.5px solid; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--green-light); color: var(--green); border-color: #A5D6A7; }
        .alert-info    { background: var(--gold-light);  color: var(--gold-text); border-color: #FFE082; }
        .alert-error   { background: var(--red-light);   color: var(--red);  border-color: #EF9A9A; }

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
        .step.active .step-label  { color: white; font-weight: 700; }
        .step-line { width: 44px; height: 2px; background: rgba(255,255,255,0.2); margin-bottom: 20px; }
        .step-line.done { background: var(--gold); }

        /* Stats */
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
        .stat-card {
            background: white; border-radius: 16px; padding: 18px 20px; box-shadow: var(--shadow);
            display: flex; align-items: center; gap: 14px;
            border-left: 4px solid transparent; transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .stat-card:nth-child(1) { border-color: var(--red); }
        .stat-card:nth-child(2) { border-color: var(--gold-text); }
        .stat-card:nth-child(3) { border-color: var(--green); }
        .stat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 21px; flex-shrink: 0; }
        .stat-icon.red   { background: var(--red-light); }
        .stat-icon.gold  { background: var(--gold-light); }
        .stat-icon.green { background: var(--green-light); }
        .stat-label { font-size: 10px; font-weight: 700; color: var(--ink-soft); letter-spacing: .5px; text-transform: uppercase; margin-bottom: 4px; }
        .stat-value { font-size: 15px; font-weight: 800; color: var(--ink); }

        /* Form Card */
        .form-card { background: white; border-radius: 18px; box-shadow: var(--shadow); overflow: hidden; margin-bottom: 20px; }
        .form-card-header { padding: 16px 24px; border-bottom: 1px solid var(--line); display: flex; align-items: center; gap: 13px; }
        .header-icon { width: 40px; height: 40px; background: var(--red-light); border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 19px; flex-shrink: 0; }
        .form-card-header h4 { font-size: 15px; font-weight: 700; color: var(--ink); }
        .form-card-header p  { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }
        .form-card-body { padding: 24px 28px; }

        /* Status pill */
        .status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 30px; font-size: 13px; font-weight: 700; }
        .status-pill.pending  { background: var(--gold-light); color: var(--gold-text); border: 1.5px solid #FFE082; }
        .status-pill.verified { background: var(--green-light); color: var(--green); border: 1.5px solid #A5D6A7; }
        .status-pill.accepted { background: var(--green-light); color: var(--green); border: 1.5px solid #A5D6A7; }
        .status-pill.rejected { background: var(--red-light); color: var(--red); border: 1.5px solid #EF9A9A; }
        .status-pill.reserve  { background: #e0f2fe; color: #0369a1; border: 1.5px solid #7dd3fc; }

        .status-body { padding: 24px 28px; display: flex; align-items: center; justify-content: space-between; gap: 24px; flex-wrap: wrap; }
        .status-desc h3 { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--ink); margin: 11px 0 8px; }
        .status-desc p  { font-size: 14px; color: var(--ink-soft); line-height: 1.7; max-width: 500px; }

        .keterangan-box { margin-top: 12px; border-radius: 10px; padding: 11px 14px; font-size: 13px; line-height: 1.6; max-width: 500px; }
        .keterangan-box.rejected { background: var(--red-light); border: 1.5px solid #EF9A9A; color: var(--red); }
        .keterangan-box.reserve  { background: #e0f2fe; border: 1.5px solid #7dd3fc; color: #0369a1; }

        /* Timeline */
        .status-timeline { display: flex; align-items: center; flex-shrink: 0; }
        .tl-step { display: flex; flex-direction: column; align-items: center; gap: 5px; }
        .tl-circle { width: 40px; height: 40px; border-radius: 50%; background: var(--line); border: 2px solid var(--line); display: flex; align-items: center; justify-content: center; font-size: 13px; color: var(--ink-soft); font-weight: 700; }
        .tl-circle.done   { background: var(--green); border-color: var(--green); color: white; }
        .tl-circle.active { background: var(--red); border-color: var(--red); color: white; }
        .tl-circle.gold   { background: var(--gold); border-color: var(--gold); color: var(--red-deep); }
        .tl-circle.blue   { background: var(--blue); border-color: var(--blue); color: white; }
        .tl-label { font-size: 10px; color: var(--ink-soft); font-weight: 600; white-space: nowrap; }
        .tl-label.active { color: var(--red); font-weight: 700; }
        .tl-line { width: 48px; height: 2px; background: var(--line); margin-bottom: 22px; }
        .tl-line.done { background: var(--green); }

        /* Info grid */
        .info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px 24px; }
        .info-item label { display: block; font-size: 10px; font-weight: 700; color: var(--ink-soft); letter-spacing: .8px; text-transform: uppercase; margin-bottom: 4px; }
        .info-item span  { font-size: 14px; font-weight: 600; color: var(--ink); }

        /* Empty state */
        .empty-state { text-align: center; padding: 48px 24px; }
        .empty-icon { width: 68px; height: 68px; background: var(--red-light); border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 30px; margin: 0 auto 16px; }
        .empty-state h4 { font-family: 'Playfair Display', serif; font-size: 22px; color: var(--ink); margin-bottom: 9px; }
        .empty-state p  { font-size: 14px; color: var(--ink-soft); margin-bottom: 22px; max-width: 360px; margin-left: auto; margin-right: auto; line-height: 1.7; }

        /* Buttons */
        .btn-submit {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--red); color: white; border: none;
            padding: 12px 26px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .2s; text-decoration: none; white-space: nowrap;
        }
        .btn-submit:hover { background: var(--red-deep); color: white; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(183,28,28,0.35); }

        .btn-accepted {
            display: inline-flex; align-items: center; gap: 10px;
            background: #2E7D32; color: white; border: none;
            padding: 12px 26px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .2s; text-decoration: none; white-space: nowrap;
        }
        .btn-accepted:hover { background: #1B5E20; color: white; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(27,94,32,0.35); }

        .btn-outline {
            display: inline-flex; align-items: center; gap: 10px;
            background: white; color: var(--ink); border: 1.5px solid var(--line);
            padding: 11px 20px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600;
            cursor: pointer; transition: all .2s; text-decoration: none;
        }
        .btn-outline:hover { border-color: var(--red); color: var(--red); }

        .notice-box { display: flex; align-items: center; gap: 9px; background: var(--gold-light); border: 1.5px solid #FFE082; border-radius: 12px; padding: 11px 15px; font-size: 12px; color: var(--gold-text); font-weight: 500; line-height: 1.5; }

        /* ── BOTTOM NAV ── */
        .bottom-nav { display: none; }

        /* ── MOBILE LOGOUT (tombol logout khusus mobile di bawah topbar) ── */
        .mobile-logout-bar { display: none; }

        @media (max-width: 1024px) {
            :root { --sidebar-w: 220px; }
            .main { padding: 22px 22px 80px; }
            .page-hero { padding: 26px 28px; }
            .hero-text h1 { font-size: 24px; }
            .info-grid { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            body { overflow-x: hidden; }

            /* Sidebar mobile: full height dengan scroll internal */
            .sidebar {
                transform: translateX(-100%);
                transition: transform .35s cubic-bezier(.4,0,.2,1);
                z-index: 1000;
                height: 100vh;
                /* flex column + overflow hidden agar footer selalu terlihat */
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }
            .sidebar.active { transform: translateX(0); }

            /* Nav bisa scroll, footer tetap di bawah */
            .sidebar-nav {
                flex: 1;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                /* Tambah padding bawah agar konten tidak tertutup footer */
                padding-bottom: 8px;
            }

            /* Footer sidebar selalu terlihat */
            .sidebar-footer {
                flex-shrink: 0;
                /* Tambah safe area untuk notch/home indicator */
                padding-bottom: calc(14px + env(safe-area-inset-bottom));
            }

            .close-btn { display: flex; }
            .menu-btn  { display: flex; }
            .page-wrapper { margin-left: 0; }
            .topbar { padding: 0 16px; height: 52px; background: var(--red); border-bottom: none; }
            .breadcrumb { color: rgba(255,255,255,0.85); }
            .breadcrumb strong { color: white; font-size: 14px; }
            .topbar-right .ta-badge-top { background: rgba(255,255,255,0.15); color: white; border-color: rgba(255,255,255,0.2); font-size: 10px; }
            .main { padding: 16px 14px 100px; }
            .page-hero { padding: 20px 18px; flex-direction: column; align-items: flex-start; gap: 16px; border-radius: 16px; }
            .hero-text h1 { font-size: 20px; }
            .hero-text p  { font-size: 13px; }
            .hero-steps { align-self: center; }
            .stats-row { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat-card { padding: 14px 14px; gap: 10px; }
            .stat-icon { width: 40px; height: 40px; font-size: 18px; border-radius: 10px; }
            .stat-value { font-size: 13px; }
            .stat-label { font-size: 9px; }
            .info-grid { grid-template-columns: 1fr 1fr; gap: 12px 14px; }
            .info-item span { font-size: 13px; }
            .status-body { padding: 16px 18px; flex-direction: column; gap: 16px; }
            .status-timeline { align-self: center; }
            .form-card-body { padding: 16px 18px; }
            .form-card-header { padding: 13px 18px; }
            .status-desc h3 { font-size: 18px; }
            .status-desc p  { font-size: 13px; }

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

            /* Tombol logout di bottom nav (item ke-6 khusus mobile) */
            .bn-logout {
                flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center;
                gap: 3px; color: rgba(255,255,255,0.45); font-size: 10px; font-weight: 500;
                background: none; border: none; cursor: pointer; font-family: 'Inter', sans-serif;
                padding: 6px 0;
            }
            .bn-logout:hover { color: #EF9A9A; }
            .bn-logout .bn-icon { font-size: 18px; }
        }

        @media (max-width: 480px) {
            .hero-steps { display: none; }
            .status-timeline { display: none; }
            .stats-row { grid-template-columns: 1fr 1fr; }
            .info-grid { grid-template-columns: 1fr; }
            .btn-row { flex-direction: column !important; align-items: stretch !important; }
            .btn-submit, .btn-outline, .btn-accepted { justify-content: center; }
        }
    </style>
</head>
<body>

@php
    $namaDepan = ucwords(strtolower(explode(' ', trim(auth()->user()->name))[0]));
    $jam       = (int) now()->setTimezone('Asia/Jakarta')->format('H');
    $sapaan    = $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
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
        <a href="{{ route('dashboard') }}" class="nav-link active">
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
        <a href="{{ route('pengumuman') }}" class="nav-link">
            <span class="nav-icon">📢</span> Pengumuman
        </a>
    </div>
    <!-- Footer sidebar tetap di bawah berkat flex-shrink:0 -->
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
            <strong>Dashboard</strong>
        </nav>
        <div class="topbar-right">
            <span class="ta-badge-top">● TA 2026/2027</span>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="main">

        @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('info'))
        <div class="alert alert-info">ℹ️ {{ session('info') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        <!-- HERO -->
        <div class="page-hero">
            <div class="hero-text">
                <div class="hero-greeting-pill">👋 {{ $sapaan }}, {{ $namaDepan }}!</div>
                <h1>Selamat Datang di PPDB</h1>
                <p>SDN 177047 Silangit – Penerimaan Peserta Didik Baru Tahun Ajaran 2026/2027</p>
            </div>
            <div class="hero-steps">
                <div class="step {{ $pendaftaran ? 'done' : 'active' }}">
                    <div class="step-circle">{{ $pendaftaran ? '✓' : '1' }}</div>
                    <div class="step-label">Daftar</div>
                </div>
                <div class="step-line {{ $pendaftaran ? 'done' : '' }}"></div>
                <div class="step {{ ($pendaftaran && in_array($pendaftaran->status, ['Diverifikasi','Diterima','Cadangan','Ditolak'])) ? 'done' : ($pendaftaran ? 'active' : '') }}">
                    <div class="step-circle">{{ in_array($pendaftaran->status ?? '', ['Diverifikasi','Diterima','Cadangan','Ditolak']) ? '✓' : '2' }}</div>
                    <div class="step-label">Verifikasi</div>
                </div>
                <div class="step-line {{ in_array($pendaftaran->status ?? '', ['Diterima','Cadangan','Ditolak']) ? 'done' : '' }}"></div>
                <div class="step {{ ($pendaftaran && in_array($pendaftaran->status, ['Diterima','Cadangan','Ditolak'])) ? 'done' : '' }}">
                    <div class="step-circle">{{ in_array($pendaftaran->status ?? '', ['Diterima','Cadangan','Ditolak']) ? '✓' : '3' }}</div>
                    <div class="step-label">Pengumuman</div>
                </div>
            </div>
        </div>

        <!-- STATS -->
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon red">📋</div>
                <div>
                    <div class="stat-label">Status Pendaftaran</div>
                    <div class="stat-value">{{ $pendaftaran ? $pendaftaran->status : 'Belum Daftar' }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon gold">📅</div>
                <div>
                    <div class="stat-label">Tahun Ajaran</div>
                    <div class="stat-value">2026 / 2027</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">🏫</div>
                <div>
                    <div class="stat-label">Sekolah Tujuan</div>
                    <div class="stat-value">SDN 177047 Silangit</div>
                </div>
            </div>
        </div>

        <!-- STATUS CARD -->
        <div class="form-card">
            <div class="form-card-header">
                <div class="header-icon">🔍</div>
                <div>
                    <h4>Status Pendaftaran</h4>
                    <p>Informasi terkini proses seleksi calon peserta didik</p>
                </div>
            </div>

            @if($pendaftaran)
            <div class="status-body">
                <div class="status-desc">
                    @if($pendaftaran->status == 'Diterima')
                        <span class="status-pill accepted">🎉 Diterima</span>
                        <h3>Selamat, Anda Diterima!</h3>
                        <p>Anda dinyatakan <strong>DITERIMA</strong> sebagai peserta didik baru di SDN 177047 Silangit. Silakan cetak bukti penerimaan dan ikuti tahap selanjutnya.</p>

                    @elseif($pendaftaran->status == 'Cadangan')
                        <span class="status-pill reserve">📌 Cadangan</span>
                        <h3>Anda Masuk Daftar Cadangan</h3>
                        <p>Saat ini Anda berada dalam <strong>daftar cadangan</strong>. Anda akan dihubungi oleh pihak sekolah apabila tersedia kuota tambahan.</p>
                        @if($pendaftaran->keterangan)
                        <div class="keterangan-box reserve">
                            💬 <strong>Keterangan dari Admin:</strong><br>{{ $pendaftaran->keterangan }}
                        </div>
                        @endif

                    @elseif($pendaftaran->status == 'Ditolak')
                        <span class="status-pill rejected">❌ Tidak Diterima</span>
                        <h3>Mohon Maaf</h3>
                        <p>Pendaftaran Anda belum dapat diterima pada tahap ini. Silakan hubungi pihak sekolah untuk informasi lebih lanjut.</p>
                        @if($pendaftaran->keterangan)
                        <div class="keterangan-box rejected">
                            💬 <strong>Alasan Penolakan:</strong><br>{{ $pendaftaran->keterangan }}
                        </div>
                        @endif

                    @elseif($pendaftaran->status == 'Diverifikasi')
                        <span class="status-pill verified">✅ Data Diverifikasi</span>
                        <h3>Data Sudah Diverifikasi</h3>
                        <p>Data pendaftaran Anda telah diverifikasi oleh admin. Menunggu proses seleksi berikutnya.</p>

                    @else
                        <span class="status-pill pending">⏳ Menunggu Verifikasi</span>
                        <h3>Sedang Diproses</h3>
                        <p>Data pendaftaran Anda sedang diproses oleh panitia PPDB. Harap tunggu dan pantau status secara berkala.</p>
                    @endif
                </div>
                <div class="status-timeline">
                    <div class="tl-step">
                        <div class="tl-circle done">✓</div>
                        <div class="tl-label">Mendaftar</div>
                    </div>
                    <div class="tl-line {{ in_array($pendaftaran->status, ['Diverifikasi','Diterima','Cadangan','Ditolak']) ? 'done' : '' }}"></div>
                    <div class="tl-step">
                        <div class="tl-circle {{ in_array($pendaftaran->status, ['Diverifikasi','Diterima','Cadangan','Ditolak']) ? 'done' : 'active' }}">
                            {{ in_array($pendaftaran->status, ['Diverifikasi','Diterima','Cadangan','Ditolak']) ? '✓' : '2' }}
                        </div>
                        <div class="tl-label {{ !in_array($pendaftaran->status, ['Diverifikasi','Diterima','Cadangan','Ditolak']) ? 'active' : '' }}">Verifikasi</div>
                    </div>
                    <div class="tl-line {{ in_array($pendaftaran->status, ['Diterima','Cadangan','Ditolak']) ? 'done' : '' }}"></div>
                    <div class="tl-step">
                        <div class="tl-circle {{ $pendaftaran->status == 'Diterima' ? 'gold' : ($pendaftaran->status == 'Cadangan' ? 'blue' : (in_array($pendaftaran->status, ['Ditolak']) ? 'active' : '')) }}">
                            {{ in_array($pendaftaran->status, ['Diterima','Cadangan','Ditolak']) ? '✓' : '3' }}
                        </div>
                        <div class="tl-label">Pengumuman</div>
                    </div>
                </div>
            </div>

            @else
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h4>Belum Ada Pendaftaran</h4>
                <p>Anda belum mengisi formulir pendaftaran. Segera daftarkan diri untuk mengikuti seleksi PPDB SDN 177047 Silangit.</p>
                <a href="{{ route('form.pendaftaran') }}" class="btn-submit">
                    Isi Form Pendaftaran
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif
        </div>

        <!-- RINGKASAN DATA -->
        @if($pendaftaran)
        <div class="form-card">
            <div class="form-card-header">
                <div class="header-icon">👤</div>
                <div>
                    <h4>Ringkasan Data Pendaftaran</h4>
                    <p>Data yang telah Anda masukkan ke dalam sistem</p>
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
                        <label>Alamat</label>
                        <span>{{ $pendaftaran->alamat ?: '—' }}</span>
                    </div>
                    <div class="info-item">
                        <label>No. HP Orang Tua</label>
                        <span>{{ $pendaftaran->no_hp ?: '—' }}</span>
                    </div>
                </div>

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap; align-items:center;" class="btn-row">
                    @if($pendaftaran->status == 'Diterima')
                        <a href="/cetak-diterima/{{ $pendaftaran->id }}" target="_blank" class="btn-accepted">
                            🎉 Cetak Bukti Penerimaan
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="/cetak/{{ $pendaftaran->id }}" target="_blank" class="btn-submit">
                            🖨️ Cetak Bukti Pendaftaran
                        </a>
                    @endif
                    <div class="notice-box">
                        💬 Perlu ubah data? Hubungi panitia PPDB sekolah
                    </div>
                </div>
            </div>
        </div>
        @endif

    </main>
</div>

<!-- BOTTOM NAV (mobile) — logout ditambahkan sebagai item ke-5 menggantikan Info, Info dipindah ke no.4 -->
<nav class="bottom-nav">
    <a href="{{ route('dashboard') }}" class="bn-item active">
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
    <!-- Logout tampil di bottom nav mobile -->
    <form method="POST" action="{{ route('logout') }}" style="flex:1; display:contents;">
        @csrf
        <button type="submit" class="bn-logout">
            <div class="bn-icon">🚪</div>
            <span>Keluar</span>
        </button>
    </form>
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