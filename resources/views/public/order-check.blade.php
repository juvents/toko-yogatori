@extends('layouts.app')

@section('title', 'Cek Pesanan')

@section('extra-styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #f7f2ea 0%, #e9dfd4 100%);
        padding: 3.5rem 0 3rem;
        border-bottom: 1px solid rgba(15, 23, 42, 0.08);
    }

    .check-card {
        background: var(--surface-strong);
        border-radius: 20px;
        padding: 2rem;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 4px 24px rgba(15, 23, 42, 0.05);
    }

    .status-badge {
        border-radius: 999px;
        padding: 0.55rem 1rem;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
    }

    .status-menunggu { background: #fef3c7; color: #92400e; }
    .status-diproses { background: #dbeafe; color: #1e3a8a; }
    .status-selesai { background: #d1fae5; color: #166534; }

    .whatsapp-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #25d366;
        color: #fff;
        padding: 0.9rem 1.2rem;
        border-radius: 999px;
        text-decoration: none;
        transition: filter 0.2s;
    }

    .whatsapp-link:hover {
        filter: brightness(0.95);
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <div class="container">
        <div class="badge-hero"><i class="bi bi-search"></i> Cek Pesanan</div>
        <h1 class="fs-1 mb-2">Lacak Status Pesanan Anda</h1>
        <p class="text-muted mb-0">Masukkan kode pesanan yang Anda terima setelah melakukan pre-order untuk melihat status pesanan.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="check-card mb-4">
                <h5 class="fw-700 mb-3" style="font-family:'Playfair Display',serif; color: var(--primary);">
                    <i class="bi bi-ticket-perforated me-2"></i>Form Cek Pesanan
                </h5>

                @if($errors->any())
                    <div class="alert alert-danger rounded-4 border border-danger-subtle mb-4">
                        <strong>Maaf!</strong> {{ $errors->first('kode_pesanan') }}
                    </div>
                @endif

                <form action="{{ route('order.lookup') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="kode_pesanan" class="form-label">Kode Pesanan *</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text"
                                   name="kode_pesanan"
                                   id="kode_pesanan"
                                   class="form-control @error('kode_pesanan') is-invalid @enderror"
                                   value="{{ old('kode_pesanan', $kodePesanan ?? '') }}"
                                   placeholder="Contoh: POABC1234"
                                   required>
                        </div>
                        @error('kode_pesanan')
                            <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit w-100">
                        <i class="bi bi-search me-2"></i>Cari Pesanan
                    </button>
                </form>
            </div>

            @isset($order)
                <div class="check-card">
                    <h5 class="fw-700 mb-3" style="font-family:'Playfair Display',serif; color: var(--primary);">
                        <i class="bi bi-info-circle me-2"></i>Status Pesanan</h5>

                    <div class="mb-3">
                        <span class="text-secondary small">Kode Pesanan</span>
                        <div class="fw-600 fs-5">{{ $order->kode_pesanan }}</div>
                    </div>

                    <div class="mb-3">
                        <span class="text-secondary small">Nama</span>
                        <div class="fw-600">{{ $order->nama_pelanggan }}</div>
                    </div>

                    <div class="mb-3">
                        <span class="text-secondary small">Produk</span>
                        <div class="fw-600">{{ $order->product->nama_produk ?? '-' }} x {{ $order->jumlah }}</div>
                    </div>

                    <div class="mb-3">
                        <span class="text-secondary small">Total Harga</span>
                        <div class="fw-600">{{ $order->total_harga_format }}</div>
                    </div>

                    <div class="mb-3">
                        <span class="text-secondary small">Tipe Pemesanan</span>
                        <div class="fw-600 text-capitalize">{{ $order->delivery_type === 'delivery' ? 'Diantar' : 'Ambil di Tempat' }}</div>
                    </div>

                    @if($order->delivery_type === 'delivery')
                        <div class="mb-3">
                            <span class="text-secondary small">Alamat Pengantaran</span>
                            <div class="fw-600">{{ $order->delivery_address }}</div>
                        </div>
                    @endif

                    @if($order->delivery_type === 'pickup')
                        <div class="mb-3">
                            <span class="text-secondary small">Tanggal Pengambilan</span>
                            <div class="fw-600">{{ $order->tanggal_ambil?->format('d M Y') ?? '-' }}</div>
                        </div>
                    @endif

                    <div class="mb-4">
                        <span class="text-secondary small">Status Saat Ini</span>
                        <div class="status-badge status-{{ $order->status }} mt-2">{{ $order->status_label }}</div>
                    </div>

                    <div class="mb-4">
                        <span class="text-secondary small">Informasi</span>
                        <p class="mt-2 mb-0">{{ $order->status_message }}</p>
                    </div>

                    <p class="text-muted small mb-3">
                        Jika Anda membutuhkan bantuan lebih lanjut, silakan hubungi kami melalui WhatsApp.
                    </p>

                    <a href="https://wa.me/6281304348569?text={{ urlencode('Halo Yoga Tori, saya ingin menanyakan status pesanan dengan kode ' . $order->kode_pesanan) }}"
                       class="whatsapp-link"
                       target="_blank"
                       rel="noopener noreferrer">
                        <i class="bi bi-whatsapp fs-5"></i>Hubungi WhatsApp
                    </a>
                </div>
            @endisset
        </div>
    </div>
</div>

@endsection