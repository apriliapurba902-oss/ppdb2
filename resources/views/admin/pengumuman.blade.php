@extends('admin.layouts.app')

@section('title', 'Pengumuman PPDB')
@section('breadcrumb', 'Pengumuman')

@push('styles')
<style>
    /* ── STATS ROW ── */
    .stats-row{display:grid;grid-template-columns:repeat(5,1fr);gap:18px;margin-bottom:24px}
    .stat-card{background:#fff;border-radius:18px;padding:20px 22px;box-shadow:var(--shadow);display:flex;align-items:center;gap:14px;animation:fadeUp .4s ease both;border-left:4px solid transparent}
    .stat-card:nth-child(1){border-color:var(--blue);animation-delay:.04s}
    .stat-card:nth-child(2){border-color:var(--green);animation-delay:.08s}
    .stat-card:nth-child(3){border-color:var(--red);animation-delay:.12s}
    .stat-card:nth-child(4){border-color:#0284c7;animation-delay:.16s}
    .stat-card:nth-child(5){border-color:#d97706;animation-delay:.20s}
    .stat-icon{width:48px;height:48px;border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
    .stat-icon.blue{background:var(--blue-light)}
    .stat-icon.green{background:var(--green-light)}
    .stat-icon.red{background:var(--red-light)}
    .stat-icon.sky{background:#e0f2fe}
    .stat-icon.gold{background:#fdf6e3}
    .stat-label{font-size:11px;font-weight:700;color:var(--ink-soft);letter-spacing:.5px;text-transform:uppercase;margin-bottom:3px}
    .stat-value{font-size:28px;font-weight:800;color:var(--ink);line-height:1}

    /* ── INFO BANNER ── */
    .info-banner{background:var(--blue-light);border:1.5px solid #bfdbfe;border-radius:var(--radius);padding:14px 20px;margin-bottom:20px;font-size:13px;color:var(--blue);display:flex;align-items:center;gap:10px;font-weight:500;animation:fadeUp .3s ease both}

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
    .export-btn{display:inline-flex;align-items:center;gap:7px;background:var(--ink);color:#fff;border:none;padding:9px 18px;border-radius:10px;font-family:'Plus Jakarta Sans',sans-serif;font-size:12px;font-weight:700;cursor:pointer;transition:all .2s;text-decoration:none;white-space:nowrap}
    .export-btn:hover{background:var(--red);color:#fff}

    /* ── TABLE ── */
    .table-wrap{overflow-x:auto}
    table{width:100%;border-collapse:collapse}
    thead th{background:#f8f8fc;color:var(--ink-soft);font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;padding:13px 16px;text-align:left;border-bottom:2px solid var(--line);white-space:nowrap}
    tbody tr{border-bottom:1px solid var(--line);transition:background .15s}
    tbody tr:last-child{border-bottom:none}
    tbody tr:hover{background:#fafafe}
    tbody td{padding:14px 16px;font-size:13px;color:var(--ink);vertical-align:middle}

    /* ── RANK BADGE ── */
    .rank-badge{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800}
    .rank-badge.gold{background:#fef9e7;color:#d4a843;border:1.5px solid #f6e05e}
    .rank-badge.silver{background:#f5f5f8;color:#718096;border:1.5px solid #e2e8f0}
    .rank-badge.bronze{background:#fef3ec;color:#c05621;border:1.5px solid #fed7aa}
    .rank-badge.normal{background:#f7f7fb;color:var(--ink-soft);border:1.5px solid var(--line)}

    /* ── NAME CELL ── */
    .td-name{font-weight:700;color:var(--ink);font-size:13.5px}
    .td-sub{font-size:11px;color:var(--ink-soft);margin-top:2px}

    /* ── JARAK CHIP (pengganti progress bar) ── */
    .jarak-chip{
        display:inline-flex;align-items:center;gap:6px;
        background:#f7f7fb;border:1.5px solid var(--line);
        border-radius:8px;padding:5px 12px;
        font-size:13px;font-weight:700;color:var(--ink);
        white-space:nowrap;
    }
    .jarak-chip .jarak-icon{font-size:13px;opacity:.7}

    /* ── USIA CHIP ── */
    .usia-chip{
        display:inline-flex;align-items:center;gap:5px;
        font-size:13px;font-weight:700;color:var(--ink);
    }
    .usia-chip .usia-unit{font-weight:400;font-size:11px;color:var(--ink-soft)}

    /* ── USIA WARNING ── */
    .usia-warning-badge{display:inline-flex;align-items:center;gap:4px;background:#fff3cd;border:1px solid #ffc107;border-radius:6px;padding:3px 9px;font-size:11px;font-weight:700;color:#856404}

    /* ── STATUS PILL ── */
    .pill{display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap}
    .pill.diterima{background:var(--green-light);color:var(--green);border:1px solid #9ae6b4}
    .pill.ditolak{background:var(--red-light);color:var(--red);border:1px solid #feb2b2}
    .pill.menunggu{background:#fdf6e3;color:#b7791f;border:1px solid #f6e05e}
    .pill.verifikasi{background:var(--blue-light);color:var(--blue);border:1px solid #bfdbfe}
    .pill.cadangan{background:#e0f2fe;color:#0369a1;border:1px solid #7dd3fc}

    /* ── PAGINATION ── */
    .pagination-wrap{padding:16px 26px;border-top:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;font-size:13px;color:var(--ink-soft);flex-wrap:wrap;gap:12px}

    /* ── EMPTY ── */
    .table-empty{text-align:center;padding:52px 24px}
    .table-empty-icon{width:64px;height:64px;background:var(--red-light);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 16px}
    .table-empty p{font-size:14px;color:var(--ink-soft);margin-top:6px}

    @media(max-width:900px){.stats-row{grid-template-columns:1fr 1fr}}
    @media(max-width:640px){
        .stats-row{grid-template-columns:1fr 1fr}
        .search-wrap{margin-left:0;width:100%}
        .search-input{width:100%}
    }
</style>
@endpush

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SISTEM URUTAN SELEKSI — SKOR TERTIMBANG
    | Bobot  : Usia 60% + Jarak 40%
    | Syarat : Usia minimal 6 tahun per 1 Juli 2026
    |--------------------------------------------------------------------------
    */
    $refDate    = \Carbon\Carbon::parse('2026-07-01');
    $bobotUsia  = 0.60;
    $bobotJarak = 0.40;

    $total    = $pendaftaran->count();
    $diterima = $pendaftaran->where('status','Diterima')->count();
    $ditolak  = $pendaftaran->where('status','Ditolak')->count();
    $cadangan = $pendaftaran->where('status','Cadangan')->count();
    $menunggu = $pendaftaran->whereIn('status',['Menunggu','Diverifikasi'])->count();

    $parseJarak = function ($val) {
        if ($val === null || $val === '') return null;
        if (is_numeric($val)) return (float) $val;
        if (preg_match('/-?\d+(?:[.,]\d+)?/', (string) $val, $m)) {
            return (float) str_replace(',', '.', $m[0]);
        }
        return null;
    };

    /* Step 1 — Hitung usia & parse jarak */
    $semua = $pendaftaran->map(function ($item) use ($refDate, $parseJarak) {
        $item->usia_hitung = $item->tanggal_lahir
            ? (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate)
            : (int) $item->usia;
        $item->jarak_num   = $parseJarak($item->jarak);
        return $item;
    });

    /* Step 2 — Pisahkan lolos & tidak lolos */
    $lolos      = $semua->filter(fn($item) => $item->usia_hitung >= 6)->values();
    $tidakLolos = $semua->filter(fn($item) => $item->usia_hitung < 6)->values();

    /* Step 3 — Min/max untuk normalisasi */
    $usiaMin   = $lolos->min('usia_hitung')  ?? 0;
    $usiaMax   = $lolos->max('usia_hitung')  ?? 0;
    $jarakMin  = $lolos->whereNotNull('jarak_num')->min('jarak_num') ?? 0;
    $jarakMax  = $lolos->whereNotNull('jarak_num')->max('jarak_num') ?? 0;

    $rentangUsia  = ($usiaMax  - $usiaMin)  > 0 ? ($usiaMax  - $usiaMin)  : 1;
    $rentangJarak = ($jarakMax - $jarakMin) > 0 ? ($jarakMax - $jarakMin) : 1;

    /* Step 4 — Skor tertimbang, urutkan descending */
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

    /* Step 5 — Tidak lolos: urut jarak, taruh di bawah */
    $tidakLolos = $tidakLolos->map(function ($item) {
        $item->skor_total = 0;
        return $item;
    })->sortBy(fn($item) => $item->jarak_num ?? PHP_FLOAT_MAX)->values();

    $sorted              = $lolos->concat($tidakLolos);
    $totalLolosUsia      = $lolos->count();
    $totalTidakLolosUsia = $tidakLolos->count();
@endphp

{{-- HERO --}}
<div class="page-hero" style="animation:fadeUp .4s ease both;">
    <div class="hero-greeting">📢 Pengumuman</div>
    <div class="hero-text">
        <h1>Hasil Seleksi PPDB 2026/2027</h1>
        <p>SDN 177047 Silangit  <strong style="color:white;"></strong></p>
    </div>
</div>

{{-- STATS --}}
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon blue">👥</div>
        <div><div class="stat-label">Total Pendaftar</div><div class="stat-value">{{ $total }}</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">🎉</div>
        <div><div class="stat-label">Diterima</div><div class="stat-value">{{ $diterima }}</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red">❌</div>
        <div><div class="stat-label">Ditolak</div><div class="stat-value">{{ $ditolak }}</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon sky">📌</div>
        <div><div class="stat-label">Cadangan</div><div class="stat-value">{{ $cadangan }}</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold">⏳</div>
        <div><div class="stat-label">Dalam Proses</div><div class="stat-value">{{ $menunggu }}</div></div>
    </div>
</div>

@if($totalTidakLolosUsia > 0)
<div class="info-banner">
    ⚠️ <strong>{{ $totalTidakLolosUsia }}</strong> pendaftar belum memenuhi syarat usia minimal (6 tahun per 1 Juli 2026) dan ditempatkan di urutan bawah daftar.
</div>
@endif

{{-- FILTER BAR --}}
<div class="filter-bar">
    <span class="filter-bar-title">Filter:</span>
    <button class="filter-btn active" onclick="filterTable('semua',this)">Semua ({{ $total }})</button>
    <button class="filter-btn" onclick="filterTable('Diterima',this)">🎉 Diterima ({{ $diterima }})</button>
    <button class="filter-btn" onclick="filterTable('Ditolak',this)">❌ Ditolak ({{ $ditolak }})</button>
    <button class="filter-btn" onclick="filterTable('Cadangan',this)">📌 Cadangan ({{ $cadangan }})</button>
    <button class="filter-btn" onclick="filterTable('Menunggu',this)">⏳ Proses ({{ $menunggu }})</button>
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
            <div class="header-icon">📢</div>
            <div>
                <h4>Hasil Seleksi PPDB 2026/2027</h4>
                
            </div>
        </div>
        <a href="{{ route('admin.export') }}" class="export-btn">📥 Export Excel</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:60px;">Rank</th>
                    <th>Nama Pendaftar</th>
                    <th>Jarak ke Sekolah</th>
                    <th>Usia</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tabel-body">
                @forelse($sorted as $item)
                @php
                    $rank         = $loop->iteration;
                    $jarak        = $item->jarak_num;
                    $memenuhi     = $item->usia_hitung >= 6;
                    $st           = strtolower($item->status);
                    $filterStatus = in_array($item->status, ['Menunggu','Diverifikasi']) ? 'Menunggu' : $item->status;
                @endphp
                <tr data-status="{{ $filterStatus }}"
                    data-search="{{ strtolower($item->nama_lengkap) }}"
                    style="{{ !$memenuhi ? 'opacity:0.7;background:#fffbf0;' : '' }}">

                    {{-- RANK --}}
                    <td>
                        @if(!$memenuhi)
                            <div class="rank-badge normal" title="Belum memenuhi syarat usia">⚠️</div>
                        @elseif($rank==1) <div class="rank-badge gold">🥇</div>
                        @elseif($rank==2) <div class="rank-badge silver">🥈</div>
                        @elseif($rank==3) <div class="rank-badge bronze">🥉</div>
                        @else             <div class="rank-badge normal">{{ $rank }}</div>
                        @endif
                    </td>

                    {{-- NAMA --}}
                    <td>
                        <div class="td-name">{{ $item->nama_lengkap }}</div>
                        <div class="td-sub">NIK: {{ $item->nik }}</div>
                    </td>

                    {{-- JARAK — chip bersih, tanpa progress bar --}}
                    <td>
                        @if($jarak !== null)
                            <span class="jarak-chip">
                                <span class="jarak-icon">📍</span>
                                {{ number_format($jarak, 2) }} km
                            </span>
                        @else
                            <span style="color:var(--ink-soft);font-size:12px;">—</span>
                        @endif
                    </td>

                    {{-- USIA --}}
                    <td>
                        @if($memenuhi)
                            <span class="usia-chip">
                                {{ $item->usia_hitung }}
                                <span class="usia-unit">thn</span>
                            </span>
                        @else
                            <span class="usia-warning-badge" title="Syarat usia minimal 6 tahun per 1 Juli 2026">
                                ⚠ {{ $item->usia_hitung }} thn
                            </span>
                        @endif
                    </td>

                    {{-- STATUS --}}
                    <td>
                        @if($st=='diterima')         <span class="pill diterima">🎉 Diterima</span>
                        @elseif($st=='ditolak')      <span class="pill ditolak">❌ Ditolak</span>
                        @elseif($st=='cadangan')     <span class="pill cadangan">📌 Cadangan</span>
                        @elseif($st=='diverifikasi') <span class="pill verifikasi">✅ Diverifikasi</span>
                        @else                        <span class="pill menunggu">⏳ Menunggu</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="table-empty">
                            <div class="table-empty-icon">📭</div>
                            <strong>Belum ada data pengumuman</strong>
                            <p>Data akan muncul setelah admin memperbarui status pendaftar.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span>
            Menampilkan <strong>{{ $total }}</strong> pendaftar —
            <strong style="color:var(--green);">{{ $diterima }} Diterima</strong>,
            <strong style="color:var(--red);">{{ $ditolak }} Ditolak</strong>,
            <strong style="color:#0369a1;">{{ $cadangan }} Cadangan</strong>,
            <strong style="color:#b7791f;">{{ $menunggu }} Proses</strong>
            &mdash;
            <span style="color:var(--green);font-weight:700;">{{ $totalLolosUsia }} memenuhi syarat usia</span>
            @if($totalTidakLolosUsia > 0)
                &mdash;
                <span style="color:#b7791f;font-weight:700;">{{ $totalTidakLolosUsia }} belum cukup usia</span>
            @endif
        </span>
    </div>
</div>

@endsection

@push('scripts')
<script>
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
</script>
@endpush