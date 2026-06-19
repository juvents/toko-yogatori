<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin · Yoga Tori</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            /* ── Dark Navy palette (sesuai sidebar) ── */
            --b1: #E8EAF6;   /* lightest tint   */
            --b2: #3949AB;   /* accent blue     */
            --b3: #1E2A5E;   /* mid navy        */
            --b4: #111827;   /* darkest navy    */
            --nav: #1A1F3A;  /* sidebar color   */

            /* ── Neutrals ── */
            --white:   #FFFFFF;
            --off:     #F8F9FF;
            --border:  #C5CAE9;
            --muted:   #9E9488;
            --dark:    #1C1810;

            --bg-image: url("{{ asset('images/fotologin.jpg') }}");
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            position: relative;
            overflow: hidden;
        }

        /* ─── BACKGROUND ─── */
        .bg {
            position: fixed; inset: 0; z-index: 0;
            background-image: var(--bg-image);
            background-size: cover;
            background-position: center;
        }
        .bg::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.4), rgba(0,0,0,0.75));
        }
        .bg-grain {
            position: fixed; inset: 0; z-index: 1;
            opacity: 0.018;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            background-size: 160px;
            pointer-events: none;
        }

        /* ─── CARD WRAPPER ─── */
        .wrap {
            position: relative; z-index: 10;
            width: 100%; max-width: 320px;
            animation: rise .7s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes rise {
            from { opacity:0; transform:translateY(20px) scale(.98); }
            to   { opacity:1; transform:translateY(0)    scale(1);   }
        }

        /* ─── CARD ─── */
        .card {
            background: var(--white);
            border-radius: 35px;
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(26,31,58,.18),
                0 1px 0  rgba(232,234,246,.60),
                0 20px 50px rgba(0,0,0,.28),
                0  4px 12px rgba(0,0,0,.12);
        }

        /* ─── TOP NAVY LINE ─── */
        .navy-bar {
            height: 3px;
            background: linear-gradient(90deg,
                transparent 0%,
                var(--b1)   20%,
                var(--b2)   40%,
                var(--nav)  50%,
                var(--b2)   60%,
                var(--b1)   80%,
                transparent 100%
            );
        }

        /* ─── BRAND SECTION ─── */
        .brand {
            padding: 1.5rem 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0;
            border-bottom: 1px solid var(--border);
        }

        .logo-wrap {
            position: relative;
            margin-bottom: 1.1rem;
        }
        .logo-wrap::before {
            content: '';
            position: absolute;
            inset: -5px;
            border-radius: 19px;
            background: linear-gradient(135deg, var(--b1), var(--b2), var(--nav), var(--b2), var(--b1));
            opacity: 0;
            animation: ringPulse 3s ease-in-out infinite;
        }
        @keyframes ringPulse {
            0%,100% { opacity:0;    transform:scale(1);    }
            50%     { opacity:0.45; transform:scale(1.04); }
        }
        .logo-box {
            position: relative; z-index: 1;
            width: 68px; height: 68px;
            border-radius: 15px;
            background: var(--white);
            border: 1.5px solid var(--nav);
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
            font-size: 1.6rem;
            box-shadow: 0 2px 12px rgba(26,31,58,.22), 0 1px 3px rgba(0,0,0,.08);
        }
        .logo-box img { width:100%; height:100%; object-fit:cover; }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.55rem; font-weight: 500;
            color: var(--dark);
            letter-spacing: .02em; line-height: 1.1;
            margin-bottom: .25rem;
        }
        .brand-rule {
            width: 32px; height: 1.5px;
            background: linear-gradient(90deg, transparent, var(--nav), transparent);
            margin: .5rem auto;
        }
        .brand-tag {
            font-size: .62rem; font-weight: 500;
            letter-spacing: .18em; text-transform: uppercase;
            color: var(--nav);
        }

        /* ─── FORM SECTION ─── */
        .form-section { padding: 1.25rem 1.5rem 1.5rem; }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.15rem; font-weight: 400;
            color: var(--dark);
            margin-bottom: .3rem;
        }
        .form-hint {
            font-size: .72rem; font-weight: 300;
            color: var(--muted);
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .alert {
            display: flex; align-items: center; gap: .5rem;
            padding: .55rem .8rem;
            border-radius: 9px;
            font-size: .75rem;
            margin-bottom: 1rem;
        }
        .alert-err { background:#FEF2F2; color:#991B1B; border-left:2.5px solid #EF4444; }
        .alert-ok  { background:#F0FDF4; color:#166534; border-left:2.5px solid #22C55E; }

        .field { margin-bottom: 1rem; }
        .field-label {
            display: block;
            font-size: .67rem; font-weight: 500;
            letter-spacing: .1em; text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .38rem;
        }
        .field-inner { position: relative; }
        .field-ico {
            position: absolute; left: .9rem; top: 50%;
            transform: translateY(-50%);
            color: var(--nav); font-size: .82rem;
            pointer-events: none;
        }
        .field-input {
            width: 100%;
            height: 42px;
            padding: 0 .9rem 0 2.35rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: .835rem; font-weight: 300;
            color: var(--dark);
            background: var(--off);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .field-input:focus {
            border-color: var(--nav);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,31,58,.10);
        }
        .field-input.err { border-color: #EF4444; }
        .field-input::placeholder { color: #CAC4B8; font-weight:300; }
        .field-err-msg { font-size:.7rem; color:#EF4444; margin-top:.28rem; }

        .pw-toggle {
            position: absolute; right: .75rem; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--muted); font-size: .82rem; padding: .2rem;
            transition: color .2s;
        }
        .pw-toggle:hover { color: var(--nav); }

        .sep {
            height: 1px;
            background: var(--border);
            margin: 1.25rem 0 1.35rem;
        }

        /* Submit */
        .btn-submit {
            width: 100%; height: 44px;
            background: linear-gradient(135deg, var(--b3) 0%, var(--nav) 55%, var(--b4) 100%);
            border: none; border-radius: 50px;
            color: #fff;
            font-family: 'Inter', sans-serif;
            font-size: .845rem; font-weight: 500;
            letter-spacing: .06em;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            transition: all .3s cubic-bezier(.34,1.56,.64,1);
            box-shadow: 0 3px 12px rgba(26,31,58,.35), 0 1px 0 rgba(255,255,255,.10) inset;
            position: relative; overflow: hidden;
        }
        .btn-submit::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,.12), transparent 55%);
            opacity: 0; transition: opacity .25s;
            border-radius: inherit;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(26,31,58,.45);
        }
        .btn-submit:hover::before { opacity:1; }
        .btn-submit:active { transform:translateY(0) scale(.985); }

        /* ─── BELOW CARD ─── */
        .below {
            text-align: center;
            margin-top: 1.1rem;
        }
        .back-link {
            display: inline-flex; align-items: center; gap: .32rem;
            color: rgba(255,255,255,.55);
            text-decoration: none;
            font-size: .72rem; font-weight: 400; letter-spacing: .04em;
            padding: .32rem .8rem;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,.16);
            background: rgba(0,0,0,.12);
            backdrop-filter: blur(6px);
            transition: all .2s;
        }
        .back-link:hover { color:#fff; border-color:rgba(57,73,171,.55); background:rgba(0,0,0,.22); }
        .copy {
            margin-top: .7rem;
            font-size: .6rem; color: rgba(255,255,255,.22);
            letter-spacing: .12em; text-transform: uppercase;
        }

        @media (max-width:380px) {
            .wrap         { max-width:100%; }
            .brand        { padding: 1.6rem 1.5rem 1.2rem; }
            .form-section { padding: 1.3rem 1.5rem 1.6rem; }
        }
    </style>
</head>
<body>

    <div class="bg"></div>
    <div class="bg-grain"></div>

    <div class="wrap">
        <div class="card">

            <div class="navy-bar"></div>

            <div class="brand">
                <div class="logo-wrap">
                    <div class="logo-box">
                        @if(file_exists(public_path('images/yoga-tori-logo.png')))
                            <img src="{{ asset('images/yoga-tori-logo.png') }}" alt="Yoga Tori">
                        @elseif(file_exists(public_path('images/logo.jpg')))
                            <img src="{{ asset('images/logo.jpg') }}" alt="Yoga Tori">
                        @else
                            🎂
                        @endif
                    </div>
                </div>
                <div class="brand-name">Yoga Tori</div>
                <div class="brand-rule"></div>
                <div class="brand-tag"><i class="bi bi-shield-check" style="margin-right:.3rem;"></i>Admin Panel</div>
            </div>

            <div class="form-section">

                <div class="form-title">Masuk ke Dashboard</div>
                <div class="form-hint">Masukkan kredensial Anda untuk melanjutkan</div>

                @if(session('error'))
                    <div class="alert alert-err">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-ok">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.login.post') }}" method="POST">
                    @csrf

                    <div class="field">
                        <label for="email" class="field-label">Email</label>
                        <div class="field-inner">
                            <i class="bi bi-envelope field-ico"></i>
                            <input type="email" id="email" name="email"
                                class="field-input @error('email') err @enderror"
                                value="{{ old('email') }}"
                                placeholder="yogatori@gmail.com"
                                autofocus required>
                        </div>
                        @error('email')
                            <div class="field-err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password" class="field-label">Password</label>
                        <div class="field-inner">
                            <i class="bi bi-lock field-ico"></i>
                            <input type="password" id="password" name="password"
                                class="field-input @error('password') err @enderror"
                                placeholder="••••••••"
                                style="padding-right:2.4rem;"
                                required>
                            <button type="button" class="pw-toggle" onclick="togglePw()" title="Tampilkan/sembunyikan">
                                <i class="bi bi-eye" id="eye-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-err-msg">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="sep"></div>

                    <button type="submit" class="btn-submit">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk Sekarang
                    </button>

                </form>
            </div>

        </div>

        <div class="below">
            <a href="{{ route('home') }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali ke Website
            </a>
            <div class="copy">© Yoga Tori · Secured Admin Access</div>
        </div>
    </div>

    <script>
        function togglePw() {
            const i = document.getElementById('password');
            const e = document.getElementById('eye-icon');
            if (i.type === 'password') { i.type = 'text';     e.className = 'bi bi-eye-slash'; }
            else                       { i.type = 'password'; e.className = 'bi bi-eye';       }
        }
    </script>
</body>
</html>