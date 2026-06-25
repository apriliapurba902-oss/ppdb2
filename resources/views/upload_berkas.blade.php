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

        /* ── ALERT ── */
        .alert {
            padding: 12px 16px; border-radius: var(--radius);
            font-size: 14px; font-weight: 500; margin-bottom: 18px;
            border: 1.5px solid; display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: var(--green-light); color: var(--green); border-color: #A5D6A7; }
        .alert-warning { background: var(--gold-light); color: var(--gold-text); border-color: #FFE082; }

        /* ── ALERT VALIDASI ── */
        .alert-danger {
            background: var(--red-light); color: var(--red); border-color: #FFCDD2;
            align-items: flex-start;
        }
        .alert-danger .alert-icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
        .alert-danger .alert-content { flex: 1; }
        .alert-danger .alert-title { font-weight: 700; margin-bottom: 4px; }
        .alert-danger ul { margin: 4px 0 0; padding-left: 18px; font-weight: 500; }
        .alert-danger li { margin-bottom: 2px; }
        .alert-danger.show { display: flex; }
        .alert-danger { display: none; animation: fadeSlideIn .3s ease; }
        @keyframes fadeSlideIn {
            from { opacity:0; transform: translateY(-6px); }
            to   { opacity:1; transform: translateY(0); }
        }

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
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 12px;
        }
        .progress-label { font-size: 14px; font-weight: 700; color: var(--ink); }
        .progress-sub   { font-size: 12px; color: var(--ink-soft); margin-top: 2px; }
        .progress-pct   { font-size: 22px; font-weight: 700; color: var(--red); }
        .progress-bar-track {
            background: var(--line); border-radius: 99px; height: 10px; overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--red), var(--gold));
            border-radius: 99px; width: 0%;
            transition: width .4s ease;
        }
        .progress-bar-fill.full {
            background: linear-gradient(90deg, var(--green), #38a169);
        }

        /* ── INFO BANNER ── */
        .info-banner {
            background: var(--gold-light); border: 1.5px solid #FFE082;
            border-radius: var(--radius); padding: 13px 18px; margin-bottom: 22px;
            display: flex; align-items: flex-start; gap: 10px;
            font-size: 13px; font-weight: 500; color: #92620a; line-height: 1.6;
        }
        .info-banner-icon { font-size: 18px; flex-shrink: 0; margin-top: 1px; }
        .info-banner.green {
            background: var(--green-light); border-color: #A5D6A7; color: var(--green);
        }

        /* ── UPLOAD DITUTUP ── */
        .upload-closed-card {
            background: white; border-radius: 18px;
            box-shadow: var(--shadow); overflow: hidden;
            margin-bottom: 20px;
        }
        .upload-closed-body {
            padding: 56px 32px;
            text-align: center;
        }
        .upload-closed-icon {
            width: 88px; height: 88px;
            background: var(--red-light);
            border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 40px;
            margin: 0 auto 24px;
            border: 2px solid #FFCDD2;
        }
        .upload-closed-body h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px; color: var(--ink); margin-bottom: 10px;
        }
        .upload-closed-body p {
            font-size: 14px; color: var(--ink-soft);
            line-height: 1.7; max-width: 420px;
            margin: 0 auto 24px;
        }
        .upload-closed-tip {
            display: inline-flex; align-items: flex-start; gap: 10px;
            background: var(--gold-light); border: 1.5px solid #FFE082;
            border-radius: 12px; padding: 14px 18px;
            font-size: 13px; color: #92620a; font-weight: 500;
            max-width: 420px; text-align: left; line-height: 1.6;
        }

        /* ── UPLOAD GRID ── */
        .upload-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }
        .upload-item {
            border: 2px dashed var(--line);
            border-radius: 16px; padding: 22px;
            transition: all .25s; position: relative;
            background: #fafafa;
        }
        .upload-item:hover { border-color: var(--red); background: var(--red-light); }
        .upload-item.has-file { border-color: var(--green); border-style: solid; background: var(--green-light); }
        .upload-item.optional { border-color: #d4c4a8; }
        .upload-item.optional:hover { border-color: var(--gold-text); background: var(--gold-light); }
        .upload-item.has-error {
            border-color: var(--red);
            border-style: solid;
            background: var(--red-light);
            box-shadow: 0 0 0 3px rgba(183,28,28,0.12);
        }
        .upload-item.shake { animation: shakeError .4s ease; }
        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            20%      { transform: translateX(-6px); }
            40%      { transform: translateX(6px); }
            60%      { transform: translateX(-4px); }
            80%      { transform: translateX(4px); }
        }
        .field-error-msg {
            display: none;
            align-items: center; gap: 6px;
            margin-top: 10px;
            font-size: 12px; font-weight: 600;
            color: var(--red);
            background: white;
            border: 1px solid #FFCDD2;
            border-radius: 8px;
            padding: 7px 10px;
        }
        .field-error-msg.show { display: flex; }

        .upload-item input[type="file"] { display: none; }

        .upload-icon {
            width: 50px; height: 50px; border-radius: 14px;
            background: var(--red-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 12px;
        }
        .upload-item.optional .upload-icon { background: var(--gold-light); }
        .upload-item.has-file .upload-icon { background: var(--green-light); }
        .upload-title {
            font-size: 14px; font-weight: 700; color: var(--ink);
            margin-bottom: 4px; display: flex; align-items: center;
            gap: 8px; flex-wrap: wrap;
        }
        .badge-required {
            font-size: 10px; font-weight: 700;
            background: var(--red-light); color: var(--red);
            padding: 2px 8px; border-radius: 20px;
        }
        .badge-optional {
            font-size: 10px; font-weight: 700;
            background: var(--gold-light); color: var(--gold-text);
            padding: 2px 8px; border-radius: 20px;
        }
        .badge-done {
            font-size: 10px; font-weight: 700;
            background: var(--green-light); color: var(--green);
            padding: 2px 8px; border-radius: 20px;
        }
        .upload-desc { font-size: 12px; color: var(--ink-soft); margin-bottom: 14px; line-height: 1.5; }
        .upload-btn-area { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        .btn-upload-file {
            display: inline-flex; align-items: center; gap: 6px;
            background: white; color: var(--ink);
            border: 1.5px solid var(--line); padding: 9px 14px; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600;
            cursor: pointer; transition: all .2s;
            position: relative; z-index: 1;
            user-select: none; -webkit-user-select: none;
        }
        .btn-upload-file:hover { border-color: var(--red); color: var(--red); }

        .btn-camera {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--ink); color: white; border: none;
            padding: 9px 14px; border-radius: 10px;
            font-family: 'Inter', sans-serif; font-size: 12px; font-weight: 600;
            cursor: pointer; transition: all .2s;
            position: relative; z-index: 1;
            user-select: none; -webkit-user-select: none;
        }
        .btn-camera:hover { background: var(--red); }
        .upload-item.has-file .btn-camera { background: var(--green); }
        .upload-item.has-file .btn-upload-file { border-color: var(--green); color: var(--green); }

        .file-preview {
            margin-top: 12px; display: none;
            align-items: center; gap: 10px;
            background: white; border-radius: 10px;
            padding: 9px 12px; border: 1px solid var(--line);
        }
        .file-preview.show { display: flex; }
        .file-preview-icon { font-size: 18px; }
        .file-preview-name {
            font-size: 12px; font-weight: 600; color: var(--ink);
            flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .file-remove {
            width: 24px; height: 24px;
            background: var(--red-light); border: none; border-radius: 6px;
            color: var(--red); font-size: 12px; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; transition: background .2s;
            position: relative; z-index: 2;
        }
        .file-remove:hover { background: var(--red); color: white; }

        /* ── LOCKED / SELESAI ── */
        .berkas-done-item {
            border: 2px solid #A5D6A7; border-radius: 16px; padding: 22px;
            background: var(--green-light); position: relative;
        }
        .berkas-done-badge {
            position: absolute; top: 12px; right: 12px;
            background: var(--green); color: white;
            font-size: 10px; font-weight: 700;
            padding: 3px 10px; border-radius: 999px;
        }
        .berkas-done-item.gold-done {
            border-color: #FFD54F; background: var(--gold-light);
        }
        .berkas-done-item.gold-done .berkas-done-badge {
            background: var(--gold-text);
        }
        .berkas-done-footer {
            padding: 8px 12px; background: white;
            border-radius: 8px; border: 1px solid #A5D6A7;
            font-size: 11px; color: var(--green); font-weight: 600;
        }
        .berkas-done-footer.gold { border-color: #FFD54F; color: var(--gold-text); }

        /* ── FINISH CENTER ── */
        .finish-center {
            padding: 44px 32px; text-align: center;
        }
        .finish-icon {
            width: 88px; height: 88px; background: var(--green-light);
            border-radius: 24px; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px; border: 2px solid #A5D6A7;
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
        .finish-center .finish-tip {
            display: flex; align-items: flex-start; gap: 10px;
            background: var(--gold-light); border: 1.5px solid #FFE082;
            border-radius: 12px; padding: 14px 18px;
            font-size: 12px; color: #92620a; font-weight: 500;
            max-width: 460px; margin: 24px auto 0; text-align: left; line-height: 1.6;
        }

        /* ── SUBMIT AREA ── */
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
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--ink); color: white; border: none;
            padding: 12px 22px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: all .25s; text-decoration: none; white-space: nowrap;
        }
        .btn-secondary:hover { background: #2d2d4e; transform: translateY(-2px); color: white; }
        .btn-cancel {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; color: var(--ink-soft);
            border: 1.5px solid var(--line); padding: 11px 20px; border-radius: var(--radius);
            font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600;
            cursor: pointer; text-decoration: none; transition: all .2s; white-space: nowrap;
        }
        .btn-cancel:hover { border-color: var(--ink); color: var(--ink); }

        /* ── MODAL ── */
        .modal-bg {
            position: fixed; inset: 0;
            background: rgba(28,28,46,0.55);
            backdrop-filter: blur(6px);
            z-index: 3000; display: none;
            align-items: flex-start; justify-content: center;
            padding: 24px; overflow-y: auto;
        }
        .modal-bg.show { display: flex; }
        .modal-box {
            background: white; border-radius: 20px;
            width: 100%; max-width: 700px;
            box-shadow: var(--shadow-lg); margin: auto;
        }
        .modal-head {
            padding: 18px 24px 14px; border-bottom: 1px solid var(--line);
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-head h4 { font-size: 15px; font-weight: 700; color: var(--ink); }
        .modal-close-btn {
            width: 34px; height: 34px; background: var(--bg);
            border: none; border-radius: 9px; font-size: 15px;
            cursor: pointer; transition: background .2s;
        }
        .modal-close-btn:hover { background: var(--red-light); color: var(--red); }
        .modal-body { padding: 24px; }

        /* ── BUKTI CETAK ── */
        .bukti-header { display: flex; align-items: center; gap: 18px; border-bottom: 3px double var(--ink); padding-bottom: 16px; margin-bottom: 20px; }
        .bukti-logo { width: 68px; height: 68px; flex-shrink: 0; background: var(--red); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; font-size: 26px; color: white; overflow: hidden; }
        .bukti-logo img { width: 100%; height: 100%; object-fit: cover; }
        .bukti-school-name { font-size: 15px; font-weight: 700; color: var(--ink); line-height: 1.3; }
        .bukti-school-sub  { font-size: 11px; color: var(--ink-soft); }
        .bukti-title { text-align: center; font-family: 'Playfair Display', serif; font-size: 20px; color: var(--red); margin-bottom: 5px; }
        .bukti-subtitle { text-align: center; font-size: 12px; color: var(--ink-soft); margin-bottom: 18px; }
        .bukti-no { background: var(--red-light); border-radius: 10px; padding: 9px 14px; text-align: center; font-size: 13px; font-weight: 700; color: var(--red); margin-bottom: 18px; letter-spacing: 1px; }
        .bukti-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 18px; }
        .bukti-table td { border: 1px solid var(--line); padding: 7px 10px; vertical-align: top; }
        .bukti-table td:first-child { width: 40%; font-weight: 600; background: #fafafa; }
        .bukti-section-head { background: var(--red) !important; color: white !important; font-weight: 700 !important; text-align: center; }
        .bukti-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 24px; font-size: 12px; color: var(--ink); }
        .ttd-box { text-align: center; }
        .ttd-line { border-top: 1px solid var(--ink); width: 150px; margin: 44px auto 0; }
        .bukti-stamp { width: 76px; height: 76px; border: 3px solid var(--red); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--red); font-size: 9px; font-weight: 700; text-align: center; line-height: 1.3; margin: 0 auto 8px; opacity: .55; }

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
                padding: 20px 18px;
                flex-direction: column;
                align-items: flex-start;
                gap: 16px; border-radius: 16px;
            }
            .hero-text h1 { font-size: 20px; }
            .hero-text p { font-size: 13px; }
            .hero-steps { align-self: center; }

            .upload-grid { grid-template-columns: 1fr 1fr; }
            .form-card-body { padding: 16px 18px; }
            .form-card-header { padding: 13px 18px; }
            .submit-area { flex-direction: column; align-items: stretch; padding: 18px; }
            .submit-buttons { flex-direction: column; }
            .btn-submit, .btn-secondary, .btn-cancel { justify-content: center; width: 100%; }
            .bukti-footer { flex-direction: column; gap: 20px; align-items: center; }
            .modal-bg { padding: 12px; }

            .btn-camera, .btn-upload-file {
                padding: 11px 14px;
                font-size: 13px;
            }

            .alert-danger ul { padding-left: 16px; }
            .upload-closed-body { padding: 36px 20px; }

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
            .bukti-header { flex-direction: column; text-align: center; }
            .alert-danger .alert-title { font-size: 13px; }
            .alert-danger li { font-size: 12px; }
        }
    </style>
