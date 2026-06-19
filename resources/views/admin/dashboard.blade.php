@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan sistem pre-order Yoga Tori')

@section('extra-styles')
<style>
    /* ══════════════════════════════════════════
       ADMIN DASHBOARD — MIDNIGHT INDIGO THEME
       Selaras dengan homepage Yoga Tori
    ══════════════════════════════════════════ */

    /* ── Palette token ── */
    :root {
        --adm-bg:         #F0F2FF;        /* Latar utama: putih-indigo lembut */
        --adm-surface:    #FFFFFF;        /* Card surface */
        --adm-surface-2:  #EEF1FF;        /* Card inner / badge bg */
        --adm-border:     rgba(79,110,247,0.16);
        --adm-border-s:   rgba(79,110,247,0.35);

        --adm-indigo:     #4F6EF7;        /* Aksen utama */
        --adm-indigo-d:   #3A56D4;        /* Hover */
        --adm-indigo-soft:rgba(79,110,247,0.10);
        --adm-violet:     #9B59F5;
        --adm-amber:      #F5A623;
        --adm-amber-soft: rgba(245,166,35,0.13);

        --adm-text:       #0B0F1E;        /* Teks utama */
        --adm-text-mid:   #4A5480;
        --adm-text-dim:   #8B96C4;

        --adm-success-bg: #EAFAF1;
        --adm-success:    #1A8A4A;
        --adm-warning-bg: #FFF8E7;
        --adm-warning:    #B7680A;
        --adm-danger-bg:  #FEF0F0;
        --adm-danger:     #C0392B;
        --adm-info-bg:    #EEF1FF;
        --adm-info:       #3A56D4;
    }

    /* ── Override layout background ── */
    body,
    .main-content,
    .content-wrapper,
    #content-wrapper,
    .container-fluid {
        background: var(--adm-bg) !important;
    }

    /* ── Stat Cards ── */
    .stat-card {
        background: var(--adm-surface) !important;
        border: 1px solid var(--adm-border) !important;
        border-radius: 16px !important;
        padding: 1.5rem !important;
        box-shadow: 0 2px 16px rgba(79,110,247,0.07) !important;
        transition: all 0.3s ease !important;
    }
    .stat-card:hover {
        transform: translateY(-4px) !important;
        box-shadow: 0 12px 36px rgba(79,110,247,0.14) !important;
        border-color: var(--adm-border-s) !important;
    }
    /* Nilai angka di stat card */
    .stat-card > div[style*="2C1810"],
    .stat-card > div[style*="font-size:2rem"] {
        color: var(--adm-text) !important;
    }

    /* ── Stat icon pill ── */
    .stat-icon {
        background: var(--adm-indigo-soft) !important;
        border: 1px solid var(--adm-border) !important;
        border-radius: 12px !important;
        width: 44px !important;
        height: 44px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .stat-icon i {
        color: var(--adm-indigo) !important;
        font-size: 1.2rem !important;
    }

    /* ── Table Cards (panel putih) ── */
    .table-card {
        background: var(--adm-surface) !important;
        border: 1px solid var(--adm-border) !important;
        border-radius: 16px !important;
        padding: 1.75rem !important;
        box-shadow: 0 2px 16px rgba(79,110,247,0.06) !important;
    }

    /* ── Table thead ── */
    .table thead th {
        background: var(--adm-surface-2) !important;
        color: var(--adm-text-mid) !important;
        border-bottom: 1px solid var(--adm-border) !important;
        font-size: 0.78rem !important;
        letter-spacing: 0.04em !important;
    }
    .table tbody tr:hover td {
        background: var(--adm-indigo-soft) !important;
    }
    .table td, .table th {
        border-color: var(--adm-border) !important;
        color: var(--adm-text) !important;
    }
    td.text-muted, .text-muted {
        color: var(--adm-text-mid) !important;
    }

    /* ── Progress bar (status breakdown) ── */
    .progress {
        background: var(--adm-surface-2) !important;
        border: 1px solid var(--adm-border) !important;
    }
    .progress-bar {
        background: linear-gradient(90deg, var(--adm-indigo), var(--adm-violet)) !important;
    }

    /* ── Top products item ── */
    div[style*="E3F2FD"] {
        background: var(--adm-surface-2) !important;
        border: 1px solid var(--adm-border) !important;
    }

    /* ── Badges status pesanan ── */
    .badge-menunggu {
        background: var(--adm-warning-bg) !important;
        color: var(--adm-warning) !important;
        border: 1px solid rgba(245,166,35,0.3) !important;
    }
    .badge-diproses {
        background: var(--adm-info-bg) !important;
        color: var(--adm-info) !important;
        border: 1px solid var(--adm-border) !important;
    }
    .badge-selesai {
        background: var(--adm-success-bg) !important;
        color: var(--adm-success) !important;
        border: 1px solid rgba(26,138,74,0.25) !important;
    }
    .badge-dibatalkan {
        background: var(--adm-danger-bg) !important;
        color: var(--adm-danger) !important;
        border: 1px solid rgba(192,57,43,0.25) !important;
    }

    /* ── Icon warna biru lama → indigo baru ── */
    i[style*="1565C0"],
    [style*="color:#1565C0"] {
        color: var(--adm-indigo) !important;
    }

    /* ── Tombol utama ── */
    .btn[style*="1565C0"],
    a[style*="1565C0"] {
        background: linear-gradient(135deg, var(--adm-indigo), var(--adm-violet)) !important;
        border-color: transparent !important;
        color: #fff !important;
        box-shadow: 0 4px 16px rgba(79,110,247,0.3) !important;
    }
    .btn[style*="1565C0"]:hover,
    a[style*="1565C0"]:hover {
        background: linear-gradient(135deg, var(--adm-indigo-d), var(--adm-violet)) !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 24px rgba(79,110,247,0.4) !important;
    }

    /* ── Link "Lihat Semua" ── */
    a[style*="color:#1565C0"] {
        color: var(--adm-indigo) !important;
        background: none !important;
        box-shadow: none !important;
        font-weight: 600 !important;
    }
    a[style*="color:#1565C0"]:hover {
        color: var(--adm-indigo-d) !important;
        transform: none !important;
    }

    /* ── Tombol outline lihat detail ── */
    .btn[style*="border:1px solid #1565C0"],
    a.btn[style*="1565C0"] {
        border: 1px solid var(--adm-border-s) !important;
        color: var(--adm-indigo) !important;
        background: var(--adm-indigo-soft) !important;
        box-shadow: none !important;
    }
    .btn[style*="border:1px solid #1565C0"]:hover {
        background: var(--adm-indigo) !important;
        color: #fff !important;
        transform: none !important;
    }

    /* ── hr divider ── */
    hr[style*="rgba(21,101,192"] {
        border-color: var(--adm-border) !important;
    }

    /* ── Chart grid lines warna netral ── */
    /* (Dihandle via JS di bawah) */

    /* ── Sidebar & topbar — biarkan layout admin handle,
          hanya pastikan konten area mengikuti tema ── */
    .sidebar, #sidebar, #accordionSidebar {
        background: #0B0F1E !important;
    }
    .topbar, #topbar, nav.navbar {
        background: #FFFFFF !important;
        border-bottom: 1px solid var(--adm-border) !important;
        box-shadow: 0 1px 8px rgba(79,110,247,0.08) !important;
    }
