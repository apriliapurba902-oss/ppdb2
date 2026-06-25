<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin &ndash; PPDB SDN 177047 Silangit</title>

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
            --purple:       #7c3aed;
            --purple-light: #f3e8fd;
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
            overflow: hidden;
        }
        .sidebar-header {
            background: var(--red);
            padding: 28px 24px 22px;
            position: relative;
            flex-shrink: 0;
        }
        .sidebar-logo {
            width: 52px; height: 52px; background: white;
            border-radius: 14px; display: flex; align-items: center;
            justify-content: center; font-family: 'DM Serif Display', serif;
            font-size: 22px; color: var(--red); margin-bottom: 14px;
            border: 2px solid rgba(255,255,255,.25); overflow: hidden;
        }
        .sidebar-logo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .sidebar-header h3 { font-size: 12px; font-weight: 700; color: white; line-height: 1.5; letter-spacing: .4px; }
        .sidebar-header p  { font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 3px; }
        .close-btn {
            position: absolute; top: 18px; right: 18px;
            width: 30px; height: 30px;
            background: rgba(255,255,255,0.15); border: none; border-radius: 8px;
            color: white; font-size: 14px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
        }
        .close-btn:hover { background: rgba(255,255,255,0.3); }
        .sidebar-nav { flex: 1; padding: 14px 12px; overflow-y: auto; }
        .nav-label {
            font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.3);
            letter-spacing: 1.3px; text-transform: uppercase; padding: 12px 12px 7px;
        }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 11px;
            color: rgba(255,255,255,0.65); text-decoration: none;
            padding: 10px 13px; border-radius: 10px;
            font-size: 13.5px; font-weight: 500; transition: all .2s; margin-bottom: 2px;
        }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-nav a.active { background: var(--red); color: white; }
        .nav-icon {
            width: 30px; height: 30px; background: rgba(255,255,255,0.08);
            border-radius: 8px; display: flex; align-items: center;
            justify-content: center; font-size: 14px; flex-shrink: 0;
        }
        .sidebar-nav a.active .nav-icon { background: rgba(255,255,255,0.2); }
        .sidebar-logout { padding: 0 12px 8px; flex-shrink: 0; }
        .sidebar-logout form button {
            display: flex; align-items: center; gap: 11px; width: 100%;
            color: rgba(255,255,255,0.65); background: none; border: none;
            padding: 10px 13px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px; font-weight: 500;
            cursor: pointer; transition: all .2s; text-align: left;
        }
        .sidebar-logout form button:hover { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        .user-badge { display: flex; align-items: center; gap: 11px; }
        .user-avatar {
            width: 36px; height: 36px; background: var(--red); border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: white; font-size: 14px; flex-shrink: 0;
        }
        .user-info small { display: block; font-size: 10px; color: rgba(255,255,255,0.4); }
        .user-info span  { font-size: 13px; color: rgba(255,255,255,0.85); font-weight: 600; }

        /* ─── TOPBAR ─── */
        .topbar {
            position: sticky; top: 0; margin-left: 280px;
            width: calc(100% - 280px);
            background: rgba(247,247,251,0.92); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line);
            z-index: 100; padding: 0 32px; height: 64px;
            display: flex; align-items: center; gap: 16px;
        }
        .menu-btn {
            display: none; width: 40px; height: 40px;
            border: 1px solid var(--line); background: white;
            border-radius: 10px; cursor: pointer;
            align-items: center; justify-content: center;
            font-size: 18px; box-shadow: var(--shadow);
            transition: all .2s; flex-shrink: 0;
        }
        .menu-btn:hover { border-color: var(--red); color: var(--red); }
        .topbar-title { font-size: 16px; font-weight: 700; color: var(--ink); }
        .topbar-sub   { font-size: 11px; color: var(--ink-soft); margin-top: 1px; }
        .topbar-right { margin-left: auto; display: flex; align-items: center; gap: 10px; }
        .badge-admin {
            background: var(--ink); color: white; font-size: 11px;
            font-weight: 700; padding: 5px 12px; border-radius: 20px; letter-spacing: .3px;
        }
        .badge-year {
            background: var(--red-light); color: var(--red); font-size: 11px;
            font-weight: 700; padding: 5px 12px; border-radius: 20px;
            border: 1px solid rgba(192,57,43,0.2);
        }

        /* ─── MAIN ─── */
        .main { margin-left: 280px; padding: 32px; }

        /* ─── HERO ─── */
        .page-hero {
            background: linear-gradient(135deg, var(--ink) 0%, #2d2d52 100%);
            border-radius: 20px; padding: 32px 40px; margin-bottom: 28px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 24px; overflow: hidden; position: relative;
            animation: fadeUp .4s ease both;
        }
        .page-hero::before {
            content: ''; position: absolute; top: -50px; right: -50px;
            width: 220px; height: 220px; border-radius: 50%;
            background: rgba(192,57,43,0.12); pointer-events: none;
        }
        .hero-text p  { color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 6px; }
        .hero-text h1 { font-family: 'DM Serif Display', serif; font-size: 26px; color: white; line-height: 1.2; }
        .hero-greeting {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 30px; padding: 4px 13px; margin-bottom: 12px;
            font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.85);
        }
        .hero-badges { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 16px; }
        .hero-badge {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 8px; padding: 6px 14px;
            font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.8);
            display: flex; align-items: center; gap: 6px;
        }
        .hero-badge span { color: white; font-weight: 800; }

        /* ─── STATS ─── */
        .stats-row {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 18px; margin-bottom: 28px;
        }
        .stat-card {
            background: white; border-radius: 18px; padding: 20px 22px;
            box-shadow: var(--shadow); display: flex; align-items: center; gap: 14px;
            animation: fadeUp .4s ease both; border-left: 4px solid transparent;
        }
        .stat-card:nth-child(1) { border-color: var(--blue);   animation-delay: .04s; }
        .stat-card:nth-child(2) { border-color: var(--gold);   animation-delay: .08s; }
        .stat-card:nth-child(3) { border-color: var(--green);  animation-delay: .12s; }
        .stat-card:nth-child(4) { border-color: var(--red);    animation-delay: .16s; }
        .stat-card:nth-child(5) { border-color: var(--purple); animation-delay: .20s; }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .stat-icon.blue   { background: var(--blue-light); }
        .stat-icon.gold   { background: #fdf6e3; }
        .stat-icon.green  { background: var(--green-light); }
        .stat-icon.red    { background: var(--red-light); }
        .stat-icon.purple { background: var(--purple-light); }
        .stat-label {
            font-size: 11px; font-weight: 700; color: var(--ink-soft);
            letter-spacing: .5px; text-transform: uppercase; margin-bottom: 3px;
        }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--ink); line-height: 1; }

        /* ─── FILTER BAR ─── */
        .filter-bar {
            background: white; border-radius: 16px; padding: 16px 22px;
            box-shadow: var(--shadow); margin-bottom: 20px;
            display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
        }
        .filter-bar-title { font-size: 13px; font-weight: 700; color: var(--ink); margin-right: 4px; flex-shrink: 0; }
        .filter-btn {
            padding: 7px 16px; border-radius: 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px; font-weight: 600;
            border: 1.5px solid var(--line); background: white;
            color: var(--ink-soft); cursor: pointer; transition: all .2s;
        }
        .filter-btn:hover  { border-color: var(--red); color: var(--red); }
        .filter-btn.active { background: var(--red); border-color: var(--red); color: white; }
        .search-wrap { margin-left: auto; position: relative; }
        .search-input {
            padding: 8px 14px 8px 36px; border: 1.5px solid var(--line);
            border-radius: 10px; font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; color: var(--ink); background: #fafafa;
            outline: none; width: 220px; transition: all .2s;
        }
        .search-input:focus {
            border-color: var(--red); background: white;
            box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
        }
        .search-icon {
            position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
            font-size: 14px; color: var(--ink-soft); pointer-events: none;
        }

        /* ─── TABLE CARD ─── */
        .table-card {
            background: white; border-radius: 20px; box-shadow: var(--shadow);
            overflow: hidden; animation: fadeUp .4s ease .2s both;
        }
        .table-card-header {
            padding: 20px 26px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .table-card-header-left { display: flex; align-items: center; gap: 13px; }
        .header-icon {
            width: 40px; height: 40px; background: var(--red-light);
            border-radius: 11px; display: flex; align-items: center;
            justify-content: center; font-size: 18px; flex-shrink: 0;
        }
        .table-card-header h4 { font-size: 15px; font-weight: 700; color: var(--ink); }
        .table-card-header p  { font-size: 12px; color: var(--ink-soft); margin-top: 1px; }
        .export-btn {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--ink); color: white; border: none;
            padding: 9px 18px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px; font-weight: 700; cursor: pointer;
            transition: all .2s; text-decoration: none; white-space: nowrap;
        }
        .export-btn:hover { background: var(--red); color: white; }

        /* ─── TABLE ─── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #f8f8fc; color: var(--ink-soft);
            font-size: 11px; font-weight: 700; letter-spacing: .8px;
            text-transform: uppercase; padding: 13px 16px;
            text-align: left; border-bottom: 2px solid var(--line); white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid var(--line); transition: background .15s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fafafe; }
        tbody td { padding: 14px 16px; font-size: 13.5px; color: var(--ink); vertical-align: middle; }
        .td-name { font-weight: 700; color: var(--ink); }
        .td-nik  { font-size: 12px; color: var(--ink-soft); font-family: monospace; letter-spacing: .5px; }
        .td-num  { font-weight: 600; }

        /* ─── RANK BADGE ─── */
        .rank-badge {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 800; margin: 0 auto;
        }
        .rank-badge.gold   { background: #fef9e7; color: #d4a843; border: 1.5px solid #f6e05e; }
        .rank-badge.silver { background: #f5f5f8; color: #718096; border: 1.5px solid #e2e8f0; }
        .rank-badge.bronze { background: #fef3ec; color: #c05621; border: 1.5px solid #fed7aa; }
        .rank-badge.normal { background: #f7f7fb; color: var(--ink-soft); border: 1.5px solid var(--line); }

        /* ─── USIA BADGE ─── */
        .usia-warning {
            display: inline-flex; align-items: center; gap: 4px;
            background: #fff3cd; border: 1px solid #ffc107;
            border-radius: 6px; padding: 2px 8px;
            font-size: 11px; font-weight: 700; color: #856404;
        }

        /* ─── PILLS ─── */
        .pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 11px; border-radius: 20px;
            font-size: 11px; font-weight: 700; letter-spacing: .2px; white-space: nowrap;
        }
        .pill.menunggu   { background: #fdf6e3; color: #b7791f; border: 1px solid #f6e05e; }
        .pill.verifikasi { background: var(--blue-light); color: var(--blue); border: 1px solid #bfdbfe; }
        .pill.diterima   { background: var(--green-light); color: var(--green); border: 1px solid #9ae6b4; }
        .pill.ditolak    { background: var(--red-light); color: var(--red); border: 1px solid #feb2b2; }
        .pill.cadangan   { background: var(--purple-light); color: var(--purple); border: 1px solid #d8b4fe; }

        .btn-detail {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--ink); color: white; border: none;
            padding: 7px 14px; border-radius: 9px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12px; font-weight: 600; cursor: pointer;
            transition: all .2s; text-decoration: none; white-space: nowrap;
        }
        .btn-detail:hover { background: var(--red); color: white; }

        .table-empty { text-align: center; padding: 52px 24px; }
        .table-empty-icon {
            width: 64px; height: 64px; background: var(--red-light);
            border-radius: 18px; display: flex; align-items: center;
            justify-content: center; font-size: 28px; margin: 0 auto 16px;
        }
        .table-empty p { font-size: 14px; color: var(--ink-soft); margin-top: 6px; }

        /* ─── MODAL ─── */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(26,26,46,0.6);
            backdrop-filter: blur(6px); z-index: 3000;
            display: none; align-items: flex-start; justify-content: center;
            padding: 24px; overflow-y: auto;
        }
        .modal-overlay.show { display: flex; }
        .modal-box {
            background: white; border-radius: 22px; width: 100%; max-width: 860px;
            box-shadow: var(--shadow-lg); animation: fadeUp .3s ease; margin: auto;
        }
        .modal-header {
            padding: 22px 28px 18px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
        }
        .modal-header-left { display: flex; align-items: center; gap: 13px; }
        .modal-avatar {
            width: 44px; height: 44px; background: var(--red); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; color: white; font-size: 18px; flex-shrink: 0;
        }
        .modal-name { font-size: 16px; font-weight: 700; color: var(--ink); }
        .modal-sub  { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }
        .modal-close {
            width: 34px; height: 34px; background: var(--bg); border: none;
            border-radius: 9px; font-size: 15px; cursor: pointer;
            transition: background .2s; display: flex; align-items: center;
            justify-content: center; flex-shrink: 0;
        }
        .modal-close:hover { background: var(--red-light); color: var(--red); }

        .modal-body { padding: 26px 28px; }
        .modal-tabs {
            display: flex; gap: 6px; margin-bottom: 22px;
            border-bottom: 2px solid var(--line); padding-bottom: 0;
        }
        .modal-tab {
            padding: 9px 18px; font-size: 13px; font-weight: 600;
            color: var(--ink-soft); background: none; border: none;
            cursor: pointer; border-bottom: 3px solid transparent;
            margin-bottom: -2px; transition: all .2s; border-radius: 0;
        }
        .modal-tab:hover  { color: var(--ink); }
        .modal-tab.active { color: var(--red); border-bottom-color: var(--red); }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }

        .data-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px 28px; }
        .data-item label {
            display: block; font-size: 10px; font-weight: 700;
            color: var(--ink-soft); letter-spacing: .9px;
            text-transform: uppercase; margin-bottom: 3px;
        }
        .data-item span { font-size: 14px; font-weight: 600; color: var(--ink); }
        .col-full-grid { grid-column: 1 / -1; }
        .section-head {
            font-size: 11px; font-weight: 700; color: var(--ink-soft);
            letter-spacing: 1px; text-transform: uppercase;
            padding: 14px 0 10px; grid-column: 1 / -1;
            border-top: 1px solid var(--line); margin-top: 6px;
        }
        .section-head:first-child { border-top: none; padding-top: 0; }

        /* ─── BERKAS ─── */
        .berkas-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .berkas-card {
            border: 1.5px solid var(--line); border-radius: 14px;
            padding: 18px; background: #fafafa; transition: all .2s;
        }
        .berkas-card:hover { border-color: var(--red); background: var(--red-light); }
        .berkas-card.empty { opacity: .5; pointer-events: none; background: #f5f5f8; }
        .berkas-icon { font-size: 28px; margin-bottom: 10px; }
        .berkas-name { font-size: 13px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
        .berkas-status {
            font-size: 11px; font-weight: 600; margin-bottom: 12px;
            display: flex; align-items: center; gap: 5px;
        }
        .berkas-status.ada    { color: var(--green); }
        .berkas-status.kosong { color: var(--ink-soft); }
        .berkas-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn-lihat {
            display: inline-flex; align-items: center; gap: 5px;
            background: var(--ink); color: white; border: none;
            padding: 7px 13px; border-radius: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px; font-weight: 600; cursor: pointer;
            transition: all .2s; text-decoration: none;
        }
        .btn-lihat:hover { background: var(--red); color: white; }
        .btn-unduh {
            display: inline-flex; align-items: center; gap: 5px;
            background: var(--green-light); color: var(--green);
            border: 1px solid #9ae6b4; padding: 7px 13px; border-radius: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px; font-weight: 600; cursor: pointer;
            transition: all .2s; text-decoration: none;
        }
        .btn-unduh:hover { background: var(--green); color: white; border-color: var(--green); }

        /* ─── VERIF ACTIONS ─── */
        .verif-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-terima {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--green); color: white; border: none;
            padding: 12px 24px; border-radius: var(--radius);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .25s; flex: 1; justify-content: center;
        }
        .btn-terima:hover { background: #1e5237; transform: translateY(-1px); }
        .btn-tolak {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--red-light); color: var(--red);
            border: 1.5px solid var(--red); padding: 12px 24px;
            border-radius: var(--radius); font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .25s; flex: 1; justify-content: center;
        }
        .btn-tolak:hover { background: var(--red); color: white; transform: translateY(-1px); }
        .btn-verif {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--blue-light); color: var(--blue);
            border: 1.5px solid #bfdbfe; padding: 12px 24px;
            border-radius: var(--radius); font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .25s; flex: 1; justify-content: center;
        }
        .btn-verif:hover { background: var(--blue); color: white; border-color: var(--blue); transform: translateY(-1px); }
        .btn-cadangan {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--purple-light); color: var(--purple);
            border: 1.5px solid #d8b4fe; padding: 12px 24px;
            border-radius: var(--radius); font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .25s; flex: 1; justify-content: center;
        }
        .btn-cadangan:hover { background: var(--purple); color: white; border-color: var(--purple); transform: translateY(-1px); }

        /* ─── ALERT ─── */
        .alert {
            padding: 13px 18px; border-radius: var(--radius);
            font-size: 13px; font-weight: 500; margin-bottom: 22px;
            border: 1.5px solid; display: flex; align-items: center; gap: 9px;
        }
        .alert-success { background: var(--green-light); color: var(--green); border-color: #9ae6b4; }

        /* ─── PAGINATION ─── */
        .pagination-wrap {
            padding: 18px 26px; border-top: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between;
            font-size: 13px; color: var(--ink-soft); flex-wrap: wrap; gap: 12px;
        }

        /* ─── LIGHTBOX ─── */
        .lightbox-overlay {
            position: fixed; inset: 0; z-index: 4000;
            background: rgba(8, 8, 18, 0.95);
            backdrop-filter: blur(10px);
            display: none;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }
        .lightbox-overlay.show { display: flex; }

        .lightbox-topbar {
            width: 100%; max-width: 1000px;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 16px; flex-shrink: 0;
        }
        .lightbox-btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.12);
            border: 1.5px solid rgba(255,255,255,0.22);
            color: white; padding: 9px 20px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .2s; white-space: nowrap;
        }
        .lightbox-btn-back:hover {
            background: rgba(255,255,255,0.22);
            border-color: rgba(255,255,255,0.4);
        }
        .lightbox-label {
            flex: 1; color: rgba(255,255,255,0.75);
            font-size: 13px; font-weight: 600;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .lightbox-btn-unduh {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(39,103,73,0.35);
            border: 1.5px solid rgba(154,230,180,0.35);
            color: #9ae6b4; padding: 9px 18px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .2s; text-decoration: none; white-space: nowrap;
        }
        .lightbox-btn-unduh:hover {
            background: var(--green); color: white; border-color: var(--green);
        }
        .lightbox-btn-close {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.1);
            border: 1.5px solid rgba(255,255,255,0.2);
            border-radius: 10px; color: white; font-size: 16px;
            cursor: pointer; transition: all .2s;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .lightbox-btn-close:hover {
            background: rgba(192,57,43,0.5); border-color: var(--red);
        }

        .lightbox-content {
            width: 100%; max-width: 1000px;
            flex: 1; min-height: 0;
            border-radius: 16px; overflow: hidden;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            position: relative;
        }
        .lightbox-img {
            max-width: 100%; max-height: 100%;
            object-fit: contain; border-radius: 12px;
            display: none;
        }
        .lightbox-iframe {
            width: 100%; height: 100%; min-height: 520px;
            border: none; border-radius: 12px;
            display: none;
        }
        .lightbox-nopreview {
            display: none; text-align: center; padding: 48px 24px;
        }
        .lightbox-nopreview-icon {
            font-size: 52px; margin-bottom: 16px;
        }
        .lightbox-nopreview h3 {
            font-size: 16px; font-weight: 700;
            color: white; margin-bottom: 8px;
        }
        .lightbox-nopreview p {
            font-size: 13px; color: rgba(255,255,255,0.5); margin-bottom: 20px;
        }

        /* ─── ANIMATION ─── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── RESPONSIVE ─── */
        @media (max-width: 992px) {
            .sidebar { left: -280px; }
            .sidebar.active { left: 0; }
            .topbar { margin-left: 0; width: 100%; }
            .main { margin-left: 0; }
            .menu-btn { display: flex; }
        }
        @media (max-width: 900px) {
            .stats-row { grid-template-columns: 1fr 1fr; }
            .berkas-grid { grid-template-columns: 1fr; }
            .data-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .main { padding: 18px 14px 48px; }
            .topbar { padding: 0 14px; }
            .stats-row { grid-template-columns: 1fr; }
            .page-hero { padding: 22px; }
            .hero-text h1 { font-size: 20px; }
            .search-wrap { margin-left: 0; width: 100%; }
            .search-input { width: 100%; }
            .verif-actions { flex-direction: column; }
            .modal-tabs { overflow-x: auto; }
            .modal-tab { white-space: nowrap; }
            .lightbox-topbar { flex-wrap: wrap; }
            .lightbox-label { order: 3; flex-basis: 100%; }
        }
    </style>
</head>
<body>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <button class="close-btn" onclick="toggleSidebar()">&#x2715;</button>
        <div class="sidebar-logo">
            <img
                src="{{ asset('images/logo_sd.jpg') }}"
                alt="Logo SDN 177047"
                onerror="this.style.display='none'; this.parentElement.textContent='SD';"
            >
        </div>
        <h3>ADMIN &ndash; SDN 177047 SILANGIT</h3>
        <p>Panel Manajemen PPDB</p>
    </div>

    <div class="sidebar-nav">
        <div class="nav-label">Manajemen</div>
        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">&#x1F4CA;</span> Dashboard
        </a>
        <a href="{{ route('admin.pendaftar') }}"
           class="{{ request()->routeIs('admin.pendaftar') ? 'active' : '' }}">
            <span class="nav-icon">&#x1F465;</span> Data Pendaftar
        </a>
        <a href="{{ route('admin.verifikasi') }}"
           class="{{ request()->routeIs('admin.verifikasi') ? 'active' : '' }}">
            <span class="nav-icon">&#x2705;</span> Verifikasi Berkas
        </a>
        <a href="{{ route('admin.pengumuman') }}"
           class="{{ request()->routeIs('admin.pengumuman') ? 'active' : '' }}">
            <span class="nav-icon">&#x1F4E2;</span> Pengumuman
        </a>

        <div class="nav-label">Laporan</div>
        <a href="{{ route('admin.export') }}"
           class="{{ request()->routeIs('admin.export') ? 'active' : '' }}">
            <span class="nav-icon">&#x1F4E5;</span> Export Data
        </a>
        <a href="{{ route('admin.pengaturan') }}"
           class="{{ request()->routeIs('admin.pengaturan') ? 'active' : '' }}">
            <span class="nav-icon">&#x2699;&#xFE0F;</span> Pengaturan
        </a>
    </div>

    <div class="sidebar-logout">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">
                <span class="nav-icon">&#x1F6AA;</span> Logout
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

<header class="topbar">
    <button class="menu-btn" onclick="toggleSidebar()">&#9776;</button>
    <div>
        <div class="topbar-title">Dashboard Admin</div>
        <div class="topbar-sub">PPDB SDN 177047 Silangit</div>
    </div>
    <div class="topbar-right">
        <span class="badge-admin">Admin</span>
        <span class="badge-year">2026/2027</span>
    </div>
</header>

<main class="main">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        /*
        |----------------------------------------------------------------------
        | VARIABEL DASAR
        |----------------------------------------------------------------------
        */
        $jam     = (int) now()->setTimezone('Asia/Jakarta')->format('H');
        $sapaan  = $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
        $diterima = $pendaftaran->where('status', 'Diterima')->count();
        $ditolak  = $pendaftaran->where('status', 'Ditolak')->count();
        $cadangan = $pendaftaran->where('status', 'Cadangan')->count();

        /*
        |----------------------------------------------------------------------
        | SISTEM URUTAN SELEKSI — SKOR TERTIMBANG (tidak ditampilkan ke user)
        |
        | Bobot  : Usia 60% + Jarak 40%
        | Syarat : Usia minimal 6 tahun per 1 Juli 2026
        |----------------------------------------------------------------------
        */
        $refDate    = \Carbon\Carbon::parse('2026-07-01');
        $bobotUsia  = 0.60;
        $bobotJarak = 0.40;

        $parseJarak = function ($val) {
            if ($val === null || $val === '') return null;
            if (is_numeric($val)) return (float) $val;
            if (preg_match('/-?\d+(?:[.,]\d+)?/', (string) $val, $m)) {
                return (float) str_replace(',', '.', $m[0]);
            }
            return null;
        };

        $semuaProcessed = $pendaftaran->map(function ($item) use ($refDate, $parseJarak) {
            $item->usia_hitung = (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate);
            $item->jarak_num   = $parseJarak($item->jarak);
            return $item;
        });

        $lolos      = $semuaProcessed->filter(fn($item) => $item->usia_hitung >= 6)->values();
        $tidakLolos = $semuaProcessed->filter(fn($item) => $item->usia_hitung < 6)->values();

        $usiaMin      = $lolos->min('usia_hitung')                          ?? 0;
        $usiaMax      = $lolos->max('usia_hitung')                          ?? 0;
        $jarakMin     = $lolos->whereNotNull('jarak_num')->min('jarak_num') ?? 0;
        $jarakMax     = $lolos->whereNotNull('jarak_num')->max('jarak_num') ?? 0;
        $rentangUsia  = ($usiaMax  - $usiaMin)  > 0 ? ($usiaMax  - $usiaMin)  : 1;
        $rentangJarak = ($jarakMax - $jarakMin) > 0 ? ($jarakMax - $jarakMin) : 1;

        $lolos = $lolos->map(function ($item) use (
            $usiaMin, $rentangUsia,
            $jarakMin, $rentangJarak,
            $bobotUsia, $bobotJarak
        ) {
            $skorUsia  = ($item->usia_hitung - $usiaMin) / $rentangUsia;
            $skorJarak = $item->jarak_num !== null
                ? 1 - (($item->jarak_num - $jarakMin) / $rentangJarak)
                : 0;
            $item->skor_total = ($skorUsia * $bobotUsia) + ($skorJarak * $bobotJarak);
            return $item;
        })->sortByDesc('skor_total')->values();

        $tidakLolos = $tidakLolos->map(function ($item) {
            $item->skor_total = 0;
            return $item;
        })->sortBy(fn($item) => $item->jarak_num ?? PHP_FLOAT_MAX)->values();

        $displayed  = $lolos->concat($tidakLolos);
        $totalLolos = $lolos->count();
        $totalTidak = $tidakLolos->count();
    @endphp

    {{-- ─── HERO ─── --}}
    <div class="page-hero">
        <div class="hero-text">
            <div class="hero-greeting">{{ $sapaan }}, Admin!</div>
            <h1>Panel Manajemen PPDB</h1>
            <p>SDN 177047 Silangit &mdash; Tahun Ajaran 2026/2027</p>
            <div class="hero-badges">
                <div class="hero-badge">Total Daftar: <span>{{ $total }}</span></div>
                <div class="hero-badge">Diverifikasi: <span>{{ $verifikasi }}</span></div>
                <div class="hero-badge">Menunggu: <span>{{ $belum }}</span></div>
                <div class="hero-badge">Diterima: <span>{{ $diterima }}</span></div>
                <div class="hero-badge">Cadangan: <span>{{ $cadangan }}</span></div>
            </div>
        </div>
    </div>

    {{-- ─── STATS ─── --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">&#x1F465;</div>
            <div>
                <div class="stat-label">Total Pendaftar</div>
                <div class="stat-value">{{ $total }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold">&#x23F3;</div>
            <div>
                <div class="stat-label">Menunggu Verifikasi</div>
                <div class="stat-value">{{ $belum }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">&#x2705;</div>
            <div>
                <div class="stat-label">Sudah Diverifikasi</div>
                <div class="stat-value">{{ $verifikasi }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">&#x1F389;</div>
            <div>
                <div class="stat-label">Diterima</div>
                <div class="stat-value">{{ $diterima }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">&#x1F516;</div>
            <div>
                <div class="stat-label">Cadangan</div>
                <div class="stat-value">{{ $cadangan }}</div>
            </div>
        </div>
    </div>

    {{-- ─── FILTER ─── --}}
    <div class="filter-bar">
        <span class="filter-bar-title">Filter:</span>
        <button class="filter-btn active" onclick="filterTable('semua', this)">Semua ({{ $total }})</button>
        <button class="filter-btn" onclick="filterTable('Menunggu', this)">Menunggu ({{ $belum }})</button>
        <button class="filter-btn" onclick="filterTable('Diverifikasi', this)">Diverifikasi ({{ $verifikasi }})</button>
        <button class="filter-btn" onclick="filterTable('Diterima', this)">Diterima ({{ $diterima }})</button>
        <button class="filter-btn" onclick="filterTable('Cadangan', this)">Cadangan ({{ $cadangan }})</button>
        <button class="filter-btn" onclick="filterTable('Ditolak', this)">Ditolak ({{ $ditolak }})</button>
        <div class="search-wrap">
            <span class="search-icon">&#x1F50D;</span>
            <input
                type="text"
                id="search-input"
                class="search-input"
                placeholder="Cari nama atau NIK..."
                oninput="searchTable(this.value)"
            >
        </div>
    </div>

    {{-- ─── TABLE ─── --}}
    <div class="table-card">
        <div class="table-card-header">
            <div class="table-card-header-left">
                <div class="header-icon">&#x1F4CB;</div>
                <div>
                    <h4>Data Semua Pendaftar</h4>
                    <p>Diurutkan berdasarkan prioritas: usia tertua dan jarak terdekat ke sekolah</p>
                </div>
            </div>
            <a href="{{ route('admin.export') }}" class="export-btn">Export Excel</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:44px;">No</th>
                        <th>Nama Lengkap</th>
                        <th>NIK</th>
                        <th>Usia</th>
                        <th>Jarak</th>
                        <th>Tgl. Daftar</th>
                        <th>Status</th>
                        <th style="width:90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel-body">
                    @forelse($displayed as $item)
                        @php
                            $rankDisplay = $loop->iteration;
                            $memenuhi    = $item->usia_hitung >= 6;
                            $st          = strtolower($item->status);
                        @endphp
                        <tr
                            data-status="{{ $item->status }}"
                            data-search="{{ strtolower($item->nama_lengkap . ' ' . $item->nik) }}"
                            style="{{ !$memenuhi ? 'opacity:0.7;background:#fffbf0;' : '' }}"
                        >
                            <td style="text-align:center;">
                                @if(!$memenuhi)
                                    <span title="Belum memenuhi syarat usia">&#x26A0;&#xFE0F;</span>
                                @elseif($rankDisplay == 1)
                                    <div class="rank-badge gold">&#x1F947;</div>
                                @elseif($rankDisplay == 2)
                                    <div class="rank-badge silver">&#x1F948;</div>
                                @elseif($rankDisplay == 3)
                                    <div class="rank-badge bronze">&#x1F949;</div>
                                @else
                                    <div class="rank-badge normal">{{ $rankDisplay }}</div>
                                @endif
                            </td>

                            <td>
                                <div class="td-name">{{ $item->nama_lengkap }}</div>
                                <div class="td-nik">{{ $item->nik }}</div>
                            </td>

                            <td class="td-nik">{{ $item->nik }}</td>

                            <td class="td-num">
                                @if($memenuhi)
                                    {{ $item->usia_hitung }} thn
                                @else
                                    <span class="usia-warning" title="Syarat usia minimal 6 tahun per 1 Juli 2026">
                                        &#x26A0; {{ $item->usia_hitung }} thn
                                    </span>
                                @endif
                            </td>

                            <td class="td-num">
                                @if($item->jarak_num !== null)
                                    {{ number_format($item->jarak_num, 1) }} km
                                @else
                                    <span style="color:var(--ink-soft);font-size:12px;">&mdash;</span>
                                @endif
                            </td>

                            <td style="font-size:12px; color:var(--ink-soft);">
                                {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMM YYYY') }}
                            </td>

                            <td>
                                @if($st === 'diterima')         <span class="pill diterima">Diterima</span>
                                @elseif($st === 'ditolak')      <span class="pill ditolak">Ditolak</span>
                                @elseif($st === 'diverifikasi') <span class="pill verifikasi">Diverifikasi</span>
                                @elseif($st === 'cadangan')     <span class="pill cadangan">Cadangan</span>
                                @else                           <span class="pill menunggu">Menunggu</span>
                                @endif
                            </td>

                            <td>
                                <button class="btn-detail" onclick="bukaDetail({{ $item->id }})">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="table-empty">
                                    <div class="table-empty-icon">&#x1F4ED;</div>
                                    <strong>Belum ada pendaftar</strong>
                                    <p>Data pendaftar akan muncul di sini setelah calon siswa mengisi formulir.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            <span>
                Menampilkan <strong>{{ $displayed->count() }}</strong> dari <strong>{{ $total }}</strong> pendaftar
                &mdash;
                <span style="color:var(--green);font-weight:700;">{{ $totalLolos }} memenuhi syarat usia</span>
                @if($totalTidak > 0)
                    &mdash;
                    <span style="color:#b7791f;font-weight:700;">{{ $totalTidak }} belum cukup usia</span>
                @endif
            </span>
        </div>
    </div>

</main>

{{-- ─── DATA STORE TERSEMBUNYI UNTUK JS ─── --}}
<div id="data-store" style="display:none;" aria-hidden="true">
    @foreach($displayed as $item)
        @php
            $usiaTahunModal = (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate);
            $usiaBulanModal = \Carbon\Carbon::parse($item->tanggal_lahir)->diff($refDate)->m;
        @endphp
        <div class="pendaftar-data"
             data-id="{{ $item->id }}"
             data-nama="{{ e($item->nama_lengkap) }}"
             data-nik="{{ e($item->nik) }}"
             data-kk="{{ e($item->no_kk) }}"
             data-ttl="{{ e($item->tempat_lahir) }}, {{ \Carbon\Carbon::parse($item->tanggal_lahir)->locale('id')->isoFormat('D MMMM YYYY') }}"
             data-usia="{{ $usiaTahunModal }} tahun {{ $usiaBulanModal }} bulan{{ $usiaTahunModal < 6 ? ' ⚠ belum memenuhi syarat' : '' }}"
             data-jk="{{ e($item->jenis_kelamin) }}"
             data-agama="{{ e($item->agama) }}"
             data-wn="{{ e($item->kewarganegaraan ?? 'Indonesia') }}"
             data-khusus="{{ e($item->berkebutuhan_khusus ?? 'Tidak') }}"
             data-anak="{{ e($item->anak_ke) }}"
             data-alamat="{{ e($item->alamat) }}"
             data-desa="{{ e($item->desa) }}"
             data-kecamatan="{{ e($item->kecamatan) }}"
             data-kodepos="{{ e($item->kode_pos) }}"
             data-jarak="{{ e($item->jarak ?? '') }}"
             data-ayah="{{ e($item->nama_ayah ?? '') }}"
             data-nikayah="{{ e($item->nik_ayah ?? '') }}"
             data-tlayah="{{ e($item->tahun_lahir_ayah ?? '') }}"
             data-pendayah="{{ e($item->pendidikan_ayah ?? '') }}"
             data-kerjaayah="{{ e($item->pekerjaan_ayah ?? '') }}"
             data-gajiayah="{{ e($item->penghasilan_ayah ?? '') }}"
             data-ibu="{{ e($item->nama_ibu ?? '') }}"
             data-nikibu="{{ e($item->nik_ibu ?? '') }}"
             data-tlibu="{{ e($item->tahun_lahir_ibu ?? '') }}"
             data-pendibu="{{ e($item->pendidikan_ibu ?? '') }}"
             data-kerjaibu="{{ e($item->pekerjaan_ibu ?? '') }}"
             data-gajiibu="{{ e($item->penghasilan_ibu ?? '') }}"
             data-hp="{{ e($item->no_hp ?? '') }}"
             data-status="{{ e($item->status) }}"
             data-created="{{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}"
             data-berkaskk="{{ e($item->berkas->kk ?? '') }}"
             data-berkasakta="{{ e($item->berkas->akta ?? '') }}"
             data-berkasfoto="{{ e($item->berkas->foto ?? '') }}"
             data-berkasijazah="{{ e($item->berkas->ijazah_tk ?? '') }}"
        ></div>
    @endforeach
</div>

{{-- ─── MODAL DETAIL ─── --}}
<div class="modal-overlay" id="modal-detail" role="dialog" aria-modal="true" aria-labelledby="m-nama">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-header-left">
                <div class="modal-avatar" id="m-avatar">&mdash;</div>
                <div>
                    <div class="modal-name" id="m-nama">&mdash;</div>
                    <div class="modal-sub"  id="m-sub">&mdash;</div>
                </div>
            </div>
            <button class="modal-close" onclick="tutupModal()" aria-label="Tutup">&#x2715;</button>
        </div>

        <div class="modal-body">
            <div class="modal-tabs" role="tablist">
                <button class="modal-tab active" role="tab" onclick="gantiTab('data',   this)">Data Siswa</button>
                <button class="modal-tab"        role="tab" onclick="gantiTab('ortu',   this)">Orang Tua</button>
                <button class="modal-tab"        role="tab" onclick="gantiTab('berkas', this)">Berkas Dokumen</button>
                <button class="modal-tab"        role="tab" onclick="gantiTab('verif',  this)">Verifikasi</button>
            </div>

            {{-- Tab Data Siswa --}}
            <div class="tab-pane active" id="tab-data" role="tabpanel">
                <div class="data-grid">
                    <div class="section-head">Identitas Siswa</div>
                    <div class="data-item"><label>Nama Lengkap</label><span id="d-nama">&mdash;</span></div>
                    <div class="data-item"><label>NIK</label><span id="d-nik">&mdash;</span></div>
                    <div class="data-item"><label>No. Kartu Keluarga</label><span id="d-kk">&mdash;</span></div>
                    <div class="data-item"><label>Tempat, Tgl. Lahir</label><span id="d-ttl">&mdash;</span></div>
                    <div class="data-item"><label>Usia per 1 Juli 2026</label><span id="d-usia">&mdash;</span></div>
                    <div class="data-item"><label>Jenis Kelamin</label><span id="d-jk">&mdash;</span></div>
                    <div class="data-item"><label>Agama</label><span id="d-agama">&mdash;</span></div>
                    <div class="data-item"><label>Kewarganegaraan</label><span id="d-wn">&mdash;</span></div>
                    <div class="data-item"><label>Kebutuhan Khusus</label><span id="d-khusus">&mdash;</span></div>
                    <div class="data-item"><label>Anak Ke-</label><span id="d-anak">&mdash;</span></div>
                    <div class="section-head">Alamat</div>
                    <div class="data-item col-full-grid"><label>Alamat Lengkap</label><span id="d-alamat">&mdash;</span></div>
                    <div class="data-item"><label>Desa / Kelurahan</label><span id="d-desa">&mdash;</span></div>
                    <div class="data-item"><label>Kecamatan</label><span id="d-kecamatan">&mdash;</span></div>
                    <div class="data-item"><label>Kode Pos</label><span id="d-kodepos">&mdash;</span></div>
                    <div class="data-item"><label>Jarak ke Sekolah</label><span id="d-jarak">&mdash;</span></div>
                </div>
            </div>

            {{-- Tab Orang Tua --}}
            <div class="tab-pane" id="tab-ortu" role="tabpanel">
                <div class="data-grid">
                    <div class="section-head">Data Ayah</div>
                    <div class="data-item"><label>Nama Ayah</label><span id="d-ayah">&mdash;</span></div>
                    <div class="data-item"><label>NIK Ayah</label><span id="d-nik-ayah">&mdash;</span></div>
                    <div class="data-item"><label>Tahun Lahir</label><span id="d-tl-ayah">&mdash;</span></div>
                    <div class="data-item"><label>Pendidikan</label><span id="d-pend-ayah">&mdash;</span></div>
                    <div class="data-item"><label>Pekerjaan</label><span id="d-kerja-ayah">&mdash;</span></div>
                    <div class="data-item"><label>Penghasilan/Bulan</label><span id="d-gaji-ayah">&mdash;</span></div>
                    <div class="section-head">Data Ibu</div>
                    <div class="data-item"><label>Nama Ibu</label><span id="d-ibu">&mdash;</span></div>
                    <div class="data-item"><label>NIK Ibu</label><span id="d-nik-ibu">&mdash;</span></div>
                    <div class="data-item"><label>Tahun Lahir</label><span id="d-tl-ibu">&mdash;</span></div>
                    <div class="data-item"><label>Pendidikan</label><span id="d-pend-ibu">&mdash;</span></div>
                    <div class="data-item"><label>Pekerjaan</label><span id="d-kerja-ibu">&mdash;</span></div>
                    <div class="data-item"><label>Penghasilan/Bulan</label><span id="d-gaji-ibu">&mdash;</span></div>
                    <div class="section-head">Kontak</div>
                    <div class="data-item"><label>No. HP Orang Tua</label><span id="d-hp">&mdash;</span></div>
                </div>
            </div>

            {{-- Tab Berkas --}}
            <div class="tab-pane" id="tab-berkas" role="tabpanel">
                <div class="berkas-grid" id="berkas-grid"></div>
                <div style="margin-top:16px; padding:12px 16px; background:#fdf6e3; border-radius:10px; border:1px solid #f6e05e; font-size:12px; color:#92620a; font-weight:500;">
                    Klik <strong>Lihat</strong> untuk preview langsung di halaman ini, atau <strong>Unduh</strong> untuk menyimpan ke komputer.
                </div>
            </div>

            {{-- Tab Verifikasi --}}
            <div class="tab-pane" id="tab-verif" role="tabpanel">
                <div class="data-grid" style="margin-bottom:0;">
                    <div class="section-head">Status Saat Ini</div>
                    <div class="data-item">
                        <label>Status Pendaftaran</label>
                        <span id="d-status-verif">&mdash;</span>
                    </div>
                    <div class="data-item">
                        <label>Tanggal Daftar</label>
                        <span id="d-tgl-daftar">&mdash;</span>
                    </div>
                    <div class="data-item col-full-grid">
                        <label>No. Pendaftaran</label>
                        <span id="d-no-daftar" style="font-family:monospace; letter-spacing:1px;">&mdash;</span>
                    </div>
                </div>

                <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line);">
                    <div style="font-size:11px; font-weight:700; color:var(--ink-soft); letter-spacing:1px; text-transform:uppercase; margin-bottom:12px;">
                        Ubah Status Pendaftaran
                    </div>
                    <div class="verif-actions" id="verif-actions"></div>
                </div>

                <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line);">
                    <div style="font-size:11px; font-weight:700; color:var(--ink-soft); letter-spacing:1px; text-transform:uppercase; margin-bottom:6px;">
                        Manajemen Data
                    </div>
                    <div style="font-size:12px; color:var(--ink-soft); margin-bottom:14px; line-height:1.6; background:#fdf6e3; border:1px solid #f6e05e; border-radius:10px; padding:10px 14px;">
                        Gunakan fitur ini hanya jika terdapat kesalahan data yang perlu diperbaiki atau data tidak valid.
                    </div>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a id="btn-edit-link" href="#"
                           style="display:inline-flex;align-items:center;gap:7px;background:var(--blue-light);color:var(--blue);border:1.5px solid #bfdbfe;padding:10px 18px;border-radius:var(--radius);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;">
                            Edit Data
                        </a>
                        <a id="btn-detail-link" href="#"
                           style="display:inline-flex;align-items:center;gap:7px;background:var(--ink);color:white;padding:10px 18px;border-radius:var(--radius);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;">
                            Halaman Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─── LIGHTBOX PREVIEW BERKAS ─── --}}
<div class="lightbox-overlay" id="lightbox-overlay" role="dialog" aria-modal="true" aria-label="Preview Berkas">

    {{-- Topbar --}}
    <div class="lightbox-topbar">
        <button class="lightbox-btn-back" onclick="tutupLightbox()">
            &#x2190; Kembali
        </button>
        <span class="lightbox-label" id="lightbox-label"></span>
        <a class="lightbox-btn-unduh" id="lightbox-unduh" href="#" download>
            &#x2B07; Unduh
        </a>
        <button class="lightbox-btn-close" onclick="tutupLightbox()" aria-label="Tutup preview">
            &#x2715;
        </button>
    </div>

    {{-- Area Preview --}}
    <div class="lightbox-content" id="lightbox-content">

        {{-- Gambar --}}
        <img id="lightbox-img" class="lightbox-img" src="" alt="Preview berkas">

        {{-- PDF / dokumen lain via iframe --}}
        <iframe id="lightbox-iframe" class="lightbox-iframe" src="" title="Preview dokumen"></iframe>

        {{-- Fallback jika tidak bisa dipreview --}}
        <div class="lightbox-nopreview" id="lightbox-nopreview">
            <div class="lightbox-nopreview-icon">&#x1F4C4;</div>
            <h3>Preview tidak tersedia</h3>
            <p>Format file ini tidak dapat ditampilkan langsung.<br>Gunakan tombol Unduh untuk membuka file.</p>
            <a id="lightbox-unduh-fallback" href="#" download
               style="display:inline-flex;align-items:center;gap:8px;
                      background:var(--green);color:white;padding:11px 22px;
                      border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;
                      font-size:13px;font-weight:700;text-decoration:none;
                      transition:all .2s;">
                &#x2B07; Unduh File
            </a>
        </div>

    </div>
</div>

<script>
(function () {
    'use strict';

    var CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var activeFilter = 'semua';
    var activeSearch = '';

    // ═══════════════════════════════════════════════
    // SIDEBAR
    // ═══════════════════════════════════════════════
    window.toggleSidebar = function () {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    };

    // ═══════════════════════════════════════════════
    // FILTER + SEARCH
    // ═══════════════════════════════════════════════
    function applyFilters() {
        document.querySelectorAll('#tabel-body tr[data-status]').forEach(function (row) {
            var matchFilter = activeFilter === 'semua' || row.dataset.status === activeFilter;
            var matchSearch = activeSearch === '' || row.dataset.search.includes(activeSearch);
            row.style.display = (matchFilter && matchSearch) ? '' : 'none';
        });
    }

    window.filterTable = function (status, btn) {
        activeFilter = status;
        document.querySelectorAll('.filter-btn').forEach(function (b) {
            b.classList.remove('active');
        });
        btn.classList.add('active');
        activeSearch = '';
        document.getElementById('search-input').value = '';
        applyFilters();
    };

    window.searchTable = function (val) {
        activeSearch = val.toLowerCase().trim();
        applyFilters();
    };

    // ═══════════════════════════════════════════════
    // MODAL TABS
    // ═══════════════════════════════════════════════
    window.gantiTab = function (id, btn) {
        document.querySelectorAll('.modal-tab').forEach(function (b) { b.classList.remove('active'); });
        document.querySelectorAll('.tab-pane').forEach(function (p) { p.classList.remove('active'); });
        btn.classList.add('active');
        var pane = document.getElementById('tab-' + id);
        if (pane) pane.classList.add('active');
    };

    // ═══════════════════════════════════════════════
    // HELPER: set text dengan fallback em dash
    // ═══════════════════════════════════════════════
    function setText(elId, val) {
        var el = document.getElementById(elId);
        if (!el) return;
        var clean = (val !== undefined && val !== null && val !== '' && val !== 'null' && val !== 'undefined')
            ? val : '\u2014';
        el.textContent = clean;
    }

    // ═══════════════════════════════════════════════
    // HELPER: bangun URL storage Laravel
    // ═══════════════════════════════════════════════
    function storageUrl(path) {
        if (!path || path === '') return '';
        if (path.startsWith('/storage/') || path.startsWith('http')) return path;
        return '/storage/' + path;
    }

    // ═══════════════════════════════════════════════
    // LIGHTBOX PREVIEW BERKAS
    // ═══════════════════════════════════════════════
    window.bukaLightbox = function (url, label) {
        var overlay    = document.getElementById('lightbox-overlay');
        var imgEl      = document.getElementById('lightbox-img');
        var iframeEl   = document.getElementById('lightbox-iframe');
        var nopreview  = document.getElementById('lightbox-nopreview');
        var labelEl    = document.getElementById('lightbox-label');
        var unduhBtn   = document.getElementById('lightbox-unduh');
        var unduhFallback = document.getElementById('lightbox-unduh-fallback');

        // Reset semua elemen preview
        imgEl.style.display     = 'none';
        iframeEl.style.display  = 'none';
        nopreview.style.display = 'none';
        imgEl.src    = '';
        iframeEl.src = '';

        // Set label & tombol unduh
        labelEl.textContent = label || 'Preview Berkas';
        unduhBtn.href        = url;
        unduhFallback.href   = url;

        // Deteksi tipe file dari ekstensi
        var cleanUrl = url.split('?')[0];
        var ext = cleanUrl.split('.').pop().toLowerCase();
        var imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'];
        var pdfExts   = ['pdf'];

        if (imageExts.indexOf(ext) !== -1) {
            // Preview gambar
            imgEl.src           = url;
            imgEl.style.display = 'block';
        } else if (pdfExts.indexOf(ext) !== -1) {
            // Preview PDF via iframe
            iframeEl.src           = url;
            iframeEl.style.display = 'block';
        } else {
            // Tidak bisa dipreview
            nopreview.style.display = 'block';
        }

        overlay.classList.add('show');
        // body.overflow tetap hidden (modal masih ada di belakang)
        document.body.style.overflow = 'hidden';
    };

    window.tutupLightbox = function () {
        var overlay  = document.getElementById('lightbox-overlay');
        overlay.classList.remove('show');
        // Hentikan loading agar tidak buang bandwidth
        document.getElementById('lightbox-img').src    = '';
        document.getElementById('lightbox-iframe').src = '';
        // Jangan restore overflow — modal detail masih terbuka
    };

    // Klik area gelap di luar konten untuk menutup lightbox
    document.getElementById('lightbox-overlay').addEventListener('click', function (e) {
        if (e.target === this || e.target === document.getElementById('lightbox-content')) {
            tutupLightbox();
        }
    });

    // Tombol Escape juga menutup lightbox (sebelum menutup modal)
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            var lightbox = document.getElementById('lightbox-overlay');
            if (lightbox.classList.contains('show')) {
                tutupLightbox();
            } else {
                tutupModal();
            }
        }
    });

    // ═══════════════════════════════════════════════
    // BUKA DETAIL
    // ═══════════════════════════════════════════════
    window.bukaDetail = function (id) {
        var el = document.querySelector('.pendaftar-data[data-id="' + id + '"]');
        if (!el) return;

        var d = el.dataset;

        // Header modal
        document.getElementById('m-avatar').textContent = (d.nama || '?').charAt(0).toUpperCase();
        document.getElementById('m-nama').textContent   = d.nama || '\u2014';
        document.getElementById('m-sub').textContent    = 'NIK: ' + (d.nik || '\u2014') + ' \u00B7 Status: ' + (d.status || '\u2014');

        // Tab Data Siswa
        setText('d-nama',      d.nama);
        setText('d-nik',       d.nik);
        setText('d-kk',        d.kk);
        setText('d-ttl',       d.ttl);
        setText('d-usia',      d.usia);
        setText('d-jk',        d.jk);
        setText('d-agama',     d.agama);
        setText('d-wn',        d.wn);
        setText('d-khusus',    d.khusus);
        setText('d-anak',      d.anak);
        setText('d-alamat',    d.alamat);
        setText('d-desa',      d.desa);
        setText('d-kecamatan', d.kecamatan);
        setText('d-kodepos',   d.kodepos);
        setText('d-jarak',     d.jarak ? d.jarak + ' km' : '');

        // Tab Orang Tua
        setText('d-ayah',       d.ayah);
        setText('d-nik-ayah',   d.nikayah);
        setText('d-tl-ayah',    d.tlayah);
        setText('d-pend-ayah',  d.pendayah);
        setText('d-kerja-ayah', d.kerjaayah);
        setText('d-gaji-ayah',  d.gajiayah);
        setText('d-ibu',        d.ibu);
        setText('d-nik-ibu',    d.nikibu);
        setText('d-tl-ibu',     d.tlibu);
        setText('d-pend-ibu',   d.pendibu);
        setText('d-kerja-ibu',  d.kerjaibu);
        setText('d-gaji-ibu',   d.gajiibu);
        setText('d-hp',         d.hp);

        // Tab Berkas — bangun kartu dengan tombol "Lihat" yang membuka lightbox
        var berkasDef = [
            { label: 'Kartu Keluarga',    icon: '\uD83C\uDFE0',       path: d.berkaskk     },
            { label: 'Akta Kelahiran',    icon: '\uD83D\uDCDC',       path: d.berkasakta   },
            { label: 'Pas Foto',          icon: '\uD83D\uDDBC\uFE0F', path: d.berkasfoto   },
            { label: 'Ijazah / Surat TK', icon: '\uD83C\uDF93',       path: d.berkasijazah },
        ];

        var berkasHtml = berkasDef.map(function (b) {
            var url = storageUrl(b.path);
            var ada = url !== '';
            // Escape tanda kutip tunggal untuk atribut onclick
            var urlEsc   = ada ? url.replace(/\\/g, '\\\\').replace(/'/g, "\\'") : '';
            var labelEsc = b.label.replace(/'/g, "\\'");

            return '<div class="berkas-card ' + (ada ? '' : 'empty') + '">' +
                '<div class="berkas-icon">' + b.icon + '</div>' +
                '<div class="berkas-name">' + b.label + '</div>' +
                '<div class="berkas-status ' + (ada ? 'ada' : 'kosong') + '">' +
                    (ada ? '&#x2713; File tersedia' : '&#x2717; Belum diunggah') +
                '</div>' +
                '<div class="berkas-actions">' +
                    (ada
                        ? '<button class="btn-lihat" onclick="bukaLightbox(\'' + urlEsc + '\', \'' + labelEsc + '\')">&#x1F441; Lihat</button>' +
                          '<a class="btn-unduh" href="' + url + '" download>&#x2B07; Unduh</a>'
                        : '<span style="font-size:12px;color:var(--ink-soft);">Tidak ada file</span>'
                    ) +
                '</div>' +
            '</div>';
        }).join('');

        document.getElementById('berkas-grid').innerHTML = berkasHtml;

        // Tab Verifikasi
        var statusMap = {
            'Menunggu':     '<span class="pill menunggu">Menunggu Verifikasi</span>',
            'Diverifikasi': '<span class="pill verifikasi">Diverifikasi</span>',
            'Diterima':     '<span class="pill diterima">Diterima</span>',
            'Cadangan':     '<span class="pill cadangan">Cadangan</span>',
            'Ditolak':      '<span class="pill ditolak">Ditolak</span>',
        };
        document.getElementById('d-status-verif').innerHTML =
            statusMap[d.status] || ('<span>' + (d.status || '\u2014') + '</span>');

        setText('d-tgl-daftar', d.created);
        document.getElementById('d-no-daftar').textContent = 'PPDB-2026-' + String(id).padStart(4, '0');

        // Tombol verifikasi
        document.getElementById('verif-actions').innerHTML =
            '<form method="POST" action="/admin/pendaftaran/' + id + '/status" style="display:contents;">' +
                '<input type="hidden" name="_token"  value="' + CSRF_TOKEN + '">' +
                '<input type="hidden" name="_method" value="PUT">' +
                '<button type="submit" name="status" value="Diverifikasi" class="btn-verif">Tandai Diverifikasi</button>' +
                '<button type="submit" name="status" value="Diterima"     class="btn-terima">Terima Pendaftar</button>' +
                '<button type="submit" name="status" value="Cadangan"     class="btn-cadangan">Jadikan Cadangan</button>' +
                '<button type="submit" name="status" value="Ditolak"      class="btn-tolak"' +
                    ' onclick="return confirm(\'Yakin menolak pendaftar ini?\')">Tolak</button>' +
            '</form>';

        document.getElementById('btn-edit-link').href   = '/admin/pendaftar/' + id + '/edit';
        document.getElementById('btn-detail-link').href = '/admin/pendaftaran/' + id;

        // Reset ke tab pertama
        var firstTab = document.querySelector('.modal-tabs .modal-tab');
        if (firstTab) gantiTab('data', firstTab);

        document.getElementById('modal-detail').classList.add('show');
        document.body.style.overflow = 'hidden';
    };

    // ═══════════════════════════════════════════════
    // TUTUP MODAL
    // ═══════════════════════════════════════════════
    window.tutupModal = function () {
        // Tutup lightbox dulu jika masih terbuka
        var lightbox = document.getElementById('lightbox-overlay');
        if (lightbox.classList.contains('show')) {
            tutupLightbox();
            return;
        }
        document.getElementById('modal-detail').classList.remove('show');
        document.body.style.overflow = '';
    };

    document.getElementById('modal-detail').addEventListener('click', function (e) {
        if (e.target === this) tutupModal();
    });

}());
</script>

</body>
</html>