</head>
<body>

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
        <a href="{{ route('dashboard') }}" class="nav-link">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('form.pendaftaran') }}" class="nav-link">
            <span class="nav-icon">📋</span> Form Pendaftaran
        </a>
        <a href="{{ route('upload.berkas') }}" class="nav-link active">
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

        @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        @if(!$pendaftaran)
        <div class="alert alert-warning">
            ⚠️ Anda belum mengisi Form Pendaftaran.
            <a href="{{ route('form.pendaftaran') }}" style="color:var(--gold-text);font-weight:700;margin-left:6px;">Isi sekarang →</a>
        </div>
        @endif

        <!-- Alert validasi berkas wajib (muncul via JS) -->
        <div class="alert alert-danger" id="alert-validasi">
            <span class="alert-icon">⚠️</span>
            <div class="alert-content">
                <div class="alert-title">Berkas wajib belum lengkap</div>
                <div>Mohon unggah berkas berikut sebelum menyimpan data:</div>
                <ul id="alert-validasi-list"></ul>
            </div>
        </div>

        <!-- HERO -->
        <div class="page-hero">
            <div class="hero-text">
                <div class="hero-greeting-pill">📁 Upload Berkas</div>
                <h1>Upload Berkas Persyaratan</h1>
                <p>Unggah dokumen yang dibutuhkan. Bisa langsung foto menggunakan kamera HP.</p>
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

        @php
            $berkas     = $pendaftaran->berkas ?? null;
            $pengaturan = \App\Models\Pengaturan::aktif();
        @endphp

        @if($berkas && $berkas->kk && $berkas->akta && $berkas->foto)
        {{-- ══ BERKAS SUDAH TERUNGGAH SEMUA ══ --}}

            <!-- Progress 100% -->
            <div class="form-card">
                <div class="form-card-body">
                    <div class="progress-wrap">
                        <div>
                            <div class="progress-label">Kelengkapan Berkas</div>
                            <div class="progress-sub">Semua berkas wajib telah berhasil diunggah ✅</div>
                        </div>
                        <div class="progress-pct" style="color:var(--green);">100%</div>
                    </div>
                    <div class="progress-bar-track">
                        <div class="progress-bar-fill full" style="width:100%;"></div>
                    </div>
                </div>
            </div>

            <!-- Daftar berkas terunggah -->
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
                        @foreach([
                            ['🏠','Kartu Keluarga (KK)','Foto/scan KK yang memuat nama calon siswa'],
                            ['📜','Akta Kelahiran','Akta kelahiran resmi dari Dinas Kependudukan'],
                            ['🖼️','Pas Foto','Foto terbaru calon peserta didik baru'],
                        ] as $b)
                        <div class="berkas-done-item">
                            <span class="berkas-done-badge">✓ Terunggah</span>
                            <div style="font-size:30px;margin-bottom:12px;">{{ $b[0] }}</div>
                            <div style="font-size:14px;font-weight:700;color:var(--ink);margin-bottom:4px;">{{ $b[1] }}</div>
                            <div style="font-size:12px;color:var(--ink-soft);line-height:1.5;margin-bottom:10px;">{{ $b[2] }}</div>
                            <div class="berkas-done-footer">📄 Berkas sudah diterima sistem</div>
                        </div>
                        @endforeach
                        @if($berkas->ijazah_tk)
                        <div class="berkas-done-item gold-done">
                            <span class="berkas-done-badge">✓ Terunggah</span>
                            <div style="font-size:30px;margin-bottom:12px;">🎓</div>
                            <div style="font-size:14px;font-weight:700;color:var(--ink);margin-bottom:4px;">Ijazah / Surat TK</div>
                            <div style="font-size:12px;color:var(--ink-soft);line-height:1.5;margin-bottom:10px;">Dokumen prioritas seleksi</div>
                            <div class="berkas-done-footer gold">📄 Berkas sudah diterima sistem</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pendaftaran selesai -->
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
                    <p>Dokumen persyaratan sudah berhasil dikirim ke sistem PPDB. Berkas sedang menunggu verifikasi oleh panitia sekolah.</p>
                    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
                        <a href="/cetak/{{ $pendaftaran->id }}" target="_blank" class="btn-secondary">🖨️ Cetak Bukti</a>
                        <a href="{{ route('status.pendaftaran') }}" class="btn-submit">🔍 Pantau Status →</a>
                    </div>
                    <div class="finish-tip">
                        <span style="font-size:16px;flex-shrink:0;">💬</span>
                        Ada berkas yang salah? Hubungi panitia PPDB sekolah untuk bantuan penggantian dokumen.
                    </div>
                </div>
            </div>

        @else
        {{-- ══ BELUM UPLOAD — cek status upload_aktif dulu ══ --}}

            @if(!$pengaturan->upload_aktif)
            {{-- ══ UPLOAD DITUTUP ADMIN ══ --}}
            <div class="upload-closed-card">
                <div class="upload-closed-body">
                    <div class="upload-closed-icon">🔒</div>
                    <h3>Upload Berkas Sedang Ditutup</h3>
                    <p>
                        Panitia PPDB sementara menutup fitur upload berkas.
                        Silakan cek kembali nanti atau hubungi pihak sekolah untuk informasi lebih lanjut.
                    </p>
                    <div class="upload-closed-tip">
                        <span style="font-size:16px;flex-shrink:0;">💬</span>
                        Hubungi panitia PPDB SDN 177047 Silangit jika Anda membutuhkan bantuan segera.
                    </div>
                </div>
            </div>

            @else
            {{-- ══ FORM UPLOAD AKTIF ══ --}}

                <!-- Progress -->
                <div class="form-card">
                    <div class="form-card-body">
                        <div class="progress-wrap">
                            <div>
                                <div class="progress-label">Kelengkapan Berkas</div>
                                <div class="progress-sub" id="progress-text">0 dari 3 berkas wajib diunggah</div>
                            </div>
                            <div class="progress-pct" id="progress-percent">0%</div>
                        </div>
                        <div class="progress-bar-track">
                            <div class="progress-bar-fill" id="progress-fill"></div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('berkas.store') }}" enctype="multipart/form-data" id="form-upload-berkas" novalidate>
                    @csrf

                    <!-- Berkas Wajib -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <div class="header-icon">📄</div>
                            <div>
                                <h4>Berkas Wajib</h4>
                                <p>Ketiga dokumen ini harus diunggah untuk melanjutkan</p>
                            </div>
                        </div>
                        <div class="form-card-body">
                            <div class="info-banner">
                                <span class="info-banner-icon">📱</span>
                                <span>Di HP, Anda bisa langsung <strong>foto dokumen menggunakan kamera</strong> tanpa perlu scan. Pastikan foto jelas dan seluruh dokumen terlihat.</span>
                            </div>
                            <div class="upload-grid">

                                <!-- KK -->
                                <div class="upload-item" id="item-kk" data-label="Kartu Keluarga (KK)">
                                    <input type="file" name="kk" id="file-kk" accept="image/*,.pdf"
                                           onchange="handleFile(this,'item-kk','preview-kk','status-kk','kk','name-kk')">
                                    <div class="upload-icon">🏠</div>
                                    <div class="upload-title">
                                        Kartu Keluarga
                                        <span class="badge-required" id="status-kk">Wajib</span>
                                    </div>
                                    <div class="upload-desc">Foto/scan KK asli. Format: JPG, PNG, PDF. Maks. 5 MB.</div>
                                    <div class="upload-btn-area">
                                        <label class="btn-upload-file" for="file-kk">📂 Pilih File</label>
                                        <button type="button" class="btn-camera" onclick="openCamera('file-kk','environment')">📷 Kamera</button>
                                    </div>
                                    <div class="file-preview" id="preview-kk">
                                        <span class="file-preview-icon">📎</span>
                                        <span class="file-preview-name" id="name-kk">—</span>
                                        <button type="button" class="file-remove"
                                                onclick="removeFile('file-kk','item-kk','preview-kk','status-kk','kk','Wajib','name-kk')">✕</button>
                                    </div>
                                    <div class="field-error-msg" id="error-kk">
                                        <span>❗</span><span>Kartu Keluarga wajib diunggah</span>
                                    </div>
                                </div>

                                <!-- AKTA -->
                                <div class="upload-item" id="item-akta" data-label="Akta Kelahiran">
                                    <input type="file" name="akta" id="file-akta" accept="image/*,.pdf"
                                           onchange="handleFile(this,'item-akta','preview-akta','status-akta','akta','name-akta')">
                                    <div class="upload-icon">📜</div>
                                    <div class="upload-title">
                                        Akta Kelahiran
                                        <span class="badge-required" id="status-akta">Wajib</span>
                                    </div>
                                    <div class="upload-desc">Akta kelahiran resmi. Format: JPG, PNG, PDF. Maks. 5 MB.</div>
                                    <div class="upload-btn-area">
                                        <label class="btn-upload-file" for="file-akta">📂 Pilih File</label>
                                        <button type="button" class="btn-camera" onclick="openCamera('file-akta','environment')">📷 Kamera</button>
                                    </div>
                                    <div class="file-preview" id="preview-akta">
                                        <span class="file-preview-icon">📎</span>
                                        <span class="file-preview-name" id="name-akta">—</span>
                                        <button type="button" class="file-remove"
                                                onclick="removeFile('file-akta','item-akta','preview-akta','status-akta','akta','Wajib','name-akta')">✕</button>
                                    </div>
                                    <div class="field-error-msg" id="error-akta">
                                        <span>❗</span><span>Akta Kelahiran wajib diunggah</span>
                                    </div>
                                </div>

                                <!-- PAS FOTO -->
                                <div class="upload-item" id="item-foto" data-label="Pas Foto">
                                    <input type="file" name="foto" id="file-foto" accept="image/*"
                                           onchange="handleFile(this,'item-foto','preview-foto','status-foto','foto','name-foto')">
                                    <div class="upload-icon">🖼️</div>
                                    <div class="upload-title">
                                        Pas Foto
                                        <span class="badge-required" id="status-foto">Wajib</span>
                                    </div>
                                    <div class="upload-desc">Pas foto terbaru 3×4/4×6, latar merah/biru. Format: JPG, PNG. Maks. 2 MB.</div>
                                    <div class="upload-btn-area">
                                        <label class="btn-upload-file" for="file-foto">📂 Pilih File</label>
                                        <button type="button" class="btn-camera" onclick="openCamera('file-foto','environment')">📷 Kamera</button>
                                    </div>
                                    <div class="file-preview" id="preview-foto">
                                        <span class="file-preview-icon">📎</span>
                                        <span class="file-preview-name" id="name-foto">—</span>
                                        <button type="button" class="file-remove"
                                                onclick="removeFile('file-foto','item-foto','preview-foto','status-foto','foto','Wajib','name-foto')">✕</button>
                                    </div>
                                    <div class="field-error-msg" id="error-foto">
                                        <span>❗</span><span>Pas Foto wajib diunggah</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Ijazah TK (opsional) -->
                    <div class="form-card">
                        <div class="form-card-header">
                            <div class="header-icon" style="background:var(--gold-light);">⭐</div>
                            <div>
                                <h4>Berkas Pendukung — Ijazah / Surat TK</h4>
                                <p>Sangat disarankan, namun tidak wajib bagi yang tidak pernah TK</p>
                            </div>
                        </div>
                        <div class="form-card-body">
                            <div class="info-banner">
                                <span class="info-banner-icon">⭐</span>
                                <div><strong>Diprioritaskan dalam seleksi.</strong> Calon siswa yang melampirkan ijazah TK mendapatkan <strong>poin prioritas</strong> seleksi. Jika belum pernah TK, boleh dikosongkan.</div>
                            </div>
                            <div style="max-width:480px;">
                                <div class="upload-item optional" id="item-ijazah">
                                    <input type="file" name="ijazah_tk" id="file-ijazah" accept="image/*,.pdf"
                                           onchange="handleFile(this,'item-ijazah','preview-ijazah','status-ijazah','ijazah','name-ijazah')">
                                    <div class="upload-icon">🎓</div>
                                    <div class="upload-title">
                                        Ijazah / Surat Keterangan TK
                                        <span class="badge-optional" id="status-ijazah">Opsional ★</span>
                                    </div>
                                    <div class="upload-desc">Ijazah TK, STTB TK, atau surat keterangan PAUD/TK. Format: JPG, PNG, PDF. Maks. 5 MB.</div>
                                    <div class="upload-btn-area">
                                        <label class="btn-upload-file" for="file-ijazah">📂 Pilih File</label>
                                        <button type="button" class="btn-camera" onclick="openCamera('file-ijazah','environment')">📷 Kamera</button>
                                    </div>
                                    <div class="file-preview" id="preview-ijazah">
                                        <span class="file-preview-icon">📎</span>
                                        <span class="file-preview-name" id="name-ijazah">—</span>
                                        <button type="button" class="file-remove"
                                                onclick="removeFile('file-ijazah','item-ijazah','preview-ijazah','status-ijazah','ijazah','Opsional ★','name-ijazah')">✕</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="submit-area">
                        <div class="submit-info">
                            <strong>Simpan & Finalisasi Pendaftaran</strong><br>
                            Setelah menyimpan, data dan dokumen dikirim ke panitia PPDB untuk diverifikasi.
                        </div>
                        <div class="submit-buttons">
                            <button type="button" class="btn-cancel" onclick="tampilkanBukti()">🖨️ Cetak Bukti</button>
                            <button type="submit" class="btn-submit">💾 Simpan Semua Data →</button>
                        </div>
                    </div>

                </form>

            @endif
            {{-- akhir @if(!$pengaturan->upload_aktif) --}}

        @endif
        {{-- akhir @if($berkas && ...) --}}

    </main>