</style>
@endsection

@section('content')

{{-- ═══ STAT CARDS ═══ --}}
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label'=>'Total Pesanan',    'value'=>$stats['total_pesanan'],    'icon'=>'bi-bag-check',      'color'=>'#EEF1FF','icolor'=>'#4F6EF7'],
            ['label'=>'Pesanan Hari Ini', 'value'=>$stats['pesanan_hari_ini'], 'icon'=>'bi-calendar-check', 'color'=>'#EEF1FF','icolor'=>'#4F6EF7'],
            ['label'=>'Total Produk',     'value'=>$stats['total_produk'],     'icon'=>'bi-box-seam',       'color'=>'#EEF1FF','icolor'=>'#4F6EF7'],
            ['label'=>'Menunggu Proses',  'value'=>$stats['pesanan_menunggu'], 'icon'=>'bi-hourglass-split','color'=>'#FFF8E7','icolor'=>'#F5A623'],
        ];
    @endphp
    @foreach($cards as $card)
        <div class="col-6 col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background:{{ $card['color'] }};">
                        <i class="bi {{ $card['icon'] }}" style="color:{{ $card['icolor'] }};"></i>
                    </div>
                </div>
                <div style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:#0B0F1E;line-height:1;">
                    {{ $card['value'] }}
                </div>
                <div class="text-muted small mt-1">{{ $card['label'] }}</div>
            </div>
        </div>
    @endforeach
