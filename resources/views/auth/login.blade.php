<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login PPDB - SD Negeri 177047 Silangit</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <style>
        :root{
            --red: #B71C1C;
            --red-deep: #7F0000;
            --gold: #F4B400;
            --ink: #1A1A2E;
            --ink-soft: #5C5C7A;
            --line: #ECECF4;
        }

        *,*::before,*::after{ box-sizing:border-box; margin:0; padding:0; }

        html{ -webkit-text-size-adjust:100%; text-size-adjust:100%; }

        body{
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--ink);
            min-height: 100vh;
            min-height: 100dvh;
            background:
                linear-gradient(135deg, rgba(127,0,0,0.78) 0%, rgba(183,28,28,0.65) 100%),
                url('/images/images.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display:flex; align-items:center; justify-content:center;
            padding: clamp(16px, 4vw, 30px) 16px;
        }

        .auth-wrap{
            width:100%; max-width: 420px;
            display:flex; flex-direction:column; align-items:center;
            margin: 0 auto;
        }

        .auth-brand{
            display:flex; align-items:center; justify-content:center; gap:12px;
            text-decoration:none; margin-bottom: 22px; text-align:left;
            width:100%;
        }
        .auth-brand img{
            width:56px; height:56px; border-radius:14px; object-fit:cover;
            border:2px solid rgba(255,255,255,0.4);
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            flex-shrink:0;
        }
        .auth-brand .ab-text{ display:flex; flex-direction:column; line-height:1.2; color:#fff; min-width:0; }
        .auth-brand .ab-text strong{
            font-family:'DM Serif Display', serif;
            font-size: clamp(17px, 4.5vw, 20px);
            overflow-wrap: break-word;
        }
        .auth-brand .ab-text span{
            font-size: clamp(10px, 2.5vw, 11px); font-weight:600; color: rgba(255,255,255,0.8);
            letter-spacing:1.2px; text-transform:uppercase;
        }

        .auth-card{
            width:100%; background:#fff; border-radius: 20px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.25);
            padding: clamp(24px, 6vw, 36px) clamp(20px, 5.5vw, 32px);
        }

        .auth-title{ text-align:center; margin-bottom: 26px; }
        .auth-title h2{
            font-family:'DM Serif Display', serif;
            color: var(--red); font-size: clamp(21px, 5.5vw, 26px); margin-bottom:4px;
        }
        .auth-title p{ color: var(--ink-soft); font-size: clamp(12px, 3vw, 13px); }

        .field{ margin-bottom: 18px; }
        .field label{
            display:block; font-size:13px; font-weight:600; color: var(--ink);
            margin-bottom:6px;
        }
        .field input[type="email"],
        .field input[type="password"],
        .field input[type="text"]{
            width:100%; border:1.5px solid var(--line); border-radius:10px;
            padding: 11px 14px;
            font-size:16px; /* >=16px mencegah auto-zoom di iOS Safari */
            font-family:'Plus Jakarta Sans',sans-serif;
            transition:.2s;
        }
        .field input:focus{
            outline:none; border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(183,28,28,0.08);
        }

        /* password with toggle eye */
        .pass-wrap{ position:relative; }
        .pass-wrap input{ padding-right: 44px !important; }
        .pass-toggle{
            position:absolute; right:12px; top:50%; transform:translateY(-50%);
            cursor:pointer; background:none; border:none; padding:4px;
            color: var(--ink-soft); display:flex; align-items:center;
            min-width:32px; min-height:32px; justify-content:center;
        }
        .pass-toggle svg{ width:18px; height:18px; }

        .field-pass-row{ display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap; margin-bottom:6px; }
        .field-pass-row label{ margin-bottom:0; }
        .forgot-link{ font-size:12.5px; font-weight:600; color: var(--red); text-decoration:none; white-space:nowrap; }
        .forgot-link:hover{ text-decoration:underline; }

        .remember-row{
            display:flex; align-items:center; gap:8px;
            margin-bottom: 22px; font-size:13px; color: var(--ink-soft);
        }
        .remember-row input{ width:16px; height:16px; accent-color: var(--red); flex-shrink:0; }

        .btn-submit{
            width:100%; background: var(--red); color:#fff; border:none;
            border-radius: 30px; padding: 13px; font-size:14px; font-weight:700;
            cursor:pointer; transition:.25s; letter-spacing:.3px;
            display:flex; align-items:center; justify-content:center; gap:8px;
            min-height:48px; /* target sentuh nyaman di mobile */
        }
        .btn-submit:hover{ background: var(--red-deep); }
        .btn-submit:disabled{ opacity:.7; cursor:not-allowed; }

        .spinner{
            width:16px; height:16px; border:2.5px solid rgba(255,255,255,0.4);
            border-top-color:#fff; border-radius:50%;
            animation: spin .7s linear infinite; display:none;
        }
        .btn-submit.loading .spinner{ display:inline-block; }
        @keyframes spin{ to{ transform: rotate(360deg); } }

        .switch-link{
            text-align:center; margin-top: 20px; font-size:13px; color: var(--ink-soft);
        }
        .switch-link a{ color: var(--red); font-weight:700; text-decoration:none; }
        .switch-link a:hover{ text-decoration:underline; }

        .error-msg{
            color: #B71C1C; font-size:12px; margin-top:5px; font-weight:500;
        }

        .status-msg{
            background: #e9f7ef; border:1px solid #9ae6b4; color:#276749;
            border-radius: 10px; padding: 10px 14px; font-size:12.5px;
            margin-bottom: 18px; font-weight:600; text-align:center;
        }

        .alert-error-box{
            background: #FDECEA; border:1px solid #F5C2BE; color:#B71C1C;
            border-radius: 10px; padding: 12px 14px; font-size:12.5px;
            margin-bottom: 18px; font-weight:500; line-height:1.6;
        }

        .auth-foot{
            text-align:center; margin-top:20px; font-size:12px;
            color: rgba(255,255,255,0.85);
        }
        .auth-foot a{ color:#fff; font-weight:600; text-decoration:underline; }

        /* ===== Breakpoint: Tablet ke bawah ===== */
        @media (max-width: 768px){
            body{ background-attachment: scroll; } /* fixed background bisa berat/glitch di mobile */
        }

        /* ===== Breakpoint: Mobile ===== */
        @media (max-width: 420px){
            .auth-card{ border-radius:16px; }
            .auth-brand{ margin-bottom:18px; }
            .auth-brand img{ width:46px; height:46px; }
            .field-pass-row{ justify-content:flex-start; }
            .forgot-link{ margin-left:auto; }
        }

        /* ===== Breakpoint: Mobile sangat kecil ===== */
        @media (max-width: 340px){
            .auth-card{ padding: 20px 16px; }
            .btn-submit{ font-size:13px; }
        }

        /* ===== Landscape mobile pendek: pastikan tidak terpotong ===== */
        @media (max-height: 480px) and (orientation: landscape){
            body{ align-items:flex-start; padding-top:20px; padding-bottom:20px; }
            .auth-brand{ margin-bottom:14px; }
            .auth-title{ margin-bottom:16px; }
            .field{ margin-bottom:12px; }
        }

        /* ===== Layar lebar (desktop besar): batasi agar tidak terlalu lebar/kosong ===== */
        @media (min-width: 1600px){
            .auth-wrap{ max-width: 460px; }
        }

        /* Aksesibilitas: hormati preferensi reduce motion */
        @media (prefers-reduced-motion: reduce){
            .spinner{ animation-duration: 1.4s; }
            .field input{ transition:none; }
        }
    </style>
</head>
<body>

    <div class="auth-wrap">

        <a href="/" class="auth-brand">
            <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047" onerror="this.style.display='none'">
            <div class="ab-text">
                <strong>PPDB SDN 177047</strong>
                <span>Silangit &middot; 2026/2027</span>
            </div>
        </a>

        <div class="auth-card">

            <div class="auth-title">
                <h2>Masuk ke Akun</h2>
                <p>Login untuk mengakses sistem PPDB Online</p>
            </div>

            @if (session('status'))
                <div class="status-msg">{{ session('status') }}</div>
            @endif

            @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                <div class="alert-error-box">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Email -->
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="field">
                    <div class="field-pass-row">
                        <label for="password">Password</label>
                        @if (Route::has('password.request'))
                            <a class="forgot-link" href="{{ route('password.request') }}">Lupa Password?</a>
                        @endif
                    </div>
                    <div class="pass-wrap">
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                        <button type="button" class="pass-toggle" data-target="password" aria-label="Tampilkan password">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-7 0-11-7-11-7a18.5 18.5 0 0 1 4.22-5.06M9.9 4.24A9.12 9.12 0 0 1 12 5c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember -->
                <label class="remember-row">
                    <input type="checkbox" name="remember">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="btn-submit" id="submitBtn">
                    <span class="spinner"></span>
                    <span class="btn-text">Masuk</span>
                </button>

                <div class="switch-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
                </div>

            </form>

        </div>

        <div class="auth-foot">
            <a href="/">&larr; Kembali ke Beranda</a>
        </div>

    </div>

    <script>
        // Toggle show/hide password
        document.querySelectorAll('.pass-toggle').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.dataset.target);
                const eye = btn.querySelector('.icon-eye');
                const eyeOff = btn.querySelector('.icon-eye-off');
                if (target.type === 'password') {
                    target.type = 'text';
                    eye.style.display = 'none';
                    eyeOff.style.display = 'block';
                } else {
                    target.type = 'password';
                    eye.style.display = 'block';
                    eyeOff.style.display = 'none';
                }
            });
        });

        // Loading state on submit
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        form.addEventListener('submit', () => {
            if (form.checkValidity()) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.querySelector('.btn-text').textContent = 'Memproses...';
            }
        });
    </script>

</body>
</html>