</div>

<!-- ══ BOTTOM NAV — Mobile ══ -->
<nav class="bottom-nav">
    <a href="{{ route('dashboard') }}" class="bn-item">
        <div class="bn-icon">🏠</div>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('form.pendaftaran') }}" class="bn-item">
        <div class="bn-icon">📋</div>
        <span>Daftar</span>
    </a>
    <a href="{{ route('upload.berkas') }}" class="bn-item active">
        <div class="bn-icon">📁</div>
        <span>Berkas</span>
    </a>
    <a href="{{ route('status.pendaftaran') }}" class="bn-item">
        <div class="bn-icon">🔍</div>
        <span>Status</span>
    </a>
    <a href="{{ route('pengumuman') }}" class="bn-item">
        <div class="bn-icon">📢</div>
        <span>Info</span>
    </a>
</nav>

<!-- ══ MODAL CETAK BUKTI ══ -->
<div class="modal-bg" id="modal-bukti">
    <div class="modal-box">
        <div class="modal-head">
            <h4>🖨️ Bukti Pendaftaran PPDB</h4>
            <div style="display:flex;gap:10px;align-items:center;">
                <button onclick="cetakBukti()" style="display:inline-flex;align-items:center;gap:6px;background:var(--red);color:white;border:none;padding:8px 16px;border-radius:9px;font-family:'Inter',sans-serif;font-size:13px;font-weight:700;cursor:pointer;">🖨️ Print</button>
                <button class="modal-close-btn" onclick="tutupModal()">✕</button>
            </div>
        </div>
        <div class="modal-body">
            <div id="bukti-cetak">
                <div class="bukti-header">
                    <div class="bukti-logo">
                        <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo"
                             onerror="this.style.display='none'; this.parentElement.textContent='S';">
                    </div>
                    <div>
                        <div class="bukti-school-name">SDN 177047 SILANGIT</div>
                        <div class="bukti-school-sub">Jl. Sisingamangaraja, Silangit, Tapanuli Utara, Sumatera Utara</div>
                        <div class="bukti-school-sub">NPSN: 10208793</div>
                    </div>
                </div>
                <div class="bukti-title">BUKTI PENDAFTARAN PPDB</div>
                <div class="bukti-subtitle">Penerimaan Peserta Didik Baru — Tahun Ajaran 2026/2027</div>
                <div class="bukti-no" id="bukti-no-pendaftaran">No. Pendaftaran: —</div>
                <table class="bukti-table">
                    <tr><td colspan="2" class="bukti-section-head">DATA CALON SISWA</td></tr>
                    <tr><td>Nama Lengkap</td>       <td id="b-nama">—</td></tr>
                    <tr><td>NIK</td>                <td id="b-nik">—</td></tr>
                    <tr><td>Tempat, Tgl. Lahir</td> <td id="b-ttl">—</td></tr>
                    <tr><td>Jenis Kelamin</td>      <td id="b-jk">—</td></tr>
                    <tr><td>Agama</td>              <td id="b-agama">—</td></tr>
                    <tr><td>Anak Ke-</td>           <td id="b-anak">—</td></tr>
                    <tr><td colspan="2" class="bukti-section-head">ALAMAT</td></tr>
                    <tr><td>Alamat</td>             <td id="b-alamat">—</td></tr>
                    <tr><td>Desa / Kelurahan</td>   <td id="b-desa">—</td></tr>
                    <tr><td>Kecamatan</td>          <td id="b-kecamatan">—</td></tr>
                    <tr><td>Jarak ke Sekolah</td>   <td id="b-jarak">—</td></tr>
                    <tr><td colspan="2" class="bukti-section-head">DATA ORANG TUA</td></tr>
                    <tr><td>Nama Ayah</td>          <td id="b-ayah">—</td></tr>
                    <tr><td>Nama Ibu</td>           <td id="b-ibu">—</td></tr>
                    <tr><td>No. HP</td>             <td id="b-hp">—</td></tr>
                    <tr><td colspan="2" class="bukti-section-head">STATUS</td></tr>
                    <tr><td>Status</td>             <td id="b-status" style="font-weight:700;color:var(--red);">Menunggu Verifikasi</td></tr>
                </table>
                <div class="bukti-footer">
                    <div style="line-height:1.6;">
                        Dicetak: <strong id="b-tanggal">—</strong><br>
                        Bukti ini sah sebagai tanda terima berkas pendaftaran.
                    </div>
                    <div class="ttd-box">
                        <div class="bukti-stamp">SDN 177047<br>SILANGIT</div>
                        <div class="ttd-line"></div>
                        <div style="margin-top:6px;font-size:12px;">Panitia PPDB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const fileStates = { kk: false, akta: false, foto: false };
