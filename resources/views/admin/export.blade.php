{{-- resources/views/admin/export.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Export Data')
@section('breadcrumb', 'Export Data')

@push('styles')
<style>
    .export-card {
        background: white; border-radius: 18px;
        box-shadow: 0 2px 16px rgba(28,28,46,0.07);
        overflow: hidden; margin-bottom: 20px;
    }
    .export-card-header {
        padding: 16px 24px; border-bottom: 1px solid #EBEBF2;
        display: flex; align-items: center; gap: 13px;
    }
    .header-icon {
        width: 40px; height: 40px; background: #FFEBEE;
        border-radius: 11px; display: flex; align-items: center;
        justify-content: center; font-size: 19px; flex-shrink: 0;
    }
    .export-card-header h4 { font-size: 15px; font-weight: 700; color: #1C1C2E; }
    .export-card-header p  { font-size: 12px; color: #5C5C7A; margin-top: 2px; }
    .export-card-body { padding: 28px; }

    .stats-grid {
        display: grid; grid-template-columns: repeat(5, 1fr);
        gap: 12px; margin-bottom: 28px;
    }
    .stat-box { border-radius: 14px; padding: 18px 14px; text-align: center; }
    .stat-box .num { font-size: 28px; font-weight: 800; line-height: 1; }
    .stat-box .lbl { font-size: 11px; color: #5C5C7A; margin-top: 6px; font-weight: 500; }
    .stat-total    { background: #F4F4F9; border: 1.5px solid #EBEBF2; }
    .stat-total .num { color: #1C1C2E; }
    .stat-menunggu { background: #FFF8E1; border: 1.5px solid #FFE082; }
    .stat-menunggu .num { color: #E65100; }
    .stat-verif    { background: #E3F2FD; border: 1.5px solid #90CAF9; }
    .stat-verif .num { color: #1565C0; }
    .stat-terima   { background: #E8F5E9; border: 1.5px solid #A5D6A7; }
    .stat-terima .num { color: #2E7D32; }
    .stat-tolak    { background: #FFEBEE; border: 1.5px solid #EF9A9A; }
    .stat-tolak .num { color: #B71C1C; }

    .export-form {
        background: #F4F4F9; border-radius: 14px;
        padding: 20px 22px; margin-bottom: 24px;
        display: flex; align-items: flex-end; gap: 14px; flex-wrap: wrap;
    }
    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group label {
        font-size: 11px; font-weight: 700; color: #5C5C7A;
        text-transform: uppercase; letter-spacing: .5px;
    }
    .form-select {
        padding: 9px 14px; border-radius: 10px;
        border: 1.5px solid #EBEBF2; background: white;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 13px; font-weight: 500; color: #1C1C2E;
        outline: none; cursor: pointer; min-width: 180px;
    }
    .form-select:focus { border-color: #B71C1C; }

    .btn-download {
        display: inline-flex; align-items: center; gap: 9px;
        background: #B71C1C; color: white; border: none;
        padding: 11px 24px; border-radius: 11px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px; font-weight: 700;
        cursor: pointer; text-decoration: none; transition: all .2s;
        white-space: nowrap;
    }
    .btn-download:hover {
        background: #7F0000; color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(183,28,28,0.28);
    }

    .info-note {
        display: flex; align-items: center; gap: 8px;
        background: #FFF8E1; border: 1.5px solid #FFE082;
        border-radius: 10px; padding: 11px 16px;
        font-size: 13px; color: #E65100; font-weight: 500;
    }

    .info-note.blue {
        background: #E3F2FD; border-color: #90CAF9; color: #1565C0;
        margin-top: 10px;
    }

    .preview-table-wrap {
        overflow-x: auto; border-radius: 12px;
        border: 1.5px solid #EBEBF2;
    }
    .preview-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .preview-table thead tr { background: #B71C1C; }
    .preview-table thead th {
        padding: 11px 14px; color: white; font-weight: 700;
        font-size: 11px; text-transform: uppercase; letter-spacing: .4px;
        text-align: left; white-space: nowrap;
    }
    .preview-table tbody tr { border-bottom: 1px solid #EBEBF2; transition: background .15s; }
    .preview-table tbody tr:last-child { border-bottom: none; }
    .preview-table tbody tr:hover { background: #FFF5F5; }
    .preview-table tbody tr:nth-child(even) { background: #FFEBEE; }
    .preview-table tbody tr:nth-child(even):hover { background: #FFCDD2; }
    .preview-table td { padding: 10px 14px; color: #1C1C2E; vertical-align: middle; }
    .preview-table tbody tr.belum-cukup-usia { opacity: .65; background: #FFFBF0 !important; }
    .preview-table tbody tr.belum-cukup-usia:hover { background: #FFF3D6 !important; }

    .rank-badge-mini {
        width: 28px; height: 28px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800; margin: 0 auto;
        background: #F7F7FB; color: #5C5C7A; border: 1.5px solid #EBEBF2;
    }
    .rank-badge-mini.gold   { background:#FEF9E7; color:#D4A843; border-color:#F6E05E; }
    .rank-badge-mini.silver { background:#F5F5F8; color:#718096; border-color:#E2E8F0; }
    .rank-badge-mini.bronze { background:#FEF3EC; color:#C05621; border-color:#FED7AA; }

    .usia-warning-mini {
        display: inline-flex; align-items: center; gap: 4px;
        background: #FFF3CD; border: 1px solid #FFC107;
        border-radius: 6px; padding: 2px 8px;
        font-size: 11px; font-weight: 700; color: #856404;
    }

    .badge-status {
        display: inline-flex; align-items: center;
        padding: 3px 10px; border-radius: 20px;
        font-size: 11px; font-weight: 700;
    }
    .badge-menunggu  { background: #FFF8E1; color: #E65100; }
    .badge-verif     { background: #E3F2FD; color: #1565C0; }
    .badge-diterima  { background: #E8F5E9; color: #2E7D32; }
    .badge-ditolak   { background: #FFEBEE; color: #B71C1C; }

    .pagination-wrap { margin-top: 16px; display: flex; justify-content: flex-end; }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: repeat(3, 1fr); }
        .export-form { flex-direction: column; align-items: stretch; }
        .btn-download { justify-content: center; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | SISTEM URUTAN SELEKSI — SKOR TERTIMBANG
    | (disamakan persis dengan logika di halaman Data Pendaftar, Verifikasi,
    | dan Pengumuman)
    |
    | Bobot  : Usia 60% + Jarak 40%
    | Syarat : Usia minimal 6 tahun per 1 Juli 2026 (lahir <= 1 Juli 2020)
    |
    | Catatan: pengurutan di bawah ini hanya berlaku untuk PREVIEW pada
    | halaman ini (mengikuti urutan item yang sedang ditampilkan/dipaginasi).
    | Agar urutan pada FILE EXCEL hasil download juga mengikuti skor yang
    | sama, pastikan query/Export class di controller (mis. method yang
    | dipanggil oleh route admin.export.download) menggunakan logika
    | pengurutan yang identik sebelum data dikirim ke Excel.
    |--------------------------------------------------------------------------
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

    /*
    | Step 1 — Hitung usia (per 1 Juli 2026) & parse jarak untuk item yang
    | sedang ditampilkan (collection hasil paginasi dari controller)
    */
    $semuaPreview = collect($pendaftaran->items())->map(function ($item) use ($refDate, $parseJarak) {
        $item->usia_hitung = $item->tanggal_lahir
            ? (int) \Carbon\Carbon::parse($item->tanggal_lahir)->diffInYears($refDate)
            : (int) ($item->usia ?? 0);
        $item->jarak_num   = $parseJarak($item->jarak ?? null);
        return $item;
    });

    /*
    | Step 2 — Pisahkan lolos & tidak lolos syarat usia
    */
    $lolosPreview      = $semuaPreview->filter(fn($item) => $item->usia_hitung >= 6)->values();
    $tidakLolosPreview = $semuaPreview->filter(fn($item) => $item->usia_hitung < 6)->values();

    /*
    | Step 3 — Hitung min/max untuk normalisasi (hanya dari yang lolos)
    */
    $usiaMin   = $lolosPreview->min('usia_hitung')  ?? 0;
    $usiaMax   = $lolosPreview->max('usia_hitung')  ?? 0;
    $jarakMin  = $lolosPreview->whereNotNull('jarak_num')->min('jarak_num') ?? 0;
    $jarakMax  = $lolosPreview->whereNotNull('jarak_num')->max('jarak_num') ?? 0;

    $rentangUsia  = ($usiaMax  - $usiaMin)  > 0 ? ($usiaMax  - $usiaMin)  : 1;
    $rentangJarak = ($jarakMax - $jarakMin) > 0 ? ($jarakMax - $jarakMin) : 1;

    /*
    | Step 4 — Hitung skor tertimbang untuk yang lolos, urutkan descending
    */
    $lolosPreview = $lolosPreview->map(function ($item) use (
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
    | Step 5 — Untuk yang tidak lolos: urut jarak saja, ditaruh di bawah
    */
    $tidakLolosPreview = $tidakLolosPreview->map(function ($item) {
        $item->skor_total = 0;
        return $item;
    })->sortBy(fn($item) => $item->jarak_num ?? PHP_FLOAT_MAX)->values();

    // Urutan final untuk preview di halaman ini
    $pendaftaranTerurut = $lolosPreview->concat($tidakLolosPreview);
@endphp

    {{-- ── STATISTIK + DOWNLOAD ── --}}
    <div class="export-card">
        <div class="export-card-header">
            <div class="header-icon">📊</div>
            <div>
                <h4>Export Data Pendaftar</h4>
                <p>Download semua data pendaftar PPDB dalam format Excel (.xlsx)</p>
            </div>
        </div>
        <div class="export-card-body">

            <div class="stats-grid">
                <div class="stat-box stat-total">
                    <div class="num">{{ $total }}</div>
                    <div class="lbl">Total Pendaftar</div>
                </div>
                <div class="stat-box stat-menunggu">
                    <div class="num">{{ $menunggu }}</div>
                    <div class="lbl">Menunggu</div>
                </div>
                <div class="stat-box stat-verif">
                    <div class="num">{{ $verifikasi }}</div>
                    <div class="lbl">Diverifikasi</div>
                </div>
                <div class="stat-box stat-terima">
                    <div class="num">{{ $diterima }}</div>
                    <div class="lbl">Diterima</div>
                </div>
                <div class="stat-box stat-tolak">
                    <div class="num">{{ $ditolak }}</div>
                    <div class="lbl">Ditolak</div>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.export.download') }}" class="export-form">
                <div class="form-group">
                    <label>Filter Status</label>
                    <select name="filter_status" class="form-select">
                        <option value="semua">Semua Data</option>
                        <option value="Menunggu">Menunggu</option>
                        <option value="Diverifikasi">Diverifikasi</option>
                        <option value="Diterima">Diterima</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>
                <button type="submit" class="btn-download">
                    📥 Download Excel
                </button>
            </form>

            <div class="info-note">
                💡 File akan otomatis terdownload dengan nama
                <code style="background:rgba(0,0,0,0.07);padding:2px 6px;border-radius:5px;font-size:12px;">
                    Data_Pendaftar_PPDB_[tanggal].xlsx
                </code>
            </div>

            <div class="info-note blue">
                ℹ️ Urutan baris pada preview di bawah ini mengikuti skor seleksi:
                <strong style="margin:0 4px;">usia (60%) + jarak ke sekolah (40%)</strong>,
                sama seperti halaman Data Pendaftar, Verifikasi, dan Pengumuman.
            </div>

        </div>
    </div>

    {{-- ── PREVIEW DATA ── --}}
    <div class="export-card">
        <div class="export-card-header">
            <div class="header-icon">👁️</div>
            <div>
                <h4>Preview Data</h4>
                <p>
                    Menampilkan {{ $pendaftaran->total() }} data —
                    halaman {{ $pendaftaran->currentPage() }} dari {{ $pendaftaran->lastPage() }}
                    — diurutkan berdasarkan skor usia &amp; jarak
                </p>
            </div>
        </div>
        <div class="export-card-body" style="padding:20px 24px;">

            <div class="preview-table-wrap">
                <table class="preview-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">Rank</th>
                            <th>Nama Lengkap</th>
                            <th>NIK</th>
                            <th>Tgl. Lahir</th>
                            <th>Usia</th>
                            <th>Jarak</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th>Tgl. Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendaftaranTerurut as $i => $item)
                        @php
                            $rankDisplay = ($pendaftaran->currentPage() - 1) * $pendaftaran->perPage() + $i + 1;
                            $memenuhi    = $item->usia_hitung >= 6;
                        @endphp
                        <tr class="{{ !$memenuhi ? 'belum-cukup-usia' : '' }}">
                            <td style="text-align:center;">
                                @if(!$memenuhi)
                                    <span title="Belum memenuhi syarat usia">⚠️</span>
                                @elseif($i == 0 && $pendaftaran->currentPage() == 1)
                                    <div class="rank-badge-mini gold">🥇</div>
                                @elseif($i == 1 && $pendaftaran->currentPage() == 1)
                                    <div class="rank-badge-mini silver">🥈</div>
                                @elseif($i == 2 && $pendaftaran->currentPage() == 1)
                                    <div class="rank-badge-mini bronze">🥉</div>
                                @else
                                    <div class="rank-badge-mini">{{ $rankDisplay }}</div>
                                @endif
                            </td>
                            <td style="font-weight:600;">{{ $item->nama_lengkap }}</td>
                            <td style="font-family:monospace;font-size:12px;color:#5C5C7A;">
                                {{ $item->nik ?? '-' }}
                            </td>
                            <td>
                                {{ $item->tanggal_lahir
                                    ? \Carbon\Carbon::parse($item->tanggal_lahir)->format('d/m/Y')
                                    : '-' }}
                            </td>
                            <td>
                                @if($memenuhi)
                                    {{ $item->usia_hitung }} <span style="font-size:11px;color:#5C5C7A;">thn</span>
                                @else
                                    <span class="usia-warning-mini" title="Syarat usia minimal 6 tahun per 1 Juli 2026">
                                        ⚠ {{ $item->usia_hitung }} thn
                                    </span>
                                @endif
                            </td>
                            <td style="font-weight:600;">
                                {{ $item->jarak_num !== null ? number_format($item->jarak_num, 1).' km' : '-' }}
                            </td>
                            <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                            <td>{{ $item->no_hp ?? '-' }}</td>
                            <td>
                                @php
                                    $cls = match($item->status) {
                                        'Diterima'     => 'badge-diterima',
                                        'Ditolak'      => 'badge-ditolak',
                                        'Diverifikasi' => 'badge-verif',
                                        default        => 'badge-menunggu',
                                    };
                                @endphp
                                <span class="badge-status {{ $cls }}">{{ $item->status }}</span>
                            </td>
                            <td style="color:#5C5C7A;font-size:12px;">
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" style="text-align:center;padding:32px;color:#5C5C7A;">
                                Belum ada data pendaftar
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pendaftaran->hasPages())
            <div class="pagination-wrap">
                {{ $pendaftaran->links() }}
            </div>
            @endif

        </div>
    </div>

@endsection