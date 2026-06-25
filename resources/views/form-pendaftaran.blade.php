<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran – PPDB SDN 177047 Silangit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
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

        /* SIDEBAR */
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

        /* PAGE WRAPPER */
        .page-wrapper {
            flex: 1;
            margin-left: var(--sidebar-w);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* TOPBAR */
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
        .badge-edit {
            background: var(--gold-light); color: var(--gold-text);
            font-size: 11px; font-weight: 600;
            padding: 5px 12px; border-radius: 20px;
            border: 1px solid #FFE082;
        }

        /* MAIN */
        .main { padding: 28px 36px 80px; flex: 1; }

        .alert {
            padding: 12px 16px; border-radius: var(--radius);
            font-size: 14px; font-weight: 500; margin-bottom: 18px;
            border: 1.5px solid; display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: var(--green-light); color: var(--green); border-color: #A5D6A7; }
        .alert-error   { background: var(--red-light); color: var(--red); border-color: #EF9A9A; }

        .edit-notice {
            background: var(--gold-light); border: 1.5px solid #FFE082;
            border-radius: var(--radius); padding: 14px 20px; margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 12px;
            font-size: 13px; font-weight: 500; color: #92620a;
        }
        .edit-notice strong { color: #7c5500; }

        .gps-required-notice {
            background: #FFF3E0; border: 1.5px solid #FFCC80;
            border-radius: var(--radius); padding: 14px 20px; margin-bottom: 20px;
            display: flex; align-items: flex-start; gap: 12px;
            font-size: 13px; font-weight: 500; color: #8a4b00;
        }
        .gps-required-notice strong { color: #6b3a00; }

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
        .step.active .step-label { color: white; font-weight: 700; }
        .step-line { width: 44px; height: 2px; background: rgba(255,255,255,0.2); margin-bottom: 20px; }
        .step-line.done { background: var(--gold); }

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

        .field-group { margin-bottom: 18px; }
        .field-label { display: block; font-size: 13px; font-weight: 600; color: var(--ink); margin-bottom: 6px; }
        .field-label .req { color: var(--red); margin-left: 3px; }
        .field-hint {
            display: block; font-size: 11px; color: var(--ink-soft);
            margin-top: 5px; line-height: 1.4;
        }
        .field-error {
            display: none; font-size: 11px; color: var(--red);
            margin-top: 5px; font-weight: 600; line-height: 1.4;
        }
        .field-group.has-error .field-error { display: block; }
        .field-group.has-error .form-control { border-color: var(--red); background: var(--red-light); }
        .field-group.is-valid .form-control:not(.prefilled) { border-color: #9ae6b4; }
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--line); border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px;
            color: var(--ink); background: #fafafa;
            transition: all .2s; outline: none; appearance: none;
        }
        .form-control:focus { border-color: var(--red); background: white; box-shadow: 0 0 0 3px var(--red-glow); }
        .form-control[readonly] { background: var(--red-light); color: var(--red); font-weight: 600; cursor: default; }
        .form-control[readonly].usia-valid { background: var(--green-light); color: var(--green); border-color: #9ae6b4; }
        .form-control.prefilled { border-color: #9ae6b4; background: #f0fff4; }
        .form-control.prefilled:focus { border-color: var(--red); background: white; box-shadow: 0 0 0 3px var(--red-glow); }
        select.form-control {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235C5C7A' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center; padding-right: 38px; cursor: pointer;
        }
        textarea.form-control { resize: vertical; min-height: 88px; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0 24px; }

        .section-divider {
            display: flex; align-items: center; gap: 16px; margin: 8px 0 22px;
        }
        .section-divider::before, .section-divider::after { content: ''; flex: 1; height: 1px; background: var(--line); }
        .section-divider-text { font-size: 11px; font-weight: 700; color: var(--ink-soft); letter-spacing: 1.2px; text-transform: uppercase; white-space: nowrap; }

        /* ====================================================
           MAP + GEOCODING STYLES (BARU)
        ==================================================== */
        #map { height: 360px; border-radius: var(--radius); border: 1.5px solid var(--line); overflow: hidden; cursor: crosshair; }

        /* Wrapper alamat — posisi relatif untuk overlay loading */
        .alamat-wrapper { position: relative; }

        /* Spinner geocoding — muncul di pojok kanan field */
        .geocode-spinner {
            display: none;
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            width: 18px; height: 18px;
            border: 2px solid var(--line);
            border-top-color: var(--red);
            border-radius: 50%;
            animation: spin .7s linear infinite;
            z-index: 5;
        }
        .geocode-spinner.visible { display: block; }
        @keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }

        /* Dropdown suggestion geocoding */
        .geocode-dropdown {
            display: none;
            position: absolute; top: calc(100% + 4px); left: 0; right: 0;
            background: white; border: 1.5px solid var(--line);
            border-radius: var(--radius); box-shadow: var(--shadow-lg);
            z-index: 200; max-height: 220px; overflow-y: auto;
        }
        .geocode-dropdown.open { display: block; }
        .geocode-item {
            padding: 10px 14px; font-size: 13px; cursor: pointer;
            display: flex; align-items: flex-start; gap: 9px;
            border-bottom: 1px solid var(--line); transition: background .15s;
            color: var(--ink); line-height: 1.4;
        }
        .geocode-item:last-child { border-bottom: none; }
        .geocode-item:hover { background: var(--red-light); color: var(--red); }
        .geocode-item-icon { flex-shrink: 0; font-size: 15px; margin-top: 1px; }
        .geocode-item-text { flex: 1; }
        .geocode-item-main { font-weight: 600; }
        .geocode-item-sub  { font-size: 11px; color: var(--ink-soft); margin-top: 2px; }
        .geocode-item:hover .geocode-item-sub { color: inherit; opacity: .7; }
        .geocode-no-result {
            padding: 12px 14px; font-size: 13px; color: var(--ink-soft); text-align: center;
        }

        /* Status geocoding (di bawah peta, mirip gps-status sebelumnya) */
        .geocode-map-status {
            font-size: 11px; font-weight: 600; margin-top: 8px;
        }
        .geocode-map-status.ok  { color: var(--green); }
        .geocode-map-status.err { color: var(--red); }
        .geocode-map-status.info { color: var(--ink-soft); }

        /* Tombol cari ulang manual */
        .btn-geocode-manual {
            display: inline-flex; align-items: center; gap: 7px;
            background: white; color: var(--ink-soft);
            border: 1.5px solid var(--line); padding: 9px 16px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all .2s; white-space: nowrap; flex-shrink: 0;
        }
        .btn-geocode-manual:hover { border-color: var(--red); color: var(--red); }
        .btn-geocode-manual:disabled { opacity: .5; cursor: not-allowed; }

        /* ====================================================
           LANJUTAN STYLES ASLI
        ==================================================== */
        .map-controls { display: flex; gap: 12px; align-items: flex-start; margin-top: 12px; flex-wrap: wrap; }

        .gps-status {
            font-size: 11px; font-weight: 600; margin-top: 8px;
        }
        .gps-status.gps-ok   { color: var(--green); }
        .gps-status.gps-bad  { color: var(--red); }

        .submit-area {
            background: white; border-radius: 18px; box-shadow: var(--shadow);
            padding: 24px 28px; display: flex; align-items: center;
            justify-content: space-between; gap: 20px;
        }
        .submit-info { font-size: 13px; color: var(--ink-soft); line-height: 1.65; }
        .submit-info strong { color: var(--ink); }
        .submit-buttons { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; flex-shrink: 0; }
        .btn-submit {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--red); color: white; border: none;
            padding: 12px 26px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .25s; text-decoration: none; white-space: nowrap;
        }
        .btn-submit:hover { background: var(--red-deep); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(183,28,28,.35); color: white; }
        .btn-cancel {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; color: var(--ink-soft);
            border: 1.5px solid var(--line); padding: 11px 20px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600;
            cursor: pointer; text-decoration: none; transition: all .2s; white-space: nowrap;
        }
        .btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

        .bottom-nav { display: none; }

        @media (max-width: 1024px) {
            :root { --sidebar-w: 220px; }
            .main { padding: 22px 22px 80px; }
            .grid-3 { grid-template-columns: 1fr 1fr; }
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
            .badge-edit {
                background: rgba(255,255,255,0.15); color: white;
                border-color: rgba(255,255,255,0.2);
            }

            .main { padding: 16px 14px 100px; }

            .page-hero {
                padding: 20px 18px;
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
                border-radius: 16px;
            }
            .hero-text h1 { font-size: 20px; }
            .hero-text p { font-size: 13px; }
            .hero-steps { align-self: center; }

            .grid-2 { grid-template-columns: 1fr 1fr; }
            .grid-3 { grid-template-columns: 1fr 1fr; }
            .form-card-body { padding: 16px 18px; }
            .form-card-header { padding: 13px 18px; }
            #map { height: 280px; }
            .map-controls { flex-direction: column; align-items: stretch; }
            .submit-area { flex-direction: column; align-items: stretch; padding: 18px; }
            .submit-buttons { flex-direction: column; }
            .btn-submit, .btn-cancel { justify-content: center; width: 100%; }

            .bottom-nav {
                display: flex;
                position: fixed; bottom: 0; left: 0; right: 0;
                height: 64px;
                background: var(--ink);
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
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .map-controls { flex-direction: column; align-items: stretch; }
            .back-btn-text { display: none; }
            #map { height: 240px; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="sidebar-logo">
                <img
                    src="{{ asset('images/logo_sd.jpg') }}"
                    alt="Logo SDN 177047"
                    onerror="this.style.display='none'; this.parentElement.innerHTML='&#127978;';"
                >
            </div>
            <div class="sidebar-school">
                <h3>SDN 177047 SILANGIT</h3>
                <p>Sistem PPDB Online</p>
            </div>
        </div>
        <div class="ta-pill">&#128197; Tahun Ajaran 2026/2027</div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link">
            <span class="nav-icon">&#127968;</span> Dashboard
        </a>
        <a href="{{ route('form.pendaftaran') }}" class="nav-link active">
            <span class="nav-icon">&#128203;</span> Form Pendaftaran
        </a>
        <a href="{{ route('upload.berkas') }}" class="nav-link">
            <span class="nav-icon">&#128193;</span> Upload Berkas
        </a>
        <div class="sidebar-divider"></div>
        <div class="nav-section-label">Informasi</div>
        <a href="{{ route('status.pendaftaran') }}" class="nav-link">
            <span class="nav-icon">&#128269;</span> Status Pendaftaran
        </a>
        <a href="{{ route('pengumuman') }}" class="nav-link">
            <span class="nav-icon">&#128226;</span> Pengumuman
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="user-row">
            <div class="user-avatar">
                {{ strtoupper(substr(explode(' ', trim(auth()->user()->name))[0], 0, 1)) }}
            </div>
            <div class="user-info">
                <small>Masuk sebagai</small>
                <span>{{ ucwords(strtolower(explode(' ', trim(auth()->user()->name))[0])) }}</span>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">&#128682; Keluar dari Akun</button>
        </form>
    </div>
</nav>

<!-- PAGE WRAPPER -->
<div class="page-wrapper">

    <!-- Topbar -->
    <header class="topbar">
        <a href="{{ route('dashboard') }}" class="back-btn">
            &larr; <span class="back-btn-text">Dashboard</span>
        </a>
        <nav class="breadcrumb">
            <span>Form</span>
            <span style="margin:0 4px;opacity:.4">&rsaquo;</span>
            <strong>{{ $pendaftaran ? 'Edit Pendaftaran' : 'Form Pendaftaran' }}</strong>
        </nav>
        <div class="topbar-right">
            @if($pendaftaran)
                <span class="badge-edit">&#9999;&#65039; Mode Edit</span>
            @endif
            <span class="ta-badge-top">&#9679; TA 2026/2027</span>
        </div>
    </header>

    <!-- Main -->
    <main class="main">

        @if(session('success'))
        <div class="alert alert-success">&#9989; {{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="alert alert-error">
            &#9888;&#65039; Terdapat kesalahan pada data. Periksa kembali field yang ditandai merah di bawah.
            <ul style="margin-top:8px;padding-left:16px;">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @if($pendaftaran)
        <div class="edit-notice">
            <span style="font-size:20px;flex-shrink:0">&#9999;&#65039;</span>
            <div>
                <strong>Mode Edit Aktif</strong> &mdash; Data lama sudah dimuat ke form.
                Ubah bagian yang perlu diperbaiki lalu klik <strong>Simpan Perubahan</strong>.
                Field hijau muda = sudah terisi sebelumnya.
            </div>
        </div>
        @endif

        <div class="gps-required-notice">
            <span style="font-size:20px;flex-shrink:0">&#128205;</span>
            <div>
                <strong>Titik lokasi rumah wajib diisi</strong> &mdash; karena penerimaan siswa baru menggunakan
                sistem zonasi (jarak rumah ke sekolah), Anda <strong>harus</strong> memilih lokasi rumah pada peta di bawah.
                Isi alamat lengkap terlebih dahulu, peta akan <strong>otomatis mengarah ke lokasi Anda</strong>.
                Geser marker untuk menyesuaikan posisi lebih presisi, atau klik langsung di peta.
            </div>
        </div>

        <!-- HERO -->
        <div class="page-hero">
            <div class="hero-text">
                <div class="hero-greeting-pill">&#128203; {{ $pendaftaran ? 'Edit Pendaftaran' : 'Form Pendaftaran' }}</div>
                <h1>{{ $pendaftaran ? 'Edit Data Pendaftaran' : 'Formulir Pendaftaran PPDB' }}</h1>
                <p>{{ $pendaftaran ? 'Perbarui data yang perlu diperbaiki. Data lama sudah dimuat otomatis.' : 'Isi data dengan lengkap dan benar sesuai dokumen resmi yang dimiliki.' }}</p>
            </div>
            <div class="hero-steps">
                <div class="step {{ $pendaftaran ? 'done' : 'active' }}">
                    <div class="step-circle">{!! $pendaftaran ? '&#10003;' : '1' !!}</div>
                    <div class="step-label">Data Siswa</div>
                </div>
                <div class="step-line {{ $pendaftaran ? 'done' : '' }}"></div>
                <div class="step {{ $pendaftaran ? 'active' : '' }}">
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

        <!-- FORM -->
        @if($pendaftaran)
            <form method="POST" action="{{ route('pendaftaran.update', $pendaftaran->id) }}" id="formPendaftaran" novalidate>
                @csrf @method('PUT')
        @else
            <form method="POST" action="{{ route('pendaftaran.store') }}" id="formPendaftaran" novalidate>
                @csrf
        @endif

            <input type="hidden" name="latitude"  id="latitude"  value="{{ old('latitude',  $pendaftaran->latitude  ?? '') }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $pendaftaran->longitude ?? '') }}">

            <!-- DATA PRIBADI -->
            <div class="form-card">
                <div class="form-card-header">
                    <div class="header-icon">&#128100;</div>
                    <div>
                        <h4>Data Pribadi Siswa</h4>
                        <p>Identitas lengkap calon peserta didik baru</p>
                    </div>
                </div>
                <div class="form-card-body">
                    <div class="grid-2">
                        <div class="field-group {{ $errors->has('nama_lengkap') ? 'has-error' : '' }}">
                            <label class="field-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" name="nama_lengkap"
                                   class="form-control {{ old('nama_lengkap', $pendaftaran->nama_lengkap ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Tulis nama lengkap sesuai akta/KK"
                                   pattern="^[A-Za-zÀ-ÖØ-öø-ÿ\s.'\-]{3,100}$"
                                   minlength="3" maxlength="100" required
                                   value="{{ old('nama_lengkap', $pendaftaran->nama_lengkap ?? '') }}">
                            <span class="field-error">@error('nama_lengkap'){{ $message }}@enderror Nama minimal 3 huruf, hanya huruf dan spasi.</span>
                        </div>
                        <div class="field-group {{ $errors->has('nik') ? 'has-error' : '' }}">
                            <label class="field-label">NIK (16 digit) <span class="req">*</span></label>
                            <input type="text" name="nik" id="nik"
                                   class="form-control {{ old('nik', $pendaftaran->nik ?? '') ? 'prefilled' : '' }}"
                                   placeholder="16 digit NIK sesuai KK / Akta"
                                   inputmode="numeric" pattern="^\d{16}$"
                                   minlength="16" maxlength="16" required
                                   value="{{ old('nik', $pendaftaran->nik ?? '') }}">
                            <span class="field-hint">Harus tepat 16 digit angka, tanpa spasi atau simbol.</span>
                            <span class="field-error">@error('nik'){{ $message }}@enderror NIK harus 16 digit angka.</span>
                        </div>
                        <div class="field-group {{ $errors->has('no_kk') ? 'has-error' : '' }}">
                            <label class="field-label">No. Kartu Keluarga <span class="req">*</span></label>
                            <input type="text" name="no_kk" id="no_kk"
                                   class="form-control {{ old('no_kk', $pendaftaran->no_kk ?? '') ? 'prefilled' : '' }}"
                                   placeholder="16 digit No. KK"
                                   inputmode="numeric" pattern="^\d{16}$"
                                   minlength="16" maxlength="16" required
                                   value="{{ old('no_kk', $pendaftaran->no_kk ?? '') }}">
                            <span class="field-hint">Harus tepat 16 digit angka, tanpa spasi atau simbol.</span>
                            <span class="field-error">@error('no_kk'){{ $message }}@enderror No. KK harus 16 digit angka.</span>
                        </div>
                        <div class="field-group {{ $errors->has('tempat_lahir') ? 'has-error' : '' }}">
                            <label class="field-label">Tempat Lahir <span class="req">*</span></label>
                            <input type="text" name="tempat_lahir"
                                   class="form-control {{ old('tempat_lahir', $pendaftaran->tempat_lahir ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Kota/kabupaten tempat lahir"
                                   pattern="^[A-Za-zÀ-ÖØ-öø-ÿ\s.'\-]{2,60}$"
                                   minlength="2" maxlength="60" required
                                   value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir ?? '') }}">
                            <span class="field-error">@error('tempat_lahir'){{ $message }}@enderror Hanya huruf dan spasi, minimal 2 karakter.</span>
                        </div>

                        <div class="field-group {{ $errors->has('tanggal_lahir') ? 'has-error' : '' }}">
                            <label class="field-label">Tanggal Lahir <span class="req">*</span></label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                   class="form-control {{ old('tanggal_lahir', $pendaftaran->tanggal_lahir ?? '') ? 'prefilled' : '' }}"
                                   min="2018-07-02"
                                   max="2020-07-01"
                                   required
                                   value="{{ old('tanggal_lahir', isset($pendaftaran->tanggal_lahir) ? \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('Y-m-d') : '') }}">
                            <span class="field-hint">
                                Syarat usia per <strong>1 Juli 2026</strong>:
                                minimal <strong>6 tahun</strong> (lahir paling lambat <strong>1 Juli 2020</strong>)
                                dan maksimal <strong>7 tahun</strong> (lahir paling awal <strong>2 Juli 2018</strong>).
                                Anak yang sudah genap 8 tahun tidak dapat mendaftar.
                            </span>
                            <span class="field-error">@error('tanggal_lahir'){{ $message }}@enderror Tanggal lahir tidak memenuhi syarat PPDB (usia harus 6–7 tahun pada 1 Juli 2026, lahir antara 2 Juli 2018 s.d. 1 Juli 2020).</span>
                        </div>

                        <div class="field-group">
                            <label class="field-label">Usia per 1 Juli 2026 (otomatis)</label>
                            @php
                                $usiaValue = '';
                                if (isset($pendaftaran->tanggal_lahir)) {
                                    $refDate  = \Carbon\Carbon::parse('2026-07-01');
                                    $tglLahir = \Carbon\Carbon::parse($pendaftaran->tanggal_lahir);
                                    $thn      = $tglLahir->diffInYears($refDate);
                                    $bln      = $tglLahir->diff($refDate)->m;
                                    $usiaValue = $thn . ' tahun ' . $bln . ' bulan';
                                }
                            @endphp
                            <input type="text" id="usia"
                                   class="form-control{{ $usiaValue ? ' usia-valid' : '' }}"
                                   placeholder="Akan terisi otomatis setelah tanggal lahir dipilih"
                                   readonly
                                   value="{{ $usiaValue }}">
                            <span class="field-hint">Dihitung dari tanggal lahir ke 1 Juli 2026. Harus berada di rentang <strong>6 tahun 0 bulan</strong> s.d. <strong>7 tahun 11 bulan</strong>.</span>
                        </div>

                        <div class="field-group {{ $errors->has('jenis_kelamin') ? 'has-error' : '' }}">
                            <label class="field-label">Jenis Kelamin <span class="req">*</span></label>
                            <select name="jenis_kelamin"
                                    class="form-control {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') ? 'prefilled' : '' }}" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            <span class="field-error">@error('jenis_kelamin'){{ $message }}@enderror Pilih jenis kelamin.</span>
                        </div>
                        <div class="field-group {{ $errors->has('agama') ? 'has-error' : '' }}">
                            <label class="field-label">Agama <span class="req">*</span></label>
                            <select name="agama"
                                    class="form-control {{ old('agama', $pendaftaran->agama ?? '') ? 'prefilled' : '' }}" required>
                                <option value="">Pilih agama</option>
                                @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                                <option value="{{ $agama }}" {{ old('agama', $pendaftaran->agama ?? '') == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                @endforeach
                            </select>
                            <span class="field-error">@error('agama'){{ $message }}@enderror Pilih agama.</span>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Kewarganegaraan</label>
                            <input type="text" name="kewarganegaraan" class="form-control prefilled" readonly
                                   value="{{ old('kewarganegaraan', $pendaftaran->kewarganegaraan ?? 'Indonesia') }}">
                        </div>
                        <div class="field-group">
                            <label class="field-label">Kebutuhan Khusus</label>
                            <select name="berkebutuhan_khusus"
                                    class="form-control {{ old('berkebutuhan_khusus', $pendaftaran->berkebutuhan_khusus ?? '') ? 'prefilled' : '' }}">
                                @foreach(['Tidak' => 'Tidak ada','Netra' => 'Netra','Rungu' => 'Rungu','Daksa' => 'Daksa','Lainnya' => 'Lainnya'] as $val => $label)
                                <option value="{{ $val }}" {{ old('berkebutuhan_khusus', $pendaftaran->berkebutuhan_khusus ?? 'Tidak') == $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group {{ $errors->has('anak_ke') ? 'has-error' : '' }}">
                            <label class="field-label">Anak Ke- <span class="req">*</span></label>
                            <input type="number" name="anak_ke"
                                   class="form-control {{ old('anak_ke', $pendaftaran->anak_ke ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Contoh: 1" min="1" max="20" step="1" required
                                   value="{{ old('anak_ke', $pendaftaran->anak_ke ?? '') }}">
                            <span class="field-error">@error('anak_ke'){{ $message }}@enderror Isi angka antara 1&ndash;20.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ALAMAT -->
            <div class="form-card">
                <div class="form-card-header">
                    <div class="header-icon">&#128205;</div>
                    <div>
                        <h4>Alamat &amp; Lokasi</h4>
                        <p>Domisili dan titik lokasi rumah siswa &mdash; wajib untuk perhitungan zonasi</p>
                    </div>
                </div>
                <div class="form-card-body">
                    <div class="grid-3">
                        {{-- ============================================================
                             FIELD DESA, KECAMATAN, KODE POS — masing-masing punya wrapper
                             .alamat-wrapper agar spinner dan dropdown bisa absolut di dalamnya.
                             Geocoding dipicu saat ketiga field ini berubah.
                        ============================================================ --}}
                        <div class="field-group {{ $errors->has('desa') ? 'has-error' : '' }}">
                            <label class="field-label">Kelurahan / Desa <span class="req">*</span></label>
                            <div class="alamat-wrapper">
                                <input type="text" name="desa" id="desa"
                                       class="form-control {{ old('desa', $pendaftaran->desa ?? '') ? 'prefilled' : '' }}"
                                       placeholder="Nama desa/kelurahan"
                                       minlength="2" maxlength="60" required autocomplete="off"
                                       value="{{ old('desa', $pendaftaran->desa ?? '') }}">
                            </div>
                            <span class="field-error">@error('desa'){{ $message }}@enderror Wajib diisi, minimal 2 karakter.</span>
                        </div>
                        <div class="field-group {{ $errors->has('kecamatan') ? 'has-error' : '' }}">
                            <label class="field-label">Kecamatan <span class="req">*</span></label>
                            <div class="alamat-wrapper">
                                <input type="text" name="kecamatan" id="kecamatan"
                                       class="form-control {{ old('kecamatan', $pendaftaran->kecamatan ?? '') ? 'prefilled' : '' }}"
                                       placeholder="Nama kecamatan"
                                       minlength="2" maxlength="60" required autocomplete="off"
                                       value="{{ old('kecamatan', $pendaftaran->kecamatan ?? '') }}">
                            </div>
                            <span class="field-error">@error('kecamatan'){{ $message }}@enderror Wajib diisi, minimal 2 karakter.</span>
                        </div>
                        <div class="field-group {{ $errors->has('kode_pos') ? 'has-error' : '' }}">
                            <label class="field-label">Kode Pos <span class="req">*</span></label>
                            <input type="text" name="kode_pos" id="kode_pos"
                                   class="form-control {{ old('kode_pos', $pendaftaran->kode_pos ?? '') ? 'prefilled' : '' }}"
                                   placeholder="5 digit kode pos"
                                   inputmode="numeric" pattern="^\d{5}$"
                                   minlength="5" maxlength="5" required autocomplete="off"
                                   value="{{ old('kode_pos', $pendaftaran->kode_pos ?? '') }}">
                            <span class="field-error">@error('kode_pos'){{ $message }}@enderror Kode pos harus 5 digit angka.</span>
                        </div>
                    </div>

                    {{-- ALAMAT LENGKAP dengan wrapper untuk geocoding & suggestion --}}
                    <div class="field-group {{ $errors->has('alamat') ? 'has-error' : '' }}">
                        <label class="field-label">Alamat Lengkap <span class="req">*</span></label>
                        <div class="alamat-wrapper" id="alamatWrapper">
                            <textarea name="alamat" id="alamat"
                                      class="form-control {{ old('alamat', $pendaftaran->alamat ?? '') ? 'prefilled' : '' }}"
                                      placeholder="Jl. / Gang / RT / RW ..."
                                      minlength="10" maxlength="255" required
                                      autocomplete="off"
                                      style="padding-right: 44px;">{{ old('alamat', $pendaftaran->alamat ?? '') }}</textarea>
                            <div class="geocode-spinner" id="geocodeSpinner"></div>
                            <div class="geocode-dropdown" id="geocodeDropdown"></div>
                        </div>
                        <span class="field-error">@error('alamat'){{ $message }}@enderror Alamat minimal 10 karakter.</span>
                        <span class="field-hint" id="geocodeHint">
                            Ketik alamat lengkap — peta akan <strong>otomatis mengarah</strong> ke lokasi Anda dalam beberapa detik.
                            Anda juga bisa klik langsung di peta atau geser marker.
                        </span>
                    </div>

                    <div class="section-divider"><span class="section-divider-text">Peta Lokasi (Wajib untuk Zonasi)</span></div>

                    {{-- Tombol "Cari di Peta" — manual trigger geocoding --}}
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
                        <button type="button" id="btnCariLokasi" class="btn-geocode-manual">
                            &#128269; Cari Lokasi di Peta
                        </button>
                        <span id="geocodeMapStatus" class="geocode-map-status info">
                            Isi alamat di atas lalu klik tombol ini, atau ketik dan tunggu pencarian otomatis.
                        </span>
                    </div>

                    <div id="map"></div>

                    <div class="map-controls">
                        <div class="field-group {{ $errors->has('jarak') ? 'has-error' : '' }}" style="margin:0;flex:1;min-width:200px;">
                            <input type="text" name="jarak" id="jarak_rumah"
                                   class="form-control {{ old('jarak', $pendaftaran->jarak ?? '') ? 'prefilled' : '' }}"
                                   readonly required placeholder="Belum ada lokasi — isi alamat atau klik pada peta"
                                   value="{{ old('jarak', $pendaftaran->jarak ?? '') }}">
                            <span class="field-hint" id="gpsHint" style="color:var(--ink-soft)">
                                Setelah lokasi ditemukan, Anda bisa menggeser marker di peta untuk menyesuaikan titik yang lebih presisi.
                            </span>
                            <span class="field-error">@error('jarak'){{ $message }}@enderror Titik lokasi rumah wajib dipilih sebelum menyimpan form.</span>
                            <div id="gpsStatus" class="gps-status"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DATA AYAH -->
            <div class="form-card">
                <div class="form-card-header">
                    <div class="header-icon">&#128104;</div>
                    <div>
                        <h4>Data Orang Tua &mdash; Ayah</h4>
                        <p>Informasi ayah kandung / wali siswa</p>
                    </div>
                </div>
                <div class="form-card-body">
                    <div class="grid-2">
                        <div class="field-group {{ $errors->has('nama_ayah') ? 'has-error' : '' }}">
                            <label class="field-label">Nama Ayah <span class="req">*</span></label>
                            <input type="text" name="nama_ayah"
                                   class="form-control {{ old('nama_ayah', $pendaftaran->nama_ayah ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Nama lengkap ayah / wali"
                                   pattern="^[A-Za-zÀ-ÖØ-öø-ÿ\s.'\-]{3,100}$"
                                   minlength="3" maxlength="100" required
                                   value="{{ old('nama_ayah', $pendaftaran->nama_ayah ?? '') }}">
                            <span class="field-error">@error('nama_ayah'){{ $message }}@enderror Nama minimal 3 huruf, hanya huruf dan spasi.</span>
                        </div>
                        <div class="field-group {{ $errors->has('nik_ayah') ? 'has-error' : '' }}">
                            <label class="field-label">NIK Ayah</label>
                            <input type="text" name="nik_ayah" id="nik_ayah"
                                   class="form-control {{ old('nik_ayah', $pendaftaran->nik_ayah ?? '') ? 'prefilled' : '' }}"
                                   placeholder="16 digit NIK ayah (opsional)"
                                   inputmode="numeric" pattern="^\d{16}$" maxlength="16"
                                   value="{{ old('nik_ayah', $pendaftaran->nik_ayah ?? '') }}">
                            <span class="field-hint">Kosongkan jika tidak ada. Jika diisi, harus 16 digit angka.</span>
                            <span class="field-error">@error('nik_ayah'){{ $message }}@enderror NIK harus 16 digit angka jika diisi.</span>
                        </div>
                        <div class="field-group {{ $errors->has('tahun_lahir_ayah') ? 'has-error' : '' }}">
                            <label class="field-label">Tahun Lahir Ayah</label>
                            <input type="number" name="tahun_lahir_ayah" id="tahun_lahir_ayah"
                                   class="form-control {{ old('tahun_lahir_ayah', $pendaftaran->tahun_lahir_ayah ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Contoh: 1980"
                                   min="1950" max="{{ now()->subYears(15)->year }}" step="1"
                                   value="{{ old('tahun_lahir_ayah', $pendaftaran->tahun_lahir_ayah ?? '') }}">
                            <span class="field-hint">Antara 1950 &ndash; {{ now()->subYears(15)->year }} (minimal usia 15 tahun).</span>
                            <span class="field-error">@error('tahun_lahir_ayah'){{ $message }}@enderror Tahun lahir tidak masuk akal untuk usia orang tua.</span>
                        </div>
                        <div class="field-group {{ $errors->has('pendidikan_ayah') ? 'has-error' : '' }}">
                            <label class="field-label">Pendidikan Terakhir</label>
                            <select name="pendidikan_ayah"
                                    class="form-control {{ old('pendidikan_ayah', $pendaftaran->pendidikan_ayah ?? '') ? 'prefilled' : '' }}">
                                <option value="">Pilih pendidikan</option>
                                @foreach(['Tidak Sekolah','SD','SMP','SMA','D3','S1','S2','S3'] as $p)
                                <option value="{{ $p }}" {{ old('pendidikan_ayah', $pendaftaran->pendidikan_ayah ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                            <span class="field-error">@error('pendidikan_ayah'){{ $message }}@enderror Pilihan tidak valid.</span>
                        </div>
                        <div class="field-group {{ $errors->has('pekerjaan_ayah') ? 'has-error' : '' }}">
                            <label class="field-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ayah"
                                   class="form-control {{ old('pekerjaan_ayah', $pendaftaran->pekerjaan_ayah ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Pekerjaan ayah" maxlength="60"
                                   value="{{ old('pekerjaan_ayah', $pendaftaran->pekerjaan_ayah ?? '') }}">
                            <span class="field-error">@error('pekerjaan_ayah'){{ $message }}@enderror Maksimal 60 karakter.</span>
                        </div>
                        <div class="field-group {{ $errors->has('penghasilan_ayah') ? 'has-error' : '' }}">
                            <label class="field-label">Penghasilan per Bulan <span class="req">*</span></label>
                            <select name="penghasilan_ayah"
                                    class="form-control {{ old('penghasilan_ayah', $pendaftaran->penghasilan_ayah ?? '') ? 'prefilled' : '' }}" required>
                                <option value="">Pilih rentang penghasilan</option>
                                @foreach(['< 500.000' => '&lt; Rp 500.000','500.000 - 1.000.000' => 'Rp 500.000 &ndash; 1.000.000','1.000.000 - 3.000.000' => 'Rp 1.000.000 &ndash; 3.000.000','> 3.000.000' => '&gt; Rp 3.000.000'] as $val => $label)
                                <option value="{{ $val }}" {{ old('penghasilan_ayah', $pendaftaran->penghasilan_ayah ?? '') == $val ? 'selected' : '' }}>{!! $label !!}</option>
                                @endforeach
                            </select>
                            <span class="field-error">@error('penghasilan_ayah'){{ $message }}@enderror Wajib dipilih.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DATA IBU -->
            <div class="form-card">
                <div class="form-card-header">
                    <div class="header-icon">&#128105;</div>
                    <div>
                        <h4>Data Orang Tua &mdash; Ibu</h4>
                        <p>Informasi ibu kandung / wali siswa</p>
                    </div>
                </div>
                <div class="form-card-body">
                    <div class="grid-2">
                        <div class="field-group {{ $errors->has('nama_ibu') ? 'has-error' : '' }}">
                            <label class="field-label">Nama Ibu <span class="req">*</span></label>
                            <input type="text" name="nama_ibu"
                                   class="form-control {{ old('nama_ibu', $pendaftaran->nama_ibu ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Nama lengkap ibu / wali"
                                   pattern="^[A-Za-zÀ-ÖØ-öø-ÿ\s.'\-]{3,100}$"
                                   minlength="3" maxlength="100" required
                                   value="{{ old('nama_ibu', $pendaftaran->nama_ibu ?? '') }}">
                            <span class="field-error">@error('nama_ibu'){{ $message }}@enderror Nama minimal 3 huruf, hanya huruf dan spasi.</span>
                        </div>
                        <div class="field-group {{ $errors->has('nik_ibu') ? 'has-error' : '' }}">
                            <label class="field-label">NIK Ibu</label>
                            <input type="text" name="nik_ibu" id="nik_ibu"
                                   class="form-control {{ old('nik_ibu', $pendaftaran->nik_ibu ?? '') ? 'prefilled' : '' }}"
                                   placeholder="16 digit NIK ibu (opsional)"
                                   inputmode="numeric" pattern="^\d{16}$" maxlength="16"
                                   value="{{ old('nik_ibu', $pendaftaran->nik_ibu ?? '') }}">
                            <span class="field-hint">Kosongkan jika tidak ada. Jika diisi, harus 16 digit angka.</span>
                            <span class="field-error">@error('nik_ibu'){{ $message }}@enderror NIK harus 16 digit angka jika diisi.</span>
                        </div>
                        <div class="field-group {{ $errors->has('tahun_lahir_ibu') ? 'has-error' : '' }}">
                            <label class="field-label">Tahun Lahir Ibu</label>
                            <input type="number" name="tahun_lahir_ibu" id="tahun_lahir_ibu"
                                   class="form-control {{ old('tahun_lahir_ibu', $pendaftaran->tahun_lahir_ibu ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Contoh: 1983"
                                   min="1950" max="{{ now()->subYears(15)->year }}" step="1"
                                   value="{{ old('tahun_lahir_ibu', $pendaftaran->tahun_lahir_ibu ?? '') }}">
                            <span class="field-hint">Antara 1950 &ndash; {{ now()->subYears(15)->year }} (minimal usia 15 tahun).</span>
                            <span class="field-error">@error('tahun_lahir_ibu'){{ $message }}@enderror Tahun lahir tidak masuk akal untuk usia orang tua.</span>
                        </div>
                        <div class="field-group {{ $errors->has('pendidikan_ibu') ? 'has-error' : '' }}">
                            <label class="field-label">Pendidikan Terakhir</label>
                            <select name="pendidikan_ibu"
                                    class="form-control {{ old('pendidikan_ibu', $pendaftaran->pendidikan_ibu ?? '') ? 'prefilled' : '' }}">
                                <option value="">Pilih pendidikan</option>
                                @foreach(['Tidak Sekolah','SD','SMP','SMA','D3','S1','S2','S3'] as $p)
                                <option value="{{ $p }}" {{ old('pendidikan_ibu', $pendaftaran->pendidikan_ibu ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                            <span class="field-error">@error('pendidikan_ibu'){{ $message }}@enderror Pilihan tidak valid.</span>
                        </div>
                        <div class="field-group {{ $errors->has('pekerjaan_ibu') ? 'has-error' : '' }}">
                            <label class="field-label">Pekerjaan</label>
                            <input type="text" name="pekerjaan_ibu"
                                   class="form-control {{ old('pekerjaan_ibu', $pendaftaran->pekerjaan_ibu ?? '') ? 'prefilled' : '' }}"
                                   placeholder="Pekerjaan ibu" maxlength="60"
                                   value="{{ old('pekerjaan_ibu', $pendaftaran->pekerjaan_ibu ?? '') }}">
                            <span class="field-error">@error('pekerjaan_ibu'){{ $message }}@enderror Maksimal 60 karakter.</span>
                        </div>
                        <div class="field-group {{ $errors->has('penghasilan_ibu') ? 'has-error' : '' }}">
                            <label class="field-label">Penghasilan per Bulan <span class="req">*</span></label>
                            <select name="penghasilan_ibu"
                                    class="form-control {{ old('penghasilan_ibu', $pendaftaran->penghasilan_ibu ?? '') ? 'prefilled' : '' }}" required>
                                <option value="">Pilih rentang penghasilan</option>
                                @foreach(['< 500.000' => '&lt; Rp 500.000','500.000 - 1.000.000' => 'Rp 500.000 &ndash; 1.000.000','1.000.000 - 3.000.000' => 'Rp 1.000.000 &ndash; 3.000.000','> 3.000.000' => '&gt; Rp 3.000.000'] as $val => $label)
                                <option value="{{ $val }}" {{ old('penghasilan_ibu', $pendaftaran->penghasilan_ibu ?? '') == $val ? 'selected' : '' }}>{!! $label !!}</option>
                                @endforeach
                            </select>
                            <span class="field-error">@error('penghasilan_ibu'){{ $message }}@enderror Wajib dipilih.</span>
                        </div>
                    </div>

                    <div class="section-divider"><span class="section-divider-text">Kontak</span></div>

                    <div class="grid-2">
                        <div class="field-group {{ $errors->has('no_hp') ? 'has-error' : '' }}">
                            <label class="field-label">No. HP Orang Tua / Wali <span class="req">*</span></label>
                            <input type="tel" name="no_hp" id="no_hp"
                                   class="form-control {{ old('no_hp', $pendaftaran->no_hp ?? '') ? 'prefilled' : '' }}"
                                   placeholder="08xxxxxxxxxx"
                                   inputmode="numeric" pattern="^08[0-9]{8,11}$"
                                   minlength="10" maxlength="13" required
                                   value="{{ old('no_hp', $pendaftaran->no_hp ?? '') }}">
                            <span class="field-hint">Diawali 08, total 10&ndash;13 digit angka (contoh: 081234567890).</span>
                            <span class="field-error">@error('no_hp'){{ $message }}@enderror Nomor HP harus diawali 08 dan terdiri dari 10&ndash;13 digit.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUBMIT -->
            <div class="submit-area">
                <div class="submit-info">
                    @if($pendaftaran)
                        <strong>Simpan perubahan data</strong><br>
                        Data yang diperbarui akan kembali diverifikasi oleh panitia PPDB.
                    @else
                        <strong>Pastikan semua data sudah benar</strong><br>
                        Data yang disimpan akan diverifikasi oleh panitia PPDB sekolah.
                    @endif
                </div>
                <div class="submit-buttons">
                    <a href="{{ route('dashboard') }}" class="btn-cancel">&larr; Kembali</a>
                    <button type="submit" class="btn-submit">
                        {!! $pendaftaran ? '&#128190; Simpan Perubahan' : 'Simpan &amp; Lanjut Upload Berkas &rarr;' !!}
                    </button>
                </div>
            </div>

        </form>
    </main>
</div>

<!-- BOTTOM NAV - Mobile -->
<nav class="bottom-nav">
    <a href="{{ route('dashboard') }}" class="bn-item">
        <div class="bn-icon">&#127968;</div>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('form.pendaftaran') }}" class="bn-item active">
        <div class="bn-icon">&#128203;</div>
        <span>Daftar</span>
    </a>
    <a href="{{ route('upload.berkas') }}" class="bn-item">
        <div class="bn-icon">&#128193;</div>
        <span>Berkas</span>
    </a>
    <a href="{{ route('status.pendaftaran') }}" class="bn-item">
        <div class="bn-icon">&#128269;</div>
        <span>Status</span>
    </a>
    <a href="{{ route('pengumuman') }}" class="bn-item">
        <div class="bn-icon">&#128226;</div>
        <span>Info</span>
    </a>
</nav>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    /* ============================================================
       KONSTANTA USIA
    ============================================================ */
    const REF_DATE         = new Date('2026-07-01');
    const BATAS_LAHIR_MIN  = new Date('2018-07-02');
    const BATAS_LAHIR_MAKS = new Date('2020-07-01');
    const USIA_MIN_TAHUN   = 6;
    const USIA_MAKS_TAHUN  = 8;

    /* ============================================================
       1. HITUNG USIA OTOMATIS
    ============================================================ */
    function hitungUsiaPadaTanggal(tglLahir, tglAcuan) {
        let tahun = tglAcuan.getFullYear() - tglLahir.getFullYear();
        let bulan = tglAcuan.getMonth()    - tglLahir.getMonth();
        let hari  = tglAcuan.getDate()     - tglLahir.getDate();
        if (hari  < 0) bulan--;
        if (bulan < 0) { tahun--; bulan += 12; }
        return { tahun, bulan };
    }

    const tglLahirInput = document.getElementById('tanggal_lahir');
    const usiaInput     = document.getElementById('usia');
    const tglLahirGroup = tglLahirInput.closest('.field-group');

    function updateUsia() {
        if (!tglLahirInput.value) {
            usiaInput.value = '';
            usiaInput.className = 'form-control';
            tglLahirGroup.classList.remove('has-error', 'is-valid');
            tglLahirInput.setCustomValidity('');
            return;
        }
        const lahir = new Date(tglLahirInput.value);
        if (isNaN(lahir.getTime())) { usiaInput.value = ''; usiaInput.className = 'form-control'; return; }
        const { tahun, bulan } = hitungUsiaPadaTanggal(lahir, REF_DATE);
        if (tahun < 0) { usiaInput.value = 'Tanggal lahir tidak valid'; usiaInput.className = 'form-control'; return; }
        usiaInput.value = tahun + ' tahun ' + bulan + ' bulan';
        const terlalu_muda = lahir.getTime() > BATAS_LAHIR_MAKS.getTime();
        const terlalu_tua  = lahir.getTime() < BATAS_LAHIR_MIN.getTime();
        if (terlalu_muda) {
            tglLahirGroup.classList.add('has-error'); tglLahirGroup.classList.remove('is-valid');
            tglLahirInput.setCustomValidity('Calon siswa belum berusia ' + USIA_MIN_TAHUN + ' tahun pada 1 Juli 2026. Tanggal lahir paling lambat adalah 1 Juli 2020.');
            usiaInput.className = 'form-control';
        } else if (terlalu_tua) {
            tglLahirGroup.classList.add('has-error'); tglLahirGroup.classList.remove('is-valid');
            tglLahirInput.setCustomValidity('Calon siswa sudah berusia ' + USIA_MAKS_TAHUN + ' tahun atau lebih pada 1 Juli 2026. Tanggal lahir paling awal adalah 2 Juli 2018.');
            usiaInput.className = 'form-control';
        } else {
            tglLahirGroup.classList.remove('has-error'); tglLahirGroup.classList.add('is-valid');
            tglLahirInput.setCustomValidity('');
            usiaInput.className = 'form-control usia-valid';
        }
    }
    tglLahirInput.addEventListener('change', updateUsia);
    tglLahirInput.addEventListener('input',  updateUsia);
    if (tglLahirInput.value) updateUsia();

    /* ============================================================
       2. VALIDASI NIK / NO. KK
    ============================================================ */
    function bindDigitOnlyField(id, length, exact) {
        exact = (exact === undefined) ? true : exact;
        const el = document.getElementById(id);
        if (!el) return;
        const group = el.closest('.field-group');
        el.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, length);
            validate();
        });
        function validate() {
            const val = el.value;
            if (val === '' && !el.required) { group.classList.remove('has-error', 'is-valid'); el.setCustomValidity(''); return; }
            const ok = exact ? (val.length === length) : (val.length <= length);
            if (!ok || !/^\d+$/.test(val)) {
                group.classList.add('has-error'); group.classList.remove('is-valid');
                el.setCustomValidity('Harus ' + length + ' digit angka');
            } else {
                group.classList.remove('has-error'); group.classList.add('is-valid');
                el.setCustomValidity('');
            }
        }
        if (el.value) validate();
    }
    bindDigitOnlyField('nik',      16, true);
    bindDigitOnlyField('no_kk',    16, true);
    bindDigitOnlyField('nik_ayah', 16, true);
    bindDigitOnlyField('nik_ibu',  16, true);
    bindDigitOnlyField('kode_pos',  5, true);

    /* ============================================================
       3. VALIDASI NO. HP
    ============================================================ */
    (function () {
        const el    = document.getElementById('no_hp');
        const group = el.closest('.field-group');
        el.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);
            const ok = /^08[0-9]{8,11}$/.test(this.value);
            if (this.value === '') { group.classList.remove('has-error', 'is-valid'); el.setCustomValidity(''); }
            else if (!ok) { group.classList.add('has-error'); group.classList.remove('is-valid'); el.setCustomValidity('Nomor HP harus diawali 08 dan 10-13 digit'); }
            else { group.classList.remove('has-error'); group.classList.add('is-valid'); el.setCustomValidity(''); }
        });
        if (el.value) el.dispatchEvent(new Event('input'));
    })();

    /* ============================================================
       4. VALIDASI TAHUN LAHIR ORANG TUA
    ============================================================ */
    function bindTahunLahirOrtu(id) {
        const el    = document.getElementById(id);
        const group = el.closest('.field-group');
        const tahunSekarang = new Date().getFullYear();
        function validate() {
            if (el.value === '') { group.classList.remove('has-error', 'is-valid'); el.setCustomValidity(''); return; }
            const tahun = parseInt(el.value, 10);
            if (isNaN(tahun) || tahun < 1950 || tahun > tahunSekarang - 15) {
                group.classList.add('has-error'); group.classList.remove('is-valid');
                el.setCustomValidity('Tahun lahir tidak valid'); return;
            }
            if (tglLahirInput.value) {
                const selisih = new Date(tglLahirInput.value).getFullYear() - tahun;
                if (selisih < 14 || selisih > 60) {
                    group.classList.add('has-error'); group.classList.remove('is-valid');
                    el.setCustomValidity('Selisih usia tidak masuk akal'); return;
                }
            }
            group.classList.remove('has-error'); group.classList.add('is-valid');
            el.setCustomValidity('');
        }
        el.addEventListener('input', validate);
        tglLahirInput.addEventListener('change', validate);
        if (el.value) validate();
    }
    bindTahunLahirOrtu('tahun_lahir_ayah');
    bindTahunLahirOrtu('tahun_lahir_ibu');

    /* ============================================================
       5. VALIDASI NAMA
    ============================================================ */
    function bindNamaField(selector) {
        const el = document.querySelector(selector);
        if (!el) return;
        const group = el.closest('.field-group');
        el.addEventListener('input', function () {
            const ok = /^[A-Za-zÀ-ÖØ-öø-ÿ\s.'\-]{3,100}$/.test(this.value);
            if (this.value.trim() === '') { group.classList.remove('has-error', 'is-valid'); return; }
            ok ? (group.classList.remove('has-error'), group.classList.add('is-valid'))
               : (group.classList.add('has-error'),    group.classList.remove('is-valid'));
        });
    }
    bindNamaField('[name="nama_lengkap"]');
    bindNamaField('[name="nama_ayah"]');
    bindNamaField('[name="nama_ibu"]');

    /* ============================================================
       6. PETA + GEOCODING OTOMATIS
       - Sumber geocoding: Nominatim (OpenStreetMap) — gratis, tidak perlu API key
       - Query: alamat + desa + kecamatan + "Sumatera Utara Indonesia"
         (sekolah di Silangit, Tapanuli Utara, Sumatera Utara — di-bias-kan ke sana)
       - Debounce 900ms setelah user berhenti mengetik
       - Dropdown suggestion jika ada >1 hasil
       - Fallback: user klik/tap langsung di peta
    ============================================================ */
    const SEKOLAH_LAT = 2.2597;
    const SEKOLAH_LNG = 98.9916;
    // Bias geocoding ke area Tapanuli Utara, Sumatera Utara
    const GEOCODE_VIEWBOX = '98.0,-2.5,100.5,4.5'; // lon_min,lat_min,lon_max,lat_max (Sumatera Utara)
    const GEOCODE_COUNTRY = 'id';

    const savedLat  = {{ $pendaftaran->latitude  ?? 'null' }};
    const savedLng  = {{ $pendaftaran->longitude ?? 'null' }};
    const mapCenter = (savedLat && savedLng) ? [savedLat, savedLng] : [SEKOLAH_LAT, SEKOLAH_LNG];

    const map = L.map('map').setView(mapCenter, 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    setTimeout(function () { map.invalidateSize(); }, 200);
    window.addEventListener('resize', function () { map.invalidateSize(); });

    // Marker sekolah (merah)
    const sekolahIcon = L.divIcon({
        className: '',
        html: '<div style="background:#B71C1C;width:32px;height:32px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,.3)"></div>',
        iconSize: [32, 32], iconAnchor: [16, 32]
    });
    L.marker([SEKOLAH_LAT, SEKOLAH_LNG], { icon: sekolahIcon }).addTo(map)
        .bindPopup('<b>SDN 177047 Silangit</b><br>Lokasi sekolah tujuan').openPopup();

    // Marker rumah (hitam/gelap)
    const rumahIcon = L.divIcon({
        className: '',
        html: '<div style="background:#1C1C2E;width:32px;height:32px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,.3)"></div>',
        iconSize: [32, 32], iconAnchor: [16, 32]
    });

    let rumahMarker   = null;
    const gpsStatus   = document.getElementById('gpsStatus');
    const jarakField  = document.getElementById('jarak_rumah');
    const jarakGroup  = jarakField.closest('.field-group');
    const mapStatus   = document.getElementById('geocodeMapStatus');
    const spinner     = document.getElementById('geocodeSpinner');
    const dropdown    = document.getElementById('geocodeDropdown');

    /* --- helpers --- */
    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R    = 6371;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a    = Math.sin(dLat/2)**2
                   + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) * Math.sin(dLon/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function setMapStatus(msg, type) {
        // type: 'ok' | 'err' | 'info'
        mapStatus.textContent = msg;
        mapStatus.className   = 'geocode-map-status ' + (type || 'info');
    }

    function markLokasiOk() {
        jarakGroup.classList.remove('has-error');
        jarakGroup.classList.add('is-valid');
        jarakField.setCustomValidity('');
        gpsStatus.textContent  = '✓ Lokasi rumah berhasil dipilih. Geser marker jika kurang tepat.';
        gpsStatus.className    = 'gps-status gps-ok';
    }

    function pasangAtauGeserMarker(lat, lng, zoomLevel) {
        document.getElementById('latitude').value  = lat;
        document.getElementById('longitude').value = lng;

        if (rumahMarker) {
            rumahMarker.setLatLng([lat, lng]);
        } else {
            rumahMarker = L.marker([lat, lng], { icon: rumahIcon, draggable: true }).addTo(map);
            rumahMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                document.getElementById('latitude').value  = pos.lat;
                document.getElementById('longitude').value = pos.lng;
                const jarak = hitungJarak(pos.lat, pos.lng, SEKOLAH_LAT, SEKOLAH_LNG);
                jarakField.value = jarak.toFixed(2) + ' KM dari sekolah';
                markLokasiOk();
                setMapStatus('✓ Posisi marker diperbarui. Jarak: ' + jarak.toFixed(2) + ' KM.', 'ok');
            });
        }
        rumahMarker.bindPopup('<b>Lokasi Rumah Anda</b><br>Geser jika kurang tepat').openPopup();

        const jarak = hitungJarak(lat, lng, SEKOLAH_LAT, SEKOLAH_LNG);
        jarakField.value = jarak.toFixed(2) + ' KM dari sekolah';
        markLokasiOk();

        map.flyTo([lat, lng], zoomLevel || 16, { animate: true, duration: 1.2 });
    }

    // Load marker tersimpan (mode edit)
    if (savedLat && savedLng) {
        pasangAtauGeserMarker(savedLat, savedLng, 15);
        setMapStatus('✓ Lokasi dari data sebelumnya dimuat.', 'ok');
    }

    // Klik langsung di peta
    map.on('click', function (e) {
        pasangAtauGeserMarker(e.latlng.lat, e.latlng.lng, map.getZoom());
        setMapStatus('✓ Lokasi dipilih dari klik peta. Geser marker jika perlu.', 'ok');
        tutupDropdown();
    });

    /* ============================================================
       GEOCODING — Nominatim (OSM) dengan debounce
    ============================================================ */
    let geocodeTimer  = null;
    let geocodePending = false;
    const DEBOUNCE_MS  = 900;

    // Bangun query dari semua field alamat yang terisi
    function buildGeoQuery() {
        const alamat    = (document.getElementById('alamat').value    || '').trim();
        const desa      = (document.getElementById('desa').value      || '').trim();
        const kecamatan = (document.getElementById('kecamatan').value || '').trim();
        const kodePos   = (document.getElementById('kode_pos').value  || '').trim();

        // Butuh minimal desa atau kecamatan agar query tidak terlalu samar
        if (!desa && !kecamatan && !alamat) return null;

        const parts = [];
        if (alamat && alamat.length >= 5)   parts.push(alamat);
        if (desa    && desa.length >= 2)     parts.push(desa);
        if (kecamatan && kecamatan.length >= 2) parts.push(kecamatan);
        if (kodePos && kodePos.length === 5) parts.push(kodePos);
        // Tambahkan konteks provinsi agar hasil tidak nyasar
        parts.push('Sumatera Utara');
        parts.push('Indonesia');

        return parts.join(', ');
    }

    function tutupDropdown() {
        dropdown.classList.remove('open');
        dropdown.innerHTML = '';
    }

    function tampilkanSpinner(show) {
        if (show) spinner.classList.add('visible');
        else      spinner.classList.remove('visible');
    }

    async function jalankanGeocode(tampilDropdown) {
        const query = buildGeoQuery();
        if (!query) {
            setMapStatus('Isi desa/kecamatan terlebih dahulu.', 'info');
            return;
        }

        tampilkanSpinner(true);
        setMapStatus('Mencari lokasi…', 'info');
        tutupDropdown();
        geocodePending = true;

        try {
            const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=5&addressdetails=1'
                      + '&countrycodes=' + GEOCODE_COUNTRY
                      + '&viewbox=' + GEOCODE_VIEWBOX
                      + '&bounded=0'
                      + '&q=' + encodeURIComponent(query);

            const res  = await fetch(url, {
                headers: { 'Accept-Language': 'id', 'User-Agent': 'PPDB-SDN177047/1.0' }
            });
            const data = await res.json();

            tampilkanSpinner(false);
            geocodePending = false;

            if (!data || data.length === 0) {
                setMapStatus('⚠ Lokasi tidak ditemukan. Coba lengkapi nama desa/kecamatan, atau klik langsung di peta.', 'err');
                return;
            }

            if (data.length === 1 || !tampilDropdown) {
                // Langsung pasang marker ke hasil pertama (paling relevan)
                const r = data[0];
                pasangAtauGeserMarker(parseFloat(r.lat), parseFloat(r.lon), 16);
                setMapStatus('✓ Lokasi ditemukan: ' + (r.display_name.split(',').slice(0, 3).join(',')) + '. Geser marker jika perlu.', 'ok');
            } else {
                // Tampilkan dropdown pilihan
                tampilDropdown && tampilkanDropdown(data);
            }
        } catch (err) {
            tampilkanSpinner(false);
            geocodePending = false;
            setMapStatus('⚠ Gagal terhubung ke layanan geocoding. Klik langsung di peta sebagai alternatif.', 'err');
        }
    }

    function tampilkanDropdown(results) {
        dropdown.innerHTML = '';
        if (!results || results.length === 0) {
            dropdown.innerHTML = '<div class="geocode-no-result">Tidak ada hasil ditemukan</div>';
            dropdown.classList.add('open');
            return;
        }
        results.forEach(function (r) {
            const parts = r.display_name.split(',');
            const main  = parts[0].trim();
            const sub   = parts.slice(1, 4).join(',').trim();

            const item  = document.createElement('div');
            item.className = 'geocode-item';
            item.innerHTML = '<span class="geocode-item-icon">📍</span>'
                           + '<div class="geocode-item-text">'
                           + '<div class="geocode-item-main">' + main + '</div>'
                           + '<div class="geocode-item-sub">'  + sub  + '</div>'
                           + '</div>';
            item.addEventListener('click', function () {
                pasangAtauGeserMarker(parseFloat(r.lat), parseFloat(r.lon), 16);
                setMapStatus('✓ Lokasi dipilih: ' + main + '. Geser marker jika kurang tepat.', 'ok');
                tutupDropdown();
            });
            dropdown.appendChild(item);
        });
        dropdown.classList.add('open');
        setMapStatus('Ditemukan ' + results.length + ' hasil. Pilih lokasi yang paling sesuai.', 'info');
    }

    /* Tutup dropdown kalau klik di luar */
    document.addEventListener('click', function (e) {
        if (!e.target.closest('#alamatWrapper') && !e.target.closest('#geocodeDropdown')) {
            tutupDropdown();
        }
    });

    /* Debounce pada field alamat */
    document.getElementById('alamat').addEventListener('input', function () {
        clearTimeout(geocodeTimer);
        tutupDropdown();
        if (this.value.length < 8) { setMapStatus('Ketik alamat lebih lengkap…', 'info'); return; }
        setMapStatus('Menunggu Anda selesai mengetik…', 'info');
        geocodeTimer = setTimeout(function () { jalankanGeocode(true); }, DEBOUNCE_MS);
    });

    /* Debounce pada field desa (blur — setelah pindah field) */
    ['desa', 'kecamatan'].forEach(function (id) {
        document.getElementById(id).addEventListener('blur', function () {
            clearTimeout(geocodeTimer);
            if (document.getElementById('alamat').value.length >= 5 ||
                document.getElementById('desa').value.length  >= 2  ||
                document.getElementById('kecamatan').value.length >= 2) {
                geocodeTimer = setTimeout(function () { jalankanGeocode(true); }, 400);
            }
        });
    });

    /* Tombol manual "Cari Lokasi di Peta" */
    document.getElementById('btnCariLokasi').addEventListener('click', function () {
        clearTimeout(geocodeTimer);
        jalankanGeocode(true);
    });

    /* ============================================================
       7. SUBMIT — validasi sisi klien
    ============================================================ */
    document.getElementById('formPendaftaran').addEventListener('submit', function (e) {
        const latVal = document.getElementById('latitude').value;
        const lngVal = document.getElementById('longitude').value;

        tutupDropdown();

        if (!latVal || !lngVal) {
            jarakField.setCustomValidity('Titik lokasi rumah wajib dipilih di peta sebelum menyimpan form.');
            jarakGroup.classList.add('has-error');
        } else {
            jarakField.setCustomValidity('');
        }

        if (!this.checkValidity()) {
            e.preventDefault();
            this.reportValidity();
            this.querySelectorAll(':invalid').forEach(function (el) {
                const group = el.closest('.field-group');
                if (group) group.classList.add('has-error');
            });
            if (!latVal || !lngVal) {
                document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                const firstError = this.querySelector('.has-error');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
</script>
</body>
</html>