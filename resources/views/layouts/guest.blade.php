<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PPDB SDN 177047 Silangit') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Serif+Display&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root{
                --red: #B71C1C;
                --red-deep: #7F0000;
                --gold: #F4B400;
                --ink: #1A1A2E;
                --ink-soft: #5C5C7A;
                --line: #ECECF4;
            }

            *,*::before,*::after{ box-sizing:border-box; }

            body{
                font-family: 'Plus Jakarta Sans', sans-serif;
                color: var(--ink);
                min-height: 100vh;
                background:
                    radial-gradient(circle at 15% 20%, rgba(244,180,0,0.10) 0%, transparent 45%),
                    radial-gradient(circle at 85% 80%, rgba(183,28,28,0.08) 0%, transparent 45%),
                    #F7F7FB;
                display:flex; align-items:center; justify-content:center;
                padding: 32px 16px;
            }

            .guest-wrap{
                width:100%; max-width: 440px;
                display:flex; flex-direction:column; align-items:center;
            }

            .guest-brand{
                display:flex; align-items:center; gap:12px;
                text-decoration:none; margin-bottom: 26px;
            }
            .guest-brand img{
                width:56px; height:56px; border-radius:14px; object-fit:cover;
                border:2px solid rgba(183,28,28,0.15);
                box-shadow: 0 6px 18px rgba(183,28,28,0.12);
            }
            .guest-brand .gb-text{ display:flex; flex-direction:column; line-height:1.2; }
            .guest-brand .gb-text strong{
                font-family:'DM Serif Display', serif; color: var(--red); font-size:20px;
            }
            .guest-brand .gb-text span{
                font-size:11px; font-weight:600; color: var(--ink-soft);
                letter-spacing:1.5px; text-transform:uppercase;
            }

            .guest-card{
                width:100%;
                background:#fff;
                border-radius: 20px;
                box-shadow: 0 12px 48px rgba(28,28,46,0.08);
                border: 1px solid var(--line);
                padding: 32px 28px;
            }

            .guest-footer{
                margin-top: 22px; text-align:center;
                font-size: 12px; color: var(--ink-soft);
            }
            .guest-footer a{ color: var(--red); text-decoration:none; font-weight:600; }
            .guest-footer a:hover{ text-decoration:underline; }

            /* Override default Breeze styles agar selaras tema merah */
            .guest-card label{
                font-size: 13px; font-weight:600; color: var(--ink);
            }
            .guest-card input[type="text"],
            .guest-card input[type="email"],
            .guest-card input[type="password"],
            .guest-card input[type="number"]{
                width:100%; border:1.5px solid var(--line); border-radius:10px;
                padding:10px 14px; font-size:14px; font-family:'Plus Jakarta Sans',sans-serif;
                transition:.2s; margin-top:4px;
            }
            .guest-card input:focus{
                outline:none; border-color: var(--red);
                box-shadow: 0 0 0 3px rgba(183,28,28,0.08);
            }
            .guest-card button[type="submit"],
            .guest-card .btn-primary{
                background: var(--red); color:#fff; border:none;
                border-radius: 30px; padding: 10px 26px;
                font-weight:700; font-size:13.5px; cursor:pointer;
                transition:.25s;
            }
            .guest-card button[type="submit"]:hover,
            .guest-card .btn-primary:hover{ background: var(--red-deep); }

            .guest-card a{ color: var(--red); }
            .guest-card a:hover{ color: var(--red-deep); }
        </style>
    </head>
    <body>
        <div class="guest-wrap">

            <a href="/" class="guest-brand">
                <img src="{{ asset('images/logo_sd.jpg') }}" alt="Logo SDN 177047" onerror="this.style.display='none'">
                <div class="gb-text">
                    <strong>PPDB SDN 177047</strong>
                    <span>Silangit &middot; 2026/2027</span>
                </div>
            </a>

            <div class="guest-card">
                {{ $slot }}
            </div>

            <div class="guest-footer">
                &copy; {{ date('Y') }} SD Negeri 177047 Silangit &middot;
                <a href="/">Kembali ke Beranda</a>
            </div>

        </div>
    </body>
</html>