const fileLabels = {
    kk:   'Kartu Keluarga (KK)',
    akta: 'Akta Kelahiran',
    foto: 'Pas Foto'
};

/**
 * Dipanggil saat tombol "📷 Kamera" / "🤳 Selfie" diklik.
 * Tidak ada lagi input file terpisah untuk kamera — kita pakai
 * input file yang SAMA (yang sudah punya "name" attribute), cuma
 * di-set attribute "capture" sesaat sebelum diklik supaya HP
 * langsung membuka kamera. Karena ini input yang sama dengan yang
 * punya "name", file hasil foto otomatis ikut ter-submit ke server.
 *
 * Di laptop/desktop, attribute "capture" otomatis diabaikan oleh
 * browser sehingga yang terbuka tetap dialog pilih file biasa
 * (tombol kamera juga sudah disembunyikan di CSS untuk desktop).
 */
function openCamera(inputId, facing) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.setAttribute('capture', facing); // 'environment' = kamera belakang, 'user' = kamera depan/selfie
    input.click();
}

/**
 * Satu-satunya handler onchange untuk semua input file,
 * baik dipilih dari galeri/file manager maupun hasil foto kamera.
 */
function handleFile(input, itemId, previewId, statusId, key, nameId) {
    // Lepas attribute capture setelah dipakai, supaya klik berikutnya
    // lewat "📂 Pilih File" tidak ikut memaksa membuka kamera lagi.
    input.removeAttribute('capture');

    if (!input.files || !input.files[0]) return;
    const file    = input.files[0];
    const item    = document.getElementById(itemId);
    const preview = document.getElementById(previewId);
    const status  = document.getElementById(statusId);
    const nameEl  = document.getElementById(nameId);

    if (nameEl) nameEl.textContent = file.name;
    item.classList.add('has-file');
    preview.classList.add('show');
    status.textContent = '✓ Terunggah';
    status.className   = 'badge-done';

    if (key in fileStates) {
        fileStates[key] = true;
        clearFieldError(key);
    }
    updateProgress();
}

