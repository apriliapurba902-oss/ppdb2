<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB SD Negeri 177047 Silangit</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <style>
        :root{
            --red: #B71C1C;
            --red-deep: #7F0000;
            --gold: #F4B400;
            --blue: #1565C0;
            --blue-soft: #E3F2FD;
            --cream: #FFF8EC;
            --ink: #1A1A2E;
            --ink-soft: #5C5C7A;
            --bg-soft: #F7F7FB;
        }

        *{ box-sizing: border-box; }

        body{
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
            color: var(--ink);
            background: #fff;
        }

        h1,h2,h3,h4{ font-family: 'DM Serif Display', serif; }

        /* NAVBAR */
        .navbar{
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 16px rgba(28,28,46,0.06);
            transition: all .3s;
        }

        .navbar-brand{
            font-family: 'DM Serif Display', serif;
            font-weight: 700;
            color: var(--red);
            font-size: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand img{
            width: 42px;
            height: 42px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid rgba(183,28,28,0.12);
            flex-shrink: 0;
        }

        .navbar-brand .brand-text{
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .navbar-brand small{
            font-family: 'Poppins', sans-serif;
            font-size: 10.5px;
            font-weight: 600;
            color: var(--ink-soft);
            letter-spacing: 1.5px;
        }

        .nav-link{
            color: var(--ink);
            font-weight: 500;
            margin-right: 6px;
            position: relative;
            transition: .25s;
        }

        .nav-link:hover{ color: var(--red); }

        .nav-link::after{
            content:'';
            position:absolute;
            left:0; bottom:-2px;
            width:0; height:2px;
            background: var(--red);
            transition: width .25s;
        }
        .nav-link:hover::after{ width: 100%; }

        .btn-outline-merah{
            border: 1.5px solid var(--red);
            color: var(--red);
            border-radius: 30px;
            padding: 8px 22px;
            font-weight: 600;
            transition: .25s;
        }
        .btn-outline-merah:hover{
            background: var(--red);
            color: #fff;
        }

        .btn-merah-solid{
            background: var(--red);
            color: #fff;
            border-radius: 30px;
            padding: 8px 22px;
            font-weight: 600;
            transition: .25s;
            border: 1.5px solid var(--red);
        }
        .btn-merah-solid:hover{
            background: var(--red-deep);
            color: #fff;
        }

        /* HERO */
        .hero{
            height: 100vh;
            min-height: 640px;
            background:
                linear-gradient(135deg, rgba(127,0,0,0.78) 0%, rgba(183,28,28,0.65) 100%),
                url('/images/images.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero .badge-ta{
            display:inline-block;
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 30px;
            padding: 6px 20px;
            font-size: 13px;
            letter-spacing: 1px;
            margin-bottom: 18px;
            font-weight: 500;
        }

        .hero h1{
            font-size: 64px;
            font-weight: 700;
            margin-bottom: 6px;
            letter-spacing: 1px;
        }

        .hero h2{
            font-size: 26px;
            font-weight: 400;
            margin-bottom: 14px;
            color: rgba(255,255,255,0.92);
        }

        .hero p{
            font-size: 16px;
            color: rgba(255,255,255,0.8);
            margin-bottom: 28px;
            font-family: 'Poppins', sans-serif;
        }

        .btn-merah{
            background: var(--gold);
            color: var(--ink);
            border-radius: 30px;
            padding: 14px 40px;
            transition: .3s;
            font-weight: 600;
            border: none;
            letter-spacing: .5px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        .btn-merah:hover{
            background: #fff;
            color: var(--red);
            transform: translateY(-3px);
        }

        .hero-wave{
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 60px;
            line-height: 0;
        }
        .hero-wave svg{ width:100%; height:100%; display:block; }

        /* SECTION */
        section{
            padding: 90px 0;
        }

        .bg-cream{ background: var(--cream); }
        .bg-blue-soft{ background: var(--blue-soft); }
        .bg-soft{ background: var(--bg-soft); }

        .section-eyebrow{
            display: block;
            color: var(--red);
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .section-title{
            color: var(--ink);
            font-weight: 700;
            margin-bottom: 14px;
            font-size: 36px;
        }

        .section-title span{ color: var(--red); }

        .section-sub{
            color: var(--ink-soft);
            max-width: 640px;
            margin: 0 auto 10px;
            font-size: 15px;
            line-height: 1.8;
        }

        /* CARD */
        .card{
            border: none;
            border-radius: 18px;
            box-shadow: 0 6px 24px rgba(28,28,46,0.06);
            transition: .35s;
            height: 100%;
            background: #fff;
        }

        .card:hover{
            transform: translateY(-8px);
            box-shadow: 0 14px 32px rgba(183,28,28,0.12);
        }

        .icon-box{
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex; align-items:center; justify-content:center;
            font-size: 26px;
            margin: 0 auto 16px;
        }
        .icon-box.red{ background: rgba(183,28,28,0.08); }
        .icon-box.blue{ background: var(--blue-soft); }
        .icon-box.gold{ background: rgba(244,180,0,0.15); }

        .card h5{
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .card p{
            color: var(--ink-soft);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        /* SYARAT/ALUR */
        .alur-box{
            background: #fff;
            padding: 32px;
            border-radius: 18px;
            height: 100%;
            border: 1px solid #ECECF4;
        }

        .alur-box h4{
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            color: var(--red);
            font-size: 17px;
            display:flex; align-items:center; gap:10px;
        }

        .alur-box ul, .alur-box ol{
            margin: 18px 0 0;
            padding-left: 0;
            list-style: none;
        }

        .alur-box ul li, .alur-box ol li{
            display:flex; gap:12px; align-items:flex-start;
            padding: 9px 0;
            font-size: 14px;
            color: var(--ink);
            border-bottom: 1px solid #ECECF4;
        }
        .alur-box ul li:last-child, .alur-box ol li:last-child{ border-bottom: none; }

        .alur-box ul li::before{
            content:'✓';
            color: var(--red);
            font-weight: 700;
            flex-shrink:0;
        }

        .alur-box ol{ counter-reset: step; }
        .alur-box ol li::before{
            counter-increment: step;
            content: counter(step);
            background: var(--blue);
            color:#fff;
            width: 22px; height:22px;
            border-radius:50%;
            font-size:11px; font-weight:700;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0;
        }

        /* GALERI */
        .gallery img{
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 16px;
            transition: .35s;
            box-shadow: 0 6px 20px rgba(28,28,46,0.08);
        }

        .gallery img:hover{
            transform: scale(1.03);
        }

        iframe{
            border-radius: 16px;
            border: none;
            box-shadow: 0 6px 24px rgba(28,28,46,0.08);
        }

        .video-wrap{
            position: relative;
            width: 100%;
            max-width: 720px;
            margin: 0 auto;
            aspect-ratio: 16/9;
        }
        .video-wrap iframe{
            width:100%; height:100%;
        }

        /* FOOTER */
        footer{
            background: var(--ink);
            color: rgba(255,255,255,0.7);
            padding: 40px 0 24px;
        }

        footer h5{
            color: #fff;
            font-family:'DM Serif Display', serif;
            margin-bottom: 10px;
        }

        footer a{
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            transition: .2s;
        }
        footer a:hover{ color: var(--gold); }

        footer .footer-bottom{
            border-top: 1px solid rgba(255,255,255,0.08);
            margin-top: 24px;
            padding-top: 18px;
            font-size: 13px;
            text-align:center;
            color: rgba(255,255,255,0.45);
        }

        @media (max-width: 768px){
            .hero h1{ font-size: 42px; }
            .hero h2{ font-size: 19px; }
            .section-title{ font-size: 26px; }
            section{ padding: 64px 0; }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">

        <a class="navbar-brand" href="#">
            <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047"
                 onerror="this.style.display='none'">
            <span class="brand-text">
                PPDB SD
                <small>177047 SILANGIT</small>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">

                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#keunggulan">Keunggulan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#syarat">Syarat</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#galeri">Galeri</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#lokasi">Lokasi</a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a href="/login" class="btn-outline-merah">
                        Login
                    </a>
                </li>

                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a href="/register" class="btn-merah-solid">
                        Daftar
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">

    <div data-aos="fade-up">

        <span class="badge-ta">📅 PENDAFTARAN TAHUN AJARAN 2026/2027 DIBUKA</span>

        <h1>PPDB ONLINE</h1>
        <h2>SD Negeri 177047 Silangit</h2>

        <p>Wujudkan masa depan cerah anak Anda bersama kami.<br>Proses pendaftaran mudah, cepat, dan transparan.</p>

        <a href="/register" class="btn-merah">
            Daftar Sekarang →
        </a>

    </div>

    <!-- Wave decoration -->
    <div class="hero-wave">
        <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path fill="#FFF8EC" d="M0,32L120,42.7C240,53,480,53,720,42.7C960,32,1200,11,1440,5.3L1440,60L0,60Z"></path>
        </svg>
    </div>

</section>

<!-- TENTANG -->
<section id="tentang" class="bg-cream">
  <div class="container text-center">

    <span class="section-eyebrow" data-aos="fade-up">Profil Sekolah</span>
    <h2 class="section-title" data-aos="fade-up">
        Tentang <span>Sekolah Kami</span>
    </h2>

    <p class="section-sub" data-aos="fade-up">
        SD Negeri 177047 Silangit merupakan sekolah dasar yang berkomitmen
        dalam memberikan pendidikan berkualitas dengan lingkungan belajar
        yang nyaman, aman, dan mendukung perkembangan peserta didik secara optimal.
    </p>

  </div>
</section>

<!-- KEUNGGULAN -->
<section id="keunggulan">
  <div class="container text-center">

    <span class="section-eyebrow" data-aos="fade-up">Mengapa Memilih Kami</span>
    <h2 class="section-title" data-aos="fade-up">
        Keunggulan <span>Sekolah</span>
    </h2>
    <p class="section-sub mb-5" data-aos="fade-up">
        Kami berkomitmen menghadirkan pengalaman belajar terbaik untuk setiap siswa.
    </p>

    <div class="row g-4">

        <div class="col-md-4" data-aos="zoom-in">
            <div class="card p-4 text-center">
                <div class="icon-box red">📚</div>
                <h5>Kurikulum Modern</h5>
                <p>Pembelajaran mengikuti perkembangan pendidikan terbaru sesuai standar nasional.</p>
            </div>
        </div>

        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="card p-4 text-center">
                <div class="icon-box blue">🏫</div>
                <h5>Fasilitas Lengkap</h5>
                <p>Ruang belajar nyaman dan lingkungan sekolah yang bersih, aman, dan mendukung.</p>
            </div>
        </div>

        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="card p-4 text-center">
                <div class="icon-box gold">👩‍🏫</div>
                <h5>Guru Profesional</h5>
                <p>Didukung tenaga pengajar yang berpengalaman, kompeten, dan berdedikasi tinggi.</p>
            </div>
        </div>

    </div>

  </div>
</section>

<!-- SYARAT -->
<section id="syarat" class="bg-blue-soft">
  <div class="container">

    <div class="text-center mb-5">
        <span class="section-eyebrow" data-aos="fade-up">Informasi Pendaftaran</span>
        <h2 class="section-title" data-aos="fade-up">
            Syarat & <span>Alur Pendaftaran</span>
        </h2>
    </div>

    <div class="row g-4">

        <!-- SYARAT -->
        <div class="col-md-6" data-aos="fade-right">

            <div class="alur-box">

                <h4>📄 Syarat Pendaftaran</h4>

                <ul>
                    <li>Fotokopi Kartu Keluarga</li>
                    <li>Fotokopi Akta Kelahiran</li>
                    <li>Pas Foto 3x4</li>
                    <li>Ijazah TK</li>
                    <li>Mengisi formulir pendaftaran online</li>
                </ul>

            </div>

        </div>

        <!-- ALUR -->
        <div class="col-md-6" data-aos="fade-left">

            <div class="alur-box">

                <h4>🧭 Alur Pendaftaran</h4>

                <ol>
                    <li>Membuat akun pendaftaran</li>
                    <li>Login ke sistem PPDB</li>
                    <li>Mengisi formulir pendaftaran</li>
                    <li>Mengunggah dokumen persyaratan</li>
                    <li>Menunggu verifikasi admin</li>
                    <li>Melihat pengumuman hasil seleksi</li>
                </ol>

            </div>

        </div>

    </div>

  </div>
</section>

<!-- GALERI -->
<section id="galeri">
  <div class="container">

    <div class="text-center mb-5">
        <span class="section-eyebrow" data-aos="fade-up">Dokumentasi</span>
        <h2 class="section-title" data-aos="fade-up">
            Galeri <span>Sekolah</span>
        </h2>
    </div>

    <div class="row gallery g-4">

        <div class="col-md-4" data-aos="zoom-in">
            <img src="{{ asset('images/galerisekolah1.jpeg') }}" alt="Galeri Sekolah 1">
        </div>

        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <img src="{{ asset('images/galerisekolah2.jpeg') }}" alt="Galeri Sekolah 2">
        </div>

        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <img src="{{ asset('images/galerisekolah3.jpeg') }}" alt="Galeri Sekolah 3">
        </div>

    </div>

  </div>
</section>

<!-- VIDEO -->
<section class="bg-cream" data-aos="fade-up">
  <div class="container text-center">

    <span class="section-eyebrow">Video Profil</span>
    <h2 class="section-title mb-4">
        Mengenal <span>Sekolah Kami</span>
    </h2>

    <div class="video-wrap">
        <iframe
            src="https://www.youtube.com/embed/H0btEBOX9mE"
            allowfullscreen>
        </iframe>
    </div>

  </div>
</section>

<!-- MAPS -->
<section id="lokasi" data-aos="fade-up">
  <div class="container text-center">

    <span class="section-eyebrow">Temukan Kami</span>
    <h2 class="section-title mb-4">
        Lokasi <span>Sekolah</span>
    </h2>

    <iframe
        src="https://www.google.com/maps?q=Silangit&output=embed"
        width="100%"
        height="320"
        loading="lazy">
    </iframe>

  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row gy-4">
        <div class="col-md-5">
            <div class="d-flex align-items-center gap-2 mb-2">
                <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047"
                     style="width:38px;height:38px;border-radius:8px;object-fit:cover;"
                     onerror="this.style.display='none'">
                <h5 class="mb-0">SDN 177047 Silangit</h5>
            </div>
            <p style="font-size:14px; line-height:1.8;">
                Sistem Penerimaan Peserta Didik Baru (PPDB) Online —
                memberikan kemudahan pendaftaran bagi calon siswa baru
                tahun ajaran 2026/2027.
            </p>
        </div>
        <div class="col-md-3">
            <h5 style="font-size:16px;">Menu</h5>
            <ul class="list-unstyled" style="font-size:14px;">
                <li class="mb-2"><a href="#tentang">Tentang</a></li>
                <li class="mb-2"><a href="#syarat">Syarat & Alur</a></li>
                <li class="mb-2"><a href="#galeri">Galeri</a></li>
                <li class="mb-2"><a href="#lokasi">Lokasi</a></li>
            </ul>
        </div>
        <div class="col-md-4">
            <h5 style="font-size:16px;">Kontak</h5>
            <p style="font-size:14px; line-height:1.8;">
                📍 Silangit, Kab. Tapanuli Utara, Sumatera Utara<br>
                ✉️ sdn177047silangit@gmail.com
            </p>
        </div>
    </div>
    <div class="footer-bottom">
        © 2026 PPDB SD Negeri 177047 Silangit. All rights reserved.
    </div>
  </div>
</footer>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 800,
        once: true
    });
</script>

</body>
</html>