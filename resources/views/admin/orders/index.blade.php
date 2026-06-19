@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page-title', 'Manajemen Pesanan')
@section('page-subtitle', 'Kelola semua pesanan pre-order')

@section('content')

{{-- FILTER BAR --}}
<div class="table-card mb-4">
    <form action="{{ route('admin.orders.index') }}" method="GET">
        <div class="row g-3 align-items-end">

            {{-- Cari Pelanggan --}}
            <div class="col-12 col-md-4">
                <label class="form-label fw-600 small">
                    <i class="bi bi-search me-1 text-muted"></i>Cari Pelanggan
                </label>
                <input type="text"
                       class="form-control"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nama pelanggan...">
            </div>

            {{-- Filter Status --}}
            <div class="col-12 col-md-3">
                <label class="form-label fw-600 small">
                    <i class="bi bi-funnel me-1 text-muted"></i>Status Pesanan
                </label>
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tanggal Ambil --}}
            <div class="col-12 col-md-3">
                <label class="form-label fw-600 small">
                    <i class="bi bi-calendar3 me-1 text-muted"></i>Tanggal Ambil
                </label>
                <input type="date"
                       class="form-control"
                       name="tanggal"
                       value="{{ request('tanggal') }}">
            </div>

            {{-- Tombol --}}
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel-fill me-1"></i>Filter
                </button>
                @if(request()->hasAny(['search','status','tanggal']))
                    <a href="{{ route('admin.orders.index') }}"
                       class="btn btn-outline-secondary"
                       title="Reset filter">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- TABLE CARD --}}
<div class="table-card">

    {{-- Header info --}}
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h6 class="fw-700 mb-1" style="font-family:'Playfair Display',serif;">
                <i class="bi bi-bag-check me-2" style="color:var(--primary);"></i>Daftar Pesanan
            </h6>
            <p class="text-muted small mb-0">
                Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}
                dari <strong>{{ $orders->total() }}</strong> pesanan
            </p>
        </div>

        {{-- Badge ringkasan aktif filter --}}
        @if(request()->hasAny(['search','status','tanggal']))
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if(request('search'))
                    <span class="badge bg-light text-dark border small px-3 py-2">
                        <i class="bi bi-search me-1"></i>{{ request('search') }}
                    </span>
                @endif
                @if(request('status'))
                    <span class="badge bg-light text-dark border small px-3 py-2">
                        <i class="bi bi-circle-fill me-1" style="font-size:0.5rem;"></i>{{ $statusList[request('status')] ?? request('status') }}
                    </span>
                @endif
                @if(request('tanggal'))
                    <span class="badge bg-light text-dark border small px-3 py-2">
                        <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse(request('tanggal'))->format('d/m/Y') }}
                    </span>
                @endif
                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-sm btn-outline-danger py-1">
                    <i class="bi bi-x me-1"></i>Reset
                </a>
            </div>
        @endif
    </div>

    @if($orders->count() > 0)

        {{-- Responsive table wrapper --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="min-width:750px;">
                <thead>
                    <tr style="border-bottom:2px solid #f0f0f0;">
                        <th class="text-muted small fw-600 ps-3" style="width:70px;">#ID</th>
                        <th class="small fw-600">Pelanggan</th>
                        <th class="small fw-600">Produk</th>
                        <th class="small fw-600 text-center" style="width:60px;">Jml</th>
                        <th class="small fw-600" style="width:110px;">Tgl Pesan</th>
                        <th class="small fw-600" style="width:110px;">Tgl Ambil</th>
                        <th class="small fw-600" style="width:120px;">Total</th>
                        <th class="small fw-600" style="width:110px;">Status</th>
                        <th class="small fw-600 text-center" style="width:90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        @php
                            $isOverdue = $order->tanggal_ambil
                                && $order->tanggal_ambil->isPast()
                                && $order->status !== 'selesai';
                        @endphp
                        <tr>
                            {{-- ID --}}
                            <td class="ps-3">
                                <span class="text-muted small fw-600">
                                    #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>

                            {{-- Pelanggan --}}
                            <td>
                                <div class="fw-600 small">{{ $order->nama_pelanggan }}</div>
                                <div class="text-muted" style="font-size:0.75rem;">
                                    <i class="bi bi-telephone me-1"></i>{{ $order->no_hp }}
                                </div>
                            </td>

                            {{-- Produk --}}
                            <td>
                                <span class="small fw-600">
                                    {{ $order->product->nama_produk ?? '(Produk Dihapus)' }}
                                </span>
                            </td>

                            {{-- Jumlah --}}
                            <td class="text-center">
                                <span class="badge rounded-pill fw-700"
                                      style="background:#F4DFC8;color:var(--primary);min-width:28px;">
                                    {{ $order->jumlah }}
                                </span>
                            </td>

                            {{-- Tgl Pesan --}}
                            <td class="small text-muted">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Tgl Ambil --}}
                            <td class="small">
                                @if($order->tanggal_ambil)
                                    <span class="{{ $isOverdue ? 'text-danger fw-600' : 'text-dark' }}">
                                        {{ $order->tanggal_ambil->format('d/m/Y') }}
                                    </span>
                                    @if($isOverdue)
                                        <div style="font-size:0.68rem;" class="text-danger">
                                            <i class="bi bi-exclamation-circle me-1"></i>Terlambat
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted">–</span>
                                @endif
                            </td>

                            {{-- Total --}}
                            <td>
                                <span style="font-family:'Playfair Display',serif;
                                             color:var(--primary);
                                             font-weight:700;
                                             font-size:0.88rem;">
                                    {{ $order->total_harga_format }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="badge {{ 'badge-'.$order->status }} px-2 py-1 rounded-pill small">
                                    {{ $order->status_label }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('admin.orders.show', $order) }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       style="border-radius:8px;width:34px;height:34px;
                                              display:flex;align-items:center;justify-content:center;"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @php $orderId = str_pad($order->id, 4, '0', STR_PAD_LEFT); @endphp
                                    <form action="{{ route('admin.orders.destroy', $order) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pesanan #{{ $orderId }} dari {{ $order->nama_pelanggan }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                style="border-radius:8px;width:34px;height:34px;
                                                       display:flex;align-items:center;justify-content:center;"
                                                title="Hapus Pesanan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif

    @else

        {{-- Empty state --}}
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-25"></i>
            <h6 class="mb-1 fw-600">Belum Ada Pesanan</h6>
            <p class="small mb-0">
                @if(request()->hasAny(['search','status','tanggal']))
                    Tidak ada pesanan yang sesuai filter yang dipilih.
                    <a href="{{ route('admin.orders.index') }}" class="text-primary">
                        Reset filter
                    </a>
                @else
                    Pesanan pre-order pelanggan akan muncul di sini.
                @endif
            </p>
        </div>

    @endif
</div>

@endsection