function removeFile(fileId, itemId, previewId, statusId, key, originalLabel, nameId) {
    const mainInput = document.getElementById(fileId);
    if (mainInput) mainInput.value = '';
    document.getElementById(itemId).classList.remove('has-file');
    document.getElementById(previewId).classList.remove('show');
    const nameEl = document.getElementById(nameId);
    if (nameEl) nameEl.textContent = '—';
    const status = document.getElementById(statusId);
    if (originalLabel === 'Wajib') {
        status.textContent = 'Wajib';
        status.className   = 'badge-required';
        if (key in fileStates) fileStates[key] = false;
    } else {
        status.textContent = 'Opsional ★';
        status.className   = 'badge-optional';
    }
    updateProgress();
}

function updateProgress() {
    const done = Object.values(fileStates).filter(Boolean).length;
    const pct  = Math.round((done / 3) * 100);
    const fill   = document.getElementById('progress-fill');
    const pctEl  = document.getElementById('progress-percent');
    const textEl = document.getElementById('progress-text');
    if (fill) {
        fill.style.width = pct + '%';
        fill.className   = 'progress-bar-fill' + (pct === 100 ? ' full' : '');
    }
    if (pctEl) {
        pctEl.textContent = pct + '%';
        pctEl.style.color = pct === 100 ? 'var(--green)' : 'var(--red)';
    }
    if (textEl) textEl.textContent = done + ' dari 3 berkas wajib diunggah';
}

