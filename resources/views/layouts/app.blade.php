<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Yoga Tori - Kue Homemade Berkualitas dengan Sistem Pre-Order">
    <title>@yield('title', 'Yoga Tori') - Kue Homemade</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --midnight:       #07090E;
            --navy:           #0C1018;
            --navy-card:      #101520;
            --navy-surface:   #14192A;
            --navy-lift:      #1A2035;

            /* Accent utama — Teal-Cyan elektrik */
            --indigo:         #0F9E8E;
            --indigo-bright:  #2DD4C4;
            --indigo-soft:    rgba(15,158,142,0.18);
            --indigo-border:  rgba(15,158,142,0.22);
            --indigo-border-s:rgba(15,158,142,0.45);

            /* Warm Coral accent */
            --amber:          #F06A50;
            --amber-light:    #FFAA92;
            --amber-soft:     rgba(240,106,80,0.15);

            /* Soft Gold accent */
            --violet:         #E8B94F;
            --violet-soft:    rgba(232,185,79,0.12);

            /* Text */
            --text-white:     #EEF4F4;
            --text-mid:       #7BA8A4;
            --text-dim:       #3D6260;

            /* Radius */
            --r-sm:   12px;
            --r-md:   18px;
            --r-lg:   24px;
            --r-xl:   32px;
            --r-pill: 999px;

            /* legacy aliases */
            --primary:        #0F9E8E;
            --primary-dark:   #0B7A6D;
            --primary-light:  #14192A;
            --secondary:      #14192A;
            --accent:         #E8B94F;
            --surface:        #07090E;
            --surface-strong: #101520;
            --surface-muted:  #14192A;
            --white:          #FFFFFF;
            --text-dark:      #EEF4F4;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--midnight);
            color: var(--text-white);
        }

        h1, h2, h3, .font-serif { font-family: 'Playfair Display', serif; }

        /* ══ NAVBAR ══ */
        .navbar {
            position: fixed !important;
            top: 0; left: 0; right: 0;
            z-index: 1050;
            transition: background 0.35s, box-shadow 0.35s, border-color 0.35s;
        }

        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; font-weight: 700;
            letter-spacing: 0.02em;
            transition: color 0.3s;
        }

        .nav-link {
            font-weight: 500; font-size: 0.88rem;
            letter-spacing: 0.04em;
            padding: 0.5rem 1rem !important;
            border-radius: var(--r-pill);
            transition: all 0.25s;
            text-transform: uppercase;
        }

        .btn-nav-cta {
            border-radius: var(--r-pill) !important;
            padding: 0.45rem 1.3rem !important;
            font-weight: 600; font-size: 0.82rem;
            letter-spacing: 0.06em; text-transform: uppercase;
            transition: all 0.25s; text-decoration: none;
        }

        .navbar-toggler { border: none !important; outline: none !important; box-shadow: none !important; }

        .brand-icon {
            width: 40px; height: 40px;
            border-radius: var(--r-sm);
            overflow: hidden;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .brand-icon img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* TRANSPARENT */
        .navbar-transparent {
            background: transparent !important;
            border-bottom: 1px solid transparent !important;
            box-shadow: none !important;
        }
        .navbar-transparent .navbar-brand-text { color: var(--text-white) !important; }
        .navbar-transparent .brand-icon {
            background: rgba(15,158,142,0.18) !important;
            border: 1px solid var(--indigo-border-s) !important;
        }
        .navbar-transparent .nav-link { color: rgba(238,244,244,0.72) !important; }
        .navbar-transparent .nav-link:hover,
        .navbar-transparent .nav-link.active {
            color: var(--indigo-bright) !important;
            background: rgba(15,158,142,0.12);
        }
        .navbar-transparent .btn-nav-cta {
            color: var(--indigo-bright) !important;
            border: 1px solid var(--indigo-border-s) !important;
            background: rgba(15,158,142,0.10) !important;
        }
        .navbar-transparent .btn-nav-cta:hover {
            background: rgba(15,158,142,0.22) !important;
            border-color: var(--indigo) !important;
        }
        .navbar-transparent .bi-list { color: var(--indigo-bright) !important; }

        /* SOLID */
        .navbar-solid {
            background: rgba(7,9,14,0.97) !important;
            backdrop-filter: blur(20px) !important;
            border-bottom: 1px solid var(--indigo-border) !important;
            box-shadow: 0 4px 32px rgba(0,0,0,0.55) !important;
        }
        .navbar-solid .navbar-brand-text { color: var(--text-white) !important; }
        .navbar-solid .brand-icon {
            background: rgba(15,158,142,0.14) !important;
            border: 1px solid var(--indigo-border-s) !important;
        }
        .navbar-solid .nav-link { color: rgba(238,244,244,0.58) !important; }
        .navbar-solid .nav-link:hover,
        .navbar-solid .nav-link.active {
            color: var(--indigo-bright) !important;
            background: rgba(15,158,142,0.10);
        }
        .navbar-solid .btn-nav-cta {
            color: var(--indigo-bright) !important;
            border: 1px solid var(--indigo-border-s) !important;
            background: rgba(15,158,142,0.10) !important;
        }
        .navbar-solid .btn-nav-cta:hover {
            background: linear-gradient(135deg, var(--indigo), var(--violet)) !important;
            color: #07090E !important;
            border-color: transparent !important;
            box-shadow: 0 6px 22px rgba(15,158,142,0.4);
        }
        .navbar-solid .bi-list { color: var(--text-white) !important; }

        body.page-home > main  { padding-top: 0; }
        body.page-inner > main { padding-top: 76px; }

        /* ══ FOOTER ══ */
        footer {
            background: var(--navy-card);
            color: var(--text-mid);
            border-top: 1px solid var(--indigo-border);
        }
        footer a { color: rgba(238,244,244,0.42); text-decoration: none; transition: color 0.2s; }
        footer a:hover { color: var(--indigo-bright); }
        footer h5 {
            font-family: 'Playfair Display', serif;
            color: var(--text-white);
            font-size: 0.95rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            margin-bottom: 1.1rem;
        }
        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--text-white);
            margin-bottom: 0.65rem;
        }
        .footer-brand span {
            background: linear-gradient(90deg, var(--indigo-bright), var(--violet), var(--amber));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .footer-vivid-line {
            width: 40px; height: 2.5px;
            background: linear-gradient(90deg, var(--indigo), var(--violet), var(--amber));
            border-radius: 99px;
            margin-bottom: 1.25rem; opacity: 0.8;
        }
        .footer-item {
            display: flex; align-items: flex-start; gap: 0.75rem;
            margin-bottom: 0.85rem;
            font-size: 0.875rem;
            color: rgba(238,244,244,0.42);
        }
        .footer-item i { color: var(--indigo-bright); flex-shrink: 0; margin-top: 2px; }
        .footer-bottom {
            border-top: 1px solid var(--indigo-border);
            padding-top: 1.5rem; margin-top: 2.5rem;
        }

        /* ══ BUTTONS ══ */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--indigo), var(--violet));
            border: none; color: #07090E;
            border-radius: var(--r-pill);
            padding: 0.6rem 1.75rem;
            font-weight: 600; font-size: 0.85rem;
            letter-spacing: 0.04em; text-transform: uppercase;
            transition: all 0.25s;
            box-shadow: 0 6px 22px rgba(15,158,142,0.3);
        }
        .btn-primary-custom:hover {
            color: #07090E;
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(15,158,142,0.48);
        }

        /* ══ CARDS ══ */
        .card {
            background: var(--navy-card);
            border: 1px solid var(--indigo-border);
            border-radius: var(--r-lg);
            transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 22px 55px rgba(0,0,0,0.55);
            border-color: var(--indigo-border-s);
        }

        /* ══ ALERTS ══ */
        .alert-success {
            background: rgba(15,158,142,0.08);
            border-color: var(--indigo-border-s);
            color: var(--indigo-bright);
            border-radius: var(--r-md);
        }
        .alert-danger {
            background: rgba(240,106,80,0.08);
            border-color: rgba(240,106,80,0.35);
            color: #FFAA92;
            border-radius: var(--r-md);
        }

        .text-muted { color: var(--text-mid) !important; }

        @yield('extra-styles')
    </style>

    @yield('head')
