@extends('admin.layouts.app')

@section('title', 'Verifikasi Berkas')
@section('breadcrumb', 'Verifikasi Berkas')

@push('styles')
<style>
    /* ── FILTER BAR ── */
    .filter-bar{background:#fff;border-radius:16px;padding:16px 22px;box-shadow:var(--shadow);margin-bottom:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
    .filter-bar-title{font-size:13px;font-weight:700;color:var(--ink);flex-shrink:0}
    .filter-btn{padding:7px 16px;border-radius:20px;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;border:1.5px solid var(--line);background:#fff;color:var(--ink-soft);cursor:pointer;transition:all .2s}
    .filter-btn:hover{border-color:var(--red);color:var(--red)}
    .filter-btn.active{background:var(--red);border-color:var(--red);color:#fff}
    .search-wrap{margin-left:auto;position:relative}
    .search-input{padding:8px 14px 8px 36px;border:1.5px solid var(--line);border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--ink);background:#fafafa;outline:none;width:220px;transition:all .2s}
    .search-input:focus{border-color:var(--red);background:#fff;box-shadow:0 0 0 3px rgba(192,57,43,.1)}
    .search-icon{position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--ink-soft);pointer-events:none}

    /* ── TABLE CARD ── */
    .table-card{background:#fff;border-radius:20px;box-shadow:var(--shadow);overflow:hidden;animation:fadeUp .4s ease .1s both}
    .table-card-header{padding:20px 26px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:16px}
    .table-card-hl{display:flex;align-items:center;gap:13px}
    .header-icon{width:40px;height:40px;background:var(--red-light);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
    .table-card-header h4{font-size:15px;font-weight:700;color:var(--ink)}
    .table-card-header p{font-size:12px;color:var(--ink-soft);margin-top:1px}

    /* ── TABLE ── */
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse}
    thead th{background:#f8f8fc;color:var(--ink-soft);font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:13px 16px;text-align:left;border-bottom:2px solid var(--line);white-space:nowrap}
    tbody tr{border-bottom:1px solid var(--line);transition:background .15s}
    tbody tr:last-child{border-bottom:none}
    tbody tr:hover{background:#fafafe}
    tbody td{padding:12px 16px;font-size:13px;color:var(--ink);vertical-align:middle}

    /* ── FOTO CELL ── */
    .foto-cell{display:flex;align-items:center;gap:13px}
    .foto-avatar{width:52px;height:52px;border-radius:12px;object-fit:cover;border:2px solid var(--line);flex-shrink:0;background:var(--bg)}
    .foto-avatar-placeholder{width:52px;height:52px;border-radius:12px;background:linear-gradient(135deg,var(--red-light),#f0e6e4);border:2px solid rgba(192,57,43,.15);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;font-weight:700;color:var(--red)}
    .td-name{font-weight:700;color:var(--ink);font-size:13.5px}
    .td-sub{font-size:11px;color:var(--ink-soft);margin-top:2px}

    /* ── RANK BADGE (baru, samakan dgn Data Pendaftar) ── */
    .rank-badge{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;margin:0 auto}
    .rank-badge.gold{background:#fef9e7;color:#d4a843;border:1.5px solid #f6e05e}
    .rank-badge.silver{background:#f5f5f8;color:#718096;border:1.5px solid #e2e8f0}
    .rank-badge.bronze{background:#fef3ec;color:#c05621;border:1.5px solid #fed7aa}
    .rank-badge.normal{background:#f7f7fb;color:var(--ink-soft);border:1.5px solid var(--line)}
    .usia-warning-badge{display:inline-flex;align-items:center;gap:4px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:700;color:#856404}

    /* ── BERKAS DOTS ── */
    .berkas-dots{display:flex;gap:5px;flex-wrap:nowrap}
    .bdot{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:13px;border:1.5px solid transparent;position:relative;cursor:default}
    .bdot.ada{background:var(--green-light);border-color:#9ae6b4}
    .bdot.tidak{background:#f5f5f7;border-color:var(--line);opacity:.5}
    .bdot[title]:hover::after{content:attr(title);position:absolute;bottom:calc(100% + 6px);left:50%;transform:translateX(-50%);background:var(--ink);color:#fff;font-size:10px;font-weight:600;padding:4px 8px;border-radius:5px;white-space:nowrap;pointer-events:none;z-index:10}

    /* ── STATUS PILL ── */
    .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap}
    .pill.diterima{background:var(--green-light);color:var(--green);border:1px solid #9ae6b4}
    .pill.ditolak{background:var(--red-light);color:var(--red);border:1px solid #feb2b2}
    .pill.menunggu{background:#fdf6e3;color:#b7791f;border:1px solid #f6e05e}
    .pill.verifikasi{background:var(--blue-light);color:var(--blue);border:1px solid #bfdbfe}
    .pill.cadangan{background:#e0f2fe;color:#0369a1;border:1px solid #7dd3fc}

    /* ── AKSI BUTTONS ── */
    .aksi-wrap{display:flex;gap:5px;flex-wrap:nowrap}
    .btn-sm{display:inline-flex;align-items:center;gap:4px;border:none;padding:6px 11px;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;white-space:nowrap}
    .btn-sm-dark{background:var(--ink);color:#fff}
    .btn-sm-dark:hover{background:var(--red);color:#fff}
    .btn-sm-green{background:var(--green-light);color:var(--green);border:1px solid #9ae6b4 !important}
    .btn-sm-green:hover{background:var(--green);color:#fff;border-color:var(--green) !important}
    .btn-sm-blue{background:var(--blue-light);color:var(--blue);border:1px solid #bfdbfe !important}
    .btn-sm-blue:hover{background:var(--blue);color:#fff;border-color:var(--blue) !important}
    .btn-sm-red{background:var(--red-light);color:var(--red);border:1px solid #feb2b2 !important}
    .btn-sm-red:hover{background:var(--red);color:#fff;border-color:var(--red) !important}
    .btn-sm-yellow{background:#fef9c3;color:#a16207;border:1px solid #fde047 !important}
    .btn-sm-yellow:hover{background:#eab308;color:#fff;border-color:#eab308 !important}

    /* ── PAGINATION ── */
    .pagination-wrap{padding:16px 26px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;font-size:13px;color:var(--ink-soft);flex-wrap:wrap;gap:12px}

    /* ── MODAL OVERLAY ── */
    .modal-overlay{position:fixed;inset:0;background:rgba(26,26,46,.6);backdrop-filter:blur(6px);z-index:3000;display:none;align-items:flex-start;justify-content:center;padding:24px 16px;overflow-y:auto}
    .modal-overlay.show{display:flex}

    /* ── MODAL VERIFIKASI DETAIL ── */
    .modal-verif-box{background:#fff;border-radius:22px;width:100%;max-width:860px;box-shadow:0 24px 80px rgba(26,26,46,.18);animation:fadeUp .3s ease;margin:auto}
    .modal-verif-header{border-radius:22px 22px 0 0;overflow:hidden}
    .verif-hero{background:linear-gradient(135deg,var(--ink) 0%,#2d2d52 100%);padding:28px 30px 24px;display:flex;align-items:center;gap:22px;position:relative}
    .verif-foto{width:84px;height:84px;border-radius:16px;object-fit:cover;border:3px solid rgba(255,255,255,.25)}
    .verif-foto-placeholder{width:84px;height:84px;border-radius:16px;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:rgba(255,255,255,.7);flex-shrink:0}
    .verif-hero-info{flex:1}
    .verif-hero-info h3{font-family:'DM Serif Display',serif;font-size:22px;color:#fff;margin-bottom:4px}
    .verif-hero-info p{font-size:13px;color:rgba(255,255,255,.6);margin-bottom:10px}
    .verif-hero-badges{display:flex;gap:8px;flex-wrap:wrap}
    .verif-hero-badge{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:7px;padding:4px 12px;font-size:11px;font-weight:600;color:rgba(255,255,255,.9)}
    .modal-close-hero{position:absolute;top:18px;right:18px;width:32px;height:32px;background:rgba(255,255,255,.15);border:none;border-radius:9px;color:#fff;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s}
    .modal-close-hero:hover{background:rgba(255,255,255,.3)}

    /* ── TABS ── */
    .verif-tabs{display:flex;border-bottom:2px solid var(--line);padding:0 30px;background:#fff}
    .verif-tab{padding:14px 18px;font-size:13px;font-weight:600;color:var(--ink-soft);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s;white-space:nowrap}
    .verif-tab.active{color:var(--red);border-bottom-color:var(--red)}

    .verif-panels{padding:26px 30px}
    .verif-panel{display:none}
    .verif-panel.active{display:block}

    /* ── INFO GRID ── */
    .info-section-title{font-size:11px;font-weight:700;color:var(--ink-soft);letter-spacing:1px;text-transform:uppercase;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--line)}
    .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 24px;margin-bottom:22px}
    .info-item label{display:block;font-size:11px;font-weight:600;color:var(--ink-soft);letter-spacing:.3px;margin-bottom:3px}
    .info-item span{font-size:13.5px;font-weight:600;color:var(--ink)}
    .info-item span.empty{color:var(--ink-soft);font-weight:400;font-style:italic}

    /* ── ORTU CARD ── */
    .ortu-card{background:#f8f8fc;border-radius:14px;padding:18px 20px;margin-bottom:18px;border:1px solid var(--line)}
    .ortu-card-title{font-size:12px;font-weight:700;color:var(--ink-soft);letter-spacing:.8px;text-transform:uppercase;margin-bottom:14px;display:flex;align-items:center;gap:8px}
    .ortu-card-title span{font-size:16px}

    /* ── BERKAS PANEL ── */
    .berkas-list-item{display:flex;align-items:center;justify-content:space-between;padding:16px 0;border-bottom:1px solid var(--line);gap:14px}
    .berkas-list-item:last-child{border-bottom:none}
    .berkas-list-left{display:flex;align-items:center;gap:14px}
    .berkas-list-icon{width:44px;height:44px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
    .berkas-list-icon.ada{background:var(--green-light)}
    .berkas-list-icon.tidak{background:#f5f5f7}
    .berkas-list-name{font-size:14px;font-weight:700;color:var(--ink)}
    .berkas-list-status{font-size:12px;margin-top:3px}
    .berkas-list-status.ada{color:var(--green)}
    .berkas-list-status.tidak{color:var(--ink-soft)}
    .berkas-list-actions{display:flex;gap:8px;flex-shrink:0}
    .btn-view-file{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;background:var(--ink);color:#fff;border:none;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none}
    .btn-view-file:hover{background:var(--red)}
    .btn-dl-file{display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:8px;background:var(--green-light);color:var(--green);border:1px solid #9ae6b4;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none}
    .btn-dl-file:hover{background:var(--green);color:#fff;border-color:var(--green)}

    /* ── KETERANGAN TEXTAREA ── */
    .keterangan-wrap{width:100%;margin-bottom:12px}
    .keterangan-wrap label{display:block;font-size:11px;font-weight:700;color:var(--ink-soft);letter-spacing:.3px;margin-bottom:6px;text-transform:uppercase}
    .keterangan-wrap textarea{width:100%;border:1.5px solid var(--line);border-radius:10px;padding:10px 12px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--ink);resize:vertical;outline:none;transition:border-color .2s;box-sizing:border-box}
    .keterangan-wrap textarea:focus{border-color:var(--red)}
    .keterangan-hint{font-size:11px;color:var(--ink-soft);margin-top:5px}

    /* ── MODAL FOOTER AKSI ── */
    .verif-modal-footer{padding:18px 30px;border-top:1px solid var(--line);background:#f8f8fc;border-radius:0 0 22px 22px;display:flex;flex-direction:column;gap:10px}
    .verif-modal-footer-btns{display:flex;gap:10px;flex-wrap:wrap;width:100%}
    .act-btn-lg{flex:1;min-width:120px;display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:13px 16px;border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;border:none;transition:all .15s}
    .act-verif-lg{background:var(--blue-light);color:var(--blue);border:1.5px solid #bfdbfe !important}
    .act-verif-lg:hover{background:var(--blue);color:#fff;border-color:var(--blue) !important}
    .act-acc-lg{background:var(--green);color:#fff}
    .act-acc-lg:hover{background:#15803d}
    .act-cad-lg{background:#fef9c3;color:#a16207;border:1.5px solid #fde047 !important}
    .act-cad-lg:hover{background:#eab308;color:#fff;border-color:#eab308 !important}
    .act-rej-lg{background:var(--red-light);color:var(--red);border:1.5px solid rgba(192,57,43,.2) !important}
    .act-rej-lg:hover{background:var(--red);color:#fff;border-color:var(--red) !important}

    /* ── EMPTY STATE ── */
    .empty-table{text-align:center;padding:64px 24px;color:var(--ink-soft)}
    .empty-table .empty-ico{font-size:40px;margin-bottom:12px}
    .empty-table p{font-size:14px}

    /* ══════════════════════════════════════════════════════════
       VIEWER BERKAS IN-PAGE (ganti target="_blank")
       ══════════════════════════════════════════════════════════ */
    .file-viewer-overlay{
        position:fixed; inset:0; background:rgba(10,10,18,.92);
        z-index:4000; display:none; flex-direction:column;
    }
    .file-viewer-overlay.show{ display:flex; }
    .fv-topbar{
        flex-shrink:0; height:60px; background:#15151f;
        display:flex; align-items:center; gap:12px;
        padding:0 18px; border-bottom:1px solid rgba(255,255,255,.08);
    }
    .fv-back-btn{
        display:inline-flex; align-items:center; gap:7px;
        background:rgba(255,255,255,.1); color:#fff; border:1px solid rgba(255,255,255,.18);
        padding:8px 16px; border-radius:9px; font-family:'Plus Jakarta Sans',sans-serif;
        font-size:13px; font-weight:700; cursor:pointer; transition:all .18s;
        flex-shrink:0;
    }
    .fv-back-btn:hover{ background:var(--red); border-color:var(--red); }
    .fv-title{
        color:rgba(255,255,255,.85); font-size:13px; font-weight:600;
        overflow:hidden; text-overflow:ellipsis; white-space:nowrap; flex:1;
    }
    .fv-actions{ display:flex; gap:8px; flex-shrink:0; }
    .fv-dl-btn{
        display:inline-flex; align-items:center; gap:6px;
        background:var(--green); color:#fff; border:none;
        padding:8px 16px; border-radius:9px; font-family:'Plus Jakarta Sans',sans-serif;
        font-size:13px; font-weight:700; cursor:pointer; text-decoration:none;
        transition:background .18s;
    }
    .fv-dl-btn:hover{ background:#15803d; }
    .fv-body{
        flex:1; overflow:auto; display:flex; align-items:center; justify-content:center;
        padding:20px;
    }
    .fv-body img{
        max-width:100%; max-height:100%; object-fit:contain;
        border-radius:8px; box-shadow:0 8px 40px rgba(0,0,0,.4);
    }
    .fv-body iframe{
        width:100%; height:100%; border:none; border-radius:8px; background:#fff;
        max-width:900px;
    }
    .fv-body .fv-unsupported{
        color:rgba(255,255,255,.7); text-align:center; font-size:14px; max-width:360px;
        display:flex; flex-direction:column; align-items:center; gap:14px;
    }
    .fv-body .fv-unsupported .fv-unsupported-icon{ font-size:40px; }

    @media(max-width:640px){
        .info-grid{grid-template-columns:1fr}
        .search-wrap{margin-left:0;width:100%}
        .search-input{width:100%}
        .aksi-wrap{flex-wrap:wrap}
        .verif-hero{flex-direction:column;text-align:center}
        .verif-modal-footer-btns{flex-direction:column}

        /* Viewer di mobile */
        .fv-topbar{ height:auto; padding:10px 12px; flex-wrap:wrap; gap:8px; }
        .fv-title{ order:3; flex-basis:100%; font-size:12px; text-align:center; }
        .fv-back-btn{ font-size:12.5px; padding:8px 12px; }
        .fv-dl-btn{ font-size:12.5px; padding:8px 12px; }
        .fv-body{ padding:10px; }
    }
</style>
@endpush

@section('content')

@php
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

    $semua = $pendaftaran->map(function ($item) use ($refDate, $parseJarak) {
        $item->usia_hitung = (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate);
        $item->jarak_num   = $parseJarak($item->jarak);
        return $item;
    });

    $lolos      = $semua->filter(fn($item) => $item->usia_hitung >= 6)->values();
    $tidakLolos = $semua->filter(fn($item) => $item->usia_hitung < 6)->values();

    $usiaMin   = $lolos->min('usia_hitung')  ?? 0;
    $usiaMax   = $lolos->max('usia_hitung')  ?? 0;
    $jarakMin  = $lolos->whereNotNull('jarak_num')->min('jarak_num') ?? 0;
    $jarakMax  = $lolos->whereNotNull('jarak_num')->max('jarak_num') ?? 0;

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

    $pendaftaranTerurut  = $lolos->concat($tidakLolos);
    $totalLolosUsia      = $lolos->count();
    $totalTidakLolosUsia = $tidakLolos->count();
@endphp

{{-- HERO --}}
<div class="page-hero" style="animation:fadeUp .4s ease both;">
    <div class="hero-greeting">✅ Verifikasi Berkas</div>
    <div class="hero-text">
        <h1>Pemeriksaan Dokumen Calon Siswa</h1>
        <p>Total <strong style="color:white;">{{ $pendaftaran->count() }}</strong> pendaftar —
           <strong style="color:white;">{{ $menunggu ?? $pendaftaran->where('status','Menunggu')->count() }}</strong> menunggu verifikasi</p>
    </div>
</div>

@if(session('success'))
<div style="display:flex;align-items:center;gap:10px;padding:14px 20px;border-radius:12px;background:var(--green-light);border:1px solid #9ae6b4;color:var(--green);font-size:14px;font-weight:600;margin-bottom:20px;">
    ✅ {{ session('success') }}
</div>
@endif

{{-- FILTER BAR --}}
<div class="filter-bar">
    <span class="filter-bar-title">Filter:</span>
    <button class="filter-btn active" onclick="filterTable('semua',this)">Semua ({{ $pendaftaran->count() }})</button>
    <button class="filter-btn" onclick="filterTable('Menunggu',this)">⏳ Menunggu ({{ $menunggu ?? $pendaftaran->where('status','Menunggu')->count() }})</button>
    <button class="filter-btn" onclick="filterTable('Diverifikasi',this)">✅ Diverifikasi ({{ $diverifikasi ?? $pendaftaran->where('status','Diverifikasi')->count() }})</button>
    <button class="filter-btn" onclick="filterTable('Diterima',this)">🎉 Diterima ({{ $diterima ?? $pendaftaran->where('status','Diterima')->count() }})</button>
    <button class="filter-btn" onclick="filterTable('Cadangan',this)">📌 Cadangan ({{ $cadangan ?? $pendaftaran->where('status','Cadangan')->count() }})</button>
    <button class="filter-btn" onclick="filterTable('Ditolak',this)">❌ Ditolak ({{ $ditolak ?? $pendaftaran->where('status','Ditolak')->count() }})</button>
    <div class="search-wrap">
        <span class="search-icon">🔍</span>
        <input type="text" class="search-input" placeholder="Cari nama pendaftar..."
               oninput="searchTable(this.value)">
    </div>
</div>

{{-- TABLE CARD --}}
<div class="table-card">
    <div class="table-card-header">
        <div class="table-card-hl">
            <div class="header-icon">✅</div>
            <div>
                <h4>Daftar Berkas Pendaftar</h4>
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:48px;">No</th>
                    <th>Pendaftar</th>
                    <th>Usia</th>
                    <th>Asal Daerah</th>
                    <th>Jarak</th>
                    <th>Berkas</th>
                    <th>Tgl. Daftar</th>
                    <th>Status</th>
                    <th style="width:220px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabel-body">
                @forelse($pendaftaranTerurut as $item)
                @php
                    $rankDisplay = $loop->iteration;
                    $memenuhi    = $item->usia_hitung >= 6;
                    $berkas = $item->berkas;
                    $fotoUrl = ($berkas && $berkas->foto) ? asset('storage/'.$berkas->foto) : null;
                    $inisial = strtoupper(substr($item->nama_lengkap, 0, 1));
                    $st = strtolower($item->status);
                    $hasKK     = $berkas && $berkas->kk;
                    $hasAkta   = $berkas && $berkas->akta;
                    $hasFoto   = $berkas && $berkas->foto;
                    $hasIjazah = $berkas && $berkas->ijazah_tk;
                    $totalBerkas = (int)$hasKK + (int)$hasAkta + (int)$hasFoto + (int)$hasIjazah;
                @endphp
                <tr data-status="{{ $item->status }}"
                    data-search="{{ strtolower($item->nama_lengkap) }}"
                    style="{{ !$memenuhi ? 'opacity:0.7;background:#fffbf0;' : '' }}">

                    {{-- NOMOR URUT / RANK --}}
                    <td style="text-align:center;">
                        @if(!$memenuhi)
                            <span title="Belum memenuhi syarat usia">⚠️</span>
                        @elseif($rankDisplay == 1)
                            <div class="rank-badge gold">🥇</div>
                        @elseif($rankDisplay == 2)
                            <div class="rank-badge silver">🥈</div>
                        @elseif($rankDisplay == 3)
                            <div class="rank-badge bronze">🥉</div>
                        @else
                            <div class="rank-badge normal">{{ $rankDisplay }}</div>
                        @endif
                    </td>

                    <td>
                        <div class="foto-cell">
                            @if($fotoUrl)
                                <img src="{{ $fotoUrl }}" alt="Foto" class="foto-avatar">
                            @else
                                <div class="foto-avatar-placeholder">{{ $inisial }}</div>
                            @endif
                            <div>
                                <div class="td-name">{{ $item->nama_lengkap }}</div>
                                <div class="td-sub">{{ $item->jenis_kelamin }} · {{ $item->agama }}</div>
                            </div>
                        </div>
                    </td>

                    <td style="text-align:center;">
                        @if($memenuhi)
                            <span style="font-weight:700;">{{ $item->usia_hitung }}<span style="font-weight:400;font-size:11px;color:var(--ink-soft);"> thn</span></span>
                        @else
                            <span class="usia-warning-badge" title="Syarat usia minimal 6 tahun per 1 Juli 2026">
                                ⚠ {{ $item->usia_hitung }} thn
                            </span>
                        @endif
                    </td>

                    <td>
                        <div style="font-size:13px;">{{ $item->desa ?: '—' }}</div>
                        <div class="td-sub">{{ $item->kecamatan }}</div>
                    </td>

                    <td style="font-weight:700;">
                        {{ $item->jarak_num !== null ? number_format($item->jarak_num, 1).' km' : '—' }}
                    </td>

                    <td>
                        <div class="berkas-dots">
                            <div class="bdot {{ $hasKK ? 'ada' : 'tidak' }}" title="Kartu Keluarga">🏠</div>
                            <div class="bdot {{ $hasAkta ? 'ada' : 'tidak' }}" title="Akta Kelahiran">📜</div>
                            <div class="bdot {{ $hasFoto ? 'ada' : 'tidak' }}" title="Pas Foto">🖼️</div>
                            <div class="bdot {{ $hasIjazah ? 'ada' : 'tidak' }}" title="Ijazah TK">🎓</div>
                        </div>
                        <div style="font-size:11px;color:var(--ink-soft);margin-top:5px;">
                            {{ $totalBerkas }}/4 dokumen
                        </div>
                    </td>

                    <td style="font-size:12px;color:var(--ink-soft);">
                        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                    </td>

                    <td>
                        @if($st=='diterima')         <span class="pill diterima">🎉 Diterima</span>
                        @elseif($st=='ditolak')      <span class="pill ditolak">❌ Ditolak</span>
                        @elseif($st=='cadangan')     <span class="pill cadangan">📌 Cadangan</span>
                        @elseif($st=='diverifikasi') <span class="pill verifikasi">✅ Diverifikasi</span>
                        @else                        <span class="pill menunggu">⏳ Menunggu</span>
                        @endif
                    </td>

                    <td>
                        <div class="aksi-wrap">
                            <button class="btn-sm btn-sm-dark"
                                onclick="bukaVerif({{ $item->id }})">🔍 Periksa</button>
                            <form method="POST" action="{{ route('admin.update-status', $item->id) }}"
                                  style="display:contents" id="quick-form-{{ $item->id }}">
                                @csrf @method('PUT')
                                <button type="submit" name="status" value="Diterima"
                                    class="btn-sm btn-sm-green"
                                    onclick="return confirm('Terima {{ $item->nama_lengkap }}?')">🎉</button>
                                <button type="submit" name="status" value="Cadangan"
                                    class="btn-sm btn-sm-yellow"
                                    onclick="return confirm('Jadikan {{ $item->nama_lengkap }} sebagai cadangan?')">📌</button>
                                <button type="submit" name="status" value="Ditolak"
                                    class="btn-sm btn-sm-red"
                                    onclick="return confirm('Tolak {{ $item->nama_lengkap }}?')">✕</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-table">
                            <div class="empty-ico">✅</div>
                            <p>Semua berkas sudah diverifikasi — tidak ada yang menunggu.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span>
            Menampilkan <strong>{{ $pendaftaranTerurut->count() }}</strong> dari <strong>{{ $pendaftaran->count() }}</strong> pendaftar
        </span>
    </div>
</div>

{{-- ── DATA STORE TERSEMBUNYI UNTUK JS ── --}}
<div id="data-store" style="display:none;">
    @foreach($pendaftaranTerurut as $item)
    @php $b = $item->berkas; @endphp
    <div class="vdata"
         data-id="{{ $item->id }}"
         data-nama="{{ $item->nama_lengkap }}"
         data-nik="{{ $item->nik }}"
         data-no-kk="{{ $item->no_kk }}"
         data-tempat-lahir="{{ $item->tempat_lahir }}"
         data-tanggal-lahir="{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') }}"
         data-usia="{{ $item->usia_hitung }}"
         data-jenis-kelamin="{{ $item->jenis_kelamin }}"
         data-agama="{{ $item->agama }}"
         data-anak-ke="{{ $item->anak_ke }}"
         data-kewarganegaraan="{{ $item->kewarganegaraan ?? 'Indonesia' }}"
         data-berkebutuhan-khusus="{{ $item->berkebutuhan_khusus ?? 'Tidak' }}"
         data-alamat="{{ $item->alamat }}"
         data-desa="{{ $item->desa }}"
         data-kecamatan="{{ $item->kecamatan }}"
         data-kode-pos="{{ $item->kode_pos }}"
         data-jarak="{{ $item->jarak_num !== null ? $item->jarak_num : '' }}"
         data-nama-ayah="{{ $item->nama_ayah }}"
         data-nik-ayah="{{ $item->nik_ayah }}"
         data-tahun-lahir-ayah="{{ $item->tahun_lahir_ayah }}"
         data-pendidikan-ayah="{{ $item->pendidikan_ayah }}"
         data-pekerjaan-ayah="{{ $item->pekerjaan_ayah }}"
         data-penghasilan-ayah="{{ $item->penghasilan_ayah }}"
         data-nama-ibu="{{ $item->nama_ibu }}"
         data-nik-ibu="{{ $item->nik_ibu }}"
         data-tahun-lahir-ibu="{{ $item->tahun_lahir_ibu }}"
         data-pendidikan-ibu="{{ $item->pendidikan_ibu }}"
         data-pekerjaan-ibu="{{ $item->pekerjaan_ibu }}"
         data-penghasilan-ibu="{{ $item->penghasilan_ibu }}"
         data-no-hp="{{ $item->no_hp }}"
         data-status="{{ $item->status }}"
         data-keterangan="{{ $item->keterangan }}"
         data-tgl-daftar="{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}"
         data-foto="{{ ($b && $b->foto) ? asset('storage/'.$b->foto) : '' }}"
         data-file-kk="{{ ($b && $b->kk) ? asset('storage/'.$b->kk) : '' }}"
         data-file-akta="{{ ($b && $b->akta) ? asset('storage/'.$b->akta) : '' }}"
         data-file-foto="{{ ($b && $b->foto) ? asset('storage/'.$b->foto) : '' }}"
         data-file-ijazah="{{ ($b && $b->ijazah_tk) ? asset('storage/'.$b->ijazah_tk) : '' }}"
         data-update-url="{{ route('admin.update-status', $item->id) }}"
    ></div>
    @endforeach
</div>

@endsection

@push('scripts')

{{-- ════════════ MODAL VERIFIKASI ════════════ --}}
<div class="modal-overlay" id="modal-verif">
    <div class="modal-verif-box">

        {{-- HERO HEADER --}}
        <div class="modal-verif-header">
            <div class="verif-hero">
                <div id="v-foto-wrap">
                    <img id="v-foto" src="" alt="Foto" class="verif-foto" style="display:none;">
                    <div id="v-foto-placeholder" class="verif-foto-placeholder">?</div>
                </div>
                <div class="verif-hero-info">
                    <h3 id="v-nama">—</h3>
                    <p id="v-nik-display">NIK: —</p>
                    <div class="verif-hero-badges">
                        <span class="verif-hero-badge" id="v-badge-usia">—</span>
                        <span class="verif-hero-badge" id="v-badge-jk">—</span>
                        <span class="verif-hero-badge" id="v-badge-status">—</span>
                        <span class="verif-hero-badge" id="v-badge-tgl">Daftar: —</span>
                    </div>
                </div>
                <button class="modal-close-hero" onclick="tutupVerif()">✕</button>
            </div>

            <div class="verif-tabs">
                <div class="verif-tab active" onclick="switchVTab('pribadi',this)">👤 Data Pribadi</div>
                <div class="verif-tab" onclick="switchVTab('ortu',this)">👨‍👩‍👧 Orang Tua</div>
                <div class="verif-tab" onclick="switchVTab('berkas',this)">📁 Berkas Dokumen</div>
            </div>
        </div>

        {{-- PANELS --}}
        <div class="verif-panels">

            {{-- TAB 1: PRIBADI --}}
            <div class="verif-panel active" id="vpanel-pribadi">
                <div class="info-section-title">Identitas Siswa</div>
                <div class="info-grid">
                    <div class="info-item"><label>Nama Lengkap</label><span id="v-nama-full">—</span></div>
                    <div class="info-item"><label>NIK</label><span id="v-nik">—</span></div>
                    <div class="info-item"><label>No. Kartu Keluarga</label><span id="v-kk">—</span></div>
                    <div class="info-item"><label>Tempat / Tgl. Lahir</label><span id="v-ttl">—</span></div>
                    <div class="info-item"><label>Usia</label><span id="v-usia">—</span></div>
                    <div class="info-item"><label>Jenis Kelamin</label><span id="v-jk">—</span></div>
                    <div class="info-item"><label>Agama</label><span id="v-agama">—</span></div>
                    <div class="info-item"><label>Anak Ke-</label><span id="v-anak">—</span></div>
                    <div class="info-item"><label>Kewarganegaraan</label><span id="v-kewarganegaraan">—</span></div>
                    <div class="info-item"><label>Kebutuhan Khusus</label><span id="v-berkebutuhan">—</span></div>
                </div>
                <div class="info-section-title">Domisili</div>
                <div class="info-grid">
                    <div class="info-item" style="grid-column:1/-1"><label>Alamat Lengkap</label><span id="v-alamat">—</span></div>
                    <div class="info-item"><label>Desa / Kelurahan</label><span id="v-desa">—</span></div>
                    <div class="info-item"><label>Kecamatan</label><span id="v-kecamatan">—</span></div>
                    <div class="info-item"><label>Kode Pos</label><span id="v-kodepos">—</span></div>
                    <div class="info-item"><label>Jarak ke Sekolah</label><span id="v-jarak">—</span></div>
                    <div class="info-item"><label>No. HP Orang Tua</label><span id="v-hp">—</span></div>
                </div>
                <div class="info-section-title">Keterangan Admin</div>
                <div class="info-grid">
                    <div class="info-item" style="grid-column:1/-1">
                        <label>Keterangan / Alasan (Ditolak / Cadangan)</label>
                        <span id="v-keterangan">—</span>
                    </div>
                </div>
            </div>

            {{-- TAB 2: ORANG TUA --}}
            <div class="verif-panel" id="vpanel-ortu">

                {{-- AYAH --}}
                <div class="ortu-card">
                    <div class="ortu-card-title"><span>👨</span> Data Ayah / Wali Laki-laki</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Nama Ayah</label>
                            <span id="v-ayah">—</span>
                        </div>
                        <div class="info-item">
                            <label>NIK Ayah</label>
                            <span id="v-nik-ayah">—</span>
                        </div>
                        <div class="info-item">
                            <label>Tahun Lahir</label>
                            <span id="v-tahun-lahir-ayah">—</span>
                        </div>
                        <div class="info-item">
                            <label>Pendidikan Terakhir</label>
                            <span id="v-pendidikan-ayah">—</span>
                        </div>
                        <div class="info-item">
                            <label>Pekerjaan</label>
                            <span id="v-pekerjaan-ayah">—</span>
                        </div>
                        <div class="info-item">
                            <label>Penghasilan per Bulan</label>
                            <span id="v-penghasilan-ayah">—</span>
                        </div>
                    </div>
                </div>

                {{-- IBU --}}
                <div class="ortu-card">
                    <div class="ortu-card-title"><span>👩</span> Data Ibu / Wali Perempuan</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Nama Ibu</label>
                            <span id="v-ibu">—</span>
                        </div>
                        <div class="info-item">
                            <label>NIK Ibu</label>
                            <span id="v-nik-ibu">—</span>
                        </div>
                        <div class="info-item">
                            <label>Tahun Lahir</label>
                            <span id="v-tahun-lahir-ibu">—</span>
                        </div>
                        <div class="info-item">
                            <label>Pendidikan Terakhir</label>
                            <span id="v-pendidikan-ibu">—</span>
                        </div>
                        <div class="info-item">
                            <label>Pekerjaan</label>
                            <span id="v-pekerjaan-ibu">—</span>
                        </div>
                        <div class="info-item">
                            <label>Penghasilan per Bulan</label>
                            <span id="v-penghasilan-ibu">—</span>
                        </div>
                    </div>
                </div>

                {{-- KONTAK --}}
                <div class="info-section-title">Kontak</div>
                <div class="info-grid">
                    <div class="info-item">
                        <label>No. HP Orang Tua / Wali</label>
                        <span id="v-hp-ortu">—</span>
                    </div>
                </div>

            </div>

            {{-- TAB 3: BERKAS --}}
            <div class="verif-panel" id="vpanel-berkas">
                <div class="info-section-title">Dokumen yang Diunggah</div>
                <div id="v-berkas-list">
                    @php
                        $docDefs = [
                            ['key'=>'kk',     'label'=>'Kartu Keluarga',      'icon'=>'🏠'],
                            ['key'=>'akta',   'label'=>'Akta Kelahiran',       'icon'=>'📜'],
                            ['key'=>'foto',   'label'=>'Pas Foto',             'icon'=>'🖼️'],
                            ['key'=>'ijazah', 'label'=>'Ijazah / Surat TK',   'icon'=>'🎓'],
                        ];
                    @endphp
                    @foreach($docDefs as $doc)
                    <div class="berkas-list-item" id="bli-{{ $doc['key'] }}">
                        <div class="berkas-list-left">
                            <div class="berkas-list-icon tidak" id="bli-icon-{{ $doc['key'] }}">{{ $doc['icon'] }}</div>
                            <div>
                                <div class="berkas-list-name">{{ $doc['label'] }}</div>
                                <div class="berkas-list-status tidak" id="bli-status-{{ $doc['key'] }}">Memeriksa...</div>
                            </div>
                        </div>
                        <div class="berkas-list-actions" id="bli-actions-{{ $doc['key'] }}">
                            {{-- diisi via JS --}}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- FOOTER AKSI --}}
        <div class="verif-modal-footer">
            <div class="keterangan-wrap">
                <label>Keterangan (untuk status Ditolak / Cadangan)</label>
                <textarea id="input-keterangan" rows="2"
                    placeholder="Contoh: Berkas Akta Kelahiran tidak terbaca / Kuota kelas penuh, dimasukkan dalam daftar cadangan..."></textarea>
                <div class="keterangan-hint">Wajib diisi jika memilih status <strong>Ditolak</strong> atau <strong>Cadangan</strong>. Keterangan ini akan terlihat oleh pendaftar.</div>
            </div>
            <form id="form-modal-status" method="POST" class="verif-modal-footer-btns">
                @csrf @method('PUT')
                <input type="hidden" name="keterangan" id="hidden-keterangan">
                <button type="button" id="btn-verifikasi-modal"
                    class="act-btn-lg act-verif-lg">✓ Verifikasi</button>
                <button type="button" id="btn-terima-modal"
                    class="act-btn-lg act-acc-lg">🎉 Terima Pendaftar</button>
                <button type="button" id="btn-cadangan-modal"
                    class="act-btn-lg act-cad-lg">📌 Cadangan</button>
                <button type="button" id="btn-tolak-modal"
                    class="act-btn-lg act-rej-lg">✕ Tolak</button>
            </form>
        </div>

    </div>
</div>

{{-- ════════════ VIEWER BERKAS IN-PAGE ════════════ --}}
<div class="file-viewer-overlay" id="file-viewer">
    <div class="fv-topbar">
        <button class="fv-back-btn" onclick="tutupFileViewer()">← Kembali ke Detail</button>
        <span class="fv-title" id="fv-title">Dokumen</span>
        <div class="fv-actions">
            <a href="#" id="fv-download-btn" class="fv-dl-btn" download>⬇ Unduh</a>
        </div>
    </div>
    <div class="fv-body" id="fv-body">
        {{-- diisi dinamis: <img> untuk gambar, <iframe> untuk PDF --}}
    </div>
</div>

<script>
/* ── FILTER & SEARCH ── */
function filterTable(status, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('#tabel-body tr[data-status]').forEach(row => {
        row.style.display = (status === 'semua' || row.dataset.status === status) ? '' : 'none';
    });
}
function searchTable(val) {
    const q = val.toLowerCase();
    document.querySelectorAll('#tabel-body tr[data-search]').forEach(row => {
        row.style.display = row.dataset.search.includes(q) ? '' : 'none';
    });
}

/* ── TABS ── */
function switchVTab(name, el) {
    document.querySelectorAll('.verif-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.verif-panel').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('vpanel-' + name).classList.add('active');
}

/* ── SUBMIT STATUS HELPER ── */
function submitStatus(status, namaLabel) {
    const form       = document.getElementById('form-modal-status');
    const keterangan = document.getElementById('input-keterangan').value.trim();
    const needsKet   = ['Ditolak', 'Cadangan'].includes(status);

    if (needsKet && !keterangan) {
        alert('Mohon isi keterangan terlebih dahulu untuk status ' + status + '.');
        document.getElementById('input-keterangan').focus();
        return;
    }

    const konfirmasi = confirm(
        status === 'Ditolak'    ? 'Tolak pendaftar ' + namaLabel + '?' :
        status === 'Cadangan'   ? 'Jadikan ' + namaLabel + ' sebagai cadangan?' :
        status === 'Diterima'   ? 'Terima pendaftar ' + namaLabel + '?' :
                                  'Verifikasi berkas ' + namaLabel + '?'
    );
    if (!konfirmasi) return;

    document.getElementById('hidden-keterangan').value = keterangan;

    let existingStatus = form.querySelector('input[name="status"]');
    if (existingStatus) existingStatus.remove();
    const statusInput = document.createElement('input');
    statusInput.type  = 'hidden';
    statusInput.name  = 'status';
    statusInput.value = status;
    form.appendChild(statusInput);

    form.submit();
}

/* ── FORMAT PENGHASILAN ── */
function formatPenghasilan(val) {
    if (!val) return '—';
    const map = {
        '< 500.000':             '< Rp 500.000',
        '500.000 - 1.000.000':   'Rp 500.000 – 1.000.000',
        '1.000.000 - 3.000.000': 'Rp 1.000.000 – 3.000.000',
        '> 3.000.000':           '> Rp 3.000.000',
    };
    return map[val] || val;
}

/* ── MODAL VERIFIKASI ── */
function bukaVerif(id) {
    const el = document.querySelector(`.vdata[data-id="${id}"]`);
    if (!el) return;
    const d = el.dataset;

    document.querySelectorAll('.verif-tab').forEach((t, i) => t.classList.toggle('active', i === 0));
    document.querySelectorAll('.verif-panel').forEach((p, i) => p.classList.toggle('active', i === 0));

    const foto = document.getElementById('v-foto');
    const fp   = document.getElementById('v-foto-placeholder');
    if (d.foto) {
        foto.src = d.foto; foto.style.display = ''; fp.style.display = 'none';
    } else {
        foto.style.display = 'none'; fp.style.display = '';
        fp.textContent = (d.nama || '?').charAt(0).toUpperCase();
    }

    setTxt('v-nama', d.nama);
    setTxt('v-nik-display', 'NIK: ' + (d.nik || '—'));
    setTxt('v-badge-usia', (d.usia || '—') + ' tahun');
    setTxt('v-badge-jk', d.jenisKelamin || '—');
    setTxt('v-badge-status', d.status || '—');
    setTxt('v-badge-tgl', 'Daftar: ' + (d.tglDaftar || '—'));

    setTxt('v-nama-full', d.nama);
    setTxt('v-nik', d.nik);
    setTxt('v-kk', d.noKk);
    const ttl = [
        d.tempatLahir,
        d.tanggalLahir ? new Date(d.tanggalLahir).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' }) : ''
    ].filter(Boolean).join(', ');
    setTxt('v-ttl', ttl || '—');
    setTxt('v-usia', d.usia ? d.usia + ' tahun' : '—');
    setTxt('v-jk', d.jenisKelamin);
    setTxt('v-agama', d.agama);
    setTxt('v-anak', d.anakKe ? 'Anak ke-' + d.anakKe : '—');
    setTxt('v-kewarganegaraan', d.kewarganegaraan || 'Indonesia');
    setTxt('v-berkebutuhan', d.berkebutuhanKhusus || 'Tidak');
    setTxt('v-alamat', d.alamat);
    setTxt('v-desa', d.desa);
    setTxt('v-kecamatan', d.kecamatan);
    setTxt('v-kodepos', d.kodePos);
    setTxt('v-jarak', d.jarak ? parseFloat(d.jarak).toFixed(1) + ' km dari sekolah' : '—');
    setTxt('v-hp', d.noHp);
    setTxt('v-keterangan', d.keterangan);

    document.getElementById('input-keterangan').value = d.keterangan || '';

    setTxt('v-ayah', d.namaAyah);
    setTxt('v-nik-ayah', d.nikAyah);
    setTxt('v-tahun-lahir-ayah', d.tahunLahirAyah ? d.tahunLahirAyah + ' (± ' + (new Date().getFullYear() - parseInt(d.tahunLahirAyah)) + ' thn)' : '—');
    setTxt('v-pendidikan-ayah', d.pendidikanAyah);
    setTxt('v-pekerjaan-ayah', d.pekerjaanAyah);
    setTxt('v-penghasilan-ayah', formatPenghasilan(d.penghasilanAyah));

    setTxt('v-ibu', d.namaIbu);
    setTxt('v-nik-ibu', d.nikIbu);
    setTxt('v-tahun-lahir-ibu', d.tahunLahirIbu ? d.tahunLahirIbu + ' (± ' + (new Date().getFullYear() - parseInt(d.tahunLahirIbu)) + ' thn)' : '—');
    setTxt('v-pendidikan-ibu', d.pendidikanIbu);
    setTxt('v-pekerjaan-ibu', d.pekerjaanIbu);
    setTxt('v-penghasilan-ibu', formatPenghasilan(d.penghasilanIbu));

    setTxt('v-hp-ortu', d.noHp);

    setBerkasItem('kk',     d.fileKk,    'Kartu Keluarga');
    setBerkasItem('akta',   d.fileAkta,  'Akta Kelahiran');
    setBerkasItem('foto',   d.fileFoto,  'Pas Foto');
    setBerkasItem('ijazah', d.fileIjazah,'Ijazah / Surat TK');

    document.getElementById('form-modal-status').action = d.updateUrl;

    const nama = d.nama;
    document.getElementById('btn-verifikasi-modal').onclick = function() { submitStatus('Diverifikasi', nama); };
    document.getElementById('btn-terima-modal').onclick     = function() { submitStatus('Diterima', nama); };
    document.getElementById('btn-cadangan-modal').onclick   = function() { submitStatus('Cadangan', nama); };
    document.getElementById('btn-tolak-modal').onclick      = function() { submitStatus('Ditolak', nama); };

    document.getElementById('modal-verif').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function setTxt(id, val) {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = (val && String(val).trim()) ? val : '—';
    el.classList.toggle('empty', !val || !String(val).trim());
}

/* ── tombol "Lihat" membuka viewer in-page; "Unduh" tetap <a download> biasa ── */
function setBerkasItem(key, fileUrl, label) {
    const icon    = document.getElementById('bli-icon-' + key);
    const status  = document.getElementById('bli-status-' + key);
    const actions = document.getElementById('bli-actions-' + key);
    if (!icon || !status || !actions) return;
    if (fileUrl) {
        icon.className     = 'berkas-list-icon ada';
        status.className   = 'berkas-list-status ada';
        status.textContent = '✅ Sudah diunggah';
        actions.innerHTML  = `
            <button type="button" class="btn-view-file" onclick="bukaFileViewer('${fileUrl}', '${(label || '').replace(/'/g, "\\'")}')">👁 Lihat</button>
            <a href="${fileUrl}" download class="btn-dl-file">⬇ Unduh</a>
        `;
    } else {
        icon.className     = 'berkas-list-icon tidak';
        status.className   = 'berkas-list-status tidak';
        status.textContent = '❌ Belum diunggah';
        actions.innerHTML  = '';
    }
}

function tutupVerif() {
    document.getElementById('modal-verif').classList.remove('show');
    document.body.style.overflow = '';
}

/* ══════════════════════════════════════════════════════════════
   VIEWER BERKAS IN-PAGE
   ══════════════════════════════════════════════════════════════ */
function bukaFileViewer(url, label) {
    if (!url) return;

    const overlay = document.getElementById('file-viewer');
    const body    = document.getElementById('fv-body');
    const title   = document.getElementById('fv-title');
    const dlBtn   = document.getElementById('fv-download-btn');

    title.textContent  = label || 'Dokumen';
    dlBtn.href          = url;

    const ext = (url.split('.').pop() || '').toLowerCase().split('?')[0];
    const isImage = ['jpg','jpeg','png','webp','gif','bmp'].includes(ext);
    const isPdf   = ext === 'pdf';

    if (isImage) {
        body.innerHTML = `<img src="${url}" alt="${label || 'Dokumen'}">`;
    } else if (isPdf) {
        body.innerHTML = `<iframe src="${url}" title="${label || 'Dokumen'}"></iframe>`;
    } else {
        body.innerHTML = `
            <div class="fv-unsupported">
                <div class="fv-unsupported-icon">📄</div>
                <div>Pratinjau tidak tersedia untuk tipe file ini.<br>Silakan unduh untuk membuka dokumen.</div>
            </div>`;
    }

    overlay.classList.add('show');
}

function tutupFileViewer() {
    const overlay = document.getElementById('file-viewer');
    overlay.classList.remove('show');
    document.getElementById('fv-body').innerHTML = '';
}

/* ── ESC: tutup viewer dulu jika terbuka, baru tutup modal verifikasi ── */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        const viewerOpen = document.getElementById('file-viewer').classList.contains('show');
        if (viewerOpen) {
            tutupFileViewer();
        } else {
            tutupVerif();
        }
    }
});

document.getElementById('file-viewer').addEventListener('click', function(e) {
    if (e.target === this) tutupFileViewer();
});
</script>
@endpush