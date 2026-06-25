<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Penerimaan – PPDB SDN 177047 Silangit</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --red:      #B71C1C;
            --red-deep: #7F0000;
            --green:    #1B5E20;
            --green-mid:#2E7D32;
            --ink:      #1a1a1a;
            --ink-soft: #555;
            --line:     #ddd;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f0f0;
            color: var(--ink);
            font-size: 13px;
        }

        /* ── TOMBOL CETAK ── */
        .print-bar {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: #1C1C2E;
            padding: 10px 20px;
            display: flex; align-items: center; gap: 12px;
            z-index: 999;
            box-shadow: 0 2px 12px rgba(0,0,0,0.3);
        }
        .print-bar span { color: rgba(255,255,255,0.65); font-size: 13px; }
        .btn-print {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--green-mid); color: white; border: none;
            padding: 9px 22px; border-radius: 9px;
            font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: background .2s;
        }
        .btn-print:hover { background: var(--green); }
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.8);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 8px 18px; border-radius: 9px;
            font-family: 'Inter', sans-serif; font-size: 13px; font-weight: 500;
            cursor: pointer; text-decoration: none; transition: background .2s;
        }
        .btn-back:hover { background: rgba(255,255,255,0.18); color: white; }

        /* ── KERTAS A4 ── */
        .paper-wrapper {
            margin-top: 60px;
            padding: 24px 16px 40px;
            display: flex; justify-content: center;
        }
        .paper {
            width: 794px;
            min-height: 1123px;
            background: white;
            box-shadow: 0 8px 48px rgba(0,0,0,0.18);
            padding: 48px 56px 56px;
            position: relative;
            overflow: hidden;
        }

        /* ── WATERMARK ── */
        .watermark {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 90px; font-weight: 900;
            color: rgba(27, 94, 32, 0.055);
            white-space: nowrap; pointer-events: none;
            letter-spacing: 6px; user-select: none;
        }

        /* ── BORDER DEKORATIF ── */
        .paper::before {
            content: '';
            position: absolute;
            inset: 14px;
            border: 2px solid rgba(27,94,32,0.12);
            border-radius: 4px;
            pointer-events: none;
        }

        /* ── KOP ── */
        .kop {
            display: flex; align-items: center; gap: 18px;
            padding-bottom: 14px;
            border-bottom: 3.5px solid var(--red);
            margin-bottom: 4px;
        }
        .kop-logo {
            width: 72px; height: 72px; border-radius: 8px;
            overflow: hidden; flex-shrink: 0;
            border: 1.5px solid #eee;
        }
        .kop-logo img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .kop-text { text-align: center; flex: 1; }
        .kop-text .instansi {
            font-size: 10.5px; color: var(--ink-soft);
            text-transform: uppercase; letter-spacing: .9px; margin-bottom: 3px;
        }
        .kop-text h1 {
            font-size: 20px; font-weight: 800; color: var(--ink);
            letter-spacing: .5px; line-height: 1.2;
        }
        .kop-text .alamat {
            font-size: 10.5px; color: var(--ink-soft); margin-top: 3px; line-height: 1.5;
        }
        .kop-spacer { width: 72px; flex-shrink: 0; }
        .kop-line2  { height: 1.5px; background: var(--ink); margin-bottom: 22px; }

        /* ── JUDUL ── */
        .doc-title { text-align: center; margin-bottom: 18px; }
        .doc-title h2 {
            font-size: 15.5px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 2.5px;
            color: var(--ink);
            text-decoration: underline; text-underline-offset: 5px;
            margin-bottom: 4px;
        }
        .doc-title .nomor { font-size: 12px; color: var(--ink-soft); }

        /* ── BANNER HIJAU ── */
        .accepted-banner {
            background: linear-gradient(135deg, var(--green) 0%, var(--green-mid) 100%);
            border-radius: 12px; padding: 15px 22px;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 14px;
        }
        .accepted-banner .check-circle {
            width: 50px; height: 50px;
            background: rgba(255,255,255,0.18); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; flex-shrink: 0;
            border: 2px solid rgba(255,255,255,0.38);
        }
        .accepted-banner .banner-text h3 {
            font-size: 16px; font-weight: 800; color: white; margin-bottom: 3px;
        }
        .accepted-banner .banner-text p {
            font-size: 12px; color: rgba(255,255,255,0.82); line-height: 1.5;
        }

        /* ── NO. PENDAFTARAN BOX ── */
        .no-daftar-box {
            background: #f6fdf7; border: 1.5px solid #a5d6a7;
            border-radius: 10px; padding: 12px 18px;
            display: flex; align-items: center; gap: 14px; margin-bottom: 18px;
        }
        .no-daftar-box .label {
            font-size: 10px; font-weight: 700; color: var(--ink-soft);
            text-transform: uppercase; letter-spacing: .7px; margin-bottom: 3px;
        }
        .no-daftar-box .value { font-size: 16px; font-weight: 800; color: var(--ink); letter-spacing: 1px; }

        /* ── TEKS PEMBUKA ── */
        .opening-text {
            font-size: 13px; line-height: 1.9; color: var(--ink);
            margin-bottom: 14px; text-align: justify;
        }

        /* ── TABEL DATA ── */
        .data-table { width: 100%; border-collapse: collapse; margin: 14px 0 18px; }
        .data-table tr td {
            padding: 9px 12px; font-size: 13px;
            vertical-align: top; border: 1px solid #e8e8e8;
        }
        .data-table tr:nth-child(even) td { background: #fafafa; }
        .data-table td:first-child { font-weight: 600; color: var(--ink-soft); width: 38%; }
        .data-table td:nth-child(2) { width: 4%; text-align: center; color: var(--ink-soft); }
        .data-table td:last-child   { font-weight: 500; color: var(--ink); }
        .data-table .highlight td   { background: #e8f5e9 !important; }
        .data-table .highlight td:last-child { font-weight: 700; color: var(--green); }

        /* ── KETENTUAN ── */
        .requirements-box {
            background: #FFF8E1; border: 1.5px solid #FFE082;
            border-radius: 10px; padding: 14px 18px; margin: 16px 0 22px;
        }
        .requirements-box h5 {
            font-size: 11.5px; font-weight: 700; color: #E65100;
            text-transform: uppercase; letter-spacing: .6px; margin-bottom: 8px;
        }
        .requirements-box ol { padding-left: 18px; }
        .requirements-box ol li { font-size: 12px; color: #5D4037; line-height: 1.85; }

        /* ── TANDA TANGAN ── */
        .ttd-section {
            display: flex; justify-content: space-between;
            align-items: flex-start; margin-top: 30px; gap: 20px;
        }
        .ttd-block { text-align: center; }
        .ttd-block .ttd-title { font-size: 12px; font-weight: 500; color: var(--ink); line-height: 1.5; }
        .ttd-space {
            height: 72px; border-bottom: 1.5px solid var(--ink);
            width: 180px; margin: 8px auto 6px;
        }
        .ttd-block .ttd-name  { font-size: 13px; font-weight: 700; color: var(--ink); }
        .ttd-block .ttd-nip   { font-size: 11px; color: var(--ink-soft); margin-top: 2px; }
        .stamp-area {
            width: 90px; height: 90px; border: 2px dashed #ccc;
            border-radius: 50%; margin: 0 auto;
            display: flex; align-items: center; justify-content: center;
            font-size: 10px; color: #bbb; font-weight: 600;
            text-transform: uppercase; letter-spacing: .5px;
            text-align: center; line-height: 1.4;
        }

        /* ── FOOTER ── */
        .paper-footer {
            margin-top: 28px; padding-top: 12px;
            border-top: 1px solid var(--line);
            display: flex; justify-content: space-between; align-items: center;
            font-size: 10px; color: #aaa;
        }

        /* ── PRINT ── */
        @media print {
            body { background: white; }
            .print-bar { display: none !important; }
            .paper-wrapper { margin: 0; padding: 0; }
            .paper { width: 100%; min-height: auto; box-shadow: none; padding: 32px 48px 48px; }
            @page { size: A4; margin: 0; }
        }
    </style>
</head>
<body>

<!-- PRINT BAR -->
<div class="print-bar">
    {{-- Tombol kembali: coba history.back(), fallback ke upload.berkas jika history kosong --}}
    <a href="{{ route('upload.berkas') }}" class="btn-back" id="btn-kembali">← Kembali</a>
    <span>Bukti Penerimaan — {{ $pendaftaran->nama_lengkap }}</span>
    <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>

<!-- KERTAS -->
<div class="paper-wrapper">
    <div class="paper">

        <div class="watermark">DITERIMA</div>

        <!-- KOP SURAT -->
        <div class="kop">
            <div class="kop-logo">
                <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047 Silangit"
                     onerror="this.style.display='none'; this.parentElement.style.display='flex'; this.parentElement.style.alignItems='center'; this.parentElement.style.justifyContent='center'; this.parentElement.innerHTML='🏫';">
            </div>
            <div class="kop-text">
                <div class="instansi">Pemerintah Daerah – Dinas Pendidikan Kabupaten Tapanuli Utara</div>
                <h1>SDN 177047 SILANGIT</h1>
                <div class="alamat">
                    Jl. Pendidikan No. 1, Silangit, Kab. Tapanuli Utara, Sumatera Utara<br>
                    NPSN: 10204726
                </div>
            </div>
            <div class="kop-spacer"></div>
        </div>
        <div class="kop-line2"></div>

        <!-- JUDUL SURAT -->
        <div class="doc-title">
            <h2>Surat Bukti Penerimaan Peserta Didik Baru</h2>
            <div class="nomor">
                Nomor: {{ str_pad($pendaftaran->id, 4, '0', STR_PAD_LEFT) }}/PPDB/SDN-177047/{{ now()->format('VI/Y') }}
            </div>
        </div>

        <!-- BANNER DITERIMA -->
        <div class="accepted-banner">
            <div class="check-circle">🎉</div>
            <div class="banner-text">
                <h3>DITERIMA sebagai Peserta Didik Baru</h3>
                <p>SDN 177047 Silangit &nbsp;·&nbsp; Tahun Ajaran 2026/2027</p>
            </div>
        </div>

        <!-- BOX NOMOR PENDAFTARAN -->
        <div class="no-daftar-box">
            <div>
                <div class="label">Nomor Pendaftaran</div>
                <div class="value">PPDB-2026-{{ str_pad($pendaftaran->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div style="margin-left:auto; text-align:right;">
                <div class="label">Tanggal Diterima</div>
                <div class="value" style="font-size:13px;">
                    {{ \Carbon\Carbon::parse($pendaftaran->updated_at)->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>

        <!-- PEMBUKA -->
        <div class="opening-text">
            Yang bertanda tangan di bawah ini, Kepala SDN 177047 Silangit, menyatakan bahwa calon peserta
            didik berikut ini telah <strong>DITERIMA</strong> dan dinyatakan memenuhi seluruh persyaratan
            Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027:
        </div>

        <!-- DATA SISWA -->
        <table class="data-table">
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><strong>{{ strtoupper($pendaftaran->nama_lengkap) }}</strong></td>
            </tr>
            <tr>
                <td>Nomor Induk Kependudukan (NIK)</td>
                <td>:</td>
                <td>{{ $pendaftaran->nik }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>:</td>
                <td>
                    {{ ucwords(strtolower($pendaftaran->tempat_lahir)) }},
                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') }}
                </td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>{{ $pendaftaran->jenis_kelamin }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $pendaftaran->alamat ?? '—' }}</td>
            </tr>
            <tr>
                <td>Nama Ayah</td>
                <td>:</td>
                <td>{{ $pendaftaran->nama_ayah ?? '—' }}</td>
            </tr>
            <tr>
                <td>Nama Ibu</td>
                <td>:</td>
                <td>{{ $pendaftaran->nama_ibu ?? '—' }}</td>
            </tr>
            <tr>
                <td>No. HP Orang Tua</td>
                <td>:</td>
                <td>{{ $pendaftaran->no_hp ?? '—' }}</td>
            </tr>
            <tr class="highlight">
                <td>Diterima di Kelas</td>
                <td>:</td>
                <td>Kelas 1 (Satu)</td>
            </tr>
            <tr class="highlight">
                <td>Tahun Ajaran</td>
                <td>:</td>
                <td>2026 / 2027</td>
            </tr>
        </table>

        <!-- KETENTUAN DAFTAR ULANG -->
        <div class="requirements-box">
            <h5>⚠️ Ketentuan Daftar Ulang</h5>
            <ol>
                <li>Hadir ke sekolah untuk <strong>daftar ulang</strong> paling lambat <strong>7 hari kerja</strong> setelah surat ini diterbitkan.</li>
                <li>Membawa surat ini beserta dokumen asli: Akta Kelahiran, Kartu Keluarga, dan Pas Foto 3×4 sebanyak 4 lembar.</li>
                <li>Apabila tidak melakukan daftar ulang dalam batas waktu yang ditentukan, status penerimaan dapat <strong>dibatalkan</strong>.</li>
                <li>Untuk informasi lebih lanjut hubungi pihak sekolah pada hari dan jam kerja.</li>
            </ol>
        </div>

        <!-- TANDA TANGAN -->
        <div class="ttd-section">
            <div class="ttd-block">
                <div class="ttd-title">Mengetahui,<br>Orang Tua / Wali Murid</div>
                <div class="ttd-space"></div>
                <div class="ttd-name">( __________________ )</div>
            </div>
            <div class="ttd-block" style="display:flex; flex-direction:column; align-items:center; gap:6px; padding-top:8px;">
                <div class="stamp-area">Cap<br>Sekolah</div>
            </div>
            <div class="ttd-block">
                <div class="ttd-title">
                    Silangit, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Kepala SDN 177047 Silangit
                </div>
                <div class="ttd-space"></div>
                <div class="ttd-name">( __________________ )</div>
                <div class="ttd-nip">NIP. ______________________</div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="paper-footer">
            <span>Dicetak melalui Sistem PPDB Online SDN 177047 Silangit</span>
            <span>{{ now()->format('d/m/Y H:i') }} WIB</span>
        </div>

    </div>
</div>

<script>
    /**
     * Tombol Kembali — strategi berlapis:
     * 1. Jika history browser punya halaman sebelumnya → pakai history.back()
     * 2. Jika tidak (buka dari tab baru / bookmark) → arahkan ke route upload.berkas
     *    yang sudah kita set sebagai href fallback di atas
     */
    document.getElementById('btn-kembali').addEventListener('click', function (e) {
        if (window.history.length > 1 && document.referrer !== '') {
            e.preventDefault();   // tahan navigasi ke href
            window.history.back(); // pakai history browser
        }
        // Jika history kosong atau referrer kosong, biarkan href berjalan normal
        // → otomatis ke route('upload.berkas')
    });
</script>

</body>
</html>