</div>

{{-- ═══ INCOME CHARTS ═══ --}}
<div class="row g-4 mb-4">
    {{-- Weekly Chart --}}
    <div class="col-md-8">
        <div class="table-card">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h6 class="fw-700 mb-0" style="font-family:'Playfair Display',serif;">
                    <i class="bi bi-graph-up-arrow me-2" style="color:#4F6EF7;"></i>Tren Pendapatan Mingguan
                </h6>
                <div class="small fw-600" style="color:#8B96C4;">7 Hari Terakhir</div>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Monthly & Yearly Charts --}}
    <div class="col-md-4">
        <div class="table-card h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h6 class="fw-700 mb-0" style="font-family:'Playfair Display',serif;">
                    <i class="bi bi-bar-chart-line me-2" style="color:#4F6EF7;"></i>Ringkasan
                </h6>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary py-0 px-2" type="button" data-bs-toggle="dropdown" style="font-size:0.7rem;">
                        <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="switchSummary('monthly')">Tahun Ini (Bulanan)</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)" onclick="switchSummary('yearly')">5 Tahun Terakhir</a></li>
                    </ul>
                </div>
            </div>

            <div id="monthly-container" style="height: 250px; position: relative;">
                <div class="small mb-2 fw-600" style="color:#8B96C4;">Pendapatan per Bulan ({{ now()->year }})</div>
                <canvas id="monthlyChart"></canvas>
            </div>
            <div id="yearly-container" style="height: 250px; position: relative; display: none;">
                <div class="small mb-2 fw-600" style="color:#8B96C4;">Pendapatan 5 Tahun Terakhir</div>
                <canvas id="yearlyChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- ═══ STATUS BREAKDOWN + RECENT ORDERS ═══ --}}
