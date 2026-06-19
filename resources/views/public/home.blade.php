@extends('layouts.app')

@section('title', 'Beranda')

@section('extra-styles')
<style>
    /* ════════════════════════════════════════════
       VIVID CINEMATIC THEME
       Midnight Navy + Electric Violet + Amber Warm
    ════════════════════════════════════════════ */
    :root {
        /* Core palette */
        --midnight:     #06080F;
        --navy:         #0B0F1E;
        --navy-card:    #0F1428;
        --navy-surface: #141A32;
        --navy-lift:    #1A2240;

        /* Accent — electric indigo/violet */
        --indigo:       #4F6EF7;
        --indigo-bright:#7B93FF;
        --indigo-soft:  rgba(79,110,247,0.18);
        --indigo-border:rgba(79,110,247,0.22);
        --indigo-border-s:rgba(79,110,247,0.45);

        /* Warm amber accent (contrast + life) */
        --amber:        #F5A623;
        --amber-light:  #FFCA6A;
        --amber-soft:   rgba(245,166,35,0.15);

        /* Violet-pink glow */
        --violet:       #9B59F5;
        --violet-soft:  rgba(155,89,245,0.12);

        /* Text */
        --text-white:   #F0F2FF;
        --text-mid:     #8B96C4;
        --text-dim:     #4A5480;

        /* Radius */
        --r-sm:  12px;
        --r-md:  18px;
        --r-lg:  24px;
        --r-xl:  32px;
        --r-pill:999px;
    }

    body {
        background: var(--midnight) !important;
        color: var(--text-white) !important;
        overflow-x: hidden;
    }

    /* ── GLOBAL AMBIENT GLOW ── */
    body::before {
        content: '';
        position: fixed;
        top: -30vh; left: 50%;
        transform: translateX(-50%);
        width: 120vw; height: 80vh;
        background: radial-gradient(ellipse at 30% 40%,
            rgba(79,110,247,0.07) 0%,
            rgba(155,89,245,0.05) 40%,
            transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    /* ════════════════════════════════════════════
       HERO
    ════════════════════════════════════════════ */
    .hero-section {
        position: relative;
        min-height: 100vh;
        display: flex; align-items: center;
        overflow: hidden;
    }

    .hero-bg {
        position: absolute; inset: 0;
        background-image: url('{{ asset('images/Tongkonan.jpg') }}');
        background-size: cover;
        background-position: center 35%;
        transform: scale(1.06);
        transition: transform 9s ease-out;
    }
    .hero-bg.loaded { transform: scale(1); }

    /* Cinematic overlay — deep color grading */
    .hero-overlay {
        position: absolute; inset: 0;
        background:
            linear-gradient(105deg,
                rgba(6,8,15,0.97) 0%,
                rgba(11,15,30,0.88) 45%,
                rgba(15,20,40,0.55) 72%,
                rgba(6,8,15,0.25) 100%),
            linear-gradient(to top,
                rgba(6,8,15,0.96) 0%,
                transparent 50%);
        z-index: 1;
    }
    /* Indigo-violet left glow */
    .hero-overlay::before {
        content: '';
        position: absolute;
        left: -100px; top: 10%; bottom: 20%;
        width: 500px;
        background: radial-gradient(ellipse at left,
            rgba(79,110,247,0.12) 0%,
            transparent 65%);
    }

    .hero-content {
        position: relative; z-index: 2;
        padding: 9rem 0 7rem;
        width: 100%;
    }

    /* Eyebrow pill — gradient border */
    .hero-eyebrow {
        display: inline-flex;
        align-items: center; gap: 0.6rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        color: var(--indigo-bright);
        padding: 0.6rem 1.4rem;
        border-radius: var(--r-pill);
        background: rgba(79,110,247,0.10);
        border: 1px solid var(--indigo-border-s);
        margin-bottom: 2rem;
        backdrop-filter: blur(8px);
    }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(3rem, 5.5vw, 5.8rem);
        font-weight: 800;
        line-height: 1.04;
        letter-spacing: -0.03em;
        color: var(--text-white);
        margin-bottom: 1.5rem;
    }
    /* Gradient text — the "alive" element */
    .hero-title .vivid-line {
        display: block;
        font-style: italic;
        background: linear-gradient(90deg,
            var(--indigo-bright) 0%,
            var(--violet) 45%,
            var(--amber) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        background-size: 200% auto;
        animation: shiftGrad 5s ease-in-out infinite alternate;
    }
    @keyframes shiftGrad {
        0%   { background-position: 0% center; }
        100% { background-position: 100% center; }
    }

    .hero-desc {
        font-size: 1.05rem;
        color: rgba(240,242,255,0.62);
        line-height: 1.85;
        max-width: 530px;
        margin-bottom: 2.75rem;
        font-weight: 300;
    }

    /* PRIMARY CTA — vivid gradient */
    .btn-vivid-primary {
        display: inline-flex;
        align-items: center; gap: 0.6rem;
        background: linear-gradient(135deg, var(--indigo) 0%, var(--violet) 100%);
        color: #fff;
        padding: 1rem 2.5rem;
        border-radius: var(--r-pill);
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-decoration: none;
        border: none;
        box-shadow: 0 8px 32px rgba(79,110,247,0.4), 0 2px 8px rgba(0,0,0,0.3);
        transition: all 0.35s cubic-bezier(0.165,0.84,0.44,1);
        position: relative;
        overflow: hidden;
    }
    .btn-vivid-primary::after {
        content: '';
        position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.15), transparent);
        opacity: 0;
        transition: opacity 0.3s;
    }
    .btn-vivid-primary:hover::after { opacity: 1; }
    .btn-vivid-primary:hover {
        color: #fff;
        transform: translateY(-4px);
        box-shadow: 0 18px 50px rgba(79,110,247,0.55), 0 4px 16px rgba(0,0,0,0.4);
    }

    /* OUTLINE CTA */
    .btn-vivid-outline {
        display: inline-flex;
        align-items: center; gap: 0.6rem;
        background: rgba(255,255,255,0.04);
        color: rgba(240,242,255,0.85);
        padding: 0.95rem 2.2rem;
        border-radius: var(--r-pill);
        font-size: 0.9rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        text-decoration: none;
        border: 1px solid rgba(240,242,255,0.18);
        backdrop-filter: blur(6px);
        transition: all 0.3s;
    }
    .btn-vivid-outline:hover {
        color: var(--indigo-bright);
        border-color: var(--indigo-border-s);
        background: rgba(79,110,247,0.08);
        transform: translateY(-2px);
    }

    /* Stat pills */
    .hero-stats { display: flex; flex-wrap: wrap; gap: 0.9rem; margin-top: 3rem; }
    .hero-stat-pill {
        display: flex; align-items: center; gap: 0.9rem;
        padding: 0.8rem 1.35rem;
        border-radius: var(--r-xl);
        background: rgba(15,20,40,0.7);
        border: 1px solid rgba(79,110,247,0.20);
        backdrop-filter: blur(16px);
        min-width: 192px;
        transition: all 0.3s;
    }
    .hero-stat-pill:hover {
        border-color: var(--indigo-border-s);
        background: rgba(79,110,247,0.10);
        transform: translateY(-2px);
    }
    .hero-stat-pill .pip {
        width: 36px; height: 36px;
        border-radius: var(--r-sm);
        background: rgba(79,110,247,0.15);
        border: 1px solid var(--indigo-border);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .hero-stat-pill .pip i { color: var(--indigo-bright); font-size: 1rem; }
    .hero-stat-pill .lbl  { font-size: 0.9rem; font-weight: 600; color: var(--text-white); }
    .hero-stat-pill .sub  { font-size: 0.73rem; color: var(--text-mid); margin-top: 1px; }

    /* Scroll cue */
    .scroll-cue {
        position: absolute; bottom: 2.5rem; left: 50%;
        transform: translateX(-50%);
        z-index: 3;
        display: flex; flex-direction: column; align-items: center; gap: 0.45rem;
        opacity: 0.45;
    }
    .scroll-cue span { font-size: 0.68rem; letter-spacing: 0.22em; text-transform: uppercase; color: var(--text-white); }
    .scroll-cue-bar {
        width: 1.5px; height: 40px;
        background: linear-gradient(to bottom, var(--indigo-bright), transparent);
        animation: barPulse 2s ease-in-out infinite;
    }
    @keyframes barPulse {
        0%,100% { opacity: 0.3; } 50% { opacity: 1; }
    }

    /* ════════════════════════════════════════════
       SECTION COMMONS
    ════════════════════════════════════════════ */
    .s-eyebrow {
        display: inline-flex;
        align-items: center; gap: 0.55rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--indigo-bright);
        background: rgba(79,110,247,0.10);
        border: 1px solid var(--indigo-border-s);
        padding: 0.45rem 1.1rem;
        border-radius: var(--r-pill);
        margin-bottom: 1.1rem;
    }
    .s-title {
        font-family: 'Playfair Display', serif;
        font-size: clamp(1.9rem, 3.2vw, 3rem);
        font-weight: 700;
        color: var(--text-white);
        line-height: 1.15;
        margin-bottom: 0.9rem;
    }
    .s-sub { color: var(--text-mid); font-size: 0.97rem; line-height: 1.8; max-width: 520px; }

    .vivid-divider {
        display: block;
        width: 56px; height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, var(--indigo), var(--violet), var(--amber));
        margin: 1rem 0;
    }
    .vivid-divider.center { margin: 1rem auto; width: 72px; }

    /* ════════════════════════════════════════════
       TRUST STATS
    ════════════════════════════════════════════ */
    .trust-section {
        padding: 4.5rem 0;
        background: var(--navy);
        border-top: 1px solid var(--indigo-border);
        border-bottom: 1px solid var(--indigo-border);
        position: relative; overflow: hidden;
    }
    .trust-section::before {
        content: '';
        position: absolute; inset: 0;
        background: radial-gradient(ellipse 70% 100% at 50% 50%,
            rgba(79,110,247,0.05) 0%, transparent 70%);
        pointer-events: none;
    }
    .trust-item { text-align: center; padding: 0.75rem 1rem; }
    .trust-num {
        font-family: 'Playfair Display', serif;
        font-size: 3rem; font-weight: 800;
        background: linear-gradient(135deg, var(--indigo-bright), var(--amber));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1; margin-bottom: 0.4rem;
    }
    .trust-lbl { font-size: 0.76rem; letter-spacing: 0.16em; text-transform: uppercase; color: var(--text-mid); }
    .trust-sep { width: 1px; height: 55px; background: var(--indigo-border-s); margin: auto; }

    /* ════════════════════════════════════════════
       HOW IT WORKS
    ════════════════════════════════════════════ */
    .how-section {
        padding: 7rem 0 6rem;
        background: var(--navy-card);
        position: relative; overflow: hidden;
    }
    .how-section::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(to right, transparent, var(--indigo-border-s), transparent);
    }
    /* Ambient bottom glow */
    .how-section::after {
        content: '';
        position: absolute; bottom: -150px; right: -100px;
        width: 500px; height: 500px; border-radius: 50%;
        background: radial-gradient(circle, rgba(155,89,245,0.06) 0%, transparent 65%);
        pointer-events: none;
    }

    .step-card {
        padding: 2.25rem 1.75rem;
        background: var(--navy-surface);
        border: 1px solid var(--indigo-border);
        border-radius: var(--r-lg);
        text-align: center;
        transition: all 0.38s cubic-bezier(0.165,0.84,0.44,1);
        position: relative; overflow: hidden;
    }
    /* Gradient top shine on hover */
    .step-card::before {
        content: '';
        position: absolute; top: 0; left: 15%; right: 15%;
        height: 2px;
        background: linear-gradient(90deg, transparent, var(--indigo-bright), var(--violet), transparent);
        border-radius: 99px;
        opacity: 0; transition: opacity 0.4s;
    }
    /* Big ghost number */
    .step-card::after {
        content: attr(data-num);
        position: absolute; bottom: -0.5rem; right: 0.75rem;
        font-family: 'Playfair Display', serif;
        font-size: 6.5rem; font-weight: 800;
        color: rgba(79,110,247,0.05);
        line-height: 1;
        pointer-events: none;
        transition: color 0.4s;
    }
    .step-card:hover {
        border-color: var(--indigo-border-s);
        background: var(--navy-lift);
        transform: translateY(-9px);
        box-shadow:
            0 28px 65px rgba(0,0,0,0.6),
            0 0 0 1px rgba(79,110,247,0.14),
            0 0 50px rgba(79,110,247,0.07);
    }
    .step-card:hover::before { opacity: 1; }
    .step-card:hover::after  { color: rgba(79,110,247,0.10); }

    .step-badge {
        width: 48px; height: 48px; border-radius: 50%;
        border: 1.5px solid var(--indigo-border-s);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Playfair Display', serif;
        font-size: 1rem; font-weight: 700;
        color: var(--indigo-bright);
        margin: 0 auto 1.1rem;
        background: rgba(79,110,247,0.10);
        transition: all 0.3s;
    }
    .step-card:hover .step-badge {
        background: rgba(79,110,247,0.22);
        border-color: var(--indigo);
        box-shadow: 0 0 20px rgba(79,110,247,0.3);
    }
    .step-icon { font-size: 1.65rem; color: var(--indigo-bright); margin-bottom: 0.85rem; display: block; }
    .step-card:hover .step-icon { color: var(--violet); }
    .step-card h6 { font-size: 0.95rem; font-weight: 700; color: var(--text-white); margin-bottom: 0.65rem; letter-spacing: 0.02em; }
    .step-card p  { font-size: 0.84rem; color: var(--text-mid); line-height: 1.75; margin: 0; }

    .step-conn {
        position: absolute; top: 52px; right: -50%; width: 100%; height: 1px;
        background: linear-gradient(to right, var(--indigo-border-s), transparent);
        z-index: 0;
    }

    /* ════════════════════════════════════════════
       PRODUCTS
    ════════════════════════════════════════════ */
    .products-section {
        padding: 7rem 0 6rem;
        background: var(--midnight);
        position: relative;
    }
    /* Top ambient */
    .products-section::before {
        content: '';
        position: absolute; top: 0; left: -10%; right: -10%; height: 1px;
        background: linear-gradient(to right, transparent, var(--indigo-border-s), transparent);
    }

    .product-card {
        background: var(--navy-card);
        border: 1px solid var(--indigo-border);
        border-radius: var(--r-lg);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.165,0.84,0.44,1);
    }
    .product-card:hover {
        border-color: var(--indigo-border-s);
        transform: translateY(-10px);
        box-shadow:
            0 32px 72px rgba(0,0,0,0.65),
            0 0 0 1px rgba(79,110,247,0.14),
            0 0 60px rgba(79,110,247,0.08);
    }
    .product-img-wrap {
        height: 222px; overflow: hidden;
        position: relative;
        background: var(--navy-surface);
        border-radius: var(--r-lg) var(--r-lg) 0 0;
    }
    .product-img-wrap img {
        width: 100%; height: 100%; object-fit: cover;
        transition: transform 0.65s ease, filter 0.4s;
        filter: brightness(0.82) saturate(0.9);
    }
    .product-card:hover .product-img-wrap img {
        transform: scale(1.07);
        filter: brightness(1) saturate(1.1);
    }
    .product-img-wrap .no-img {
        width: 100%; height: 100%;
        display: flex; align-items: center; justify-content: center;
        font-size: 4.5rem;
        background: linear-gradient(135deg, var(--navy-surface), var(--navy-lift));
    }
    /* Gradient corner accent */
    .product-img-wrap::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 55px; height: 55px;
        border-top: 2px solid var(--indigo-bright);
        border-left: 2px solid var(--indigo-bright);
        border-radius: var(--r-lg) 0 0 0;
        opacity: 0.4;
        transition: all 0.4s;
        z-index: 2;
    }
    /* Bottom gradient fade */
    .product-img-wrap::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0; height: 70px;
        background: linear-gradient(to top, var(--navy-card), transparent);
        z-index: 1;
    }
    .product-card:hover .product-img-wrap::before { width: 75px; height: 75px; opacity: 0.9; }

    .product-body { padding: 1.65rem 1.5rem; }
    .product-body h5 {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem; font-weight: 700;
        color: var(--text-white); margin-bottom: 0.5rem;
    }
    .product-body p { font-size: 0.84rem; color: var(--text-mid); line-height: 1.72; margin-bottom: 1.25rem; }
    .product-price {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem; font-weight: 700;
        background: linear-gradient(90deg, var(--amber), var(--amber-light));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .btn-order {
        display: inline-flex; align-items: center; gap: 0.4rem;
        background: rgba(79,110,247,0.10);
        color: var(--indigo-bright);
        border: 1px solid var(--indigo-border-s);
        padding: 0.52rem 1.25rem;
        border-radius: var(--r-pill);
        font-size: 0.8rem; font-weight: 600;
        letter-spacing: 0.04em; text-transform: uppercase;
        text-decoration: none;
        transition: all 0.3s;
    }
    .btn-order:hover {
        background: linear-gradient(135deg, var(--indigo), var(--violet));
        color: #fff;
        border-color: transparent;
        box-shadow: 0 6px 22px rgba(79,110,247,0.4);
        transform: translateY(-2px);
    }

    /* ════════════════════════════════════════════
       WHY US
    ════════════════════════════════════════════ */
    .why-section {
        padding: 7rem 0 6rem;
        background: var(--navy-card);
        position: relative; overflow: hidden;
    }
    .why-section::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(to right, transparent, var(--indigo-border-s), transparent);
    }
    .why-section::after {
        content: '';
        position: absolute; top: 50%; left: -150px;
        transform: translateY(-50%);
        width: 500px; height: 500px; border-radius: 50%;
        background: radial-gradient(circle, rgba(79,110,247,0.06) 0%, transparent 65%);
        pointer-events: none;
    }

    .why-card {
        padding: 2.25rem 2rem;
        background: var(--navy-surface);
        border: 1px solid var(--indigo-border);
        border-radius: var(--r-lg);
        height: 100%;
        transition: all 0.38s cubic-bezier(0.165,0.84,0.44,1);
        position: relative; overflow: hidden;
    }
    /* Multi-color shimmer on hover */
    .why-card::before {
        content: '';
        position: absolute; top: 0; left: 10%; right: 10%; height: 2px;
        background: linear-gradient(90deg, transparent, var(--indigo-bright), var(--violet), var(--amber), transparent);
        border-radius: 99px;
        opacity: 0; transition: opacity 0.45s;
    }
    .why-card:hover {
        border-color: var(--indigo-border-s);
        background: var(--navy-lift);
        transform: translateY(-7px);
        box-shadow:
            0 24px 58px rgba(0,0,0,0.55),
            0 0 0 1px rgba(79,110,247,0.10),
            0 0 40px rgba(79,110,247,0.06);
    }
    .why-card:hover::before { opacity: 1; }

    .why-icon {
        width: 52px; height: 52px;
        border: 1px solid var(--indigo-border-s);
        border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 1.4rem;
        background: rgba(79,110,247,0.08);
        transition: all 0.3s;
    }
    .why-card:hover .why-icon {
        background: rgba(79,110,247,0.18);
        border-color: var(--indigo);
        box-shadow: 0 0 20px rgba(79,110,247,0.25);
    }
    .why-card h6 {
        font-size: 0.92rem; font-weight: 700;
        color: var(--text-white);
        letter-spacing: 0.05em; text-transform: uppercase;
        margin-bottom: 0.75rem;
    }
    .why-card p { font-size: 0.875rem; color: var(--text-mid); line-height: 1.8; margin: 0; }

    /* ════════════════════════════════════════════
       CTA
    ════════════════════════════════════════════ */
    .cta-section {
        padding: 8rem 0;
        background: var(--navy-surface);
        position: relative; overflow: hidden;
    }
    /* Vivid radial behind text */
    .cta-section::before {
        content: '';
        position: absolute; inset: 0;
        background:
            radial-gradient(ellipse 60% 70% at 50% 110%,
                rgba(79,110,247,0.14) 0%,
                rgba(155,89,245,0.08) 40%,
                transparent 70%);
        pointer-events: none;
    }
    .cta-section::after {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; height: 1px;
        background: linear-gradient(to right, transparent, var(--indigo-border-s), transparent);
    }
    .cta-inner { position: relative; z-index: 1; text-align: center; max-width: 680px; margin: 0 auto; }
    .cta-inner p { color: var(--text-mid); font-size: 1rem; line-height: 1.85; margin-bottom: 3rem; max-width: 500px; margin-left: auto; margin-right: auto; }

    /* ════════════════════════════════════════════
       SCROLL REVEAL
    ════════════════════════════════════════════ */
    [data-reveal] {
        opacity: 0;
        transition: opacity 0.75s cubic-bezier(0.22,1,0.36,1),
                    transform 0.75s cubic-bezier(0.22,1,0.36,1);
        will-change: opacity, transform;
    }
    [data-reveal="left"]   { transform: translateX(-50px); }
    [data-reveal="right"]  { transform: translateX(50px); }
    [data-reveal="bottom"] { transform: translateY(40px); }
    [data-reveal="fade"]   { transform: scale(0.97); }
    [data-reveal].revealed { opacity: 1 !important; transform: none !important; }

    @media (prefers-reduced-motion: reduce) {
        [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
    }
    @media (max-width: 767px) {
        .hero-stat-pill { min-width: 100%; }
        .trust-sep      { display: none; }
    }
    /* ════ FLOATING ADMIN BUTTON ════ */
.admin-fab {
    position: fixed;
    bottom: 2rem;
    right: 2rem;
    z-index: 9999;
}
.admin-fab a {
    display: flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.7rem 1.3rem;
    border-radius: 999px;
    background: rgba(15, 20, 40, 0.85);
    border: 1px solid rgba(79, 110, 247, 0.35);
    color: rgba(240, 242, 255, 0.75);
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    text-decoration: none;
    backdrop-filter: blur(14px);
    box-shadow: 0 4px 24px rgba(0,0,0,0.45);
    transition: all 0.3s cubic-bezier(0.165,0.84,0.44,1);
    white-space: nowrap;
}
.admin-fab a i { font-size: 0.95rem; color: #7B93FF; transition: color 0.3s; }
.admin-fab a:hover {
    background: rgba(79,110,247,0.18);
    border-color: rgba(79,110,247,0.65);
    color: #F0F2FF;
    transform: translateY(-3px);
    box-shadow: 0 10px 36px rgba(79,110,247,0.35);
}
.admin-fab a:hover i { color: #fff; }
@media (max-width: 576px) {
    .admin-fab { bottom: 1.25rem; right: 1.25rem; }
    .admin-fab a span { display: none; }
}
</style>
@endsection

@section('content')

{{-- ════ HERO ════ --}}
<section class="hero-section">
    <div class="hero-bg" id="heroBg"></div>
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-xl-6">

                    

                    <h1 class="hero-title">
                        Menerima Pesanan<br>
                        <span class="vivid-line">Kue Khas Toraja</span>
                    </h1>

                    <p class="hero-desc">
                        Pesan lebih dulu, kami buat dengan cinta.
                        Sistem pre-order memastikan kue favorit Anda
                        selalu tersedia segar dan berkualitas premium.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('order.create') }}" class="btn-vivid-primary">
                            <i class="bi bi-bag-plus-fill"></i> Pesan Sekarang
                        </a>
                        <a href="{{ route('products') }}" class="btn-vivid-outline">
                            <i class="bi bi-grid"></i> Lihat Katalog
                        </a>
                    </div>

                    <div class="hero-stats" data-reveal="fade" style="transition-delay:.2s;">
                        <div class="hero-stat-pill">
                            <div class="pip"><i class="bi bi-shield-lock-fill"></i></div>
                            <div>
                                <div class="lbl">Integritas Tinggi</div>
                                <div class="sub">Adil &amp; transparan</div>
                            </div>
                        </div>
                        <div class="hero-stat-pill">
                            <div class="pip"><i class="bi bi-clock-history"></i></div>
                            <div>
                                <div class="lbl">Respon Cepat</div>
                                <div class="sub">Siap 24/7</div>
                            </div>
                        </div>
                        <div class="hero-stat-pill">
                            <div class="pip"><i class="bi bi-award-fill"></i></div>
                            <div>
                                <div class="lbl">Hasil Terbaik</div>
                                <div class="sub">Puaskan pelanggan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-cue">
        <span></span>
        <div class="scroll-cue-bar"></div>
    </div>
</section>

{{-- ════ TRUST STATS ════ --}}
<section class="trust-section" data-reveal="bottom">
    <div class="container">
        <div class="row g-3 justify-content-center align-items-center">
            <div class="col-6 col-md-1 d-none d-md-block"><div class="trust-sep"></div></div>
            <div class="col-6 col-md-3"><div class="trust-item"><div class="trust-num" id="cnt2">4.9</div><div class="trust-lbl">Rating Pelanggan</div></div></div>
            <div class="col-6 col-md-1 d-none d-md-block"><div class="trust-sep"></div></div>
            <div class="col-6 col-md-3"><div class="trust-item"><div class="trust-num" id="cnt3">{{ $productCount > 9 ? $productCount.'+' : $productCount }}</div><div class="trust-lbl">Varian Kue</div></div></div>
            <div class="col-6 col-md-1 d-none d-md-block"><div class="trust-sep"></div></div>
            <div class="col-6 col-md-3"><div class="trust-item"><div class="trust-num" id="cnt4">3 th</div><div class="trust-lbl">Pengalaman</div></div></div>
        </div>
    </div>
</section>

{{-- ════ HOW IT WORKS ════ --}}
<section class="how-section">
    <div class="container">
        <div class="text-center mb-5 pb-2" data-reveal="bottom">
            <div class="s-eyebrow"><i class="bi bi-info-circle me-1"></i>Cara Kerja</div>
            <h2 class="s-title mt-2">Cara Pre-Order di Yoga Tori</h2>
            <span class="vivid-divider center"></span>
            <p class="s-sub mx-auto mt-2">Mudah, cepat, dan terpercaya — empat langkah menuju kue impian Anda</p>
        </div>
        <div class="row g-4 justify-content-center">
            @php
                $steps = [
                    ['num'=>'01','icon'=>'bi-grid-3x3-gap','title'=>'Pilih Produk','desc'=>'Jelajahi koleksi kue kami dan temukan yang paling Anda sukai'],
                    ['num'=>'02','icon'=>'bi-pencil-square','title'=>'Isi Form Pre-Order','desc'=>'Lengkapi data diri, pilih produk, jumlah, dan tanggal pengambilan'],
                    ['num'=>'03','icon'=>'bi-gear-wide-connected','title'=>'Kami Produksi','desc'=>'Tim kami memproduksi pesanan Anda dengan bahan-bahan terbaik'],
                    ['num'=>'04','icon'=>'bi-bag-check','title'=>'Ambil Pesanan','desc'=>'Ambil pesanan Anda sesuai tanggal yang telah ditentukan'],
                ];
            @endphp
            @foreach($steps as $i => $step)
                <div class="col-6 col-md-3">
                    <div class="step-card"
                         data-num="{{ $step['num'] }}"
                         data-reveal="{{ $i%2===0 ? 'left' : 'right' }}"
                         style="transition-delay:{{ $i*0.1 }}s">
                        @if($i < 3)<div class="step-conn d-none d-md-block"></div>@endif
                        <div class="step-badge">{{ $step['num'] }}</div>
                        <i class="bi {{ $step['icon'] }} step-icon"></i>
                        <h6>{{ $step['title'] }}</h6>
                        <p>{{ $step['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════ PRODUCTS ════ --}}
@if($featuredProducts->count() > 0)
<section class="products-section">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-5 pb-3"
             style="border-bottom:1px solid var(--indigo-border);"
             data-reveal="left">
            <div>
                <div class="s-eyebrow"><i class="bi bi-star me-1"></i>Produk Kami</div>
                <h2 class="s-title mb-0 mt-2">Pilihan Kue Terbaik</h2>
            </div>
            <a href="{{ route('products') }}" class="btn-vivid-outline" style="font-size:.8rem;padding:.5rem 1.25rem;">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
                <div class="col-sm-6 col-lg-4">
                    <div class="product-card"
                         data-reveal="{{ $loop->index%2===0 ? 'left' : 'right' }}"
                         style="transition-delay:{{ $loop->index*0.1 }}s">
                        <div class="product-img-wrap">
                            @if($product->gambar_url)
                                <img src="{{ $product->gambar_url }}" alt="{{ $product->nama_produk }}">
                            @else
                                <div class="no-img">🧁</div>
                            @endif
                        </div>
                        <div class="product-body">
                            <h5>{{ $product->nama_produk }}</h5>
                            <p>{{ Str::limit($product->deskripsi, 80) }}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="product-price">{{ $product->harga_format }}</span>
                                <a href="{{ route('order.create', ['product' => $product->id]) }}" class="btn-order">
                                    <i class="bi bi-bag-plus me-1"></i> Pesan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ════ WHY US ════ --}}
<section class="why-section">
    <div class="container">
        <div class="text-center mb-5 pb-2" data-reveal="bottom">
            <div class="s-eyebrow"><i class="bi bi-award me-1"></i>Keunggulan</div>
            <h2 class="s-title mt-2">Mengapa Memilih Yoga Tori?</h2>
            <span class="vivid-divider center"></span>
        </div>
        <div class="row g-4">
            @php
                $whys = [
                    ['icon'=>'🌿','title'=>'Bahan Alami','desc'=>'Semua bahan baku dipilih secara teliti, segar, dan alami tanpa pengawet berbahaya.'],
                    ['icon'=>'🎯','title'=>'Made to Order','desc'=>'Produk dibuat setelah pesanan diterima sehingga selalu dalam kondisi terbaik dan paling segar.'],
                    ['icon'=>'💝','title'=>'Penuh Kasih','desc'=>'Setiap kue dibuat dengan penuh cinta dan perhatian untuk memastikan kualitas terbaik bagi Anda.'],
                    ['icon'=>'⚡','title'=>'Proses Cepat','desc'=>'Sistem pre-order kami memastikan pesanan diproses tepat waktu sesuai jadwal yang Anda tentukan.'],
                ];
            @endphp
            @foreach($whys as $why)
                <div class="col-sm-6 col-lg-3">
                    <div class="why-card"
                         data-reveal="{{ $loop->index%2===0 ? 'left' : 'right' }}"
                         style="transition-delay:{{ $loop->index*0.1 }}s">
                        <div class="why-icon"><span style="font-size:1.35rem;">{{ $why['icon'] }}</span></div>
                        <h6>{{ $why['title'] }}</h6>
                        <p>{{ $why['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ════ CTA ════ --}}
<section class="cta-section">
    <div class="container">
        <div class="cta-inner" data-reveal="bottom">
            <div class="s-eyebrow" style="justify-content:center;">
                <i class="bi bi-lightning-charge-fill"></i> Pre-Order Sekarang
            </div>
            <h2 class="s-title mt-2">Siap Memesan Kue Impian Anda?</h2>
            <span class="vivid-divider center" style="margin-bottom:1.5rem;"></span>
            <p>
                Jangan lewatkan kesempatan mendapatkan kue khas Toraja terlezat.
                Pesan sekarang sebelum kehabisan slot produksi!
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('order.create') }}" class="btn-vivid-primary">
                    <i class="bi bi-bag-plus-fill"></i> Pre-Order Sekarang
                </a>
                <a href="{{ route('products') }}" class="btn-vivid-outline">
                    <i class="bi bi-eye"></i> Lihat Menu
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
(function(){
    'use strict';

    /* ── Scroll Reveal ── */
    var els = document.querySelectorAll('[data-reveal]');
    if (els.length) {
        var obs = new IntersectionObserver(function(entries){
            entries.forEach(function(e){
                if (e.isIntersecting){ e.target.classList.add('revealed'); obs.unobserve(e.target); }
            });
        }, { threshold: 0.10, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function(el){ obs.observe(el); });
    }

    /* ── Hero BG zoom ── */
    var bg = document.getElementById('heroBg');
    if (bg) setTimeout(function(){ bg.classList.add('loaded'); }, 100);

    /* ── Animated counters ── */
    function counter(el, target, suffix){
        var v = 0, isFloat = target%1!==0, step = isFloat ? 0.1 : Math.ceil(target/55);
        var iv = setInterval(function(){
            v += step;
            if (v >= target){ v = target; clearInterval(iv); }
            el.textContent = isFloat ? v.toFixed(1)+suffix : Math.floor(v)+suffix;
        }, 22);
    }
    var trustObs = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){
            if (!entry.isIntersecting) return;
            entry.target.querySelectorAll('.trust-num').forEach(function(n){
                var m = n.textContent.trim().match(/^([\d.]+)(.*)/);
                if (m) counter(n, parseFloat(m[1]), m[2]);
            });
            trustObs.unobserve(entry.target);
        });
    }, { threshold: 0.5 });
    var ts = document.querySelector('.trust-section');
    if (ts) trustObs.observe(ts);
})();
</script>
{{-- FLOATING ADMIN BUTTON --}}
<div class="admin-fab">
    <a href="{{ route('admin.login') }}">
        <i class="bi bi-shield-lock-fill"></i>
        <span>Admin</span>
    </a>
</div>
@endsection