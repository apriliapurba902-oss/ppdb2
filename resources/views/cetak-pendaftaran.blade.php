<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran PPDB – {{ $pengaturan->nama_sekolah ?? 'SDN 177047 Silangit' }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:       #c0392b;
            --red-deep:  #96281b;
            --red-light: #f9e8e6;
            --ink:       #1a1a2e;
            --ink-soft:  #4a4a6a;
            --line:      #e8e8f0;
            --bg:        #f7f7fb;
            --green:     #276749;
            --green-light:#e9f7ef;
            --gold:      #d4a843;
            --radius:    14px;
            --shadow:    0 4px 24px rgba(26,26,46,0.08);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
        }

        /* ─── SCREEN WRAPPER ─── */
        .screen-wrap {
            max-width: 820px;
            margin: 0 auto;
            padding: 32px 24px 64px;
        }

        /* ─── PRINT BAR (hanya di layar) ─── */
        .print-bar {
            background: var(--ink);
            border-radius: 16px;
            padding: 16px 22px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .print-bar p { font-size: 13px; color: rgba(255,255,255,0.7); }
        .print-bar strong { color: white; }
        .print-buttons { display: flex; gap: 10px; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--red); color: white; border: none;
            padding: 10px 22px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all .2s;
        }
        .btn-print:hover { background: var(--red-deep); transform: translateY(-1px); }
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.1); color: white;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 10px 18px; border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px; font-weight: 600; cursor: pointer;
            transition: all .2s; text-decoration: none;
        }
        .btn-back:hover { background: rgba(255,255,255,0.2); color: white; }

        /* ─── BUKTI CARD ─── */
        .bukti-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        /* KOP */
        .bukti-kop {
            background: linear-gradient(135deg, var(--ink) 0%, #2d2d52 100%);
            padding: 28px 36px;
            display: flex;
            align-items: center;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }
        .bukti-kop::before {
            content: ''; position: absolute; top: -40px; right: -40px;
            width: 180px; height: 180px; border-radius: 50%;
            background: rgba(192,57,43,0.15); pointer-events: none;
        }
        .kop-logo {
            width: 68px; height: 68px; flex-shrink: 0;
            background: var(--red); border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'DM Serif Display', serif;
            font-size: 26px; color: white;
            border: 3px solid rgba(255,255,255,0.2);
            overflow: hidden;
        }
        .kop-logo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .kop-text h2 {
            font-family: 'DM Serif Display', serif;
            font-size: 18px; color: white; line-height: 1.3;
        }
        .kop-text p { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 4px; line-height: 1.5; }

        /* JUDUL BUKTI */
        .bukti-judul {
            text-align: center;
            padding: 24px 36px 0;
        }
        .bukti-judul h3 {
            font-family: 'DM Serif Display', serif;
            font-size: 22px; color: var(--ink);
        }
        .bukti-judul p { font-size: 12px; color: var(--ink-soft); margin-top: 4px; }

        /* NOMOR PENDAFTARAN */
        .bukti-no {
            margin: 16px 36px 0;
            background: var(--red-light);
            border: 1.5px solid rgba(192,57,43,0.25);
            border-radius: 12px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .bukti-no-label { font-size: 11px; font-weight: 700; color: var(--red); letter-spacing: .8px; text-transform: uppercase; }
        .bukti-no-value { font-size: 18px; font-weight: 800; color: var(--red); font-family: monospace; letter-spacing: 2px; }

        /* FOTO + DATA */
        .bukti-content {
            padding: 24px 36px;
            display: flex;
            gap: 28px;
            align-items: flex-start;
        }
        .bukti-foto {
            flex-shrink: 0;
            text-align: center;
        }
        .bukti-foto img {
            width: 120px; height: 150px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid var(--line);
        }
        .foto-placeholder {
            width: 120px; height: 150px;
            background: var(--bg);
            border-radius: 12px;
            border: 2px dashed var(--line);
            display: flex; align-items: center; justify-content: center;
            flex-direction: column; gap: 6px;
            font-size: 28px; color: var(--ink-soft);
        }
        .foto-placeholder span { font-size: 11px; color: var(--ink-soft); font-weight: 600; }
        .bukti-foto p { font-size: 10px; color: var(--ink-soft); margin-top: 6px; }

        .bukti-data { flex: 1; min-width: 0; }

        /* SECTION */
        .data-section { margin-bottom: 20px; }
        .data-section-title {
            font-size: 10px; font-weight: 700;
            color: var(--ink-soft); letter-spacing: 1.2px;
            text-transform: uppercase;
            padding-bottom: 8px;
            border-bottom: 1.5px solid var(--line);
            margin-bottom: 12px;
        }
        .data-row {
            display: flex; gap: 0;
            padding: 6px 0;
            border-bottom: 1px solid #f5f5f8;
            font-size: 13px;
        }
        .data-row:last-child { border-bottom: none; }
        .data-key {
            width: 180px; flex-shrink: 0;
            font-weight: 600; color: var(--ink-soft);
        }
        .data-sep { width: 20px; flex-shrink: 0; color: var(--ink-soft); }
        .data-val { flex: 1; font-weight: 600; color: var(--ink); }

        /* Section orang tua berdampingan (ayah | ibu) di layar lebar */
        .ortu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 28px;
        }

        /* DIVIDER */
        .bukti-divider { height: 1px; background: var(--line); margin: 0 36px; }

        /* BERKAS */
        .bukti-berkas {
            padding: 20px 36px;
        }
        .berkas-title {
            font-size: 10px; font-weight: 700;
            color: var(--ink-soft); letter-spacing: 1.2px;
            text-transform: uppercase; margin-bottom: 12px;
        }
        .berkas-list {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .berkas-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 12px; border-radius: 8px;
            font-size: 12px; font-weight: 600;
            border: 1px solid;
        }
        .berkas-item.ada    { background: var(--green-light); color: var(--green); border-color: #9ae6b4; }
        .berkas-item.kosong { background: var(--bg); color: var(--ink-soft); border-color: var(--line); }

        /* FOOTER TTD */
        .bukti-footer {
            padding: 24px 36px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
        }
        .footer-info { font-size: 12px; color: var(--ink-soft); line-height: 1.7; }
        .footer-info strong { color: var(--ink); }
        .footer-ttd { text-align: center; flex-shrink: 0; }
        .ttd-box {
            width: 180px; height: 80px;
            border-bottom: 1.5px solid var(--ink);
            margin: 0 auto;
        }
        .ttd-label { font-size: 12px; font-weight: 600; color: var(--ink); margin-top: 6px; }
        .ttd-sub   { font-size: 11px; color: var(--ink-soft); margin-top: 2px; }

        /* ─── PRINT STYLES ─── */
        @media print {
            body { background: white; }
            .screen-wrap { padding: 0; max-width: 100%; }
            .print-bar { display: none !important; }
            .bukti-card { border-radius: 0; box-shadow: none; }
            .bukti-kop { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .bukti-no  { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .berkas-item { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        @media (max-width: 640px) {
            .bukti-content { flex-direction: column; }
            .bukti-kop { flex-direction: column; text-align: center; }
            .bukti-footer { flex-direction: column; align-items: center; }
            .berkas-list { grid-template-columns: 1fr; }
            .print-bar { flex-direction: column; }
            .ortu-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

@php
    // Ambil 2 digit tahun pertama dari tahun_ajaran (contoh "2025/2026" -> "2025")
    $tahunAjaran = $pengaturan->tahun_ajaran ?? '2025/2026';
    $tahunAwal   = explode('/', $tahunAjaran)[0] ?? date('Y');

    $namaSekolah   = $pengaturan->nama_sekolah ?? 'SD Negeri 177047 Silangit';
    $alamatSekolah = $pengaturan->alamat_sekolah ?? 'Jl. Sisingamangaraja, Silangit, Tapanuli Utara, Sumatera Utara';
    $npsn          = $pengaturan->npsn ?? '10208793';
    $kepalaSekolah = $pengaturan->kepala_sekolah ?? null;
    $nipKepala     = $pengaturan->nip_kepala ?? null;

    // Helper kecil supaya field kosong tetap rapi ditampilkan "—"
    $v = function ($val) {
        return ($val === null || $val === '') ? '—' : $val;
    };

    $labelPenghasilan = [
        '< 500.000'             => 'Rp < 500.000',
        '500.000 - 1.000.000'   => 'Rp 500.000 – 1.000.000',
        '1.000.000 - 3.000.000' => 'Rp 1.000.000 – 3.000.000',
        '> 3.000.000'           => 'Rp > 3.000.000',
    ];
@endphp

<div class="screen-wrap">

    <!-- PRINT BAR -->
    <div class="print-bar">
        <p><strong>Bukti Pendaftaran PPDB</strong> — Simpan atau cetak halaman ini sebagai tanda terima resmi.</p>
        <div class="print-buttons">
            <a href="{{ route('dashboard') }}" class="btn-back">← Kembali</a>
            <button onclick="window.print()" class="btn-print">🖨️ Cetak</button>
        </div>
    </div>

    <!-- BUKTI CARD -->
    <div class="bukti-card">

        <!-- KOP -->
        <div class="bukti-kop">
            <div class="kop-logo">
                <img
                    src="{{ asset('images/logo_sd.jpg') }}"
                    alt="Logo {{ $namaSekolah }}"
                    onerror="this.style.display='none'; this.parentElement.textContent='{{ strtoupper(substr($namaSekolah, 0, 1)) }}';"
                >
            </div>
            <div class="kop-text">
                <h2>{{ strtoupper($namaSekolah) }}</h2>
                <p>
                    Sistem Penerimaan Peserta Didik Baru (PPDB)<br>
                    {{ $alamatSekolah }}<br>
                    NPSN: {{ $npsn }}
                </p>
            </div>
        </div>

        <!-- JUDUL -->
        <div class="bukti-judul">
            <h3>BUKTI PENDAFTARAN PPDB</h3>
            <p>Tahun Ajaran {{ $tahunAjaran }} — Dicetak pada {{ date('d M Y') }}</p>
        </div>

        <!-- NOMOR PENDAFTARAN -->
        <div class="bukti-no">
            <div class="bukti-no-label">No. Pendaftaran</div>
            <div class="bukti-no-value">PPDB-{{ $tahunAwal }}-{{ str_pad($pendaftaran->id, 4, '0', STR_PAD_LEFT) }}</div>
        </div>

        <!-- FOTO + DATA -->
        <div class="bukti-content">

            <!-- FOTO -->
            <div class="bukti-foto">
                @php $berkas = $pendaftaran->berkas; @endphp
                @if($berkas && $berkas->foto)
                    <img src="{{ asset('storage/' . $berkas->foto) }}" alt="Pas Foto">
                @else
                    <div class="foto-placeholder">
                        🖼️<span>Pas Foto</span>
                    </div>
                @endif
                <p>Pas Foto 3×4</p>
            </div>

            <!-- DATA SISWA -->
            <div class="bukti-data">

                <div class="data-section">
                    <div class="data-section-title">Data Calon Siswa</div>
                    <div class="data-row">
                        <div class="data-key">Nama Lengkap</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->nama_lengkap) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">NIK</div>
                        <div class="data-sep">:</div>
                        <div class="data-val" style="font-family:monospace;letter-spacing:.5px;">{{ $v($pendaftaran->nik) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">No. Kartu Keluarga</div>
                        <div class="data-sep">:</div>
                        <div class="data-val" style="font-family:monospace;letter-spacing:.5px;">{{ $v($pendaftaran->no_kk) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Tempat, Tgl. Lahir</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->tempat_lahir) }}, {{ $pendaftaran->tanggal_lahir ? \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d M Y') : '—' }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Usia</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $pendaftaran->usia ? $pendaftaran->usia . ' Tahun' : '—' }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Jenis Kelamin</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->jenis_kelamin) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Agama</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->agama) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Kewarganegaraan</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->kewarganegaraan ?? 'Indonesia') }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Kebutuhan Khusus</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->berkebutuhan_khusus ?? 'Tidak') == 'Tidak' ? 'Tidak ada' : $pendaftaran->berkebutuhan_khusus }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Anak Ke-</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->anak_ke) }}</div>
                    </div>
                </div>

                <div class="data-section">
                    <div class="data-section-title">Alamat</div>
                    <div class="data-row">
                        <div class="data-key">Alamat Lengkap</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->alamat) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Desa / Kelurahan</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->desa) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Kecamatan</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->kecamatan) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Kode Pos</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->kode_pos) }}</div>
                    </div>
                    <div class="data-row">
                        <div class="data-key">Jarak ke Sekolah</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $pendaftaran->jarak ? number_format((float)$pendaftaran->jarak, 2).' KM' : '—' }}</div>
                    </div>
                </div>

            </div>
        </div>

        <div class="bukti-divider"></div>

        <!-- DATA ORANG TUA (lengkap, ayah & ibu berdampingan) -->
        <div class="bukti-content" style="padding-top:24px;">
            <div class="bukti-data">
                <div class="data-section-title" style="margin-bottom:16px;">Data Orang Tua / Wali</div>

                <div class="ortu-grid">

                    <!-- AYAH -->
                    <div class="data-section">
                        <div class="data-section-title">Ayah</div>
                        <div class="data-row">
                            <div class="data-key">Nama Ayah</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->nama_ayah) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">NIK Ayah</div>
                            <div class="data-sep">:</div>
                            <div class="data-val" style="font-family:monospace;letter-spacing:.5px;">{{ $v($pendaftaran->nik_ayah) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Tahun Lahir</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->tahun_lahir_ayah) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Pendidikan</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->pendidikan_ayah) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Pekerjaan</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->pekerjaan_ayah) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Penghasilan/Bulan</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $pendaftaran->penghasilan_ayah ? ($labelPenghasilan[$pendaftaran->penghasilan_ayah] ?? $pendaftaran->penghasilan_ayah) : '—' }}</div>
                        </div>
                    </div>

                    <!-- IBU -->
                    <div class="data-section">
                        <div class="data-section-title">Ibu</div>
                        <div class="data-row">
                            <div class="data-key">Nama Ibu</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->nama_ibu) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">NIK Ibu</div>
                            <div class="data-sep">:</div>
                            <div class="data-val" style="font-family:monospace;letter-spacing:.5px;">{{ $v($pendaftaran->nik_ibu) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Tahun Lahir</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->tahun_lahir_ibu) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Pendidikan</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->pendidikan_ibu) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Pekerjaan</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $v($pendaftaran->pekerjaan_ibu) }}</div>
                        </div>
                        <div class="data-row">
                            <div class="data-key">Penghasilan/Bulan</div>
                            <div class="data-sep">:</div>
                            <div class="data-val">{{ $pendaftaran->penghasilan_ibu ? ($labelPenghasilan[$pendaftaran->penghasilan_ibu] ?? $pendaftaran->penghasilan_ibu) : '—' }}</div>
                        </div>
                    </div>

                </div>

                <div class="data-section" style="margin-top:4px;">
                    <div class="data-row">
                        <div class="data-key">No. HP Orang Tua / Wali</div>
                        <div class="data-sep">:</div>
                        <div class="data-val">{{ $v($pendaftaran->no_hp) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bukti-divider"></div>

        <!-- BERKAS -->
        <div class="bukti-berkas">
            <div class="berkas-title">Kelengkapan Berkas</div>
            <div class="berkas-list">
                <div class="berkas-item {{ ($berkas && $berkas->kk) ? 'ada' : 'kosong' }}">
                    {{ ($berkas && $berkas->kk) ? '✓' : '✗' }} Kartu Keluarga (KK)
                </div>
                <div class="berkas-item {{ ($berkas && $berkas->akta) ? 'ada' : 'kosong' }}">
                    {{ ($berkas && $berkas->akta) ? '✓' : '✗' }} Akta Kelahiran
                </div>
                <div class="berkas-item {{ ($berkas && $berkas->foto) ? 'ada' : 'kosong' }}">
                    {{ ($berkas && $berkas->foto) ? '✓' : '✗' }} Pas Foto
                </div>
                <div class="berkas-item {{ ($berkas && $berkas->ijazah_tk) ? 'ada' : 'kosong' }}">
                    {{ ($berkas && $berkas->ijazah_tk) ? '✓' : '—' }} Ijazah / Surat TK (opsional)
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="bukti-footer">
            <div class="footer-info">
                <strong>Bukti Pendaftaran Resmi</strong><br>
                No. Pendaftaran: <strong>PPDB-{{ $tahunAwal }}-{{ str_pad($pendaftaran->id, 4, '0', STR_PAD_LEFT) }}</strong><br>
                Tanggal Daftar: {{ \Carbon\Carbon::parse($pendaftaran->created_at)->translatedFormat('d M Y, H:i') }} WIB<br>
                Status: <strong>{{ $pendaftaran->status }}</strong><br><br>
                <span style="font-size:11px;">Dokumen ini sah sebagai tanda terima pendaftaran PPDB.<br>Harap disimpan hingga proses seleksi selesai.</span>
            </div>
            <div class="footer-ttd">
                <div class="ttd-box"></div>
                <div class="ttd-label">{{ $orangtua ?? 'Orang Tua Calon Siswa' }}</div>
                <div class="ttd-sub">
                    
                </div>
            </div>
        </div>

    </div><!-- /bukti-card -->

</div><!-- /screen-wrap -->

</body>
</html>