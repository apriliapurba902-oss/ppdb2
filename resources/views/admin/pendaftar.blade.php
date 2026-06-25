@extends('admin.layouts.app')

@section('title', 'Data Pendaftar')
@section('breadcrumb', 'Data Pendaftar')

@push('styles')
<style>
    .filter-bar{background:#fff;border-radius:16px;padding:16px 22px;box-shadow:var(--shadow);margin-bottom:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap}
    .filter-bar-title{font-size:13px;font-weight:700;color:var(--ink);flex-shrink:0}
    .filter-btn{padding:7px 16px;border-radius:20px;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:600;border:1.5px solid var(--line);background:#fff;color:var(--ink-soft);cursor:pointer;transition:all .2s}
    .filter-btn:hover{border-color:var(--red);color:var(--red)}
    .filter-btn.active{background:var(--red);border-color:var(--red);color:#fff}
    .search-wrap{margin-left:auto;position:relative}
    .search-input{padding:8px 14px 8px 36px;border:1.5px solid var(--line);border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--ink);background:#fafafa;outline:none;width:220px;transition:all .2s}
    .search-input:focus{border-color:var(--red);background:#fff;box-shadow:0 0 0 3px rgba(192,57,43,.1)}
    .search-icon{position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:14px;color:var(--ink-soft);pointer-events:none}

    .table-card{background:#fff;border-radius:20px;box-shadow:var(--shadow);overflow:hidden;animation:fadeUp .4s ease .1s both}
    .table-card-header{padding:20px 26px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:16px}
    .table-card-hl{display:flex;align-items:center;gap:13px}
    .header-icon{width:40px;height:40px;background:var(--red-light);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}
    .table-card-header h4{font-size:15px;font-weight:700;color:var(--ink)}
    .table-card-header p{font-size:12px;color:var(--ink-soft);margin-top:1px}
    .export-btn{display:inline-flex;align-items:center;gap:7px;background:var(--ink);color:#fff;border:none;padding:9px 18px;border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;text-decoration:none}
    .export-btn:hover{background:var(--red);color:#fff}

    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse}
    thead th{background:#f8f8fc;color:var(--ink-soft);font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:13px 16px;text-align:left;border-bottom:2px solid var(--line);white-space:nowrap}
    tbody tr{border-bottom:1px solid var(--line);transition:background .15s}
    tbody tr:last-child{border-bottom:none}
    tbody tr:hover{background:#fafafe}
    tbody td{padding:12px 16px;font-size:13px;color:var(--ink);vertical-align:middle}

    .foto-cell{display:flex;align-items:center;gap:13px}
    .foto-avatar{width:52px;height:52px;border-radius:12px;object-fit:cover;border:2px solid var(--line);flex-shrink:0;background:var(--bg)}
    .foto-avatar-placeholder{width:52px;height:52px;border-radius:12px;background:linear-gradient(135deg,var(--red-light),#f0e6e4);border:2px solid rgba(192,57,43,.15);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;font-weight:700;color:var(--red)}
    .td-name{font-weight:700;color:var(--ink);font-size:13.5px}
    .td-sub{font-size:11px;color:var(--ink-soft);margin-top:2px}

    .usia-warning{display:inline-flex;align-items:center;gap:4px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:2px 8px;font-size:11px;font-weight:700;color:#856404}
    .usia-ok{font-weight:700;text-align:center}

    .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap}
    .pill.diterima{background:var(--green-light);color:var(--green);border:1px solid #9ae6b4}
    .pill.ditolak{background:var(--red-light);color:var(--red);border:1px solid #feb2b2}
    .pill.menunggu{background:#fdf6e3;color:#b7791f;border:1px solid #f6e05e}
    .pill.verifikasi{background:var(--blue-light);color:var(--blue);border:1px solid #bfdbfe}

    .aksi-wrap{display:flex;gap:5px;flex-wrap:nowrap}
    .btn-detail-sm{display:inline-flex;align-items:center;gap:4px;background:var(--ink);color:#fff;border:none;padding:6px 11px;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;white-space:nowrap}
    .btn-detail-sm:hover{background:var(--red);color:#fff}
    .btn-edit{display:inline-flex;align-items:center;gap:4px;background:var(--blue-light);color:var(--blue);border:1px solid #bfdbfe;padding:6px 11px;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s;white-space:nowrap}
    .btn-edit:hover{background:var(--blue);color:#fff;border-color:var(--blue)}
    .btn-hapus{display:inline-flex;align-items:center;gap:4px;background:var(--red-light);color:var(--red);border:1px solid #feb2b2;padding:6px 10px;border-radius:8px;font-family:'Plus Jakarta Sans',sans-serif;font-size:11px;font-weight:600;cursor:pointer;transition:all .2s}
    .btn-hapus:hover{background:var(--red);color:#fff;border-color:var(--red)}

    .rank-badge{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;margin:0 auto}
    .rank-badge.gold{background:#fef9e7;color:#d4a843;border:1.5px solid #f6e05e}
    .rank-badge.silver{background:#f5f5f8;color:#718096;border:1.5px solid #e2e8f0}
    .rank-badge.bronze{background:#fef3ec;color:#c05621;border:1.5px solid #fed7aa}
    .rank-badge.normal{background:#f7f7fb;color:var(--ink-soft);border:1.5px solid var(--line)}

    .pagination-wrap{padding:16px 26px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;font-size:13px;color:var(--ink-soft);flex-wrap:wrap;gap:12px}

    .alert-success{background:#d4edda;color:#155724;padding:12px 20px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600;border:1px solid #c3e6cb}
    .alert-error{background:#f8d7da;color:#721c24;padding:12px 20px;border-radius:10px;margin-bottom:16px;font-size:13px;font-weight:600;border:1px solid #f5c6cb}

    .modal-overlay{position:fixed;inset:0;background:rgba(26,26,46,.6);backdrop-filter:blur(6px);z-index:3000;display:none;align-items:flex-start;justify-content:center;padding:24px 16px;overflow-y:auto}
    .modal-overlay.show{display:flex}

    .modal-detail-box{background:#fff;border-radius:22px;width:100%;max-width:820px;box-shadow:0 24px 80px rgba(26,26,46,.18);animation:fadeUp .3s ease;margin:auto}
    .modal-detail-header{padding:0;border-radius:22px 22px 0 0;overflow:hidden;position:relative}
    .detail-hero{background:linear-gradient(135deg,var(--ink) 0%,#2d2d52 100%);padding:28px 30px 24px;display:flex;align-items:center;gap:22px}
    .detail-foto-wrap{position:relative;flex-shrink:0}
    .detail-foto{width:84px;height:84px;border-radius:16px;object-fit:cover;border:3px solid rgba(255,255,255,.25);background:#fff}
    .detail-foto-placeholder{width:84px;height:84px;border-radius:16px;background:rgba(255,255,255,.15);border:3px solid rgba(255,255,255,.25);display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:rgba(255,255,255,.7)}
    .detail-status-dot{position:absolute;bottom:-4px;right:-4px;width:22px;height:22px;border-radius:50%;border:3px solid #fff;display:flex;align-items:center;justify-content:center;font-size:10px}
    .detail-status-dot.diterima{background:var(--green)}
    .detail-status-dot.ditolak{background:var(--red)}
    .detail-status-dot.menunggu{background:#d69e2e}
    .detail-status-dot.verifikasi{background:var(--blue)}
    .detail-hero-info h3{font-family:'DM Serif Display',serif;font-size:22px;color:#fff;margin-bottom:4px}
    .detail-hero-info p{font-size:13px;color:rgba(255,255,255,.6);margin-bottom:10px}
    .detail-hero-badges{display:flex;gap:8px;flex-wrap:wrap}
    .detail-hero-badge{background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:7px;padding:4px 12px;font-size:11px;font-weight:600;color:rgba(255,255,255,.9)}
    .modal-close-hero{position:absolute;top:18px;right:18px;width:32px;height:32px;background:rgba(255,255,255,.15);border:none;border-radius:9px;color:#fff;font-size:14px;cursor:pointer;transition:background .2s;display:flex;align-items:center;justify-content:center}
    .modal-close-hero:hover{background:rgba(255,255,255,.3)}

    .detail-tabs{display:flex;border-bottom:2px solid var(--line);padding:0 30px;background:#fff}
    .detail-tab{padding:14px 18px;font-size:13px;font-weight:600;color:var(--ink-soft);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .2s;white-space:nowrap}
    .detail-tab.active{color:var(--red);border-bottom-color:var(--red)}
    .detail-tab:hover{color:var(--ink)}
    .detail-panels{padding:26px 30px}
    .detail-panel{display:none}
    .detail-panel.active{display:block}

    .info-section-title{font-size:11px;font-weight:700;color:var(--ink-soft);letter-spacing:1px;text-transform:uppercase;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid var(--line)}
    .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px 24px;margin-bottom:22px}
    .info-item label{display:block;font-size:11px;font-weight:600;color:var(--ink-soft);letter-spacing:.3px;margin-bottom:3px}
    .info-item span{font-size:13.5px;font-weight:600;color:var(--ink)}
    .info-item span.empty{color:var(--ink-soft);font-weight:400;font-style:italic}

    .berkas-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
    .berkas-card{border:1.5px solid var(--line);border-radius:14px;padding:16px;display:flex;align-items:center;gap:14px;transition:all .2s;text-decoration:none}
    .berkas-card:hover{border-color:var(--red);background:var(--red-light)}
    .berkas-card-icon{width:44px;height:44px;background:var(--red-light);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
    .berkas-card-info strong{display:block;font-size:13px;font-weight:700;color:var(--ink)}
    .berkas-card-info span{font-size:11px;color:var(--ink-soft)}
    .berkas-card.ada .berkas-card-icon{background:var(--green-light)}
    .berkas-card.tidak .berkas-card-icon{background:#f7f7fb}
    .berkas-card.tidak{opacity:.55}

    .modal-edit-box{background:#fff;border-radius:22px;width:100%;max-width:780px;box-shadow:0 24px 80px rgba(26,26,46,.18);animation:fadeUp .3s ease;margin:auto}
    .modal-header{padding:20px 26px 16px;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;gap:14px}
    .modal-header h4{font-size:16px;font-weight:700;color:var(--ink)}
    .modal-close{width:34px;height:34px;background:var(--bg);border:none;border-radius:9px;font-size:15px;cursor:pointer;transition:background .2s;display:flex;align-items:center;justify-content:center}
    .modal-close:hover{background:var(--red-light);color:var(--red)}
    .modal-body{padding:24px 26px;max-height:65vh;overflow-y:auto}
    .modal-footer{padding:16px 26px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:flex-end;gap:10px}
    .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:0 20px}
    .field-group{margin-bottom:18px}
    .field-label{display:block;font-size:12px;font-weight:600;color:var(--ink);margin-bottom:6px}
    .field-label .req{color:var(--red);margin-left:2px}
    .form-control{width:100%;padding:10px 13px;border:1.5px solid var(--line);border-radius:var(--radius);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;color:var(--ink);background:#fafafa;outline:none;transition:all .2s}
    .form-control:focus{border-color:var(--red);background:#fff;box-shadow:0 0 0 3px rgba(192,57,43,.1)}
    .section-divider{font-size:11px;font-weight:700;color:var(--ink-soft);letter-spacing:1px;text-transform:uppercase;margin:18px 0 12px;padding-top:16px;border-top:1px solid var(--line)}
    .btn-cancel{display:inline-flex;align-items:center;gap:7px;background:#fff;color:var(--ink-soft);border:1.5px solid var(--line);padding:10px 20px;border-radius:var(--radius);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s}
    .btn-cancel:hover{border-color:var(--ink);color:var(--ink)}
    .btn-save-modal{display:inline-flex;align-items:center;gap:8px;background:var(--red);color:#fff;border:none;padding:11px 24px;border-radius:var(--radius);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;transition:all .25s}
    .btn-save-modal:hover{background:var(--red-deep);transform:translateY(-1px)}

    .modal-hapus-box{background:#fff;border-radius:22px;width:100%;max-width:440px;box-shadow:0 24px 80px rgba(26,26,46,.18);animation:fadeUp .3s ease;margin:auto;padding:32px;text-align:center}
    .hapus-icon{width:64px;height:64px;background:var(--red-light);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 16px}
    .hapus-title{font-family:'DM Serif Display',serif;font-size:20px;color:var(--ink);margin-bottom:8px}
    .hapus-sub{font-size:13px;color:var(--ink-soft);margin-bottom:24px;line-height:1.6}
    .hapus-actions{display:flex;gap:10px;justify-content:center}
    .btn-hapus-confirm{display:inline-flex;align-items:center;gap:7px;background:var(--red);color:#fff;border:none;padding:11px 22px;border-radius:var(--radius);font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:700;cursor:pointer;transition:all .2s}
    .btn-hapus-confirm:hover{background:var(--red-deep)}

    @media(max-width:640px){
        .grid-2{grid-template-columns:1fr}
        .info-grid{grid-template-columns:1fr}
        .berkas-grid{grid-template-columns:1fr}
        .search-wrap{margin-left:0;width:100%}
        .search-input{width:100%}
        .aksi-wrap{flex-wrap:wrap}
        .detail-hero{flex-direction:column;text-align:center}
    }
</style>
@endpush

@section('content')

@if(session('success'))
<div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert-error">{{ session('error') }}</div>
@endif

@php
    /*
    |--------------------------------------------------------------------------
    | SISTEM URUTAN SELEKSI — SKOR TERTIMBANG (tidak ditampilkan ke user)
    |
    | Bobot  : Usia 60% + Jarak 40%
    | Syarat : Usia minimal 6 tahun per 1 Juli 2026 (lahir ≤ 1 Juli 2020)
    |
    | Cara kerja:
    |   1. Normalisasi usia  → skor 0–1 (usia TERTUA = 1.0)
    |   2. Normalisasi jarak → skor 0–1 (jarak TERDEKAT = 1.0)
    |   3. Total = (skor_usia × 0.60) + (skor_jarak × 0.40)
    |   4. Urutkan descending berdasarkan total skor
    |   5. Pendaftar yang tidak memenuhi syarat usia diletakkan di bawah
    |--------------------------------------------------------------------------
    */
    $refDate    = \Carbon\Carbon::parse('2026-07-01');

    $bobotUsia  = 0.60;
    $bobotJarak = 0.40;

    /**
     * Parse nilai jarak dari berbagai format teks:
     * "2.35 KM dari sekolah", "2,35", "2.35", "3 km", dsb.
     */
    $parseJarak = function ($val) {
        if ($val === null || $val === '') return null;
        if (is_numeric($val)) return (float) $val;
        if (preg_match('/-?\d+(?:[.,]\d+)?/', (string) $val, $m)) {
            return (float) str_replace(',', '.', $m[0]);
        }
        return null;
    };

    /*
    | Step 1 — Hitung usia & parse jarak untuk semua data
    */
    $semua = $pendaftaran->map(function ($item) use ($refDate, $parseJarak) {
        $item->usia_hitung = (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate);
        $item->jarak_num   = $parseJarak($item->jarak);
        return $item;
    });

    /*
    | Step 2 — Pisahkan lolos & tidak lolos syarat usia
    */
    $lolos      = $semua->filter(fn($item) => $item->usia_hitung >= 6)->values();
    $tidakLolos = $semua->filter(fn($item) => $item->usia_hitung < 6)->values();

    /*
    | Step 3 — Hitung min/max untuk normalisasi (hanya dari yang lolos)
    */
    $usiaMin   = $lolos->min('usia_hitung')  ?? 0;
    $usiaMax   = $lolos->max('usia_hitung')  ?? 0;
    $jarakMin  = $lolos->whereNotNull('jarak_num')->min('jarak_num') ?? 0;
    $jarakMax  = $lolos->whereNotNull('jarak_num')->max('jarak_num') ?? 0;

    $rentangUsia  = ($usiaMax  - $usiaMin)  > 0 ? ($usiaMax  - $usiaMin)  : 1;
    $rentangJarak = ($jarakMax - $jarakMin) > 0 ? ($jarakMax - $jarakMin) : 1;

    /*
    | Step 4 — Hitung skor tertimbang (hanya untuk keperluan pengurutan)
    */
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

    /*
    | Step 5 — Untuk yang tidak lolos: urut jarak saja
    */
    $tidakLolos = $tidakLolos->map(function ($item) {
        $item->skor_total = 0;
        return $item;
    })->sortBy(fn($item) => $item->jarak_num ?? PHP_FLOAT_MAX)->values();

    // Gabungkan: lolos dulu (urut skor), tidak lolos di bawah
    $displayed  = $lolos->concat($tidakLolos);
    $totalLolos = $lolos->count();
    $totalTidak = $tidakLolos->count();
@endphp

<div class="page-hero" style="animation:fadeUp .4s ease both;">
    <div class="hero-greeting">Data Pendaftar</div>
    <div class="hero-text">
        <h1>Semua Data Pendaftar PPDB</h1>
        <p>
            Total <strong style="color:white;">{{ $total }}</strong> pendaftar &mdash; Tahun Ajaran 2026/2027 &mdash;
            
            @if($totalTidak > 0)
                , <strong style="color:#ffc107;">{{ $totalTidak }} belum cukup usia</strong>
            @endif
        </p>
    </div>
</div>

<div class="filter-bar">
    <span class="filter-bar-title">Filter:</span>
    <button class="filter-btn active" onclick="filterTable('semua',this)">Semua ({{ $total }})</button>
    <button class="filter-btn" onclick="filterTable('Menunggu',this)">Menunggu ({{ $belum }})</button>
    <button class="filter-btn" onclick="filterTable('Diverifikasi',this)">Diverifikasi ({{ $verifikasi }})</button>
    <button class="filter-btn" onclick="filterTable('Diterima',this)">Diterima ({{ $diterima }})</button>
    <button class="filter-btn" onclick="filterTable('Ditolak',this)">Ditolak ({{ $ditolak }})</button>
    <div class="search-wrap">
        <span class="search-icon">&#x1F50D;</span>
        <input type="text" id="search-input" class="search-input"
               placeholder="Cari nama atau NIK..."
               oninput="searchTable(this.value)">
    </div>
</div>

<div class="table-card">
    <div class="table-card-header">
        <div class="table-card-hl">
            <div class="header-icon">&#x1F4CB;</div>
            <div>
                <h4>Daftar Semua Pendaftar</h4>
                <p>Diurutkan berdasarkan prioritas: usia tertua dan jarak terdekat ke sekolah</p>
            </div>
        </div>
        <a href="{{ route('admin.export') }}" class="export-btn">Export CSV</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:44px;">No</th>
                    <th>Pendaftar</th>
                    <th>NIK</th>
                    <th>Usia</th>
                    <th>Asal Daerah</th>
                    <th>No. HP</th>
                    <th>Jarak</th>
                    <th>Tgl. Daftar</th>
                    <th>Status</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody id="tabel-body">
                @forelse($displayed as $item)
                @php
                    $rankDisplay = $loop->iteration;
                    $memenuhi    = $item->usia_hitung >= 6;
                    $fotoUrl     = null;
                    if ($item->berkas && $item->berkas->foto) {
                        $fotoUrl = asset('storage/' . $item->berkas->foto);
                    }
                    $inisial = strtoupper(substr($item->nama_lengkap, 0, 1));
                    $st      = strtolower($item->status);
                @endphp
                <tr data-status="{{ $item->status }}"
                    data-search="{{ strtolower($item->nama_lengkap . ' ' . $item->nik) }}"
                    style="{{ !$memenuhi ? 'opacity:0.7;background:#fffbf0;' : '' }}">

                    {{-- NOMOR URUT --}}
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

                    {{-- PENDAFTAR --}}
                    <td>
                        <div class="foto-cell">
                            @if($fotoUrl)
                                <img src="{{ $fotoUrl }}" alt="Foto" class="foto-avatar">
                            @else
                                <div class="foto-avatar-placeholder">{{ $inisial }}</div>
                            @endif
                            <div>
                                <div class="td-name">{{ $item->nama_lengkap }}</div>
                                <div class="td-sub">{{ $item->jenis_kelamin }} &middot; {{ $item->agama }}</div>
                            </div>
                        </div>
                    </td>

                    {{-- NIK --}}
                    <td style="font-family:monospace;font-size:12px;letter-spacing:.5px;">{{ $item->nik }}</td>

                    {{-- USIA --}}
                    <td style="text-align:center;">
                        @if($memenuhi)
                            <span class="usia-ok">
                                {{ $item->usia_hitung }}<span style="font-weight:400;font-size:11px;color:var(--ink-soft);"> thn</span>
                            </span>
                        @else
                            <span class="usia-warning" title="Syarat usia minimal 6 tahun per 1 Juli 2026">
                                &#x26A0; {{ $item->usia_hitung }} thn
                            </span>
                        @endif
                    </td>

                    {{-- ASAL DAERAH --}}
                    <td>
                        <div style="font-size:13px;">{{ $item->desa ?: '&mdash;' }}</div>
                        <div class="td-sub">{{ $item->kecamatan }}</div>
                    </td>

                    {{-- NO HP --}}
                    <td style="font-size:12px;color:var(--ink-soft);">{{ $item->no_hp ?: '&mdash;' }}</td>

                    {{-- JARAK --}}
                    <td style="font-weight:700;">
                        {{ $item->jarak_num !== null ? number_format($item->jarak_num, 1).' km' : '&mdash;' }}
                    </td>

                    {{-- TGL DAFTAR --}}
                    <td style="font-size:12px;color:var(--ink-soft);">
                        {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMM YYYY') }}
                    </td>

                    {{-- STATUS --}}
                    <td>
                        @if($st=='diterima')         <span class="pill diterima">Diterima</span>
                        @elseif($st=='ditolak')      <span class="pill ditolak">Ditolak</span>
                        @elseif($st=='diverifikasi') <span class="pill verifikasi">Diverifikasi</span>
                        @else                        <span class="pill menunggu">Menunggu</span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td>
                        <div class="aksi-wrap">
                            <button class="btn-detail-sm" onclick="bukaDetail({{ $item->id }})">Detail</button>
                            <button class="btn-edit"      onclick="bukaEdit({{ $item->id }})">Edit</button>
                            <button class="btn-hapus"     onclick="bukaHapus({{ $item->id }}, '{{ addslashes($item->nama_lengkap) }}')">&#x1F5D1;</button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center;padding:48px;color:var(--ink-soft);">
                        Belum ada pendaftar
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
        {{ $pendaftaran->links('pagination::tailwind') }}
    </div>
</div>

{{-- DATA STORE TERSEMBUNYI UNTUK JS --}}
<div id="data-store" style="display:none;">
    @foreach($displayed as $item)
    <div class="pdata"
         data-id="{{ $item->id }}"
         data-nama="{{ e($item->nama_lengkap) }}"
         data-nik="{{ e($item->nik) }}"
         data-no-kk="{{ e($item->no_kk) }}"
         data-tempat-lahir="{{ e($item->tempat_lahir) }}"
         data-tanggal-lahir="{{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('Y-m-d') }}"
         data-usia="{{ $item->usia_hitung }}"
         data-jenis-kelamin="{{ e($item->jenis_kelamin) }}"
         data-agama="{{ e($item->agama) }}"
         data-anak-ke="{{ e($item->anak_ke) }}"
         data-alamat="{{ e($item->alamat) }}"
         data-desa="{{ e($item->desa) }}"
         data-kecamatan="{{ e($item->kecamatan) }}"
         data-kode-pos="{{ e($item->kode_pos) }}"
         data-jarak="{{ $item->jarak_num !== null ? $item->jarak_num : '' }}"
         data-nama-ayah="{{ e($item->nama_ayah) }}"
         data-nama-ibu="{{ e($item->nama_ibu) }}"
         data-no-hp="{{ e($item->no_hp) }}"
         data-status="{{ e($item->status) }}"
         data-tgl-daftar="{{ \Carbon\Carbon::parse($item->created_at)->locale('id')->isoFormat('D MMM YYYY') }}"
         data-foto="{{ $item->berkas && $item->berkas->foto ? asset('storage/'.$item->berkas->foto) : '' }}"
         data-berkas-kk="{{ $item->berkas && $item->berkas->kk ? '1' : '' }}"
         data-berkas-akta="{{ $item->berkas && $item->berkas->akta ? '1' : '' }}"
         data-berkas-foto="{{ $item->berkas && $item->berkas->foto ? '1' : '' }}"
         data-berkas-ijazah="{{ $item->berkas && $item->berkas->ijazah_tk ? '1' : '' }}"
         data-pekerjaan-ayah="{{ e($item->pekerjaan_ayah) }}"
         data-pekerjaan-ibu="{{ e($item->pekerjaan_ibu) }}"
         data-penghasilan-ayah="{{ e($item->penghasilan_ayah) }}"
         data-penghasilan-ibu="{{ e($item->penghasilan_ibu) }}"
         data-no-hp-val="{{ e($item->no_hp) }}"
         data-detail-url="{{ route('admin.detail', $item->id) }}"
         data-memenuhi-usia="{{ $item->usia_hitung >= 6 ? '1' : '0' }}"
    ></div>
    @endforeach
</div>

{{-- MODAL DETAIL --}}
<div class="modal-overlay" id="modal-detail">
    <div class="modal-detail-box">
        <div class="modal-detail-header">
            <div class="detail-hero">
                <div class="detail-foto-wrap">
                    <img id="d-foto" src="" alt="Foto" class="detail-foto" style="display:none;">
                    <div id="d-foto-placeholder" class="detail-foto-placeholder">?</div>
                    <div id="d-status-dot" class="detail-status-dot menunggu"></div>
                </div>
                <div class="detail-hero-info" style="flex:1">
                    <h3 id="d-nama">&mdash;</h3>
                    <p id="d-nik-display">NIK: &mdash;</p>
                    <div class="detail-hero-badges">
                        <span class="detail-hero-badge" id="d-badge-usia">&mdash; thn</span>
                        <span class="detail-hero-badge" id="d-badge-jk">&mdash;</span>
                        <span class="detail-hero-badge" id="d-badge-status">&mdash;</span>
                        <span class="detail-hero-badge" id="d-badge-tgl">Daftar: &mdash;</span>
                    </div>
                </div>
                <button class="modal-close-hero" onclick="tutupDetail()">&#x2715;</button>
            </div>
            <div class="detail-tabs">
                <div class="detail-tab active" onclick="switchTab('pribadi',this)">Data Pribadi</div>
                <div class="detail-tab" onclick="switchTab('ortu',this)">Orang Tua</div>
                <div class="detail-tab" onclick="switchTab('berkas',this)">Berkas</div>
            </div>
        </div>
        <div class="detail-panels">
            <div class="detail-panel active" id="panel-pribadi">
                <div class="info-section-title">Identitas Siswa</div>
                <div class="info-grid">
                    <div class="info-item"><label>Nama Lengkap</label><span id="d-nama-full">&mdash;</span></div>
                    <div class="info-item"><label>NIK</label><span id="d-nik">&mdash;</span></div>
                    <div class="info-item"><label>No. Kartu Keluarga</label><span id="d-kk">&mdash;</span></div>
                    <div class="info-item"><label>Tempat / Tgl. Lahir</label><span id="d-ttl">&mdash;</span></div>
                    <div class="info-item"><label>Usia per 1 Juli 2026</label><span id="d-usia">&mdash;</span></div>
                    <div class="info-item"><label>Jenis Kelamin</label><span id="d-jk">&mdash;</span></div>
                    <div class="info-item"><label>Agama</label><span id="d-agama">&mdash;</span></div>
                    <div class="info-item"><label>Anak Ke-</label><span id="d-anak">&mdash;</span></div>
                </div>
                <div class="info-section-title">Domisili</div>
                <div class="info-grid">
                    <div class="info-item" style="grid-column:1/-1"><label>Alamat Lengkap</label><span id="d-alamat">&mdash;</span></div>
                    <div class="info-item"><label>Desa / Kelurahan</label><span id="d-desa">&mdash;</span></div>
                    <div class="info-item"><label>Kecamatan</label><span id="d-kecamatan">&mdash;</span></div>
                    <div class="info-item"><label>Kode Pos</label><span id="d-kodepos">&mdash;</span></div>
                    <div class="info-item"><label>Jarak ke Sekolah</label><span id="d-jarak">&mdash;</span></div>
                    <div class="info-item"><label>No. HP Orang Tua</label><span id="d-hp">&mdash;</span></div>
                </div>
            </div>
            <div class="detail-panel" id="panel-ortu">
                <div class="info-section-title">Data Ayah</div>
                <div class="info-grid">
                    <div class="info-item"><label>Nama Ayah</label><span id="d-ayah">&mdash;</span></div>
                    <div class="info-item"><label>Pekerjaan Ayah</label><span id="d-pekerjaan-ayah">&mdash;</span></div>
                    <div class="info-item"><label>Penghasilan Ayah</label><span id="d-penghasilan-ayah">&mdash;</span></div>
                </div>
                <div class="info-section-title">Data Ibu</div>
                <div class="info-grid">
                    <div class="info-item"><label>Nama Ibu</label><span id="d-ibu">&mdash;</span></div>
                    <div class="info-item"><label>Pekerjaan Ibu</label><span id="d-pekerjaan-ibu">&mdash;</span></div>
                    <div class="info-item"><label>Penghasilan Ibu</label><span id="d-penghasilan-ibu">&mdash;</span></div>
                </div>
            </div>
            <div class="detail-panel" id="panel-berkas">
                <div class="info-section-title">Dokumen yang Diunggah</div>
                <div class="berkas-grid">
                    <div class="berkas-card" id="bc-kk">
                        <div class="berkas-card-icon">&#x1F3E0;</div>
                        <div class="berkas-card-info"><strong>Kartu Keluarga</strong><span id="bc-kk-status">Memeriksa...</span></div>
                    </div>
                    <div class="berkas-card" id="bc-akta">
                        <div class="berkas-card-icon">&#x1F4C4;</div>
                        <div class="berkas-card-info"><strong>Akta Kelahiran</strong><span id="bc-akta-status">Memeriksa...</span></div>
                    </div>
                    <div class="berkas-card" id="bc-foto">
                        <div class="berkas-card-icon">&#x1F5BC;&#xFE0F;</div>
                        <div class="berkas-card-info"><strong>Pas Foto</strong><span id="bc-foto-status">Memeriksa...</span></div>
                    </div>
                    <div class="berkas-card" id="bc-ijazah">
                        <div class="berkas-card-icon">&#x1F393;</div>
                        <div class="berkas-card-info"><strong>Ijazah TK</strong><span id="bc-ijazah-status">Memeriksa...</span></div>
                    </div>
                </div>
                <div style="margin-top:18px;">
                    <a id="d-detail-url" href="#" target="_blank" class="btn-detail-sm" style="font-size:13px;padding:10px 18px;">
                        Lihat Halaman Detail Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL EDIT --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal-edit-box">
        <div class="modal-header">
            <h4>Edit Data Pendaftar</h4>
            <button class="modal-close" onclick="tutupEdit()">&#x2715;</button>
        </div>
        <form id="form-edit" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="section-divider" style="margin-top:0;padding-top:0;border-top:none;">Data Siswa</div>
                <div class="grid-2">
                    <div class="field-group">
                        <label class="field-label">Nama Lengkap <span class="req">*</span></label>
                        <input type="text" name="nama_lengkap" id="e-nama" class="form-control" required>
                    </div>
                    <div class="field-group">
                        <label class="field-label">NIK</label>
                        <input type="text" name="nik" id="e-nik" class="form-control" maxlength="16">
                    </div>
                    <div class="field-group">
                        <label class="field-label">No. Kartu Keluarga</label>
                        <input type="text" name="no_kk" id="e-kk" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="e-tempat" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="e-tgl-lahir" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="e-jk" class="form-control">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Agama</label>
                        <select name="agama" id="e-agama" class="form-control">
                            @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $ag)
                            <option value="{{ $ag }}">{{ $ag }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Anak Ke-</label>
                        <input type="number" name="anak_ke" id="e-anak" class="form-control" min="1">
                    </div>
                </div>

                <div class="section-divider">Alamat &amp; Kontak</div>
                <div class="grid-2">
                    <div class="field-group" style="grid-column:1/-1">
                        <label class="field-label">Alamat Lengkap</label>
                        <textarea name="alamat" id="e-alamat" class="form-control" style="min-height:60px"></textarea>
                    </div>
                    <div class="field-group">
                        <label class="field-label">Desa / Kelurahan</label>
                        <input type="text" name="desa" id="e-desa" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Kecamatan</label>
                        <input type="text" name="kecamatan" id="e-kecamatan" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Kode Pos</label>
                        <input type="text" name="kode_pos" id="e-kodepos" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">No. HP Orang Tua</label>
                        <input type="text" name="no_hp" id="e-hp" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Nama Ayah</label>
                        <input type="text" name="nama_ayah" id="e-ayah" class="form-control">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Nama Ibu</label>
                        <input type="text" name="nama_ibu" id="e-ibu" class="form-control">
                    </div>
                </div>

                <div class="section-divider">Status Pendaftaran</div>
                <div class="field-group" style="max-width:260px">
                    <label class="field-label">Status</label>
                    <select name="status" id="e-status" class="form-control">
                        <option value="Menunggu">Menunggu Verifikasi</option>
                        <option value="Diverifikasi">Diverifikasi</option>
                        <option value="Diterima">Diterima</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="tutupEdit()">Batal</button>
                <button type="button" class="btn-save-modal" onclick="konfirmasiEdit()">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal-overlay" id="modal-hapus">
    <div class="modal-hapus-box">
        <div class="hapus-icon">&#x1F5D1;&#xFE0F;</div>
        <div class="hapus-title">Hapus Data Pendaftar?</div>
        <div class="hapus-sub" id="hapus-sub">Data ini akan dihapus permanen beserta semua berkas.</div>
        <div class="hapus-actions">
            <button class="btn-cancel" onclick="tutupHapus()">Batal</button>
            <form id="form-hapus" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus-confirm">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    var activeFilter = 'semua';
    var activeSearch = '';

    function applyFilters() {
        document.querySelectorAll('#tabel-body tr[data-status]').forEach(function (row) {
            var matchFilter = activeFilter === 'semua' || row.dataset.status === activeFilter;
            var matchSearch = activeSearch === '' || row.dataset.search.includes(activeSearch);
            row.style.display = (matchFilter && matchSearch) ? '' : 'none';
        });
    }

    window.filterTable = function (status, btn) {
        activeFilter = status;
        document.querySelectorAll('.filter-btn').forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        activeSearch = '';
        var si = document.getElementById('search-input');
        if (si) si.value = '';
        applyFilters();
    };

    window.searchTable = function (val) {
        activeSearch = val.toLowerCase().trim();
        applyFilters();
    };

    window.switchTab = function (name, el) {
        document.querySelectorAll('.detail-tab').forEach(function (t) { t.classList.remove('active'); });
        document.querySelectorAll('.detail-panel').forEach(function (p) { p.classList.remove('active'); });
        el.classList.add('active');
        var pane = document.getElementById('panel-' + name);
        if (pane) pane.classList.add('active');
    };

    function setText(id, val) {
        var el = document.getElementById(id);
        if (!el) return;
        var clean = (val && val.trim && val.trim() !== '') ? val : '\u2014';
        el.textContent = clean;
        if (clean === '\u2014') el.classList.add('empty');
        else el.classList.remove('empty');
    }

    function setBerkas(cardId, statusId, ada) {
        var card   = document.getElementById(cardId);
        var status = document.getElementById(statusId);
        if (!card || !status) return;
        if (ada) {
            card.classList.add('ada'); card.classList.remove('tidak');
            status.textContent = 'Sudah diunggah';
        } else {
            card.classList.add('tidak'); card.classList.remove('ada');
            status.textContent = 'Belum diunggah';
        }
    }

    window.bukaDetail = function (id) {
        var el = document.querySelector('.pdata[data-id="' + id + '"]');
        if (!el) return;
        var d = el.dataset;

        document.querySelectorAll('.detail-tab').forEach(function (t, i) { t.classList.toggle('active', i === 0); });
        document.querySelectorAll('.detail-panel').forEach(function (p, i) { p.classList.toggle('active', i === 0); });

        var foto = document.getElementById('d-foto');
        var fotoPlaceholder = document.getElementById('d-foto-placeholder');
        if (d.foto) {
            foto.src = d.foto;
            foto.style.display = '';
            fotoPlaceholder.style.display = 'none';
        } else {
            foto.style.display = 'none';
            fotoPlaceholder.style.display = '';
            fotoPlaceholder.textContent = (d.nama || '?').charAt(0).toUpperCase();
        }

        var dot = document.getElementById('d-status-dot');
        var stMap = { diterima: 'diterima', ditolak: 'ditolak', diverifikasi: 'verifikasi', menunggu: 'menunggu' };
        var stKey = (d.status || '').toLowerCase();
        dot.className = 'detail-status-dot ' + (stMap[stKey] || 'menunggu');

        setText('d-nama', d.nama);
        setText('d-nik-display', 'NIK: ' + (d.nik || '\u2014'));
        document.getElementById('d-badge-usia').textContent = (d.usia || '\u2014') + ' tahun' + (d.memenuhiUsia === '0' ? ' \u26A0' : '');
        setText('d-badge-jk', d.jenisKelamin);
        setText('d-badge-status', d.status);
        document.getElementById('d-badge-tgl').textContent = 'Daftar: ' + (d.tglDaftar || '\u2014');

        setText('d-nama-full', d.nama);
        setText('d-nik', d.nik);
        setText('d-kk', d.noKk);
        var ttl = '';
        if (d.tempatLahir) ttl += d.tempatLahir;
        if (d.tanggalLahir) {
            var tgl = new Date(d.tanggalLahir);
            var opts = { day: '2-digit', month: 'long', year: 'numeric' };
            ttl += (ttl ? ', ' : '') + tgl.toLocaleDateString('id-ID', opts);
        }
        setText('d-ttl', ttl);
        document.getElementById('d-usia').textContent = d.usia
            ? d.usia + ' tahun' + (d.memenuhiUsia === '0' ? ' (belum memenuhi syarat usia)' : '')
            : '\u2014';
        setText('d-jk', d.jenisKelamin);
        setText('d-agama', d.agama);
        document.getElementById('d-anak').textContent = d.anakKe ? 'Anak ke-' + d.anakKe : '\u2014';
        setText('d-alamat', d.alamat);
        setText('d-desa', d.desa);
        setText('d-kecamatan', d.kecamatan);
        setText('d-kodepos', d.kodePos);
        document.getElementById('d-jarak').textContent = d.jarak ? parseFloat(d.jarak).toFixed(1) + ' km dari sekolah' : '\u2014';
        setText('d-hp', d.noHpVal);

        setText('d-ayah', d.namaAyah);
        setText('d-pekerjaan-ayah', d.pekerjaanAyah);
        setText('d-penghasilan-ayah', d.penghasilanAyah);
        setText('d-ibu', d.namaIbu);
        setText('d-pekerjaan-ibu', d.pekerjaanIbu);
        setText('d-penghasilan-ibu', d.penghasilanIbu);

        setBerkas('bc-kk',     'bc-kk-status',     d.berkasKk);
        setBerkas('bc-akta',   'bc-akta-status',   d.berkasAkta);
        setBerkas('bc-foto',   'bc-foto-status',   d.berkasFoto);
        setBerkas('bc-ijazah', 'bc-ijazah-status', d.berkasIjazah);

        document.getElementById('d-detail-url').href = d.detailUrl || '#';

        document.getElementById('modal-detail').classList.add('show');
        document.body.style.overflow = 'hidden';
    };

    window.tutupDetail = function () {
        document.getElementById('modal-detail').classList.remove('show');
        document.body.style.overflow = '';
    };

    window.bukaEdit = function (id) {
        var el = document.querySelector('.pdata[data-id="' + id + '"]');
        if (!el) return;
        var d = el.dataset;

        document.getElementById('form-edit').action = '/admin/pendaftaran/' + id + '/update';

        function setVal(eid, val) {
            var e = document.getElementById(eid);
            if (e) e.value = val || '';
        }
        setVal('e-nama',      d.nama);
        setVal('e-nik',       d.nik);
        setVal('e-kk',        d.noKk);
        setVal('e-tempat',    d.tempatLahir);
        setVal('e-tgl-lahir', d.tanggalLahir);
        setVal('e-jk',        d.jenisKelamin);
        setVal('e-agama',     d.agama);
        setVal('e-anak',      d.anakKe);
        setVal('e-alamat',    d.alamat);
        setVal('e-desa',      d.desa);
        setVal('e-kecamatan', d.kecamatan);
        setVal('e-kodepos',   d.kodePos);
        setVal('e-hp',        d.noHpVal);
        setVal('e-ayah',      d.namaAyah);
        setVal('e-ibu',       d.namaIbu);
        setVal('e-status',    d.status);

        document.getElementById('modal-edit').classList.add('show');
        document.body.style.overflow = 'hidden';
    };

    window.konfirmasiEdit = function () {
        var nama = document.getElementById('e-nama').value || 'pendaftar ini';
        if (confirm('Anda yakin ingin menyimpan perubahan data "' + nama + '"?')) {
            document.getElementById('form-edit').submit();
        }
    };

    window.tutupEdit = function () {
        document.getElementById('modal-edit').classList.remove('show');
        document.body.style.overflow = '';
    };

    window.bukaHapus = function (id, nama) {
        document.getElementById('form-hapus').action = '/admin/pendaftaran/' + id + '/delete';
        document.getElementById('hapus-sub').textContent =
            'Anda akan menghapus data "' + nama + '" beserta semua berkasnya. Tindakan ini permanen dan tidak bisa dibatalkan.';
        document.getElementById('modal-hapus').classList.add('show');
        document.body.style.overflow = 'hidden';
    };

    window.tutupHapus = function () {
        document.getElementById('modal-hapus').classList.remove('show');
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { tutupDetail(); tutupEdit(); tutupHapus(); }
    });

}());
</script>
@endpush