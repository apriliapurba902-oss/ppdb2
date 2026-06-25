<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PPDB SDN 177047 Silangit') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        :root{
            --red: #B71C1C;
            --red-deep: #7F0000;
            --gold: #F4B400;
            --ink: #1A1A2E;
            --ink-soft: #5C5C7A;
            --line: #ECECF4;
            --bg-soft: #F7F7FB;
            --cream: #FFF8EC;
        }

        *,*::before,*::after{ box-sizing: border-box; margin:0; padding:0; }

        body{
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            background: var(--bg-soft);
            min-height: 100vh;
        }

        h1,h2,h3{ font-family: 'DM Serif Display', serif; }

        /* NAVBAR */
        .navbar{
            position: sticky; top:0; z-index: 50;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--line);
            display:flex; align-items:center; justify-content:space-between;
            padding: 14px 32px;
        }

        .brand{ display:flex; align-items:center; gap:10px; text-decoration:none; }
        .brand img{
            width: 42px; height:42px; border-radius:10px; object-fit:cover;
            border: 2px solid rgba(183,28,28,0.12);
            flex-shrink:0;
        }
        .brand-text{ display:flex; flex-direction:column; line-height:1.15; }
        .brand-text strong{ font-family:'DM Serif Display',serif; color:var(--red); font-size:18px; }
        .brand-text small{ font-size:10.5px; font-weight:600; color:var(--ink-soft); letter-spacing:1.5px; }

        .nav-actions{ display:flex; gap:10px; align-items:center; }

        .btn{
            display:inline-flex; align-items:center; justify-content:center; gap:8px;
            border-radius: 30px; padding: 10px 22px;
            font-weight:600; font-size:13px;
            text-decoration:none; transition:.25s; border:1.5px solid transparent;
            font-family:'Plus Jakarta Sans',sans-serif; cursor:pointer;
        }
        .btn-outline{ border-color: var(--red); color: var(--red); background:#fff; }
        .btn-outline:hover{ background: var(--red); color:#fff; }
        .btn-solid{ background: var(--red); color:#fff; }
        .btn-solid:hover{ background: var(--red-deep); }
        .btn-link{ color: var(--ink-soft); text-decoration:underline; font-size:12.5px; font-weight:500; }
        .btn-link:hover{ color: var(--red); }

        /* HERO */
        .hero{
            display:flex; align-items:center; justify-content:center;
            min-height: calc(100vh - 70px);
            padding: 40px 24px;
        }

        .hero-grid{
            display:grid; grid-template-columns: 1.1fr 1fr;
            gap: 48px; align-items:center;
            max-width: 1080px; width:100%;
        }

        .hero-text .badge-ta{
            display:inline-flex; align-items:center; gap:6px;
            background: var(--cream); border:1px solid #F4E1B0;
            color: #92620A; font-size:12px; font-weight:600;
            border-radius:30px; padding:6px 16px; margin-bottom:18px;
        }

        .hero-text h1{
            font-size: 44px; color: var(--ink); line-height:1.2; margin-bottom:10px;
        }
        .hero-text h1 span{ color: var(--red); }

        .hero-text p{
            color: var(--ink-soft); font-size:15px; line-height:1.8; margin-bottom: 28px; max-width: 480px;
        }

        .hero-cta{ display:flex; gap:14px; flex-wrap:wrap; }

        .hero-cta .btn{ padding: 13px 28px; font-size:14px; }

        /* CARD LOGIN PREVIEW */
        .access-card{
            background:#fff; border-radius:20px;
            box-shadow: 0 12px 48px rgba(28,28,46,0.08);
            border:1px solid var(--line);
            padding: 32px;
        }

        .access-card .ac-header{
            display:flex; align-items:center; gap:12px; margin-bottom:22px;
        }
        .ac-header .icon{
            width:44px; height:44px; border-radius:12px;
            background: #f9e8e6; display:flex; align-items:center; justify-content:center;
            font-size:20px; flex-shrink:0;
        }
        .ac-header h3{ font-size:17px; font-family:'Plus Jakarta Sans',sans-serif; font-weight:700; }
        .ac-header p{ font-size:12px; color:var(--ink-soft); margin-top:2px; }

        .ac-step{
            display:flex; gap:12px; align-items:flex-start;
            padding: 12px 0; border-bottom:1px solid var(--line);
        }
        .ac-step:last-child{ border-bottom:none; }
        .ac-step .dot{
            width:24px; height:24px; border-radius:50%;
            background: var(--red); color:#fff; font-size:11px; font-weight:700;
            display:flex; align-items:center; justify-content:center; flex-shrink:0; margin-top:2px;
        }
        .ac-step .txt strong{ font-size:13.5px; display:block; margin-bottom:2px; }
        .ac-step .txt span{ font-size:12.5px; color:var(--ink-soft); line-height:1.6; }

        .ac-security{
            margin-top:20px; display:flex; gap:10px; align-items:flex-start;
            background: var(--bg-soft); border-radius:12px; padding:14px 16px;
            font-size:12px; color:var(--ink-soft); line-height:1.7;
        }
        .ac-security strong{ color: var(--ink); }

        .ac-actions{ margin-top:22px; display:flex; flex-direction:column; gap:10px; }
        .ac-actions .btn{ width:100%; }
        .ac-foot-link{ text-align:center; margin-top:6px; }

        /* FEATURES STRIP */
        .features{
            border-top: 1px solid var(--line); background:#fff;
            padding: 48px 24px;
        }
        .features-grid{
            max-width: 1080px; margin:0 auto;
            display:grid; grid-template-columns: repeat(3,1fr); gap: 24px;
        }
        .feature{
            display:flex; gap:14px; align-items:flex-start;
        }
        .feature .icon{
            width:46px; height:46px; border-radius:12px; flex-shrink:0;
            display:flex; align-items:center; justify-content:center; font-size:20px;
        }
        .feature .icon.red{ background:#f9e8e6; }
        .feature .icon.blue{ background:#E3F2FD; }
        .feature .icon.gold{ background:rgba(244,180,0,0.15); }
        .feature h4{ font-size:14px; font-weight:700; margin-bottom:4px; }
        .feature p{ font-size:12.5px; color:var(--ink-soft); line-height:1.7; }

        footer.site-footer{
            text-align:center; padding: 24px; font-size:12px; color:var(--ink-soft);
            background:#fff; border-top:1px solid var(--line);
        }

        /* RESPONSIVE */
        @media (max-width: 900px){
            .hero-grid{ grid-template-columns: 1fr; gap:32px; }
            .hero-text{ text-align:center; }
            .hero-text p{ margin-inline:auto; }
            .hero-cta{ justify-content:center; }
            .features-grid{ grid-template-columns:1fr; gap:28px; }
        }

        @media (max-width: 560px){
            .navbar{ padding: 12px 18px; }
            .brand-text strong{ font-size:15px; }
            .hero-text h1{ font-size:32px; }
            .nav-actions .btn{ padding:8px 16px; font-size:12px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="brand">
            <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047" onerror="this.style.display='none'">
            <span class="brand-text">
                <strong>PPDB SDN 177047</strong>
                <small>SILANGIT &middot; 2025/2026</small>
            </span>
        </a>

        @if (Route::has('login'))
            <div class="nav-actions">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-solid">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-solid">Daftar Akun</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-grid">

            <div class="hero-text">
                <span class="badge-ta">📅 Tahun Ajaran 2025/2026 &mdash; Pendaftaran Dibuka</span>
                <h1>Selamat Datang di <span>PPDB Online</span> SD Negeri 177047 Silangit</h1>
                <p>
                    Daftarkan calon peserta didik baru dengan mudah, cepat, dan aman.
                    Seluruh proses pendaftaran, unggah berkas, hingga pengumuman hasil
                    seleksi dapat dipantau langsung melalui akun Anda.
                </p>

                <div class="hero-cta">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-solid">Buka Dashboard</a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-solid">Daftar Sekarang</a>
                        @endif
                        <a href="{{ route('login') }}" class="btn btn-outline">Saya Sudah Punya Akun</a>
                    @endauth
                </div>
            </div>

            <!-- ACCESS CARD -->
            <div class="access-card">
                <div class="ac-header">
                    <div class="icon">🔐</div>
                    <div>
                        <h3>Akses Akun PPDB</h3>
                        <p>Login aman untuk orang tua / calon siswa</p>
                    </div>
                </div>

                <div class="ac-step">
                    <div class="dot">1</div>
                    <div class="txt">
                        <strong>Belum punya akun?</strong>
                        <span>Buat akun baru menggunakan email aktif Anda untuk mulai mengisi formulir pendaftaran.</span>
                    </div>
                </div>

                <div class="ac-step">
                    <div class="dot">2</div>
                    <div class="txt">
                        <strong>Lupa kata sandi?</strong>
                        <span>Tenang, klik <em>"Lupa Password"</em> pada halaman login &mdash; tautan reset akan dikirim ke email Anda secara otomatis.</span>
                    </div>
                </div>

                <div class="ac-step">
                    <div class="dot">3</div>
                    <div class="txt">
                        <strong>Data Anda aman</strong>
                        <span>Kata sandi disimpan terenkripsi dan tidak dapat dilihat oleh siapapun, termasuk admin sekolah.</span>
                    </div>
                </div>

                <div class="ac-security">
                    <span style="font-size:16px;">🛡️</span>
                    <span><strong>Keamanan data terjamin.</strong> Semua informasi pendaftaran hanya digunakan untuk proses PPDB dan tidak dibagikan ke pihak ketiga.</span>
                </div>

                <div class="ac-actions">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-solid">Masuk ke Akun</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline">Buat Akun Baru</a>
                        @endif
                        @if (Route::has('password.request'))
                            <div class="ac-foot-link">
                                <a href="{{ route('password.request') }}" class="btn-link">Lupa kata sandi? Klik di sini</a>
                            </div>
                        @endif
                    @else
                        <a href="{{ url('/dashboard') }}" class="btn btn-solid">Lanjut ke Dashboard</a>
                    @endguest
                </div>
            </div>

        </div>
    </section>

    <!-- FEATURES -->
    <section class="features">
        <div class="features-grid">
            <div class="feature">
                <div class="icon red">📋</div>
                <div>
                    <h4>Formulir Online</h4>
                    <p>Isi data calon siswa dan orang tua/wali kapan saja, dari mana saja, tanpa perlu datang ke sekolah.</p>
                </div>
            </div>
            <div class="feature">
                <div class="icon blue">📁</div>
                <div>
                    <h4>Upload Berkas Mudah</h4>
                    <p>Unggah dokumen persyaratan langsung dari ponsel atau komputer dalam format digital.</p>
                </div>
            </div>
            <div class="feature">
                <div class="icon gold">🔍</div>
                <div>
                    <h4>Pantau Status Real-time</h4>
                    <p>Cek status verifikasi dan pengumuman hasil seleksi secara langsung melalui akun Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="site-footer">
        © 2026 PPDB SD Negeri 177047 Silangit. All rights reserved.
    </footer>

</body>
</html>