function clearFieldError(key) {
    const item  = document.getElementById('item-' + key);
    const error = document.getElementById('error-' + key);
    if (item)  item.classList.remove('has-error');
    if (error) error.classList.remove('show');
}

function showFieldError(key) {
    const item  = document.getElementById('item-' + key);
    const error = document.getElementById('error-' + key);
    if (item) {
        item.classList.add('has-error');
        item.classList.add('shake');
        setTimeout(() => item.classList.remove('shake'), 400);
    }
    if (error) error.classList.add('show');
}

function hideValidationAlert() {
    const alertBox = document.getElementById('alert-validasi');
    if (alertBox) alertBox.classList.remove('show');
}

function showValidationAlert(missingKeys) {
    const alertBox = document.getElementById('alert-validasi');
    const listEl   = document.getElementById('alert-validasi-list');
    if (!alertBox || !listEl) return;
    listEl.innerHTML = '';
    missingKeys.forEach(key => {
        const li = document.createElement('li');
        li.textContent = fileLabels[key] || key;
        listEl.appendChild(li);
    });
    alertBox.classList.add('show');
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

const formUpload = document.getElementById('form-upload-berkas');
if (formUpload) {
    formUpload.addEventListener('submit', function (e) {
        const missingKeys = Object.keys(fileStates).filter(key => !fileStates[key]);
        Object.keys(fileStates).forEach(clearFieldError);
        if (missingKeys.length > 0) {
            e.preventDefault();
            missingKeys.forEach(showFieldError);
            showValidationAlert(missingKeys);
            const firstItem = document.getElementById('item-' + missingKeys[0]);
            if (firstItem) {
                const yOffset = -72;
                const y = firstItem.getBoundingClientRect().top + window.pageYOffset + yOffset;
                window.scrollTo({ top: y, behavior: 'smooth' });
            }
        } else {
            hideValidationAlert();
        }
    });
}

/* ══ Bukti Cetak ══ */
function tampilkanBukti() {
    const modal = document.getElementById('modal-bukti');
    if (!modal) return;

    document.getElementById('b-tanggal').textContent = new Date().toLocaleString('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });

    modal.classList.add('show');
}

function tutupModal() {
    const modal = document.getElementById('modal-bukti');
    if (modal) modal.classList.remove('show');
}

function cetakBukti() {
    const printContent = document.getElementById('bukti-cetak').innerHTML;
    const printWindow   = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Bukti Pendaftaran PPDB</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 24px; }
                table { width:100%; border-collapse:collapse; font-size:13px; margin-bottom:18px; }
                td { border:1px solid #ddd; padding:7px 10px; vertical-align:top; }
                td:first-child { width:40%; font-weight:600; background:#fafafa; }
            </style>
        </head>
        <body>${printContent}</body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
}
</script>

</body>
</html>