<div class="row g-4">

    {{-- Status Breakdown --}}
    <div class="col-md-4">
        <div class="table-card h-100">
            <h6 class="fw-700 mb-4" style="font-family:'Playfair Display',serif;">
                <i class="bi bi-pie-chart me-2" style="color:#4F6EF7;"></i>Status Pesanan
            </h6>
            @php
                $statuses = [
                    ['label'=>'Menunggu', 'count'=>$stats['pesanan_menunggu'], 'badge'=>'badge-menunggu', 'icon'=>'bi-hourglass-split'],
                    ['label'=>'Diproses', 'count'=>$stats['pesanan_diproses'], 'badge'=>'badge-diproses', 'icon'=>'bi-gear-wide-connected'],
                    ['label'=>'Selesai',  'count'=>$stats['pesanan_selesai'],  'badge'=>'badge-selesai',  'icon'=>'bi-check-circle'],
                ];
                $total = max($stats['total_pesanan'], 1);
            @endphp
            <div class="d-flex flex-column gap-3">
                @foreach($statuses as $s)
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="d-flex align-items-center gap-2 small fw-600">
                                <i class="bi {{ $s['icon'] }}"></i> {{ $s['label'] }}
                            </span>
                            <span class="badge {{ $s['badge'] }} px-2 py-1 rounded-pill">{{ $s['count'] }}</span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:50px;">
                            <div class="progress-bar" role="progressbar"
                                 style="width:{{ round(($s['count']/$total)*100) }}%;border-radius:50px;"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <hr style="border-color:rgba(79,110,247,0.15);margin:1.5rem 0;">

            {{-- Top Products --}}
            <h6 class="fw-700 mb-3" style="font-family:'Playfair Display',serif; font-size: 0.9rem;">
                <i class="bi bi-trophy me-2" style="color:#F5A623;"></i>Produk Terlaris
            </h6>
            <div class="d-flex flex-column gap-2 mb-4">
                @forelse($topProducts as $tp)
                    <div class="d-flex align-items-center gap-3 p-2 rounded-3"
                         style="background:#EEF1FF;border:1px solid rgba(79,110,247,0.12);">
                        <div style="width:40px;height:40px;border-radius:8px;overflow:hidden;background:#fff;flex-shrink:0;">
                            @if($tp->product && $tp->product->foto_produk)
                                <img src="{{ asset('storage/' . $tp->product->foto_produk) }}"
                                     style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center"
                                     style="color:#8B96C4;font-size:0.7rem;">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-600 small text-truncate" style="max-width:120px;color:#0B0F1E;">
                                {{ $tp->product->nama_produk ?? 'Produk Dihapus' }}
                            </div>
                            <div style="font-size:0.7rem;color:#8B96C4;">{{ $tp->total_sold }} terjual</div>
                        </div>
                        <i class="bi bi-chevron-right" style="color:#8B96C4;font-size:0.8rem;"></i>
                    </div>
                @empty
                    <div class="text-center py-2 small" style="color:#8B96C4;">Belum ada data penjualan</div>
                @endforelse
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('admin.products.create') }}"
                   class="btn btn-sm d-flex align-items-center justify-content-center gap-2"
                   style="background:linear-gradient(135deg,#4F6EF7,#9B59F5);color:#fff;border:none;
                          border-radius:10px;box-shadow:0 4px 16px rgba(79,110,247,0.3);font-weight:600;">
                    <i class="bi bi-plus-circle"></i> Tambah Produk Baru
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-outline-secondary btn-sm d-flex align-items-center justify-content-center gap-2"
                   style="border-radius:10px;border-color:rgba(79,110,247,0.3);color:#4F6EF7;">
                    <i class="bi bi-list-ul"></i> Lihat Semua Pesanan
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="col-md-8">
        <div class="table-card">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h6 class="fw-700 mb-0" style="font-family:'Playfair Display',serif;">
                    <i class="bi bi-clock-history me-2" style="color:#4F6EF7;"></i>Pesanan Terbaru
                </h6>
                <a href="{{ route('admin.orders.index') }}"
                   class="text-decoration-none small fw-600" style="color:#4F6EF7;">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            @if($pesananTerbaru->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th>Tgl Ambil</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesananTerbaru as $order)
                                <tr>
                                    <td class="text-muted">
                                        #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td>
                                        <div class="fw-600">{{ $order->nama_pelanggan }}</div>
                                        <div style="font-size:0.78rem;color:#8B96C4;">{{ $order->no_hp }}</div>
                                    </td>
                                    <td>
                                        <div class="small">{{ $order->product->nama_produk ?? '-' }}</div>
                                        <div style="font-size:0.78rem;color:#8B96C4;">{{ $order->jumlah }} pcs</div>
                                    </td>
                                    <td class="small">
                                        {{ $order->tanggal_ambil ? $order->tanggal_ambil->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <span class="badge {{ 'badge-' . $order->status }} px-2 py-1 rounded-pill small">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="btn btn-sm"
                                           style="border-radius:8px;border:1px solid rgba(79,110,247,0.35);
                                                  color:#4F6EF7;background:rgba(79,110,247,0.07);">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4" style="color:#8B96C4;">
                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                    <p class="mb-0 small">Belum ada pesanan masuk</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // ─── WARNA UTAMA — Midnight Indigo Theme ───
    const PRIMARY         = '#4F6EF7';
    const PRIMARY_LIGHT   = 'rgba(79, 110, 247, 0.10)';
    const PRIMARY_MID     = 'rgba(79, 110, 247, 0.60)';
    const PRIMARY_DARK    = '#3A56D4';
    const VIOLET          = '#9B59F5';
    const AMBER           = '#F5A623';

    const formatRupiah = (value) =>
        'Rp ' + new Intl.NumberFormat('id-ID').format(value);

    const gridColor  = 'rgba(79,110,247,0.07)';
    const tickColor  = '#8B96C4';
    const tickFont   = { size: 10 };

    // ─── WEEKLY CHART (LINE) ───
    const weeklyCtx = document.getElementById('weeklyChart').getContext('2d');
    const weeklyGrad = weeklyCtx.createLinearGradient(0, 0, 0, 300);
    weeklyGrad.addColorStop(0,   'rgba(79,110,247,0.18)');
    weeklyGrad.addColorStop(1,   'rgba(79,110,247,0.01)');

    new Chart(weeklyCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartMingguan['labels']) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($chartMingguan['values']) !!},
                borderColor: PRIMARY,
                backgroundColor: weeklyGrad,
                borderWidth: 2.5,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: PRIMARY,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B0F1E',
                    titleColor: '#8B96C4',
                    bodyColor: '#F0F2FF',
                    borderColor: 'rgba(79,110,247,0.35)',
                    borderWidth: 1,
                    callbacks: {
                        label: (ctx) => ' ' + formatRupiah(ctx.parsed.y)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (v) => 'Rp ' + v.toLocaleString('id-ID'),
                        color: tickColor, font: tickFont
                    },
                    grid: { color: gridColor }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: tickColor, font: tickFont }
                }
            }
        }
    });

    // ─── MONTHLY CHART (BAR) ───
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartBulanan['labels']) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($chartBulanan['values']) !!},
                backgroundColor: PRIMARY_MID,
                borderRadius: 6,
                hoverBackgroundColor: PRIMARY
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B0F1E',
                    titleColor: '#8B96C4',
                    bodyColor: '#F0F2FF',
                    borderColor: 'rgba(79,110,247,0.35)',
                    borderWidth: 1,
                    callbacks: {
                        label: (ctx) => ' ' + formatRupiah(ctx.parsed.y)
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { display: false }, grid: { display: false } },
                x: { grid: { display: false }, ticks: { color: tickColor, font: tickFont } }
            }
        }
    });

    // ─── YEARLY CHART (BAR) ───
    const yearlyCtx = document.getElementById('yearlyChart').getContext('2d');
    new Chart(yearlyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartTahunan['labels']) !!},
            datasets: [{
                label: 'Pendapatan',
                data: {!! json_encode($chartTahunan['values']) !!},
                backgroundColor: PRIMARY,
                borderRadius: 6,
                hoverBackgroundColor: PRIMARY_DARK
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0B0F1E',
                    titleColor: '#8B96C4',
                    bodyColor: '#F0F2FF',
                    borderColor: 'rgba(79,110,247,0.35)',
                    borderWidth: 1,
                    callbacks: {
                        label: (ctx) => ' ' + formatRupiah(ctx.parsed.y)
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { display: false }, grid: { display: false } },
                x: { grid: { display: false }, ticks: { color: tickColor, font: tickFont } }
            }
        }
    });

    window.switchSummary = function(type) {
        document.getElementById('monthly-container').style.display = type === 'monthly' ? 'block' : 'none';
        document.getElementById('yearly-container').style.display  = type === 'yearly'  ? 'block' : 'none';
    };
</script>
@endsection