</head>

<body class="{{ request()->routeIs('home') ? 'page-home' : 'page-inner' }}">

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg {{ request()->routeIs('home') ? 'navbar-transparent' : 'navbar-solid' }}" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <div class="brand-icon">
                @if(file_exists(public_path('images/yoga-tori-logo.png')))
                    <img src="{{ asset('images/yoga-tori-logo.png') }}" alt="Yoga Tori Logo">
                @elseif(file_exists(public_path('images/logo.jpg')))
                    <img src="{{ asset('images/logo.jpg') }}" alt="Yoga Tori Logo">
                @else
                    <i class="bi bi-cake2-fill" style="color:var(--indigo-bright);font-size:1.1rem;"></i>
                @endif
            </div>
            <span class="navbar-brand-text">Yoga Tori</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">
                        <i class="bi bi-grid me-1"></i>Produk
                    </a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                <a href="{{ route('order.check') }}" class="nav-link btn-nav-cta">
                    <i class="bi bi-search me-1"></i>Cek Pesanan
                </a>
            </div>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="container mt-3" style="position:relative;z-index:100;">
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif
@if(session('error'))
    <div class="container mt-3" style="position:relative;z-index:100;">
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-circle-fill fs-5"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

<main>@yield('content')</main>

{{-- FOOTER --}}
<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-4">
                <div class="footer-brand">Yoga <span>Tori</span></div>
                <div class="footer-vivid-line"></div>
                <p style="font-size:.875rem;line-height:1.85;color:rgba(238,244,244,0.38);max-width:280px;">
                    Kue homemade berkualitas dengan cinta dan bahan-bahan pilihan terbaik.
                    Kami memproduksi sesuai pesanan agar Anda mendapatkan kue terbaik.
                </p>
            </div>
            <div class="col-md-4">
                <h5>Navigasi</h5>
                <div class="footer-vivid-line"></div>
                <ul class="list-unstyled" style="font-size:.875rem;">
                    <li class="mb-2">
                        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2">
                            <i class="bi bi-chevron-right" style="color:var(--indigo-bright);font-size:.7rem;"></i>Beranda
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('products') }}" class="d-flex align-items-center gap-2">
                            <i class="bi bi-chevron-right" style="color:var(--indigo-bright);font-size:.7rem;"></i>Produk
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('order.create') }}" class="d-flex align-items-center gap-2">
                            <i class="bi bi-chevron-right" style="color:var(--indigo-bright);font-size:.7rem;"></i>Pre-Order
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Hubungi Kami</h5>
                <div class="footer-vivid-line"></div>
                <div class="footer-item"><i class="bi bi-whatsapp"></i><span>+62 813-0434-8569</span></div>
                <div class="footer-item"><i class="bi bi-instagram"></i><span>@yogatori_toraja</span></div>
                <div class="footer-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>Jl. Ahmad Yani No. 60 Rantepao, Toraja Utara, Sulawesi Selatan</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <p class="mb-0" style="font-size:.8rem;color:rgba(238,244,244,0.22);">
                &copy; {{ date('Y') }} Yoga Tori. All rights reserved.
            </p>
            <p class="mb-0" style="font-size:.75rem;letter-spacing:.1em;text-transform:uppercase;">
                <span style="background:linear-gradient(90deg,var(--indigo-bright),var(--amber));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;opacity:.5;">
                    Kue Khas Toraja
                </span>
            </p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function(){
    var navbar = document.getElementById('mainNavbar');
    if (!navbar || !document.body.classList.contains('page-home')) return;
    function upd(){
        if (window.scrollY > 60){
            navbar.classList.remove('navbar-transparent');
            navbar.classList.add('navbar-solid');
        } else {
            navbar.classList.remove('navbar-solid');
            navbar.classList.add('navbar-transparent');
        }
    }
    window.addEventListener('scroll', upd, { passive: true });
    upd();
})();
</script>

@yield('scripts')
</body>
</html>