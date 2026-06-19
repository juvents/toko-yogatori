<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin Yoga Tori</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-bg:    #0f172a; /* Deep Slate */
            --sidebar-hover: #1e293b;
            --sidebar-active:#4f46e5; /* Indigo */
            --sidebar-text:  #94a3b8;
            --primary:       #4f46e5;
            --primary-dark:  #3730a3;
            --primary-light: #e0e7ff;
            --cream:         #f8fafc;
            --accent:        #f59e0b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            margin: 0;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .sidebar-brand h4 {
            font-family: 'Playfair Display', serif;
            color: #fff;
            margin: 0;
            font-size: 1.3rem;
        }
        .sidebar-brand small { color: var(--sidebar-text); font-size: 0.75rem; }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
        }

        .sidebar-section-label {
            color: rgba(148,163,184,0.4);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0.5rem 0.75rem;
            margin-top: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 2px;
            transition: all 0.2s;
        }
        .sidebar-link i { font-size: 1.05rem; min-width: 20px; }
        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }
        .sidebar-link.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }

        .sidebar-footer {
            padding: 1rem 0.75rem;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        /* ── MAIN CONTENT ── */
        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOP BAR ── */
        .topbar {
            background: #fff;
            padding: 0.85rem 1.75rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title h6 {
            font-weight: 600;
            color: #1e293b;
            margin: 0;
            font-size: 0.95rem;
        }
        .topbar-title small { color: #64748b; font-size: 0.78rem; }

        .admin-badge {
            background: var(--primary-light);
            color: var(--primary);
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        /* ── PAGE CONTENT ── */
        .page-content {
            padding: 1.75rem;
            flex: 1;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        /* ── TABLES ── */
        .table-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .table th {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            border-bottom: 2px solid #f1f5f9;
        }
        .table td { vertical-align: middle; font-size: 0.88rem; }

        /* ── BADGES ── */
        .badge-menunggu { background:#fef3c7; color:#92400e; }
        .badge-diproses { background:#dbeafe; color:#1e40af; }
        .badge-selesai  { background:#dcfce7; color:#166534; }

        /* ── ALERTS ── */
        .alert { border-radius: 12px; font-size: 0.88rem; }

        /* ── FORMS ── */
        .form-card {
            background: #fff;
            border-radius: 16px;
            padding: 2rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.88rem;
            padding: 0.6rem 1rem;
            transition: border-color 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #334155; }

        /* ── BUTTONS ── */
        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.88rem;
        }
        .btn-primary:hover {
            background: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }
        .btn-outline-secondary { border-radius: 10px; font-size: 0.88rem; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main-content { margin-left: 0; }
        }
    </style>

    @yield('head')
</head>
<body>

{{-- SIDEBAR --}}
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:42px;height:42px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;overflow:hidden;border:1px solid rgba(0,0,0,0.08);box-shadow:0 10px 24px rgba(0,0,0,0.1);">
                @if(file_exists(public_path('images/yoga-tori-logo.png')))
                    <img src="{{ asset('images/yoga-tori-logo.png') }}" alt="Yoga Tori Logo" style="width:100%;height:100%;object-fit:cover;">
                @elseif(file_exists(public_path('images/logo.jpg')))
                    <img src="{{ asset('images/logo.jpg') }}" alt="Yoga Tori Logo" style="width:100%;height:100%;object-fit:cover;">
                @else
                    <i class="bi bi-cake2-fill text-white" style="font-size:1rem;"></i>
                @endif
            </div>
            <h4>Yoga Tori</h4>
        </div>
        <small><i class="bi bi-shield-check me-1"></i>Panel Admin</small>
    </div>

    <div class="sidebar-nav">
        <div class="sidebar-section-label">Menu Utama</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-section-label">Manajemen</div>

        <a href="{{ route('admin.products.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Produk
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-bag-check"></i> Pesanan
            @php $pending = \App\Models\Order::where('status','menunggu')->count(); @endphp
            @if($pending > 0)
                <span class="badge ms-auto" style="background:var(--accent);color:#2C1810;font-size:0.72rem;">{{ $pending }}</span>
            @endif
        </a>

        <div class="sidebar-section-label">Lainnya</div>

        <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
            <i class="bi bi-globe"></i> Lihat Website
        </a>
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:32px;height:32px;background:rgba(200,118,58,0.2);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-person-fill" style="color:var(--accent);font-size:0.9rem;"></i>
            </div>
            <div>
                <div style="color:#fff;font-size:0.82rem;font-weight:600;">{{ session('admin_name', 'Admin') }}</div>
                <div style="color:var(--sidebar-text);font-size:0.72rem;">Administrator</div>
            </div>
        </div>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 text-start"
                style="background:rgba(220,53,69,0.15);color:#FF6B6B;cursor:pointer;">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</nav>

{{-- MAIN CONTENT --}}
<div id="main-content">
    {{-- TOP BAR --}}
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5" style="color:var(--primary);"></i>
            </button>
            <div class="topbar-title">
                <h6>@yield('page-title', 'Dashboard')</h6>
                <small>@yield('page-subtitle', 'Panel Admin Yoga Tori')</small>
            </div>
        </div>
        <div class="admin-badge">
            <i class="bi bi-person-circle"></i>
            {{ session('admin_name', 'Admin') }}
        </div>
    </div>

    {{-- FLASH MESSAGES --}}
    <div class="page-content pb-0">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- PAGE CONTENT --}}
    <div class="page-content">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>